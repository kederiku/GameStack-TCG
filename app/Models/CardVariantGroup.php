<?php

namespace App\Models;

use App\Support\Localization\HasContentTranslations;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property string $key
 * @property string $name
 */
#[Fillable(['game_id', 'key', 'name', 'display_name'])]
class CardVariantGroup extends CardRecord
{
    use HasContentTranslations;

    /** @var list<string> */
    public array $translatable = ['display_name'];

    /** @return HasMany<CardPrinting, $this> */
    public function printings(): HasMany
    {
        return $this->hasMany(CardPrinting::class, 'variant_group_id');
    }
}
