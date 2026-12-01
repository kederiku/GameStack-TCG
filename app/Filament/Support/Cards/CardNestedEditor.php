<?php

namespace App\Filament\Support\Cards;

use App\Actions\Cards\CardCopyData;
use App\Filament\Support\Catalog\CatalogActions;
use App\Filament\Support\Catalog\CatalogFields;
use App\Filament\Support\Catalog\TranslationFields;
use App\Models\CardCatalogEntry;
use App\Models\CardDistribution;
use App\Models\CardPrinting;
use App\Models\CardPrintingPart;
use App\Models\CardPrintingSide;
use App\Models\CardPrintingState;
use App\Models\CardRecord;
use App\Support\Catalog\CatalogRules;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

/** Atomic editors for the language, surface and distribution repeaters. */
final class CardNestedEditor
{
    /** @return HasMany<covariant CardRecord, covariant CardRecord>|null */
    private static function children(CardRecord $row): ?HasMany
    {
        return match (true) {
            $row instanceof CardPrinting => $row->languages(),
            $row instanceof CardPrintingSide => $row->states(),
            $row instanceof CardPrintingState => $row->placements(),
            $row instanceof CardCatalogEntry => $row->distributions(),
            default => null,
        };
    }

    private static function collection(CardRecord $row): ?string
    {
        return match (true) {
            $row instanceof CardPrinting => 'languages',
            $row instanceof CardPrintingSide => 'states',
            $row instanceof CardPrintingState => 'placements',
            $row instanceof CardCatalogEntry => 'distributions',
            default => null,
        };
    }

    /** State captured at mount, including IDs and versions of children removed by the user.
     * @return array<string,mixed>
     */
    public static function baseline(CardRecord $row): array
    {
        $data = Arr::only($row->attributesToArray(), [...$row->getFillable(), 'id']);
        $children = self::children($row);
        if ($children !== null) {
            $data[self::collection($row)] = $children->orderBy('id')->get()->map(self::baseline(...))->all();
        }

        return $data;
    }

    /** @template T of CardRecord
     * @param  T  $row
     * @param  array<string,mixed>  $data
     * @param  array<string,mixed>  $baseline
     * @return T
     */
    public static function save(CardRecord $row, array $data, array $baseline, string $path): CardRecord
    {
        Gate::authorize($row->exists ? 'update' : 'create', $row->exists ? $row : $row::class);
        if ($row->exists && $row->id !== ($baseline['id'] ?? null)) {
            self::conflict($path);
        }

        return $row->getConnection()->transaction(function () use ($row, $data, $baseline, $path): CardRecord {
            $proposals = $locales = [];
            self::proposals($row, $data, $proposals, $locales);
            $read = static fn (): array => $row->exists ? self::read($row->newQuery()->findOrFail($row->id)) : [];
            CatalogActions::withFieldErrors($path, fn () => CardCopyData::lock($row->getConnection(), $read, $proposals, $locales));
            $current = $row->exists ? $row->newQuery()->findOrFail($row->id) : clone $row;
            self::write($current, $data, $baseline, $path);

            return $current;
        });
    }

    /** @return list<CardRecord> */
    private static function read(CardRecord $row): array
    {
        $records = [$row];
        foreach (self::children($row)?->get() ?? [] as $child) {
            array_push($records, ...self::read($child));
        }

        return $records;
    }

    /** @param array<string,mixed> $data
     * @param  list<CardRecord>  $proposals
     * @param  list<string>  $locales
     */
    private static function proposals(CardRecord $row, array $data, array &$proposals, array &$locales): void
    {
        $data = self::normalize($row, $data);
        $proposals[] = $row->newInstance([...Arr::only($row->attributesToArray(), $row->getFillable()), ...Arr::only($data, $row->getFillable())]);
        if (($locale = TranslationFields::patchLocale($row, $data)) !== null) {
            $locales[] = $locale;
        }
        $children = self::children($row);
        if ($children !== null) {
            foreach ($data[self::collection($row)] ?? [] as $child) {
                self::proposals($children->make(), $child, $proposals, $locales);
            }
        }
    }

    /** @param array<string,mixed> $data
     * @param  array<string,mixed>  $before
     */
    private static function write(CardRecord $row, array $data, array $before, string $path): void
    {
        $collection = self::collection($row);
        $items = $collection === null ? [] : Arr::pull($data, $collection, []);
        $changes = self::changes($row, self::normalize($row, $data), $before);
        // A textless declaration cannot coexist with previously declared languages.
        $removeLanguagesFirst = $row instanceof CardPrinting && ($changes['language_mode'] ?? null) === 'textless' && $items === [];
        if ($removeLanguagesFirst) {
            self::writeChildren($row, [], $before['languages'] ?? [], $path.'.languages');
        }
        if (! $row->exists || $changes !== []) {
            if (! $row->exists && in_array('key', $row->getFillable(), true) && blank($changes['key'] ?? null)) {
                $changes['key'] = CatalogRules::proposeKey($row, $changes);
            }
            if ($row instanceof CardPrintingPart && $row->exists) {
                $changes['lock_version'] = $before['lock_version'];
            }
            $saved = CatalogActions::save($row, $changes, $path, ['lock_version' => 'printed_snapshot.blocks.status', 'record' => 'name']);
            $row->setRawAttributes($saved->getAttributes(), true);
            $row->exists = true;
        }
        if ($collection !== null && ! $removeLanguagesFirst) {
            self::writeChildren($row, $items, $before[$collection] ?? [], $path.'.'.$collection);
        }
    }

