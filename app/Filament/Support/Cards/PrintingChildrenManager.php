<?php

namespace App\Filament\Support\Cards;

use App\Filament\Support\Catalog\CatalogRelationManager;
use App\Models\CardPrinting;
use App\Models\CardRecord;
use Filament\Actions\CreateAction;
use Filament\Actions\EditAction;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Locked;

abstract class PrintingChildrenManager extends CatalogRelationManager
{
    /** @var array<string,mixed> */
    #[Locked]
    public array $originalRows = [];

    protected function printing(): CardPrinting
    {
        $owner = $this->getOwnerRecord();
        assert($owner instanceof CardPrinting);

        return $owner;
    }

    protected function createNested(): CreateAction
    {
        return $this->createCatalogAction(__('admin.labels.create'), 'printing_id')->using(function (CreateAction $action, array $data): CardRecord {
            Gate::authorize('update', $this->printing());
            $row = $this->getRelationship()->getModel()->newInstance(['printing_id' => $this->printing()->id]);
            assert($row instanceof CardRecord);

            return CardNestedEditor::save($row, $data, [], $this->actionStatePath($action));
        });
    }

    protected function editNested(): EditAction
    {
        return $this->editCatalogAction()->mutateRecordDataUsing(function (CardRecord $record): array {
            return $this->originalRows = CardNestedEditor::baseline($record);
        })->using(function (EditAction $action, CardRecord $record, array $data): CardRecord {
            Gate::authorize('update', $this->printing());

            return CardNestedEditor::save($record, $data, $this->originalRows, $this->actionStatePath($action));
        });
    }
}
