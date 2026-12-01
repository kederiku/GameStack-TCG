<?php

namespace App\Models;

use App\Support\Cards\CardTraitDimensions;
use App\Support\Localization\HasContentTranslations;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $printing_id
 * @property string $side
 * @property string $role
 * @property int $sort_order
 * @property ?string $name
 * @property ?string $illustration_credit
 * @property-read CardPrinting $printing
 */
#[Fillable(['printing_id', 'side', 'role', 'sort_order', 'name', 'display_name', 'illustration_credit'])]
class CardPrintingSide extends CardRecord
{
    use HasContentTranslations;

    /** @var list<string> */
    public array $translatable = ['display_name'];

    /** @var array<string, mixed> */
    protected $attributes = ['role' => 'standard', 'sort_order' => 0];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
        ];
    }

    /**
     * @param  ?Collection<int, CardPrintingTrait>  $preloaded
     * @return Collection<int, CardPrintingTrait>
     */
    public function effectiveTraits(?Collection $preloaded = null): Collection
    {
        $traits = $preloaded?->filter(fn (CardPrintingTrait $trait) => $trait->side_id === null || $trait->side_id === $this->id)
            ?? $this->printing->traits()->with('term')
                ->where(fn ($query) => $query->whereNull('side_id')->orWhere('side_id', $this->id))
                ->get();
        $singleDimensions = array_keys(array_filter(CardTraitDimensions::all(), fn (array $dimension): bool => ! $dimension['multiple']));
        $localOverrides = $traits->whereNotNull('side_id')->whereIn('dimension', $singleDimensions)->pluck('dimension');

        return $traits
            ->reject(fn (CardPrintingTrait $trait): bool => $trait->side_id === null && $localOverrides->contains($trait->dimension))
            ->unique('term_id')->values();
    }

    /** @return BelongsTo<CardPrinting, $this> */
    public function printing(): BelongsTo
    {
        return $this->belongsTo(CardPrinting::class);
    }

    /** @return HasMany<CardPrintingState, $this> */
    public function states(): HasMany
    {
        return $this->hasMany(CardPrintingState::class, 'side_id');
    }

    /** @return HasMany<CardPrintingTrait, $this> */
    public function traits(): HasMany
    {
        return $this->hasMany(CardPrintingTrait::class, 'side_id');
    }
}
