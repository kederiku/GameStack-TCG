<?php

namespace App\Models;

use App\Support\Cards\CardStructuredData;
use App\Support\Localization\HasContentTranslations;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use stdClass;

/**
 * @phpstan-import-type ProfileValue from CardStructuredData
 *
 * @property int $card_id
 * @property string $key
 * @property string $role
 * @property string $name
 * @property ?string $subtitle
 * @property ?string $reference_flavor_text
 * @property int $sort_order
 * @property int $profile_version
 * @property int $lock_version
 * @property array<string, ProfileValue> $characteristics
 * @property-read Card $card
 */
#[Fillable(['lock_version', 'card_id', 'key', 'role', 'name', 'subtitle', 'display_name', 'reference_flavor_text', 'flavor_text', 'sort_order', 'profile_version', 'characteristics'])]
class CardPart extends CardRecord
{
    use HasContentTranslations;

    /** @var list<string> */
    public array $translatable = ['display_name', 'flavor_text'];

    /** @var array<string, mixed> */
    protected $attributes = [
        'role' => 'main', 'sort_order' => 0, 'profile_version' => 1, 'lock_version' => 1, 'characteristics' => '{}',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'characteristics' => 'array',
            'sort_order' => 'integer',
            'profile_version' => 'integer',
            'lock_version' => 'integer',
        ];
    }

    protected function setCharacteristicsAttribute(mixed $value): void
    {
        // Keep the empty object and preserve numeric types for profile validation.
        $this->attributes['characteristics'] = json_encode(
            $value === [] ? new stdClass : $value,
            JSON_THROW_ON_ERROR | JSON_PRESERVE_ZERO_FRACTION,
        );
    }

    /** @return BelongsTo<Card, $this> */
    public function card(): BelongsTo
    {
        return $this->belongsTo(Card::class);
    }

    /** @return HasMany<CardAbility, $this> */
    public function abilities(): HasMany
    {
        return $this->hasMany(CardAbility::class);
    }
}
