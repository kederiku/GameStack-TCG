<?php

namespace App\Models;

use App\Actions\Catalog\SaveCatalogRecord;
use App\Support\Cards\CardSourceRules;
use App\Support\Catalog\CatalogRules;
use App\Support\Localization\ContentLanguageUsage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;
use Illuminate\Validation\ValidationException;

/**
 * @property int $id
 */
abstract class CatalogRecord extends Model
{
    /** @param array<string, mixed> $options */
    public function save(array $options = []): bool
    {
        return $this->savePendingAttributes($options);
    }

    /** @param array<string, mixed> $options
     * @param  list<string>  $submittedFields  Fields whose explicit presence matters even if their value is unchanged.
     */
    protected function savePendingAttributes(array $options, array $submittedFields = []): bool
    {
        $original = $this->getRawOriginal();
        // Compare raw inputs before validation, especially dates that may not parse.
        $pending = array_filter(
            $this->getAttributes(),
            fn (mixed $value, string $field): bool => in_array($field, $submittedFields, true) || ! array_key_exists($field, $original) || $original[$field] !== $value,
            ARRAY_FILTER_USE_BOTH,
        );

        return app(SaveCatalogRecord::class)->persist(
            $this,
            fn () => $this->setRawAttributes(array_replace($this->getAttributes(), $pending)),
            fn () => parent::save($options),
            $pending,
        );
    }

    /**
     * @param  array<string, mixed>  $data
     *
     * @internal Called by SaveCatalogRecord.
     */
    public function saveCatalogAttributes(array $data): bool
    {
        return app(SaveCatalogRecord::class)->persist(
            $this,
            fn () => $this->fill($data),
            fn () => parent::save(),
            $data,
            acceptImageUpload: true,
        );
    }

    public function delete(): ?bool
    {
        if (! $this->exists) {
            return parent::delete();
        }

        try {
            return $this->getConnection()->transaction(function (): ?bool {
                $current = $this->newQuery()->lockForUpdate()->find($this->id);

                if ($current === null) {
                    return null;
                }

                $this->setRawAttributes($current->getAttributes(), sync: true);
                $this->unsetRelations();

                if ($this instanceof Language) {
                    ContentLanguageUsage::assertDeletable($this);
                }

                if ($this instanceof Market && CardSourceRules::usesScope($this->getConnection(), 'market_id', $this->id)) {
                    throw ValidationException::withMessages(['record' => __('validation.catalog.market_in_use')]);
                }

                return parent::delete();
            });
        } catch (QueryException $exception) {
            CatalogRules::rejectRestrictedDelete($exception, $this);
        }
    }

    public function isEffectivelyVisible(): bool
    {
        return true;
    }
}
