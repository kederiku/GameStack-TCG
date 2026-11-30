<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $printing_id
 * @property ?int $side_id
 * @property int $term_id
 * @property string $dimension
 * @property-read CardPrinting $printing
 * @property-read ?CardPrintingSide $side
 * @property-read CardTraitTerm $term
 */
#[Fillable(['printing_id', 'side_id', 'term_id'])]
class CardPrintingTrait extends CardRecord
{
    /** @return BelongsTo<CardPrinting, $this> */
    public function printing(): BelongsTo
    {
        return $this->belongsTo(CardPrinting::class);
    }

    /** @return BelongsTo<CardPrintingSide, $this> */
    public function side(): BelongsTo
    {
        return $this->belongsTo(CardPrintingSide::class, 'side_id');
    }

    /** @return BelongsTo<CardTraitTerm, $this> */
    public function term(): BelongsTo
    {
        return $this->belongsTo(CardTraitTerm::class, 'term_id');
    }
}
