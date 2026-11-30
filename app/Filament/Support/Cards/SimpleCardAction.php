<?php

namespace App\Filament\Support\Cards;

use App\Actions\Cards\CreateSimpleCard;
use App\Filament\Resources\CardPrintings\CardPrintingResource;
use App\Filament\Resources\Cards\Schemas\CardForm;
use App\Filament\Support\Catalog\CatalogActions;
use App\Filament\Support\Catalog\CatalogFields;
use App\Filament\Support\Catalog\CatalogLabels;
use App\Models\Card;
use App\Models\CardPrinting;
use App\Models\ExpansionEdition;
use App\Models\Game;
use App\Support\Catalog\CatalogRules;
use Filament\Actions\Action;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Gate;

final class SimpleCardAction
{
    public static function make(?ExpansionEdition $edition = null): Action
    {
        $game = fn (Get $get): mixed => $edition === null ? $get('game_id') : $edition->game_id;

        return Action::make('create-simple-card')->label(__('printing.create_simple'))->schema([
            ...($edition ? [] : [CatalogFields::game()->live(), Select::make('edition_id')->label(__('printing.edition'))->required()->searchable()
                ->options(fn (Get $get): array => CardPrintingFields::names(ExpansionEdition::query()->where('game_id', CatalogFields::positiveId($get('game_id')))))]),
            CatalogFields::name(), CatalogFields::language('reference_language_id', __('catalog.cards.reference_language')),
            CatalogFields::language()->required(false)->label(__('printing.language')),
            CardPrintingFields::text('number'), CardVocabularyFields::termSelect('rarity'),
            CatalogFields::image(__('admin.labels.artwork')),
            Section::make(__('catalog.cards.characteristics'))->collapsed()->schema(fn (Get $get): array => [
                ...CardProfileFields::schema(CardForm::profile($game($get)), 'characteristics'),
                Repeater::make('abilities')->label(__('catalog.cards.abilities'))->defaultItems(0)->maxItems(100)->schema([
                    CatalogFields::enum('kind', __('admin.labels.type'), CatalogLabels::cardBlocks(CardForm::profile($game($get)))),
                    CatalogFields::name()->required(false), Textarea::make('reference_text')->label(__('catalog.cards.reference_text')),
                    CardPrintingFields::text('value'), CardAbilityFields::cost('cost', __('catalog.cards.cost')),
                ])->reorderableWithButtons(),
            ]),
            CatalogFields::key(),
        ])->action(function (Action $action, array $data, Schema $schema) use ($edition): void {
            Gate::authorize('create', CardPrinting::class);
            Gate::authorize('create', Card::class);
            $target = $edition ?? ExpansionEdition::query()->findOrFail((int) $data['edition_id']);
            Gate::authorize('update', $target);
            $game = Game::query()->findOrFail($edition === null ? (int) $data['game_id'] : $edition->game_id);
            $path = $schema->getStatePath();
            $printing = CatalogActions::withFieldErrors($path, fn (): CardPrinting => $game->getConnection()->transaction(
                function () use ($target, $game, $data): CardPrinting {
                    $key = filled($data['key'] ?? null) ? $data['key'] : CatalogRules::proposeKey(new Card, ['game_id' => $game->id, 'name' => $data['name']]);
                    $abilities = [];
                    foreach ($data['abilities'] ?? [] as $index => $ability) {
                        $abilities[] = ['key' => 'ability-'.($index + 1), 'sort_order' => $index] + $ability;
                    }
                    $definition = ['key' => $key, ...Arr::only($data, ['name', 'reference_language_id']), 'abilities' => $abilities,
                        'part' => ['characteristics' => array_filter($data['characteristics'] ?? [], static fn ($v): bool => $v !== null && $v !== '' && $v !== [])]];
                    $attributes = ['key' => $key, 'language_id' => $data['language_id'] ?? null,
                        'trait_ids' => array_filter([$data['rarity_id'] ?? null])];
                    if (filled($data['number'] ?? null)) {
                        $attributes['reference'] = ['type' => 'collector-number', 'value' => $data['number'], 'is_primary' => true];
                    }
                    $row = app(CreateSimpleCard::class)->handle($game, $target, $definition, $attributes);
                    if (isset($data['image'])) {
                        CatalogActions::save($row->images()->make(), ['image' => $data['image']], '');
                    }

                    return $row;
                }
            ), ['trait_ids' => 'rarity_id']);
            $action->redirect(CardPrintingResource::getUrl('edit', ['record' => $printing]));
        });
    }
}
