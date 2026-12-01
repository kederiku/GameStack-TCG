<?php

namespace Tests\Feature\Cards;

use App\Models\Card;
use App\Models\CardPrinting;
use App\Models\Game;
use Database\Seeders\CardRealSeeder;
use Database\Seeders\Cards\CardSeedWriter;
use Database\Seeders\Cards\RealCardManifest;
use Database\Seeders\Cards\RealCardMedia;
use Database\Seeders\ContentLanguagesSeeder;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\Concerns\BuildsCatalog;
use Tests\TestCase;

class CardRealSeederTest extends TestCase
{
    use BuildsCatalog;
    use RefreshDatabase;

    private string $cache;

    protected function setUp(): void
    {
        parent::setUp();

        Http::preventStrayRequests();
        config(['game-images.disk' => 'public']);
        Storage::fake('public');
        $this->cache = Storage::fake('real-card-seeder')->path('cards-real');
        $this->seed(ContentLanguagesSeeder::class);

        $game = Game::factory()->create(['slug' => 'lorcana', 'card_profile_key' => 'lorcana']);
        $catalog = $this->catalog($game, key: 'synthetic-catalog');
        $expansion = $this->expansion($catalog, key: 'synthetic-expansion');
        $this->edition($expansion, $this->language('ja', '日本語'));
    }

    #[TestWith(['cards:seed-real'])]
    #[TestWith(['cards:prepare-real'])]
    public function test_commands_refuse_to_run_in_production(string $command): void
    {
        Http::fake([]);
        $this->bindSeeder($this->fixture());
        $this->app->instance('env', 'production');

        $this->artisan($command)->expectsOutputToContain('environnement local')->assertFailed();

        $this->assertDatabaseCount('cards', 0);
        $this->assertDirectoryDoesNotExist($this->cache);
        $this->assertSame([], Storage::disk('public')->allFiles());
        Http::assertNothingSent();
    }

    #[TestWith([false])]
    #[TestWith([true])]
    public function test_invalid_cache_blocks_every_card_write_and_reports_how_to_prepare_it(bool $corrupt): void
    {
        Http::fake([]);
        $manifest = $this->fixture();
        $first = $manifest['media']['synthetic-front'];
        $secondBody = $this->png(40);
        $second = [...$first, 'width' => 40, 'sha256' => hash('sha256', $secondBody), 'bytes' => strlen($secondBody)];
        $manifest['media']['second-front'] = $second;
        $printing = $manifest['batches'][0]['printings']['synthetic-card-ja'];
        $printing['source_identity']['identifier'] = $printing['number'] = '008b';
        $printing['images']['front'] = 'second-front';
        $manifest['batches'][0]['printings']['second-card-ja'] = $printing;
        $manifest['coverage']['lorcana']['ja']['count'] = 2;
        $this->bindSeeder($manifest, 2);
        mkdir($this->cache);
        file_put_contents($this->path($first), $this->png());
        if ($corrupt) {
            file_put_contents($this->path($second), 'bad data');
        }
        Card::creating(fn () => $this->fail('A card write started before the entire cache was verified.'));

        $this->artisan('cards:seed-real')->expectsOutputToContain('second-front')->assertFailed();
        $this->artisan('cards:seed-real')->expectsOutputToContain('make prepare-cards-real')->assertFailed();

        $this->assertDatabaseCount('cards', 0);
        $this->assertSame([], Storage::disk('public')->allFiles());
        Http::assertNothingSent();
    }

