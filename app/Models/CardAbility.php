<?php

namespace App\Models;

use App\Support\Cards\CardStructuredData;
use App\Support\Localization\HasContentTranslations;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @phpstan-import-type CostComponent from CardStructuredData
 *
 * @property int $card_part_id
 * @property string $key
 * @property string $kind
 * @property ?string $name
 * @property ?string $reference_text
 * @property int $sort_order
 * @property int $lock_version
 * @property list<CostComponent> $cost
 * @property ?string $value
 */
#[Fillable(['lock_version', 'card_part_id', 'key', 'kind', 'name', 'display_name', 'reference_text', 'text', 'sort_order', 'cost', 'value'])]
class CardAbility extends CardRecord
{
    use HasContentTranslations;

    /** @var list<string> */
    public array $translatable = ['display_name', 'text'];

    /** @var array<string, mixed> */
    protected $attributes = ['sort_order' => 0, 'lock_version' => 1, 'cost' => '[]'];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return ['cost' => 'array', 'sort_order' => 'integer', 'lock_version' => 'integer'];
    }

    /** @return BelongsTo<CardPart, $this> */
    public function cardPart(): BelongsTo
    {
        return $this->belongsTo(CardPart::class);
    }
}
