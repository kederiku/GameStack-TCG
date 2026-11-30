<?php

namespace App\Support\Cards;

use App\Models\Card;
use App\Models\CardAbility;
use App\Models\CardAssembly;
use App\Models\CardAssemblyMember;
use App\Models\CardCatalogEntry;
use App\Models\CardDistribution;
use App\Models\CardImage;
use App\Models\CardPart;
use App\Models\CardPrinting;
use App\Models\CardPrintingLanguage;
use App\Models\CardPrintingPart;
use App\Models\CardPrintingRelation;
use App\Models\CardPrintingSide;
use App\Models\CardPrintingState;
use App\Models\CardPrintingTrait;
use App\Models\CardRecord;
use App\Models\CardReference;
use App\Models\CardRelation;
use App\Models\CardTraitTerm;
use App\Models\CardVariantGroup;
use App\Models\CatalogRecord;
use App\Models\ExpansionRelease;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Exists;
use Illuminate\Validation\Rules\In;
use Illuminate\Validation\ValidationException;
use LogicException;

final class CardRecordRules
{
    private const IDENTITIES = [
        Card::class => ['game_id', 'key'],
        CardPart::class => ['card_id', 'key'],
        CardAbility::class => ['card_part_id', 'key'],
        CardRelation::class => ['source_card_id', 'target_card_id', 'type'],
        CardVariantGroup::class => ['game_id', 'key'],
        CardPrinting::class => ['game_id', 'key'],
        CardPrintingLanguage::class => ['printing_id', 'language_id'],
        CardPrintingSide::class => ['printing_id', 'side'],
        CardPrintingState::class => ['side_id', 'key'],
        CardPrintingPart::class => ['state_id', 'key', 'card_part_id'],
        CardReference::class => ['printing_id'],
        CardTraitTerm::class => ['game_id', 'dimension', 'key'],
        CardPrintingTrait::class => ['printing_id', 'side_id', 'term_id'],
        CardPrintingRelation::class => ['source_printing_id', 'target_printing_id', 'type'],
        CardCatalogEntry::class => ['printing_id', 'edition_id'],
        CardDistribution::class => ['catalog_entry_id'],
        CardAssembly::class => ['game_id', 'key'],
        CardAssemblyMember::class => ['assembly_id', 'slot'],
        CardImage::class => ['printing_id', 'assembly_id'],
    ];

    public static function supports(CatalogRecord $record): bool
    {
        return isset(self::IDENTITIES[$record::class]);
    }