    /** @param array<array-key,array<string,mixed>> $items
     * @param  list<array<string,mixed>>  $before
     */
    private static function writeChildren(CardRecord $parent, array $items, array $before, string $path): void
    {
        $relation = self::children($parent);
        assert($relation !== null);
        $current = $relation->orderBy('id')->get()->keyBy('id');
        $original = array_column($before, null, 'id');
        $seen = [];
        foreach ($items as $item) {
            if (filled($item['id'] ?? null)) {
                $id = CatalogFields::positiveId($item['id']);
                if (! isset($original[$id]) || isset($seen[$id])) {
                    self::conflict($path);
                }
                $seen[$id] = true;
            }
        }
        $removed = array_diff_key($original, $seen);
        $membershipChanged = $removed !== [] || count($seen) !== count($items);
        if ($membershipChanged && array_keys($original) !== $current->keys()->all()) {
            self::conflict($path);
        }
        foreach ($removed as $id => $state) {
            $row = $current->get($id);
            if ($row === null) {
                self::conflict($path);
            }
            self::remove($row, $state, $path);
        }
        // Release a previous primary language or default state before assigning the new one.
        uasort($items, static fn (array $a, array $b): int => (int) ($a['is_default'] ?? $a['is_primary'] ?? false) <=> (int) ($b['is_default'] ?? $b['is_primary'] ?? false));
        foreach ($items as $key => $item) {
            $id = CatalogFields::positiveId($item['id'] ?? null);
            $record = $id === null ? $relation->make() : $current->get($id);
            $previous = $original[$id] ?? [];
            if ($record === null) {
                if (self::changedTree($relation->make(), $item, $previous)) {
                    self::conflict($path);
                }

                continue;
            }
            self::write($record, $item, $previous, $path.'.'.$key);
        }
    }

    /** @param array<string,mixed> $data
     * @param  array<string,mixed>  $before
     */
    private static function changedTree(CardRecord $row, array $data, array $before): bool
    {
        $collection = self::collection($row);
        if ($collection !== null) {
            $children = Arr::pull($data, $collection, []);
            $original = array_column($before[$collection], null, 'id');
            if (count($children) !== count($original)) {
                return true;
            }
            foreach ($children as $child) {
                $id = CatalogFields::positiveId($child['id'] ?? null);
                if (! isset($original[$id]) || self::changedTree(self::children($row)->make(), $child, $original[$id])) {
                    return true;
                }
                unset($original[$id]);
            }
        }

        return self::changes($row, self::normalize($row, $data), $before) !== [];
    }

    /** @param array<string,mixed> $original */
    private static function remove(CardRecord $row, array $original, string $path): void
    {
        Gate::authorize('delete', $row);
        $collection = self::collection($row);
        if ($collection !== null) {
            self::writeChildren($row, [], $original[$collection], $path);
        }
        CatalogActions::withFieldErrors('', function () use ($row, $original, $path): void {
            if (! $row->delete($original['lock_version'] ?? null)) {
                self::conflict($path);
            }
        }, ['lock_version' => $path, 'record' => $path]);
    }

    /** @param array<string,mixed> $data
     * @param  array<string,mixed>  $before
     * @return array<string,mixed>
     */
    private static function changes(CardRecord $row, array $data, array $before): array
    {
        unset($data['id'], $data['lock_version']);
        if (TranslationFields::patchLocale($row, $data) === null) {
            unset($data['translation']);
        }
        if ($before === []) {
            return $data;
        }

        return array_filter($data, static function (mixed $value, string $key) use ($before): bool {
            $old = $before[$key] ?? null;
            if ($key === 'sources') {
                // Form scopes are objects while hydrated JSONB scopes are associative arrays.
                $value = self::sourceValues($value);
                $old = self::sourceValues($old ?? []);
            }
            if (($key === 'sort_order' || $key === 'orientation' || str_ends_with($key, '_id')) && $value !== null && $old !== null) {
                return (string) $value !== (string) $old;
            }

            return ! CardReferenceEditor::sameInput($value, $old);
        }, ARRAY_FILTER_USE_BOTH);
    }

    /** @param array<string,mixed> $data
     * @return array<string,mixed>
     */
    private static function normalize(CardRecord $row, array $data): array
    {
        if ($row instanceof CardPrintingPart && isset($data['printed_snapshot'])) {
            $data['printed_snapshot'] = CardSnapshotFields::observationData($data['printed_snapshot']);
        }
        if ($row instanceof CardDistribution && filled($data['release_id'] ?? null)) {
            $data += array_fill_keys(['market_id', 'channel', 'released_on', 'announced_period'], null);
        }

        return $data;
    }

    /** @param list<array<string,mixed>> $sources
     * @return list<array<string,mixed>>
     */
    private static function sourceValues(array $sources): array
    {
        return array_map(static function (array $source): array {
            $scope = (array) ($source['scope'] ?? []);
            unset($source['scope']);

            return $scope === [] ? $source : [...$source, 'scope' => $scope];
        }, $sources);
    }

    private static function conflict(string $path): never
    {
        throw ValidationException::withMessages([$path => __('catalog.cards.graph_changed')]);
    }
}
