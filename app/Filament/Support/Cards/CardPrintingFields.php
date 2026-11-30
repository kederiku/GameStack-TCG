<?php

namespace App\Filament\Support\Cards;

use App\Filament\Support\Catalog\CatalogFields;
use App\Filament\Support\Catalog\CatalogLabels;
use App\Models\CardPart;
use App\Models\CardPrintingPart;
use App\Models\CardPrintingSide;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

final class CardPrintingFields
{
    /** @param list<string> $values
     * @return array<string,string>
     */
    public static function labels(array $values): array
    {
        return array_combine($values, array_map(static fn (string $key): string => __('printing.options.'.$key), $values));
    }

    public static function text(string $field): TextInput
    {
        return TextInput::make($field)->label(__('printing.'.$field))->maxLength(255);
    }

    public static function rows(string $name): Repeater
    {
        return Repeater::make($name)->label(__('printing.'.$name))->defaultItems(0)->reorderable(false)->collapsible()
            ->columnSpanFull()->mutateDehydratedStateUsing(fn (?array $state): array => $state ?? []);
    }

    /** @param Builder<covariant Model> $query
     * @return array<int,string>
     */
    public static function names(Builder $query): array
    {
        return $query->orderBy('name')->get()->mapWithKeys(static fn (Model $row): array => [$row->getKey() => CatalogLabels::name($row)])->all();
    }

    /** @return array<int,string> */
    public static function parts(int $gameId): array
    {
        return CardPart::query()->where('game_id', $gameId)->with('card')->orderBy('name')->get()
            ->mapWithKeys(fn (CardPart $part): array => [$part->id => $part->card->name.' — '.$part->name.' ('.$part->key.')'])->all();
    }

    /** @return array<int,string> */
    public static function placements(mixed $printingId, ?int $sideId = null, ?int $resultId = null): array
    {
        return CardPrintingPart::query()->where('printing_id', CatalogFields::positiveId($printingId))
            ->when($sideId !== null, fn ($q) => $q->where('side_id', $sideId))
            ->when($resultId !== null, fn ($q) => $q->whereHas('part', fn ($p) => $p->where('card_id', $resultId)))
            ->with(['side', 'state', 'part'])->orderBy('sort_order')->get()->mapWithKeys(fn (CardPrintingPart $p): array => [
                $p->id => __('printing.options.'.$p->side->side).' / '.($p->state->name ?? $p->state->key).' / '.$p->part->name.' ('.$p->key.')',
            ])->all();
    }

    public static function side(int $printingId): Select
    {
        return Select::make('side_id')->label(__('printing.side'))->options(fn (): array => CardPrintingSide::query()->where('printing_id', $printingId)->get()->mapWithKeys(fn (CardPrintingSide $side): array => [
            $side->id => __('printing.options.'.$side->side),
        ])->all());
    }

    public static function orientation(): TextInput
    {
        return TextInput::make('orientation')->label(__('printing.orientation'))->integer()->minValue(0)->maxValue(359)->default(0)->required();
    }
}
