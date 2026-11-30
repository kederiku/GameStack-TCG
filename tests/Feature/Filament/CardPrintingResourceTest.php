<?php

namespace Tests\Feature\Filament;

use App\Filament\Resources\CardPrintings\Pages\CreateCardPrinting;
use App\Filament\Resources\CardPrintings\Pages\EditCardPrinting;
use App\Filament\Resources\CardPrintings\RelationManagers\CatalogEntriesRelationManager;
use App\Filament\Resources\CardPrintings\RelationManagers\ImagesRelationManager;
use App\Filament\Resources\CardPrintings\RelationManagers\ReferencesRelationManager;
use App\Filament\Resources\CardPrintings\RelationManagers\SurfacesRelationManager;
use App\Filament\Resources\CardPrintings\RelationManagers\TraitsRelationManager;
use App\Filament\Resources\ExpansionEditions\Pages\EditExpansionEdition;
use App\Filament\Resources\ExpansionEditions\RelationManagers\CardsRelationManager;
use App\Models\CardPrinting;
use App\Models\CardTraitTerm;
use App\Models\CardVariantGroup;
use App\Models\User;
use App\Services\CatalogImages;
use App\Support\Localization\AdminPanels;
use Filament\Actions\CreateAction;
use Filament\Actions\EditAction;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Filament\Forms\Components\Repeater;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\Concerns\BuildsCards;
use Tests\TestCase;

class CardPrintingResourceTest extends TestCase
{
    use BuildsCards, DatabaseMigrations;

    protected function setUp(): void
    {
        parent::setUp();
        Filament::setCurrentPanel(Filament::getPanel(AdminPanels::id('fr')));
        $this->actingAs(User::factory()->create(['is_admin' => true]));
    }

    public function test_admin_creates_attaches_copies_and_publishes_real_versions(): void
    {
        $catalog = $this->catalog();
        $edition = $this->edition($this->expansion($catalog));
        $other = $this->edition($this->expansion($catalog, key: 'other'));
        $ja = $this->language('ja');
        $context = ['ownerRecord' => $edition, 'pageClass' => EditExpansionEdition::class];
        Livewire::test(CardsRelationManager::class, $context)->callTableAction('create-simple-card', data: [
            'key' => 'example', 'name' => 'Example', 'reference_language_id' => $ja->id, 'language_id' => $ja->id,
            'number' => 'A-0',
        ])->assertHasNoActionErrors();
        $printing = CardPrinting::query()->sole();
        $this->assertFalse($printing->is_visible);
        $this->assertSame($ja->id, $printing->languages()->sole()->language_id);
        $this->assertSame('A-0', $printing->references()->sole()->value);
        Livewire::test(CardsRelationManager::class, ['ownerRecord' => $other, 'pageClass' => EditExpansionEdition::class])
            ->callTableAction('attach-printing', data: ['printing_id' => $printing->id])->assertHasNoActionErrors();
        $this->assertSame(2, $printing->catalogEntries()->count());
        $page = Livewire::test(EditCardPrinting::class, ['record' => $printing->id]);
        $page->callAction('publish')->assertHasNoActionErrors();
        $this->assertTrue($printing->fresh()->is_visible);
        $source = [['organization' => 'Publisher', 'kind' => 'publisher', 'accessed_on' => '2026-01-01', 'url' => 'https://example.test/card']];
        $page->callAction('add-variant', data: ['key' => 'foil', 'name' => 'Foil', 'sources' => $source])->assertHasNoActionErrors();
        $foil = CardPrinting::query()->where('key', 'foil')->sole();
        $this->assertSame($printing->variant_group_id, $foil->variant_group_id);
        $part = $printing->placements()->sole()->part;
        Livewire::test(EditCardPrinting::class, ['record' => $foil->id])->callAction('create-mechanical-variant', data: [
            'key' => 'revised', 'name' => 'Revised', 'reference_id' => $part->card_id, 'sources' => $source,
        ])->assertHasNoActionErrors();
        $new = CardPrinting::query()->where('key', 'revised')->sole();
        $this->assertNotSame($part->id, $new->placements()->sole()->card_part_id);
        $this->assertDatabaseHas('card_relations', ['type' => 'mechanical_family']);
        $draft = $foil->variantGroup->printings()->create(['key' => 'incomplete', 'name' => 'Incomplete']);
        Livewire::test(EditCardPrinting::class, ['record' => $draft->id])->mountAction('publish')->call('callMountedAction')->assertHasErrors(['data.catalog_entries']);
        $this->assertFalse($draft->fresh()->is_visible);
        $actor = User::factory()->create();
        $this->actingAs($actor);
        Livewire::test(CardsRelationManager::class, $context)->assertForbidden();
        $this->get(AdminPanels::url('card-printings.edit', ['record' => $printing->id], 'en'))->assertForbidden();
    }

