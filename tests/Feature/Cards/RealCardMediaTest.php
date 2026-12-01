<?php

namespace Tests\Feature\Cards;

use Database\Seeders\Cards\RealCardMedia;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\Promise\Create;
use GuzzleHttp\Psr7\Response;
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

    public function test_a_stable_url_can_redirect_to_the_original_bytes_on_an_https_cdn(): void
    {
        $body = $this->png();
        $asset = $this->asset($body, url: 'https://cards.example.test/api/cards/cyberpunk/synthetic/image?printing=00000000-0000-0000-0000-000000000001');
        $cdn = 'https://cdn.example.test/synthetic.png?signature=temporary';
        $transport = new MockHandler([
            new Response(302, ['Location' => $cdn], str_repeat('Redirection', 100)),
            new Response(200, ['Content-Type' => 'image/png'], $body),
        ]);
        Http::fake([]);
        Http::allowStrayRequests([$asset['url'], $cdn]);
        Utils::setDefaultHandlerFactory(static fn () => $transport);

        try {
            $media = new RealCardMedia($this->cache);
            $this->assertSame(['downloaded' => 1, 'reused' => 0], $media->prepare(['front' => $asset]));
            $this->assertSame($body, file_get_contents($this->path($asset)));
            $this->assertSame([$asset['url'], $cdn], Http::recorded()->map(fn (array $pair): string => $pair[0]->url())->all());
            $this->assertSame(['downloaded' => 0, 'reused' => 1], $media->prepare(['front' => $asset]));
            Http::assertSentCount(2);
        } finally {
            Utils::setDefaultHandlerFactory(null);
        }
    }

    public function test_preparation_aborts_after_three_redirects_and_cleans_up_its_temporary_file(): void
    {
        $asset = $this->asset($this->png());
        $requests = 0;
        Http::fake([$asset['url'] => static function () use ($asset, &$requests) {
            $requests++;

            return Http::response('Redirection', 302, ['Location' => $asset['url']]);
        }]);

        try {
            (new RealCardMedia($this->cache))->prepare(['front' => $asset]);
            $this->fail('The redirect loop succeeded.');
        } catch (ValidationException $exception) {
            $this->assertStringContainsString('redirect', $exception->errors()['media.front'][0]);
        }

        $this->assertSame(4, $requests);
        $this->assertSame(['.', '..'], scandir($this->cache));
    }

    public function test_preparation_rejects_an_http_redirect_before_contacting_the_target(): void
    {
        $body = $this->png();
        $asset = $this->asset($body);
        $httpTarget = 'http://example.test/fixture/scan.png';
        Http::fake([
            $asset['url'] => Http::response('Redirection', 302, ['Location' => $httpTarget]),
            $httpTarget => Http::response($body),
        ]);

        try {
            (new RealCardMedia($this->cache))->prepare(['front' => $asset]);
            $this->fail('The HTTP redirect succeeded.');
        } catch (ValidationException $exception) {
            $this->assertStringContainsString('redirect protocols', $exception->errors()['media.front'][0]);
        }

        Http::assertNotSent(fn ($request): bool => $request->url() === $httpTarget);
        $this->assertSame(['.', '..'], scandir($this->cache));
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
        Http::fake([
            $first['url'] => Http::response('Redirection', 302, ['Location' => '/img/first-scan.png']),
            'https://www.otk-expert.fr/img/first-scan.png' => Http::response($firstBody),
            $second['url'] => Http::response($secondBody),
        ]);

        $media = new RealCardMedia($this->cache);
        $media->prepare($assets);
        Sleep::assertSleptTimes(2);
        Sleep::assertSlept(static fn ($duration): bool => $duration->totalSeconds > 19 && $duration->totalSeconds <= 20, 2);

        Sleep::fake();
        $this->assertSame(['downloaded' => 0, 'reused' => 2], $media->prepare($assets));
        Sleep::assertNeverSlept();
        Http::assertSentCount(3);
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
