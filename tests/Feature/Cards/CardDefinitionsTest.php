<?php

namespace Tests\Feature\Cards;

use App\Actions\Games\SaveGame;
use App\Models\Card;
use App\Models\CardAbility;
use App\Models\CardRelation;
use App\Models\Game;
use App\Support\Cards\CardProfileRegistry;
use Closure;
use Database\Seeders\TcgCatalogSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use PHPUnit\Framework\Attributes\DataProvider;
use stdClass;
use Tests\Concerns\BuildsCards;
use Tests\TestCase;

class CardDefinitionsTest extends TestCase
{
    use BuildsCards;
    use RefreshDatabase;

    public function test_two_cards_and_parts_can_be_saved_without_default_uniqueness_collision(): void
    {
        $first = $this->cardDefinition();
        $second = $this->cardDefinition(game: $first->game);
        $otherGame = Game::factory()->create();
        $this->saveCatalog(new Card, [
            'game_id' => $otherGame->id, 'key' => $first->key, 'name' => 'Independent reference',
            'reference_language_id' => $this->language()->id,
        ]);

        $this->assertFalse($first->fresh()->is_visible);
        $this->assertNotSame($first->key, $second->key);
        $this->assertSame($first->game_id, $this->cardPart($first)->game_id);
        $this->assertSame($second->id, $this->cardPart($second)->card_id);
        $this->assertSame('back', $this->cardPart($second, 'back')->key);
        $this->assertInvalidField('key', fn () => $this->cardPart($second));
        $this->assertInvalidField('key', fn () => Card::create([
            'game_id' => $first->game_id, 'key' => $first->key, 'name' => 'Duplicate reference',
            'reference_language_id' => $this->language()->id,
        ]));
    }

    public function test_keys_and_game_parents_are_immutable(): void
    {
        $card = $this->cardDefinition();
        $part = $this->cardPart($card);
        $otherCard = $this->cardDefinition();

        $this->assertInvalidField('game_id', fn () => $this->saveCatalog($card, ['game_id' => $otherCard->game_id]));
        $this->assertInvalidField('key', fn () => $card->update(['key' => 'changed']));
        $this->assertInvalidField('card_id', fn () => $part->update(['card_id' => $otherCard->id]));
        $this->assertInvalidField('game_id', fn () => $part->forceFill(['game_id' => $otherCard->game_id])->save());
        $this->assertInvalidField('key', fn () => $this->saveCatalog($part, ['key' => 'changed']));
        $this->assertSame($card->id, $part->fresh()->card_id);
        $this->assertSame('main', $part->fresh()->key);

        $game = $card->game;
        $this->assertInvalidField('card_profile_key', fn () => $game->update(['card_profile_key' => 'magic']));
        $this->assertInvalidField('card_profile_key', fn () => app(SaveGame::class)->handle($game, [
            'name' => $game->name, 'card_profile_key' => null,
        ]));
        $this->assertSame('pokemon', $game->fresh()->card_profile_key);
    }

    public function test_game_profile_survives_slug_changes_and_seed(): void
    {
        config(['game-images.disk' => 's3']);
        Storage::fake('s3');
        $chosen = Game::factory()->create(['slug' => 'lorcana', 'card_profile_key' => 'generic']);
        $alreadyGeneric = Game::factory()->create(['slug' => 'riftbound']);
        $this->cardDefinition(game: $alreadyGeneric);

        $this->seed(TcgCatalogSeeder::class);
        $game = Game::query()->where('slug', 'pokemon')->sole();
        $card = $this->cardDefinition(game: $game);
        $originalCardId = $card->id;
        $edition = $game->catalogs()->where('key', 'international')->sole()
            ->expansions()->where('key', 'scarlet-violet')->sole()
            ->editions()->where('language_id', $this->language()->id)->sole();
        $game->update(['slug' => 'renamed-pokemon']);

        $this->seed(TcgCatalogSeeder::class);

        $this->assertSame('pokemon', $game->fresh()->card_profile_key);
        $this->assertSame($originalCardId, $card->fresh()->id);
        $this->assertSame($game->id, $edition->fresh()->game_id);
        $this->assertSame('generic', $chosen->fresh()->card_profile_key);
        $this->assertNull($alreadyGeneric->fresh()->card_profile_key);
        $this->assertSame('generic', app(CardProfileRegistry::class)->forGame($alreadyGeneric->fresh())->key);
        $this->assertNotSame($game->id, Game::query()->where('slug', 'pokemon')->sole()->id);
    }

