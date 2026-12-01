<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Support\Cards\CardViewSelection;
use App\Support\Cards\CardVisibility;
use App\Support\Cards\PublicCardPresentation;
use App\Support\Cards\PublicCards;
use App\Support\Localization\LocalizedRoutes;
use App\Support\PublicGames;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Laravel\Fortify\Features;

final class PublicCardController
{
    public function __construct(private PublicCards $cards, private PublicCardPresentation $presentation) {}

    public function show(Request $request, string $game, string $printingKey): Response
    {
        $currentGame = CardVisibility::constrainGame(Game::query())->where('slug', $game)->firstOrFail();
        $printing = $this->cards->findPrinting($currentGame, $printingKey);
        $query = LocalizedRoutes::query($request);
        $selection = CardViewSelection::resolve($printing, $query);
        $card = $this->presentation->detail($printing, $selection, LocalizedRoutes::locale($request));
        $request->attributes->set('public_card_view', array_intersect_assoc($query, [
            'side' => $selection->sideKey, 'state' => $selection->stateKey,
            'part' => $selection->placementKey, 'assembly' => $card['selected']['assemblyKey'],
        ]));

        return Inertia::render('games/card', [
            'games' => PublicGames::all(),
            'currentGame' => PublicGames::present($currentGame),
            'canRegister' => Features::enabled(Features::registration()),
            'card' => $card,
        ]);
    }
}
