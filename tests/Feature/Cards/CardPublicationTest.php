<?php

namespace Tests\Feature\Cards;

use App\Models\CardAssembly;
use App\Models\CardPrinting;
use Closure;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Concerns\BuildsCards;
use Tests\TestCase;

class CardPublicationTest extends TestCase
{
    use BuildsCards;
    use RefreshDatabase;

    private function fixture(): CardPrinting
    {
        $card = $this->cardDefinition();

        return $this->printing($card, $this->edition($this->expansion($this->catalog($card->game))));
    }

    private function invalid(string $field, Closure $write): void
    {
        try {
            $write();
            $this->fail("Expected validation for $field.");
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey($field, $exception->errors());
        }
    }

    public function test_incomplete_printing_stays_draft_and_cannot_be_published(): void
    {
        $printing = $this->fixture();
        $printing->catalogEntries()->sole()->delete();
        $this->invalid('catalog_entries', fn () => $printing->update(['is_visible' => true]));
        $this->assertFalse($printing->fresh()->is_visible);
    }

    public function test_rejected_new_printing_can_be_saved_as_draft_without_losing_translations(): void
    {
        $source = $this->fixture();
        $draft = $source->variantGroup->printings()->make(['key' => 'retry', 'name' => 'Reference title', 'is_visible' => true]);
        $draft->setTranslation('display_name', 'fr', 'Titre français');
        $this->invalid('catalog_entries', fn () => $draft->save());
        $this->assertFalse($draft->exists);
        $draft->is_visible = false;
        $this->assertTrue($draft->save());
        $this->assertSame(['fr' => 'Titre français'], $draft->fresh()->getTranslations('display_name'));
    }

    public static function modes(): array
    {
        return [['known'], ['textless'], ['unknown']];
    }

    #[DataProvider('modes')]
    public function test_language_modes_and_non_playable_printings_without_images(string $mode): void
    {
        $printing = $this->fixture();
        $printing->languages()->sole()->delete();
        $printing->placements()->sole()->delete();
        $printing->update(['language_mode' => $mode, 'object_type' => 'insert']);
        if ($mode === 'known') {
            $this->invalid('language_mode', fn () => $printing->update(['is_visible' => true]));
            $printing->languages()->create(['language_id' => $this->language()->id, 'is_primary' => true]);
        }
        $this->assertTrue($printing->update(['is_visible' => true]));
        $this->invalid('placements', fn () => $printing->update(['object_type' => 'card']));
    }

    public function test_variant_group_rejects_different_rule_parts_but_accepts_cosmetic_geometry(): void
    {
        $printing = $this->fixture();
        $printing->update(['is_visible' => true]);
        $part = $printing->placements()->sole()->part;
        $other = $this->printing($part->card, $printing->catalogEntries()->sole()->edition, 'second');
        $other->update(['variant_group_id' => $printing->variant_group_id]);
        $state = $other->sides()->sole()->states()->sole();
        $duplicate = $state->placements()->create(['key' => 'rotated', 'orientation' => 90, 'card_part_id' => $part->id]);
        $other->update(['is_visible' => true]);
        $this->assertTrue($duplicate->update(['orientation' => 180]));
        $new = $this->cardPart($part->card, 'extra');
        $this->invalid('variant_group_id', fn () => $state->placements()->create(['key' => 'extra', 'card_part_id' => $new->id]));
        $this->assertCount(2, $state->placements()->get());
    }

    public function test_fragment_groups_stay_separate(): void
    {
        $first = $this->fixture();
        $second = $this->printing($first->placements()->sole()->part->card, $first->catalogEntries()->sole()->edition, 'bottom');
        $first->placements()->sole()->update(['fragment_key' => 'top']);
        $second->placements()->sole()->update(['fragment_key' => 'bottom']);
        $first->update(['object_type' => 'fragment', 'is_visible' => true]);
        $second->update(['object_type' => 'fragment', 'is_visible' => true]);
        $this->invalid('variant_group_id', fn () => $second->update(['variant_group_id' => $first->variant_group_id]));
    }

    public function test_editing_published_children_revalidates_affected_graph(): void
    {
        $printing = $this->fixture();
        $placement = $printing->placements()->sole();
        $state = $placement->state;
        $second = $this->printing($placement->part->card, $printing->catalogEntries()->sole()->edition, 'second');
        $second->update(['variant_group_id' => $printing->variant_group_id, 'is_visible' => true]);
        $printing->update(['is_visible' => true]);
        $this->invalid('states', fn () => $state->update(['is_default' => false]));
        $this->assertTrue($state->fresh()->is_default);
        $this->invalid('variant_group_id', fn () => $printing->update(['object_type' => 'token']));
        $this->assertSame('card', $printing->fresh()->object_type);
        $this->invalid('placements', fn () => $placement->delete());
        $this->assertDatabaseHas('card_printing_parts', ['id' => $placement->id]);
        $printing->update(['is_visible' => false]);
        $this->assertTrue($placement->fresh()->delete());
    }

