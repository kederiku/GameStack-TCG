<?php

namespace App\Filament\Resources\CardPrintings\Tables;

use App\Filament\Support\Catalog\CatalogTables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

final class CardPrintingsTable
{
    public static function configure(Table $table): Table
    {
        return CatalogTables::standard($table)
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->with(['game']))
            ->columns([
                CatalogTables::name(),
                CatalogTables::key(),
                CatalogTables::relatedName('game', __('admin.labels.game')),
                TextColumn::make('catalog_entries_count')->label(__('printing.catalogEntries'))->counts('catalogEntries'),
                CatalogTables::visibility(),
            ])->filters([CatalogTables::gameFilter(), CatalogTables::visibilityFilter()]);
    }
}
