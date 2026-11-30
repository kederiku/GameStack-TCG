<?php

namespace App\Actions\Cards;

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
     * @param  array<string,mixed>  $input
     */
    public static function lock(Connection $connection, Closure $read, array $input): void
    {
        $records = $read();
        $codes = self::inputCodes($connection, $input);
        foreach ($records as $record) {
            if ($record instanceof CardRecord) {
                $codes = [...$codes, ...ContentLanguageUsage::cardCodes($record)];
                foreach (TranslationPatch::attributes($record) as $field) {
                    $codes = [...$codes, ...array_keys(TranslationPatch::decode($record->getRawOriginal($field) ?? '{}', $field))];
                }
            }
        }
        ContentLanguageUsage::lock($codes, $connection);
        CardWriteLocks::acquireMany($connection, $records);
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

    /** @param array<array-key,mixed> $input
     * @return list<string>
     */
    private static function inputCodes(Connection $connection, array $input): array
    {
        $codes = [];
        foreach ($input as $key => $value) {
            if (in_array($key, ['language_id', 'reference_language_id'], true) && filter_var($value, FILTER_VALIDATE_INT)) {
                $code = $connection->table('languages')->where('id', $value)->value('code');
                if (is_string($code)) {
                    $codes[] = $code;
                }
            } elseif (in_array($key, ['description', 'display_name', 'flavor_text', 'text'], true) && is_array($value) && ! array_is_list($value)) {
                $codes = [...$codes, ...array_keys(TranslationPatch::decode($value, $key))];
            } elseif (is_array($value) || is_object($value)) {
                $codes = [...$codes, ...self::inputCodes($connection, (array) $value)];
            }
        }

        return $codes;
    }
}
