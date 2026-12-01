<?php

namespace Tests\Feature\Cards;

use App\Models\Card;
use App\Models\CardAssembly;
use App\Models\CardImage;
use App\Models\CardPrinting;
use App\Models\CardVariantGroup;
use App\Models\ExpansionEdition;
use App\Models\Game;
use App\Services\CatalogImages;
use Database\Seeders\ContentLanguagesSeeder;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\Concerns\BuildsCatalog;
use Tests\Concerns\UsesIsolatedSchema;
use Tests\TestCase;

class CardDemoSeederTest extends TestCase
{
    use BuildsCatalog;
    use UsesIsolatedSchema;

    protected function setUp(): void
    {
        parent::setUp();
        $this->createIsolatedSchema();
        $this->artisan('migrate', ['--seed' => true, '--seeder' => ContentLanguagesSeeder::class])->assertSuccessful();
        config(['game-images.disk' => 'public']);
        Storage::fake('public');
    }

    public function test_production_refuses_the_command_before_any_import(): void
    {
        $this->app->instance('env', 'production');

        $this->artisan('cards:seed-demo')->expectsOutputToContain('local')->assertFailed();

        $this->assertSame(0, Game::count());
        $this->assertSame(0, Card::count());
        $this->assertSame([], CatalogImages::disk()->allFiles());
    }

    public function test_missing_parents_are_listed_without_creating_any_examples(): void
    {
        $this->parents();
        $this->findEdition('riftbound', 'radiance')->delete();
        Game::query()->where('slug', 'cyberpunk')->update(['card_profile_key' => null]);
        Card::creating(fn () => $this->fail('Parent preflight must precede every card insert.'));
        $existingFiles = CatalogImages::disk()->allFiles();

        $this->artisan('cards:seed-demo')
            ->expectsOutputToContain('riftbound/international/radiance/en')
            ->expectsOutputToContain('cyberpunk')
            ->assertFailed();

        $this->assertSame(0, Card::count());
        $this->assertSame($existingFiles, CatalogImages::disk()->allFiles());
    }

    public function test_demo_lifecycle_on_the_real_reference_catalogue(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->assertSame(12, Game::count());
        $this->assertSame(0, CardPrinting::count());
        $this->assertSame(0, CardImage::count());
        $editionIds = ExpansionEdition::orderBy('id')->pluck('id')->all();

        $this->artisan('cards:seed-demo')->assertSuccessful();

        $this->assertSame(12, Game::count());
        $this->assertSame($editionIds, ExpansionEdition::orderBy('id')->pluck('id')->all());
        $this->assertSourcedExamples();
        $this->assertRerunRetainsEdits();
        $this->assertRerunRestoresMissingRecords();
        $this->assertRerunRestoresMissingBack(visible: true);
        $this->assertRerunRestoresMissingBack(visible: false);
    }

