<?php

namespace App\Filament\Resources\ExpansionEditions\RelationManagers;

use App\Filament\Resources\CardPrintings\CardPrintingResource;
use App\Filament\Support\Cards\CardPrintingFields;
use App\Filament\Support\Cards\SimpleCardAction;
use App\Filament\Support\Catalog\CatalogActions;
use App\Filament\Support\Catalog\CatalogRelationManager;
use App\Filament\Support\Catalog\CatalogTables;
use App\Models\CardCatalogEntry;
use App\Models\CardPrinting;
use App\Models\ExpansionEdition;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Gate;

class CardsRelationManager extends CatalogRelationManager
{
    protected static string $relationship = 'cardCatalogEntries';

    public static function getTitle(Model $ownerRecord, string $pageClass): string
    {
        return __('admin.navigation.card-printings');
    }

    public function table(Table $table): Table
    {
        $edition = $this->getOwnerRecord();
        assert($edition instanceof ExpansionEdition);

        return $table->emptyStateHeading(__('printing.no_printings'))->modifyQueryUsing(fn (Builder $query): Builder => $query->with('printing'))->columns([
            CatalogTables::relatedName('printing', __('printing.printing')), CatalogTables::visibility(),
        ])->headerActions([
            SimpleCardAction::make($edition),
            Action::make('attach-printing')->label(__('printing.attach'))->schema([
                Select::make('printing_id')->label(__('printing.printing'))->required()->searchable()
                    ->options(fn (): array => CardPrintingFields::names(CardPrinting::query()->where('game_id', $edition->game_id)
                        ->whereDoesntHave('catalogEntries', fn ($q) => $q->where('edition_id', $edition->id)))),
            ])->action(function (Action $action, array $data) use ($edition): void {
                Gate::authorize('update', $edition);
                CatalogActions::save($edition->cardCatalogEntries()->make(), ['printing_id' => $data['printing_id'], 'is_visible' => true], $this->actionStatePath($action));
            }),
        ])->recordActions([
            Action::make('edit-printing')->label(__('admin.labels.edit'))->url(fn (CardCatalogEntry $record): string => CardPrintingResource::getUrl('edit', ['record' => $record->printing_id])),
            CatalogActions::delete(),
        ]);
    }
}