    public function test_inline_vocabulary_and_surface_media_use_the_catalogue_pipeline(): void
    {
        $card = $this->cardDefinition();
        $printing = $this->printing($card, $this->edition($this->expansion($this->catalog($card->game))));
        $context = ['ownerRecord' => $printing, 'pageClass' => EditCardPrinting::class];
        $manager = Livewire::test(TraitsRelationManager::class, $context)->mountTableAction(CreateAction::class);
        $manager->mountAction(TestAction::make('createOption')->schemaComponent('finish_id', 'mountedActionSchema0'))
            ->set('mountedActions.1.data.name', 'Foil')->call('callMountedAction')->assertHasNoErrors();
        $term = CardTraitTerm::query()->sole();
        $manager->call('callMountedAction')->assertHasNoErrors();
        $this->assertSame($term->id, $printing->traits()->sole()->term_id);
        $this->assertSame('finish', $term->dimension);
        $page = Livewire::test(CreateCardPrinting::class)->fillForm(['game_id' => $card->game_id, 'name' => 'Draft']);
        $page->mountAction(TestAction::make('createOption')->schemaComponent('variant_group_id', 'form'))
            ->set('mountedActions.0.data.name', 'Other group')->call('callMountedAction')->assertHasNoErrors();
        $page->call('create')->assertHasNoFormErrors();
        $group = CardVariantGroup::query()->where('name', 'Other group')->sole();
        $this->assertSame('Draft', $group->printings()->sole()->name);
        Storage::fake(CatalogImages::diskName());
        $side = $printing->sides()->sole();
        Livewire::test(ImagesRelationManager::class, $context)->callTableAction(CreateAction::class, data: [
            'side_id' => $side->id, 'state_id' => $side->states()->sole()->id,
            'image' => UploadedFile::fake()->image('scan.png', 24, 32),
        ])->assertHasNoActionErrors();
        $image = $printing->images()->sole();
        $this->assertSame($side->id, $image->side_id);
        $this->assertStringEndsWith('.avif', $image->image);
        Storage::disk(CatalogImages::diskName())->assertExists($image->image);
    }

    public function test_stale_surface_translation_survives_a_concurrent_removed_placement_and_rejects_a_forged_identity(): void
    {
        $card = $this->cardDefinition('magic');
        $printing = $this->printing($card, $this->edition($this->expansion($this->catalog($card->game))));
        $side = $printing->sides()->sole();
        $state = $side->states()->sole();
        $extra = $state->placements()->create(['key' => 'other', 'card_part_id' => $card->parts()->sole()->id]);
        $ctx = ['ownerRecord' => $printing, 'pageClass' => EditCardPrinting::class];
        $editor = Livewire::test(SurfacesRelationManager::class, $ctx)->mountTableAction(EditAction::class, $side);
        $extra->delete();
        $editor->set('mountedActions.0.data.translation.locale', 'en')
            ->set('mountedActions.0.data.translation.display_name', 'Front surface')->call('callMountedAction')->assertHasNoActionErrors();
        $this->assertSame('Front surface', $side->refresh()->getTranslation('display_name', 'en'));
        $this->assertModelMissing($extra);
        $editor = Livewire::test(SurfacesRelationManager::class, $ctx)->mountTableAction(EditAction::class, $side);
        $editor->set('mountedActions.0.data.side', 'back')->call('callMountedAction')->assertHasActionErrors(['side']);
        $this->assertSame('front', $side->fresh()->side);
    }

    public function test_printing_language_repeater_and_translations_merge_without_reverting_another_editor(): void
    {
        $card = $this->cardDefinition();
        $printing = $this->printing($card, $this->edition($this->expansion($this->catalog($card->game))));
        $fr = $this->language('fr');
        $ja = $this->language('ja');
        $printing->update(['sources' => [['url' => 'https://example.test/record', 'kind' => 'publisher', 'organization' => 'Source',
            'accessed_on' => '2026-01-01', 'scope' => (object) ['language_id' => $ja->id]]]]);
        $first = Livewire::test(EditCardPrinting::class, ['record' => $printing->id]);
        $second = Livewire::test(EditCardPrinting::class, ['record' => $printing->id]);
        $languages = $first->get('data.languages');
        $languages[] = ['language_id' => $ja->id, 'is_primary' => false, 'sort_order' => 1];
        $sourceKey = array_key_first($first->get('data.sources'));
        $first->set('data.sources.'.$sourceKey.'.organization', 'Revised source')->set('data.languages', $languages)->set('data.name', 'Updated')->call('save')->assertHasNoFormErrors();
        $second->set('data.translation.locale', $fr->code)->set('data.translation.display_name', 'Version française')->call('save')->assertHasNoFormErrors();
        $second->set('data.material', 'Paper')->call('save')->assertHasNoFormErrors();
        $this->assertSame('Updated', $printing->refresh()->name);
        $this->assertSame('Revised source', $printing->sources[0]['organization']);
        $this->assertSame('Version française', $printing->getTranslation('display_name', 'fr'));
        $this->assertSame(2, $printing->languages()->count());

        $second->set('data.key', 'forged')->call('save')->assertHasFormErrors(['key']);
        $this->assertSame('standard', $printing->fresh()->key);
    }

