<?php

namespace App\Filament\Support\Cards;

use App\Filament\Support\Catalog\CatalogActions;
use App\Filament\Support\Catalog\CatalogFields;
use App\Filament\Support\Catalog\CatalogRelationManager;
use App\Filament\Support\Catalog\TranslationFields;
use App\Models\CardImage;
use App\Models\CardPrinting;
use App\Models\CardPrintingState;
use App\Services\CatalogImages;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

abstract class CardImagesRelationManager extends CatalogRelationManager
{
    protected static string $relationship = 'images';

    public static function getTitle(Model $ownerRecord, string $pageClass): string
    {
        return __('printing.images');
    }

    public function form(Schema $schema): Schema
    {
        $owner = $this->getOwnerRecord();
        $surfaces = $owner instanceof CardPrinting ? [
            CardPrintingFields::side($owner->id)->live(),
            Select::make('state_id')->label(__('printing.state'))->options(fn (Get $get): array => CardPrintingState::query()->where('printing_id', $owner->id)->where('side_id', CatalogFields::positiveId($get('side_id')))
                ->orderBy('sort_order')->pluck('key', 'id')->all()),
        ] : [];

        return $schema->components([
            CatalogFields::image(__('admin.labels.artwork'))->required(), ...$surfaces,
            CardPrintingFields::text('role')->required()->default('overview'),
            CatalogFields::enum('kind', __('admin.labels.type'), CardPrintingFields::labels(CardImage::KINDS))->default('provided'),
            CardPrintingFields::text('credit'), CatalogFields::order(),
            ...CardSourceFields::schema(), ...TranslationFields::schema(CardImage::class),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table->emptyStateHeading(__('printing.no_images'))->emptyStateDescription(__('printing.no_images_help'))
            ->recordTitleAttribute('role')->contentGrid(['md' => 2, 'xl' => 3])->columns([Stack::make([
                ImageColumn::make('image')->label(__('admin.labels.artwork'))->disk(fn (): string => CatalogImages::diskName())->visibility('public')->imageHeight(120),
                TextColumn::make('kind')->label(__('admin.labels.type'))->formatStateUsing(fn (string $state): string => __('printing.options.'.$state)),
                TextColumn::make('credit')->label(__('printing.credit')),
            ])])->headerActions([$this->createCatalogAction(__('admin.translation.add_image'), $this->getOwnerRecord() instanceof CardPrinting ? 'printing_id' : 'assembly_id')])
            ->recordActions([$this->editCatalogAction(), CatalogActions::delete()]);
    }
}
