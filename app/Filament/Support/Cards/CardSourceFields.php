<?php

namespace App\Filament\Support\Cards;

use App\Filament\Support\Catalog\CatalogFields;
use App\Filament\Support\Catalog\CatalogLabels;
use App\Models\Market;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Section;

final class CardSourceFields
{
    /** @return list<Component> */
    public static function schema(string $statePath = 'sources'): array
    {
        return [Repeater::make($statePath)->label(__('catalog.cards.sources'))->defaultItems(0)->maxItems(30)
            ->schema([
                TextInput::make('url')->label(__('admin.labels.source-url'))->url()->rules(['url:http,https'])->maxLength(2048)->required()->columnSpanFull(),
                TextInput::make('organization')->label(__('catalog.cards.organization'))->maxLength(255)->required(),
                CatalogFields::enum('kind', __('admin.labels.type'), CatalogLabels::cardSourceKinds()),
                DatePicker::make('accessed_on')->label(__('catalog.cards.accessed_on'))->required(),
                Section::make(__('catalog.cards.scope'))->statePath('scope')->collapsed()->columns(['default' => 1, 'md' => 2])
                    ->columnSpanFull()->schema([
                        TextInput::make('field')->label(__('catalog.cards.source_field'))->maxLength(255),
                        CatalogFields::language()->required(false)
                            ->dehydrateStateUsing(fn (mixed $state): ?int => CatalogFields::positiveId($state)),
                        Select::make('market_id')->label(__('admin.labels.market'))->searchable()
                            ->options(fn (): array => Market::query()->orderBy('name')->get()->mapWithKeys(
                                fn (Market $market): array => [$market->id => CatalogLabels::name($market)],
                            )->all())->dehydrateStateUsing(fn (mixed $state): ?int => CatalogFields::positiveId($state)),
                        TextInput::make('period')->label(__('catalog.cards.source_period'))->maxLength(255),
                    ]),
            ])->columns(['default' => 1, 'md' => 2])->columnSpanFull()->collapsible()
            ->itemLabel(fn (array $state): ?string => $state['organization'] ?? null)
            ->mutateDehydratedStateUsing(fn (Repeater $component, ?array $state): array => array_map(
                static function (array $item): array {
                    $scope = array_filter($item['scope'] ?? [], fn (mixed $value): bool => $value !== null && $value !== '');
                    unset($item['scope']);
                    if ($scope !== []) {
                        $item['scope'] = (object) $scope;
                    }

                    return $item;
                },
                $component->dehydrateItems($state),
            ))->addActionLabel(__('catalog.cards.add_source'))];
    }
}