    public function test_definition_relations_are_same_game_and_non_transitive(): void
    {
        $first = $this->cardDefinition();
        $second = $this->cardDefinition(game: $first->game);
        $third = $this->cardDefinition(game: $first->game);
        $foreign = $this->cardDefinition();
        $data = [
            'type' => 'mechanical_family',
            'sources' => [[
                'url' => 'https://example.com/reference', 'organization' => 'Publisher',
                'kind' => 'publisher', 'accessed_on' => '2026-11-30',
            ]],
        ];

        $this->saveCatalog(new CardRelation, [
            ...$data, 'source_card_id' => $first->id, 'target_card_id' => $second->id,
        ]);
        $this->saveCatalog(new CardRelation, [
            ...$data, 'source_card_id' => $second->id, 'target_card_id' => $third->id,
        ]);
        $this->assertSame([$second->id], $first->relations()->pluck('target_card_id')->all());
        $this->assertSame(2, CardRelation::query()->count());
        $this->assertInvalidField('target_card_id', fn () => CardRelation::create([
            ...$data, 'source_card_id' => $first->id, 'target_card_id' => $foreign->id,
        ]));
        $this->assertInvalidField('target_card_id', fn () => CardRelation::create([
            ...$data, 'source_card_id' => $first->id, 'target_card_id' => $first->id,
        ]));
        $this->assertInvalidField('target_card_id', fn () => CardRelation::create([
            ...$data, 'source_card_id' => $second->id, 'target_card_id' => $first->id,
        ]));
        $this->assertThrows(
            fn () => DB::transaction(fn () => DB::table('card_relations')->where('source_card_id', $first->id)
                ->update(['target_card_id' => $foreign->id])),
            fn (QueryException $error) => $error->getCode() === '23503',
        );
    }

    /** @param array<string, mixed> $characteristics */
    #[DataProvider('specializedProfiles')]
    public function test_profiles_store_their_specific_characteristics_and_block_types(
        string $profile,
        array $characteristics,
        string $kind,
    ): void {
        $part = $this->cardPart($this->cardDefinition($profile), characteristics: $characteristics);
        $ability = $this->saveCatalog($part->abilities()->make(), [
            'key' => 'rules', 'kind' => $kind, 'value' => '120+',
            'cost' => [['kind' => 'resource', 'symbol' => 'X', 'quantity' => '0', 'condition' => null]],
        ]);

        $stored = $part->fresh()->characteristics;
        $this->assertEquals($characteristics, $stored);
        foreach ($characteristics as $key => $value) {
            if (! is_array($value)) {
                $this->assertSame($value, $stored[$key]);
            }
        }
        $this->assertSame($kind, $ability->fresh()->kind);
        $this->assertSame('120+', $ability->fresh()->value);
        $this->assertSame('0', $ability->fresh()->cost[0]['quantity']);
        $this->assertSame(1, $part->fresh()->lock_version);
        $this->assertSame(1, $ability->fresh()->lock_version);
    }

