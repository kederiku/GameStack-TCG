<?php

namespace App\Filament\Resources\Cards;

use App\Filament\Concerns\HasLocalizedRoutes;
use App\Filament\Resources\Cards\Pages\CreateCard;
use App\Filament\Resources\Cards\Pages\EditCard;
use App\Filament\Resources\Cards\Pages\ListCards;
use App\Filament\Resources\Cards\RelationManagers\PartsRelationManager;
use App\Filament\Resources\Cards\RelationManagers\RelationsRelationManager;
use App\Filament\Resources\Cards\Schemas\CardForm;
use App\Filament\Resources\Cards\Tables\CardsTable;
use App\Filament\Support\LocalizedPageRegistration;
use App\Models\Card;
use BackedEnum;
use Filament\Resources\Pages\PageRegistration;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

/** @extends resource<Card> */
class CardResource extends Resource
{
    use HasLocalizedRoutes;

    protected static string $localizationKey = 'cards';

    protected static ?string $model = Card::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedIdentification;

    protected static ?int $navigationSort = 50;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return CardForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CardsTable::configure($table);
    }

    /** @return list<class-string<RelationManager>> */
    public static function getRelations(): array
    {
        return [PartsRelationManager::class, RelationsRelationManager::class];
    }

    /** @return array<string, PageRegistration> */
    public static function getPages(): array
    {
        return [
            'index' => LocalizedPageRegistration::make(ListCards::class, 'index'),
            'create' => LocalizedPageRegistration::make(CreateCard::class, 'create'),
            'edit' => LocalizedPageRegistration::make(EditCard::class, 'edit'),
        ];
    }
}
