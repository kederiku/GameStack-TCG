<?php

namespace App\Filament\Resources\Cards\RelationManagers;

use App\Filament\Resources\Cards\Schemas\CardForm;
use App\Filament\Support\Cards\CardReferenceEditor;
use App\Filament\Support\Catalog\CatalogActions;
use App\Filament\Support\Catalog\CatalogFields;
use App\Filament\Support\Catalog\CatalogRelationManager;
use App\Filament\Support\Catalog\CatalogTables;
use App\Models\Card;
use App\Models\CardAbility;
use App\Models\CardPart;
use App\Models\CardRecord;
use App\Support\Cards\CardProfileRegistry;
use Filament\Actions\CreateAction;
use Filament\Actions\EditAction;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Livewire\Attributes\Locked;

/** @phpstan-import-type PartBaseline from CardReferenceEditor */
class PartsRelationManager extends CatalogRelationManager
{
    protected static string $relationship = 'parts';

    /** @var PartBaseline|null */
    #[Locked]
    public ?array $editingPart = null;

    #[Locked]
    public int $deletingVersion = 0;

    #[Locked]
    public ?int $deletingPartId = null;

    public static function getTitle(Model $ownerRecord, string $pageClass): string
    {
        return __('catalog.cards.parts');
    }

    public function form(Schema $schema): Schema
    {
        $profile = app(CardProfileRegistry::class)->forGame($this->owner()->game);

        return $schema->components(CardForm::partFields($profile, ability: function (Get $get): ?CardAbility {
            $part = $this->getMountedAction()?->getRecord();
            $id = CatalogFields::positiveId($get('../id'));

            return $part instanceof CardPart && $id !== null ? $part->abilities()->find($id) : null;
        }));
    }

    public function table(Table $table): Table
    {
        return $table->defaultSort('sort_order')->recordTitleAttribute('name')->columns([
            CatalogTables::name(),
            CatalogTables::key(),
            TextColumn::make('role')->label(__('catalog.cards.role')),
            TextColumn::make('abilities_count')->label(__('catalog.cards.abilities'))->counts('abilities'),
        ])->headerActions([
            $this->createCatalogAction(__('catalog.cards.add_part'), 'card_id')
                ->using(fn (CreateAction $action, array $data): CardPart => CardReferenceEditor::savePart(
                    $this->owner(), $this->owner()->parts()->make(), $data, $this->actionStatePath($action),
                )),
        ])->recordActions([
            $this->editCatalogAction()
                ->mutateRecordDataUsing(function (CardPart $record, array $data): array {
                    $this->editingPart = CardReferenceEditor::baseline($record);

                    return [...$data, 'abilities' => array_values($this->editingPart['abilities'])];
                })
                ->using(fn (EditAction $action, CardPart $record, array $data): CardPart => CardReferenceEditor::savePart(
                    $this->owner(), $record, $data, $this->actionStatePath($action), $this->editingPart,
                )),
            CatalogActions::delete(fn (CardRecord $record): int => $this->deletingPartId === $record->id ? $this->deletingVersion : 0)
                ->mountUsing(function (CardPart $record): void {
                    $this->deletingPartId = $record->id;
                    $this->deletingVersion = $record->lock_version;
                }),
        ]);
    }

    private function owner(): Card
    {
        $owner = $this->getOwnerRecord();
        assert($owner instanceof Card);

        return $owner;
    }
}
