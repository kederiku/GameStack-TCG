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
 * @property int $variant_group_id
 * @property string $key
 * @property string $name
 * @property string $object_type
 * @property string $language_mode
 * @property ?string $width_mm
 * @property ?string $height_mm
 * @property ?string $material
 * @property ?int $print_quantity
 * @property ?string $notes
 * @property list<Source> $sources
 * @property int $sort_order
 * @property bool $is_visible
 * @property-read CardVariantGroup $variantGroup
 */
#[Fillable(['game_id', 'variant_group_id', 'key', 'name', 'display_name', 'object_type', 'language_mode', 'width_mm', 'height_mm', 'material', 'print_quantity', 'notes', 'sources', 'sort_order', 'is_visible'])]
class CardPrinting extends CardRecord
{
    use HasContentTranslations;

    /** @var list<string> */
    public array $translatable = ['display_name'];

    /** @var array<string, mixed> */
    protected $attributes = [
        'object_type' => 'card',
        'language_mode' => 'unknown',
        'sort_order' => 0,
        'is_visible' => false,
        'sources' => '[]',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'width_mm' => 'decimal:2',
            'height_mm' => 'decimal:2',
            'print_quantity' => 'integer',
            'sort_order' => 'integer',
            'is_visible' => 'boolean',
            'sources' => 'array',
        ];
    }

    public const LANGUAGE_MODES = ['known', 'textless', 'unknown'];

    public const OBJECT_TYPES = ['card', 'fragment', 'token', 'marker', 'sticker-sheet', 'insert', 'other'];

    public function isEffectivelyVisible(): bool
    {
        return $this->exists && CardVisibility::constrainPrinting($this->newQuery())->whereKey($this->id)->exists();
    }

    /** @return BelongsTo<CardVariantGroup, $this> */
    public function variantGroup(): BelongsTo
    {
        return $this->belongsTo(CardVariantGroup::class);
    }

    /** @return HasMany<CardPrintingSide, $this> */
    public function sides(): HasMany
    {
        return $this->hasMany(CardPrintingSide::class, 'printing_id');
    }

    /** @return HasMany<CardImage, $this> */
    public function images(): HasMany
    {
        return $this->hasMany(CardImage::class, 'printing_id');
    }

    /** @return HasMany<CardPrintingLanguage, $this> */
    public function languages(): HasMany
    {
        return $this->hasMany(CardPrintingLanguage::class, 'printing_id');
    }

    /** @return HasMany<CardReference, $this> */
    public function references(): HasMany
    {
        return $this->hasMany(CardReference::class, 'printing_id');
    }

    /** @return HasMany<CardPrintingTrait, $this> */
    public function traits(): HasMany
    {
        return $this->hasMany(CardPrintingTrait::class, 'printing_id');
    }

    /** @return HasMany<CardCatalogEntry, $this> */
    public function catalogEntries(): HasMany
    {
        return $this->hasMany(CardCatalogEntry::class, 'printing_id');
    }

    /** @return HasMany<CardPrintingPart, $this> */
    public function placements(): HasMany
    {
        return $this->hasMany(CardPrintingPart::class, 'printing_id');
    }

    /** @return HasMany<CardPrintingRelation, $this> */
    public function relations(): HasMany
    {
        return $this->hasMany(CardPrintingRelation::class, 'source_printing_id');
    }

    /** @return HasMany<CardPrintingRelation, $this> */
    public function incomingRelations(): HasMany
    {
        return $this->hasMany(CardPrintingRelation::class, 'target_printing_id');
    }

    /** @return HasMany<CardAssemblyMember, $this> */
    public function assemblyMembers(): HasMany
    {
        return $this->hasMany(CardAssemblyMember::class, 'printing_id');
    }
}
