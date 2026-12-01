<?php

namespace App\Filament\Resources\CardPrintings\Pages;

use App\Filament\Resources\CardPrintings\CardPrintingResource;
use App\Filament\Support\Cards\SimpleCardAction;
use App\Filament\Support\Catalog\ListCatalogRecords;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;

class ListCardPrintings extends ListCatalogRecords
{
    protected static string $resource = CardPrintingResource::class;

    /** @return list<Action> */
    protected function getHeaderActions(): array
    {
        return [SimpleCardAction::make(), CreateAction::make()->label(__('printing.draft'))];
    }
}
