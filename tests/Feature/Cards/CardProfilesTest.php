<?php

namespace Tests\Feature\Cards;

use App\Models\CardPrintingPart;
use Closure;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use PHPUnit\Framework\Attributes\DataProvider;
use stdClass;
use Tests\Concerns\BuildsCards;
use Tests\TestCase;

class CardProfilesTest extends TestCase
{
    use BuildsCards;
    use RefreshDatabase;

    #[DataProvider('profileFields')]
    public function test_printed_fields_follow_the_closed_game_profile(string $profile, string $field, mixed $value): void
    {
        $placement = $this->placement($profile);
        if (in_array($field, ['elements', 'arena'], true)) {
            $printing = $placement->printing;
            $second = $this->language('ja', 'Japonais');
            $this->saveCatalog($printing->languages()->make(), ['language_id' => $second->id]);
            $value = [
                ['language_id' => $printing->languages()->where('is_primary', true)->sole()->language_id, 'text' => $value],
                ['language_id' => $second->id, 'text' => 'カード'],
            ];
        }
        if ($field === 'colors') {
            $value = [['language_id' => $placement->printing->languages()->sole()->language_id, 'text' => $value]];
        }
        $observation = ['status' => 'known', 'value' => $value];
        $saved = $this->saveCatalog($placement, ['printed_snapshot' => $this->snapshot([$field => $observation])]);

        $this->assertEquals($observation, $saved->fresh()->printed_snapshot['fields'][$field]);
        $this->assertInvalidField('printed_snapshot.fields', fn () => $this->saveCatalog($saved, [
            'printed_snapshot' => $this->snapshot(['invented' => $observation]),
        ]));
    }

    public static function profileFields(): iterable
    {
        yield 'generic' => ['generic', 'properties', [['label' => 'Force', 'value' => '0']]];
        yield 'pokemon' => ['pokemon', 'hp', 120];
        yield 'magic' => ['magic', 'mana_value', '0.5'];
        yield 'yu-gi-oh' => ['yu-gi-oh', 'atk', '?'];
        yield 'one-piece' => ['one-piece', 'counter', 0];
        yield 'lorcana' => ['lorcana', 'inkable', false];
        yield 'flesh-and-blood' => ['flesh-and-blood', 'defense', '2'];
        yield 'final-fantasy-tcg' => ['final-fantasy-tcg', 'elements', 'Fire'];
        yield 'star-wars-unlimited' => ['star-wars-unlimited', 'arena', 'Ground'];
        yield 'altered' => ['altered', 'forest', 0];
        yield 'riftbound' => ['riftbound', 'might', 2];
        yield 'naruto-mythos' => ['naruto-mythos', 'chakra', 1];
        yield 'cyberpunk' => ['cyberpunk', 'combat_stats', [['type' => 'Body', 'value' => '2']]];
        yield 'cyberpunk colors' => ['cyberpunk', 'colors', 'Red'];
        yield 'cyberpunk sell tag' => ['cyberpunk', 'sell_tag', false];
    }

    public function test_symbolic_and_unknown_values_remain_distinct(): void
    {
        $magic = $this->cardPart($this->cardDefinition('magic'), characteristics: [
            'power' => '*', 'mana_cost' => [['kind' => 'resource', 'symbol' => 'X', 'quantity' => null]], 'defense' => null,
        ])->fresh()->characteristics;
        $pokemon = $this->cardPart($this->cardDefinition());
        $attack = $this->saveCatalog($pokemon->abilities()->make(), ['key' => 'attack', 'kind' => 'attack', 'value' => '120+']);

        $this->assertSame('*', $magic['power']);
        $this->assertSame('X', $magic['mana_cost'][0]['symbol']);
        $this->assertArrayHasKey('defense', $magic);
        $this->assertNull($magic['defense']);
        $this->assertSame('120+', $attack->fresh()->value);
        $this->assertSame('?', $this->cardPart($this->cardDefinition('yu-gi-oh'), characteristics: ['atk' => '?'])->fresh()->characteristics['atk']);
        $this->assertSame(0, $this->cardPart($this->cardDefinition('lorcana'), characteristics: ['lore' => 0])->fresh()->characteristics['lore']);
    }

