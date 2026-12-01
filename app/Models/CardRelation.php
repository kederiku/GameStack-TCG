<?php

namespace App\Models;

use App\Support\Cards\CardStructuredData;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @phpstan-import-type Source from CardStructuredData
 *
 * @property int $source_card_id
 * @property int $target_card_id
 * @property string $type
 * @property ?string $notes
 * @property list<Source> $sources
 */
#[Fillable(['source_card_id', 'target_card_id', 'type', 'notes', 'sources'])]
class CardRelation extends CardRecord
{
    public const TYPES = ['mechanical_family', 'interchangeable_name', 'functional_reprint', 'editorial'];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return ['sources' => 'array'];
    }

    /** @return BelongsTo<Card, $this> */
    public function sourceCard(): BelongsTo
    {
        return $this->belongsTo(Card::class, 'source_card_id');
    }

    /** @return BelongsTo<Card, $this> */
    public function targetCard(): BelongsTo
    {
        return $this->belongsTo(Card::class, 'target_card_id');
    }
}
