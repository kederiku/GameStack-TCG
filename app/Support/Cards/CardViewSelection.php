<?php

namespace App\Support\Cards;

use App\Models\CardPrinting;
use App\Models\CardPrintingSide;
use App\Models\CardPrintingState;

final readonly class CardViewSelection
{
    private function __construct(
        public string $sideKey,
        public string $stateKey,
        public ?string $placementKey,
        public ?string $assemblyKey,
    ) {}

    /** @param array<string, mixed> $query */
    public static function resolve(CardPrinting $printing, array $query): self
    {
        $printing->loadMissing(['sides.states.placements' => fn ($placements) => $placements->orderBy('sort_order')->orderBy('key')]);
        $side = $printing->sides->firstWhere('side', '===', $query['side'] ?? 'front')
            ?? $printing->sides->firstWhere('side', '===', 'front')
            ?? $printing->sides->firstOrFail();
        $state = $side->states->firstWhere('key', '===', self::key($query['state'] ?? null)) ?? self::defaultState($side);
        $placement = $state->placements->firstWhere('key', '===', self::key($query['part'] ?? null)) ?? $state->placements->first();
        $assembly = self::key($query['assembly'] ?? null);
        if ($assembly !== null && ! PublicCards::assembliesFor($printing)->where('key', $assembly)->exists()) {
            $assembly = null;
        }

        return new self($side->side, $state->key, $placement?->key, $assembly);
    }

    public static function defaultState(CardPrintingSide $side): CardPrintingState
    {
        return $side->states->firstWhere('is_default', true) ?? $side->states->sortBy(['sort_order', 'key'])->firstOrFail();
    }

    public static function key(mixed $value): ?string
    {
        return is_string($value) && strlen($value) <= 255 && preg_match('/\A[a-z0-9]+(?:-[a-z0-9]+)*\z/', $value)
            ? $value
            : null;
    }

    /** @return array{sideKey: string, stateKey: string, placementKey: ?string, assemblyKey: ?string} */
    public function toArray(): array
    {
        return ['sideKey' => $this->sideKey, 'stateKey' => $this->stateKey, 'placementKey' => $this->placementKey, 'assemblyKey' => $this->assemblyKey];
    }
}
