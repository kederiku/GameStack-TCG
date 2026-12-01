<?php

namespace App\Filament\Resources\CardPrintings\Schemas;

use App\Filament\Support\Cards\CardPrintingFields;
use App\Filament\Support\Cards\CardSourceFields;
use App\Filament\Support\Cards\CardVocabularyFields;
use App\Filament\Support\Catalog\CatalogFields;
use App\Filament\Support\Catalog\TranslationFields;
use App\Models\CardPrinting;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

final class CardPrintingForm
{
    public static function configure(Schema $schema): Schema
    {
        return CatalogFields::layout($schema, [
            CatalogFields::game()->live()->dehydrated(), CatalogFields::name(),
            CardVocabularyFields::groupSelect(),
            CatalogFields::enum('language_mode', __('printing.language_mode'), CardPrintingFields::labels(CardPrinting::LANGUAGE_MODES))->default('unknown'),
            CardPrintingFields::rows('languages')->schema([
                Hidden::make('id'), CatalogFields::language()->disabled(fn (Get $get): bool => filled($get('id')))->dehydrated(),
                Toggle::make('is_primary')->label(__('printing.is_primary'))->default(false), CatalogFields::order(),
            ]),
            ...TranslationFields::schema(CardPrinting::class),
        ], advanced: [
            CatalogFields::key()->dehydrated(),
            CatalogFields::enum('object_type', __('printing.object_type'), CardPrintingFields::labels(CardPrinting::OBJECT_TYPES))->default('card'),
            CardPrintingFields::text('width_mm')->inputMode('decimal'), CardPrintingFields::text('height_mm')->inputMode('decimal'),
            CardPrintingFields::text('material'), CardPrintingFields::text('print_quantity')->integer()->minValue(1), CatalogFields::order(),
            Textarea::make('notes')->label(__('printing.notes'))->maxLength(10000), ...CardSourceFields::schema(),
        ]);
    }
}
