<?php

namespace App\Filament\Support\Catalog;

use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

abstract class ListCatalogRecords extends ListRecords
{
    /** @return list<Action> */
    protected function getHeaderActions(): array
    {
        return [CreateAction::make()->label(__('admin.labels.create'))];
    }
}
