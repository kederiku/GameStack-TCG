<?php

namespace Tests\Feature\Cards;

use App\Models\CardPrintingTrait;
use App\Models\CardRecord;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Tests\Concerns\BuildsCards;
use Tests\TestCase;

class CardOwnershipTest extends TestCase
{
    use BuildsCards;
    use RefreshDatabase;

    public function test_sides_and_reference_placements_belong_to_the_printing_even_within_one_game(): void
    {
        $card = $this->cardDefinition();
        $edition = $this->edition($this->expansion($this->catalog($card->game)));
        $first = $this->printing($card, $edition, 'first');
        $second = $this->printing($card, $edition, 'second');
        $firstSide = $first->sides()->sole();
        $secondState = $second->sides()->sole()->states()->sole();
        $term = $this->saveCatalog($card->game->cardTraitTerms()->make(), ['dimension' => 'rarity', 'key' => 'rare', 'name' => 'Rare']);

        $this->assertRejected($second->traits()->make(), ['side_id' => $firstSide->id, 'term_id' => $term->id], 'side_id', [
            'printing_id' => $second->id, 'game_id' => $card->game_id, 'dimension' => 'rarity',
        ]);
        $this->assertRejected($first->references()->make(), [
            'placement_id' => $secondState->placements()->sole()->id, 'type' => 'collector-number', 'value' => '001',
        ], 'placement_id', ['printing_id' => $first->id, 'game_id' => $card->game_id]);

        $this->assertSqlRejected('card_printing_states', [
            'side_id' => $firstSide->id, 'printing_id' => $second->id, 'game_id' => $card->game_id, 'key' => 'other',
        ], '23503');
        $this->assertSame(1, $firstSide->states()->count());
        $this->assertSame(0, $first->references()->count());
        $this->assertSame(0, $second->traits()->count());
    }

    public function test_unique_primary_and_default_constraints_include_optional_scopes(): void
    {
        $card = $this->cardDefinition();
        $printing = $this->printing($card, $this->edition($this->expansion($this->catalog($card->game))));
        $side = $printing->sides()->sole();
        $parent = ['printing_id' => $printing->id, 'game_id' => $card->game_id];

        $this->assertRejected($printing->languages()->make(), ['language_id' => $this->language('ja', 'Japonais')->id, 'is_primary' => true],
            'is_primary', $parent, '23505');
        $this->assertRejected($side->states()->make(), ['key' => 'other', 'is_default' => true], 'is_default', $parent + ['side_id' => $side->id], '23505');

        $this->saveCatalog($printing->references()->make(), ['type' => 'collector-number', 'value' => '001', 'is_primary' => true]);
        $this->assertRejected($printing->references()->make(), ['placement_id' => null, 'type' => 'promo-code', 'value' => 'A001', 'is_primary' => true],
            'is_primary', $parent, '23505');

        $rare = $this->saveCatalog($card->game->cardTraitTerms()->make(), ['dimension' => 'rarity', 'key' => 'rare', 'name' => 'Rare']);
        $special = $this->saveCatalog($card->game->cardTraitTerms()->make(), ['dimension' => 'rarity', 'key' => 'special', 'name' => 'Special']);
        $stamp = $this->saveCatalog($card->game->cardTraitTerms()->make(), ['dimension' => 'stamp', 'key' => 'league', 'name' => 'League']);
        foreach ([$rare, $stamp] as $term) {
            $this->saveCatalog($printing->traits()->make(), ['term_id' => $term->id]);
        }
        $this->assertRejected($printing->traits()->make(), ['side_id' => null, 'term_id' => $special->id], 'term_id', $parent + ['dimension' => 'rarity'], '23505');
        $this->assertRejected($printing->traits()->make(), ['side_id' => null, 'term_id' => $stamp->id], 'term_id', $parent + ['dimension' => 'stamp'], '23505');
        $this->saveCatalog($printing->traits()->make(), ['side_id' => $side->id, 'term_id' => $special->id]);
        $this->assertRejected($printing->traits()->make(), ['side_id' => $side->id, 'term_id' => $rare->id], 'term_id', $parent + ['dimension' => 'rarity'], '23505');

        $this->assertSame(1, $printing->languages()->count());
        $this->assertSame(1, $side->states()->count());
        $this->assertSame(1, $printing->references()->count());
        $this->assertSame(3, $printing->traits()->count());
    }

    public function test_terms_and_entries_must_share_the_printings_game(): void
    {
        $card = $this->cardDefinition();
        $foreignCard = $this->cardDefinition();
        $edition = $this->edition($this->expansion($this->catalog($card->game)));
        $foreignEdition = $this->edition($this->expansion($this->catalog($foreignCard->game)));
        $printing = $this->printing($card, $edition);
        $term = $this->saveCatalog($foreignCard->game->cardTraitTerms()->make(), ['dimension' => 'stamp', 'key' => 'league', 'name' => 'League']);

        $this->assertRejected($printing->traits()->make(), ['term_id' => $term->id], 'term_id', [
            'printing_id' => $printing->id, 'game_id' => $card->game_id, 'dimension' => 'stamp',
        ]);
        $this->assertRejected($printing->catalogEntries()->make(), ['edition_id' => $foreignEdition->id], 'edition_id', [
            'printing_id' => $printing->id, 'game_id' => $card->game_id,
        ]);
        $this->assertSame(0, CardPrintingTrait::count());
        $this->assertSame($edition->id, $printing->catalogEntries()->sole()->edition_id);
    }

