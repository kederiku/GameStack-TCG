<?php

namespace Tests\Feature\Filament;

use App\Filament\Resources\CardPrintings\CardPrintingResource;
use App\Filament\Resources\CardPrintings\Pages\CreateCardPrinting;
use App\Filament\Resources\CardPrintings\Pages\EditCardPrinting;
use App\Filament\Resources\CardPrintings\RelationManagers\CatalogEntriesRelationManager;
use App\Filament\Resources\CardPrintings\RelationManagers\ImagesRelationManager;
use App\Filament\Resources\CardPrintings\RelationManagers\PrintingRelationsRelationManager;
use App\Filament\Resources\CardPrintings\RelationManagers\ReferencesRelationManager;
use App\Filament\Resources\CardPrintings\RelationManagers\SurfacesRelationManager;
use App\Filament\Resources\CardPrintings\RelationManagers\TraitsRelationManager;
use App\Filament\Resources\ExpansionEditions\Pages\EditExpansionEdition;
use App\Filament\Resources\ExpansionEditions\RelationManagers\CardsRelationManager;
use App\Filament\Support\Cards\CardPrintingFields;
use App\Models\CardPrinting;
use App\Models\CardTraitTerm;
use App\Models\CardVariantGroup;
use App\Models\User;
use App\Services\CatalogImages;
use App\Support\Localization\AdminPanels;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Filament\Forms\Components\Repeater;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use Livewire\Exceptions\MaxNestingDepthExceededException;
use Livewire\Features\SupportTesting\Testable;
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

    public function test_admin_manages_sourced_printing_relations_from_either_endpoint(): void
    {
        $card = $this->cardDefinition();
        $card->update(['is_visible' => true]);
        $edition = $this->edition($this->expansion($this->catalog($card->game)));
        $first = $this->printing($card, $edition, 'original');
        $second = $this->printing($card, $edition, 'corrected');
        foreach ([$first, $second] as $printing) {
            $printing->catalogEntries()->sole()->update(['is_visible' => true]);
            $printing->update(['is_visible' => true]);
        }
        $manager = PrintingRelationsRelationManager::class;
        $this->assertContains($manager, CardPrintingResource::getRelations());
        $context = ['ownerRecord' => $first, 'pageClass' => EditCardPrinting::class];
        $sources = [['kind' => 'publisher', 'url' => 'https://example.test/errata', 'organization' => 'Publisher', 'accessed_on' => '2026-12-01']];
        Livewire::test($manager, $context)->callTableAction(CreateAction::class, data: [
            'target_printing_id' => $second->id, 'type' => 'correction', 'sources' => $sources, 'notes' => 'First printing',
        ])->assertHasNoActionErrors();
        $relation = $first->relations()->sole();
        $incoming = Livewire::test($manager, [...$context, 'ownerRecord' => $second])->assertCanSeeTableRecords([$relation]);
        $incoming->callTableAction(EditAction::class, $relation, data: ['notes' => 'Corrected text'])->assertHasNoActionErrors();
        $url = '/en/'.$card->game->slug.'/cards/printings/'.$first->key;
        $this->get($url)->assertOk()->assertInertia(fn (Assert $page) => $page
            ->where('card.printingRelations.0.printing.key', $second->key)->where('card.printingRelations.0.notes', 'Corrected text')
            ->where('card.printingRelations.0.sources.0.url', $sources[0]['url']));
        $incoming->callTableAction(DeleteAction::class, $relation)->assertHasNoActionErrors();
        $this->get($url)->assertOk()->assertInertia(fn (Assert $page) => $page->has('card.printingRelations', 0));
        foreach ([
            'fr' => ['Aucun lien entre impressions', 'Reliez cette impression à une autre impression du même jeu.'],
            'en' => ['No printing relationships', 'Link this printing to another printing from the same game.'],
        ] as $locale => [$heading, $description]) {
            app()->setLocale($locale);
            Filament::setCurrentPanel(Filament::getPanel(AdminPanels::id($locale)));
            Livewire::test($manager, $context)->assertSee($heading)->assertSee($description);
        }
        $this->actingAs(User::factory()->create());
        Livewire::test($manager, $context)->assertForbidden();
    }

    public function test_printing_and_part_choices_are_scoped_searchable_bounded_and_resolve_selected_ids(): void
    {
        $card = $this->cardDefinition();
        $edition = $this->edition($this->expansion($this->catalog($card->game)));
        $first = $this->printing($card, $edition, 'standard');
        $second = $this->printing($card, $edition, 'parallel');
        $term = $card->game->cardTraitTerms()->create(['dimension' => 'finish', 'key' => 'foil', 'name' => 'Foil']);
        $second->traits()->create(['term_id' => $term->id]);
        foreach ([$first, $second] as $printing) {
            $printing->references()->create(['type' => 'collector-number', 'value' => '007', 'denominator' => '100', 'is_primary' => true]);
        }
        $group = $first->variantGroup;
        foreach (range(1, 50) as $index) {
            $group->printings()->create(['key' => 'other-'.$index, 'name' => 'Example printing']);
        }
        $query = CardPrinting::query()->where('game_id', $card->game_id);
        $select = CardPrintingFields::printing('printing_id', $query);
        $labels = $select->getSearchResults('007/100');
        $this->assertStringContainsString('standard', $labels[$first->id]);
        $this->assertStringContainsString('parallel', $labels[$second->id]);
        $this->assertStringContainsString('007/100', $labels[$second->id]);
        $this->assertStringContainsString('Foil', $labels[$second->id]);
        $this->assertSame([$second->id => $labels[$second->id]], $select->getSearchResults('foil'));
        $this->assertSame([$second->id => $labels[$second->id]], $select->getSearchResults('parallel'));
        $this->assertCount(50, $select->getSearchResults('Example printing'));
        $otherEdition = $this->edition($this->expansion($edition->expansion->catalog, key: 'other'));
        $panel = Livewire::test(CardsRelationManager::class, ['ownerRecord' => $otherEdition, 'pageClass' => EditExpansionEdition::class])
            ->mountTableAction('attach-printing')->set('mountedActions.0.data.printing_id', $second->id);
        $selected = $panel->instance()->getSchema('mountedActionSchema0')->getComponent('printing_id');
        $this->assertSame($labels[$second->id], $selected->getOptionLabel());
        $foreign = $this->cardDefinition();
        $otherPrinting = $this->printing($foreign, $this->edition($this->expansion($this->catalog($foreign->game))), 'outside-game');
        $this->assertSame([], $selected->getSearchResults('outside-game'));
        $panel->set('mountedActions.0.data.printing_id', $otherPrinting->id)->call('callMountedAction')->assertHasActionErrors(['printing_id']);
        $part = $second->placements()->sole()->part;
        $parts = CardPrintingFields::part($card->game_id);
        $this->assertArrayHasKey($part->id, $parts->getSearchResults($card->key));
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

    public function test_simple_card_suggests_one_key_available_in_all_three_game_namespaces(): void
    {
        $card = $this->cardDefinition();
        $game = $card->game;
        $edition = $this->edition($this->expansion($this->catalog($game)));
        $group = $game->cardVariantGroups()->create(['key' => 'example-2', 'name' => 'Occupied group key']);
        $group->printings()->create(['key' => 'example', 'name' => 'Occupied printing key']);
        $game->cards()->create(['key' => 'example-3', 'name' => 'Occupied reference key', 'reference_language_id' => $card->reference_language_id]);
        $this->cardDefinition()->game->cardVariantGroups()->create(['key' => 'example-4', 'name' => 'Different game']);

        Livewire::test(CardsRelationManager::class, ['ownerRecord' => $edition, 'pageClass' => EditExpansionEdition::class])
            ->callTableAction('create-simple-card', data: [
                'name' => 'Example', 'reference_language_id' => $card->reference_language_id,
            ])->assertHasNoActionErrors();

        $printing = $game->cardPrintings()->where('key', 'example-4')->sole();
        $this->assertSame('example-4', $printing->variantGroup->key);
        $this->assertSame('example-4', $printing->placements()->sole()->part->card->key);
    }

    public function test_concurrent_snapshot_edit_shows_the_conflict_and_keeps_the_unsaved_value(): void
    {
        $card = $this->cardDefinition('magic');
        $printing = $this->printing($card, $this->edition($this->expansion($this->catalog($card->game))));
        $placement = $printing->placements()->sole();
        [$first, $firstSnapshot] = $this->openSnapshotEditor($printing);
        [$second, $secondSnapshot] = $this->openSnapshotEditor($printing);
        $firstStatus = $firstSnapshot.'.blocks.status';
        $secondStatus = $secondSnapshot.'.blocks.status';
        $first->set($firstStatus, 'absent')->call('callMountedAction')->assertHasNoActionErrors();
        $second->set($secondStatus, 'known')->call('callMountedAction')
            ->assertHasActionErrors()->assertSet('mountedActions.0.name', 'edit')
            ->assertSet($secondStatus, 'known');

        $this->assertSame(['status' => 'absent'], $placement->fresh()->printed_snapshot['blocks']);
        $second->assertMountedActionModalSee(__('catalog.cards.version_conflict'))->assertHasErrors([$secondStatus])
            ->assertDispatched('form-validation-error', livewireId: $second->instance()->getId());
    }

    public function test_deep_snapshot_fields_accept_live_updates_and_enforce_the_payload_boundary(): void
    {
        $card = $this->cardDefinition('magic');
        $printing = $this->printing($card, $this->edition($this->expansion($this->catalog($card->game))));
        $placement = $printing->placements()->sole();
        $ability = [
            'kind' => 'ability',
            'title' => ['status' => 'unknown'],
            'value' => ['status' => 'unknown'],
            'text' => ['status' => 'known', 'value' => [['language_id' => $card->reference_language_id, 'text' => 'Original']]],
            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => 'W', 'quantity' => '1']]],
        ];
        $placement->update(['printed_snapshot' => [
            'version' => 1, 'fields' => [], 'blocks' => ['status' => 'known', 'value' => [$ability]],
        ]]);
        [$editor, $snapshot] = $this->openSnapshotEditor($printing);
        $blocks = $snapshot.'.blocks.value';
        $block = $blocks.'.'.array_key_first($editor->get($blocks));
        $texts = $block.'.text.value';
        $text = $texts.'.'.array_key_first($editor->get($texts));
        $costs = $block.'.cost.value';
        $cost = $costs.'.'.array_key_first($editor->get($costs));

        $this->assertCount(15, explode('.', $text.'.text'));
        $this->assertThrows(fn () => $editor->set($text.'.text.extra', 'Invalid depth'), MaxNestingDepthExceededException::class);

        $editor->set($snapshot.'.fields.power.status', 'known')->set($snapshot.'.fields.power.value', '*')
            ->set($text.'.text', 'Printed rules')->set($cost.'.quantity', 'X')
            ->set($text.'.language_id', $this->language('ja')->id)
            ->call('callMountedAction')->assertHasErrors([$snapshot.'.blocks.value.0.text.value.0.language_id']);
        $this->assertSame('Original', $placement->fresh()->printed_snapshot['blocks']['value'][0]['text']['value'][0]['text']);

        $editor->set($text.'.language_id', $card->reference_language_id)
            ->call('callMountedAction')->assertHasNoActionErrors();
        $saved = $placement->fresh()->printed_snapshot;
        $this->assertSame('*', $saved['fields']['power']['value']);
        $this->assertSame('Printed rules', $saved['blocks']['value'][0]['text']['value'][0]['text']);
        $this->assertSame('X', $saved['blocks']['value'][0]['cost']['value'][0]['quantity']);
    }

    /** @return array{Testable, string} */
    private function openSnapshotEditor(CardPrinting $printing): array
    {
        $editor = Livewire::test(SurfacesRelationManager::class, ['ownerRecord' => $printing, 'pageClass' => EditCardPrinting::class])
            ->mountTableAction(EditAction::class, $printing->sides()->sole());
        $states = 'mountedActions.0.data.states';
        $placements = $states.'.'.array_key_first($editor->get($states)).'.placements';

        return [$editor, $placements.'.'.array_key_first($editor->get($placements)).'.printed_snapshot'];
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
