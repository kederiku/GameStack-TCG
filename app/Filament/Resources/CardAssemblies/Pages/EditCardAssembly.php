<?php

namespace App\Filament\Resources\CardAssemblies\Pages;

use App\Filament\Resources\CardAssemblies\CardAssemblyResource;
use App\Filament\Support\Cards\CardPublicationActions;
use App\Filament\Support\Catalog\EditCatalogRecord;
use Filament\Actions\Action;

class EditCardAssembly extends EditCatalogRecord
{
    protected static string $resource = CardAssemblyResource::class;

    /** @return list<Action> */
    protected function getHeaderActions(): array
    {
        return [...CardPublicationActions::actions(), ...parent::getHeaderActions()];
    }
}
