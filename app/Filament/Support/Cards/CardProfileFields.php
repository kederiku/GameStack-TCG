<?php

namespace App\Filament\Support\Cards;

use App\Support\Cards\CardProfile;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Group;

final class CardProfileFields
{
    /** @return list<Component> */
    public static function schema(CardProfile $profile, string $statePath): array
    {
        $fields = [];
        foreach ($profile->fields as $field) {
            $name = $field['key'];
            $label = __($field['label_key']);
            $fields[] = self::field($field['kind'], $name, $label);
        }

        return [Group::make($fields)->statePath($statePath)->columns(['default' => 1, 'md' => 2])->columnSpanFull()];
    }

    public static function field(string $kind, string $name, string $label): Component
    {
        return match ($kind) {
            'cost' => CardAbilityFields::cost($name, $label),
            'terms' => self::list($name, $label)->simple(TextInput::make('value')->label($label)->maxLength(255)->required()),
            'measures' => self::list($name, $label)->schema([
                TextInput::make('type')->label(__('admin.labels.type'))->maxLength(255)->required(),
                TextInput::make('value')->label(__('catalog.cards.value'))->maxLength(64)->required(),
            ]),
            'properties' => self::list($name, $label)->schema([
                TextInput::make('label')->label(__('catalog.cards.property'))->maxLength(255)->required(),
                TextInput::make('value')->label(__('catalog.cards.value'))->maxLength(255)->required(),
                TextInput::make('unit')->label(__('catalog.cards.unit'))->maxLength(64),
            ])->mutateDehydratedStateUsing(fn (Repeater $component, ?array $state): array => array_map(
                fn (array $item): array => array_filter($item, fn (mixed $value): bool => $value !== null && $value !== ''),
                $component->dehydrateItems($state),
            )),
            'integer' => TextInput::make($name)->label($label)->integer()
                ->dehydrateStateUsing(fn (mixed $state): ?int => filled($state) ? (int) $state : null),
            'decimal' => TextInput::make($name)->label($label)->inputMode('decimal')->maxLength(64)
                ->dehydrateStateUsing(fn (mixed $state): ?string => filled($state) ? (string) $state : null),
            'boolean' => Select::make($name)->label($label)->native(false)
                ->placeholder(__('catalog.cards.unknown'))->options([1 => __('catalog.cards.yes'), 0 => __('catalog.cards.no')])
                ->formatStateUsing(fn (mixed $state): ?int => $state === null ? null : (int) $state)
                ->dehydrateStateUsing(fn (mixed $state): ?bool => filled($state) ? (bool) $state : null),
            'text', 'symbol' => TextInput::make($name)->label($label)->maxLength($kind === 'symbol' ? 64 : 255),
            default => throw new \LogicException("Unknown card field kind [$kind]."),
        };
    }

    private static function list(string $name, string $label): Repeater
    {
        return Repeater::make($name)->label($label)->defaultItems(0)->maxItems(100)
            ->columns(['default' => 1, 'md' => 3])->columnSpanFull();
    }
}
