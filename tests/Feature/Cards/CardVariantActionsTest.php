<?php

namespace Tests\Feature\Cards;

use App\Actions\Cards\CopyCardVariant;
use App\Actions\Cards\CopyMechanicalVariant;
use App\Actions\Cards\CopyPrintedSnapshot;
use App\Actions\Cards\CreateSimpleCard;
use App\Models\Card;
use App\Models\CardPrintingPart;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Concerns\BuildsCards;
use Tests\TestCase;

class CardVariantActionsTest extends TestCase
{
    use BuildsCards;
    use RefreshDatabase;

    private function sources(): array
    {
        return [['url' => 'https://example.org/record', 'organization' => 'Archive', 'kind' => 'observation', 'accessed_on' => '2026-11-30', 'scope' => (object) []]];
    }

    public function test_cosmetic_copy_keeps_part_ids_and_group_and_remaps_owned_children(): void
    {
        $card = $this->cardDefinition();
        $source = $this->printing($card, $this->edition($this->expansion($this->catalog($card->game))));
        $old = $source->placements()->sole();
        $source->references()->create(['type' => 'collector-number', 'value' => '007', 'placement_id' => $old->id]);
        $source->catalogEntries()->sole()->distributions()->create(['product' => 'Booster', 'sources' => $this->sources()]);
        $term = $card->game->cardTraitTerms()->create(['key' => 'foil', 'name' => 'Foil', 'dimension' => 'finish']);
        $source->traits()->create(['term_id' => $term->id, 'side_id' => $old->side_id]);
        $source->update(['sources' => $this->sources(), 'is_visible' => true]);
        $copy = app(CopyCardVariant::class)->handle($source, ['key' => 'foil']);
        $this->assertNotSame($source->id, $copy->id);
        $this->assertSame($source->variant_group_id, $copy->variant_group_id);
        $this->assertFalse($copy->is_visible);
        $this->assertSame(0, CardPrintingPart::where('printing_id', $copy->id)->whereNotIn('card_part_id', [$old->card_part_id])->count());
        $new = $copy->placements()->sole();
        $this->assertNotSame($old->id, $new->id);
        $this->assertSame($new->id, $copy->references()->sole()->placement_id);
        $this->assertSame($new->side_id, $copy->traits()->sole()->side_id);
        $this->assertSame($term->id, $copy->traits()->sole()->term_id);
        $this->assertSame('Booster', $copy->catalogEntries()->sole()->distributions()->sole()->product);
        $this->assertInstanceOf(\stdClass::class, json_decode($copy->fresh()->getRawOriginal('sources'))[0]->scope);
    }

    public function test_mechanical_copy_replaces_only_the_selected_reference_and_links_its_family(): void
    {
        $card = $this->cardDefinition();
        $source = $this->printing($card, $this->edition($this->expansion($this->catalog($card->game))));
        $first = $source->placements()->sole();
        $first->part->abilities()->create(['kind' => 'attack', 'key' => 'hit', 'value' => '0']);
        $other = $this->cardPart($this->cardDefinition(game: $card->game));
        $first->state->placements()->create(['key' => 'other', 'card_part_id' => $other->id]);
        $copy = app(CopyMechanicalVariant::class)->handle($source, $card, ['key' => 'revised', 'family_sources' => $this->sources(),
            'parts' => ['main' => ['characteristics' => ['hp' => 80]]]], ['key' => 'new-print']);
        $this->assertNotSame($source->variant_group_id, $copy->variant_group_id);
        $replacement = $copy->placements()->where('key', 'main')->sole()->part;
        $this->assertNotSame($card->id, $replacement->card_id);
        $this->assertSame(80, $replacement->characteristics['hp']);
        $this->assertSame('0', $replacement->abilities()->sole()->value);
        $this->assertSame($other->id, $copy->placements()->where('key', 'other')->sole()->card_part_id);
        $this->assertSame([], $first->fresh()->part->characteristics);
        $this->assertDatabaseHas('card_relations', ['source_card_id' => $card->id, 'target_card_id' => $replacement->card_id, 'type' => 'mechanical_family']);
        $this->expectException(ValidationException::class);
        app(CopyMechanicalVariant::class)->handle($source, $replacement->card, ['key' => 'unrelated', 'family_sources' => $this->sources()], ['key' => 'third']);
    }

    public static function partKeys(): array
    {
        return [['text'], ['description']];
    }

