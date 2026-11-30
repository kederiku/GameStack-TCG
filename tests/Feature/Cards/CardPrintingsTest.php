<?php

namespace Tests\Feature\Cards;

use App\Models\CardCatalogEntry;
use App\Models\CardReference;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\Concerns\BuildsCards;
use Tests\TestCase;

class CardPrintingsTest extends TestCase
{
    use BuildsCards;
    use RefreshDatabase;

    public function test_same_edition_language_number_accepts_distinct_printings(): void
    {
        $card = $this->cardDefinition('one-piece');
        $edition = $this->edition($this->expansion($this->catalog($card->game)));
        $regular = $this->printing($card, $edition, 'regular');
        $special = $this->printing($card, $edition, 'special');
        $special = $this->saveCatalog($special, ['variant_group_id' => $regular->variant_group_id]);

        foreach ([[$regular, 'r', 'R'], [$special, 'sp', 'SP']] as [$printing, $key, $name]) {
            $term = $this->saveCatalog($card->game->cardTraitTerms()->make(), [
                'dimension' => 'rarity', 'key' => $key, 'name' => $name,
            ]);
            $this->saveCatalog($printing->traits()->make(), ['term_id' => $term->id]);
            $this->saveCatalog($printing->references()->make(), [
                'type' => 'collector-number', 'value' => 'OP09-078', 'is_primary' => true,
            ]);
            $this->assertSame($name, $printing->traits()->sole()->term->name);
        }

        $this->assertSame(2, CardReference::where('value', 'OP09-078')->count());
        $this->assertSame(2, CardCatalogEntry::where('edition_id', $edition->id)->count());
        $this->assertNotSame($regular->id, $special->id);
        $this->assertSame('OP09-078', $regular->references()->sole()->value);
        $this->assertSame(2, $regular->variantGroup->printings()->count());
        $this->assertFalse($regular->is_visible);
        $this->assertFalse($regular->catalogEntries()->sole()->is_visible);
    }

    public function test_edition_language_does_not_force_printed_language(): void
    {
        $card = $this->cardDefinition();
        $japanese = $this->language('ja', 'Japonais');
        $edition = $this->edition($this->expansion($this->catalog($card->game)), $japanese);
        $printing = $this->printing($card, $edition);

        $this->assertSame('en', $printing->languages()->sole()->language->code);
        $this->assertSame($japanese->id, $printing->catalogEntries()->sole()->edition->language_id);
    }

    public function test_multiple_parts_and_two_identities_can_share_a_front(): void
    {
        $card = $this->cardDefinition('magic');
        $edition = $this->edition($this->expansion($this->catalog($card->game)));
        $state = $this->printing($card, $edition)->sides()->sole()->states()->sole();
        $additionalPart = $this->cardPart($card, 'other-form');
        $secondIdentity = $this->cardPart($this->cardDefinition('magic', $card->game));

        $this->saveCatalog($state->placements()->make(), ['key' => 'other-form', 'card_part_id' => $additionalPart->id]);
        $this->saveCatalog($state->placements()->make(), ['key' => 'second-identity', 'card_part_id' => $secondIdentity->id]);

        $this->assertSame(3, $state->placements()->count());
        $this->assertSame(2, $state->placements()->with('part')->get()->pluck('part.card_id')->unique()->count());
    }

    public function test_back_and_printed_states_do_not_duplicate_game_identity(): void
    {
        $card = $this->cardDefinition();
        $edition = $this->edition($this->expansion($this->catalog($card->game)));
        $printing = $this->printing($card, $edition);
        $front = $printing->sides()->sole();
        $revealed = $front->states()->sole();
        $back = $this->saveCatalog($printing->sides()->make(), ['side' => 'back', 'role' => 'standard']);
        $this->saveCatalog($back->states()->make(), ['key' => 'standard', 'is_default' => true]);
        $disguised = $this->saveCatalog($front->states()->make(), ['key' => 'disguised']);
        $placement = $this->saveCatalog($disguised->placements()->make(), [
            'key' => 'main', 'card_part_id' => $revealed->placements()->sole()->card_part_id,
            'printed_snapshot' => ['version' => 1, 'fields' => [
                'name' => ['status' => 'known', 'value' => [['language_id' => $card->reference_language_id, 'text' => 'Bidoof']]],
            ], 'blocks' => ['status' => 'unknown']],
        ]);

        $this->assertSame(2, $printing->sides()->count());
        $this->assertSame(2, $front->states()->count());
        $this->assertSame($revealed->placements()->sole()->card_part_id, $placement->card_part_id);
        $this->assertSame('Bidoof', $placement->printed_snapshot['fields']['name']['value'][0]['text']);
        $this->assertSame(1, $card->game->cards()->count());
    }

