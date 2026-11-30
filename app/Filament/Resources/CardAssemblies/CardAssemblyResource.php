<?php

namespace App\Filament\Resources\CardAssemblies;

use App\Filament\Concerns\HasLocalizedRoutes;
use App\Filament\Resources\CardAssemblies\Pages\CreateCardAssembly;
use App\Filament\Resources\CardAssemblies\Pages\EditCardAssembly;
use App\Filament\Resources\CardAssemblies\Pages\ListCardAssemblies;
use App\Filament\Resources\CardAssemblies\RelationManagers\ImagesRelationManager;
use App\Filament\Resources\CardAssemblies\RelationManagers\MembersRelationManager;
use App\Filament\Resources\CardAssemblies\Schemas\CardAssemblyForm;
use App\Filament\Resources\CardAssemblies\Tables\CardAssembliesTable;
use App\Filament\Support\LocalizedPageRegistration;
use App\Models\CardAssembly;
use BackedEnum;
use Filament\Resources\Pages\PageRegistration;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

/** @extends resource<CardAssembly> */
class CardAssemblyResource extends Resource
{
    use HasLocalizedRoutes;

    protected static string $localizationKey = 'card-assemblies';

    protected static ?string $model = CardAssembly::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSquares2x2;

    protected static ?int $navigationSort = 52;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return CardAssemblyForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CardAssembliesTable::configure($table);
    }

    /** @return list<class-string<RelationManager>> */
    public static function getRelations(): array
    {
        return [MembersRelationManager::class, ImagesRelationManager::class];
    }

    /** @return array<string, PageRegistration> */
    public static function getPages(): array
    {
        return [
            'index' => LocalizedPageRegistration::make(ListCardAssemblies::class, 'index'),
            'create' => LocalizedPageRegistration::make(CreateCardAssembly::class, 'create'),
            'edit' => LocalizedPageRegistration::make(EditCardAssembly::class, 'edit'),
        ];
    }
}