    public function test_admin_edits_back_state_snapshot_and_distribution(): void
    {
        $restore = Repeater::fake();
        try {
            $card = $this->cardDefinition('magic');
            $part = $this->cardPart($card);
            $edition = $this->edition($this->expansion($this->catalog($card->game)));
            $printing = $this->printing($card, $edition);
            $context = ['ownerRecord' => $printing, 'pageClass' => EditCardPrinting::class];
            Livewire::test(SurfacesRelationManager::class, $context)->callTableAction(CreateAction::class, data: [
                'side' => 'back', 'role' => 'standard', 'states' => [
                    ['key' => 'hidden', 'is_default' => true, 'placements' => []],
                    ['key' => 'revealed', 'sort_order' => 1, 'is_default' => false, 'placements' => [[
                        'key' => 'main', 'role' => 'rules', 'orientation' => 0, 'sort_order' => 0, 'card_part_id' => $part->id, 'printed_snapshot' => [
                            'fields' => ['power' => ['status' => 'known', 'value' => '*']], 'blocks' => ['status' => 'absent'],
                        ],
                    ]]],
                ],
            ])->assertHasNoActionErrors();
            $back = $printing->sides()->where('side', 'back')->sole();
            $placement = $back->states()->where('key', 'revealed')->sole()->placements()->sole();
            $this->assertSame('*', $placement->printed_snapshot['fields']['power']['value']);
            $part->update(['name' => 'New name']);
            $this->assertSame(['status' => 'absent'], $placement->fresh()->printed_snapshot['blocks']);
            Livewire::test(SurfacesRelationManager::class, $context)->callTableAction('copy-reference-text', $back, data: ['placement_id' => $placement->id])
                ->assertHasNoActionErrors()->assertNotified(__('printing.copied'));
            $this->assertSame('New name', $placement->fresh()->printed_snapshot['fields']['name']['value'][0]['text']);
            $entry = $printing->catalogEntries()->sole();
            $release = $this->release($edition);
            $writes = [];
            DB::listen(static function (QueryExecuted $query) use (&$writes): void {
                if (str_contains($query->sql, 'for update') || str_starts_with($query->sql, 'update "card_catalog_entries"')) {
                    $writes[] = $query->sql;
                }
            });
            Livewire::test(CatalogEntriesRelationManager::class, $context)->callTableAction(EditAction::class, $entry, data: [
                'sort_order' => 7, 'distributions' => [['release_id' => $release->id], ['product' => 'Deck', 'announced_period' => 'Winter']],
            ])->assertHasNoActionErrors();
            $releaseLock = array_find_key($writes, fn (string $sql): bool => str_contains($sql, 'from "expansion_releases"'));
            $entryWrite = array_find_key($writes, fn (string $sql): bool => str_starts_with($sql, 'update "card_catalog_entries"'));
            $this->assertNotNull($releaseLock);
            $this->assertNotNull($entryWrite);
            $this->assertLessThan($entryWrite, $releaseLock);
            $this->assertSame(2, $entry->distributions()->count());
            $this->assertNull($entry->distributions()->where('release_id', $release->id)->sole()->channel);
            foreach (['A', 'B'] as $value) {
                Livewire::test(ReferencesRelationManager::class, $context)->callTableAction(CreateAction::class, data: ['type' => 'number', 'value' => $value])
                    ->assertHasNoActionErrors();
            }
            $this->assertSame(2, $printing->references()->count());
            $stale = Livewire::test(SurfacesRelationManager::class, $context)->mountTableAction(EditAction::class, $back);
            $placement->refresh()->update(['printed_snapshot' => ['version' => 1, 'fields' => [], 'blocks' => ['status' => 'unknown']]]);
            $states = $stale->get('mountedActions.0.data.states');
            $state = array_key_first(array_filter($states, fn (array $row): bool => $row['key'] === 'revealed'));
            $stale->set('mountedActions.0.data.states.'.$state.'.placements', [])->set('mountedActions.0.data.name', 'Unsaved')
                ->call('callMountedAction')->assertHasActionErrors()->assertSet('mountedActions.0.data.name', 'Unsaved');
            $this->assertModelExists($placement);
            $this->assertNull($back->fresh()->name);
        } finally {
            $restore();
        }
    }
}