    public static function specializedProfiles(): array
    {
        return [
            'generic' => ['generic', ['properties' => [['label' => 'Length', 'value' => '0', 'unit' => 'mm']]], 'effect'],
            'pokemon' => ['pokemon', ['hp' => 0, 'retreat' => null], 'attack'],
            'magic' => ['magic', ['mana_value' => '0.50', 'power' => '*', 'toughness' => '0', 'defense' => '3'], 'ability'],
            'yu-gi-oh' => ['yu-gi-oh', ['atk' => '?', 'link' => 2, 'link_arrows' => ['top-left', 'right']], 'pendulum'],
            'one-piece' => ['one-piece', ['category' => 'character', 'counter' => 0], 'trigger'],
            'lorcana' => ['lorcana', ['lore' => 0, 'inkable' => false], 'ability'],
            'flesh-and-blood' => ['flesh-and-blood', ['pitch' => 3, 'defense' => '0'], 'attack'],
            'final-fantasy-tcg' => ['final-fantasy-tcg', ['elements' => ['fire'], 'job' => ['knight']], 'limit_break'],
            'star-wars-unlimited' => ['star-wars-unlimited', ['arena' => 'space', 'hp' => 0], 'leader'],
            'altered' => ['altered', ['forest' => 0, 'mountain' => 2, 'water' => 3, 'reserve_cost' => []], 'effect'],
            'riftbound' => ['riftbound', ['domains' => ['fury'], 'might' => 3], 'ability'],
            'naruto-mythos' => ['naruto-mythos', ['chakra' => 0, 'affiliations' => ['leaf']], 'ambush'],
            'cyberpunk' => ['cyberpunk', ['ram' => 0, 'factions' => ['example']], 'keyword'],
        ];
    }

    public function test_structured_values_reject_unknown_keys_and_wrong_types(): void
    {
        $card = $this->cardDefinition('magic');
        $this->assertInvalidField('characteristics', fn () => $this->cardPart($card, characteristics: ['hp' => 10]));
        $this->assertInvalidField('characteristics.mana_value', fn () => $this->cardPart($card, characteristics: ['mana_value' => 0.5]));
        $this->assertInvalidField('characteristics', fn () => $this->cardPart($card, characteristics: ['0.5']));
        $part = $this->cardPart($card);
        $this->assertSame('object', DB::table('card_parts')->where('id', $part->id)->selectRaw('jsonb_typeof(characteristics) AS type')->value('type'));
        $this->assertInvalidField('profile_version', fn () => $this->saveCatalog($part, ['profile_version' => 2]));
        $this->assertInvalidField('kind', fn () => $this->saveCatalog(new CardAbility, [
            'card_part_id' => $part->id, 'key' => 'rules', 'kind' => 'pendulum',
        ]));
        $this->assertInvalidField('cost.0', fn () => $this->saveCatalog(new CardAbility, [
            'card_part_id' => $part->id, 'key' => 'rules', 'kind' => 'ability',
            'cost' => [['kind' => 'resource', 'symbol' => 'X', 'quantity' => '1', 'condition' => null, 'html' => 'unexpected']],
        ]));
    }

    public function test_profile_values_reject_a_blank_decimal(): void
    {
        $card = $this->cardDefinition('magic');

        $this->assertInvalidField('characteristics.mana_value', fn () => $this->cardPart($card, characteristics: ['mana_value' => ' ']));
    }

    public function test_profile_values_reject_a_float_for_an_integer_field(): void
    {
        $card = $this->cardDefinition();

        $this->assertInvalidField('characteristics.hp', fn () => $this->cardPart($card, characteristics: ['hp' => 1.0]));
    }

    #[DataProvider('invalidContainers')]
    public function test_card_writes_reject_malformed_json_containers(string $field, mixed $value): void
    {
        $card = $this->cardDefinition();
        $part = $this->cardPart($card);

        [$record, $data] = match ($field) {
            'characteristics' => [$part, [$field => $value]],
            'cost' => [$part->abilities()->make(), ['key' => 'attack', 'kind' => 'attack', $field => $value]],
            default => [$card, [$field => $value]],
        };

        $this->assertInvalidField($field, fn () => $this->saveCatalog($record, $data));
    }

    public static function invalidContainers(): iterable
    {
        foreach (['characteristics', 'cost', 'sources', 'external_references'] as $field) {
            yield "$field whitespace" => [$field, ' '];
            yield "$field null" => [$field, null];
        }

        yield 'characteristics list' => ['characteristics', ['unexpected']];
        foreach (['cost', 'sources', 'external_references'] as $field) {
            yield "$field object" => [$field, new stdClass];
        }
    }

