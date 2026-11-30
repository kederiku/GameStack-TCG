<?php

namespace App\Actions\Cards;

use App\Models\Card;
use App\Models\CardPrinting;
use App\Models\CardRelation;
use Illuminate\Support\Arr;
use Illuminate\Validation\ValidationException;

final class CopyMechanicalVariant
{
    public function __construct(private readonly CopyCardVariant $variants) {}

    /**
     * @param  array<string,mixed>  $definition  Card overrides, parts indexed by original key, and explicit family_sources.
     * @param  array<string,mixed>  $printing  Printing overrides including its new stable key.
     */
    public function handle(CardPrinting $source, Card $reference, array $definition, array $printing): CardPrinting
    {
        return $source->getConnection()->transaction(function () use ($source, $reference, $definition, $printing): CardPrinting {
            $readReference = fn (): Card => $reference->newQuery()->with('parts.abilities')->findOrFail((int) $reference->getRawOriginal('id'));
            $read = function () use ($source, $readReference): array {
                $card = $readReference();
                $records = $this->variants->records($this->variants->source($source));
                $records[] = $card;
                foreach ($card->parts as $part) {
                    array_push($records, $part, ...$part->abilities);
                }

                return $records;
            };
            $partOverrides = $definition['parts'] ?? [];
            $proposals = [
                new Card(Arr::except($definition, ['parts', 'family_sources'])),
                new CardRelation(['sources' => $definition['family_sources'] ?? []]),
                new CardPrinting($printing),
            ];
            foreach ($partOverrides as $data) {
                array_push($proposals, ...CardCopyData::partInputs($data, $data['abilities'] ?? []));
            }
            CardCopyData::lock($source->getConnection(), $read, $proposals);
            $source = $this->variants->source($source);
            $reference = $readReference();
            if (! $source->placements()->whereHas('part', fn ($q) => $q->where('card_id', $reference->id))->exists()) {
                throw ValidationException::withMessages(['reference' => __('catalog.cards.reference_not_placed')]);
            }
            if (array_diff(array_keys($partOverrides), $reference->parts->pluck('key')->all()) !== []) {
                throw ValidationException::withMessages(['parts' => __('validation.catalog.exists')]);
            }
            $copy = CardCopyData::copy($reference, ['key' => $definition['key'] ?? null, 'game_id' => $reference->game_id, 'is_visible' => false]
                + Arr::except($definition, ['parts', 'family_sources']));
            $partIds = [];
            foreach ($reference->parts as $part) {
                $data = $partOverrides[$part->key] ?? [];
                $newPart = CardCopyData::copy($part, ['card_id' => $copy->id] + Arr::except($data, ['abilities']));
                $partIds[$part->id] = $newPart->id;
                if (isset($data['abilities'])) {
                    foreach ($data['abilities'] as $ability) {
                        CardCopyData::save($newPart->abilities()->make(['card_part_id' => $newPart->id] + $ability));
                    }
                } else {
                    foreach ($part->abilities as $ability) {
                        CardCopyData::copy($ability, ['card_part_id' => $newPart->id]);
                    }
                }
            }
            CardCopyData::save($reference->relations()->make(['target_card_id' => $copy->id, 'type' => 'mechanical_family', 'sources' => $definition['family_sources'] ?? []]));
            $group = CardCopyData::save($reference->game->cardVariantGroups()->make(['key' => $printing['key'] ?? null, 'name' => $printing['name'] ?? $copy->name]));

            return $this->variants->duplicate($source, $group->id, $partIds, $printing);
        });
    }
}
