<?php

namespace App\Models;

use App\Observers\CatalogImageObserver;
use App\Support\Cards\CardStructuredData;
use App\Support\Localization\HasContentTranslations;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @phpstan-import-type Source from CardStructuredData
 *
 * @property ?int $printing_id
 * @property ?int $assembly_id
 * @property ?int $side_id
 * @property ?int $state_id
 * @property string $image
 * @property string $role
 * @property string $kind
 * @property ?string $credit
 * @property list<Source> $sources
 * @property int $sort_order
 * @property-read ?CardPrinting $printing
 * @property-read ?CardAssembly $assembly
 * @property-read ?CardPrintingSide $side
 * @property-read ?CardPrintingState $state
 */
#[Fillable(['printing_id', 'assembly_id', 'side_id', 'state_id', 'image', 'alt_text', 'role', 'kind', 'credit', 'sources', 'sort_order'])]
#[ObservedBy([CatalogImageObserver::class])]
class CardImage extends CardRecord
{
    use HasContentTranslations;

    public const KINDS = ['scan', 'provided', 'detail', 'assembled', 'demonstration'];

    /** @var list<string> */
    public array $translatable = ['alt_text'];

    /** @var array<string, mixed> */
    protected $attributes = [
        'role' => 'overview',
        'kind' => 'provided',
        'sources' => '[]',
        'sort_order' => 0,
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return ['sources' => 'array', 'sort_order' => 'integer'];
    }

    /**
     * @param  array<string, mixed>  $attributes
     * @param  array<string, mixed>  $options
     */
    public function update(array $attributes = [], array $options = []): bool
    {
        if (! $this->exists) {
            return false;
        }

        $submittedSurface = array_intersect_key($attributes, ['side_id' => true, 'state_id' => true]);

        return $this->fill($attributes)->savePendingAttributes($options, array_keys($submittedSurface));
    }

    /** @return BelongsTo<CardPrinting, $this> */
    public function printing(): BelongsTo
    {
        return $this->belongsTo(CardPrinting::class);
    }

    /** @return BelongsTo<CardAssembly, $this> */
    public function assembly(): BelongsTo
    {
        return $this->belongsTo(CardAssembly::class);
    }

    /** @return BelongsTo<CardPrintingSide, $this> */
    public function side(): BelongsTo
    {
        return $this->belongsTo(CardPrintingSide::class);
    }

    /** @return BelongsTo<CardPrintingState, $this> */
    public function state(): BelongsTo
    {
        return $this->belongsTo(CardPrintingState::class);
    }
}
