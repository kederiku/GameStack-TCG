<?php

namespace App\Actions\Cards;

use App\Models\CardAssembly;
use App\Models\CardDistribution;
use App\Models\CardPrinting;
use App\Models\CardPrintingState;
use App\Models\CardRecord;
use Illuminate\Validation\ValidationException;
use RuntimeException;

final class DeleteCardGraph
{
    public function handle(CardPrinting|CardAssembly $root): void
    {
        if (! $root->exists) {
            return;
        }

        $connection = $root->getConnection();
        $deleted = $connection->transaction(function () use ($root, $connection): bool {
            $records = [];
            CardCopyData::lock($connection, function () use ($root, &$records): array {
                return $records = $this->read($root);
            }, []);

            $current = array_pop($records);
            if (! $current instanceof CardPrinting && ! $current instanceof CardAssembly) {
                return false;
            }
            if ($current instanceof CardPrinting && $current->assemblyMembers()->exists()) {
                throw ValidationException::withMessages(['record' => __('validation.cards.printing_in_assembly')]);
            }

            // During deletion, children may temporarily leave the root unpublishable.
            if ($current->is_visible && ! $current->update(['is_visible' => false])) {
                throw new RuntimeException(__('validation.cards.delete_cancelled'));
            }
            foreach ($records as $record) {
                if (! $record->delete()) {
                    throw new RuntimeException(__('validation.cards.delete_cancelled'));
                }
            }
            if (! $current->deleteGraphRoot()) {
                throw new RuntimeException(__('validation.cards.delete_cancelled'));
            }

            return true;
        });

        if ($deleted) {
            $root->exists = false;
        }
    }

    /** @return list<CardRecord> Children in deletion order, then the root. */
    private function read(CardPrinting|CardAssembly $root): array
    {
        $current = $root->newQuery()->find((int) $root->getRawOriginal('id'));
        if ($current === null) {
            return [];
        }
        if ($current instanceof CardAssembly) {
            return [...$current->images()->get(), ...$current->members()->get(), $current];
        }

        return [
            ...$current->images()->get(),
            ...CardDistribution::on($current->getConnectionName())
                ->whereIn('catalog_entry_id', $current->catalogEntries()->select('id'))->get(),
            ...$current->catalogEntries()->get(),
            ...$current->traits()->get(),
            ...$current->references()->get(),
            ...$current->relations()->get(),
            ...$current->incomingRelations()->get(),
            ...$current->placements()->get(),
            ...CardPrintingState::on($current->getConnectionName())->where('printing_id', $current->id)->get(),
            ...$current->sides()->get(),
            ...$current->languages()->get(),
            $current,
        ];
    }
}
