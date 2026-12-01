<?php

namespace Tests\Feature\Filament;

use App\Filament\Resources\Cards\Pages\CreateCard;
use App\Filament\Resources\Cards\Pages\EditCard;
use App\Filament\Resources\Cards\RelationManagers\PartsRelationManager;
use App\Filament\Resources\Cards\RelationManagers\RelationsRelationManager;
use App\Filament\Resources\Games\Pages\EditGame;
use App\Models\Card;
use App\Models\Game;
use App\Models\User;
use App\Support\Cards\CardProfileRegistry;
use App\Support\Localization\AdminPanels;
use Filament\Actions\CreateAction;
use Filament\Actions\EditAction;
use Filament\Facades\Filament;
use Filament\Forms\Components\Repeater;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Support\Facades\DB;
use Inertia\Testing\AssertableInertia as Assert;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Concerns\BuildsCards;
use Tests\TestCase;

class CardResourceTest extends TestCase
{
    use BuildsCards, DatabaseMigrations;

    protected function setUp(): void
    {
        parent::setUp();

        app()->setLocale('fr');
        Filament::setCurrentPanel(Filament::getPanel(AdminPanels::id('fr')));
        $this->actingAs(User::factory()->create(['is_admin' => true]));
    }

    public function test_admin_creates_reference_with_ordered_attacks_and_flavor(): void
    {
        $game = Game::factory()->create(['card_profile_key' => 'lorcana']);
        $language = $this->language();
        $japanese = $this->language('ja');
        $restore = Repeater::fake();

        try {
            // Lore is a numerical Lorcana field. Attacks use the Pokémon profile.
            Livewire::test(CreateCard::class)->fillForm([
                'game_id' => $game->id, 'name' => 'Carte d’essai', 'reference_language_id' => $language->id,
                'external_references' => [['kind' => 'publisher', 'identifier' => '00042']],
                'parts' => [[
                    'key' => 'main', 'role' => 'main', 'characteristics' => ['lore' => '0', 'inkable' => 0],
                    'translation' => ['locale' => 'fr', 'flavor_text' => 'Texte narratif'],
                ]],
            ])->call('create')->assertHasNoFormErrors();
            $lorcana = Card::query()->sole()->parts()->sole();
            $this->assertSame([['kind' => 'publisher', 'identifier' => '00042']], $lorcana->card->external_references);
            $edition = $this->edition($this->expansion($this->catalog($game)));
            $printing = $this->printing($lorcana->card, $edition);
            $printing->catalogEntries()->sole()->update(['is_visible' => true]);
            $printing->update(['is_visible' => true]);
            $editor = Livewire::test(EditCard::class, ['record' => $lorcana->card_id]);
            $editor->fillForm(['is_visible' => true, 'external_references' => [['kind' => 'publisher', 'identifier' => '00043', 'url' => 'https://example.test/card']]])->call('save')->assertHasNoFormErrors();
            $url = '/en/'.$game->slug.'/cards/printings/'.$printing->key;
            $this->get($url)->assertOk()->assertInertia(fn (Assert $page) => $page->where('card.surfaces.0.states.0.placements.0.reference.externalReferences.0.identifier', '00043'));
            $editor->fillForm(['external_references' => []])->call('save')->assertHasNoFormErrors();
            $this->get($url)->assertOk()->assertInertia(fn (Assert $page) => $page->has('card.surfaces.0.states.0.placements.0.reference.externalReferences', 0));
            $this->assertSame(0, $lorcana->characteristics['lore']);
            $this->assertFalse($lorcana->characteristics['inkable']);
            $this->assertArrayNotHasKey('strength', $lorcana->characteristics);
            $this->assertSame('Texte narratif', $lorcana->getTranslation('flavor_text', 'fr'));

            $pokemon = Game::factory()->create(['card_profile_key' => 'pokemon']);
            $locks = [];
            DB::listen(static function (QueryExecuted $query) use (&$locks): void {
                if (str_contains($query->sql, 'for update')) {
                    if (str_contains($query->sql, 'from "languages"')) {
                        $locks[] = $query->bindings[0];
                    } elseif (str_contains($query->sql, 'from "games"')) {
                        $locks[] = 'game';
                    }
                }
            });
            Livewire::test(CreateCard::class)->fillForm([
                'game_id' => $pokemon->id, 'name' => 'Carte aux attaques', 'reference_language_id' => $language->id,
                'parts' => [[
                    'key' => 'main', 'role' => 'main', 'characteristics' => ['hp' => '40'],
                    'translation' => ['locale' => 'fr', 'flavor_text' => 'Texte narratif'],
                    'abilities' => [
                        ['key' => 'first-attack', 'kind' => 'attack', 'name' => 'Première attaque', 'cost' => [
                            ['kind' => 'resource', 'symbol' => 'Énergie', 'quantity' => 'X', 'condition' => null],
                        ], 'translation' => ['locale' => 'ja', 'text' => 'カード効果']],
                        ['key' => 'second-attack', 'kind' => 'attack', 'name' => 'Deuxième attaque', 'value' => '120+'],
                    ],
                ]],
            ])->call('create')->assertHasNoFormErrors();
        } finally {
            $restore();
        }

        $card = Card::query()->where('game_id', $pokemon->id)->sole();
        $part = $card->parts()->sole();
        $this->assertFalse($card->is_visible);
        $this->assertSame(['first-attack', 'second-attack'], $part->abilities()->orderBy('sort_order')->pluck('key')->all());
        $this->assertSame('Texte narratif', $part->getTranslation('flavor_text', 'fr'));
        $this->assertSame('X', $part->abilities()->orderBy('sort_order')->firstOrFail()->cost[0]['quantity']);
        $this->assertSame('カード効果', $part->abilities()->orderBy('sort_order')->firstOrFail()->getTranslation('text', $japanese->code));
        $this->assertSame(['hp' => 40], $part->characteristics);
        $this->assertSame(['en', 'fr', 'ja', 'game'], array_slice($locks, 0, 4));
    }

