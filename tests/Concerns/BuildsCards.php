<?php

namespace Tests\Concerns;

use App\Models\Card;
use App\Models\CardPart;
use App\Models\Game;
use Illuminate\Support\Str;

trait BuildsCards
{
    use BuildsCatalog;

    protected function cardDefinition(string $profile = 'pokemon', ?Game $game = null): Card
    {
        $game ??= Game::factory()->create(['card_profile_key' => $profile]);

        return $this->saveCatalog($game->cards()->make(), [
            'key' => 'example-'.Str::lower(Str::random(12)),
            'name' => 'Example reference',
            'reference_language_id' => $this->language()->id,
        ]);
    }

    /** @param array<string, mixed> $characteristics */
    protected function cardPart(Card $card, string $key = 'main', array $characteristics = []): CardPart
    {
        return $this->saveCatalog($card->parts()->make(), [
            'key' => $key,
            'name' => 'Example part',
            'characteristics' => $characteristics,
        ]);
    }
}
