<?php

namespace App\Actions\Cards;

use App\Models\Card;
use App\Models\CardPrinting;
use App\Models\CardPrintingLanguage;
use App\Models\ExpansionEdition;
use App\Models\Game;
use App\Support\Catalog\CatalogRules;
use Illuminate\Support\Arr;
use Illuminate\Validation\ValidationException;

final class CreateSimpleCard
{
    /**
     * @param  array<string,mixed>  $definition  Card attributes, optional part attributes and abilities list.
     * @param  array<string,mixed>  $printing  Printing attributes, optional language_id, reference and trait_ids.
     */
    public function handle(Game $game, ExpansionEdition $edition, array $definition, array $printing): CardPrinting
    {
        return $game->getConnection()->transaction(function () use ($game, $edition, $definition, $printing): CardPrinting {
            $gameId = (int) $game->getRawOriginal('id');
            $editionId = (int) $edition->getRawOriginal('id');
            $read = function () use ($game, $edition, $gameId, $editionId, $printing): array {
                $terms = $game->cardTraitTerms()->whereKey($printing['trait_ids'] ?? [])->get();
                if ($terms->count() !== count($printing['trait_ids'] ?? [])) {
                    throw ValidationException::withMessages(['trait_ids' => __('validation.catalog.game_mismatch')]);
                }

                return [$game->newQuery()->findOrFail($gameId), $edition->newQuery()->findOrFail($editionId), ...$terms];
            };
            CardCopyData::lock($game->getConnection(), $read, [
                new Card(Arr::except($definition, ['part', 'abilities'])),
                ...CardCopyData::partInputs($definition['part'] ?? [], $definition['abilities'] ?? []),
                new CardPrinting(Arr::except($printing, ['language_id', 'reference', 'trait_ids'])),
                new CardPrintingLanguage(Arr::only($printing, 'language_id')),
            ]);
            $game = $game->newQuery()->findOrFail($gameId);
            $edition = $edition->newQuery()->findOrFail($editionId);
            if ($edition->game_id !== $game->id) {
                throw ValidationException::withMessages(['edition_id' => __('validation.catalog.game_mismatch')]);
            }
            if (blank($definition['key'] ?? null) && blank($printing['key'] ?? null)) {
                $definition['key'] = $printing['key'] = CatalogRules::proposeKey(
                    $game->cards()->make(),
                    ['game_id' => $game->id, 'name' => $definition['name'] ?? ''],
                    fn (string $key): bool => $game->cardPrintings()->where('key', $key)->exists()
                        || $game->cardVariantGroups()->where('key', $key)->exists(),
                );
            }

            $card = CardCopyData::save($game->cards()->make(['game_id' => $game->id] + Arr::except($definition, ['part', 'abilities'])));
            $part = CardCopyData::save($card->parts()->make(['card_id' => $card->id] + ($definition['part'] ?? []) + ['key' => 'main', 'name' => $card->name]));
            foreach ($definition['abilities'] ?? [] as $ability) {
                CardCopyData::save($part->abilities()->make(['card_part_id' => $part->id] + $ability));
            }
            $group = CardCopyData::save($game->cardVariantGroups()->make(['key' => $printing['key'] ?? $card->key, 'name' => $printing['name'] ?? $card->name]));
            $languageId = $printing['language_id'] ?? null;
            $draft = CardCopyData::save($group->printings()->make(['variant_group_id' => $group->id, 'is_visible' => false]
                + Arr::except($printing, ['language_id', 'reference', 'trait_ids'])
                + ['key' => $card->key, 'name' => $card->name, 'language_mode' => $languageId === null ? 'unknown' : 'known']));
            if ($languageId !== null) {
                CardCopyData::save($draft->languages()->make(['language_id' => $languageId, 'is_primary' => true]));
            }
            $side = CardCopyData::save($draft->sides()->make(['side' => 'front']));
            $state = CardCopyData::save($side->states()->make(['key' => 'standard', 'is_default' => true]));
            CardCopyData::save($state->placements()->make(['key' => 'main', 'card_part_id' => $part->id]));
            CardCopyData::save($draft->catalogEntries()->make(['edition_id' => $edition->id, 'is_visible' => true]));
            if (isset($printing['reference'])) {
                CardCopyData::save($draft->references()->make(['printing_id' => $draft->id, 'placement_id' => null] + $printing['reference']));
            }
            foreach ($printing['trait_ids'] ?? [] as $termId) {
                CardCopyData::save($draft->traits()->make(['term_id' => $termId]));
            }

            return $draft;
        });
    }
}
