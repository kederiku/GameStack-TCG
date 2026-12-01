<?php

namespace App\Models;

use App\Support\Cards\CardStructuredData;
use App\Support\Cards\CardVisibility;
use App\Support\Localization\HasContentTranslations;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @phpstan-import-type Source from CardStructuredData
 *
 * @property string $key
 * @property string $name
 * @property string $type
 * @property string $profile
 * @property ?int $result_card_id
 * @property list<string> $custom_slots
 * @property bool $is_visible
 * @property list<Source> $sources
 * @property-read ?Card $resultCard
 */
#[Fillable(['game_id', 'key', 'name', 'display_name', 'type', 'profile', 'result_card_id', 'custom_slots', 'is_visible', 'sources'])]
class CardAssembly extends CardRecord
{
    use HasContentTranslations;

    /** @var list<string> */
    public array $translatable = ['display_name'];

    /** @var array<string, mixed> */
    protected $attributes = ['custom_slots' => '[]', 'is_visible' => false, 'sources' => '[]'];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'custom_slots' => 'array',
            'is_visible' => 'boolean',
            'sources' => 'array',
        ];
    }

    public const TYPES = ['functional', 'panorama'];

    public function isEffectivelyVisible(): bool
    {
        return $this->exists && CardVisibility::constrainAssembly($this->newQuery())->whereKey($this->id)->exists();
    }

    /** @return BelongsTo<Card, $this> */
    public function resultCard(): BelongsTo
    {
        return $this->belongsTo(Card::class, 'result_card_id');
    }

    /** @return HasMany<CardAssemblyMember, $this> */
    public function members(): HasMany
    {
        return $this->hasMany(CardAssemblyMember::class, 'assembly_id');
    }

    /** @return HasMany<CardImage, $this> */
    public function images(): HasMany
    {
        return $this->hasMany(CardImage::class, 'assembly_id');
    }
}
