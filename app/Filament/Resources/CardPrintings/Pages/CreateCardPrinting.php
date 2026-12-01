<?php

namespace App\Filament\Resources\CardPrintings\Pages;

use App\Filament\Resources\CardPrintings\CardPrintingResource;
use App\Filament\Support\Cards\CardNestedEditor;
use App\Filament\Support\Catalog\CreateCatalogRecord;
use App\Models\CardPrinting;

class CreateCardPrinting extends CreateCatalogRecord
{
    protected static string $resource = CardPrintingResource::class;

    /** @param array<string,mixed> $data */
    protected function handleRecordCreation(array $data): CardPrinting
    {
        return CardNestedEditor::save(new CardPrinting, $data, [], 'data');
    }
}
