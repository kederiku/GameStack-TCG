<?php

namespace Tests\Feature\Cards;

use App\Models\Card;
use App\Models\CardImage;
use App\Models\CardPrinting;
use App\Models\CardPrintingTrait;
use App\Models\CardTraitTerm;
use App\Models\Game;
use App\Support\Cards\PublicCards;
use Database\Seeders\CardRealSeeder;
use Database\Seeders\Cards\CardSeedWriter;
use Database\Seeders\Cards\RealCardManifest;
use Database\Seeders\Cards\RealCardMedia;
use Database\Seeders\ContentLanguagesSeeder;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Mockery;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\Concerns\BuildsCatalog;
use Tests\Concerns\UsesIsolatedSchema;
use Tests\TestCase;

#[Group('catalog-seeders')]
class CardRealSeederTest extends TestCase
{
    use BuildsCatalog;
    use UsesIsolatedSchema;

    private string $cache;

    protected function setUp(): void
    {
        parent::setUp();

        $this->createIsolatedSchema();
        $this->artisan('migrate', ['--seed' => true, '--seeder' => ContentLanguagesSeeder::class])->assertSuccessful();
        Http::preventStrayRequests();
        config(['game-images.disk' => 'public']);
        Storage::fake('public');
        $this->cache = Storage::fake('real-card-seeder')->path('cards-real');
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

    public function test_complete_offline_real_seed_coexists_with_demos_and_preserves_ids_media_and_edits(): void
    {
        Http::fake([]);
        $manifest = RealCardManifest::load();
        $this->seed(DatabaseSeeder::class);
        $this->artisan('cards:seed-demo')->assertSuccessful();
        $demoPrintings = CardPrinting::where('key', 'like', 'demo-%')->orderBy('id');
        $demoRows = $demoPrintings->get()->toArray();
        $demoImageRows = CardImage::orderBy('id')->get()->toArray();
        $demoImages = CardImage::whereIn('id', array_column($demoImageRows, 'id'))->orderBy('id');
        $this->assertCount(23, $demoRows);
        $this->assertCount(28, $demoImageRows);

        $body = $this->png();
        $fixture = ['bytes' => strlen($body), 'sha256' => hash('sha256', $body), 'width' => 30, 'height' => 42, 'mime' => 'image/png'];
        $manifest['media'] = array_map(fn (array $asset): array => [...$asset, ...$fixture], $manifest['media']);
        mkdir($this->cache);
        file_put_contents($this->path($fixture), $body);
        $seeder = $this->bindSeeder($manifest, null);

        $this->artisan('cards:seed-real')->assertSuccessful();

        $this->assertDatabaseCount('card_printings', 623);
        $this->assertDatabaseCount('card_images', 602 + count($demoImageRows));
        $expectedFirst = $expectedSecond = [];
        foreach ($manifest['coverage'] as $game => $languages) {
            foreach ($languages as $code => $coverage) {
                if ($coverage['status'] === 'included') {
                    $count = $coverage['count'];
                    $expectedFirst[$game][$code] = ['resolved' => $count, 'created' => $count, 'reused' => 0, 'preserved' => 0];
                    $expectedSecond[$game][$code] = ['resolved' => $count, 'created' => 0, 'reused' => $count, 'preserved' => 0];
                }
            }
            $this->assertSame(50, array_sum(array_column($expectedFirst[$game], 'created')));
        }
        $this->assertCount(12, $seeder->report());
        $this->assertEquals($expectedFirst, $seeder->report());
        $this->assertSame($demoRows, $demoPrintings->get()->toArray());
        $this->assertSame($demoImageRows, $demoImages->get()->toArray());
        Storage::disk('public')->assertExists(array_column($demoImageRows, 'image'));

        $rainbow = CardPrinting::where('key', 'real-flesh-and-blood-bright-lights-fr-fr-evo013-rf')->sole();
        $cold = CardPrinting::where('key', 'real-flesh-and-blood-bright-lights-fr-fr-evo013-cf')->sole();
        $edition = $rainbow->catalogEntries()->sole()->edition;
        $public = app(PublicCards::class);
        $finishes = array_column($public->facets($edition, 'fr')['finishes'], 'key', 'name');
        foreach ([['Rainbow Foil', 'rainbow-foil', $rainbow], ['Cold Foil', 'cold-foil', $cold]] as [$label, $token, $variant]) {
            $this->assertArrayHasKey($label, $finishes);
            $this->assertSame([$variant->id], $public->forEdition($edition, ['finish' => $finishes[$label]])->getCollection()->modelKeys());
            $this->assertSame($token, $variant->references()->where('type', 'source-finish')->sole()->value);
        }
        $manual = $this->saveCatalog(new CardTraitTerm, [
            'game_id' => $cold->game_id, 'dimension' => 'finish', 'key' => 'custom-finish', 'name' => 'Finition vérifiée en magasin',
        ]);
        $assignment = $this->saveCatalog(new CardPrintingTrait, ['printing_id' => $cold->id, 'term_id' => $manual->id]);

        $printing = CardPrinting::where('key', 'real-lorcana-first-chapter-fr-1')->sole();
        $this->saveCatalog($printing, ['name' => 'Nom retouché', 'is_visible' => false]);
        $image = $this->saveCatalog($printing->images()->sole(), [
            'image' => UploadedFile::fake()->image('retouche.png', 25, 30),
        ]);
        $ids = $this->cardGraphIds();
        $files = Storage::disk('public')->allFiles();
        $editedImageBytes = Storage::disk('public')->get($image->image);
        $this->assertIsString($editedImageBytes);

        $this->artisan('cards:seed-real')->assertSuccessful();

        $expectedSecond['lorcana']['fr']['preserved'] = 1;
        $this->assertEquals($expectedSecond, $seeder->report());
        $this->assertSame($ids, $this->cardGraphIds());
        $this->assertSame($manual->id, $assignment->fresh()->term_id);
        $this->assertCount(2, $cold->traits()->where('dimension', 'finish')->get());
        $this->assertSame([$cold->id], $public->forEdition($edition, ['finish' => $manual->key])->getCollection()->modelKeys());
        $this->assertSame($files, Storage::disk('public')->allFiles());
        $this->assertSame('Nom retouché', $printing->fresh()->name);
        $this->assertFalse($printing->fresh()->is_visible);
        $this->assertSame($image->image, $printing->images()->sole()->image);
        $this->assertSame($editedImageBytes, Storage::disk('public')->get($image->image));
        $this->assertSame($demoRows, $demoPrintings->get()->toArray());
        $this->assertSame($demoImageRows, $demoImages->get()->toArray());
        Http::assertNothingSent();
    }

    public function test_offline_rerun_recreates_a_physically_deleted_printing_and_face_image(): void
    {
        Http::fake([]);
        $manifest = $this->fixtureWithPrintings('008b');
        $this->cacheFixture($manifest);
        $seeder = $this->bindSeeder($manifest, 2);
        $this->artisan('cards:seed-real')->assertSuccessful();
        $existing = CardPrinting::where('key', 'real-synthetic-card-ja')->sole();
        $deletedImage = $existing->images()->sole();
        $deleted = CardPrinting::where('key', 'real-synthetic-008b-ja')->sole();
        $deletedImage->delete();
        $deleted->delete();

        $this->artisan('cards:seed-real')->assertSuccessful();

        $this->assertSame(['lorcana' => ['ja' => ['resolved' => 2, 'created' => 1, 'reused' => 1, 'preserved' => 0]]], $seeder->report());
        $this->assertSame($existing->id, CardPrinting::where('key', $existing->key)->sole()->id);
        $this->assertNotSame($deletedImage->id, $existing->images()->sole()->id);
        $this->assertNotSame($deleted->id, CardPrinting::where('key', $deleted->key)->sole()->id);
        Storage::disk('public')->assertExists(CardImage::pluck('image')->all());
        Storage::disk('public')->assertMissing($deletedImage->image);
        Http::assertNothingSent();
    }

    public function test_failed_image_write_rolls_back_the_real_seed_and_cleans_only_new_media(): void
    {
        Http::fake([]);
        $manifest = $this->fixture();
        $this->cacheFixture($manifest);
        $this->bindSeeder($manifest);
        $this->artisan('cards:seed-real')->assertSuccessful();
        $image = $this->saveCatalog(CardImage::sole(), ['image' => UploadedFile::fake()->image('manuel.png', 25, 30)]);
        $ids = $this->cardGraphIds();
        $disk = Storage::disk('public');
        $files = $disk->allFiles();
        $retouchedBytes = $disk->get($image->image);
        $this->assertIsString($retouchedBytes);

        $attempts = [];
        $failingDisk = Mockery::mock($disk)->makePartial();
        $failingDisk->shouldReceive('put')->andReturnUsing(function (string $path, string $contents, mixed $options) use (&$attempts, $disk): bool {
            $attempts[] = $path;
            if (count($attempts) === 2) {
                $this->assertTrue($disk->put($path, 'Partial write', $options));

                return false;
            }

            return $disk->put($path, $contents, $options);
        });
        Storage::set('public', $failingDisk);
        $seeder = $this->bindSeeder($this->fixtureWithPrintings('008b', '009c'), 3);

        $this->artisan('cards:seed-real')->expectsOutput(__('validation.images.save-image'))->assertFailed();

        $this->assertCount(2, $attempts);
        $disk->assertMissing($attempts);
        $this->assertSame($files, $disk->allFiles());
        $this->assertSame($image->image, CardImage::sole()->image);
        $this->assertSame($retouchedBytes, $disk->get($image->image));
        $this->assertSame($ids, $this->cardGraphIds());
        $this->assertSame([], $seeder->report());
        Http::assertNothingSent();
    }

    /** @return array<string, list<int>> */
    private function cardGraphIds(): array
    {
        $tables = [
            'cards', 'card_parts', 'card_abilities', 'card_relations', 'card_variant_groups',
            'card_printings', 'card_printing_languages', 'card_printing_sides', 'card_printing_states',
            'card_printing_parts', 'card_references', 'card_trait_terms', 'card_printing_traits',
            'card_printing_relations', 'card_catalog_entries', 'card_distributions', 'card_assemblies',
            'card_assembly_members', 'card_images',
        ];
        $ids = [];
        foreach ($tables as $table) {
            $ids[$table] = DB::table($table)->orderBy('id')->pluck('id')->all();
        }

        return $ids;
    }

    private function fixtureWithPrintings(string ...$numbers): array
    {
        $manifest = $this->fixture();
        $printing = $manifest['batches'][0]['printings']['synthetic-card-ja'];
        foreach ($numbers as $number) {
            $printing['source_identity']['identifier'] = $printing['number'] = $number;
            $manifest['batches'][0]['printings']['synthetic-'.$number.'-ja'] = $printing;
        }
        $manifest['coverage']['lorcana']['ja']['count'] = 1 + count($numbers);

        return $manifest;
    }

    private function cacheFixture(array $manifest): void
    {
        mkdir($this->cache);
        file_put_contents($this->path($manifest['media']['synthetic-front']), $this->png());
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
