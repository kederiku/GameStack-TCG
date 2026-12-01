<?php

namespace Tests\Feature\Cards;

use Database\Seeders\Cards\RealCardMedia;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Promise\Create;
use GuzzleHttp\Utils;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Sleep;
use Illuminate\Validation\ValidationException;
use PHPUnit\Framework\Attributes\DataProvider;
use Psr\Http\Message\RequestInterface;
use RuntimeException;
use Tests\TestCase;

class RealCardMediaTest extends TestCase
{
    private string $cache;

    protected function setUp(): void
    {
        parent::setUp();

        Http::preventStrayRequests();
        Sleep::fake();
        $this->cache = Storage::fake('real-card-media')->path('cards-real');
    }

    protected function tearDown(): void
    {
        Sleep::fake(false);

        parent::tearDown();
    }

    public function test_a_verified_cache_is_reused_and_supplies_the_original_image_and_provenance(): void
    {
        $body = $this->png();
        $asset = $this->asset($body);
        mkdir($this->cache);
        file_put_contents($this->path($asset), $body);
        Http::fake([]);

        $media = new RealCardMedia($this->cache);
        $this->assertSame(['downloaded' => 0, 'reused' => 1], $media->prepare(['front' => $asset]));
        $media->verify(['front' => $asset]);
        $image = $media->image('front', 'ja');

        $this->assertSame($this->path($asset), $image['image']->getPathname());
        $this->assertSame($body, $image['image']->get());
        $this->assertSame('scan', $image['kind']);
        $this->assertSame('card-face', $image['role']);
        $this->assertSame('Synthetic fixture', $image['credit']);
        $this->assertSame(['en' => 'Synthetic card'], $image['alt_text']);
        $this->assertSame($asset['sources'], $image['sources']);
        Http::assertNothingSent();
        Sleep::assertNeverSlept();
    }

    #[DataProvider('invalidResponses')]
    public function test_rejects_bad_downloads_and_removes_the_temporary_file(string $invalid, string $message): void
    {
        $body = $this->png();
        $asset = $this->asset($body);
        switch ($invalid) {
            case 'hash':
                $asset['sha256'] = str_repeat('0', 64);
                break;
            case 'HTML':
                $body = '<html>Unavailable</html>';
                $asset = $this->asset($body);
                break;
            case 'size':
                $body = str_pad($body, 5 * 1024 * 1024 + 1, 'a');
                $asset = $this->asset($body);
                break;
            case 'dimensions':
                $body = $this->png(4097, 1);
                $asset = $this->asset($body, width: 4097, height: 1);
                break;
            case 'truncated':
                $body = substr($body, 0, 24);
                break;
        }
        Http::fake([$asset['url'] => Http::response($body, 200, ['Content-Type' => 'image/png'])]);

        try {
            (new RealCardMedia($this->cache))->prepare(['front' => $asset]);
            $this->fail('The defective response was cached.');
        } catch (ValidationException $exception) {
            $this->assertStringContainsString($message, $exception->errors()['media.front'][0]);
        }

        $this->assertSame(['.', '..'], scandir($this->cache));
    }

    public static function invalidResponses(): iterable
    {
        yield 'wrong digest' => ['hash', 'empreinte'];
        yield 'HTML with image header' => ['HTML', 'type'];
        yield 'larger than five MiB' => ['size', 'taille'];
        yield 'wider than 4096 pixels' => ['dimensions', 'dimensions'];
        yield 'short response' => ['truncated', 'taille'];
    }