    public function test_a_linked_release_belongs_to_the_entry_edition_and_owns_distribution_metadata(): void
    {
        $card = $this->cardDefinition();
        $expansion = $this->expansion($this->catalog($card->game));
        $edition = $this->edition($expansion);
        $other = $this->edition($expansion, $this->language('ja', 'Japonais'));
        $release = $this->release($edition);
        $foreignRelease = $this->release($other);
        $entry = $this->printing($card, $edition)->catalogEntries()->sole();
        $parent = ['catalog_entry_id' => $entry->id, 'edition_id' => $edition->id, 'game_id' => $card->game_id];

        $this->assertRejected($entry->distributions()->make(), ['release_id' => $foreignRelease->id], 'release_id', $parent);
        $this->assertRejected($entry->distributions()->make(), ['release_id' => $release->id, 'channel' => 'event'], 'channel', $parent, '23514');
        $this->assertSame(0, $entry->distributions()->count());
    }

    public function test_functional_assembly_members_belong_to_the_result_and_their_printing(): void
    {
        $card = $this->cardDefinition();
        $otherCard = $this->cardDefinition('pokemon', $card->game);
        $edition = $this->edition($this->expansion($this->catalog($card->game)));
        $first = $this->printing($card, $edition, 'first');
        $second = $this->printing($otherCard, $edition, 'second');
        $ownPlacement = $first->sides()->sole()->states()->sole()->placements()->sole();
        $foreignPlacement = $second->sides()->sole()->states()->sole()->placements()->sole();
        $assembly = $this->saveCatalog($card->game->cardAssemblies()->make(), [
            'key' => 'union', 'name' => 'V-UNION', 'type' => 'functional', 'profile' => 'v_union', 'result_card_id' => $card->id,
        ]);
        $parent = ['assembly_id' => $assembly->id, 'game_id' => $card->game_id, 'result_card_id' => $card->id, 'assembly_type' => 'functional'];
        $this->assertRejected($assembly->members()->make(), [
            'printing_id' => $second->id, 'placement_id' => $foreignPlacement->id, 'slot' => 'top-left',
        ], 'placement_id', $parent + ['card_part_id' => $foreignPlacement->card_part_id]);
        $this->assertRejected($assembly->members()->make(), [
            'printing_id' => $first->id, 'placement_id' => $foreignPlacement->id, 'slot' => 'top-left',
        ], 'placement_id', $parent + ['card_part_id' => $ownPlacement->card_part_id]);
        $this->assertRejected($assembly->members()->make(), [
            'printing_id' => $first->id, 'placement_id' => null, 'slot' => 'top-left',
        ], 'placement_id', $parent, '23514');

        $this->saveCatalog($assembly->members()->make(), ['printing_id' => $first->id, 'placement_id' => $ownPlacement->id, 'slot' => 'top-left']);
        $this->assertSame($card->id, $assembly->resultCard->id);
        $this->assertSame($ownPlacement->id, $assembly->members()->sole()->placement_id);
    }

    public function test_printing_surface_limits_are_counted_per_parent(): void
    {
        $card = $this->cardDefinition();
        $printing = $this->printing($card, $this->edition($this->expansion($this->catalog($card->game))));
        $side = $printing->sides()->sole();
        $state = $side->states()->sole();
        $part = $state->placements()->sole()->part;

        for ($index = 2; $index <= 20; $index++) {
            $this->saveCatalog($side->states()->make(), ['key' => "state-$index"]);
        }
        for ($index = 2; $index <= 40; $index++) {
            $this->saveCatalog($state->placements()->make(), ['key' => "placement-$index", 'card_part_id' => $part->id]);
        }

        $this->assertThrows(fn () => $this->saveCatalog($side->states()->make(), ['key' => 'extra']),
            fn (ValidationException $exception): bool => isset($exception->errors()['side_id']));
        $this->assertThrows(fn () => $this->saveCatalog($state->placements()->make(), ['key' => 'extra', 'card_part_id' => $part->id]),
            fn (ValidationException $exception): bool => isset($exception->errors()['state_id']));
        $this->assertSame(20, $side->states()->count());
        $this->assertSame(40, $state->placements()->count());
    }

    private function assertRejected(CardRecord $model, array $data, string $field, array $derived, string $sqlState = '23503'): void
    {
        try {
            $this->saveCatalog($model, $data);
            $this->fail("Expected a validation error for $field.");
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey($field, $exception->errors());
        }

        $this->assertSqlRejected($model->getTable(), $data + $derived, $sqlState);
    }

    private function assertSqlRejected(string $table, array $data, string $sqlState): void
    {
        try {
            DB::transaction(fn () => DB::table($table)->insert($data));
            $this->fail("Expected SQLSTATE $sqlState for $table.");
        } catch (QueryException $exception) {
            $this->assertSame($sqlState, (string) $exception->getCode());
        }
    }
}
