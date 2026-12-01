<?php

namespace App\Actions\Cards;

use App\Models\CardPrinting;
use App\Models\CardRecord;
use Illuminate\Support\Arr;

final class CopyCardVariant
{
    /** @param array<string,mixed> $overrides */
    public function handle(CardPrinting $source, array $overrides): CardPrinting
    {
        return $source->getConnection()->transaction(function () use ($source, $overrides): CardPrinting {
            CardCopyData::lock($source->getConnection(), fn (): array => $this->records($this->source($source)), [new CardPrinting($overrides)]);
            $printing = $this->source($source);

            return $this->duplicate($printing, $printing->variant_group_id, [], $overrides);
        });
    }

    /** @internal Load the same copy boundary for cosmetic and mechanical variants. */
    public function source(CardPrinting $source): CardPrinting
    {
        return $source->newQuery()->with(['sides.states.placements', 'traits', 'references', 'languages', 'catalogEntries.distributions'])
            ->findOrFail((int) $source->getRawOriginal('id'));
    }

    /** @internal
     * @return list<CardRecord>
     */
    public function records(CardPrinting $source): array
    {
        $records = [$source, ...$source->languages, ...$source->references, ...$source->traits];
        foreach ($source->sides as $side) {
            $records[] = $side;
            foreach ($side->states as $state) {
                array_push($records, $state, ...$state->placements);
            }
        }
        foreach ($source->catalogEntries as $entry) {
            array_push($records, $entry, ...$entry->distributions);
        }

        return $records;
    }

    /** @internal Caller holds the copy graph inside a transaction.
     * @param  array<int,int>  $partIds  Replacement part IDs for a mechanical variant.
     * @param  array<string,mixed>  $overrides
     */
    public function duplicate(CardPrinting $source, int $groupId, array $partIds, array $overrides): CardPrinting
    {
        $copy = CardCopyData::copy($source, ['variant_group_id' => $groupId, 'is_visible' => false, 'key' => $overrides['key'] ?? null]
            + Arr::except($overrides, ['game_id']));
        foreach ($source->languages as $language) {
            CardCopyData::copy($language, ['printing_id' => $copy->id]);
        }
        $sideIds = $placementIds = [];
        foreach ($source->sides as $side) {
            $newSide = CardCopyData::copy($side, ['printing_id' => $copy->id]);
            $sideIds[$side->id] = $newSide->id;
            foreach ($side->states as $state) {
                $newState = CardCopyData::copy($state, ['side_id' => $newSide->id]);
                foreach ($state->placements as $placement) {
                    $newPlacement = CardCopyData::copy($placement, ['state_id' => $newState->id, 'card_part_id' => $partIds[$placement->card_part_id] ?? $placement->card_part_id]);
                    $placementIds[$placement->id] = $newPlacement->id;
                }
            }
        }
        foreach ($source->references as $reference) {
            CardCopyData::copy($reference, ['printing_id' => $copy->id, 'placement_id' => $placementIds[$reference->placement_id] ?? null]);
        }
        foreach ($source->traits as $trait) {
            CardCopyData::copy($trait, ['printing_id' => $copy->id, 'side_id' => $sideIds[$trait->side_id] ?? null]);
        }
        foreach ($source->catalogEntries as $entry) {
            $newEntry = CardCopyData::copy($entry, ['printing_id' => $copy->id]);
            foreach ($entry->distributions as $distribution) {
                CardCopyData::copy($distribution, ['catalog_entry_id' => $newEntry->id]);
            }
        }

        return $copy;
    }
}
