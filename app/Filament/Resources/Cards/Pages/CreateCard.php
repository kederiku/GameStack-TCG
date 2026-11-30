<?php

namespace App\Filament\Resources\Cards\Pages;

use App\Filament\Resources\Cards\CardResource;
use App\Filament\Support\Cards\CardReferenceEditor;
use App\Filament\Support\Catalog\CreateCatalogRecord;
use App\Models\Card;
use Illuminate\Validation\ValidationException;

class CreateCard extends CreateCatalogRecord
{
    protected static string $resource = CardResource::class;

    /** @param array<string, mixed> $data */
    protected function handleRecordCreation(array $data): Card
    {
        try {
            return CardReferenceEditor::create($data);
        } catch (ValidationException $exception) {
            $this->dispatch('form-validation-error', livewireId: $this->getId());

            throw $exception;
        }
    }
}
