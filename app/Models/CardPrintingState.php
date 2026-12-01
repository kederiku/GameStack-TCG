<?php

namespace App\Models;

use App\Support\Localization\HasContentTranslations;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $side_id
 * @property int $printing_id
 * @property string $key
 * @property ?string $name
 * @property int $sort_order
 * @property bool $is_default
 * @property-read CardPrintingSide $side
 * @property-read CardPrinting $printing
 */
#[Fillable(['side_id', 'key', 'name', 'display_name', 'sort_order', 'is_default'])]
class CardPrintingState extends CardRecord
{
    use HasContentTranslations;

    /** @var list<string> */
    public array $translatable = ['display_name'];

    /** @var array<string, mixed> */
    protected $attributes = ['sort_order' => 0, 'is_default' => false];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_default' => 'boolean',
        ];
    }

    /** @return BelongsTo<CardPrintingSide, $this> */
    public function side(): BelongsTo
    {
        return $this->belongsTo(CardPrintingSide::class);
    }

    /** @return BelongsTo<CardPrinting, $this> */
    public function printing(): BelongsTo
    {
        return $this->belongsTo(CardPrinting::class);
    }

    /** @return HasMany<CardPrintingPart, $this> */
    public function placements(): HasMany
    {
        return $this->hasMany(CardPrintingPart::class, 'state_id');
    }
}