    public function test_game_form_offers_every_profile_and_a_slug_change_preserves_the_profile(): void
    {
        $game = Game::factory()->create(['slug' => 'pokemon', 'card_profile_key' => 'pokemon']);
        $page = Livewire::test(EditGame::class, ['record' => $game->id]);
        $page->assertFormFieldExists('card_profile_key', fn ($field): bool => array_keys($field->getOptions()) === app(CardProfileRegistry::class)->keys());
        $this->assertCount(13, app(CardProfileRegistry::class)->keys());
        $card = $this->cardDefinition(game: $game);

        $page->fillForm(['slug' => 'nouveau-slug'])->call('save')->assertHasNoFormErrors();
        $this->assertSame('pokemon', $game->refresh()->card_profile_key);
        $this->assertSame('nouveau-slug', $game->slug);

        Livewire::test(EditGame::class, ['record' => $game->id])
            ->fillForm(['card_profile_key' => 'magic'])->call('save')->assertHasFormErrors(['card_profile_key']);
        $this->assertSame('pokemon', $card->game->card_profile_key);
    }

    public function test_reference_pages_and_parts_actions_require_verified_administrators(): void
    {
        $card = $this->cardDefinition('generic');
        $urls = [
            AdminPanels::url('cards.index', [], 'fr'), AdminPanels::url('cards.create', [], 'en'),
            AdminPanels::url('cards.edit', ['record' => $card->id], 'fr'),
        ];
        foreach ($urls as $url) {
            $this->get($url)->assertOk();
        }
        Livewire::test(CreateCard::class)->set('data.game_id', $card->game_id)
            ->assertSee('Partie par défaut, position 1 sur 1');

        $manager = Livewire::test(PartsRelationManager::class, ['ownerRecord' => $card, 'pageClass' => EditCard::class])
            ->mountTableAction(CreateAction::class)->assertTableActionMounted(CreateAction::class)
            ->setTableActionData(['key' => 'forged', 'name' => 'Partie injectée', 'role' => 'main']);

        foreach ([User::factory()->create(), User::factory()->unverified()->create(['is_admin' => true])] as $user) {
            $this->actingAs($user);
            foreach ($urls as $url) {
                $this->get($url)->assertForbidden();
            }
            Livewire::test(CreateCard::class)->assertForbidden();
            Livewire::test(PartsRelationManager::class, ['ownerRecord' => $card, 'pageClass' => EditCard::class])->assertForbidden();
        }

        $manager->call('callMountedAction');
        $this->assertDatabaseMissing('card_parts', ['card_id' => $card->id, 'key' => 'forged']);
    }

