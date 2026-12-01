<?php

namespace Tests\Feature\Cards;

use App\Http\Middleware\HandleInertiaRequests;
use App\Models\Game;
use App\Support\Localization\LocalizedRoutes;
use Tests\Concerns\BuildsCards;
use Tests\Concerns\RefreshesPublicCatalogDatabase;
use Tests\TestCase;

class LocalizedCardsTest extends TestCase
{
    use BuildsCards, RefreshesPublicCatalogDatabase;

    public function test_printing_identity_survives_routes_view_parameters_and_locale_switch(): void
    {
        $game = Game::factory()->create(['slug' => 'pokemon']);
        $card = $this->cardDefinition(game: $game);
        $card->update(['is_visible' => true]);
        $edition = $this->edition($this->expansion($this->catalog($game, key: 'cartes'), key: 'versions'));
        $this->expansion($this->catalog($game, key: 'cards'), key: 'printings');
        $printing = $this->printing($card, $edition, 'pika-001');
        $printing->catalogEntries()->sole()->update(['is_visible' => true]);
        $printing->update(['is_visible' => true, 'display_name' => ['fr' => 'Éclair', 'en' => 'Lightning']]);

        $paths = ['fr' => '/fr/pokemon/cartes/versions/pika-001', 'en' => '/en/pokemon/cards/printings/pika-001'];
        $query = '?side=front&state=standard&part=main';
        $parameters = ['game' => 'pokemon', 'printingKey' => 'pika-001'];
        foreach (['fr' => 'en', 'en' => 'fr'] as $locale => $other) {
            $this->assertSame($paths[$locale], LocalizedRoutes::url('games.cards.show', $parameters, $locale));
            $this->get($paths[$locale].$query.'&q=ignored&edition=ignored&redirect=https://example.test', $this->inertiaHeaders())
                ->assertOk()->assertJsonPath('component', 'games/card')
                ->assertJsonPath('props.card.key', 'pika-001')
                ->assertJsonPath('props.card.title.value', $locale === 'fr' ? 'Éclair' : 'Lightning')
                ->assertJsonPath('props.localizedUrls.'.$other, $paths[$other].$query)
                ->assertJsonPath('props.metadata.canonical', url($paths[$locale]))
                ->assertJsonPath('props.metadata.alternates.'.$other, url($paths[$other]))
                ->assertJsonPath('props.metadata.robots', null);
        }
        $this->get('/fr/pokemon/cartes/versions')->assertOk();
        $this->get('/en/pokemon/cards/printings')->assertOk();
        $this->post('/fr/preferences/langue', [
            'locale' => 'en', 'route' => 'games.cards.show', 'target' => $paths['en'].$query.'&redirect=%2Fignored#assembly',
        ])->assertStatus(303)->assertRedirect($paths['en'].$query.'#assembly');

        $printing->update(['is_visible' => false]);
        $this->get($paths['fr'])->assertNotFound()->assertDontSee('Éclair')->assertDontSee('rel="canonical"', false);
        $this->get($paths['en'])->assertNotFound()->assertDontSee('Lightning');
        $game->update(['slug' => 'versions']);
        $this->get('/fr/versions')->assertOk();
    }

    public function test_card_filters_keep_edition_and_follow_catalog_metadata_policy(): void
    {
        $game = Game::factory()->create(['slug' => 'magic']);
        $expansion = $this->expansion($this->catalog($game));
        $this->edition($expansion);
        $japaneseEdition = $this->edition($expansion, $this->language('ja', 'Japanese'));
        $card = $this->cardDefinition(game: $game);
        $card->update(['is_visible' => true]);
        $printing = $this->printing($card, $japaneseEdition);
        $printing->catalogEntries()->sole()->update(['is_visible' => true]);
        $printing->update(['is_visible' => true]);

        $path = '/fr/magic/international/base-set';
        $this->get($path.'?edition=JA&q=Example&cardSort=name&cardPage=999&utm=ignored', $this->inertiaHeaders())
            ->assertOk()->assertJsonPath('props.expansion.selectedEdition.language.code', 'ja')
            ->assertJsonPath('props.expansion.cards.currentPage', 1)
            ->assertJsonPath('props.metadata.canonical', url($path.'?edition=ja&q=Example&cardSort=name'))
            ->assertJsonPath('props.metadata.robots', 'noindex,follow')
            ->assertJsonPath('props.metadata.alternates', []);
        $this->get($path.'?cardSort=catalog&cardPage=1', $this->inertiaHeaders())
            ->assertOk()->assertJsonPath('props.metadata.canonical', url($path))
            ->assertJsonPath('props.metadata.robots', null)
            ->assertJsonPath('props.metadata.alternates.en', url('/en/magic/international/base-set'));
        $this->get('/fr/magic?cardLanguage=ja&side=back', $this->inertiaHeaders())->assertOk()
            ->assertJsonPath('props.localizedUrls.en', '/en/magic');
    }

    public function test_locale_switch_preserves_the_effective_card_search_and_edition(): void
    {
        $game = Game::factory()->create(['slug' => 'magic']);
        $expansion = $this->expansion($this->catalog($game));
        $this->edition($expansion);
        $edition = $this->edition($expansion, $this->language('ja', 'Japanese'));
        $reference = $this->cardDefinition(game: $game);
        $reference->update(['is_visible' => true]);
        $search = str_repeat('光', 149);
        foreach (['matching' => $search.'layer', 'unrelated' => 'Other printing'] as $key => $name) {
            $printing = $this->printing($reference, $edition, $key);
            $printing->catalogEntries()->sole()->update(['is_visible' => true]);
            $printing->update(['name' => $name, 'is_visible' => true]);
        }

        $fr = '/fr/magic/international/base-set';
        $en = '/en/magic/international/base-set?edition=ja&q='.rawurlencode($search);
        $response = $this->get($fr.'?edition=JA&q='.rawurlencode($search."\u{3000}Extra").'&cardPage=999', $this->inertiaHeaders())
            ->assertOk()->assertJsonPath('props.expansion.cards.total', 1)
            ->assertJsonPath('props.expansion.cards.currentPage', 1)
            ->assertJsonPath('props.expansion.cards.filters.q', $search)
            ->assertJsonPath('props.expansion.cards.data.0.key', 'matching')
            ->assertJsonPath('props.localizedUrls.en', $en);
        $this->post('/fr/preferences/langue', [
            'locale' => 'en', 'route' => 'games.expansions.show', 'target' => $response->json('props.localizedUrls.en'),
        ])->assertStatus(303)->assertRedirect($en);
        $this->get($en, $this->inertiaHeaders())->assertOk()
            ->assertJsonPath('props.expansion.selectedEdition.language.code', 'ja')
            ->assertJsonPath('props.expansion.cards.filters.q', $search)
            ->assertJsonPath('props.expansion.cards.total', 1)
            ->assertJsonPath('props.expansion.cards.data.0.key', 'matching');
    }

    private function inertiaHeaders(): array
    {
        return ['X-Inertia' => 'true', 'X-Inertia-Version' => app(HandleInertiaRequests::class)->version(request())];
    }
}
