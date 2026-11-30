<?php

namespace App\Filament\Resources\CardAssemblies\Pages;

use App\Filament\Resources\CardAssemblies\CardAssemblyResource;
use App\Filament\Support\Catalog\CreateCatalogRecord;
use App\Models\CardAssembly;
use App\Support\Catalog\CatalogRules;

class CreateCardAssembly extends CreateCatalogRecord
{
    protected static string $resource = CardAssemblyResource::class;

    /** @param array<string,mixed> $data
     * @return array<string,mixed>
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if (blank($data['key'] ?? null)) {
            $data['key'] = CatalogRules::proposeKey(new CardAssembly, $data);
        }

        return $data;
    }
}
