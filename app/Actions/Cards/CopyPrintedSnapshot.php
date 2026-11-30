<?php

namespace App\Actions\Cards;

use App\Actions\Catalog\SaveCatalogRecord;
use App\Models\CardAbility;
use App\Models\CardPrintingPart;
use App\Support\Cards\CardProfileRegistry;

final class CopyPrintedSnapshot
{
    public function __construct(private readonly SaveCatalogRecord $save, private readonly CardProfileRegistry $profiles) {}

    public function handle(CardPrintingPart $placement, int $expectedVersion): CardPrintingPart
    {
        return $placement->getConnection()->transaction(function () use ($placement, $expectedVersion): CardPrintingPart {
            $read = fn (): CardPrintingPart => $placement->newQuery()->with(['part.card', 'part.abilities'])->findOrFail((int) $placement->getRawOriginal('id'));
            CardCopyData::lock($placement->getConnection(), function () use ($read): array {
                $row = $read();

                return [$row, $row->part, $row->part->card, ...$row->part->abilities];
            }, []);
            $row = $read();
            $part = $row->part;
            $language = $part->card->reference_language_id;
            $profile = $this->profiles->forGame($part->game);
            $fields = [
                'name' => self::text($part->name, $language),
                'subtitle' => self::text($part->subtitle, $language),
                'flavor_text' => self::text($part->reference_flavor_text, $language),
            ];
            foreach ($part->characteristics as $key => $value) {
                $fields[$key] = in_array($profile->fields[$key]['kind'], ['text', 'terms'], true)
                    ? self::text($value, $language) : self::observation($value);
            }
            $blocks = $part->abilities->sortBy([['sort_order', 'asc'], ['id', 'asc']])->values()->map(fn (CardAbility $ability): array => [
                'kind' => $ability->kind, 'title' => self::text($ability->name, $language),
                'text' => self::text($ability->reference_text, $language),
                'cost' => self::observation($ability->cost), 'value' => self::observation($ability->value),
            ])->all();

            return $this->save->handle($row, ['printed_snapshot' => ['version' => 1, 'fields' => $fields, 'blocks' => self::observation($blocks)], 'lock_version' => $expectedVersion]);
        });
    }

    /** @return array<string,mixed> */
    private static function observation(mixed $value): array
    {
        return $value === null ? ['status' => 'unknown'] : ['status' => 'known', 'value' => $value];
    }

    /** @return array<string,mixed> */
    private static function text(mixed $value, int $language): array
    {
        if ($value === []) {
            return ['status' => 'absent'];
        }
        if ($value === null) {
            return self::observation(null);
        }

        return self::observation(array_map(fn (string $text): array => ['language_id' => $language, 'text' => $text], (array) $value));
    }
}
