<?php

namespace Tests\Feature\Cards;

use App\Models\Game;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\Concerns\BuildsCards;
use Tests\Concerns\RefreshesPublicCatalogDatabase;
use Tests\TestCase;

class PublicCardsTest extends TestCase
{
    use BuildsCards, RefreshesPublicCatalogDatabase;

    public function test_catalog_order_sorts_references_naturally_after_editorial_order(): void
    {
        $card = $this->cardDefinition(game: Game::factory()->create(['slug' => 'lorcana']));
        $card->update(['is_visible' => true]);
        $edition = $this->edition($this->expansion($this->catalog($card->game)));
        foreach (['208', '51', '10', '2', '02', 'A10', 'A2', 'OP10-2', 'OP2-10', 'OP2-2', null, '999'] as $index => $number) {
            $printing = $this->printing($card, $edition, 'printing-'.$index);
            $printing->update(['is_visible' => true]);
            $printing->catalogEntries()->sole()->update(['is_visible' => true, 'sort_order' => $number === '999' ? 0 : 1]);
            if ($number !== null) {
                $printing->references()->create(['type' => 'collector-number', 'value' => $number, 'is_primary' => true]);
            }
        }

        $this->get('/fr/lorcana/international/base-set')->assertOk()->assertInertia(fn (Assert $page) => $page
            ->where('expansion.cards.data', fn ($cards) => $cards->pluck('key')->all() === [
                'printing-11', 'printing-3', 'printing-4', 'printing-2', 'printing-1', 'printing-0',
                'printing-6', 'printing-5', 'printing-9', 'printing-8', 'printing-7', 'printing-10',
            ]));
    }

    public function test_single_value_facets_remain_useful_when_other_printings_are_unspecified(): void
    {
        $card = $this->cardDefinition(game: Game::factory()->create(['slug' => 'lorcana']));
        $card->update(['is_visible' => true]);
        $edition = $this->edition($this->expansion($this->catalog($card->game)));
        $finish = $card->game->cardTraitTerms()->create(['dimension' => 'finish', 'key' => 'foil', 'name' => 'Foil']);
        $printings = collect(['known', 'unspecified'])->map(function ($key) use ($card, $edition) {
            $printing = $this->printing($card, $edition, $key);
            $printing->update(['is_visible' => true]);
            $printing->catalogEntries()->sole()->update(['is_visible' => true]);

            return $printing;
        });
        $printings[0]->traits()->create(['term_id' => $finish->id]);
        $url = '/fr/lorcana/international/base-set';
        $this->get($url)->assertOk()->assertInertia(fn (Assert $page) => $page
            ->where('expansion.cards.total', 2)
            ->where('expansion.cards.facets.filterable.finish', true)
            ->where('expansion.cards.facets.filterable.rarity', false)
            ->where('expansion.cards.facets.filterable.language', false));
        $this->get($url.'?finish=foil')->assertOk()->assertInertia(fn (Assert $page) => $page
            ->where('expansion.cards.total', 1)->where('expansion.cards.facets.filterable.finish', true));
        $printings[1]->traits()->create(['term_id' => $finish->id]);
        $this->get($url)->assertOk()->assertInertia(fn (Assert $page) => $page
            ->where('expansion.cards.facets.filterable.finish', false));
    }

