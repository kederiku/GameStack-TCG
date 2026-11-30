<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $printing_id
 * @property int $language_id
 * @property bool $is_primary
 * @property int $sort_order
 * @property-read CardPrinting $printing
 * @property-read Language $language
 */
#[Fillable(['printing_id', 'language_id', 'is_primary', 'sort_order'])]
class CardPrintingLanguage extends CardRecord
{
    /** @var array<string, mixed> */
    protected $attributes = ['is_primary' => false, 'sort_order' => 0];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'is_primary' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /** @return BelongsTo<CardPrinting, $this> */
    public function printing(): BelongsTo
    {
        return $this->belongsTo(CardPrinting::class);
    }

    /** @return BelongsTo<Language, $this> */
    public function language(): BelongsTo
    {
        return $this->belongsTo(Language::class);
    }
}
