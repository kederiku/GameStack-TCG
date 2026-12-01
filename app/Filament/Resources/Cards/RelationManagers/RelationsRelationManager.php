<?php

namespace App\Filament\Resources\Cards\RelationManagers;

use App\Filament\Resources\Cards\CardResource;
use App\Filament\Support\Cards\CardSourceFields;
use App\Filament\Support\Catalog\CatalogActions;
use App\Filament\Support\Catalog\CatalogFields;
use App\Filament\Support\Catalog\CatalogLabels;
use App\Filament\Support\Catalog\CatalogRelationManager;
use App\Filament\Support\Catalog\CatalogTables;
use App\Models\Card;
use App\Models\CardRelation;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class RelationsRelationManager extends CatalogRelationManager
{
    protected static string $relationship = 'relations';

    public static function getTitle(Model $ownerRecord, string $pageClass): string
    {
        return __('admin.labels.relationships');
    }

    public function form(Schema $schema): Schema
    {
        $owner = $this->owner();

        return $schema->components([
            Select::make('target_card_id')->label(__('catalog.cards.target_card'))->required()->searchable()->visibleOn('create')
                ->getSearchResultsUsing(fn (string $search): array => $owner->game->cards()->whereKeyNot($owner->id)
                    ->where(fn (Builder $query) => CatalogLabels::searchName($query, $search))->orderBy('name')->limit(50)->get()
                    ->mapWithKeys(static fn (Card $card): array => [$card->id => CatalogLabels::name($card).' ('.$card->key.')'])->all())
                ->getOptionLabelUsing(function (mixed $value) use ($owner): ?string {
                    $id = CatalogFields::positiveId($value);
                    $card = $id === null ? null : $owner->game->cards()->whereKeyNot($owner->id)->find($id);

                    return $card === null ? null : CatalogLabels::name($card).' ('.$card->key.')';
                }),
            CatalogFields::enum('type', __('admin.labels.type'), CatalogLabels::cardRelationTypes())->disabledOn('edit'),
            Textarea::make('notes')->label(__('admin.labels.justification'))->rows(4)->maxLength(10000),
            ...CardSourceFields::schema(),
        ]);
    }

    public function table(Table $table): Table
    {
        $owner = $this->owner();

        return $table->query(CardRelation::query()
            ->where(fn (Builder $query): Builder => $query->where('source_card_id', $owner->id)->orWhere('target_card_id', $owner->id))
            ->with(['sourceCard', 'targetCard']))
            ->recordTitle(fn (CardRelation $record): string => CatalogLabels::cardRelationTypes()[$record->type])
            ->columns([
                CatalogTables::relatedName('sourceCard', __('catalog.cards.source_card'))
                    ->url(fn (CardRelation $record): string => CardResource::getUrl('edit', ['record' => $record->source_card_id])),
                CatalogTables::enum('type', __('admin.labels.type'), CatalogLabels::cardRelationTypes()),
                CatalogTables::relatedName('targetCard', __('catalog.cards.target_card'))
                    ->url(fn (CardRelation $record): string => CardResource::getUrl('edit', ['record' => $record->target_card_id])),
                TextColumn::make('notes')->label(__('admin.labels.justification'))->limit(60),
            ])->headerActions([$this->createCatalogAction(__('admin.labels.create-a-relationship'), 'source_card_id')])
            ->recordActions([$this->editCatalogAction(), CatalogActions::delete()]);
    }

    private function owner(): Card
    {
        $owner = $this->getOwnerRecord();
        assert($owner instanceof Card);

        return $owner;
    }
}
