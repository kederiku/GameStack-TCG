<?php

namespace App\Filament\Resources\CardPrintings\RelationManagers;

use App\Filament\Support\Cards\CardDistributionFields;
use App\Filament\Support\Cards\CardPrintingFields;
use App\Filament\Support\Cards\PrintingChildrenManager;
use App\Filament\Support\Catalog\CatalogActions;
use App\Filament\Support\Catalog\CatalogFields;
use App\Filament\Support\Catalog\CatalogTables;
use App\Models\ExpansionEdition;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class CatalogEntriesRelationManager extends PrintingChildrenManager
{
    protected static string $relationship = 'catalogEntries';

    public static function getTitle(Model $ownerRecord, string $pageClass): string
    {
        return __('printing.catalogEntries');
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('edition_id')->label(__('printing.edition'))->required()->searchable()->live()->disabledOn('edit')->dehydrated()
                ->options(fn (): array => CardPrintingFields::names(ExpansionEdition::query()->where('game_id', $this->printing()->game_id))),
            CatalogFields::visibility(), CatalogFields::order(), ...CardDistributionFields::schema(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table->emptyStateHeading(__('admin.labels.no-records'))->modifyQueryUsing(fn (Builder $query): Builder => $query->with('edition'))->columns([
            CatalogTables::relatedName('edition', __('printing.edition')),
            TextColumn::make('distributions_count')->counts('distributions')->label(__('printing.distributions')),
            CatalogTables::visibility(),
        ])->headerActions([$this->createNested()])->recordActions([$this->editNested(), CatalogActions::delete()]);
    }
}
