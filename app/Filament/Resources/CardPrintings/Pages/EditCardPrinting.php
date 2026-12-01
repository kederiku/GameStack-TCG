<?php

namespace App\Filament\Resources\CardPrintings\Pages;

use App\Filament\Resources\CardPrintings\CardPrintingResource;
use App\Filament\Support\Cards\CardNestedEditor;
use App\Filament\Support\Cards\CardPublicationActions;
use App\Filament\Support\Cards\CardVariantActions;
use App\Filament\Support\Catalog\EditCatalogRecord;
use App\Filament\Support\Catalog\TranslationFields;
use App\Models\CardPrinting;
use Filament\Actions\Action;
use Illuminate\Database\Eloquent\Model;
use Livewire\Attributes\Locked;

class EditCardPrinting extends EditCatalogRecord
{
    protected static string $resource = CardPrintingResource::class;

    /** @var array<string,mixed> */
    #[Locked]
    public array $originalPrinting = [];

    /** @param array<string,mixed> $data
     * @return array<string,mixed>
     */
    protected function mutateFormDataBeforeFill(array $data): array
    {
        $printing = $this->getRecord();
        assert($printing instanceof CardPrinting);

        return $this->originalPrinting = CardNestedEditor::baseline($printing);
    }

    /** @param array<string,mixed> $data */
    protected function handleRecordUpdate(Model $record, array $data): CardPrinting
    {
        assert($record instanceof CardPrinting);
        $saved = CardNestedEditor::save($record, $data, $this->originalPrinting, 'data');
        $record->setRawAttributes($saved->getAttributes(), true);
        $this->originalPrinting = CardNestedEditor::baseline($saved);
        $formData = $this->originalPrinting;
        if (isset($data['translation']['locale'])) {
            $formData['translation'] = TranslationFields::savedState($saved, $data['translation']['locale']);
        }
        $this->form->fill($formData);

        return $record;
    }

    /** @return list<Action> */
    protected function getHeaderActions(): array
    {
        return [CardVariantActions::make(false), CardVariantActions::make(true), ...CardPublicationActions::actions(), ...parent::getHeaderActions()];
    }
}
