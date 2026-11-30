<?php

namespace App\Support\Cards;

use App\Models\CardRecord;
use App\Models\CatalogRecord;
use App\Models\Expansion;
use App\Models\Game;
use Illuminate\Database\Connection;
use Illuminate\Validation\ValidationException;

/** The game row serializes card graph writes. External catalogue parents are locked before card records. */
final class CardWriteLocks
{
    /** Parents precede their children. Every column below is owned by the schema. */
    private const PARENTS = [
        'games' => [],
        'catalogs' => ['game_id' => 'games'],
        'series' => ['catalog_id' => 'catalogs'],
        'expansions' => ['game_id' => 'games', 'catalog_id' => 'catalogs', 'series_id' => 'series'],
        'expansion_editions' => ['game_id' => 'games', 'expansion_id' => 'expansions'],
        'expansion_releases' => ['edition_id' => 'expansion_editions'],
        'cards' => ['game_id' => 'games'],
        'card_parts' => ['card_id' => 'cards'],
        'card_abilities' => ['card_part_id' => 'card_parts'],
        'card_variant_groups' => ['game_id' => 'games'],
        'card_trait_terms' => ['game_id' => 'games'],
        'card_printings' => ['variant_group_id' => 'card_variant_groups'],
        'card_printing_sides' => ['printing_id' => 'card_printings'],
        'card_printing_states' => ['side_id' => 'card_printing_sides'],
        'card_printing_parts' => ['state_id' => 'card_printing_states', 'card_part_id' => 'card_parts'],
        'card_catalog_entries' => ['printing_id' => 'card_printings', 'edition_id' => 'expansion_editions'],
        'card_assemblies' => ['game_id' => 'games', 'result_card_id' => 'cards'],
        'card_assembly_members' => ['assembly_id' => 'card_assemblies', 'printing_id' => 'card_printings', 'placement_id' => 'card_printing_parts'],
        'card_distributions' => ['catalog_entry_id' => 'card_catalog_entries', 'release_id' => 'expansion_releases'],
        'card_printing_languages' => ['printing_id' => 'card_printings'],
        'card_references' => ['printing_id' => 'card_printings', 'placement_id' => 'card_printing_parts'],
        'card_printing_traits' => ['printing_id' => 'card_printings', 'side_id' => 'card_printing_sides', 'term_id' => 'card_trait_terms'],
        'card_printing_relations' => ['source_printing_id' => 'card_printings', 'target_printing_id' => 'card_printings'],
        'card_relations' => ['source_card_id' => 'cards', 'target_card_id' => 'cards'],
        'card_images' => ['printing_id' => 'card_printings', 'side_id' => 'card_printing_sides', 'state_id' => 'card_printing_states', 'assembly_id' => 'card_assemblies'],
    ];

    /** @param array<string, mixed> $changes */
    public static function acquire(CardRecord|Expansion $record, array $changes): void
    {
        self::acquireMany($record->getConnection(), [$record], $changes, $record);
    }

    /**
     * Include both persisted parents and the proposed parents. Re-read them after obtaining the
     * locks, since even an external catalogue editor can move an expansion between series.
     *
     * @param  list<CatalogRecord|Game>  $records
     * @param  array<string, mixed>  $changes  Proposed values when locking a single record.
     */
    public static function acquireMany(Connection $connection, array $records, array $changes = [], CardRecord|Expansion|null $writeTarget = null): void
    {
        $seeds = [];
        foreach ($records as $record) {
            $table = $record->getTable();
            if ($record->exists) {
                $seeds[$table][(int) $record->getRawOriginal('id')] = true;
            }
            self::addParents($seeds, $table, array_replace($record->getAttributes(), $changes));
        }

        $rows = self::ancestors($connection, $seeds);
        foreach (array_keys(self::PARENTS) as $table) {
            $ids = $rows[$table] ?? [];
            if ($table === $writeTarget?->getTable()) {
                // The persistence path locks and reloads the target after all of its parents.
                unset($ids[(int) $writeTarget->getRawOriginal('id')]);
            }
            if ($ids !== []) {
                $connection->table($table)->whereIntegerInRaw('id', array_keys($ids))
                    ->orderBy('id')->lockForUpdate()->get(['id']);
            }
        }

        if (self::ancestors($connection, $seeds) != $rows) {
            throw ValidationException::withMessages(['record' => __('catalog.cards.graph_changed')]);
        }
    }

    /** @param array<string, array<int, true>> $seeds
     * @return array<string, array<int, true>>
     */
    private static function ancestors(Connection $connection, array $seeds): array
    {
        foreach (array_reverse(self::PARENTS, true) as $table => $parents) {
            if (! isset($seeds[$table]) || $parents === []) {
                continue;
            }
            $rows = $connection->table($table)->whereIntegerInRaw('id', array_keys($seeds[$table]))->get(array_keys($parents));
            foreach ($rows as $row) {
                self::addParents($seeds, $table, (array) $row);
            }
        }

        return $seeds;
    }

    /** @param array<string, array<int, true>> $rows
     * @param  array<string, mixed>  $attributes
     */
    private static function addParents(array &$rows, string $table, array $attributes): void
    {
        foreach (self::PARENTS[$table] as $field => $parent) {
            $id = filter_var($attributes[$field] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            if ($id !== false) {
                $rows[$parent][$id] = true;
            }
        }
    }
}
