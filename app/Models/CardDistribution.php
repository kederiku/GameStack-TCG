<?php

namespace App\Models;

use App\Support\Cards\CardStructuredData;
use Carbon\CarbonImmutable;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @phpstan-import-type Source from CardStructuredData
 *
 * @property int $catalog_entry_id
 * @property int $edition_id
 * @property ?int $release_id
 * @property ?int $market_id
 * @property ?string $channel
 * @property ?CarbonImmutable $released_on
 * @property ?string $announced_period
 * @property ?string $product
 * @property ?string $notes
 * @property list<Source> $sources
 * @property-read CardCatalogEntry $catalogEntry
 * @property-read ExpansionEdition $edition
 * @property-read ?ExpansionRelease $release
 * @property-read ?Market $market
 */
#[Fillable(['catalog_entry_id', 'release_id', 'market_id', 'channel', 'released_on', 'announced_period', 'product', 'notes', 'sources'])]
class CardDistribution extends CardRecord
{
    /** @var array<string, mixed> */
    protected $attributes = ['sources' => '[]'];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'released_on' => 'immutable_date:Y-m-d',
            'sources' => 'array',
        ];
    }

    protected function setReleasedOnAttribute(mixed $value): void
    {
        $this->attributes['released_on'] = $value instanceof DateTimeInterface ? $value->format('Y-m-d') : $value;
    }

    public function isEffectivelyVisible(): bool
    {
        return $this->catalogEntry->isEffectivelyVisible();
    }

    /** @return BelongsTo<CardCatalogEntry, $this> */
    public function catalogEntry(): BelongsTo
    {
        return $this->belongsTo(CardCatalogEntry::class);
    }

    /** @return BelongsTo<ExpansionEdition, $this> */
    public function edition(): BelongsTo
    {
        return $this->belongsTo(ExpansionEdition::class);
    }

    /** @return BelongsTo<ExpansionRelease, $this> */
    public function release(): BelongsTo
    {
        return $this->belongsTo(ExpansionRelease::class, 'release_id');
    }

    /** @return BelongsTo<Market, $this> */
    public function market(): BelongsTo
    {
        return $this->belongsTo(Market::class, 'market_id');
    }
}