    public function test_edition_paginates_physical_printings_and_batches_tile_queries(): void
    {
        $card = $this->cardDefinition(game: Game::factory()->create(['slug' => 'pokemon']));
        $card->update(['is_visible' => true]);
        $edition = $this->edition($this->expansion($this->catalog($card->game)));
        $rarity = $card->game->cardTraitTerms()->create(['dimension' => 'rarity', 'key' => 'rare', 'name' => 'Rare']);
        $finish = $card->game->cardTraitTerms()->create(['dimension' => 'finish', 'key' => 'foil', 'name' => 'Foil']);
        $japanese = $this->language('ja', 'Japanese');

        foreach (range(1, 37) as $index) {
            $key = sprintf('printing-%02d', $index);
            $printing = $this->printing($card, $edition, $key);
            $printing->references()->create(['type' => 'collector-number', 'value' => '007', 'denominator' => '100', 'is_primary' => true]);
            $printing->traits()->create(['term_id' => $rarity->id]);
            $printing->traits()->create(['term_id' => $finish->id]);
            $printing->languages()->create(['language_id' => $japanese->id]);
            $entry = $printing->catalogEntries()->sole();
            $entry->distributions()->create(['product' => 'Retail']);
            $entry->distributions()->create(['product' => 'Anniversary']);
            $entry->update(['is_visible' => true]);
            $printing->update(['name' => 'Printing '.$key, 'is_visible' => true]);
        }

        $url = '/en/pokemon/international/base-set';
        DB::enableQueryLog();
        try {
            $firstPage = $this->get($url.'?edition=EN&cardLanguage=JA&rarity=rare&finish=foil&q=007%2F100');
            $firstQueries = DB::getQueryLog();
            DB::flushQueryLog();
            $secondPage = $this->get($url.'?cardLanguage=JA&rarity=rare&finish=foil&q=007%2F100&cardPage=2');
            $secondQueries = DB::getQueryLog();
        } finally {
            DB::disableQueryLog();
            DB::flushQueryLog();
        }

        $firstPage->assertOk()->assertInertia(fn (Assert $page) => $page->has('expansion.cards.data', 36)
            ->where('expansion.cards.total', 37)->where('expansion.cards.lastPage', 2)
            ->where('expansion.cards.data.0.key', 'printing-01')->where('expansion.cards.data.35.key', 'printing-36')
            ->where('expansion.cards.data.0.mainReference', '007/100')
            ->where('expansion.cards.filters.cardLanguage', 'ja')
            ->where('expansion.cards.links.2.url', url($url.'?edition=en&q=007%2F100&cardLanguage=ja&rarity=rare&finish=foil&cardPage=2'))
            ->has('expansion.cards.facets.languages', 2)
            ->has('expansion.cards.facets.rarities', 1)
            ->has('expansion.cards.facets.finishes', 1));
        $secondPage->assertOk()->assertInertia(fn (Assert $page) => $page->has('expansion.cards.data', 1)
            ->where('localizedUrls.fr', '/fr/pokemon/international/base-set?q=007%2F100&cardLanguage=ja&rarity=rare&finish=foil&cardPage=2')
            ->where('expansion.cards.data.0.key', 'printing-37')->where('expansion.cards.currentPage', 2));
        $this->assertSame(count($secondQueries), count($firstQueries));

        $return = '/en/pokemon?catalog=international&sort=name&page=2';
        $this->get($url.'?edition=en&returnTo='.rawurlencode($return))
            ->assertOk()->assertInertia(fn (Assert $page) => $page
            ->where('expansion.cards.links.2.url', url($url.'?edition=en&returnTo='.rawurlencode($return).'&cardPage=2'))
            ->where('localizedUrls.fr', '/fr/pokemon/international/base-set?edition=en&returnTo='.rawurlencode(str_replace('/en/', '/fr/', $return))));
    }

    public function test_search_treats_wildcards_as_literals_and_uses_localized_name_order(): void
    {
        $card = $this->cardDefinition(game: Game::factory()->create(['slug' => 'magic']));
        $card->update(['is_visible' => true]);
        $edition = $this->edition($this->expansion($this->catalog($card->game)));
        $first = $this->printing($card, $edition, 'percent');
        $second = $this->printing($card, $edition, 'underscore');
        $first->update(['name' => '100% literal', 'display_name' => ['fr' => 'Zèbre']]);
        $second->update(['name' => '100_ literal', 'display_name' => ['fr' => 'Abeille']]);
        foreach ([$first, $second] as $printing) {
            $printing->catalogEntries()->sole()->update(['is_visible' => true]);
            $printing->update(['is_visible' => true]);
        }

        $url = '/fr/magic/international/base-set';
        foreach (['%25' => 'percent', '%5F' => 'underscore'] as $term => $key) {
            $this->get($url.'?q='.$term)->assertOk()->assertInertia(fn (Assert $page) => $page
                ->where('expansion.cards.total', 1)->where('expansion.cards.data.0.key', $key));
        }
        $this->get($url.'?cardSort=name')->assertOk()->assertInertia(fn (Assert $page) => $page
            ->where('expansion.cards.data.0.key', 'underscore')->where('expansion.cards.data.1.key', 'percent'));
    }