    public function test_card_writes_keep_each_empty_json_container_in_its_schema_shape(): void
    {
        $card = $this->saveCatalog($this->cardDefinition(), ['sources' => [], 'external_references' => []]);
        $part = $this->cardPart($card, characteristics: []);
        $ability = $this->saveCatalog($part->abilities()->make(), ['key' => 'attack', 'kind' => 'attack', 'cost' => []]);

        $this->assertSame('{}', $part->fresh()->getRawOriginal('characteristics'));
        $this->assertSame('[]', $ability->fresh()->getRawOriginal('cost'));
        $this->assertSame('[]', $card->fresh()->getRawOriginal('sources'));
        $this->assertSame('[]', $card->fresh()->getRawOriginal('external_references'));
    }

    #[DataProvider('preloadedGames')]
    public function test_a_new_part_uses_its_owning_game_after_a_game_relation_was_preloaded(bool $stale): void
    {
        $card = $this->cardDefinition();
        $part = $card->parts()->make(['key' => 'main', 'name' => 'Example', 'characteristics' => ['hp' => 50]]);
        if ($stale) {
            $part->setRelation('game', Game::factory()->create(['card_profile_key' => 'magic']));
        } else {
            $this->assertNull($part->game);
        }

        $this->assertTrue($part->save());
        $this->assertSame($card->game_id, $part->game->id);
        $this->assertSame(['hp' => 50], $part->fresh()->characteristics);
    }

    #[DataProvider('preloadedGames')]
    public function test_a_new_ability_uses_its_owning_game_after_a_game_relation_was_preloaded(bool $stale): void
    {
        $card = $this->cardDefinition();
        $part = $this->cardPart($card);
        $ability = $part->abilities()->make();
        if ($stale) {
            $ability->setRelation('game', Game::factory()->create(['card_profile_key' => 'magic']));
        } else {
            $this->assertNull($ability->game);
        }

        $saved = $this->saveCatalog($ability, ['key' => 'attack', 'kind' => 'attack']);

        $this->assertSame($card->game_id, $saved->game->id);
        $this->assertSame('attack', $saved->fresh()->kind);
    }

    public static function preloadedGames(): iterable
    {
        yield 'cached null before derived game ID' => [false];
        yield 'cached game with a different profile' => [true];
    }

    public function test_source_and_translation_validation_stays_in_the_catalog_pipeline(): void
    {
        $card = $this->cardDefinition();
        $language = $this->language('ja', 'Japanese');
        $part = $this->cardPart($card);

        $part->setTranslation('flavor_text', $language->code, '日本語')->save();
        $this->assertSame(['ja' => '日本語'], $part->fresh()->getTranslations('flavor_text'));
        $this->assertInvalidField('record', fn () => $language->delete());
        $this->assertInvalidField('sources.0.url', fn () => $this->saveCatalog($card, ['sources' => [[
            'url' => 'file:///example', 'organization' => 'Publisher',
            'kind' => 'publisher', 'accessed_on' => '2026-11-30',
        ]]]));
    }

    public function test_definition_children_enforce_their_parent_limits(): void
    {
        $card = $this->cardDefinition();
        foreach (range(1, 20) as $index) {
            $part = $this->cardPart($card, 'part-'.$index);
        }
        $this->assertInvalidField('card_id', fn () => $this->cardPart($card, 'overflow'));

        foreach (range(1, 100) as $index) {
            $this->saveCatalog($part->abilities()->make(), ['key' => 'ability-'.$index, 'kind' => 'ability']);
        }
        $this->assertInvalidField('card_part_id', fn () => $this->saveCatalog($part->abilities()->make(), [
            'key' => 'overflow', 'kind' => 'ability',
        ]));
    }

    private function assertInvalidField(string $field, Closure $write): void
    {
        $this->assertThrows($write, fn (ValidationException $error) => array_key_exists($field, $error->errors()));
    }
}
