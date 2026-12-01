<?php

namespace App\Filament\Resources\Cards\Pages;

use App\Filament\Resources\Cards\CardResource;
use App\Filament\Support\Catalog\ListCatalogRecords;
use Filament\Actions\CreateAction;

class ListCards extends ListCatalogRecords
{
    protected static string $resource = CardResource::class;

    /** @return list<CreateAction> */
    protected function getHeaderActions(): array
    {
        return [CreateAction::make()->label(__('catalog.cards.add_reference'))];
    }

    public function getSubheading(): string
    {
        return __('catalog.cards.reference_list_help');
    }
}
