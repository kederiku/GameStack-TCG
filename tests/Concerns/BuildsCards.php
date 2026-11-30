<?php

namespace Tests\Concerns;

use App\Models\Card;
use App\Models\CardPart;
use App\Models\CardPrinting;
use App\Models\ExpansionEdition;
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

    protected function printing(Card $card, ExpansionEdition $edition, string $key = 'standard'): CardPrinting
    {
        $part = $card->parts()->orderBy('id')->first() ?? $this->cardPart($card);
        $group = $this->saveCatalog($card->game->cardVariantGroups()->make(), ['key' => $key, 'name' => 'Example variant group']);
        $printing = $this->saveCatalog($group->printings()->make(), [
            'key' => $key, 'name' => 'Example printing', 'language_mode' => 'known',
        ]);
        $side = $this->saveCatalog($printing->sides()->make(), ['side' => 'front']);
        $state = $this->saveCatalog($side->states()->make(), ['key' => 'standard', 'is_default' => true]);
        $this->saveCatalog($state->placements()->make(), ['key' => 'main', 'card_part_id' => $part->id]);
        $this->saveCatalog($printing->languages()->make(), ['language_id' => $card->reference_language_id, 'is_primary' => true]);
        $this->saveCatalog($printing->catalogEntries()->make(), ['edition_id' => $edition->id]);

        return $printing;
    }
}
