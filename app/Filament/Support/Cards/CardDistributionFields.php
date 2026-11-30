<?php

namespace App\Filament\Support\Cards;

use App\Filament\Support\Catalog\CatalogFields;
use App\Filament\Support\Catalog\CatalogLabels;
use App\Models\ExpansionRelease;
use App\Models\Market;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Utilities\Get;

final class CardDistributionFields
{
    /** @return list<Component> */
    public static function schema(): array
    {
        return [CardPrintingFields::rows('distributions')->schema([
            Hidden::make('id'),
            Select::make('release_id')->label(__('printing.release'))->helperText(__('printing.release_help'))->live()->searchable()
                ->options(fn (Get $get): array => ExpansionRelease::query()->where('edition_id', CatalogFields::positiveId($get('../../edition_id')))
                    ->with('market')->orderBy('released_on')->get()->mapWithKeys(fn (ExpansionRelease $release): array => [
                        $release->id => CatalogLabels::name($release->market).' — '.CatalogLabels::channels()[$release->channel].' — '.($release->released_on?->toDateString() ?? $release->reference_announced_period ?? CatalogLabels::statuses()[$release->status]),
                    ])->all()),
            Group::make([
                Select::make('market_id')->label(__('admin.labels.market'))->options(fn (): array => CardPrintingFields::names(Market::query())),
                Select::make('channel')->label(__('admin.labels.channel'))->options(CatalogLabels::channels()),
                DatePicker::make('released_on')->label(__('admin.labels.release-date')),
                CardPrintingFields::text('announced_period'),
            ])->visible(fn (Get $get): bool => blank($get('release_id'))),
            CardPrintingFields::text('product'),
            Textarea::make('notes')->label(__('printing.notes'))->maxLength(10000),
            ...CardSourceFields::schema(),
        ])];
    }
}