    public function test_reference_translation_edits_patch_long_content_without_overwriting_other_languages(): void
    {
        $card = $this->cardDefinition('generic');
        $this->language('en');
        $this->language('ja');
        $long = str_repeat('日本語の長いカードテキスト。', 200);
        $ja = Livewire::test(EditCard::class, ['record' => $card->id])->set('data.translation.locale', 'ja');
        $en = Livewire::test(EditCard::class, ['record' => $card->id])->set('data.translation.locale', 'en');

        $ja->fillForm(['translation.description' => $long])->call('save')->assertHasNoFormErrors();
        $en->fillForm(['translation.description' => 'English text'])->call('save')->assertHasNoFormErrors();
        $this->assertSame(['en' => 'English text', 'ja' => $long], $card->refresh()->getTranslations('description'));
    }

    public function test_removing_an_edited_ability_from_a_stale_repeater_rolls_back_the_part_edit(): void
    {
        $card = $this->cardDefinition();
        $part = $card->parts()->create(['key' => 'main', 'name' => 'Base', 'characteristics' => ['hp' => 30]]);
        $ability = $part->abilities()->create(['key' => 'attack', 'kind' => 'attack', 'name' => 'Old']);
        $manager = Livewire::test(PartsRelationManager::class, ['ownerRecord' => $card, 'pageClass' => EditCard::class])
            ->mountTableAction(EditAction::class, $part);

        $ability->update(['name' => 'Concurrent edit']);
        $manager->setTableActionData(['name' => 'Stale edit', 'abilities' => []])
            ->call('callMountedAction')->assertHasActionErrors(['abilities']);

        $this->assertSame('Concurrent edit', $ability->refresh()->name);
        $this->assertSame('Base', $part->refresh()->name);
    }

    public function test_part_and_ability_translations_can_merge_across_a_concurrent_structured_edit(): void
    {
        $card = $this->cardDefinition();
        $this->language('ja');
        $part = $this->cardPart($card, characteristics: ['hp' => 30, 'types' => ['Eau']]);
        $ability = $part->abilities()->create([
            'key' => 'attack', 'kind' => 'attack', 'name' => 'Attack', 'cost' => [['kind' => 'resource', 'symbol' => 'Eau', 'quantity' => '0']],
        ]);
        $ability->setTranslation('text', 'ja', '以前のテキスト')->save();
        $manager = Livewire::test(PartsRelationManager::class, ['ownerRecord' => $card, 'pageClass' => EditCard::class])
            ->mountTableAction(EditAction::class, $part);
        $row = array_key_first($manager->get('mountedActions.0.data.abilities'));
        $path = 'mountedActions.0.data.abilities.'.$row.'.translation';
        $manager->set($path.'.locale', 'ja')->assertSet($path.'.text', '以前のテキスト');

        $part->update(['characteristics' => ['hp' => 70, 'types' => ['Eau']]]);
        $ability->update(['name' => 'Concurrent edit']);
        $long = str_repeat('日本語の長いカードテキスト。', 200);
        $manager->set($path.'.text', $long)->call('callMountedAction')->assertHasNoActionErrors();

        $this->assertSame('Concurrent edit', $ability->refresh()->name);
        $this->assertSame($long, $ability->getTranslation('text', 'ja'));
        $this->assertSame(2, $ability->lock_version);
        $this->assertSame(70, $part->refresh()->characteristics['hp']);
        $this->assertSame(2, $part->lock_version);
    }

    public static function survivingTranslationTargets(): array
    {
        return ['part' => [true], 'ability' => [false]];
    }

    #[DataProvider('survivingTranslationTargets')]
    public function test_translation_can_be_saved_after_another_editor_removes_a_sibling_ability(bool $translatePart): void
    {
        $card = $this->cardDefinition();
        $part = $this->cardPart($card);
        $survivor = $part->abilities()->create(['key' => 'first', 'kind' => 'attack']);
        $removed = $part->abilities()->create(['key' => 'second', 'kind' => 'ability', 'sort_order' => 1]);
        $context = ['ownerRecord' => $card, 'pageClass' => EditCard::class];
        $translator = Livewire::test(PartsRelationManager::class, $context)->mountTableAction(EditAction::class, $part);
        $remover = Livewire::test(PartsRelationManager::class, $context)->mountTableAction(EditAction::class, $part);
        $abilities = 'mountedActions.0.data.abilities';
        $remover->set($abilities, array_slice($remover->get($abilities), 0, 1, true))
            ->call('callMountedAction')->assertHasNoActionErrors();

        $row = array_key_first($translator->get($abilities));
        $path = $translatePart ? 'mountedActions.0.data.translation' : $abilities.'.'.$row.'.translation';
        $field = $translatePart ? 'flavor_text' : 'text';
        $translator->set($path.'.locale', 'en')->set($path.'.'.$field, 'Updated translation')
            ->call('callMountedAction')->assertHasNoActionErrors();

        $translated = $translatePart ? $part : $survivor;
        $this->assertSame('Updated translation', $translated->refresh()->getTranslation($field, 'en'));
        $this->assertModelMissing($removed);
        $this->assertSame([$survivor->id], $part->abilities()->pluck('id')->all());
    }

