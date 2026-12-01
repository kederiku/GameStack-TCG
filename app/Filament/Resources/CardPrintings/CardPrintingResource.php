<?php

namespace App\Filament\Resources\CardPrintings;

use App\Filament\Concerns\HasLocalizedRoutes;
use App\Filament\Resources\CardPrintings\Pages\CreateCardPrinting;
use App\Filament\Resources\CardPrintings\Pages\EditCardPrinting;
use App\Filament\Resources\CardPrintings\Pages\ListCardPrintings;
use App\Filament\Resources\CardPrintings\RelationManagers\CatalogEntriesRelationManager;
use App\Filament\Resources\CardPrintings\RelationManagers\ImagesRelationManager;
use App\Filament\Resources\CardPrintings\RelationManagers\PrintingRelationsRelationManager;
use App\Filament\Resources\CardPrintings\RelationManagers\ReferencesRelationManager;
use App\Filament\Resources\CardPrintings\RelationManagers\SurfacesRelationManager;
use App\Filament\Resources\CardPrintings\RelationManagers\TraitsRelationManager;
use App\Filament\Resources\CardPrintings\Schemas\CardPrintingForm;
use App\Filament\Resources\CardPrintings\Tables\CardPrintingsTable;
use App\Filament\Support\LocalizedPageRegistration;
use App\Models\CardPrinting;
use BackedEnum;
use Filament\Resources\Pages\PageRegistration;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

/** @extends resource<CardPrinting> */
class CardPrintingResource extends Resource
{
    use HasLocalizedRoutes;

    protected static string $localizationKey = 'card-printings';

    protected static ?string $model = CardPrinting::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?int $navigationSort = 51;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return CardPrintingForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CardPrintingsTable::configure($table);
    }

    /** @return list<class-string<RelationManager>> */
    public static function getRelations(): array
    {
        return [SurfacesRelationManager::class, ReferencesRelationManager::class, TraitsRelationManager::class, ImagesRelationManager::class, CatalogEntriesRelationManager::class, PrintingRelationsRelationManager::class];
    }

    /** @return array<string, PageRegistration> */
    public static function getPages(): array
    {
        return [
            'index' => LocalizedPageRegistration::make(ListCardPrintings::class, 'index'),
            'create' => LocalizedPageRegistration::make(CreateCardPrinting::class, 'create'),
            'edit' => LocalizedPageRegistration::make(EditCardPrinting::class, 'edit'),
        ];
    }
}
