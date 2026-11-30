<?php

namespace App\Models;

use App\Support\Cards\CardStructuredData;
use App\Support\Localization\HasContentTranslations;
use Carbon\CarbonImmutable;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @phpstan-import-type Source from CardStructuredData
 * @phpstan-import-type ExternalReference from CardStructuredData
 *
 * @property string $key
 * @property string $name
 * @property ?string $reference_description
 * @property int $reference_language_id
 * @property int $sort_order
 * @property bool $is_visible
 * @property ?CarbonImmutable $verified_on
 * @property list<Source> $sources
 * @property list<ExternalReference> $external_references
 */
#[Fillable(['game_id', 'key', 'name', 'reference_language_id', 'display_name', 'reference_description', 'description', 'sort_order', 'is_visible', 'verified_on', 'sources', 'external_references'])]
class Card extends CardRecord
{
    use HasContentTranslations;

    /** @var list<string> */
    public array $translatable = ['display_name', 'description'];

    /** @var array<string, mixed> */
    protected $attributes = ['is_visible' => false, 'sort_order' => 0, 'sources' => '[]', 'external_references' => '[]'];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'is_visible' => 'boolean',
            'sort_order' => 'integer',
            'verified_on' => 'immutable_date:Y-m-d',
            'sources' => 'array',
            'external_references' => 'array',
        ];
    }

    protected function setVerifiedOnAttribute(mixed $value): void
    {
        $this->attributes['verified_on'] = $value instanceof DateTimeInterface ? $value->format('Y-m-d') : $value;
    }

    public function isEffectivelyVisible(): bool
    {
        return $this->is_visible && $this->game()->where('is_visible', true)->exists();
    }

    /** @return BelongsTo<Language, $this> */
    public function referenceLanguage(): BelongsTo
    {
        return $this->belongsTo(Language::class);
    }

    /** @return HasMany<CardPart, $this> */
    public function parts(): HasMany
    {
        return $this->hasMany(CardPart::class);
    }

    /** @return HasMany<CardRelation, $this> */
    public function relations(): HasMany
    {
        return $this->hasMany(CardRelation::class, 'source_card_id');
    }

    /** @return HasMany<CardRelation, $this> */
    public function incomingRelations(): HasMany
    {
        return $this->hasMany(CardRelation::class, 'target_card_id');
    }
}