    #[DataProvider('partKeys')]
    public function test_a_mechanical_part_key_can_match_a_translation_field(string $key): void
    {
        $card = $this->cardDefinition();
        $this->cardPart($card, $key, ['hp' => 40]);
        $source = $this->printing($card, $this->edition($this->expansion($this->catalog($card->game))));
        $copy = app(CopyMechanicalVariant::class)->handle($source, $card, [
            'key' => 'revised', 'family_sources' => $this->sources(), 'parts' => [$key => [
                'characteristics' => ['hp' => 80], 'display_name' => ['fr' => 'Partie'],
            ]],
        ], ['key' => 'revised-printing']);
        $part = $copy->placements()->sole()->part;
        $this->assertSame($key, $part->key);
        $this->assertSame(80, $part->characteristics['hp']);
        $this->assertSame(['fr' => 'Partie'], $part->getTranslations('display_name'));
        $this->assertSame(40, $source->placements()->sole()->part->characteristics['hp']);
    }

    public function test_printed_snapshot_is_an_independent_copy_in_the_reference_language(): void
    {
        $card = $this->cardDefinition('magic');
        $part = $this->cardPart($card, characteristics: ['colors' => ['Red'], 'power' => '0', 'defense' => null]);
        $part->abilities()->create(['key' => 'draw', 'kind' => 'ability', 'reference_text' => 'Draw', 'value' => '*']);
        $source = $this->printing($card, $this->edition($this->expansion($this->catalog($card->game))));
        $old = $source->placements()->sole();
        $placement = app(CopyPrintedSnapshot::class)->handle($old, $old->lock_version);
        $snapshot = $placement->fresh()->printed_snapshot;
        $this->assertSame('0', $snapshot['fields']['power']['value']);
        $this->assertSame('unknown', $snapshot['fields']['defense']['status']);
        $this->assertSame('Red', $snapshot['fields']['colors']['value'][0]['text']);
        $this->assertSame($card->reference_language_id, $snapshot['fields']['colors']['value'][0]['language_id']);
        $this->assertSame('*', $snapshot['blocks']['value'][0]['value']['value']);
        $this->assertSame('Draw', $snapshot['blocks']['value'][0]['text']['value'][0]['text']);
        $part->update(['characteristics' => ['power' => '?']]);
        $this->assertSame($snapshot, $placement->fresh()->printed_snapshot);
    }

    public function test_simple_creation_is_atomic_including_an_edition_from_another_game(): void
    {
        $card = $this->cardDefinition();
        $edition = $this->edition($this->expansion($this->catalog($card->game)));
        $definition = ['key' => 'simple', 'name' => 'Simple', 'reference_language_id' => $card->reference_language_id, 'part' => ['characteristics' => ['hp' => 40]]];
        $action = app(CreateSimpleCard::class);
        $created = $action->handle($card->game, $edition, $definition, ['key' => 'normal', 'language_id' => $card->reference_language_id]);
        $this->assertFalse($created->is_visible);
        $this->assertTrue($created->placements()->sole()->state->is_default);
        $this->assertSame(40, $created->placements()->sole()->part->characteristics['hp']);
        $this->assertSame($edition->id, $created->catalogEntries()->sole()->edition_id);
        try {
            $action->handle($card->game, $this->edition($this->expansion($this->catalog())), ['key' => 'rollback'] + $definition, ['key' => 'wrong']);
            $this->fail('Expected edition validation.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('edition_id', $exception->errors());
        }
        $this->assertFalse(Card::where('key', 'rollback')->exists());
    }

    public function test_an_invalid_number_rolls_back_the_already_created_simple_card_graph(): void
    {
        $existing = $this->cardDefinition();
        $game = $existing->game;
        $edition = $this->edition($this->expansion($this->catalog($game)));
        $action = app(CreateSimpleCard::class);

        try {
            $action->handle($game, $edition, [
                'key' => 'late-reference-error', 'name' => 'Rollback',
                'reference_language_id' => $existing->reference_language_id,
            ], [
                'language_id' => $existing->reference_language_id,
                'reference' => ['type' => 'collector-number', 'value' => ''],
            ]);
            $this->fail('Expected the collector number to fail validation.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('value', $exception->errors());
        }

        $this->assertTrue($game->cards()->sole()->is($existing));
        $this->assertDatabaseCount('card_parts', 0);
        $this->assertDatabaseCount('card_variant_groups', 0);
        $this->assertDatabaseCount('card_printings', 0);
        $this->assertDatabaseCount('card_catalog_entries', 0);
    }
}
