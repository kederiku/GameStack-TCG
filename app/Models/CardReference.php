<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $printing_id
 * @property ?int $placement_id
 * @property string $type
 * @property ?string $namespace
 * @property string $value
 * @property ?string $denominator
 * @property int $sort_order
 * @property bool $is_primary
 * @property-read CardPrinting $printing
 * @property-read ?CardPrintingPart $placement
 */
#[Fillable(['printing_id', 'placement_id', 'type', 'namespace', 'value', 'denominator', 'sort_order', 'is_primary'])]
class CardReference extends CardRecord
{
    /** @var array<string, mixed> */
    protected $attributes = ['sort_order' => 0, 'is_primary' => false];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_primary' => 'boolean',
        ];
    }

    /** @return BelongsTo<CardPrinting, $this> */
    public function printing(): BelongsTo
    {
        return $this->belongsTo(CardPrinting::class);
    }

    /** @return BelongsTo<CardPrintingPart, $this> */
    public function placement(): BelongsTo
    {
        return $this->belongsTo(CardPrintingPart::class, 'placement_id');
    }
}