    public static function lockedPrintingLanguageOwner(CatalogRecord $proposal): ?CardPrinting
    {
        // CardWriteLocks holds this printing. Resolve its persisted identity even on partial models.
        if (! $proposal instanceof CardPrintingLanguage && ! $proposal instanceof CardPrintingPart) {
            return null;
        }

        $printings = CardPrinting::on($proposal->getConnectionName());
        if ($proposal->exists) {
            $owner = $proposal->newQuery()->whereKey((int) $proposal->getRawOriginal('id'))->select('printing_id');

            return $printings->whereIn('id', $owner)->first();
        }

        $printingId = $proposal instanceof CardPrintingPart ? self::printingIdForState($proposal) : $proposal->getAttribute('printing_id');
        $id = filter_var($printingId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

        return $id === false ? null : $printings->find($id);
    }

    private static function printingIdForState(CardPrintingPart $placement): mixed
    {
        $stateId = filter_var($placement->getAttribute('state_id'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

        return $stateId === false ? null : CardPrintingState::on($placement->getConnectionName())->whereKey($stateId)->value('printing_id');
    }

    public static function validate(CatalogRecord $record): void
    {
        $identity = self::identity($record);
        $fields = self::fields($record);
        $attributes = $record->getAttributes();
        $data = array_map(
            static fn (mixed $value): mixed => is_string($value) ? trim($value) : $value,
            array_intersect_key($attributes, $fields),
        );

        foreach ($fields as $field => $rules) {
            if (in_array('nullable', $rules, true) && ($data[$field] ?? null) === '') {
                $data[$field] = null;
            }
        }

        if (array_key_exists('sources', $fields)) {
            $json = $attributes['sources'] ?? null;
            CardSourceRules::validate($json, $record->getConnection()->getName());
            $data['sources'] = CardStructuredData::decodeContainer($json, 'sources', list: true);
        }
        if ($record instanceof CardAssembly) {
            $data['custom_slots'] = CardStructuredData::decodeContainer($attributes['custom_slots'] ?? null, 'custom_slots', list: true);
        }
        if ($record instanceof Card) {
            $data['external_references'] = CardStructuredData::decodeContainer($attributes['external_references'] ?? null, 'external_references', list: true);
        }

        $validator = Validator::make($data, $fields);
        if ($record instanceof Card) {
            CardStructuredData::checkJsonShapes($validator, $attributes['external_references'] ?? null, 'external_references');
        }
        $data = $validator->validate();

        if ($record->exists) {
            foreach (array_unique(['id', 'game_id', ...$identity]) as $field) {
                $value = $data[$field] ?? $attributes[$field] ?? null;
                $original = $record->getRawOriginal($field);
                if ($value === null && $original === null) {
                    continue;
                }
                if (! is_scalar($value) || (string) $value !== (string) $original) {
                    self::reject($field, 'catalog.immutable_identity');
                }
            }
        }

        // Sources and external references retain the JSON container shapes just validated.
        unset($data['sources'], $data['external_references']);
        // These values fill out the validated row. The submitted fields are tracked separately.
        foreach ($data as $field => $value) {
            $record->setAttribute($field, $value);
        }

        match (true) {
            $record instanceof Card => null,
            $record instanceof CardPart => self::validatePart($record),
            $record instanceof CardAbility => self::validateAbility($record),
            $record instanceof CardRelation => self::validateRelation($record),
            $record instanceof CardPrinting => self::validatePrinting($record),
            $record instanceof CardPrintingLanguage => self::validatePrintingLanguage($record),
            $record instanceof CardPrintingSide => self::validateSide($record),
            $record instanceof CardPrintingState => self::validateState($record),
            $record instanceof CardPrintingPart => self::validatePlacement($record),
            $record instanceof CardReference => self::validateReference($record),
            $record instanceof CardPrintingTrait => self::validateTrait($record),
            $record instanceof CardPrintingRelation => self::validatePrintingRelation($record),
            $record instanceof CardCatalogEntry => self::validateEntry($record),
            $record instanceof CardDistribution => self::validateDistribution($record),
            $record instanceof CardAssembly => self::validateAssembly($record),
            $record instanceof CardAssemblyMember => self::validateMember($record),
            $record instanceof CardImage => self::validateImage($record),
            $record instanceof CardVariantGroup, $record instanceof CardTraitTerm => null,
            default => throw new LogicException(__('validation.catalog.unknown_type')),
        };

        $uniqueFields = match (true) {
            $record instanceof CardDistribution, $record instanceof CardImage => [],
            $record instanceof CardPrintingTrait && ! CardTraitDimensions::all()[$record->dimension]['multiple'] => ['printing_id', 'side_id', 'dimension'],
            $record instanceof CardPrintingPart => ['state_id', 'key'],
            $record instanceof CardReference => $record->is_primary ? ['printing_id', 'is_primary'] : [],
            default => $identity,
        };

        if ($uniqueFields !== [] && self::duplicateExists($record, $uniqueFields)) {
            self::rejectDuplicate($record);
        }
        if ($record instanceof CardPrintingLanguage && $record->is_primary && self::duplicateExists($record, ['printing_id', 'is_primary'])) {
            self::reject('is_primary', 'cards.duplicate_primary_language');
        }
        if ($record instanceof CardPrintingState && $record->is_default && self::duplicateExists($record, ['side_id', 'is_default'])) {
            self::reject('is_default', 'cards.duplicate_default_state');
        }
    }

    public static function rejectDuplicate(CatalogRecord $record, ?string $constraint = null): never
    {
        self::identity($record);

        [$field, $message] = match (true) {
            $record instanceof CardRelation => ['target_card_id', 'catalog.duplicate_relation'],
            $record instanceof CardPrintingRelation => ['target_printing_id', 'catalog.duplicate_relation'],
            $record instanceof CardPrintingLanguage && $constraint === 'card_printing_languages_one_primary' => ['is_primary', 'cards.duplicate_primary_language'],
            $record instanceof CardPrintingLanguage => ['language_id', 'cards.duplicate_language'],
            $record instanceof CardPrintingSide => ['side', 'cards.duplicate_side'],
            $record instanceof CardPrintingState && $constraint === 'card_printing_states_one_default' => ['is_default', 'cards.duplicate_default_state'],
            $record instanceof CardReference => ['is_primary', 'cards.duplicate_primary_reference'],
            $record instanceof CardPrintingTrait => ['term_id', 'cards.duplicate_trait'],
            $record instanceof CardCatalogEntry => ['edition_id', 'cards.duplicate_entry'],
            $record instanceof CardAssemblyMember => ['slot', 'cards.duplicate_slot'],
            default => ['key', 'catalog.duplicate_key'],
        };
        self::reject($field, $message);
    }

    /** @param list<string> $fields */
    private static function duplicateExists(CatalogRecord $record, array $fields): bool
    {
        $query = $record->newQuery();
        foreach ($fields as $field) {
            $query->where($field, $record->getAttribute($field));
        }

        return $query->when($record->exists, fn ($query) => $query->whereKeyNot($record->id))->exists();
    }

    /** @return list<string> */
    private static function identity(CatalogRecord $record): array
    {
        return self::IDENTITIES[$record::class] ?? throw new LogicException(__('validation.catalog.unknown_type'));
    }

    /** @return array<string, list<Exists|In|string>> */
    private static function fields(CatalogRecord $record): array
    {
        $table = $record->getConnection()->getName().'.';
        $fk = static fn (string $name, bool $optional = false): array => ['bail', $optional ? 'nullable' : 'required', 'integer', Rule::exists($table.$name, 'id')];
        $key = ['required', 'string', 'max:255', 'regex:/\A[a-z0-9]+(?:-[a-z0-9]+)*\z/'];
        $text = ['required', 'string', 'max:255'];
        $optionalText = ['nullable', 'string', 'max:255'];
        $longText = ['nullable', 'string'];
        $order = ['required', 'integer', 'between:0,2147483647'];
        $boolean = ['required', 'boolean'];
        $sources = ['present', 'array', 'list'];
        $notes = ['nullable', 'string', 'max:10000'];
        $orientation = ['required', 'integer', 'between:0,359'];

        return match ($record::class) {
            Card::class => [
                'game_id' => $fk('games'), 'reference_language_id' => $fk('languages'),
                'key' => $key, 'name' => $text, 'reference_description' => $longText,
                'sort_order' => $order, 'is_visible' => ['required', 'boolean'],
                'verified_on' => ['nullable', 'string', 'date_format:Y-m-d'],
                'sources' => ['present', 'array', 'list', 'max:30'],
                'external_references' => ['present', 'array', 'list', 'max:100'],
                'external_references.*' => ['required', 'array:kind,identifier,url'],
                'external_references.*.kind' => $key,
                'external_references.*.identifier' => $text,
                'external_references.*.url' => ['sometimes', 'required', 'string', 'url:http,https', 'max:2048'],
            ],
            CardPart::class => [
                'card_id' => $fk('cards'), 'key' => $key, 'role' => $key, 'name' => $text,
                'subtitle' => $optionalText, 'reference_flavor_text' => $longText, 'sort_order' => $order,
            ],
            CardAbility::class => [
                'card_part_id' => $fk('card_parts'), 'key' => $key, 'kind' => $text, 'name' => $optionalText,
                'reference_text' => $longText, 'sort_order' => $order, 'value' => ['nullable', 'string', 'max:64'],
            ],
            CardRelation::class => [
                'source_card_id' => $fk('cards'), 'target_card_id' => $fk('cards'),
                'type' => ['required', 'string', Rule::in(CardRelation::TYPES)],
                'notes' => ['nullable', 'string', 'max:10000'],
                'sources' => ['required', 'array', 'list', 'max:30'],
            ],
            CardVariantGroup::class => ['game_id' => $fk('games'), 'key' => $key, 'name' => $text],
            CardPrinting::class => [
                'game_id' => $fk('games', true), 'variant_group_id' => $fk('card_variant_groups'), 'key' => $key, 'name' => $text,
                'language_mode' => ['required', Rule::in(CardPrinting::LANGUAGE_MODES)],
                'object_type' => ['required', Rule::in(CardPrinting::OBJECT_TYPES)],
                'width_mm' => ['nullable', 'numeric', 'decimal:0,2', 'between:0.01,99999.99'],
                'height_mm' => ['nullable', 'numeric', 'decimal:0,2', 'between:0.01,99999.99'],
                'material' => $optionalText, 'print_quantity' => ['nullable', 'integer', 'min:1'],
                'sort_order' => $order, 'is_visible' => $boolean, 'notes' => $notes, 'sources' => $sources,
            ],
            CardPrintingLanguage::class => [
                'printing_id' => $fk('card_printings'), 'language_id' => $fk('languages'), 'is_primary' => $boolean, 'sort_order' => $order,
            ],
            CardPrintingSide::class => [
                'printing_id' => $fk('card_printings'), 'side' => ['required', 'in:front,back'], 'role' => $key,
                'name' => $optionalText, 'illustration_credit' => $optionalText, 'sort_order' => $order,
            ],
            CardPrintingState::class => [
                'side_id' => $fk('card_printing_sides'), 'key' => $key, 'name' => $optionalText,
                'sort_order' => $order, 'is_default' => $boolean,
            ],
            CardPrintingPart::class => [
                'state_id' => $fk('card_printing_states'), 'card_part_id' => $fk('card_parts'),
                'key' => $key, 'fragment_key' => ['nullable', ...array_slice($key, 1)],
                'role' => ['required', Rule::in(CardPrintingPart::ROLES)], 'sort_order' => $order, 'orientation' => $orientation,
            ],
            CardReference::class => [
                'printing_id' => $fk('card_printings'), 'placement_id' => $fk('card_printing_parts', true),
                'type' => $key, 'namespace' => $optionalText, 'value' => $text, 'denominator' => $optionalText,
                'sort_order' => $order, 'is_primary' => $boolean,
            ],
            CardTraitTerm::class => [
                'game_id' => $fk('games'), 'dimension' => ['required', Rule::in(array_keys(CardTraitDimensions::all()))],
                'key' => $key, 'name' => $text, 'sort_order' => $order,
            ],
            CardPrintingTrait::class => [
                'printing_id' => $fk('card_printings'), 'side_id' => $fk('card_printing_sides', true), 'term_id' => $fk('card_trait_terms'),
            ],
            CardPrintingRelation::class => [
                'source_printing_id' => $fk('card_printings'), 'target_printing_id' => $fk('card_printings'),
                'type' => ['required', Rule::in(CardPrintingRelation::TYPES)], 'notes' => $notes, 'sources' => ['required', 'array', 'list'],
            ],
            CardCatalogEntry::class => [
                'printing_id' => $fk('card_printings'), 'edition_id' => $fk('expansion_editions'), 'sort_order' => $order, 'is_visible' => $boolean,
            ],
            CardDistribution::class => [
                'catalog_entry_id' => $fk('card_catalog_entries'), 'release_id' => $fk('expansion_releases', true), 'market_id' => $fk('markets', true),
                'channel' => ['nullable', Rule::in(ExpansionRelease::CHANNELS)], 'released_on' => ['nullable', 'string', 'date_format:Y-m-d'],
                'announced_period' => $optionalText, 'product' => $optionalText, 'notes' => $notes, 'sources' => $sources,
            ],
            CardAssembly::class => [
                'game_id' => $fk('games'), 'key' => $key, 'name' => $text, 'type' => ['required', Rule::in(CardAssembly::TYPES)],
                'profile' => ['required', Rule::in(CardAssemblyProfiles::keys())], 'result_card_id' => $fk('cards', true),
                'custom_slots' => ['present', 'array', 'list', 'max:100'], 'custom_slots.*' => [...$key, 'distinct'],
                'is_visible' => $boolean, 'sources' => $sources,
            ],
            CardAssemblyMember::class => [
                'assembly_id' => $fk('card_assemblies'), 'printing_id' => $fk('card_printings'), 'placement_id' => $fk('card_printing_parts', true),
                'slot' => $key, 'orientation' => $orientation, 'sort_order' => $order,
            ],
            CardImage::class => [
                'printing_id' => $fk('card_printings', true), 'assembly_id' => $fk('card_assemblies', true),
                'side_id' => $fk('card_printing_sides', true), 'state_id' => $fk('card_printing_states', true),
                'role' => $key, 'kind' => ['required', Rule::in(CardImage::KINDS)], 'credit' => $optionalText,
                'sort_order' => $order, 'sources' => $sources,
            ],
            default => throw new LogicException(__('validation.catalog.unknown_type')),
        };
    }

    public static function applyVersion(CardRecord $record, mixed $expectedVersion): void
    {
        $fields = match (true) {
            $record instanceof CardPart => ['characteristics', 'profile_version'],
            $record instanceof CardAbility => ['kind', 'name', 'reference_text', 'cost', 'value', 'sort_order'],
            $record instanceof CardPrintingPart => ['printed_snapshot'],
            default => [],
        };
        if ($fields === []) {
            return;
        }
        $original = $record->getRawOriginal('lock_version');
        $version = $record->exists ? (int) $original : 1;
        if ($record->exists && $record->isDirty($fields)) {
            self::assertVersion($record, $expectedVersion);
            $version++;
        }
        $record->setAttribute('lock_version', $version);
    }

    public static function assertVersion(CardRecord $record, mixed $expectedVersion): void
    {
        if (! $record instanceof CardPart && ! $record instanceof CardAbility && ! $record instanceof CardPrintingPart) {
            return;
        }

        $version = $record->getRawOriginal('lock_version');
        if ($version === null || filter_var($expectedVersion, FILTER_VALIDATE_INT) !== (int) $version) {
            throw ValidationException::withMessages(['lock_version' => __('catalog.cards.version_conflict')]);
        }
    }

    private static function validatePart(CardPart $part): void
    {
        $card = $part->card()->first();
        if ($card === null) {
            self::reject('card_id', 'catalog.exists');
        }

        self::deriveGame($part, $card->game_id);

        if (! $part->exists && $card->parts()->count() >= 20) {
            self::reject('card_id', 'cards.part_limit');
        }

        app(CardProfileRules::class)->validatePart($part);
    }

    private static function validateAbility(CardAbility $ability): void
    {
        $part = $ability->cardPart()->first();
        if ($part === null) {
            self::reject('card_part_id', 'catalog.exists');
        }

        self::deriveGame($ability, $part->game_id);

        if (! $ability->exists && $part->abilities()->count() >= 100) {
            self::reject('card_part_id', 'cards.ability_limit');
        }

        app(CardProfileRules::class)->validateAbility($ability);
    }

    private static function validateRelation(CardRelation $relation): void
    {
        $sourceId = (int) $relation->source_card_id;
        $targetId = (int) $relation->target_card_id;
        if ($sourceId === $targetId) {
            self::reject('target_card_id', 'catalog.self_relationship');
        }

        $source = $relation->sourceCard()->first();
        $target = $relation->targetCard()->first();

        if ($source === null || $target === null || $source->game_id !== $target->game_id) {
            self::reject('target_card_id', 'catalog.game_mismatch');
        }

        self::deriveGame($relation, $source->game_id);

        if ($relation->type !== 'functional_reprint' && $sourceId > $targetId) {
            [$relation->source_card_id, $relation->target_card_id] = [$relation->target_card_id, $relation->source_card_id];
        }
    }

    private static function validatePrinting(CardPrinting $printing): void
    {
        $group = $printing->variantGroup()->first();
        $gameId = $printing->getAttributes()['game_id'] ?? null;
        if ($group === null || ($gameId !== null && (int) $gameId !== $group->game_id)) {
            self::reject('variant_group_id', 'catalog.game_mismatch');
        }
        self::deriveGame($printing, $group->game_id);

        if ($printing->language_mode === 'textless' && $printing->languages()->exists()) {
            self::reject('language_mode', 'cards.textless_language');
        }
        if ($printing->exists && $printing->isDirty('language_mode') && $printing->language_mode !== 'unknown'
            && CardProfileRules::usesPrintedLanguage($printing, null)) {
            self::reject('language_mode', 'cards.snapshot_language_in_use');
        }
    }

    private static function validatePrintingLanguage(CardPrintingLanguage $language): void
    {
        $printing = $language->printing()->first();
        if ($printing === null) {
            self::reject('printing_id', 'catalog.exists');
        }
        if ($printing->language_mode === 'textless') {
            self::reject('language_id', 'cards.textless_language');
        }
        self::deriveGame($language, $printing->game_id);
    }

    private static function validateSide(CardPrintingSide $side): void
    {
        $printing = $side->printing()->first();
        if ($printing === null) {
            self::reject('printing_id', 'catalog.exists');
        }
        self::deriveGame($side, $printing->game_id);
    }

    private static function validateState(CardPrintingState $state): void
    {
        $side = $state->side()->first();
        if ($side === null) {
            self::reject('side_id', 'catalog.exists');
        }
        if (! $state->exists && $side->states()->count() >= 20) {
            self::reject('side_id', 'cards.state_limit');
        }

        self::derive($state, 'printing_id', $side->printing_id, 'cards.owner_mismatch');
        self::deriveGame($state, $side->game_id);
    }

    private static function validatePlacement(CardPrintingPart $placement): void
    {
        $state = $placement->state()->first();
        if ($state === null) {
            self::reject('state_id', 'catalog.exists');
        }
        if (! $placement->exists && $state->placements()->count() >= 40) {
            self::reject('state_id', 'cards.placement_limit');
        }
        if ($placement->part()->first()?->game_id !== $state->game_id) {
            self::reject('card_part_id', 'catalog.game_mismatch');
        }

        self::derive($placement, 'printing_id', $state->printing_id, 'cards.owner_mismatch');
        self::derive($placement, 'side_id', $state->side_id, 'cards.owner_mismatch');
        self::deriveGame($placement, $state->game_id);
        app(CardProfileRules::class)->validateSnapshot($placement);
    }

    private static function validateReference(CardReference $reference): void
    {
        $printing = $reference->printing()->first();
        if ($printing === null) {
            self::reject('printing_id', 'catalog.exists');
        }
        if ($reference->placement_id !== null && $reference->placement()->first()?->printing_id !== $printing->id) {
            self::reject('placement_id', 'cards.owner_mismatch');
        }
        self::deriveGame($reference, $printing->game_id);
    }

    private static function validateTrait(CardPrintingTrait $trait): void
    {
        $printing = $trait->printing()->first();
        if ($printing === null) {
            self::reject('printing_id', 'catalog.exists');
        }
        $term = $trait->term()->first();
        if ($term === null || $term->game_id !== $printing->game_id) {
            self::reject('term_id', 'catalog.game_mismatch');
        }
        if ($trait->side_id !== null && $trait->side()->first()?->printing_id !== $printing->id) {
            self::reject('side_id', 'cards.owner_mismatch');
        }

        self::deriveGame($trait, $printing->game_id);
        self::derive($trait, 'dimension', $term->dimension, 'cards.owner_mismatch');
    }

    private static function validatePrintingRelation(CardPrintingRelation $relation): void
    {
        if ((int) $relation->source_printing_id === (int) $relation->target_printing_id) {
            self::reject('target_printing_id', 'catalog.self_relationship');
        }
        $source = $relation->sourcePrinting()->first();
        if ($source === null || $source->game_id !== $relation->targetPrinting()->first()?->game_id) {
            self::reject('target_printing_id', 'catalog.game_mismatch');
        }
        self::deriveGame($relation, $source->game_id);
    }

    private static function validateEntry(CardCatalogEntry $entry): void
    {
        $printing = $entry->printing()->first();
        if ($printing === null || $entry->edition()->first()?->game_id !== $printing->game_id) {
            self::reject('edition_id', 'catalog.game_mismatch');
        }
        self::deriveGame($entry, $printing->game_id);
    }

    private static function validateDistribution(CardDistribution $distribution): void
    {
        $entry = $distribution->catalogEntry()->first();
        if ($entry === null) {
            self::reject('catalog_entry_id', 'catalog.exists');
        }
        if ($distribution->release_id !== null) {
            if ($distribution->release()->first()?->edition_id !== $entry->edition_id) {
                self::reject('release_id', 'cards.owner_mismatch');
            }
            foreach (['market_id', 'channel', 'released_on', 'announced_period'] as $field) {
                if ($distribution->getAttribute($field) !== null) {
                    self::reject($field, 'cards.inherited_release');
                }
            }
        }
        if ($distribution->released_on !== null && $distribution->announced_period !== null) {
            self::reject('announced_period', 'cards.distribution_precision');
        }

        self::derive($distribution, 'edition_id', $entry->edition_id, 'cards.owner_mismatch');
        self::deriveGame($distribution, $entry->game_id);
    }

    private static function validateAssembly(CardAssembly $assembly): void
    {
        if ($assembly->type === 'functional') {
            $result = $assembly->resultCard()->first();
            if ($result === null) {
                self::reject('result_card_id', 'cards.assembly_result_required');
            }
            if ($result->game_id !== (int) $assembly->game_id) {
                self::reject('result_card_id', 'catalog.game_mismatch');
            }
        } elseif ($assembly->result_card_id !== null) {
            self::reject('result_card_id', 'cards.panorama_result');
        }

        if ($assembly->profile === 'custom') {
            if ($assembly->custom_slots === []) {
                self::reject('custom_slots', 'cards.custom_slots_required');
            }
            if ($assembly->sources === []) {
                self::reject('sources', 'cards.custom_slots_source');
            }
        } elseif ($assembly->custom_slots !== []) {
            self::reject('custom_slots', 'cards.custom_slots_only');
        }

        if ($assembly->exists && $assembly->isDirty(['type', 'result_card_id']) && $assembly->members()->exists()) {
            self::reject($assembly->isDirty('type') ? 'type' : 'result_card_id', 'cards.assembly_result_in_use');
        }
        if ($assembly->exists && $assembly->isDirty(['profile', 'custom_slots'])
            && $assembly->members()->whereNotIn('slot', CardAssemblyProfiles::slots($assembly->profile, $assembly->custom_slots))->exists()) {
            self::reject('profile', 'cards.assembly_slot');
        }
    }

    private static function validateMember(CardAssemblyMember $member): void
    {
        $assembly = $member->assembly()->first();
        if ($assembly === null) {
            self::reject('assembly_id', 'catalog.exists');
        }
        if (! $member->exists && $assembly->members()->count() >= 100) {
            self::reject('assembly_id', 'cards.assembly_limit');
        }
        if (! in_array($member->slot, CardAssemblyProfiles::slots($assembly->profile, $assembly->custom_slots), true)) {
            self::reject('slot', 'cards.assembly_slot');
        }
        if ($member->printing()->first()?->game_id !== $assembly->game_id) {
            self::reject('printing_id', 'catalog.game_mismatch');
        }

        $placement = $member->placement()->first();
        if ($assembly->type === 'functional' && $placement === null) {
            self::reject('placement_id', 'cards.assembly_placement_required');
        }
        if ($member->placement_id !== null && ($placement === null || $placement->printing_id !== (int) $member->printing_id)) {
            self::reject('placement_id', 'cards.owner_mismatch');
        }
        if ($assembly->type === 'functional' && $placement->part()->first()?->card_id !== $assembly->result_card_id) {
            self::reject('placement_id', 'cards.assembly_placement_result');
        }

        // These fields reflect the chosen placement or assembly, including when an editor changes them.
        $member->card_part_id = $placement?->card_part_id;
        $member->result_card_id = $assembly->result_card_id;
        $member->assembly_type = $assembly->type;
        self::deriveGame($member, $assembly->game_id);
    }

    private static function validateImage(CardImage $image): void
    {
        if (($image->printing_id === null) === ($image->assembly_id === null)) {
            self::reject('printing_id', 'cards.image_owner');
        }

        $ownerField = $image->printing_id === null ? 'assembly_id' : 'printing_id';
        $owner = $image->printing_id === null ? $image->assembly()->first() : $image->printing()->first();
        if ($owner === null) {
            self::reject($ownerField, 'catalog.exists');
        }

        if ($image->side_id !== null && ($image->printing_id === null || $image->side()->first()?->printing_id !== (int) $image->printing_id)) {
            self::reject('side_id', 'cards.owner_mismatch');
        }
        if ($image->state_id !== null) {
            $state = $image->state()->first();
            if ($image->printing_id === null || $state === null || $state->printing_id !== (int) $image->printing_id
                || ($image->side_id !== null && $state->side_id !== (int) $image->side_id)) {
                self::reject('state_id', 'cards.owner_mismatch');
            }
            $image->side_id = $state->side_id;
        }

        if (! $image->exists && $owner->images()->count() >= 50) {
            self::reject($ownerField, 'cards.image_limit');
        }
        self::deriveGame($image, $owner->game_id);
    }

    private static function deriveGame(CardRecord $record, int $gameId): void
    {
        self::derive($record, 'game_id', $gameId, 'catalog.game_mismatch');
        $record->unsetRelation('game');
    }

    private static function derive(CardRecord $record, string $field, string|int $value, string $message): void
    {
        $submitted = $record->getAttributes();
        if (array_key_exists($field, $submitted)) {
            $input = is_int($value) ? filter_var($submitted[$field], FILTER_VALIDATE_INT) : $submitted[$field];
            if ($input !== $value) {
                self::reject($field, $message);
            }
        }

        $record->setAttribute($field, $value);
    }

    private static function reject(string $field, string $message): never
    {
        throw ValidationException::withMessages([$field => __('validation.'.$message)]);
    }
}
