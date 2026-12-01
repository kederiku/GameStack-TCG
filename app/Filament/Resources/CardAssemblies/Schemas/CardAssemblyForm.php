<?php

namespace App\Filament\Resources\CardAssemblies\Schemas;

use App\Filament\Support\Cards\CardPrintingFields;
use App\Filament\Support\Cards\CardSourceFields;
use App\Filament\Support\Catalog\CatalogFields;
use App\Filament\Support\Catalog\TranslationFields;
use App\Models\Card;
use App\Models\CardAssembly;
use App\Support\Cards\CardAssemblyProfiles;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

final class CardAssemblyForm
{
    public static function configure(Schema $schema): Schema
    {
        return CatalogFields::layout($schema, [
            CatalogFields::game()->live()->dehydrated(), CatalogFields::name(),
            CatalogFields::enum('type', __('admin.labels.type'), CardPrintingFields::labels(CardAssembly::TYPES))->live()->default('functional'),
            CatalogFields::enum('profile', __('printing.profile'), CardPrintingFields::labels(CardAssemblyProfiles::keys()))->default('v_union')->live(),
            Select::make('result_card_id')->label(__('printing.result'))->searchable()->required(fn (Get $get): bool => $get('type') === 'functional')
                ->options(fn (Get $get): array => CardPrintingFields::names(Card::query()->where('game_id', CatalogFields::positiveId($get('game_id'))))),
            Repeater::make('custom_slots')->label(__('printing.slots'))->defaultItems(0)->maxItems(100)->simple(TextInput::make('slot')->required())
                ->visible(fn (Get $get): bool => $get('profile') === 'custom')->dehydratedWhenHidden()
                ->mutateDehydratedStateUsing(fn (Repeater $component, Get $get, ?array $state): array => $get('profile') === 'custom' ? $component->dehydrateItems($state) : []),
            ...CardSourceFields::schema(),
            ...TranslationFields::schema(CardAssembly::class),
        ], advanced: [CatalogFields::key()->dehydrated()]);
    }
}
