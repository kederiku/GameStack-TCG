<?php

namespace Tests\Feature\Cards;

use App\Actions\Cards\DeleteCardGraph;
use App\Models\CardAssembly;
use App\Models\CardPrinting;
use App\Models\CardPrintingState;
use App\Services\CatalogImages;
use Closure;
use Database\Seeders\ContentLanguagesSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use LogicException;
use RuntimeException;
use Tests\Concerns\BuildsCards;
use Tests\Concerns\UsesIsolatedSchema;
use Tests\TestCase;

class CardDeletionTest extends TestCase
{
    use BuildsCards;
    use UsesIsolatedSchema;

    protected function setUp(): void
    {
        parent::setUp();
        $this->createIsolatedSchema();
        $this->artisan('migrate', ['--seed' => true, '--seeder' => ContentLanguagesSeeder::class])->assertSuccessful();

        config(['game-images.disk' => 's3']);
        Storage::fake('s3');
    }

    public function test_versioned_children_require_a_read_version_before_deletion(): void
    {
        $printing = $this->printingFixture();
        $placement = $printing->placements()->sole();
        $part = $placement->part;
        $ability = $part->abilities()->create(['key' => 'attack', 'kind' => 'attack']);
        $stalePart = $part->fresh();
        $staleAbility = $ability->fresh();
        $stalePlacement = $placement->fresh();

        $part->update(['characteristics' => ['hp' => 20]]);
        $ability->update(['reference_text' => 'Updated text']);
        $placement->update(['printed_snapshot' => ['version' => 1, 'fields' => [], 'blocks' => ['status' => 'absent']]]);

        foreach ([$stalePart, $staleAbility, $stalePlacement] as $stale) {
            $this->invalid('lock_version', fn () => $stale->delete());
            $projected = $stale->newQuery()->select('id')->findOrFail($stale->id);
            $this->invalid('lock_version', fn () => $projected->delete());
            $this->assertModelExists($stale);
        }

        $this->assertTrue($ability->delete());
        $this->assertTrue($placement->delete());
        $this->assertTrue($part->delete());
    }

    public function test_restricted_or_rolled_back_graph_delete_keeps_media(): void
    {
        $printing = $this->printingFixture();
        $part = $printing->placements()->sole()->part;
        $edition = $printing->catalogEntries()->sole()->edition;
        $term = $printing->game->cardTraitTerms()->create(['dimension' => 'finish', 'name' => 'Foil', 'key' => 'foil']);
        $printing->traits()->create(['term_id' => $term->id]);
        $image = $this->saveCatalog($printing->images()->make(), ['image' => UploadedFile::fake()->image('card.png')]);
        $edition = $this->saveCatalog($edition, ['image' => UploadedFile::fake()->image('edition.png')]);

        $assembly = $this->panorama($printing);
        $left = $assembly->members()->create(['slot' => 'left', 'printing_id' => $printing->id]);
        $middle = $this->printing($part->card, $edition, 'middle');
        $right = $this->printing($part->card, $edition, 'right');
        $assembly->members()->create(['slot' => 'middle', 'printing_id' => $middle->id]);
        $assembly->members()->create(['slot' => 'right', 'printing_id' => $right->id]);
        $assembly->update(['is_visible' => true]);
        $printing->update(['is_visible' => true]);

        $this->invalid('record', fn () => $printing->delete(), __('validation.cards.printing_in_assembly'));
        $this->invalid('record', fn () => $part->card->delete());
        $this->invalid('record', fn () => $part->delete());
        $this->invalid('record', fn () => $term->delete());
        $this->invalid('record', fn () => $edition->delete(), __('validation.cards.edition_has_cards'));
        $this->invalid('members', fn () => $left->delete(), __('validation.cards.hide_assembly_before_removing_member'));
        $this->assertTrue($printing->fresh()->is_visible);
        $this->assertTrue($assembly->fresh()->is_visible);
        $this->assertSame(3, $assembly->members()->count());
        CatalogImages::disk()->assertExists([$image->image, $edition->image]);

        $assembly->update(['is_visible' => false]);
        $this->assertTrue($left->fresh()->delete());
        DB::beginTransaction();
        try {
            $this->assertTrue($printing->delete());
            $this->assertNull($printing->fresh());
            $this->assertNull($image->fresh());
            CatalogImages::disk()->assertExists($image->image);
        } finally {
            DB::rollBack();
        }

        $restored = CardPrinting::findOrFail($printing->id);
        $this->assertTrue($restored->is_visible);
        $this->assertSame($image->id, $restored->images()->sole()->id);
        $this->assertSame($term->id, $restored->traits()->sole()->term_id);
        $this->assertSame($part->id, $restored->placements()->sole()->card_part_id);
        CatalogImages::disk()->assertExists($image->image);
        $this->assertTrue($restored->delete());
        CatalogImages::disk()->assertMissing($image->image);
    }

    public function test_the_graph_primitive_cannot_delete_a_published_assembly_member(): void
    {
        $printing = $this->printingFixture();
        $other = $this->printing($printing->placements()->sole()->part->card, $printing->catalogEntries()->sole()->edition, 'other');
        $assembly = $this->panorama($printing);
        $member = $assembly->members()->create(['slot' => 'left', 'printing_id' => $printing->id]);
        $assembly->members()->create(['slot' => 'right', 'printing_id' => $other->id]);
        $assembly->update(['is_visible' => true]);

        try {
            $member->deleteGraphRoot();
            $this->fail('The root deletion primitive must reject a member.');
        } catch (LogicException $exception) {
            $this->assertSame('Graph deletion requires a printing or an assembly.', $exception->getMessage());
        }
        $this->assertModelExists($member);
        $this->assertTrue($assembly->fresh()->is_visible);
        $this->invalid('members', fn () => $member->delete());
    }