    private function assertSourcedExamples(): void
    {
        $this->assertSame(23, CardPrinting::count());
        $this->assertSame(23, CardPrinting::where('is_visible', true)->count());
        $this->assertSame(12, CardPrinting::query()->distinct()->count('game_id'));
        $vUnion = CardAssembly::where('profile', 'v_union')->sole();
        $meld = CardAssembly::where('profile', 'custom')->sole();
        $this->assertSame(4, $vUnion->members()->count());
        $this->assertSame(['top', 'bottom'], $meld->custom_slots);
        foreach ([$vUnion, $meld] as $assembly) {
            $result = $assembly->resultCard->parts()->sole();
            foreach ($assembly->members()->with(['placement', 'printing'])->get() as $member) {
                $this->assertSame($result->id, $member->placement->card_part_id);
                $this->assertSame($member->slot, $member->placement->fragment_key);
                $this->assertSame('demonstration', $member->printing->images()->where('state_id', $member->placement->state_id)->sole()->kind);
            }
        }
        foreach ($meld->members()->with('printing.game')->get() as $member) {
            $this->get('/en/'.$member->printing->game->slug.'/cards/printings/'.$member->printing->key.'?assembly='.$meld->key)
                ->assertOk()->assertInertia(fn (Assert $page) => $page
                ->where('card.assemblies.0.result.0.abilities', function ($abilities): bool {
                    $this->assertSame(['static', ...array_fill(0, 5, 'loyalty')], $abilities->pluck('kind')->all());
                    $this->assertSame([null, '+2', '+1', '0', '−3', '−10'], $abilities->pluck('value')->all());
                    foreach (['two loyalty', 'gain 2 life', 'discard', 'Soldier', 'Exile', 'indestructible'] as $i => $phrase) {
                        $this->assertStringContainsString($phrase, $abilities[$i]['text']['value']);
                    }

                    return true;
                }));
        }
        $nami = CardPrinting::query()->where('key', 'like', 'demo-nami-%')->with('references')->get();
        $this->assertCount(2, $nami);
        $this->assertSame(['OP01-016', 'OP01-016'], $nami->map(fn (CardPrinting $printing) => $printing->references->sole()->value)->all());
        $this->assertCount(1, $nami->pluck('variant_group_id')->unique());
        $this->assertSame(2, $this->printing('demo-luke-skywalker')->sides()->count());
        $this->assertSame(2, $this->printing('demo-cruel-somnophage')->sides()->sole()->states()->sole()->placements()->count());
        $this->assertSame('absent', $this->printing('demo-raging-onslaught-red')->placements()->sole()->printed_snapshot['blocks']['status']);
        $hyouzou = $this->printing('demo-hyouzou')->placements()->sole();
        $this->assertSame(['Merfolk'], $hyouzou->part->characteristics['types']);
        $this->assertSame('Fish-Man', $hyouzou->printed_snapshot['fields']['types']['value'][0]['text']);
        $image = $this->printing('demo-floor-it')->images()->sole();
        $this->assertSame('demonstration', $image->kind);
        $this->assertSame('image/avif', getimagesizefromstring(CatalogImages::disk()->get($image->image))['mime']);
    }

    private function assertRerunRetainsEdits(): void
    {
        $printing = $this->printing('demo-floor-it');
        $printing->update(['name' => 'Retouche manuelle', 'is_visible' => false]);
        $ability = $printing->placements()->sole()->part->abilities()->sole();
        $ability->update(['reference_text' => 'Texte édité à la main.']);
        $image = $this->saveCatalog($printing->images()->sole(), [
            'image' => UploadedFile::fake()->image('manuel.png', 24, 32),
            'kind' => 'provided',
            'role' => 'replacement',
        ]);
        $result = CardAssembly::where('profile', 'custom')->sole()->resultCard->parts()->sole();
        $edited = $result->abilities()->where('key', 'demo-loyalty')->sole();
        $edited->update(['reference_text' => 'Manual static ability summary.']);
        $removed = $result->abilities()->where('key', 'demo-loyalty-draw')->sole();
        $removed->delete();
        $manualPath = $image->image;
        $initialIds = CardPrinting::orderBy('id')->pluck('id')->all();
        $initialCount = count($initialIds);
        $initialImageIds = CardImage::orderBy('id')->pluck('id')->all();
        $files = CatalogImages::disk()->allFiles();

        $this->artisan('cards:seed-demo')->assertSuccessful();

        $this->assertSame('Manual static ability summary.', $edited->fresh()->reference_text);
        $this->assertNotSame($removed->id, $result->abilities()->where('key', 'demo-loyalty-draw')->sole()->id);
        $this->assertSame($initialIds, CardPrinting::orderBy('id')->pluck('id')->all());
        $this->assertSame($initialCount, CardPrinting::count());
        $this->assertSame('Retouche manuelle', $printing->fresh()->name);
        $this->assertSame('Texte édité à la main.', $ability->fresh()->reference_text);
        $this->assertSame($manualPath, $image->fresh()->image);
        $this->assertFalse($printing->fresh()->is_visible);
        $this->assertSame($initialImageIds, CardImage::orderBy('id')->pluck('id')->all());
        $this->assertSame($files, CatalogImages::disk()->allFiles());
    }

