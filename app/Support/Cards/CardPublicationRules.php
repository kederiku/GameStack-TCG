<?php

namespace App\Support\Cards;

use App\Models\CardAssembly;
use App\Models\CardAssemblyMember;
use App\Models\CardImage;
use App\Models\CardPrinting;
use App\Models\CardPrintingPart;
use App\Models\CardRecord;
use Illuminate\Validation\ValidationException;

final class CardPublicationRules
{
    public static function assertPrinting(CardPrinting $printing): void
    {
        if (! $printing->catalogEntries()->exists()) {
            self::reject('catalog_entries', 'edition_required');
        }
        if ($printing->language_mode === 'known' && ! $printing->languages()->exists()) {
            self::reject('language_mode', 'language_required');
        }
        if (! $printing->sides()->exists() || $printing->sides()->whereDoesntHave('states', fn ($q) => $q->where('is_default', true))->exists()) {
            self::reject('states', 'default_required');
        }
        $signature = self::ruleParts($printing);
        if ($signature === [] && in_array($printing->object_type, ['card', 'fragment', 'token'], true)) {
            self::reject('placements', 'placement_required');
        }
        if ($printing->sources === [] && ($printing->print_quantity !== null
            || $printing->references()->where('type', 'serial-number')->exists()
            || $printing->traits()->where('dimension', 'print_run')->exists())) {
            self::reject('sources', 'source_required');
        }

        $peers = $printing->newQuery()->where('variant_group_id', $printing->variant_group_id)->where('is_visible', true)->whereKeyNot($printing->id);
        foreach ($peers->cursor() as $peer) {
            if ($peer->object_type !== $printing->object_type || self::ruleParts($peer) !== $signature) {
                self::reject('variant_group_id', 'group_mismatch');
            }
        }
    }

    /** @return array<int,array{int, ?string}> */
    private static function ruleParts(CardPrinting $printing): array
    {
        return $printing->placements()->where('role', 'rules')->select('card_part_id', 'fragment_key')->distinct()
            ->orderBy('card_part_id')->orderBy('fragment_key')->get()
            ->map(fn (CardPrintingPart $placement): array => [$placement->card_part_id, $placement->fragment_key])->values()->all();
    }

    public static function assertAssembly(CardAssembly $assembly): void
    {
        if ($assembly->sources === []) {
            self::reject('sources', 'source_required');
        }
        $members = $assembly->members()->with(['placement.part', 'printing'])->get();
        if ($members->count() < 2 || $members->unique('printing_id')->count() !== $members->count()) {
            self::reject('members', 'distinct_members');
        }
        if ($assembly->type === 'panorama') {
            return;
        }

        $slots = CardAssemblyProfiles::slots($assembly->profile, $assembly->custom_slots);
        if (array_diff($slots, $members->pluck('slot')->all()) !== []) {
            self::reject('members', 'all_slots');
        }

        if ($members->pluck('printing.variant_group_id')->unique()->count() !== $members->count()) {
            self::reject('members', 'distinct_members');
        }
        $identities = [];
        foreach ($members as $member) {
            $placement = $member->placement;
            if ($placement === null || $placement->role !== 'rules' || $placement->part->card_id !== $assembly->result_card_id) {
                self::reject('members', 'result_placement');
            }
            $key = $placement->card_part_id.'/'.($placement->fragment_key ?? '');
            if (isset($identities[$key])) {
                self::reject('members', 'distinct_members');
            }
            $identities[$key] = true;
        }
    }

    public static function assertAffectedBy(CardRecord $record): void
    {
        $printingId = $record instanceof CardPrinting ? $record->id : $record->getAttribute('printing_id');
        if ($printingId !== null) {
            $printing = CardPrinting::on($record->getConnectionName())->find((int) $printingId);
            if ($printing?->is_visible) {
                self::assertPrinting($printing);
            }
        }

        $assemblies = CardAssembly::on($record->getConnectionName())->where('is_visible', true);
        if ($record instanceof CardAssembly || $record instanceof CardAssemblyMember || ($record instanceof CardImage && $record->assembly_id !== null)) {
            $assemblies->whereKey($record instanceof CardAssembly ? $record->id : $record->assembly_id);
        } elseif ($record instanceof CardPrinting) {
            $assemblies->whereHas('members', fn ($q) => $q->where('printing_id', $record->id));
        } elseif ($record instanceof CardPrintingPart) {
            $assemblies->whereHas('members', fn ($q) => $q->where('placement_id', $record->id));
        } else {
            return;
        }
        foreach ($assemblies->cursor() as $assembly) {
            self::assertAssembly($assembly);
        }
    }

    private static function reject(string $field, string $key): never
    {
        throw ValidationException::withMessages([$field => __('catalog.cards.'.$key)]);
    }
}
