<?php

namespace Tests\Feature\Cards;

use App\Actions\Cards\CopyPrintedSnapshot;
use App\Models\CardPrinting;
use App\Models\Game;
use App\Support\Cards\PublicCards;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Concerns\BuildsCards;
use Tests\Concerns\RefreshesPublicCatalogDatabase;
use Tests\TestCase;

class PublicCardVisibilityTest extends TestCase
{
    use BuildsCards, RefreshesPublicCatalogDatabase;

    private function publicFixture(): CardPrinting
    {
        $game = Game::factory()->create(['slug' => 'pokemon', 'card_profile_key' => 'pokemon']);
        $catalog = $this->catalog($game);
        $edition = $this->edition($this->expansion($catalog, $this->series($catalog)));
        $card = $this->cardDefinition(game: $game);
        $card->update(['is_visible' => true]);

        return $this->publish($this->printing($card, $edition));
    }

    private function publish(CardPrinting $printing): CardPrinting
    {
        $printing->catalogEntries()->sole()->update(['is_visible' => true]);
        $printing->update(['is_visible' => true]);

        return $printing;
    }

    private function source(string $path): array
    {
        return [['url' => 'https://example.test/'.$path, 'organization' => 'Archive', 'kind' => 'observation', 'accessed_on' => '2026-11-30']];
    }

    public function test_equal_ability_orders_match_the_copied_transcription(): void
    {
        $printing = $this->publicFixture();
        $placement = $printing->placements()->sole();
        foreach (['z', 'a'] as $key) {
            $placement->part->abilities()->create(['key' => $key, 'name' => $key, 'kind' => 'ability', 'sort_order' => 0]);
        }
        $copy = app(CopyPrintedSnapshot::class)->handle($placement, $placement->lock_version);
        $this->assertSame(['z', 'a'], collect($copy->printed_snapshot['blocks']['value'])->pluck('title.value.0.text')->all());
        $this->get('/en/pokemon/cards/printings/standard')->assertOk()->assertInertia(fn (Assert $page) => $page
            ->where('card.surfaces.0.states.0.placements.0.reference.abilities.0.key', 'z')
            ->where('card.surfaces.0.states.0.placements.0.reference.abilities.1.key', 'a'));
    }

    public function test_hidden_entry_metadata_never_leaks_through_visible_printing(): void
    {
        $printing = $this->publicFixture();
        $visibleEdition = $printing->catalogEntries()->sole()->edition;
        $hiddenEdition = $this->edition($this->expansion($visibleEdition->expansion->catalog, key: 'secret-set'));
        $hiddenEdition->update(['name' => 'SECRET-EDITION', 'is_visible' => false]);
        $hiddenEntry = $printing->catalogEntries()->create(['edition_id' => $hiddenEdition->id, 'is_visible' => true]);
        $hiddenEntry->distributions()->create(['product' => 'SECRET-EVENT', 'sources' => $this->source('secret-source')]);
        $release = $this->release($visibleEdition);
        $release->update(['source_url' => 'https://example.test/release', 'released_on' => '2026-11-30']);
        $printing->catalogEntries()->where('edition_id', $visibleEdition->id)->sole()->distributions()
            ->create(['product' => 'Visible event', 'release_id' => $release->id]);

        $response = $this->get('/fr/pokemon/cartes/versions/standard');
        $response->assertOk()->assertDontSee('SECRET-EDITION')->assertDontSee('SECRET-EVENT')
            ->assertDontSee('secret-set')->assertDontSee('secret-source');
        $response->assertInertia(fn (Assert $page) => $page
            ->component('games/card')->where('card.key', $printing->key)
            ->has('card.catalogEntries', 1)
            ->where('card.catalogEntries.0.distributions.0.product', 'Visible event')
            ->where('card.catalogEntries.0.distributions.0.releasedOn', '2026-11-30')
            ->where('card.catalogEntries.0.distributions.0.market.key', 'france')
            ->where('card.catalogEntries.0.distributions.0.sourceUrl', 'https://example.test/release'));
        $this->assertSame(1, app(PublicCards::class)->forEdition($visibleEdition, [])->total());
        $this->assertSame(0, app(PublicCards::class)->forEdition($hiddenEdition, [])->total());
    }

