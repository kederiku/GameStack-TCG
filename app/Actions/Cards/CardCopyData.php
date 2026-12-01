<?php

namespace App\Actions\Cards;

use App\Models\CardAbility;
use App\Models\CardPart;
use App\Models\CardRecord;
use App\Models\CatalogRecord;
use App\Models\Game;
use App\Support\Cards\CardWriteLocks;
use App\Support\Localization\ContentLanguageUsage;
use App\Support\Localization\TranslationPatch;
use Closure;
use Illuminate\Database\Connection;
use Illuminate\Support\Arr;
use Illuminate\Validation\ValidationException;

/** Shared transaction preflight for multi-record actions. */
final class CardCopyData
{
    /**
     * Build a new model from fillable raw attributes so JSON objects and empty lists retain their shapes.
     *
     * @template T of CardRecord
     *
     * @param  T  $source
     * @param  array<string,mixed>  $overrides
     * @return T
     */
    public static function copy(CardRecord $source, array $overrides): CardRecord
    {
        $copy = $source->newInstance();
        $copy->setRawAttributes(array_replace($copy->getAttributes(), Arr::only($source->getAttributes(), array_diff($source->getFillable(), ['lock_version']))));
        $copy->fill($overrides);

        return self::save($copy);
    }

    /** @template T of CardRecord
     * @param  T  $record
     * @return T
     */
    public static function save(CardRecord $record): CardRecord
    {
        if (! $record->save()) {
            throw new \RuntimeException(__('validation.catalog.save_cancelled'));
        }

        return $record;
    }

    /**
     * Lock every language a nested save will use before its game and owners. A changed source
     * during discovery must be read again, since the new graph may require a different lock set.
     *
     * @param  Closure():list<CardRecord|Game|CatalogRecord>  $read
     * @param  list<CardRecord>  $proposals
     * @param  list<string>  $translationLocales  Locales of separate translation patches, including removals.
     */
    public static function lock(Connection $connection, Closure $read, array $proposals, array $translationLocales = []): void
    {
        $records = $read();
        $codes = $translationLocales;
        foreach ($proposals as $proposal) {
            $proposal->setConnection($connection->getName());
        }
        foreach ([...$records, ...$proposals] as $record) {
            if ($record instanceof CardRecord) {
                $codes = [...$codes, ...ContentLanguageUsage::cardCodes($record)];
                // A copied row becomes a new model: every submitted translation becomes an insert patch.
                $patches = TranslationPatch::forRecord($record->newInstance(), $record->getAttributes());
                $codes = [...$codes, ...array_column($patches, 'locale')];
            }
        }
        ContentLanguageUsage::lock($codes, $connection);
        CardWriteLocks::acquireMany($connection, [...$records, ...$proposals]);
        if (self::attributes($read()) !== self::attributes($records)) {
            throw ValidationException::withMessages(['record' => __('catalog.cards.graph_changed')]);
        }
    }

    /** @param list<CatalogRecord|Game> $records
     * @return array<string,array<string,mixed>>
     */
    private static function attributes(array $records): array
    {
        $attributes = [];
        foreach ($records as $record) {
            $attributes[$record->getTable().'/'.$record->getKey()] = $record->getAttributes();
        }
        ksort($attributes);

        return $attributes;
    }

    /**
     * @param  array<string,mixed>  $part
     * @param  list<array<string,mixed>>  $abilities
     * @return list<CardRecord>
     */
    public static function partInputs(array $part, array $abilities): array
    {
        $records = [new CardPart(Arr::except($part, 'abilities'))];
        foreach ($abilities as $ability) {
            $records[] = new CardAbility($ability);
        }

        return $records;
    }
}