    public function test_preparation_fills_local_cache_before_an_offline_seed_stores_the_image_and_its_provenance(): void
    {
        $manifest = $this->fixture();
        $asset = $manifest['media']['synthetic-front'];
        Http::fake([$asset['url'] => Http::sequence()->push($this->png())]);
        $seeder = $this->bindSeeder($manifest);

        $this->artisan('cards:prepare-real')->assertSuccessful();

        $this->assertSame($this->png(), file_get_contents($this->path($asset)));
        $this->assertDatabaseCount('cards', 0);
        $this->assertSame([], Storage::disk('public')->allFiles());

        $this->artisan('cards:seed-real')->assertSuccessful();

        Http::assertSentCount(1);
        $this->assertSame(['lorcana' => ['ja' => ['resolved' => 1, 'created' => 1, 'reused' => 0, 'preserved' => 0]]], $seeder->report());
        $printing = CardPrinting::where('key', 'real-synthetic-card-ja')->sole();
        $image = $printing->images()->sole();
        Storage::disk('public')->assertExists($image->image);
        $this->assertSame('scan', $image->kind);
        $this->assertSame('card-face', $image->role);
        $this->assertSame('Synthetic fixture', $image->credit);
        $this->assertSame('Synthetic card', $image->getTranslation('alt_text', 'en'));
        $this->assertSame($asset['sources'][0]['url'], $image->sources[0]['url']);
        $this->assertSame($this->language('ja')->id, $image->sources[0]['scope']['language_id']);
    }

    public function test_manifest_counts_are_validated_before_preparation_or_seed(): void
    {
        Http::fake([]);
        $this->bindSeeder($this->fixture(), 2);

        $this->artisan('cards:prepare-real')->assertFailed();
        $this->artisan('cards:seed-real')->assertFailed();

        $this->assertDatabaseCount('cards', 0);
        $this->assertDirectoryDoesNotExist($this->cache);
        Http::assertNothingSent();
    }

    public function test_default_catalogue_supports_the_complete_offline_real_seed(): void
    {
        Http::fake([]);
        $this->assertFileExists(database_path('seeders/data/cards-real.php'));
        $manifest = RealCardManifest::load();
        $this->seed(DatabaseSeeder::class);

        $body = $this->png();
        $fixture = ['bytes' => strlen($body), 'sha256' => hash('sha256', $body), 'width' => 30, 'height' => 42, 'mime' => 'image/png'];
        $manifest['media'] = array_map(fn (array $asset): array => [...$asset, ...$fixture], $manifest['media']);
        mkdir($this->cache);
        file_put_contents($this->path($fixture), $body);
        $seeder = $this->bindSeeder($manifest, null);

        $this->artisan('cards:seed-real')->assertSuccessful();

        $this->assertDatabaseCount('card_printings', 600);
        $this->assertDatabaseCount('card_images', 602);
        foreach ($seeder->report() as $languages) {
            $this->assertSame(50, array_sum(array_column($languages, 'created')));
        }
        $this->assertCount(12, $seeder->report());
        Http::assertNothingSent();
    }

    private function bindSeeder(array $manifest, ?int $count = 1): CardRealSeeder
    {
        $seeder = new class(app(CardSeedWriter::class), new RealCardMedia($this->cache), $manifest, $count) extends CardRealSeeder
        {
            public function __construct(CardSeedWriter $writer, RealCardMedia $media, private readonly array $fixture, private readonly ?int $count)
            {
                parent::__construct($writer, $media);
            }

            protected function loadManifest(): array
            {
                return $this->fixture;
            }

            protected function expectedPerGame(): array
            {
                return $this->count === null ? parent::expectedPerGame() : ['lorcana' => $this->count];
            }
        };
        $this->app->instance(CardRealSeeder::class, $seeder);

        return $seeder;
    }

    private function fixture(): array
    {
        $manifest = require __DIR__.'/../../Fixtures/Cards/real-seed/synthetic-manifest.php';
        $body = $this->png();
        $manifest['media']['synthetic-front'] = [
            ...$manifest['media']['synthetic-front'],
            'bytes' => strlen($body), 'sha256' => hash('sha256', $body), 'width' => 30, 'height' => 42,
        ];

        return $manifest;
    }

    private function png(int $width = 30): string
    {
        return UploadedFile::fake()->image('synthetic.png', $width, 42)->get();
    }

    private function path(array $asset): string
    {
        return $this->cache.'/'.$asset['sha256'].'.png';
    }
}
