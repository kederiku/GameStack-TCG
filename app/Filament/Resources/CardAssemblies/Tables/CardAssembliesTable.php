<?php

namespace App\Filament\Resources\CardAssemblies\Tables;

use App\Filament\Support\Catalog\CatalogTables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

final class CardAssembliesTable
{
    public static function configure(Table $table): Table
    {
        return CatalogTables::standard($table)
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->with(['game']))
            ->columns([
                CatalogTables::name(),
                CatalogTables::key(),
                CatalogTables::relatedName('game', __('admin.labels.game')),
                TextColumn::make('members_count')->label(__('printing.members'))->counts('members'),
                CatalogTables::visibility(),
            ])->filters([CatalogTables::gameFilter(), CatalogTables::visibilityFilter()]);
    }
}