    private function assertRerunRestoresMissingRecords(): void
    {
        $printing = $this->printing('demo-nami-parallel');
        $neighbor = $this->printing('demo-nami-standard');
        $neighbor->update(['name' => 'Autre nom', 'is_visible' => false]);
        $neighborMedia = $neighbor->images()->sole();
        $missingAbility = $neighbor->placements()->sole()->part->abilities()->sole();
        $missingAbility->delete();
        $printing->delete();

        $this->artisan('cards:seed-demo')->assertSuccessful();

        $this->assertSame(23, CardPrinting::count());
        $this->assertNotSame($printing->id, $this->printing('demo-nami-parallel')->id);
        $this->assertSame('Autre nom', $neighbor->fresh()->name);
        $this->assertFalse($neighbor->fresh()->is_visible);
        $this->assertSame($neighborMedia->id, $neighbor->images()->sole()->id);
        $this->assertNotSame($missingAbility->id, $neighbor->placements()->sole()->part->abilities()->sole()->id);
    }

    private function assertRerunRestoresMissingBack(bool $visible): void
    {
        $printing = $this->printing('demo-luke-skywalker');
        $front = $printing->sides()->where('side', 'front')->sole();
        $frontImage = $printing->images()->where('side_id', $front->id)->sole();
        $back = $printing->sides()->where('side', 'back')->sole();
        $state = $back->states()->sole();
        $part = $state->placements()->sole()->part;

        $sources = [[
            'url' => 'https://example.com/manual-luke', 'kind' => 'observation', 'organization' => 'Correction manuelle',
            'accessed_on' => '2026-11-30', 'scope' => ['language_id' => $this->language('de', 'Deutsch')->id],
        ]];
        $printing->update(['is_visible' => false, 'name' => 'Luke retouché', 'sources' => $sources]);
        $printing->images()->where('side_id', $back->id)->sole()->delete();
        $state->placements()->sole()->delete();
        $state->delete();
        $back->delete();
        $printing->update(['is_visible' => $visible]);
        $this->assertSame($visible, $printing->fresh()->is_visible);
        $this->assertSame(1, $printing->sides()->count());

        $locks = [];
        if ($visible) {
            $this->assertBackRepairRollsBack($printing);
            DB::listen(function (QueryExecuted $query) use (&$locks): void {
                if (str_ends_with($query->sql, 'for update')) {
                    if (str_contains($query->sql, 'from "languages"') && in_array('de', $query->bindings, true)) {
                        $locks[] = 'de';
                    } elseif (str_contains($query->sql, 'from "games"')) {
                        $locks[] = 'game';
                    }
                }
            });
        }
        $result = Artisan::call('cards:seed-demo');
        $this->assertSame(0, $result, Artisan::output());
        if ($visible) {
            $this->assertSame(['de', 'game'], array_slice(array_values(array_unique($locks)), 0, 2));
        }

        $restored = $printing->sides()->where('side', 'back')->sole();
        $restoredState = $restored->states()->sole();
        $this->assertNotSame($back->id, $restored->id);
        $this->assertTrue($restoredState->is_default);
        $this->assertSame($part->id, $restoredState->placements()->sole()->card_part_id);
        $image = $printing->images()->where('side_id', $restored->id)->sole();
        $this->assertSame($restoredState->id, $image->state_id);
        $this->assertSame('demonstration', $image->kind);
        CatalogImages::disk()->assertExists($image->image);
        $currentFrontImage = $printing->images()->where('side_id', $front->id)->sole();
        $this->assertSame($frontImage->id, $currentFrontImage->id);
        $this->assertSame($frontImage->image, $currentFrontImage->image);
        $this->assertSame('Luke retouché', $printing->fresh()->name);
        $this->assertEquals($sources, $printing->fresh()->sources);
        $this->assertSame($visible, $printing->fresh()->is_visible);
    }

    private function assertBackRepairRollsBack(CardPrinting $printing): void
    {
        $files = CatalogImages::disk()->allFiles();
        $cancel = true;
        CardImage::creating(function (CardImage $image) use ($printing, &$cancel): void {
            if ($cancel && $image->printing_id === $printing->id) {
                $this->assertFalse($printing->fresh()->is_visible);
                $this->assertSame(2, $printing->sides()->count());
                throw ValidationException::withMessages(['image' => 'Réparation interrompue.']);
            }
        });

        $this->artisan('cards:seed-demo')->expectsOutputToContain('Réparation interrompue.')->assertFailed();
        $cancel = false;

        $this->assertTrue($printing->fresh()->is_visible);
        $this->assertSame(1, $printing->sides()->count());
        $this->assertSame($files, CatalogImages::disk()->allFiles());
    }

