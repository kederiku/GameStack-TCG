<?php

namespace App\Filament\Resources\Cards\Schemas;

use App\Filament\Support\Cards\CardAbilityFields;
use App\Filament\Support\Cards\CardProfileFields;
use App\Filament\Support\Cards\CardSourceFields;
use App\Filament\Support\Catalog\CatalogFields;
use App\Filament\Support\Catalog\TranslationFields;
use App\Models\Card;
use App\Models\CardAbility;
use App\Models\CardPart;
use App\Models\Game;
use App\Support\Cards\CardProfile;
use App\Support\Cards\CardProfileRegistry;
use Closure;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

final class CardForm
{
    public static function configure(Schema $schema): Schema
    {
        return CatalogFields::layout($schema, [
            CatalogFields::game()->live(),
            CatalogFields::language('reference_language_id', __('catalog.cards.reference_language')),
            CatalogFields::name(__('admin.translation.reference_name')),
            CatalogFields::description('reference_description'),
            ...TranslationFields::schema(Card::class),
            Repeater::make('parts')->label(__('catalog.cards.parts'))->default([['key' => 'main', 'role' => 'main']])
                ->schema(fn (Get $get): array => self::partFields(self::profile($get('game_id')), inReference: true))
                ->visible(fn (Get $get): bool => CatalogFields::positiveId($get('game_id')) !== null)
                ->hiddenOn('edit')->columnSpanFull()->minItems(1)->maxItems(20)->collapsible()
                ->itemLabel(fn (array $state): string => $state['name'] ?? __('catalog.cards.default_part'))
                ->mutateDehydratedStateUsing(fn (?array $state): array => $state ?? [])
                ->reorderableWithButtons()->addActionLabel(__('catalog.cards.add_part')),
        ], [CatalogFields::visibility()->default(false)], advanced: [
            CatalogFields::key(),
            CatalogFields::order(),
            DatePicker::make('verified_on')->label(__('catalog.cards.verified_on')),
            Repeater::make('external_references')->label(__('catalog.public-cards.external-references'))->defaultItems(0)->maxItems(100)
                ->schema([
                    TextInput::make('kind')->label(__('printing.reference_kind'))->required()->maxLength(255),
                    TextInput::make('identifier')->label(__('printing.reference_identifier'))->required()->maxLength(255),
                    TextInput::make('url')->label(__('admin.labels.source-url'))->url()->rules(['nullable', 'url:http,https'])->maxLength(2048)
                        ->saved(fn (?string $state): bool => filled($state)),
                ])->columnSpanFull()->columns(2)->collapsible()
                ->mutateDehydratedStateUsing(fn (Repeater $component, ?array $state): array => $component->dehydrateItems($state)),
            ...CardSourceFields::schema(),
        ]);
    }

    /**
     * @param  (Closure(Get): ?CardAbility)|null  $ability
     * @return list<Component>
     */
    public static function partFields(CardProfile $profile, bool $inReference = false, ?Closure $ability = null): array
    {
        $name = CatalogFields::name(__('catalog.cards.part_name'));
        if ($inReference) {
            $name->required(false)->placeholder(__('catalog.cards.use_reference_name'));
        }

        return [
            Hidden::make('lock_version'),
            Group::make([
                $name,
                TextInput::make('subtitle')->label(__('catalog.cards.subtitle'))->maxLength(255),
            ])->columns(['default' => 1, 'md' => 2]),
            Section::make(__('catalog.cards.characteristics'))->schema(CardProfileFields::schema($profile, 'characteristics')),
            ...CardAbilityFields::schema($profile, $ability),
            Section::make(__('admin.labels.advanced-options'))->collapsed()->schema([
                CatalogFields::key(),
                TextInput::make('role')->label(__('catalog.cards.role'))->default('main')->required()->maxLength(255),
                ...($inReference ? [] : [CatalogFields::order()]),
                Textarea::make('reference_flavor_text')->label(__('catalog.cards.reference_flavor_text'))->rows(4)->columnSpanFull(),
                ...TranslationFields::schema(CardPart::class, $inReference ? static fn (): null => null : null),
            ])->columns(['default' => 1, 'md' => 2]),
        ];
    }

    public static function profile(mixed $gameId): CardProfile
    {
        $registry = app(CardProfileRegistry::class);
        $id = CatalogFields::positiveId($gameId);
        $game = $id === null ? null : Game::query()->find($id);

        return $game === null ? $registry->get(CardProfileRegistry::GENERIC) : $registry->forGame($game);
    }
}
