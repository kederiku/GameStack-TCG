<?php

namespace App\Models;

use App\Support\Cards\CardStructuredData;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @phpstan-import-type Source from CardStructuredData
 *
 * @property int $source_printing_id
 * @property int $target_printing_id
 * @property string $type
 * @property ?string $notes
 * @property list<Source> $sources
 * @property-read CardPrinting $sourcePrinting
 * @property-read CardPrinting $targetPrinting
 */
#[Fillable(['source_printing_id', 'target_printing_id', 'type', 'notes', 'sources'])]
class CardPrintingRelation extends CardRecord
{
    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'sources' => 'array',
        ];
    }

    public const TYPES = ['correction', 'reprint', 'reproduction', 'editorial'];

    /** @return BelongsTo<CardPrinting, $this> */
    public function sourcePrinting(): BelongsTo
    {
        return $this->belongsTo(CardPrinting::class, 'source_printing_id');
    }

    /** @return BelongsTo<CardPrinting, $this> */
    public function targetPrinting(): BelongsTo
    {
        return $this->belongsTo(CardPrinting::class, 'target_printing_id');
    }
}
