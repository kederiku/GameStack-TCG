<?php

namespace App\Models;

use App\Support\Localization\HasContentTranslations;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property string $dimension
 * @property string $key
 * @property string $name
 * @property int $sort_order
 */
#[Fillable(['game_id', 'dimension', 'key', 'name', 'display_name', 'sort_order'])]
class CardTraitTerm extends CardRecord
{
    use HasContentTranslations;

    /** @var list<string> */
    public array $translatable = ['display_name'];

    /** @var array<string, mixed> */
    protected $attributes = ['sort_order' => 0];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
        ];
    }

    /** @return HasMany<CardPrintingTrait, $this> */
    public function assignments(): HasMany
    {
        return $this->hasMany(CardPrintingTrait::class, 'term_id');
    }
}
