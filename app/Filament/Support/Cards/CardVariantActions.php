<?php

namespace App\Filament\Support\Cards;

use App\Actions\Cards\CopyCardVariant;
use App\Actions\Cards\CopyMechanicalVariant;
use App\Filament\Resources\CardPrintings\CardPrintingResource;
use App\Filament\Support\Catalog\CatalogActions;
use App\Filament\Support\Catalog\CatalogFields;
use App\Models\Card;
use App\Models\CardPrinting;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Gate;

final class CardVariantActions
{
    public static function make(bool $mechanical): Action
    {
        return Action::make($mechanical ? 'create-mechanical-variant' : 'add-variant')->label(__('printing.'.($mechanical ? 'mechanical' : 'variant')))
            ->modalDescription(__('printing.'.($mechanical ? 'mechanical_help' : 'variant_help')))
            ->fillForm(fn (CardPrinting $record): array => ['name' => $record->name, 'notes' => $record->notes, 'sources' => []])
            ->schema([
                CatalogFields::name(), CardPrintingFields::text('key')->required(),
                ...($mechanical ? [Select::make('reference_id')->label(__('printing.reference'))->required()->searchable()
                    ->options(fn (CardPrinting $record): array => CardPrintingFields::names(Card::query()->whereHas('parts',
                        fn ($q) => $q->whereIn('id', $record->placements()->select('card_part_id')))))] : []),
                Textarea::make('notes')->label(__('printing.notes')), ...CardSourceFields::schema(),
            ])->action(function (Action $action, CardPrinting $record, array $data, Schema $schema) use ($mechanical): void {
                Gate::authorize('update', $record);
                Gate::authorize('create', CardPrinting::class);
                $printing = Arr::only($data, ['name', 'key', 'notes', 'sources']);
                $copy = CatalogActions::withFieldErrors($schema->getStatePath(), function () use ($mechanical, $record, $printing, $data): CardPrinting {
                    if (! $mechanical) {
                        return app(CopyCardVariant::class)->handle($record, $printing);
                    }
                    Gate::authorize('create', Card::class);
                    $reference = Card::query()->findOrFail((int) $data['reference_id']);

                    return app(CopyMechanicalVariant::class)->handle($record, $reference, [
                        ...Arr::only($data, ['key', 'name']), 'family_sources' => $data['sources'],
                    ], $printing);
                }, ['reference' => 'reference_id']);
                $action->redirect(CardPrintingResource::getUrl('edit', ['record' => $copy]));
            });
    }
}