    public function test_the_transfer_stops_before_writing_beyond_the_declared_size(): void
    {
        $body = $this->png();
        $asset = $this->asset($body);
        Http::fake([]);
        // Simulate transport chunks below Laravel's stub, which only accepts an unbounded sink path.
        Http::allowStrayRequests([$asset['url']]);
        Utils::setDefaultHandlerFactory(fn () => function (RequestInterface $request, array $options) use ($body) {
            $sink = $options['sink'];
            $this->assertSame(strlen($body), $sink->write($body));
            try {
                $sink->write('x');
            } catch (RuntimeException $exception) {
                $this->assertSame(strlen($body), $sink->getSize());

                return Create::rejectionFor(new ConnectException($exception->getMessage(), $request, $exception));
            }

            $this->fail('A byte beyond the limit was written to the temporary file.');
        });

        try {
            (new RealCardMedia($this->cache))->prepare(['front' => $asset]);
            $this->fail('The oversized transfer succeeded.');
        } catch (ValidationException $exception) {
            $this->assertStringContainsString('taille', $exception->errors()['media.front'][0]);
            $this->assertSame(['.', '..'], scandir($this->cache));
        } finally {
            Utils::setDefaultHandlerFactory(null);
        }
    }

    public function test_retry_only_downloads_the_missing_media_after_an_interrupted_transfer(): void
    {
        $frontBody = $this->png();
        $backBody = $this->png(40);
        $front = $this->asset($frontBody, url: 'https://example.test/fixture/front.png');
        $back = $this->asset($backBody, width: 40, url: 'https://example.test/fixture/back.png');
        $assets = ['front' => $front, 'back' => $back];
        $backAttempts = 0;
        Http::fake([
            $front['url'] => Http::sequence()->push($frontBody),
            $back['url'] => static function ($request, array $options) use ($backBody, &$backAttempts) {
                if (++$backAttempts === 2) {
                    return Http::response($backBody);
                }

                file_put_contents($options['sink'], substr($backBody, 0, 24));

                return (Http::failedConnection('The connection was interrupted.'))($request);
            },
        ]);
        $media = new RealCardMedia($this->cache);

        try {
            $media->prepare($assets);
            $this->fail('The interrupted transfer succeeded.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('media.back', $exception->errors());
        }

        $this->assertSame($frontBody, file_get_contents($this->path($front)));
        $this->assertSame(['.', '..', basename($this->path($front))], scandir($this->cache));

        $this->assertSame(['downloaded' => 1, 'reused' => 1], $media->prepare($assets));
        $this->assertSame(2, $backAttempts);
        $this->assertSame($frontBody, file_get_contents($this->path($front)));
        $this->assertSame($backBody, file_get_contents($this->path($back)));
    }

    public function test_otk_requests_are_spaced_and_cached_files_do_not_wait(): void
    {
        $firstBody = $this->png();
        $secondBody = $this->png(40);
        $first = $this->asset($firstBody, url: 'https://www.otk-expert.fr/img/first.png');
        $second = $this->asset($secondBody, width: 40, url: 'https://www.otk-expert.fr/img/second.png');
        $assets = ['first' => $first, 'second' => $second];
        Http::fake([$first['url'] => Http::response($firstBody), $second['url'] => Http::response($secondBody)]);

        $media = new RealCardMedia($this->cache);
        $media->prepare($assets);
        Sleep::assertSleptTimes(1);
        Sleep::assertSlept(static fn ($duration): bool => $duration->totalSeconds > 19 && $duration->totalSeconds <= 20);

        Sleep::fake();
        $this->assertSame(['downloaded' => 0, 'reused' => 2], $media->prepare($assets));
        Sleep::assertNeverSlept();
        Http::assertSentCount(2);
    }

    private function png(int $width = 30, int $height = 42): string
    {
        return UploadedFile::fake()->image('synthetic.png', $width, $height)->get();
    }

    private function asset(string $body, int $width = 30, int $height = 42, string $url = 'https://example.test/fixture/scan.png'): array
    {
        $fixture = require __DIR__.'/../../Fixtures/Cards/real-seed/synthetic-manifest.php';

        return [
            ...$fixture['media']['synthetic-front'],
            'url' => $url, 'bytes' => strlen($body), 'sha256' => hash('sha256', $body), 'width' => $width, 'height' => $height,
        ];
    }

    private function path(array $asset): string
    {
        return $this->cache.'/'.$asset['sha256'].'.png';
    }
}