    public function test_a_legacy_source_with_an_unknown_market_is_withheld(): void
    {
        $printing = $this->publicFixture();
        $sources = $this->source('former-market');
        $sources[0]['scope'] = ['market_id' => 99999];
        $printing->newQuery()->whereKey($printing->id)->update(['sources' => json_encode($sources)]);
        $this->get('/en/pokemon/cards/printings/standard')->assertOk()->assertDontSee('former-market');
    }

    public function test_each_hidden_ancestor_removes_the_printing_when_it_has_no_other_public_path(): void
    {
        $printing = $this->publicFixture();
        $entry = $printing->catalogEntries()->sole();
        $edition = $entry->edition;
        $expansion = $edition->expansion;
        $url = '/fr/pokemon/cartes/versions/standard';
        foreach ([$printing->game, $expansion->catalog, $expansion->series, $expansion, $edition, $entry, $printing, $printing->placements()->sole()->part->card] as $ancestor) {
            $ancestor->update(['is_visible' => false]);
            $this->assertFalse($printing->fresh()->isEffectivelyVisible());
            $this->get($url)->assertNotFound();
            $this->assertSame(0, app(PublicCards::class)->forEdition($edition, [])->total());
            $ancestor->update(['is_visible' => true]);
        }
        $this->get($url)->assertOk();

        $hiddenCard = $this->cardDefinition(game: $printing->game);
        $hiddenPart = $this->cardPart($hiddenCard);
        $printing->update(['is_visible' => false]);
        $side = $printing->sides()->create(['side' => 'back']);
        $state = $side->states()->create(['key' => 'artwork', 'is_default' => true]);
        $state->placements()->create(['key' => 'art', 'card_part_id' => $hiddenPart->id, 'role' => 'visual-reference']);
        $printing->update(['is_visible' => true]);
        $this->get($url.'?side=front')->assertNotFound();
        $this->assertSame(0, app(PublicCards::class)->forEdition($edition, [])->total());
    }

    public function test_cosmetic_variants_and_mechanical_family_expose_only_public_endpoints(): void
    {
        $printing = $this->publicFixture();
        $edition = $printing->catalogEntries()->sole()->edition;
        $card = $printing->placements()->sole()->part->card;
        $cosmetic = $this->printing($card, $edition, 'foil');
        $cosmetic->update(['variant_group_id' => $printing->variant_group_id]);
        $this->publish($cosmetic);
        $otherCard = $this->cardDefinition(game: $printing->game);
        $otherCard->update(['is_visible' => true]);
        $mechanical = $this->publish($this->printing($otherCard, $edition, 'related-gameplay'));
        $card->relations()->create(['target_card_id' => $otherCard->id, 'type' => 'mechanical_family', 'sources' => $this->source('family')]);
        // Both directions use the same presentation contract.
        $mechanical->relations()->create([
            'target_printing_id' => $printing->id, 'type' => 'correction', 'notes' => 'RELATED-NOTE',
            'sources' => $this->source('related-source'),
        ]);

        $url = '/en/pokemon/cards/printings/standard';
        $this->get($url)->assertOk()->assertInertia(fn (Assert $page) => $page
            ->has('card.variants', 1)->where('card.variants.0.printing.key', 'foil')
            ->has('card.variants.0.editions', 1)
            ->where('card.mechanicalFamily.0.key', 'related-gameplay')
            ->where('card.printingRelations.0.type', 'correction')
            ->where('card.printingRelations.0.printing.key', 'related-gameplay')
            ->where('card.printingRelations.0.notes', 'RELATED-NOTE')
            ->where('card.printingRelations.0.sources.0.url', 'https://example.test/related-source'));
        $mechanical->catalogEntries()->sole()->update(['is_visible' => false]);
        $cosmetic->update(['is_visible' => false]);
        $this->get($url)->assertOk()->assertDontSee('related-gameplay')->assertDontSee('RELATED-NOTE')->assertDontSee('related-source')
            ->assertInertia(fn (Assert $page) => $page->has('card.variants', 0)->has('card.mechanicalFamily', 0)->has('card.printingRelations', 0));
    }

    public static function visualFamilyEndpoints(): array
    {
        return ['visual on the current printing' => [true], 'visual on the related printing' => [false]];
    }

