<?php

namespace App\Models;

use App\Support\Cards\CardProfileRules;
use App\Support\Cards\CardRecordRules;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Validation\ValidationException;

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

    public function delete(): ?bool
    {
        if (! $this->exists) {
            return parent::delete();
        }

        return $this->getConnection()->transaction(function (): ?bool {
            $printing = CardRecordRules::lockPrintingLanguageOwner($this);
            if ($printing === null) {
                return null;
            }

            $declaration = $this->newQuery()->where('printing_id', $printing->id)->lockForUpdate()
                ->find((int) $this->getRawOriginal('id'));
            if ($declaration === null) {
                return null;
            }
            if (CardProfileRules::usesPrintedLanguage($printing, $declaration->language_id)) {
                throw ValidationException::withMessages(['language_id' => __('validation.cards.snapshot_language_in_use')]);
            }

            // Let the catalog delete path use the same identity as the guarded row.
            $this->setRawAttributes($declaration->getAttributes(), sync: true);

            return parent::delete();
        });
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