    public function test_detail_projects_reference_and_material_observations_independently(): void
    {
        $card = $this->cardDefinition('magic', Game::factory()->create(['slug' => 'magic', 'card_profile_key' => 'magic']));
        $japanese = $this->language('ja', 'Japanese');
        $card->update([
            'reference_language_id' => $japanese->id, 'reference_description' => '説明', 'verified_on' => '2026-11-30',
            'external_references' => [['kind' => 'official', 'identifier' => '0003', 'url' => 'https://example.test/card']],
            'is_visible' => true,
        ]);
        $cost = [['kind' => 'resource', 'symbol' => 'X', 'quantity' => '0']];
        $part = $this->cardPart($card, characteristics: ['mana_cost' => $cost, 'mana_value' => '0.5', 'power' => '*', 'loyalty' => '0']);
        $part->update(['subtitle' => '副題', 'reference_flavor_text' => '余韻']);
        $part->abilities()->create(['key' => 'effect', 'kind' => 'effect', 'reference_text' => '現行ルール', 'value' => '0', 'cost' => $cost]);
        $edition = $this->edition($this->expansion($this->catalog($card->game)));
        $printing = $this->printing($card, $edition);
        $placement = $printing->placements()->sole();
        $placement->update(['printed_snapshot' => [
            'version' => 1,
            'fields' => [
                'name' => ['status' => 'known', 'value' => [['language_id' => $japanese->id, 'text' => '物理名']]],
                'power' => ['status' => 'absent'],
                'mana_value' => ['status' => 'known', 'value' => '0.0'],
            ],
            'blocks' => ['status' => 'unknown'],
        ]]);
        $printing->references()->create([
            'placement_id' => $placement->id, 'type' => 'collector-number', 'namespace' => 'Set',
            'value' => '0001', 'denominator' => '099', 'is_primary' => true,
        ]);
        $printing->update(['width_mm' => '63.50', 'material' => 'Paper', 'notes' => 'Matt surface']);
        $printing->update(['print_quantity' => 100, 'sources' => [[
            'url' => 'https://example.test/printing', 'organization' => 'Archive', 'kind' => 'observation',
            'accessed_on' => '2026-11-30',
            'scope' => ['field' => 'print_quantity', 'language_id' => $japanese->id, 'market_id' => $this->market()->id, 'period' => '2026'],
        ]]]);
        $printing->sides()->sole()->update(['illustration_credit' => 'Illustrator']);
        $printing->catalogEntries()->sole()->update(['is_visible' => true]);
        $printing->update(['is_visible' => true]);

        $this->get('/fr/magic/cartes/versions/standard')->assertOk()->assertInertia(fn (Assert $page) => $page
            ->component('games/card')->where('card.profileKey', 'magic')
            ->where('card.printingDetails', [
                'objectType' => 'card', 'languageMode' => 'known', 'widthMm' => '63.50', 'heightMm' => null,
                'material' => 'Paper', 'printQuantity' => 100, 'notes' => 'Matt surface',
            ])
            ->where('card.sources.0', [
                'url' => 'https://example.test/printing', 'organization' => 'Archive', 'kind' => 'observation',
                'accessedOn' => '2026-11-30',
                'scope' => ['field' => 'print_quantity', 'language' => 'ja', 'market' => 'france', 'period' => '2026'],
            ])
            ->where('card.references.0', [
                'type' => 'collector-number', 'namespace' => 'Set', 'value' => '0001', 'denominator' => '099', 'isPrimary' => true,
                'placement' => ['sideKey' => 'front', 'stateKey' => 'standard', 'placementKey' => 'main'],
            ])
            ->where('card.surfaces.0.illustrationCredit', 'Illustrator')
            ->has('card.surfaces.0.states.0.placements.0', fn (Assert $placement) => $placement
                ->where('reference.subtitle', ['value' => '副題', 'language' => 'ja', 'fallback' => true])
                ->where('reference.description', ['value' => '説明', 'language' => 'ja', 'fallback' => true])
                ->where('reference.verifiedOn', '2026-11-30')
                ->where('reference.externalReferences.0', ['kind' => 'official', 'identifier' => '0003', 'url' => 'https://example.test/card'])
                ->where('reference.flavorText.value', '余韻')
                ->where('reference.fields.0.cost.0', [...$cost[0], 'condition' => null])
                ->where('reference.fields.1.value', '0.5')
                ->where('reference.fields.2.value', '*')
                ->where('reference.fields.3.value', '0')
                ->where('reference.abilities.0.value', '0')
                ->where('printedSnapshot.fields.name.value.0', ['language' => 'ja', 'text' => '物理名'])
                ->where('printedSnapshot.fields.mana_value.value', '0.0')
                ->where('printedSnapshot.fields.power', ['status' => 'absent'])
                ->where('printedSnapshot.blocks', ['status' => 'unknown'])->etc()));
    }