    #[DataProvider('visualFamilyEndpoints')]
    public function test_visual_placements_do_not_create_mechanical_family_links(bool $visualOnCurrent): void
    {
        $printing = $this->publicFixture();
        $edition = $printing->catalogEntries()->sole()->edition;
        $original = $printing->placements()->sole()->part->card;
        $illustration = $this->cardDefinition(game: $printing->game);
        $illustration->update(['is_visible' => true]);
        $visualPart = $this->cardPart($illustration);
        $otherRules = $this->cardDefinition(game: $printing->game);
        $otherRules->update(['is_visible' => true]);
        $other = $this->printing($otherRules, $edition, 'related-printing');
        $visualOwner = $visualOnCurrent ? $printing : $other;
        $visualOwner->sides()->sole()->states()->sole()->placements()->create([
            'key' => 'illustration', 'card_part_id' => $visualPart->id, 'role' => 'visual-reference', 'sort_order' => 1,
        ]);
        $this->publish($other);
        ($visualOnCurrent ? $illustration : $original)->relations()->create([
            'target_card_id' => $visualOnCurrent ? $otherRules->id : $illustration->id,
            'type' => 'mechanical_family', 'sources' => $this->source('family'),
        ]);

        $this->get('/en/pokemon/cards/printings/'.$visualOwner->key)->assertOk()
            ->assertInertia(fn (Assert $page) => $page->where('card.surfaces.0.states.0.placements.1.role', 'visual-reference'));
        $this->get('/en/pokemon/cards/printings/standard')->assertOk()
            ->assertInertia(fn (Assert $page) => $page->has('card.mechanicalFamily', 0));
    }

    public function test_assembly_member_links_to_its_back_placement_and_uses_its_state_image(): void
    {
        config(['game-images.disk' => 'public']);
        Storage::fake('public');
        $top = $this->publicFixture();
        $part = $top->placements()->sole()->part;
        $bottom = $this->printing($part->card, $top->catalogEntries()->sole()->edition, 'assembly-bottom');
        $topPlacement = $top->placements()->sole();
        $topPlacement->update(['fragment_key' => 'top']);
        $front = $bottom->sides()->sole();
        $back = $bottom->sides()->create(['side' => 'back']);
        $standard = $back->states()->create(['key' => 'standard', 'is_default' => true]);
        $artwork = $back->states()->create(['key' => '01']);
        $bottomPlacement = $artwork->placements()->create(['key' => '01', 'card_part_id' => $part->id, 'fragment_key' => 'bottom']);
        foreach ([
            ['state_id' => $front->states()->sole()->id, 'alt_text' => ['en' => 'FRONT-ART']],
            ['state_id' => $standard->id, 'alt_text' => ['en' => 'BACK-DEFAULT-ART']],
            ['state_id' => $artwork->id, 'alt_text' => ['en' => 'EXACT-PLACEMENT-ART']],
        ] as $media) {
            $this->saveCatalog($bottom->images()->make(), [
                ...$media, 'kind' => 'provided', 'image' => UploadedFile::fake()->image('piece.png', 32, 16),
            ]);
        }
        $this->publish($bottom);
        $assembly = $top->game->cardAssemblies()->create([
            'type' => 'functional', 'profile' => 'legend', 'result_card_id' => $part->card_id,
            'key' => 'legend', 'name' => 'Assembled legend', 'sources' => $this->source('assembly-source'),
        ]);
        $assembly->members()->create(['slot' => 'top', 'printing_id' => $top->id, 'placement_id' => $topPlacement->id]);
        $assembly->members()->create(['slot' => 'bottom', 'printing_id' => $bottom->id, 'placement_id' => $bottomPlacement->id, 'sort_order' => 1]);
        $assembly->update(['is_visible' => true]);

        $url = '/en/pokemon/cards/printings/assembly-bottom?part=01&side=back&state=01';
        $this->get('/en/pokemon/cards/printings/standard?assembly=legend')->assertOk()->assertInertia(fn (Assert $page) => $page
            ->where('card.assemblies.0.members.0.placement.image', null)
            ->where('card.assemblies.0.members.1.printing.image.alt', 'FRONT-ART')
            ->where('card.assemblies.0.members.1.placement.url', $url)
            ->where('card.assemblies.0.members.1.placement.image.alt', 'EXACT-PLACEMENT-ART'));
        $this->get($url)->assertOk()->assertInertia(fn (Assert $page) => $page
            ->where('card.selected.sideKey', 'back')
            ->where('card.selected.stateKey', '01')
            ->where('card.selected.placementKey', '01'));
        $this->get('/fr/pokemon/cartes/versions/standard?assembly=legend')->assertOk()->assertInertia(fn (Assert $page) => $page
            ->where('card.assemblies.0.members.1.placement.url', '/fr/pokemon/cartes/versions/assembly-bottom?part=01&side=back&state=01'));
    }

