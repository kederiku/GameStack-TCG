<?php

namespace App\Filament\Resources\CardPrintings\RelationManagers;

use App\Filament\Resources\CardPrintings\CardPrintingResource;
use App\Filament\Support\Cards\CardPrintingFields;
use App\Filament\Support\Cards\CardSourceFields;
use App\Filament\Support\Catalog\CatalogActions;
use App\Filament\Support\Catalog\CatalogFields;
use App\Filament\Support\Catalog\CatalogRelationManager;
use App\Filament\Support\Catalog\CatalogTables;
use App\Models\CardPrinting;
use App\Models\CardPrintingRelation;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class PrintingRelationsRelationManager extends CatalogRelationManager
{
    protected static string $relationship = 'relations';

    public static function getTitle(Model $ownerRecord, string $pageClass): string
    {
        return __('catalog.public-cards.printing-relations');
    }

    public function form(Schema $schema): Schema
    {
        $owner = $this->getOwnerRecord();
        assert($owner instanceof CardPrinting);

        return $schema->components([
            CardPrintingFields::printing('target_printing_id', CardPrinting::query()->where('game_id', $owner->game_id)->whereKeyNot($owner->id))
                ->label(__('printing.target_printing'))->visibleOn('create'),
            CatalogFields::enum('type', __('admin.labels.type'), self::types())->disabledOn('edit'),
            Textarea::make('notes')->label(__('printing.notes'))->maxLength(10000)->rows(4),
            ...CardSourceFields::schema(),
        ]);
    }

    public function table(Table $table): Table
    {
        $owner = $this->getOwnerRecord();

        return $table->query(CardPrintingRelation::query()
            ->where(fn (Builder $query) => $query->where('source_printing_id', $owner->getKey())->orWhere('target_printing_id', $owner->getKey()))
            ->with(['sourcePrinting', 'targetPrinting']))
            ->emptyStateHeading(__('printing.no_relations'))->emptyStateDescription(__('printing.no_relations_help'))
            ->recordTitle(fn (CardPrintingRelation $record): string => self::types()[$record->type])
            ->columns([
                TextColumn::make('sourcePrinting.name')->label(__('printing.source_printing'))->description(fn (CardPrintingRelation $record): string => $record->sourcePrinting->key)
                    ->url(fn (CardPrintingRelation $record): string => CardPrintingResource::getUrl('edit', ['record' => $record->source_printing_id])),
                CatalogTables::enum('type', __('admin.labels.type'), self::types()),
                TextColumn::make('targetPrinting.name')->label(__('printing.target_printing'))->description(fn (CardPrintingRelation $record): string => $record->targetPrinting->key)
                    ->url(fn (CardPrintingRelation $record): string => CardPrintingResource::getUrl('edit', ['record' => $record->target_printing_id])),
                TextColumn::make('notes')->label(__('printing.notes'))->limit(60),
            ])->headerActions([$this->createCatalogAction(__('admin.labels.create-a-relationship'), 'source_printing_id')])
            ->recordActions([$this->editCatalogAction(), CatalogActions::delete()]);
    }

    /** @return array<string,string> */
    private static function types(): array
    {
        return array_combine(CardPrintingRelation::TYPES, array_map(fn (string $type): string => __('catalog.public-cards.'.$type), CardPrintingRelation::TYPES));
    }
}