    public function test_foreign_or_missing_view_parameters_use_one_coherent_selection(): void
    {
        config(['game-images.disk' => 'public']);
        Storage::fake('public');
        $card = $this->cardDefinition(game: Game::factory()->create(['slug' => 'lorcana']));
        $card->update(['is_visible' => true]);
        $edition = $this->edition($this->expansion($this->catalog($card->game)));
        $printing = $this->printing($card, $edition);
        $other = $this->printing($card, $edition, 'other');
        $front = $printing->sides()->sole();
        $frontState = $front->states()->sole();
        $front->states()->create(['key' => '01', 'sort_order' => 1]);
        $front->states()->create(['key' => '1', 'sort_order' => 2]);
        foreach (['01', '1'] as $index => $numericKey) {
            $frontState->placements()->create(['key' => $numericKey, 'sort_order' => $index + 1, 'card_part_id' => $frontState->placements()->firstOrFail()->card_part_id]);
        }
        $back = $printing->sides()->create(['side' => 'back', 'illustration_credit' => 'Back artist']);
        $backState = $back->states()->create(['key' => 'artwork', 'is_default' => true]);
        $other->sides()->sole()->states()->create(['key' => 'foreign-state']);
        $frontRarity = $card->game->cardTraitTerms()->create(['dimension' => 'rarity', 'key' => 'rare', 'name' => 'Rare']);
        $backRarity = $card->game->cardTraitTerms()->create(['dimension' => 'rarity', 'key' => 'promo', 'name' => 'Promo']);
        $foil = $card->game->cardTraitTerms()->create(['dimension' => 'finish', 'key' => 'foil', 'name' => 'Foil']);
        $matte = $card->game->cardTraitTerms()->create(['dimension' => 'finish', 'key' => 'matte', 'name' => 'Matte']);
        $printing->traits()->create(['term_id' => $frontRarity->id]);
        $printing->traits()->create(['term_id' => $foil->id]);
        $printing->traits()->create(['term_id' => $backRarity->id, 'side_id' => $back->id]);
        $printing->traits()->create(['term_id' => $matte->id, 'side_id' => $back->id]);
        foreach ([
            [$printing, ['state_id' => $frontState->id], 'Front image', 0],
            [$printing, ['side_id' => $back->id], 'Back image', 0],
            [$printing, ['state_id' => $backState->id], 'Back state image', 5],
            [$printing, [], 'Shared image', 10],
            [$other, [], 'FOREIGN-IMAGE', 0],
        ] as [$owner, $scope, $alt, $order]) {
            $this->saveCatalog($owner->images()->make(), [
                ...$scope, 'alt_text' => ['en' => $alt], 'sort_order' => $order,
                'image' => UploadedFile::fake()->image('art.png', 32, 16),
            ]);
        }
        $printing->catalogEntries()->sole()->update(['is_visible' => true]);
        $printing->update(['is_visible' => true]);

        $url = '/en/lorcana/cards/printings/standard';
        foreach (['', '?side=foreign&state=foreign-state&part=foreign-part&assembly=foreign', '?side=front&state=artwork&part=missing'] as $query) {
            $this->get($url.$query)->assertOk()->assertDontSee('FOREIGN-IMAGE')->assertInertia(fn (Assert $page) => $page
                ->where('card.selected', ['sideKey' => 'front', 'stateKey' => 'standard', 'placementKey' => 'main', 'assemblyKey' => null])
                ->has('card.surfaces.0.states.0.images', 2)
                ->where('card.surfaces.0.states.0.images.0.alt', 'Front image')
                ->where('card.surfaces.0.states.0.images.1.alt', 'Shared image'));
        }
        $this->get($url.'?state=1')->assertOk()->assertInertia(fn (Assert $page) => $page->where('card.selected.stateKey', '1'));
        $this->get($url.'?part=1')->assertOk()->assertInertia(fn (Assert $page) => $page->where('card.selected.placementKey', '1'));
        $this->get($url.'?side=back&state=standard&part=main')->assertOk()->assertInertia(fn (Assert $page) => $page
            ->where('card.selected', ['sideKey' => 'back', 'stateKey' => 'artwork', 'placementKey' => null, 'assemblyKey' => null])
            ->has('card.surfaces.1.states.0.placements', 0)
            ->where('card.surfaces.1.illustrationCredit', 'Back artist')
            ->where('card.surfaces.1.states.0.images.0.alt', 'Back image')
            ->where('card.surfaces.1.states.0.images.1.alt', 'Back state image')
            ->where('card.surfaces.1.states.0.images.2.alt', 'Shared image')
            ->where('card.surfaces.0.traits', [
                ['dimension' => 'finish', 'key' => 'foil', 'name' => 'Foil'],
                ['dimension' => 'rarity', 'key' => 'rare', 'name' => 'Rare'],
            ])
            ->where('card.surfaces.1.traits', [
                ['dimension' => 'finish', 'key' => 'foil', 'name' => 'Foil'],
                ['dimension' => 'finish', 'key' => 'matte', 'name' => 'Matte'],
                ['dimension' => 'rarity', 'key' => 'promo', 'name' => 'Promo'],
            ]));
        $this->get('/en/lorcana/international/base-set?rarity=promo&finish=matte')->assertOk()->assertInertia(fn (Assert $page) => $page
            ->where('expansion.cards.total', 1)->has('expansion.cards.facets.rarities', 2));
        $this->get('/en/lorcana/international/base-set?finish=foil')->assertOk()->assertInertia(fn (Assert $page) => $page
            ->where('expansion.cards.filters.finish', 'foil')->where('expansion.cards.total', 1));
    }

