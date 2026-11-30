<?php

namespace App\Filament\Support\Cards;

use App\Filament\Support\Catalog\CatalogFields;
use App\Filament\Support\Catalog\CatalogLabels;
use App\Filament\Support\Catalog\TranslationFields;
use App\Models\CardAbility;
use App\Support\Cards\CardProfile;
use Closure;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Utilities\Get;

final class CardAbilityFields
{
    /**
     * @param  (Closure(Get): ?CardAbility)|null  $record
     * @return list<Component>
     */
    public static function schema(CardProfile $profile, ?Closure $record = null): array
    {
        return [Repeater::make('abilities')->label(__('catalog.cards.abilities'))->defaultItems(0)->maxItems(100)
            ->schema([
                Hidden::make('id'),
                Hidden::make('lock_version'),
                CatalogFields::enum('kind', __('admin.labels.type'), CatalogLabels::cardBlocks($profile)),
                TextInput::make('name')->label(__('admin.translation.reference_name'))->maxLength(255),
                CatalogFields::key()->disabled(fn (Get $get): bool => filled($get('id'))),
                TextInput::make('value')->label(__('catalog.cards.ability_value'))->maxLength(64),
                Textarea::make('reference_text')->label(__('catalog.cards.reference_text'))->rows(4)->columnSpanFull(),
                self::cost('cost', __('catalog.cards.cost')),
                ...TranslationFields::schema(CardAbility::class, $record),
            ])->columns(['default' => 1, 'md' => 2])->columnSpanFull()->collapsible()
            ->mutateDehydratedStateUsing(fn (?array $state): array => $state ?? [])
            ->itemLabel(fn (array $state): ?string => $state['name'] ?? $state['key'] ?? null)
            ->reorderableWithButtons()->addActionLabel(__('catalog.cards.add_ability'))];
    }

    public static function cost(string $name, string $label): Repeater
    {
        return Repeater::make($name)->label($label)->defaultItems(0)->maxItems(30)
            ->schema([
                CatalogFields::enum('kind', __('admin.labels.type'), CatalogLabels::cardCostKinds())->default('resource'),
                TextInput::make('symbol')->label(__('catalog.cards.symbol'))->maxLength(64)->required(),
                TextInput::make('quantity')->label(__('catalog.cards.quantity'))->maxLength(64),
                TextInput::make('condition')->label(__('catalog.cards.condition'))->maxLength(255),
            ])->columns(['default' => 1, 'md' => 2])->columnSpanFull()
            ->addActionLabel(__('catalog.cards.add_cost'));
    }
}
