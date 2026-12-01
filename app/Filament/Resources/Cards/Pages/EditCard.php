<?php

namespace App\Filament\Resources\Cards\Pages;

use App\Filament\Resources\Cards\CardResource;
use App\Filament\Support\Catalog\EditCatalogRecord;

class EditCard extends EditCatalogRecord
{
    protected static string $resource = CardResource::class;
}