    public function test_printed_snapshot_is_independent_from_current_rules(): void
    {
        $placement = $this->placement();
        $printing = $placement->printing;
        $english = $printing->languages()->sole()->language_id;
        $japanese = $this->language('ja', 'Japonais')->id;
        $this->saveCatalog($printing->languages()->make(), ['language_id' => $japanese]);
        $text = [['language_id' => $japanese, 'text' => 'もとのワザ'], ['language_id' => $english, 'text' => 'Original attack']];
        $title = ['status' => 'known', 'value' => $text];
        $blocks = ['status' => 'known', 'value' => [[
            'kind' => 'attack', 'title' => $title, 'text' => $title,
            'cost' => ['status' => 'known', 'value' => []], 'value' => ['status' => 'known', 'value' => '120+'],
        ]]];
        $this->saveCatalog($placement, ['printed_snapshot' => $this->snapshot([
            'name' => $title, 'subtitle' => ['status' => 'absent'], 'flavor_text' => ['status' => 'unknown'],
        ], $blocks)]);
        $this->saveCatalog($placement->part, ['name' => 'Corrected rules', 'reference_flavor_text' => 'New text']);

        $snapshot = $placement->fresh()->printed_snapshot;
        $this->assertEquals($title, $snapshot['fields']['name']);
        $this->assertSame(['status' => 'absent'], $snapshot['fields']['subtitle']);
        $this->assertSame(['status' => 'unknown'], $snapshot['fields']['flavor_text']);
        $this->assertEquals($blocks, $snapshot['blocks']);
        $this->assertSame('Corrected rules', $placement->part()->sole()->name);
    }

    #[DataProvider('invalidSnapshots')]
    public function test_printed_snapshot_rejects_invalid_shapes_and_values(string $field, array $fields, array $blocks): void
    {
        $placement = $this->placement('magic');
        $this->assertInvalidField($field, fn () => $this->saveCatalog($placement, [
            'printed_snapshot' => $this->snapshot($fields, $blocks),
        ]));
        $this->assertSame(['status' => 'unknown'], $placement->fresh()->printed_snapshot['blocks']);
    }

