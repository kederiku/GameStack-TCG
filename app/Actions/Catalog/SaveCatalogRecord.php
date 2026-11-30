<?php

namespace App\Actions\Catalog;

use App\Models\CardImage;
use App\Models\CardPrintingLanguage;
use App\Models\CardPrintingPart;
use App\Models\CardRecord;
use App\Models\CatalogRecord;
use App\Models\Expansion;
use App\Models\ExpansionEdition;
use App\Models\ExpansionRelease;
use App\Models\Language;
use App\Models\SeriesImage;
use App\Services\CatalogImages;
use App\Support\Cards\CardPublicationRules;
use App\Support\Cards\CardRecordRules;
use App\Support\Cards\CardWriteLocks;
use App\Support\Catalog\CatalogRules;
use App\Support\Localization\ContentLanguageUsage;
use App\Support\Localization\TranslationPatch;
use Closure;
use Illuminate\Database\QueryException;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class SaveCatalogRecord
{
    public function __construct(private readonly CatalogImages $images) {}

    /**
     * @template T of CatalogRecord
     *
     * @param  T  $record
     * @param  array<string, mixed>  $data
     * @return T
     */
    public function handle(CatalogRecord $record, array $data): CatalogRecord
    {
        $record = clone $record;

        if (! $record->saveCatalogAttributes($data)) {
            throw new RuntimeException(__('validation.catalog.save_cancelled'));
        }

        return $record;
    }

    /**
     * Writes from the action and from Eloquent share the same transaction.
     *
     * @param  Closure(): mixed  $apply
     * @param  Closure(): bool  $write
     * @param  array<string, mixed>  $changes
     *
     * @internal Called by CatalogRecord.
     */
    public function persist(CatalogRecord $record, Closure $apply, Closure $write, array $changes, bool $acceptImageUpload = false): bool
    {
        $current = null;
        $proposal = clone $record;
        if ($acceptImageUpload) {
            $proposal->fill($changes);
        }
        $operations = TranslationPatch::forRecord($record, $proposal->getAttributes());
        $codes = array_column($operations, 'locale');
        $languageId = $proposal->getAttributes()['language_id'] ?? $proposal->getAttributes()['default_language_id'] ?? null;
        if ($proposal instanceof CardRecord) {
            $codes = [...$codes, ...ContentLanguageUsage::cardCodes($proposal)];
            $languageId = null;
        } elseif ($record instanceof ExpansionRelease) {
            $languageId = ExpansionEdition::on($record->getConnectionName())->whereKey($proposal->getAttribute('edition_id'))->value('language_id');
        }
        if ($languageId !== null) {
            $code = Language::on($record->getConnectionName())->whereKey($languageId)->value('code');
            if (is_string($code)) {
                $codes[] = $code;
            }
        }

        $wasExisting = $record->exists;
        $before = $record->getAttributes();
        $original = $record->getRawOriginal();
        $expectedVersion = array_key_exists('lock_version', $changes) ? $changes['lock_version'] : $record->getRawOriginal('lock_version');

        try {
            return $record->getConnection()->transaction(function () use ($record, $proposal, $apply, $write, $changes, $acceptImageUpload, $operations, $codes, $expectedVersion, &$current): bool {
                ContentLanguageUsage::lock($codes, $record->getConnection());
                // A move between series updates an FK; lock both parents before locking the expansion.
                if ($proposal instanceof CardRecord || ($proposal instanceof Expansion && $proposal->exists && array_key_exists('series_id', $changes))) {
                    CardWriteLocks::acquire($proposal, $changes);
                }
                $printing = CardRecordRules::lockedPrintingLanguageOwner($proposal);
                // Take the edition lock before the release lock, in that order for every release write.
                // An edition write locks the same edition before checking its published releases.
                $edition = $record instanceof ExpansionRelease ? $this->lockEdition($record, $changes) : null;

                if ($record->exists) {
                    $query = $record->newQuery()->lockForUpdate();
                    if ($record instanceof CardPrintingLanguage || $record instanceof CardPrintingPart) {
                        $query->where('printing_id', $printing?->id);
                    }
                    $current = $query->findOrFail((int) $record->getRawOriginal('id'));
                    $record->setRawAttributes($current->getAttributes(), sync: true);
                    $record->unsetRelations();
                }

                $apply();
                if ($record instanceof CardImage && array_key_exists('state_id', $changes)
                    && ! array_key_exists('side_id', $changes) && filled($record->state_id)) {
                    // A state-only patch derives its side from the submitted state.
                    $record->side_id = null;
                }
                $attributes = $record->getAttributes();
                foreach (TranslationPatch::attributes($record) as $attribute) {
                    $attributes[$attribute] = $current?->getRawOriginal($attribute) ?? '{}';
                }
                $record->setRawAttributes($attributes);
                TranslationPatch::apply($record, $operations);
                if ($record instanceof CardRecord) {
                    CardRecordRules::applyVersion($record, $expectedVersion);
                }
                CatalogRules::validate($record);
                $uploaded = $this->saveImage($record, $current, $changes, $acceptImageUpload);

                if (! $write()) {
                    if ($uploaded) {
                        throw new RuntimeException(__('validation.catalog.save_cancelled'));
                    }

                    return false;
                }

                if ($record instanceof CardRecord) {
                    CardPublicationRules::assertAffectedBy($record);
                }
                if ($record instanceof ExpansionRelease && $record->status === 'released'
                    && $edition !== null && $edition->status !== 'released'
                    && ! $edition->update(['status' => 'released'])) {
                    throw new RuntimeException(__('validation.catalog.publish_cancelled'));
                }

                return true;
            });
        } catch (ValidationException|QueryException $exception) {
            if (! $wasExisting) {
                $record->exists = false;
                $record->wasRecentlyCreated = false;
                // Eloquent synced the uncommitted insert before the publication check rejected it.
                $record->setRawAttributes($original, sync: true)->syncChanges();
                $record->setRawAttributes($before);
            } elseif ($current instanceof CatalogRecord) {
                $record->setRawAttributes($current->getAttributes(), sync: true);
            }

            if ($exception instanceof UniqueConstraintViolationException) {
                CatalogRules::rejectDuplicate($record, $exception);
            }

            throw $exception;
        }
    }

    /** @param array<string, mixed> $changes */
    private function saveImage(CatalogRecord $record, ?CatalogRecord $current, array $changes, bool $acceptImageUpload): bool
    {
        $attributes = $record->getAttributes();

        if (! $record instanceof CardImage && ! array_key_exists('image', $changes) && ! array_key_exists('image', $attributes)) {
            return false;
        }

        if (! $record instanceof SeriesImage && ! $record instanceof ExpansionEdition && ! $record instanceof CardImage) {
            throw ValidationException::withMessages(['image' => __('validation.images.unsupported_record')]);
        }

        $image = $attributes['image'] ?? null;
        if ($image === null && $record instanceof CardImage) {
            throw ValidationException::withMessages(['image' => __('validation.cards.image_required')]);
        }

        if ($acceptImageUpload && $image instanceof UploadedFile && ($changes['image'] ?? null) === $image) {
            $name = match (true) {
                $record instanceof SeriesImage => $record->series->getTranslations('display_name')[CatalogRules::languageCode($record->language->code)] ?? $record->series->name,
                $record instanceof CardImage => ($record->printing_id !== null ? $record->printing()->firstOrFail() : $record->assembly()->firstOrFail())->name,
                default => $record->name,
            };
            $record->image = $this->images->store($image, $name, $record->getConnection());

            return true;
        }

        if ($image !== null && $image !== $current?->getRawOriginal('image')) {
            throw ValidationException::withMessages(['image' => __('validation.images.stale_record')]);
        }

        return false;
    }

    /** @param array<string, mixed> $changes */
    private function lockEdition(ExpansionRelease $release, array $changes): ?ExpansionEdition
    {
        $editionId = $release->exists
            ? $release->getRawOriginal('edition_id')
            : ($changes['edition_id'] ?? $release->getAttributes()['edition_id'] ?? null);

        if ((! is_int($editionId) && ! is_string($editionId))
            || filter_var($editionId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) === false) {
            return null;
        }

        return ExpansionEdition::on($release->getConnectionName())->lockForUpdate()->find($editionId);
    }
}
