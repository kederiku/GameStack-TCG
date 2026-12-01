<?php

namespace App\Filament\Support\Cards;

use App\Filament\Support\Catalog\CatalogFields;
use App\Filament\Support\Catalog\CatalogLabels;
use App\Models\CardPart;
use App\Models\CardPrinting;
use App\Models\CardPrintingPart;
use App\Models\CardPrintingSide;
use App\Models\CardPrintingTrait;
use App\Support\Catalog\CatalogRules;
use Closure;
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

    /** @param Builder<CardPrinting> $query */
    public static function printing(string $field, Builder $query): Select
    {
        $query->with([
            'references' => fn ($references) => $references->orderByDesc('is_primary')->orderBy('sort_order')->orderBy('id'),
            'traits.term',
        ]);

        return self::searchSelect($field, $query, function (Builder $choices, string $search): void {
            $pattern = CatalogRules::containsPattern($search);
            CatalogLabels::searchName($choices, $search);
            $choices->orWhere('key', 'ilike', $pattern)
                ->orWhereHas('references', fn (Builder $references) => $references->where('value', 'ilike', $pattern)
                    ->orWhere('namespace', 'ilike', $pattern)->orWhereRaw("value || '/' || denominator ilike ?", [$pattern]))
                ->orWhereHas('traits.term', function (Builder $terms) use ($pattern, $search): void {
                    CatalogLabels::searchName($terms, $search);
                    $terms->orWhere('key', 'ilike', $pattern);
                });
        }, self::printingLabel(...))->label(__('printing.printing'));
    }

    public static function printingLabel(CardPrinting $printing): string
    {
        $reference = $printing->references->first();
        $number = $reference === null ? null : $reference->value.($reference->denominator === null ? '' : '/'.$reference->denominator);
        $traits = $printing->traits->map(fn (CardPrintingTrait $trait): string => CatalogLabels::name($trait->term))->unique()->sort()->all();

        return implode(' · ', array_filter([CatalogLabels::name($printing).' ('.$printing->key.')', $number, ...$traits], fn (?string $value): bool => $value !== null));
    }

    public static function part(int $gameId): Select
    {
        $query = CardPart::query()->where('game_id', $gameId)->with('card');

        return self::searchSelect('card_part_id', $query, function (Builder $choices, string $search): void {
            $pattern = CatalogRules::containsPattern($search);
            CatalogLabels::searchName($choices, $search);
            $choices->orWhere('key', 'ilike', $pattern)->orWhereHas('card', function (Builder $cards) use ($pattern, $search): void {
                CatalogLabels::searchName($cards, $search);
                $cards->orWhere('key', 'ilike', $pattern);
            });
        }, fn (CardPart $part): string => CatalogLabels::name($part->card).' ('.$part->card->key.') — '.CatalogLabels::name($part).' ('.$part->key.')')
            ->label(__('printing.part'));
    }

    /**
     * @template T of Model
     *
     * @param  Builder<T>  $query
     * @param  Closure(Builder<T>, string): void  $filter
     * @param  Closure(T): string  $label
     */
    private static function searchSelect(string $field, Builder $query, Closure $filter, Closure $label): Select
    {
        return Select::make($field)->searchable()->required()
            ->getSearchResultsUsing(fn (string $search): array => (clone $query)
                ->where(fn (Builder $choices) => $filter($choices, $search))->orderBy('name')->orderBy('key')
                ->limit(50)->get()->mapWithKeys(fn (Model $row): array => [$row->getKey() => $label($row)])->all())
            ->getOptionLabelUsing(function (mixed $value) use ($query, $label): ?string {
                $id = CatalogFields::positiveId($value);
                $row = $id === null ? null : (clone $query)->find($id);

                return $row === null ? null : $label($row);
            });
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
