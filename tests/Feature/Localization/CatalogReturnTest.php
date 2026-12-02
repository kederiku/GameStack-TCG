<?php

namespace Tests\Feature\Localization;

use App\Support\Localization\LocalizedRoutes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class CatalogReturnTest extends TestCase
{
    public function test_locale_switch_preserves_and_translates_both_catalogue_returns(): void
    {
        $listing = '/fr/pokemon?catalog=international&sort=name&q=151&page=2';
        $expansion = '/fr/pokemon/international/151?edition=ja&cardPage=3&returnTo='.rawurlencode($listing);
        $url = '/fr/pokemon/cartes/versions/example?returnTo='.rawurlencode($expansion);
        $request = Request::create($url);
        $route = Route::getRoutes()->match($request);
        $request->setRouteResolver(fn () => $route);
        $request->attributes->set('site_locale', 'fr');
        $request->attributes->set('public_card_view', ['side' => 'back', 'state' => 'default']);
        $target = LocalizedRoutes::alternates($request)['en'];
        parse_str(parse_url($target, PHP_URL_QUERY), $cardQuery);
        $this->assertSame('back', $cardQuery['side']);
        parse_str(parse_url($cardQuery['returnTo'], PHP_URL_QUERY), $expansionQuery);
        $this->assertStringStartsWith('/en/pokemon/international/151?', $cardQuery['returnTo']);
        $this->assertSame('ja', $expansionQuery['edition']);
        $this->assertSame('3', $expansionQuery['cardPage']);
        $this->assertSame(str_replace('/fr/', '/en/', $listing), $expansionQuery['returnTo']);
        $this->post('/fr/preferences/langue', ['locale' => 'en', 'route' => 'games.cards.show', 'target' => $target])
            ->assertRedirect($target);
    }

    public function test_legacy_route_query_uses_the_resolved_locale_for_its_return(): void
    {
        $request = Request::create('/legacy?returnTo='.rawurlencode('/fr/pokemon?sort=name&page=2'));
        $route = (new \Illuminate\Routing\Route('GET', '/legacy', fn () => null))->name('games.expansions.show');
        $request->setRouteResolver(fn () => $route);
        $request->attributes->set('site_locale', 'en');
        $this->assertSame('/en/pokemon?sort=name&page=2', LocalizedRoutes::query($request)['returnTo']);
    }

    public function test_return_discards_external_and_non_catalogue_destinations(): void
    {
        foreach (['https://example.com', '//example.com', '/\\example.com', '/fr/connexion', '/fr/pokemon?signature=bad'] as $return) {
            $request = Request::create('/fr/pokemon/international/151?returnTo='.rawurlencode($return));
            $route = Route::getRoutes()->match($request);
            $request->setRouteResolver(fn () => $route);
            $this->assertArrayNotHasKey('returnTo', LocalizedRoutes::query($request));
        }
    }
}
