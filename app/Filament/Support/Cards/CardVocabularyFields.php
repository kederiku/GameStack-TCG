<?php

namespace App\Filament\Support\Cards;

use App\Filament\Support\Catalog\CatalogActions;
use App\Filament\Support\Catalog\CatalogFields;
use App\Models\CardRecord;
use App\Models\CardTraitTerm;
use App\Models\CardVariantGroup;
use App\Support\Catalog\CatalogRules;
use Filament\Forms\Components\Select;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Livewire\Component;

final class CardVocabularyFields
{
    public static function groupSelect(): Select
    {
        return self::select('variant_group_id', new CardVariantGroup)->required();
    }

    public static function termSelect(string $dimension): Select
    {
        return self::select($dimension.'_id', new CardTraitTerm, $dimension);
    }

    private static function select(string $name, CardRecord $model, ?string $dimension = null): Select
    {
        $game = static function (Get $get, Component $livewire): ?int {
            return $livewire instanceof RelationManager ? (int) $livewire->getOwnerRecord()->getAttribute('game_id') : CatalogFields::positiveId($get('game_id'));
        };

        return Select::make($name)->label($dimension === null ? __('printing.group') : __('printing.options.'.$dimension))->searchable()
            ->options(fn (Get $get, Component $livewire): array => CardPrintingFields::names($model->newQuery()->where('game_id', $game($get, $livewire))
                ->when($dimension !== null, fn ($q) => $q->where('dimension', $dimension))))
            ->createOptionForm([CatalogFields::name(), CatalogFields::key()])
            ->createOptionUsing(function (Get $get, Component $livewire, Schema $schema, array $data) use ($game, $model, $dimension): int {
                $data['game_id'] = $game($get, $livewire);
                if ($dimension !== null) {
                    $data['dimension'] = $dimension;
                }
                if (blank($data['key'] ?? null)) {
                    $data['key'] = CatalogRules::proposeKey($model, $data);
                }

                return CatalogActions::save($model->newInstance(), $data, $schema->getStatePath())->id;
            });
    }
}