    public function test_changing_a_concurrently_removed_ability_rolls_back_the_rest_of_the_form(): void
    {
        $card = $this->cardDefinition();
        $part = $this->cardPart($card);
        $removed = $part->abilities()->create(['key' => 'attack', 'kind' => 'attack', 'name' => 'Original']);
        $editor = Livewire::test(PartsRelationManager::class, ['ownerRecord' => $card, 'pageClass' => EditCard::class])
            ->mountTableAction(EditAction::class, $part);
        $abilities = 'mountedActions.0.data.abilities';
        $row = array_key_first($editor->get($abilities));
        $this->assertTrue($removed->delete());

        $editor->set($abilities.'.'.$row.'.name', 'Stale change')
            ->set('mountedActions.0.data.name', 'New part name')
            ->call('callMountedAction')->assertHasActionErrors(['abilities']);

        $this->assertSame('Example part', $part->refresh()->name);
        $this->assertModelMissing($removed);
    }

    public function test_the_part_editor_reorders_blocks_and_rejects_a_later_stale_structured_edit(): void
    {
        $card = $this->cardDefinition();
        $part = $this->cardPart($card);
        $first = $part->abilities()->create(['key' => 'first', 'kind' => 'attack', 'sort_order' => 10]);
        $second = $part->abilities()->create(['key' => 'second', 'kind' => 'ability', 'sort_order' => 20]);
        $manager = Livewire::test(PartsRelationManager::class, ['ownerRecord' => $card, 'pageClass' => EditCard::class])
            ->mountTableAction(EditAction::class, $part);
        $path = 'mountedActions.0.data.abilities';
        $manager->set($path, array_reverse($manager->get($path), true))
            ->call('callMountedAction')->assertHasNoActionErrors();
        $this->assertSame(['second', 'first'], $part->abilities()->orderBy('sort_order')->pluck('key')->all());

        $manager->mountTableAction(EditAction::class, $part);
        $row = array_key_first($manager->get($path));
        $second->refresh()->update(['name' => 'Concurrent block']);
        $manager->set($path.'.'.$row.'.lock_version', $second->lock_version)
            ->set($path.'.'.$row.'.name', 'Stale block')
            ->call('callMountedAction')->assertHasActionErrors(['abilities.'.$row.'.kind']);
        $this->assertSame('Concurrent block', $second->refresh()->name);
        $this->assertSame(1, $first->refresh()->sort_order);
    }

    public function test_sources_store_an_object_scope_and_both_endpoints_list_a_symmetric_relationship(): void
    {
        $game = Game::factory()->create();
        $first = $this->cardDefinition(game: $game);
        $second = $this->cardDefinition(game: $game);
        $language = $this->language('ja');
        $data = ['ownerRecord' => $second, 'pageClass' => EditCard::class];
        Livewire::test(RelationsRelationManager::class, $data)->callTableAction(CreateAction::class, data: [
            'target_card_id' => $first->id,
            'type' => 'mechanical_family',
            'sources' => [[
                'kind' => 'publisher', 'url' => 'https://example.test/reference', 'organization' => 'Publisher',
                'accessed_on' => '2026-11-30', 'scope' => ['language_id' => (string) $language->id, 'field' => 'rules'],
            ]],
        ])->assertHasNoActionErrors();

        $relation = $first->relations()->sole();
        $this->assertSame($second->id, $relation->target_card_id);
        $sources = json_decode($relation->getRawOriginal('sources'));
        $this->assertSame($language->id, $sources[0]->scope->language_id);
        $this->assertSame('rules', $sources[0]->scope->field);
        Livewire::test(RelationsRelationManager::class, $data)->assertCanSeeTableRecords([$relation]);
        Livewire::test(RelationsRelationManager::class, [...$data, 'ownerRecord' => $first])->assertCanSeeTableRecords([$relation]);
    }
}
