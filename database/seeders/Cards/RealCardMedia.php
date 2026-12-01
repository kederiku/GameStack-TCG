<?php

namespace Database\Seeders\Cards;

use GuzzleHttp\Exception\TransferException;
use GuzzleHttp\Promise\PromiseInterface;
use GuzzleHttp\Psr7\FnStream;
use GuzzleHttp\Psr7\Utils as Streams;
use GuzzleHttp\Utils;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Request;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Sleep;
use Illuminate\Validation\ValidationException;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use RuntimeException;

/**
 * @phpstan-import-type MediaAsset from RealCardManifest
 * @phpstan-import-type MediaAttributes from CardSeedWriter
 */
final class RealCardMedia
{
    private const MAX_BYTES = 5 * 1024 * 1024;

    private const MAX_DIMENSION = 4096;

    private const EXTENSIONS = [
        'image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/avif' => 'avif',
    ];

    private readonly string $directory;

    /** @var array<string, MediaAsset> */
    private array $verified = [];

    /** @var array<string, int|float> */
    private array $requestStarts = [];

    public function __construct(?string $directory = null)
    {
        $this->directory = $directory ?? storage_path('app/private/cards-real');
    }

    /**
     * @param  array<string, MediaAsset>  $media
     * @return array{downloaded: int, reused: int}
     */
    public function prepare(array $media): array
    {
        $counts = ['downloaded' => 0, 'reused' => 0];
        foreach ($media as $key => $asset) {
            $path = $this->path($asset);
            if ($this->problem($path, $asset) === null) {
                $counts['reused']++;

                continue;
            }

            $this->download($key, $asset, $path);
            $counts['downloaded']++;
        }

        return $counts;
    }

    /** @param array<string, MediaAsset> $media */
    public function verify(array $media): void
    {
        $this->verified = [];
        foreach ($media as $key => $asset) {
            $problem = $this->problem($this->path($asset), $asset);
            if ($problem !== null) {
                throw $this->invalid($key, "$problem Exécutez make prepare-cards-real.");
            }
        }

        $this->verified = $media;
    }

    /** @return MediaAttributes */
    public function image(string $assetKey, string $languageCode): array
    {
        $asset = $this->verified[$assetKey] ?? null;
        if ($asset === null || ! is_file($path = $this->path($asset))) {
            throw $this->invalid($assetKey, "Le fichier vérifié pour $languageCode est indisponible. Exécutez make prepare-cards-real.");
        }

        return [
            'image' => new UploadedFile($path, $assetKey.'.'.self::EXTENSIONS[$asset['mime']], test: true),
            'kind' => $asset['kind'],
            'role' => $asset['role'],
            'credit' => $asset['credit'],
            'alt_text' => $asset['alt_text'],
            'sources' => $asset['sources'],
        ];
    }

    /** @param MediaAsset $asset */
    private function path(array $asset): string
    {
        return $this->directory.'/'.$asset['sha256'].'.'.self::EXTENSIONS[$asset['mime']];
    }

    /** @param MediaAsset $asset */
    private function problem(string $path, array $asset): ?string
    {
        clearstatcache(true, $path);
        if (! is_file($path) || ($contents = @file_get_contents($path, length: self::MAX_BYTES + 1)) === false) {
            return 'Le fichier est absent ou illisible.';
        }

        $bytes = strlen($contents);
        if ($bytes < 1 || $bytes > self::MAX_BYTES || $bytes !== $asset['bytes']) {
            return 'La taille du fichier ne correspond pas à la taille déclarée ou dépasse 5 Mio.';
        }
        if (hash('sha256', $contents) !== $asset['sha256']) {
            return 'L’empreinte SHA-256 ne correspond pas au manifeste.';
        }

        $dimensions = @getimagesizefromstring($contents);
        if ($dimensions === false || $dimensions['mime'] !== $asset['mime']) {
            return 'Le type de fichier ne correspond pas au format d’image déclaré.';
        }
        [$width, $height] = $dimensions;
        if ($width < 1 || $height < 1 || $width > self::MAX_DIMENSION || $height > self::MAX_DIMENSION
            || $width !== $asset['width'] || $height !== $asset['height']) {
            return 'Les dimensions ne correspondent pas au manifeste ou dépassent 4096 pixels.';
        }
        if (@imagecreatefromstring($contents) === false) {
            return 'Le fichier image est incomplet ou illisible.';
        }

        return null;
    }

