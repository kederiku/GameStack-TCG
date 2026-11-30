<?php

namespace App\Support\Cards;

use App\Models\Card;
use App\Models\CardAbility;
use App\Models\CardPart;
use App\Models\CardRecord;
use App\Models\CardRelation;
use App\Models\CatalogRecord;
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
    ];

    public static function supports(CatalogRecord $record): bool
    {
        return isset(self::IDENTITIES[$record::class]);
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

        if ($record instanceof Card || $record instanceof CardRelation) {
            $data['sources'] = CardStructuredData::decodeContainer($attributes['sources'] ?? null, 'sources', list: true);
        }
        if ($record instanceof Card) {
            $data['external_references'] = CardStructuredData::decodeContainer($attributes['external_references'] ?? null, 'external_references', list: true);
        }

        $data = Validator::make($data, $fields)->validate();

        if ($record->exists) {
            foreach (array_unique(['id', 'game_id', ...$identity]) as $field) {
                $value = $data[$field] ?? $attributes[$field] ?? null;
                if (! is_scalar($value) || (string) $value !== (string) $record->getRawOriginal($field)) {
                    self::reject($field, 'catalog.immutable_identity');
                }
            }
        }

        if ($record instanceof Card || $record instanceof CardRelation) {
            /** @var array<array-key, mixed> $sources */
            $sources = $data['sources'];
            CardSourceRules::validate($sources);
        }

        $record->forceFill($data);

        match (true) {
            $record instanceof Card => self::validateCard($record),
            $record instanceof CardPart => self::validatePart($record),
            $record instanceof CardAbility => self::validateAbility($record),
            $record instanceof CardRelation => self::validateRelation($record),
            default => throw new LogicException(__('validation.catalog.unknown_type')),
        };

        $query = $record->newQuery();
        foreach ($identity as $field) {
            $query->where($field, $record->getAttribute($field));
        }

        if ($record->exists) {
            $query->whereKeyNot($record->id);
        }

        if ($query->exists()) {
            self::rejectDuplicate($record);
        }
    }

    public static function rejectDuplicate(CatalogRecord $record): never
    {
        self::identity($record);

        if ($record instanceof CardRelation) {
            self::reject('target_card_id', 'catalog.duplicate_relation');
        }

        self::reject('key', 'catalog.duplicate_key');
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
        $fk = static fn (string $name): array => ['bail', 'required', 'integer', Rule::exists($table.$name, 'id')];
        $key = ['required', 'string', 'max:255', 'regex:/\A[a-z0-9]+(?:-[a-z0-9]+)*\z/'];
        $text = ['required', 'string', 'max:255'];
        $optionalText = ['nullable', 'string', 'max:255'];
        $longText = ['nullable', 'string'];
        $order = ['required', 'integer', 'between:0,2147483647'];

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
            default => throw new LogicException(__('validation.catalog.unknown_type')),
        };
    }

    private static function validateCard(Card $card): void
    {
        if (! $card->exists) {
            // A profile write and the first reference for a game must serialize.
            if ($card->game()->lockForUpdate()->first() === null) {
                self::reject('game_id', 'catalog.exists');
            }
        }
    }

    private static function validatePart(CardPart $part): void
    {
        $parent = $part->card();
        if (! $part->exists) {
            $parent->lockForUpdate();
        }
        $card = $parent->first();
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
        $parent = $ability->cardPart();
        if (! $ability->exists) {
            $parent->lockForUpdate();
        }
        $part = $parent->first();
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

    private static function deriveGame(CardRecord $record, int $gameId): void
    {
        $submitted = $record->getAttributes();
        if (array_key_exists('game_id', $submitted)
            && filter_var($submitted['game_id'], FILTER_VALIDATE_INT) !== $gameId) {
            self::reject('game_id', 'catalog.game_mismatch');
        }

        $record->game_id = $gameId;
        $record->unsetRelation('game');
    }

    private static function reject(string $field, string $message): never
    {
        throw ValidationException::withMessages([$field => __('validation.'.$message)]);
    }
}
