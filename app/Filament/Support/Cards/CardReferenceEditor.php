<?php

namespace App\Filament\Support\Cards;

use App\Actions\Cards\CardCopyData;
use App\Filament\Support\Catalog\CatalogActions;
use App\Filament\Support\Catalog\CatalogFields;
use App\Filament\Support\Catalog\TranslationFields;
use App\Models\Card;
use App\Models\CardAbility;
use App\Models\CardPart;
use App\Models\CardRecord;
use App\Models\Game;
use App\Support\Catalog\CatalogRules;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

/** @phpstan-type PartBaseline array{id: int, part: array<string, mixed>, abilities: array<int, array<string, mixed>>} */
final class CardReferenceEditor
{
    /** @param array<string, mixed> $data */
    public static function create(array $data): Card
    {
        Gate::authorize('create', Card::class);
        $card = new Card;
        $gameId = CatalogFields::positiveId($data['game_id'] ?? null);
        $parts = Arr::pull($data, 'parts', []);
        $inputs = [[$card, $data]];
        foreach ($parts as $part) {
            $inputs = [...$inputs, ...self::partInputs(new CardPart, $part)];
        }

        return $card->getConnection()->transaction(function () use ($card, $data, $gameId, $parts, $inputs): Card {
            $read = static function () use ($gameId): array {
                $game = $gameId === null ? null : Game::query()->find($gameId);

                return $game === null ? [] : [$game];
            };
            CatalogActions::withFieldErrors('data', fn () => self::lock($card, $read, $inputs), ['record' => 'game_id', 'locale' => 'name']);
            $saved = self::saveWithKey($card, $data, 'data');
            $position = 0;
            foreach ($parts as $key => $part) {
                $abilities = Arr::pull($part, 'abilities', []);
                $path = 'data.parts.'.$key;
                $savedPart = self::saveWithKey($saved->parts()->make(), [
                    ...self::partChanges($part, []),
                    'name' => filled($part['name'] ?? null) ? $part['name'] : $saved->name,
                    'sort_order' => $position++,
                ], $path, ['card_id' => 'name']);
                self::saveAbilities($savedPart, $abilities, [], $path);
            }

            return $saved;
        });
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  PartBaseline|null  $baseline
     */
    public static function savePart(Card $owner, CardPart $part, array $data, string $path, ?array $baseline = null): CardPart
    {
        Gate::authorize('update', $owner);
        if ($part->card_id !== $owner->id || ($part->exists && ($baseline['id'] ?? null) !== $part->id)) {
            throw ValidationException::withMessages([$path.'.name' => __('catalog.cards.graph_changed')]);
        }
        $abilities = Arr::pull($data, 'abilities', []);
        $data = self::partChanges($data, $baseline['part'] ?? []);
        $before = $baseline['abilities'] ?? [];
        $inputs = self::partInputs($part, [...$data, 'abilities' => $abilities]);

        $saved = $owner->getConnection()->transaction(function () use ($owner, $part, $data, $abilities, $before, $inputs, $path): CardPart {
            $read = static function () use ($owner, $part): array {
                $card = $owner->newQuery()->findOrFail($owner->id);
                if (! $part->exists) {
                    return [$card];
                }
                $current = $card->parts()->find($part->id);
                if ($current === null) {
                    throw ValidationException::withMessages(['record' => __('catalog.cards.graph_changed')]);
                }

                return [$card, $current, ...$current->abilities()->orderBy('id')->get()->all()];
            };
            CatalogActions::withFieldErrors($path, fn () => self::lock($owner, $read, $inputs), ['record' => 'name', 'locale' => 'name']);
            $saved = self::saveWithKey(clone $part, $data, $path, ['lock_version' => 'name', 'card_id' => 'name']);
            self::saveAbilities($saved, $abilities, $before, $path);

            return $saved;
        });

        if (! $part->exists) {
            return $saved;
        }
        $part->setRawAttributes($saved->getAttributes(), sync: true);
        $part->unsetRelations();

        return $part;
    }

    /** @return PartBaseline */
    public static function baseline(CardPart $part): array
    {
        return [
            'id' => $part->id,
            'part' => self::partState($part),
            'abilities' => $part->abilities()->orderBy('sort_order')->orderBy('id')->get()
                ->mapWithKeys(fn (CardAbility $ability): array => [$ability->id => [
                    ...Arr::only($ability->attributesToArray(), ['key', 'kind', 'name', 'reference_text', 'value', 'cost', 'lock_version']),
                    'id' => $ability->id,
                ]])->all(),
        ];
    }

    /** @return array<string, mixed> */
    private static function partState(CardPart $part): array
    {
        return Arr::only($part->attributesToArray(), ['key', 'role', 'name', 'subtitle', 'reference_flavor_text', 'sort_order', 'characteristics', 'lock_version']);
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  array<string, mixed>  $before
     * @return array<string, mixed>
     */
    private static function partChanges(array $data, array $before): array
    {
        $original = $before['characteristics'] ?? [];
        $characteristics = $data['characteristics'] ?? [];
        foreach ($characteristics as $key => $value) {
            if ($value === null || $value === '' || $value === []) {
                if (array_key_exists($key, $original)) {
                    $characteristics[$key] = $original[$key] === null ? null : $value;
                } else {
                    unset($characteristics[$key]);
                }
            }
        }
        $data['characteristics'] = $characteristics;
        if ($before === []) {
            unset($data['lock_version']);

            return $data;
        }

        return [...self::changes($data, $before), 'lock_version' => $before['lock_version']];
    }

    /**
     * @param  array<string, array<string, mixed>>|array<int, array<string, mixed>>  $inputs
     * @param  array<int, array<string, mixed>>  $before
     */
    private static function saveAbilities(CardPart $part, array $inputs, array $before, string $path): void
    {
        $records = $part->abilities()->orderBy('sort_order')->orderBy('id')->get()->keyBy('id');
        $order = [];
        $seen = [];
        foreach ($inputs as $key => $input) {
            $id = CatalogFields::positiveId($input['id'] ?? null);
            if (($id === null && filled($input['id'] ?? null))
                || ($id !== null && (! isset($before[$id]) || isset($seen[$id])))) {
                throw ValidationException::withMessages([$path.'.abilities' => __('catalog.cards.graph_changed')]);
            }
            $order[$key] = $id;
            if ($id !== null) {
                $seen[$id] = true;
            }
        }
        $reordered = array_values($order) !== array_keys($before);
        if ($reordered && array_keys($before) !== $records->keys()->all()) {
            throw ValidationException::withMessages([$path.'.abilities' => __('catalog.cards.version_conflict')]);
        }

        foreach (array_diff_key($before, $seen) as $id => $original) {
            $record = $records[$id];
            Gate::authorize('delete', $record);
            CatalogActions::withFieldErrors($path, static function () use ($record, $original): void {
                if (! $record->delete($original['lock_version'])) {
                    throw ValidationException::withMessages(['abilities' => __('validation.cards.delete_cancelled')]);
                }
            }, ['lock_version' => 'abilities']);
        }

        $position = 0;
        foreach ($inputs as $key => $input) {
            $id = $order[$key];
            unset($input['id'], $input['lock_version']);
            $record = $id === null ? $part->abilities()->make() : ($records[$id] ?? null);
            if ($id !== null) {
                $input = self::changes($input, $before[$id]);
                if (TranslationFields::patchLocale($record ?? new CardAbility, $input) === null) {
                    unset($input['translation']);
                }
            }
            if ($record === null) {
                // An untouched row can disappear while another administrator edits this part.
                if ($input !== []) {
                    throw ValidationException::withMessages([$path.'.abilities' => __('catalog.cards.graph_changed')]);
                }

                continue;
            }
            if ($reordered) {
                $input['sort_order'] = $position++;
            }
            if ($id !== null) {
                if ($input === []) {
                    continue;
                }
                $input['lock_version'] = $before[$id]['lock_version'];
            }
            self::saveWithKey($record, $input, $path.'.abilities.'.$key, ['lock_version' => 'kind', 'card_part_id' => 'kind']);
        }
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  array<string, mixed>  $original
     * @return array<string, mixed>
     */
    private static function changes(array $data, array $original): array
    {
        return array_filter($data, static fn (mixed $value, string $key): bool => ! self::sameInput($value, $original[$key] ?? null), ARRAY_FILTER_USE_BOTH);
    }

    private static function sameInput(mixed $value, mixed $original): bool
    {
        if (! is_array($value) || ! is_array($original)) {
            return $value === $original;
        }
        if (array_is_list($value) !== array_is_list($original)) {
            return false;
        }
        // PostgreSQL JSONB may reorder object keys. A blank optional input may also add a null member.
        foreach (array_keys($value + $original) as $key) {
            if (! self::sameInput($value[$key] ?? null, $original[$key] ?? null)) {
                return false;
            }
        }

        return true;
    }

    /** @template T of CardRecord
     * @param  T  $record
     * @param  array<string, mixed>  $data
     * @param  array<string, string>  $errorFields
     * @return T
     */
    private static function saveWithKey(CardRecord $record, array $data, string $path, array $errorFields = []): CardRecord
    {
        if (! $record->exists && blank($data['key'] ?? null)) {
            $data['key'] = CatalogRules::proposeKey($record, $data);
        }

        return CatalogActions::save($record, $data, $path, $errorFields);
    }

    /**
     * @param  array<string, mixed>  $data
     * @return list<array{CardRecord, array<string, mixed>}>
     */
    private static function partInputs(CardPart $part, array $data): array
    {
        $abilities = Arr::pull($data, 'abilities', []);
        $inputs = [[$part, $data]];
        foreach ($abilities as $ability) {
            $inputs[] = [new CardAbility, $ability];
        }

        return $inputs;
    }

    /**
     * @param  \Closure(): list<CardRecord|Game>  $read
     * @param  list<array{CardRecord, array<string, mixed>}>  $inputs
     */
    private static function lock(CardRecord $owner, \Closure $read, array $inputs): void
    {
        $proposals = [];
        $locales = [];
        foreach ($inputs as [$record, $data]) {
            $proposals[] = $record->newInstance(Arr::except($data, ['translation', 'id']));
            $locale = TranslationFields::patchLocale($record, $data);
            if ($locale !== null) {
                $locales[] = $locale;
            }
        }

        CardCopyData::lock($owner->getConnection(), $read, $proposals, $locales);
    }
}