    /** @param MediaAsset $asset */
    private function download(string $key, array $asset, string $path): void
    {
        if (! is_dir($this->directory) && ! @mkdir($this->directory, 0700, true) && ! is_dir($this->directory)) {
            throw $this->invalid($key, 'Impossible de créer le répertoire du cache.');
        }
        $temporary = @tempnam($this->directory, '.image-');
        if ($temporary === false) {
            throw $this->invalid($key, 'Impossible de créer le fichier temporaire.');
        }

        $url = $asset['url'];
        try {
            if (dirname($temporary) !== realpath($this->directory)) {
                throw $this->invalid($key, 'Le répertoire du cache ne peut pas recevoir de fichier temporaire.');
            }

            $response = Http::withUserAgent('GameStackrTCG/0.1 (+https://github.com/kederiku/GameStack-TCG)')
                ->accept($asset['mime'])
                ->withOptions(['allow_redirects' => ['max' => 3, 'protocols' => ['https']]])
                ->connectTimeout(5)->timeout(20)
                ->beforeSending(function (Request $request): void {
                    $this->waitForHost($request->toPsrRequest()->getUri()->getHost());
                })
                ->sink($temporary)
                ->setHandler($this->boundedTransfer(min($asset['bytes'], self::MAX_BYTES)))
                ->get($url);

            if (! $response->ok()) {
                throw $this->invalid($key, "HTTP {$response->status()} pour $url.");
            }
            if (($problem = $this->problem($temporary, $asset)) !== null) {
                throw $this->invalid($key, "$problem Adresse du média ($url).");
            }
            if (! @rename($temporary, $path)) {
                throw $this->invalid($key, 'Impossible d’installer le fichier vérifié dans le cache.');
            }
        } catch (ConnectionException|RequestException|TransferException $exception) {
            throw $this->invalid($key, "Téléchargement impossible depuis $url ({$exception->getMessage()}).");
        } finally {
            if (is_file($temporary)) {
                unlink($temporary);
            }
        }
    }

    /** @return callable(RequestInterface, array<string, mixed>): PromiseInterface */
    private function boundedTransfer(int $maximum): callable
    {
        $transfer = Utils::chooseHandler();

        // Open a fresh bounded stream for each response, including each redirect.
        // Keep the sink path in Laravel's options so its HTTP fakes also work.
        return static function (RequestInterface $request, array $options) use ($transfer, $maximum): PromiseInterface {
            $file = Streams::streamFor(Streams::tryFopen((string) $options['sink'], 'w+b'));
            $remaining = $maximum;
            $options['on_headers'] = static function (ResponseInterface $response) use (&$remaining): void {
                if ($response->getStatusCode() !== 200) {
                    // Redirect and error bodies have their own bounded size, unrelated to the picture.
                    $remaining = self::MAX_BYTES;
                }
            };
            $options['sink'] = FnStream::decorate($file, [
                'write' => static function (string $contents) use ($file, &$remaining): int {
                    if (strlen($contents) > $remaining) {
                        throw new RuntimeException('La taille de la réponse dépasse la limite déclarée.');
                    }
                    $written = $file->write($contents);
                    $remaining -= $written;

                    return $written;
                },
            ]);

            return $transfer($request, $options);
        };
    }

    private function waitForHost(string $host): void
    {
        $host = strtolower($host);
        $now = hrtime(true);
        $interval = $host === 'www.otk-expert.fr' ? 20_000_000_000 : 300_000_000;
        $remaining = ($this->requestStarts[$host] ?? -$interval) + $interval - $now;
        if ($remaining > 0) {
            Sleep::usleep((int) ceil($remaining / 1000));
        }
        $this->requestStarts[$host] = hrtime(true);
    }

    private function invalid(string $key, string $message): ValidationException
    {
        return ValidationException::withMessages(["media.$key" => "Média $key. $message"]);
    }
}