    public function test_nonplayable_objects_keep_language_modes_and_can_have_only_a_back(): void
    {
        $game = Game::factory()->create(['slug' => 'pokemon']);
        $edition = $this->edition($this->expansion($this->catalog($game)));
        foreach (['textless', 'unknown'] as $mode) {
            $group = $game->cardVariantGroups()->create(['key' => $mode, 'name' => ucfirst($mode)]);
            $printing = $group->printings()->create(['key' => $mode, 'name' => ucfirst($mode), 'object_type' => 'marker', 'language_mode' => $mode]);
            $side = $printing->sides()->create(['side' => 'back']);
            $side->states()->create(['key' => 'normal', 'is_default' => true]);
            $printing->catalogEntries()->create(['edition_id' => $edition->id, 'is_visible' => true]);
            $printing->update(['is_visible' => true]);

            $this->get('/en/pokemon/cards/printings/'.$mode)->assertOk()->assertInertia(fn (Assert $page) => $page
                ->where('card.printingDetails.objectType', 'marker')->where('card.printingDetails.languageMode', $mode)
                ->where('card.selected.sideKey', 'back')->where('card.selected.stateKey', 'normal')
                ->where('card.selected.placementKey', null)->has('card.surfaces.0.states.0.placements', 0)
                ->has('card.languages', 0));
        }
    }
}
