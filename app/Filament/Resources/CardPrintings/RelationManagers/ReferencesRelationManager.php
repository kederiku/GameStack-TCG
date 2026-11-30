<?php

namespace App\Filament\Resources\CardPrintings\RelationManagers;

use App\Filament\Support\Cards\CardPrintingFields;
use App\Filament\Support\Catalog\CatalogActions;
use App\Filament\Support\Catalog\CatalogFields;
use App\Filament\Support\Catalog\CatalogRelationManager;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class ReferencesRelationManager extends CatalogRelationManager
{
    protected static string $relationship = 'references';

    public static function getTitle(Model $ownerRecord, string $pageClass): string
    {
        return __('printing.references');
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            CardPrintingFields::text('type')->default('collector-number')->required(),
            CardPrintingFields::text('value')->required(), CardPrintingFields::text('namespace'), CardPrintingFields::text('denominator'),
            Select::make('placement_id')->label(__('printing.placement'))->searchable()->options(fn (): array => CardPrintingFields::placements($this->getOwnerRecord()->getKey())),
            Toggle::make('is_primary')->label(__('printing.is_primary')), CatalogFields::order(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table->emptyStateHeading(__('admin.labels.no-records'))->recordTitleAttribute('value')->columns([
            TextColumn::make('value')->label(__('printing.value')), TextColumn::make('type')->label(__('admin.labels.type')),
            TextColumn::make('namespace')->label(__('printing.namespace')), TextColumn::make('denominator')->label(__('printing.denominator')),
        ])->headerActions([$this->createCatalogAction(__('admin.labels.create'), 'printing_id')])->recordActions([$this->editCatalogAction(), CatalogActions::delete()]);
    }
}