    public static function invalidSnapshots(): iterable
    {
        $unknown = ['status' => 'unknown'];
        yield 'empty object in cost' => ['printed_snapshot.fields.mana_cost.value', ['mana_cost' => ['status' => 'known', 'value' => new stdClass]], $unknown];
        yield 'nonempty numeric object as list' => ['printed_snapshot.fields.mana_cost.value', ['mana_cost' => ['status' => 'known', 'value' => (object) [0 => ['kind' => 'resource', 'symbol' => 'X', 'quantity' => null]]]], $unknown];
        yield 'unrecognized nested key' => ['printed_snapshot.fields.mana_cost.value.0', ['mana_cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => 'X', 'quantity' => null, 'extra' => 1]]]], $unknown];
        yield 'non-known has a value' => ['printed_snapshot.fields.name', ['name' => ['status' => 'absent', 'value' => null]], $unknown];
        yield 'known null' => ['printed_snapshot.fields.power.value', ['power' => ['status' => 'known', 'value' => null]], $unknown];
        yield 'symbol too long' => ['printed_snapshot.fields.power.value', ['power' => ['status' => 'known', 'value' => str_repeat('X', 65)]], $unknown];
        yield 'terms too many' => ['printed_snapshot.fields.colors.value', ['colors' => ['status' => 'known', 'value' => array_fill(0, 101, ['language_id' => null, 'text' => 'W'])]], $unknown];
        yield 'blocks object' => ['printed_snapshot.blocks.value', [], ['status' => 'known', 'value' => new stdClass]];
        yield 'null language in known mode' => ['printed_snapshot.fields.name.value.0.language_id', ['name' => ['status' => 'known', 'value' => [['language_id' => null, 'text' => 'Title']]]], $unknown];
        yield 'undeclared language' => ['printed_snapshot.fields.name.value.0.language_id', ['name' => ['status' => 'known', 'value' => [['language_id' => PHP_INT_MAX, 'text' => 'Title']]]], $unknown];
    }

    public function test_profile_rejects_json_objects_disguised_as_empty_lists(): void
    {
        $card = $this->cardDefinition('magic');
        $this->assertInvalidField('characteristics.mana_cost', fn () => $this->cardPart(
            $card, characteristics: ['mana_cost' => new stdClass],
        ));
        $known = $this->cardPart($card, 'known', ['mana_cost' => []]);
        $unknown = $this->cardPart($card, 'unknown', ['mana_cost' => null]);
        $this->assertSame('array', DB::table('card_parts')->where('id', $known->id)->value(DB::raw("jsonb_typeof(characteristics->'mana_cost')")));
        $this->assertNull($unknown->fresh()->characteristics['mana_cost']);
    }

    public function test_source_scope_preserves_its_empty_object_and_rejects_an_empty_list(): void
    {
        $card = $this->cardDefinition();
        $source = ['url' => 'https://example.com', 'organization' => 'Example', 'kind' => 'publisher', 'accessed_on' => '2026-11-30'];
        $this->assertInvalidField('sources.0.scope', fn () => $this->saveCatalog($card, ['sources' => [$source + ['scope' => []]]]));
        $this->saveCatalog($card, ['sources' => [$source + ['scope' => new stdClass]]]);
        $this->assertSame('object', DB::table('cards')->where('id', $card->id)->value(DB::raw("jsonb_typeof(sources->0->'scope')")));
    }

    public function test_in_use_printing_language_cannot_be_removed(): void
    {
        $placement = $this->placement();
        $language = $placement->printing->languages()->sole();
        $placement = $this->saveCatalog($placement, ['printed_snapshot' => $this->snapshot([
            'name' => ['status' => 'known', 'value' => [['language_id' => $language->language_id, 'text' => 'Title']]],
        ])]);

        $this->assertInvalidField('language_id', fn () => $language->delete());
        $this->assertNotNull($language->fresh());
        $this->saveCatalog($placement, ['printed_snapshot' => $this->snapshot([])]);
        $this->assertTrue($language->delete());
    }

    public function test_projected_printing_language_cannot_be_removed_while_a_snapshot_uses_it(): void
    {
        $placement = $this->placement();
        $printing = $placement->printing;
        $language = $printing->languages()->sole();
        $this->saveCatalog($placement, ['printed_snapshot' => $this->snapshot([
            'name' => ['status' => 'known', 'value' => [['language_id' => $language->language_id, 'text' => 'Title']]],
        ])]);
        $projected = $printing->languages()->select('id')->sole();

        $this->assertInvalidField('language_id', fn () => $projected->delete());
        $this->assertNotNull($language->fresh());
    }

    public function test_deleting_a_projected_language_targets_the_original_row(): void
    {
        $printing = $this->placement()->printing;
        $first = $printing->languages()->sole();
        $second = $this->saveCatalog($printing->languages()->make(), ['language_id' => $this->language('ja', 'Japonais')->id]);
        $projected = $printing->languages()->select('id')->findOrFail($first->id);
        $projected->id = $second->id;

        $this->assertTrue($projected->delete());
        $this->assertNull($first->fresh());
        $this->assertNotNull($second->fresh());
    }

    #[DataProvider('oversizedBlankCostFields')]
    public function test_profile_costs_reject_oversized_whitespace(string $field, string $value): void
    {
        $component = ['kind' => 'resource', 'symbol' => 'X', 'quantity' => null];
        $component[$field] = $value;
        $card = $this->cardDefinition('magic');
        $this->assertInvalidField("characteristics.mana_cost.0.$field", fn () => $this->cardPart($card, characteristics: [
            'mana_cost' => [$component],
        ]));
    }

    #[DataProvider('oversizedBlankCostFields')]
    public function test_printed_block_costs_reject_oversized_whitespace(string $field, string $value): void
    {
        $component = ['kind' => 'resource', 'symbol' => 'X', 'quantity' => null];
        $component[$field] = $value;
        $placement = $this->placement('magic');
        $unknown = ['status' => 'unknown'];
        $blocks = ['status' => 'known', 'value' => [[
            'kind' => 'ability', 'title' => $unknown, 'text' => $unknown, 'value' => $unknown,
            'cost' => ['status' => 'known', 'value' => [$component]],
        ]]];
        $this->assertInvalidField("printed_snapshot.blocks.value.0.cost.value.0.$field", fn () => $this->saveCatalog($placement, [
            'printed_snapshot' => $this->snapshot([], $blocks),
        ]));
    }

    public static function oversizedBlankCostFields(): iterable
    {
        yield 'quantity' => ['quantity', str_repeat(' ', 65)];
        yield 'condition' => ['condition', str_repeat(' ', 256)];
    }

    public function test_profile_and_printed_block_costs_preserve_valid_values_and_boundary_whitespace(): void
    {
        $cost = [
            ['kind' => 'resource', 'symbol' => 'X', 'quantity' => '0', 'condition' => null],
            ['kind' => 'condition', 'symbol' => '★', 'quantity' => null, 'condition' => str_repeat(' ', 255)],
            ['kind' => 'resource', 'symbol' => 'U', 'quantity' => str_repeat(' ', 64)],
        ];
        $part = $this->cardPart($this->cardDefinition('magic'), characteristics: ['mana_cost' => $cost]);
        $this->assertEquals($cost, $part->fresh()->characteristics['mana_cost']);

        $placement = $this->placement('magic');
        $unknown = ['status' => 'unknown'];
        $blocks = ['status' => 'known', 'value' => [[
            'kind' => 'ability', 'title' => $unknown, 'text' => $unknown, 'value' => $unknown,
            'cost' => ['status' => 'known', 'value' => $cost],
        ]]];
        $this->saveCatalog($placement, ['printed_snapshot' => $this->snapshot([], $blocks)]);
        $savedBlocks = $placement->fresh()->printed_snapshot['blocks'];
        $this->assertEquals($blocks, $savedBlocks);
        foreach ([$part->fresh()->characteristics['mana_cost'], $savedBlocks['value'][0]['cost']['value']] as $savedCost) {
            $this->assertSame('0', $savedCost[0]['quantity']);
            $this->assertNull($savedCost[1]['quantity']);
            $this->assertSame('★', $savedCost[1]['symbol']);
        }
    }

    public function test_null_language_observation_requires_unknown_language_mode(): void
    {
        $placement = $this->placement();
        $printing = $this->saveCatalog($placement->printing, ['language_mode' => 'unknown']);
        $this->saveCatalog($placement, ['printed_snapshot' => $this->snapshot([
            'name' => ['status' => 'known', 'value' => [['language_id' => null, 'text' => 'Unidentified title']]],
        ])]);

        $this->assertInvalidField('language_mode', fn () => $this->saveCatalog($printing, ['language_mode' => 'known']));
        $this->assertSame('unknown', $printing->fresh()->language_mode);
    }

    public function test_blank_language_is_rejected_even_when_language_mode_is_unknown(): void
    {
        $placement = $this->placement();
        $this->saveCatalog($placement->printing, ['language_mode' => 'unknown']);

        $this->assertInvalidField('printed_snapshot.fields.name.value.0.language_id', fn () => $this->saveCatalog($placement, [
            'printed_snapshot' => $this->snapshot([
                'name' => ['status' => 'known', 'value' => [['language_id' => ' ', 'text' => 'Unidentified title']]],
            ]),
        ]));
    }

    public function test_a_new_placement_uses_its_own_printing_when_a_different_printing_is_preloaded(): void
    {
        $placement = $this->placement();
        $edition = $placement->printing->catalogEntries()->sole()->edition;
        $foreign = $this->printing($placement->part->card, $edition, 'other');
        $japanese = $this->language('ja', 'Japonais');
        $this->saveCatalog($foreign->languages()->make(), ['language_id' => $japanese->id]);
        $draft = $placement->state->placements()->make()->setRelation('printing', $foreign);

        $this->assertInvalidField('printed_snapshot.fields.name.value.0.language_id', fn () => $this->saveCatalog($draft, [
            'key' => 'variant',
            'card_part_id' => $placement->card_part_id,
            'printed_snapshot' => $this->snapshot([
                'name' => ['status' => 'known', 'value' => [['language_id' => $japanese->id, 'text' => '別のカード']]],
            ]),
        ]));
    }

    private function placement(string $profile = 'pokemon'): CardPrintingPart
    {
        $card = $this->cardDefinition($profile);
        $edition = $this->edition($this->expansion($this->catalog($card->game)));

        return $this->printing($card, $edition)->sides()->sole()->states()->sole()->placements()->sole();
    }

    private function snapshot(array $fields, array $blocks = ['status' => 'unknown']): array
    {
        return ['version' => 1, 'fields' => (object) $fields, 'blocks' => $blocks];
    }

    private function assertInvalidField(string $field, Closure $write): void
    {
        try {
            $write();
            $this->fail("Expected a validation error for $field.");
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey($field, $exception->errors());
        }
    }
}