    public function test_reassigned_reserved_printing_is_reported_before_any_missing_records_are_added(): void
    {
        $this->parents();
        $game = Game::where('slug', 'cyberpunk')->sole();
        $initialGroup = CardVariantGroup::create(['game_id' => $game->id, 'key' => 'demo-floor-it', 'name' => 'Floor It']);
        $printing = CardPrinting::create([
            'key' => 'demo-floor-it', 'variant_group_id' => $initialGroup->id, 'name' => 'Floor It', 'language_mode' => 'known',
        ]);
        $group = CardVariantGroup::create(['game_id' => $game->id, 'key' => 'manual-group', 'name' => 'Manual']);
        $printing->update(['variant_group_id' => $group->id]);
        CardPrinting::creating(fn () => $this->fail('Conflict preflight must precede every printing insert.'));
        $files = CatalogImages::disk()->allFiles();

        $this->artisan('cards:seed-demo')->expectsOutputToContain('demo-floor-it')->assertFailed();

        $this->assertSame(1, CardPrinting::count());
        $this->assertSame(0, Card::count());
        $this->assertSame($group->id, $printing->fresh()->variant_group_id);
        $this->assertSame($files, CatalogImages::disk()->allFiles());
    }

    public function test_a_late_write_failure_rolls_back_the_new_printings_and_media(): void
    {
        $this->parents();
        $existingFiles = CatalogImages::disk()->allFiles();
        CardPrinting::creating(function (CardPrinting $printing) use ($existingFiles): void {
            if ($printing->key === 'demo-cruel-somnophage') {
                $this->assertGreaterThan(0, CardImage::count());
                $this->assertNotSame($existingFiles, CatalogImages::disk()->allFiles());
                throw ValidationException::withMessages(['printing' => 'Écriture de test interrompue.']);
            }
        });

        $this->artisan('cards:seed-demo')->expectsOutputToContain('Écriture de test interrompue.')->assertFailed();

        $this->assertSame(0, Card::count());
        $this->assertSame(0, CardPrinting::count());
        $this->assertSame(0, CardImage::count());
        $this->assertSame($existingFiles, CatalogImages::disk()->allFiles());
    }

    private function parents(): void
    {
        $parents = [
            'pokemon' => ['international', 'en', ['swsh-black-star-promos']],
            'magic' => ['international', 'en', ['the-brothers-war', 'wilds-of-eldraine']],
            'flesh-and-blood' => ['international', 'en', ['welcome-to-rathe']],
            'altered' => ['international', 'fr', ['beyond-the-gates']],
            'lorcana' => ['international', 'en', ['first-chapter']],
            'final-fantasy-tcg' => ['opus', 'en', ['dreamlike-oceans']],
            'naruto-mythos' => ['international', 'en', ['konoha-shido']],
            'riftbound' => ['international', 'en', ['radiance']],
            'yu-gi-oh' => ['tcg', 'en', ['darkwing-blast']],
            'star-wars-unlimited' => ['international', 'en', ['spark-of-rebellion']],
            'one-piece' => ['international', 'en', ['romance-dawn', 'wings-of-the-captain']],
            'cyberpunk' => ['international', 'en', ['welcome-to-night-city']],
        ];
        foreach ($parents as $slug => [$catalogKey, $code, $expansions]) {
            $game = Game::factory()->create(['slug' => $slug, 'card_profile_key' => $slug]);
            $catalog = $this->catalog($game, key: $catalogKey);
            foreach ($expansions as $expansionKey) {
                $this->edition($this->expansion($catalog, key: $expansionKey), $this->language($code));
            }
        }
    }

    private function findEdition(string $game, string $expansion): ExpansionEdition
    {
        return ExpansionEdition::query()
            ->whereHas('expansion.catalog.game', fn ($query) => $query->where('slug', $game))
            ->whereHas('expansion', fn ($query) => $query->where('key', $expansion))
            ->whereHas('language', fn ($query) => $query->where('code', 'en'))
            ->sole();
    }

    private function printing(string $key): CardPrinting
    {
        return CardPrinting::query()->where('key', $key)->sole();
    }
}
