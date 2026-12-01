<?php

namespace App\Filament\Resources\CardAssemblies\Pages;

use App\Filament\Resources\CardAssemblies\CardAssemblyResource;
use App\Filament\Support\Catalog\ListCatalogRecords;

class ListCardAssemblies extends ListCatalogRecords
{
    protected static string $resource = CardAssemblyResource::class;
}