    public function test_multiple_stamps_and_side_rarity_override(): void
    {
        $card = $this->cardDefinition();
        $printing = $this->printing($card, $this->edition($this->expansion($this->catalog($card->game))));
        $front = $printing->sides()->sole();
        $back = $this->saveCatalog($printing->sides()->make(), ['side' => 'back']);

        foreach ([
            [null, 'rarity', 'regular'], [$front->id, 'rarity', 'special'],
            [null, 'stamp', 'league'], [$front->id, 'stamp', 'staff'],
        ] as [$side, $dimension, $key]) {
            $term = $this->saveCatalog($card->game->cardTraitTerms()->make(), [
                'dimension' => $dimension, 'key' => $key, 'name' => $key,
            ]);
            $this->saveCatalog($printing->traits()->make(), ['term_id' => $term->id, 'side_id' => $side]);
        }

        $this->assertEqualsCanonicalizing(['special', 'league', 'staff'], $front->effectiveTraits()->pluck('term.key')->all());
        $this->assertEqualsCanonicalizing(['regular', 'league'], $back->effectiveTraits()->pluck('term.key')->all());
    }

    public function test_release_distribution_inherits_its_edition(): void
    {
        $card = $this->cardDefinition();
        $edition = $this->edition($this->expansion($this->catalog($card->game)));
        $printing = $this->printing($card, $edition);
        $entry = $printing->catalogEntries()->sole();
        $release = $this->release($edition);
        $linked = $this->saveCatalog($entry->distributions()->make(), ['release_id' => $release->id, 'product' => 'Starter deck']);
        $this->saveCatalog($entry->distributions()->make(), ['channel' => 'event', 'product' => 'First event', 'announced_period' => 'November 2026']);
        $this->saveCatalog($entry->distributions()->make(), ['channel' => 'event', 'product' => 'Second event']);

        $this->assertSame($edition->id, $linked->edition_id);
        $this->assertSame($release->market_id, $linked->release->market_id);
        $this->assertSame('general', $linked->release->channel);
        $this->assertNull($linked->market_id);
        $this->assertNull($linked->channel);
        $this->assertSame(3, $entry->distributions()->count());
    }

    public function test_panorama_accepts_sourced_custom_slots_without_a_playable_result_or_placement(): void
    {
        $card = $this->cardDefinition();
        $edition = $this->edition($this->expansion($this->catalog($card->game)));
        $printing = $this->printing($card, $edition);
        $draft = $card->game->cardAssemblies()->make();
        $data = [
            'key' => 'panorama', 'name' => 'Illustration', 'type' => 'panorama',
            'profile' => 'custom', 'custom_slots' => ['upper-left', 'lower-right'],
        ];

        $this->assertThrows(fn () => $this->saveCatalog($draft, $data),
            fn (ValidationException $exception): bool => isset($exception->errors()['sources']));
        $assembly = $this->saveCatalog($draft, $data + ['sources' => [[
            'url' => 'https://example.com', 'organization' => 'Example', 'kind' => 'observation', 'accessed_on' => '2026-11-30',
        ]]]);
        $this->assertThrows(fn () => $this->saveCatalog($assembly->members()->make(), ['printing_id' => $printing->id, 'slot' => 'left']),
            fn (ValidationException $exception): bool => isset($exception->errors()['slot']));
        $member = $this->saveCatalog($assembly->members()->make(), ['printing_id' => $printing->id, 'slot' => 'lower-right']);

        $this->assertFalse($assembly->is_visible);
        $this->assertNull($assembly->resultCard);
        $this->assertNull($member->placement_id);
        $this->assertSame('lower-right', $member->slot);
    }

    public function test_new_model_translations_keep_their_content_language_in_use(): void
    {
        $card = $this->cardDefinition();
        $printing = $this->printing($card, $this->edition($this->expansion($this->catalog($card->game))));
        $japanese = $this->language('ja', 'Japonais');
        $state = $printing->sides()->sole()->states()->sole();
        $this->saveCatalog($state, ['display_name' => ['ja' => '未開封']]);

        $this->assertSame('未開封', $state->fresh()->getTranslation('display_name', 'ja'));
        $this->assertThrows(fn () => $japanese->delete(),
            fn (ValidationException $exception): bool => isset($exception->errors()['record']));
        $this->assertNotNull($japanese->fresh());
    }
}
