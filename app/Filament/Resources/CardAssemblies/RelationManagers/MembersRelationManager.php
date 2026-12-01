<?php

namespace App\Filament\Resources\CardAssemblies\RelationManagers;

use App\Filament\Support\Cards\CardPrintingFields;
use App\Filament\Support\Catalog\CatalogActions;
use App\Filament\Support\Catalog\CatalogFields;
use App\Filament\Support\Catalog\CatalogRelationManager;
use App\Filament\Support\Catalog\CatalogTables;
use App\Models\CardAssembly;
use App\Models\CardPrinting;
use App\Support\Cards\CardAssemblyProfiles;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class MembersRelationManager extends CatalogRelationManager
{
    protected static string $relationship = 'members';

    public static function getTitle(Model $ownerRecord, string $pageClass): string
    {
        return __('printing.members');
    }

    public function form(Schema $schema): Schema
    {
        $owner = $this->getOwnerRecord();
        assert($owner instanceof CardAssembly);
        $slots = CardAssemblyProfiles::slots($owner->profile, $owner->custom_slots);

        return $schema->components([
            Select::make('slot')->label(__('printing.slot'))->required()->disabledOn('edit')->dehydrated()->options(array_combine($slots, array_map(
                $this->slotLabel(...), $slots))),
            Select::make('printing_id')->label(__('printing.printing'))->searchable()->required()->live()
                ->options(fn (): array => CardPrintingFields::names(CardPrinting::query()->where('game_id', $owner->game_id))),
            Select::make('placement_id')->label(__('printing.placement'))->required($owner->type === 'functional')->searchable()
                ->options(fn (Get $get): array => CardPrintingFields::placements($get('printing_id'), resultId: $owner->result_card_id)),
            CardPrintingFields::orientation(), CatalogFields::order(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table->emptyStateHeading(__('admin.labels.no-records'))->emptyStateDescription(__('printing.no_members_help'))
            ->recordTitleAttribute('slot')->modifyQueryUsing(fn (Builder $query): Builder => $query->with('printing'))->columns([
                TextColumn::make('slot')->label(__('printing.slot'))->formatStateUsing(fn (string $state): string => $this->slotLabel($state)),
                CatalogTables::relatedName('printing', __('printing.printing')),
                TextColumn::make('orientation')->label(__('printing.orientation')),
            ])->headerActions([$this->createCatalogAction(__('admin.labels.create'), 'assembly_id')])
            ->recordActions([$this->editCatalogAction(), CatalogActions::delete()]);
    }

    private function slotLabel(string $slot): string
    {
        $owner = $this->getOwnerRecord();
        assert($owner instanceof CardAssembly);

        return $owner->profile === 'custom' ? $slot : __('printing.options.'.$slot);
    }
}