    public function test_successful_delete_removes_owned_children_and_unreferenced_files(): void
    {
        $printing = $this->printingFixture();
        $placement = $printing->placements()->sole();
        $part = $placement->part;
        $entry = $printing->catalogEntries()->sole();
        $edition = $entry->edition;
        $release = $this->release($edition);
        $distribution = $entry->distributions()->create(['release_id' => $release->id]);
        $language = $printing->languages()->sole();
        $reference = $printing->references()->create(['type' => 'collector-number', 'value' => '007', 'placement_id' => $placement->id]);
        $term = $printing->game->cardTraitTerms()->create(['dimension' => 'finish', 'name' => 'Foil', 'key' => 'foil']);
        $trait = $printing->traits()->create(['term_id' => $term->id, 'side_id' => $placement->side_id]);
        $other = $this->printing($part->card, $edition, 'other');
        $second = $this->printing($part->card, $edition, 'second');
        $outgoing = $printing->relations()->create(['target_printing_id' => $other->id, 'type' => 'reprint', 'sources' => $this->sources()]);
        $incoming = $other->relations()->create(['target_printing_id' => $printing->id, 'type' => 'reprint', 'sources' => $this->sources()]);
        $image = $this->saveCatalog($printing->images()->make(), [
            'state_id' => $placement->state_id, 'image' => UploadedFile::fake()->image('card.png'),
        ]);
        $borrowed = $this->saveCatalog($printing->images()->make(), ['image' => UploadedFile::fake()->image('shared.png')]);
        DB::table('expansion_editions')->where('id', $edition->id)->update(['image' => $borrowed->image]);
        $printing->update(['is_visible' => true]);

        $assembly = $this->panorama($other);
        $left = $assembly->members()->create(['slot' => 'left', 'printing_id' => $other->id]);
        $right = $assembly->members()->create(['slot' => 'right', 'printing_id' => $second->id]);
        $assembled = $this->saveCatalog($assembly->images()->make(), ['image' => UploadedFile::fake()->image('assembly.png')]);
        $assembly->update(['is_visible' => true]);
        DB::transaction(function () use ($assembly, $assembled): void {
            app(DeleteCardGraph::class)->handle($assembly);
            CatalogImages::disk()->assertExists($assembled->image);
        });
        CatalogImages::disk()->assertMissing($assembled->image);
        foreach ([$assembly, $assembled, $left, $right] as $deleted) {
            $this->assertModelMissing($deleted);
        }
        $this->assertModelExists($other);
        $this->assertModelExists($second);

        $side = $placement->side;
        $state = $placement->state;
        // A caller can delete a projected model with unsaved changes without redirecting the operation.
        $projected = CardPrinting::query()->select('id')->findOrFail($printing->id);
        $projected->id = $other->id;
        $this->assertTrue($projected->delete());
        foreach ([$printing, $image, $borrowed, $distribution, $entry, $reference, $trait, $placement, $state, $side, $language, $outgoing, $incoming] as $deleted) {
            $this->assertModelMissing($deleted);
        }
        foreach ([$release, $edition, $term, $part, $part->card, $other, $printing->variantGroup] as $retained) {
            $this->assertModelExists($retained);
        }
        CatalogImages::disk()->assertMissing($image->image);
        CatalogImages::disk()->assertExists($borrowed->image);
        $this->saveCatalog($edition, ['image' => null]);
        CatalogImages::disk()->assertMissing($borrowed->image);
    }

    public function test_a_late_child_deletion_cancellation_restores_the_published_printing_and_its_media(): void
    {
        $printing = $this->printingFixture();
        $printing->update(['is_visible' => true]);
        $placement = $printing->placements()->sole();
        $image = $this->saveCatalog($printing->images()->make(), [
            'state_id' => $placement->state_id, 'image' => UploadedFile::fake()->image('card.png'),
        ]);
        CardPrintingState::deleting(function () use ($image, $placement): bool {
            $this->assertModelMissing($image);
            $this->assertModelMissing($placement);
            CatalogImages::disk()->assertExists($image->image);

            return false;
        });

        try {
            $printing->delete();
            $this->fail('The model event cancelled deletion of a required child.');
        } catch (RuntimeException $exception) {
            $this->assertSame(__('validation.cards.delete_cancelled'), $exception->getMessage());
        }
        $this->assertTrue($printing->fresh()->is_visible);
        $this->assertModelExists($image);
        $this->assertModelExists($placement);
        CatalogImages::disk()->assertExists($image->image);
    }

    private function printingFixture(): CardPrinting
    {
        $card = $this->cardDefinition();

        return $this->printing($card, $this->edition($this->expansion($this->catalog($card->game))));
    }

    private function panorama(CardPrinting $printing): CardAssembly
    {
        return CardAssembly::create(['game_id' => $printing->game_id, 'type' => 'panorama', 'profile' => 'custom',
            'custom_slots' => ['left', 'middle', 'right'], 'key' => 'panorama', 'name' => 'Panorama', 'sources' => $this->sources()]);
    }

    private function sources(): array
    {
        return [['url' => 'https://example.org/observation', 'kind' => 'observation', 'organization' => 'Archive', 'accessed_on' => '2026-11-30']];
    }

    private function invalid(string $field, Closure $operation, ?string $message = null): void
    {
        try {
            $operation();
            $this->fail("Expected validation for $field.");
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey($field, $exception->errors());
            if ($message !== null) {
                $this->assertSame($message, $exception->errors()[$field][0]);
            }
        }
    }
}
