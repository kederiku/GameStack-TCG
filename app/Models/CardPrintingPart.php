<?php

namespace App\Models;

use App\Support\Cards\CardStructuredData;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use stdClass;

/**
 * @phpstan-import-type PrintedSnapshot from CardStructuredData
 *
 * @property int $state_id
 * @property int $side_id
 * @property int $printing_id
 * @property int $card_part_id
 * @property string $key
 * @property ?string $fragment_key
 * @property string $role
 * @property int $sort_order
 * @property int $orientation
 * @property PrintedSnapshot $printed_snapshot
 * @property int $lock_version
 * @property-read CardPrintingState $state
 * @property-read CardPrintingSide $side
 * @property-read CardPrinting $printing
 * @property-read CardPart $part
 */
#[Fillable(['lock_version', 'state_id', 'card_part_id', 'key', 'fragment_key', 'role', 'sort_order', 'orientation', 'printed_snapshot'])]
class CardPrintingPart extends CardRecord
{
    /** @var array<string, mixed> */
    protected $attributes = [
        'role' => 'rules',
        'sort_order' => 0,
        'orientation' => 0,
        'printed_snapshot' => '{"version":1,"fields":{},"blocks":{"status":"unknown"}}',
        'lock_version' => 1,
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'orientation' => 'integer',
            'printed_snapshot' => 'array',
            'lock_version' => 'integer',
        ];
    }

    public const ROLES = ['rules', 'visual-reference'];

    protected function setPrintedSnapshotAttribute(mixed $value): void
    {
        if (is_array($value) && ($value['fields'] ?? null) === []) {
            $value['fields'] = new stdClass;
        }
        $this->attributes['printed_snapshot'] = json_encode($value, JSON_THROW_ON_ERROR | JSON_PRESERVE_ZERO_FRACTION);
    }

    /** @return BelongsTo<CardPrintingState, $this> */
    public function state(): BelongsTo
    {
        return $this->belongsTo(CardPrintingState::class);
    }

    /** @return BelongsTo<CardPrintingSide, $this> */
    public function side(): BelongsTo
    {
        return $this->belongsTo(CardPrintingSide::class);
    }

    /** @return BelongsTo<CardPrinting, $this> */
    public function printing(): BelongsTo
    {
        return $this->belongsTo(CardPrinting::class);
    }

    /** @return BelongsTo<CardPart, $this> */
    public function part(): BelongsTo
    {
        return $this->belongsTo(CardPart::class, 'card_part_id');
    }
}