    public function test_assembly_result_and_media_require_every_member_to_be_public(): void
    {
        config(['game-images.disk' => 'public']);
        Storage::fake('public');
        $top = $this->publicFixture();
        $edition = $top->catalogEntries()->sole()->edition;
        $part = $top->placements()->sole()->part;
        $bottom = $this->printing($part->card, $edition, 'assembly-bottom');
        $top->placements()->sole()->update(['fragment_key' => 'top']);
        $bottomPlacement = $bottom->placements()->sole();
        $bottomPlacement->update(['fragment_key' => 'bottom']);
        $part->update(['name' => 'Assembly main rules']);
        $this->cardPart($part->card, 'second')->update(['name' => 'Assembly second rules', 'sort_order' => 1]);
        $this->publish($bottom);
        $assembly = $top->game->cardAssemblies()->create([
            'type' => 'functional', 'profile' => 'legend', 'result_card_id' => $part->card_id,
            'key' => 'legend', 'name' => 'Assembled legend', 'sources' => $this->source('assembly-source'),
        ]);
        $assembly->members()->create(['slot' => 'top', 'printing_id' => $top->id, 'placement_id' => $top->placements()->sole()->id]);
        $assembly->members()->create(['slot' => 'bottom', 'printing_id' => $bottom->id, 'placement_id' => $bottomPlacement->id, 'orientation' => 180, 'sort_order' => 1]);
        $this->saveCatalog($assembly->images()->make(), [
            'kind' => 'assembled', 'image' => UploadedFile::fake()->image('assembled.png', 32, 16),
            'alt_text' => ['en' => 'ASSEMBLY-MEDIA'],
        ]);
        $assembly->update(['is_visible' => true]);

        $url = '/en/pokemon/cards/printings/standard?assembly=legend';
        $this->get($url)->assertOk()->assertInertia(fn (Assert $page) => $page
            ->where('card.selected.assemblyKey', 'legend')
            ->has('card.assemblies', 1)->has('card.assemblies.0.result', 2)
            ->where('card.assemblies.0.result.1.name.value', 'Assembly second rules')
            ->where('card.assemblies.0.members.1.slot', 'bottom')->where('card.assemblies.0.members.1.orientation', 180)
            ->where('card.assemblies.0.members.1.printing.key', 'assembly-bottom')
            ->where('card.assemblies.0.images.0.alt', 'ASSEMBLY-MEDIA')
            ->has('card.surfaces.0.states.0.images', 0));
        $this->get('/en/pokemon/cards/printings/legend')->assertNotFound();
        $unrelated = $this->publish($this->printing($part->card, $edition, 'unrelated'));
        $this->get('/en/pokemon/cards/printings/'.$unrelated->key.'?assembly=legend')->assertOk()
            ->assertInertia(fn (Assert $page) => $page->where('card.selected.assemblyKey', null)->has('card.assemblies', 0));

        foreach ([$assembly, $bottom->catalogEntries()->sole()] as $ancestor) {
            $ancestor->update(['is_visible' => false]);
            $this->assertFalse($assembly->fresh()->isEffectivelyVisible());
            $this->get($url)->assertOk()->assertDontSee('ASSEMBLY-MEDIA')->assertDontSee('Assembled legend')
                ->assertDontSee('Assembly second rules')->assertDontSee('assembly-source')->assertDontSee('assembly-bottom')
                ->assertInertia(fn (Assert $page) => $page->where('card.selected.assemblyKey', null)->has('card.assemblies', 0)
                    ->where('localizedUrls.fr', '/fr/pokemon/cartes/versions/standard'));
            $ancestor->update(['is_visible' => true]);
        }
    }
}
