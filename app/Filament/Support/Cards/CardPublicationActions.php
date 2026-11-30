<?php

namespace App\Filament\Support\Cards;

use App\Filament\Support\Catalog\CatalogActions;
use App\Models\CardAssembly;
use App\Models\CardPrinting;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Illuminate\Validation\ValidationException;

final class CardPublicationActions
{
    /** @return list<Action> */
    public static function actions(): array
    {
        return array_map(static fn (bool $visible): Action => Action::make($visible ? 'publish' : 'hide')
            ->label(__('printing.'.($visible ? 'publish' : 'hide')))->requiresConfirmation()
            ->visible(fn (CardAssembly|CardPrinting $record): bool => $record->is_visible !== $visible)
            ->action(static function (CardAssembly|CardPrinting $record) use ($visible): void {
                try {
                    CatalogActions::save($record, ['is_visible' => $visible], 'data');
                } catch (ValidationException $exception) {
                    Notification::make()->danger()->title($exception->getMessage())->send();
                    throw $exception;
                }
                Notification::make()->success()->title(__('admin.labels.record-saved'))->send();
            }), [true, false]);
    }
}
