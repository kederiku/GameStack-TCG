<?php

namespace App\Filament\Resources\CardPrintings\RelationManagers;

use App\Filament\Support\Cards\CardPrintingFields;
use App\Filament\Support\Cards\CardVocabularyFields;
use App\Filament\Support\Catalog\CatalogActions;
use App\Filament\Support\Catalog\CatalogFields;
use App\Filament\Support\Catalog\CatalogRelationManager;
use App\Filament\Support\Catalog\CatalogTables;
use App\Support\Cards\CardTraitDimensions;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class TraitsRelationManager extends CatalogRelationManager
{
    protected static string $relationship = 'traits';

    public static function getTitle(Model $ownerRecord, string $pageClass): string
    {
        return __('printing.traits');
    }

    public function form(Schema $schema): Schema
    {
        $dimensions = array_keys(CardTraitDimensions::all());

        return $schema->components([
            CatalogFields::enum('dimension', __('printing.dimension'), CardPrintingFields::labels($dimensions))->live()->default('finish'),
            ...array_map(static fn (string $dimension) => CardVocabularyFields::termSelect($dimension)->required()
                ->visible(fn (Get $get): bool => $get('dimension') === $dimension), $dimensions),
            CardPrintingFields::side((int) $this->getOwnerRecord()->getKey()),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table->emptyStateHeading(__('admin.labels.no-records'))->modifyQueryUsing(fn (Builder $query): Builder => $query->with(['term', 'side']))->columns([
            CatalogTables::relatedName('term', __('printing.term')),
            TextColumn::make('dimension')->label(__('printing.dimension'))->formatStateUsing(fn (string $state): string => __('printing.options.'.$state)),
            TextColumn::make('side.side')->label(__('printing.side'))->formatStateUsing(fn (string $state): string => __('printing.options.'.$state)),
        ])->headerActions([$this->createCatalogAction(__('admin.labels.create'), 'printing_id')
            ->mutateDataUsing(fn (array $data): array => ['term_id' => $data[$data['dimension'].'_id'], 'side_id' => $data['side_id'] ?? null])])
            ->recordActions([CatalogActions::delete()]);
    }
}