    private function source(): array
    {
        return [['url' => 'https://example.org/observation', 'kind' => 'observation', 'organization' => 'Archive', 'accessed_on' => '2026-11-30']];
    }

    public function test_functional_assembly_requires_all_distinct_slots_and_result(): void
    {
        $top = $this->fixture();
        $part = $top->placements()->sole()->part;
        $bottom = $this->printing($part->card, $top->catalogEntries()->sole()->edition, 'bottom');
        $assembly = CardAssembly::create(['game_id' => $top->game_id, 'type' => 'functional', 'profile' => 'legend',
            'result_card_id' => $part->card_id, 'key' => 'legend', 'name' => 'Legend', 'sources' => $this->source()]);
        $assembly->members()->create(['slot' => 'top', 'printing_id' => $top->id, 'placement_id' => $top->placements()->sole()->id]);
        $this->invalid('members', fn () => $assembly->update(['is_visible' => true]));
        $member = $assembly->members()->create(['slot' => 'bottom', 'printing_id' => $bottom->id, 'placement_id' => $bottom->placements()->sole()->id]);
        $this->invalid('members', fn () => $assembly->update(['is_visible' => true]));
        $top->placements()->sole()->update(['fragment_key' => 'top']);
        $bottom->placements()->sole()->update(['fragment_key' => 'bottom']);
        $assembly->update(['is_visible' => true]);
        $this->invalid('members', fn () => $member->delete());
        $this->assertCount(2, $assembly->members()->get());
    }

    public function test_panorama_has_no_playable_result(): void
    {
        $first = $this->fixture();
        $part = $first->placements()->sole()->part;
        $second = $this->printing($part->card, $first->catalogEntries()->sole()->edition, 'panorama-right');
        $assembly = CardAssembly::create(['game_id' => $first->game_id, 'type' => 'panorama', 'profile' => 'meld', 'key' => 'panorama', 'name' => 'Panorama']);
        $assembly->members()->create(['slot' => 'left', 'printing_id' => $first->id]);
        $assembly->members()->create(['slot' => 'right', 'printing_id' => $second->id]);
        $this->invalid('sources', fn () => $assembly->update(['is_visible' => true]));
        $this->assertTrue($assembly->update(['sources' => $this->source(), 'is_visible' => true]));
        $this->invalid('result_card_id', fn () => $assembly->update(['result_card_id' => $part->card_id]));
    }

    public function test_print_run_traits_and_quantities_require_printing_evidence(): void
    {
        $printing = $this->fixture();
        $printing->update(['is_visible' => true]);
        $this->invalid('sources', fn () => $printing->update(['print_quantity' => 500]));
        $term = $printing->game->cardTraitTerms()->create(['dimension' => 'print_run', 'key' => 'early', 'name' => 'Early run']);
        $this->invalid('sources', fn () => $printing->traits()->create(['term_id' => $term->id]));
        $this->assertSame(0, $printing->traits()->count());
        $printing->update(['sources' => $this->source()]);
        $printing->traits()->create(['term_id' => $term->id]);
        $this->invalid('sources', fn () => $printing->update(['sources' => []]));
    }

    public function test_a_language_used_only_in_a_source_scope_cannot_be_deleted(): void
    {
        $printing = $this->fixture();
        $language = $this->language('xy', 'Example');
        $sources = $this->source();
        $sources[0]['scope'] = ['language_id' => $language->id];
        $printing->update(['sources' => $sources]);
        $this->invalid('record', fn () => $language->delete());
        $printing->update(['sources' => []]);
        $language->delete();
        $this->invalid('sources.0.scope.language_id', fn () => $printing->update(['sources' => $sources]));
    }

    public function test_a_source_market_must_exist_and_remains_until_its_last_use_is_removed(): void
    {
        $printing = $this->fixture();
        $market = $this->market();
        $sources = $this->source();
        $sources[0]['scope'] = ['market_id' => $market->id];
        $printing->update(['sources' => $sources]);
        $this->invalid('record', fn () => $market->delete());
        $printing->update(['sources' => []]);
        $market->delete();
        $this->invalid('sources.0.scope.market_id', fn () => $printing->update(['sources' => $sources]));
    }

    public function test_exceptional_claims_require_sources(): void
    {
        $printing = $this->fixture();
        $printing->references()->create(['type' => 'serial-number', 'value' => '001', 'denominator' => '100']);
        $this->invalid('sources', fn () => $printing->update(['is_visible' => true]));
        $this->assertTrue($printing->update(['sources' => $this->source(), 'is_visible' => true]));
        $card = $printing->placements()->sole()->part->card;
        $other = $this->cardDefinition(game: $card->game);
        $this->invalid('sources', fn () => $card->relations()->create(['target_card_id' => $other->id, 'type' => 'interchangeable_name', 'sources' => []]));
        $second = $this->printing($other, $printing->catalogEntries()->sole()->edition, 'error');
        $this->invalid('sources', fn () => $second->relations()->create(['target_printing_id' => $printing->id, 'type' => 'correction', 'sources' => []]));
    }
}
