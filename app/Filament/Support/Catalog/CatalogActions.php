<?php

namespace App\Filament\Support\Catalog;

use App\Actions\Catalog\SaveCatalogRecord;
use App\Models\CardRecord;
use App\Models\CatalogRecord;
use App\Models\Game;
use Closure;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Notifications\Notification;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Throwable;

class CatalogActions
{
    /** @template T of CatalogRecord
     * @param  T  $record
     * @param  array<string, mixed>  $data
     * @param  array<string, string>  $errorFields
     * @return T
     */
    public static function save(CatalogRecord $record, array $data, string $statePath, array $errorFields = []): CatalogRecord
    {
        if ($record->exists) {
            Gate::authorize('update', $record);
        } else {
            Gate::authorize('create', $record::class);
        }

        /** @var T $saved The catalogue and translation services save the given model type. */
        $saved = self::withFieldErrors($statePath, static fn (): CatalogRecord => TranslationFields::save($record, $data, app(SaveCatalogRecord::class)->handle(...)), $errorFields);

        if (! $record->exists) {
            return $saved;
        }

        $record->setRawAttributes($saved->getAttributes(), sync: true);
        $record->unsetRelations();

        return $record;
    }

    /** @template T
     * @param  Closure(): T  $handle
     * @param  array<string, string>  $errorFields
     * @return T
     */
    public static function withFieldErrors(string $statePath, Closure $handle, array $errorFields = []): mixed
    {
        try {
            return $handle();
        } catch (ValidationException $exception) {
            $messages = [];
            foreach ($exception->errors() as $field => $errors) {
                $messages[ltrim($statePath.'.'.($errorFields[$field] ?? $field), '.')] = $errors;
            }

            throw ValidationException::withMessages($messages);
        }
    }

    /** @param (Closure(CardRecord): int)|null $expectedVersion */
    public static function delete(?Closure $expectedVersion = null): DeleteAction
    {
        return DeleteAction::make()
            ->label(__('admin.labels.delete'))
            ->color('gray')
            ->outlined()
            ->modalHeading(__('admin.labels.delete-this-record'))
            ->modalSubmitActionLabel(__('admin.labels.delete'))
            ->modalCancelActionLabel(__('admin.labels.cancel'))
            ->successNotificationTitle(__('admin.labels.record-deleted'))
            ->using(static function (CatalogRecord|Game $record) use ($expectedVersion): ?bool {
                Gate::authorize('delete', $record);

                try {
                    return $record instanceof CardRecord && $expectedVersion !== null
                        ? $record->delete($expectedVersion($record))
                        : $record->delete();
                } catch (Throwable $exception) {
                    if (! $exception instanceof ValidationException) {
                        throw $exception;
                    }

                    Notification::make()->danger()->title($exception->getMessage())->send();

                    return false;
                }
            });
    }

    public static function deleteBulk(): DeleteBulkAction
    {
        return DeleteBulkAction::make()
            ->label(__('admin.labels.delete-selection'))
            ->modalHeading(__('admin.records.delete_selection_confirm'))
            ->modalSubmitActionLabel(__('admin.labels.delete'))
            ->modalCancelActionLabel(__('admin.labels.cancel'))
            ->successNotificationTitle(__('admin.labels.selection-deleted'))
            ->failureNotificationTitle(__('admin.records.partial_delete_failure'))
            ->authorizeIndividualRecords('delete')
            ->using(static function (DeleteBulkAction $action, Collection $records): void {
                Gate::authorize('deleteAny', $action->getModel());

                $reported = false;
                foreach ($records as $record) {
                    try {
                        $record->delete() || $action->reportBulkProcessingFailure();
                    } catch (ValidationException $exception) {
                        $message = $exception->getMessage();
                        $action->reportBulkProcessingFailure($message, $message);
                    } catch (Throwable $exception) {
                        $action->reportBulkProcessingFailure();

                        if (! $reported) {
                            report($exception);
                            $reported = true;
                        }
                    }
                }
            });
    }
}
