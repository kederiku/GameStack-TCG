<?php

namespace App\Filament\Resources\Cards\Tables;

use App\Filament\Support\Catalog\CatalogTables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

final class CardsTable
{
    public static function configure(Table $table): Table
    {
        return CatalogTables::standard($table)
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->with(['game', 'referenceLanguage']))
            ->columns([
                CatalogTables::name(),
                CatalogTables::key(),
                CatalogTables::relatedName('game', __('admin.labels.game')),
                CatalogTables::relatedName('referenceLanguage', __('catalog.cards.reference_language')),
                TextColumn::make('parts_count')->label(__('catalog.cards.parts'))->counts('parts'),
                CatalogTables::visibility(),
            ])->filters([CatalogTables::gameFilter(), CatalogTables::visibilityFilter()]);
    }
}
