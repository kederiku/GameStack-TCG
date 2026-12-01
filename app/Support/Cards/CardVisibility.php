<?php

namespace App\Support\Cards;

use App\Models\CardAssembly;
use App\Models\CardCatalogEntry;
use App\Models\CardPrinting;
use App\Models\Game;
use App\Support\Catalog\PublicCatalog;
use App\Support\GameSlug;
use Illuminate\Database\Eloquent\Builder;

final class CardVisibility
{
    /** @return Builder<CardPrinting> */
    public static function printings(?Game $game = null): Builder
    {
        $query = self::constrainPrinting(CardPrinting::query());

        return $game === null ? $query : $query->where('game_id', $game->id);
    }

    /**
     * @template T of CardPrinting
     *
     * @param  Builder<T>  $query
     * @return Builder<T>
     */
    public static function constrainPrinting(Builder $query, ?int $editionId = null): Builder
    {
        return $query->where('card_printings.is_visible', true)
            ->whereHas('game', self::constrainGame(...))
            ->whereHas('catalogEntries', fn (Builder $entries) => self::constrainEntry($entries)
                ->when($editionId !== null, fn (Builder $entries) => $entries->where('edition_id', $editionId)))
            ->whereDoesntHave('placements.part.card', fn (Builder $card) => $card->where('cards.is_visible', false));
    }

    /**
     * @param  Builder<CardCatalogEntry>  $query
     * @return Builder<CardCatalogEntry>
     */
    public static function constrainEntry(Builder $query): Builder
    {
        return $query->where('card_catalog_entries.is_visible', true)
            ->whereHas('edition', fn (Builder $edition) => $edition->where('expansion_editions.is_visible', true)
                ->whereHas('expansion', PublicCatalog::constrainVisibleExpansion(...)));
    }

    /** @return Builder<CardAssembly> */
    public static function assemblies(Game $game): Builder
    {
        return self::constrainAssembly(CardAssembly::query())->where('game_id', $game->id);
    }

    /**
     * @template T of CardAssembly
     *
     * @param  Builder<T>  $query
     * @return Builder<T>
     */
    public static function constrainAssembly(Builder $query): Builder
    {
        return $query->where('card_assemblies.is_visible', true)
            ->whereHas('game', self::constrainGame(...))
            ->where(fn (Builder $assembly) => $assembly->whereNull('result_card_id')
                ->orWhereHas('resultCard', fn (Builder $card) => $card->where('cards.is_visible', true)))
            ->whereDoesntHave('members', fn (Builder $members) => $members->whereDoesntHave('printing', self::constrainPrinting(...)));
    }

    /**
     * @param  Builder<Game>  $query
     * @return Builder<Game>
     */
    public static function constrainGame(Builder $query): Builder
    {
        return $query->where('games.is_visible', true)->whereNotIn('games.slug', GameSlug::reserved());
    }
}
