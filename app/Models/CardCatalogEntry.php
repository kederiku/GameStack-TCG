<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $printing_id
 * @property int $edition_id
 * @property int $sort_order
 * @property bool $is_visible
 * @property-read CardPrinting $printing
 * @property-read ExpansionEdition $edition
 */
#[Fillable(['printing_id', 'edition_id', 'sort_order', 'is_visible'])]
class CardCatalogEntry extends CardRecord
{
    /** @var array<string, mixed> */
    protected $attributes = ['sort_order' => 0, 'is_visible' => false];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_visible' => 'boolean',
        ];
    }

    public function isEffectivelyVisible(): bool
    {
        return $this->is_visible && $this->printing->isEffectivelyVisible() && $this->edition->isEffectivelyVisible();
    }

    /** @return BelongsTo<CardPrinting, $this> */
    public function printing(): BelongsTo
    {
        return $this->belongsTo(CardPrinting::class);
    }

    /** @return BelongsTo<ExpansionEdition, $this> */
    public function edition(): BelongsTo
    {
        return $this->belongsTo(ExpansionEdition::class);
    }

    /** @return HasMany<CardDistribution, $this> */
    public function distributions(): HasMany
    {
        return $this->hasMany(CardDistribution::class, 'catalog_entry_id');
    }
}
