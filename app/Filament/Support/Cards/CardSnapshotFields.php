<?php

namespace App\Filament\Support\Cards;

use App\Filament\Support\Catalog\CatalogFields;
use App\Filament\Support\Catalog\CatalogLabels;
use App\Support\Cards\CardProfile;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;

final class CardSnapshotFields
{
    /** @return list<Component> */
    public static function schema(CardProfile $profile, string $statePath): array
    {
        $fields = [];
        foreach (['name' => 'text', 'subtitle' => 'text', 'types' => 'text', 'flavor_text' => 'long-text', ...array_diff_key(array_column($profile->fields, 'kind', 'key'), ['types' => true])] as $key => $kind) {
            $label = isset($profile->fields[$key]) ? __($profile->fields[$key]['label_key']) : __('printing.'.$key);
            $fields[] = self::observation($key, $label, self::value($kind, $label), optional: true);
        }
        $blocks = Repeater::make('value')->label(__('printing.blocks'))->defaultItems(0)->maxItems(100)->schema([
            CatalogFields::enum('kind', __('admin.labels.type'), CatalogLabels::cardBlocks($profile)),
            ...array_map(static fn (string $key, string $kind): Group => self::observation($key, __('printing.'.$key), self::value($kind, __('printing.'.$key))),
                ['title', 'text', 'cost', 'value'], ['text', 'long-text', 'cost', 'symbol']),
        ])->reorderableWithButtons()->collapsible();

        return [Section::make(__('printing.snapshot'))->description(__('printing.snapshot_help'))->statePath($statePath)->collapsed()->schema([
            self::observation('blocks', __('printing.blocks'), $blocks),
            Group::make($fields)->statePath('fields')->columns(['md' => 2]),
        ])];
    }

    private static function value(string $kind, string $label): Component
    {
        if (in_array($kind, ['text', 'terms', 'long-text'], true)) {
            return Repeater::make('value')->label($label)->defaultItems(0)->minItems(1)->maxItems(100)->schema([
                CatalogFields::language()->required(false)->dehydrateStateUsing(fn (mixed $state): ?int => CatalogFields::positiveId($state)),
                Textarea::make('text')->label(__('printing.text'))->required()->maxLength($kind === 'long-text' ? 10000 : 255),
            ]);
        }

        return CardProfileFields::field($kind, 'value', $label);
    }

    private static function observation(string $path, string $label, Component $value, bool $optional = false): Group
    {
        return Group::make([
            Select::make('status')->label($label)->native(false)->live()->options(CardPrintingFields::labels(['known', 'absent', 'unknown']))
                ->default($optional ? null : 'unknown')->required(! $optional),
            $value->visible(fn (Get $get): bool => $get('status') === 'known'),
        ])->statePath($path);
    }

    /** @param array<string,mixed> $snapshot
     * @return array<string,mixed>
     */
    public static function observationData(array $snapshot): array
    {
        return ['version' => 1, 'fields' => array_filter($snapshot['fields'] ?? [], static fn (array $field): bool => filled($field['status'] ?? null)),
            'blocks' => $snapshot['blocks'] ?? ['status' => 'unknown']];
    }
}
