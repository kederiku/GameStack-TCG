<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $assembly_id
 * @property string $assembly_type
 * @property ?int $result_card_id
 * @property int $printing_id
 * @property ?int $placement_id
 * @property ?int $card_part_id
 * @property string $slot
 * @property int $orientation
 * @property int $sort_order
 * @property-read CardAssembly $assembly
 * @property-read CardPrinting $printing
 * @property-read ?CardPrintingPart $placement
 */
#[Fillable(['assembly_id', 'printing_id', 'placement_id', 'slot', 'orientation', 'sort_order'])]
class CardAssemblyMember extends CardRecord
{
    /** @var array<string, mixed> */
    protected $attributes = ['orientation' => 0, 'sort_order' => 0];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'orientation' => 'integer',
            'sort_order' => 'integer',
        ];
    }

    /** @return BelongsTo<CardAssembly, $this> */
    public function assembly(): BelongsTo
    {
        return $this->belongsTo(CardAssembly::class);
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
