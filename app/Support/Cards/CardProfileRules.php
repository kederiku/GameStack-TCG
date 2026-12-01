<?php

namespace App\Support\Cards;

use App\Models\CardAbility;
use App\Models\CardPart;
use App\Models\CardPrinting;
use App\Models\CardPrintingPart;
use Closure;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\In;
use Illuminate\Validation\ValidationException;

final class CardProfileRules
{
    public function __construct(private readonly CardProfileRegistry $profiles) {}

    public function validatePart(CardPart $part): void
    {
        $profile = $this->profiles->forGame($part->game);
        $attributes = $part->getAttributes();
        $json = $attributes['characteristics'] ?? null;
        $characteristics = CardStructuredData::decodeContainer($json, 'characteristics', list: false);
        $rules = [
            'profile_version' => ['required', 'integer', 'in:'.$profile->version],
            'characteristics' => ['present', 'array:'.implode(',', array_keys($profile->fields))],
        ];

        foreach ($profile->fields as $field) {
            $path = 'characteristics.'.$field['key'];
            $rules += CardStructuredData::fieldRules($path, $field['kind']);

            // Laravel skips ordinary type rules for blank strings.
            $value = $characteristics[$field['key']] ?? null;
            if (is_string($value) && trim($value) === '') {
                $rules[$path][] = 'required';
            }
        }

        $validator = Validator::make([
            'profile_version' => $attributes['profile_version'] ?? null,
            'characteristics' => $characteristics,
        ], $rules);
        CardStructuredData::checkJsonShapes($validator, $json, 'characteristics');
        $validator->validate();
    }

    public function validateAbility(CardAbility $ability): void
    {
        $profile = $this->profiles->forGame($ability->game);
        $json = $ability->getAttributes()['cost'] ?? null;
        $validator = Validator::make([
            'kind' => $ability->kind,
            'value' => $ability->value,
            'cost' => CardStructuredData::decodeContainer($json, 'cost', list: true),
        ], [
            'kind' => ['required', 'string', 'in:'.implode(',', $profile->blocks)],
            'value' => ['nullable', 'string', 'max:64'],
            ...CardStructuredData::fieldRules('cost', 'cost'),
            'cost' => ['present', 'array', 'list', 'max:30'],
        ]);
        CardStructuredData::checkJsonShapes($validator, $json, 'cost');
        $validator->validate();
    }

    public function validateSnapshot(CardPrintingPart $placement): void
    {
        $printing = $placement->printing()->first();
        if ($printing === null) {
            throw ValidationException::withMessages(['printing_id' => __('validation.catalog.exists')]);
        }
        $profile = $this->profiles->forGame($printing->game);
        $json = $placement->getAttributes()['printed_snapshot'] ?? null;
        $root = 'printed_snapshot';
        $snapshot = CardStructuredData::decodeContainer($json, $root, list: false);
        $fieldKinds = [
            'name' => 'text', 'subtitle' => 'text', 'types' => 'text', 'flavor_text' => 'long-text',
            ...array_diff_key(array_column($profile->fields, 'kind', 'key'), ['types' => true]),
        ];
        $fields = $snapshot['fields'] ?? null;
        $blocks = $snapshot['blocks'] ?? null;
        /** @var list<int> $languages */
        $languages = $printing->languages()->pluck('language_id')->values()->all();
        $unknownLanguage = $printing->language_mode === 'unknown';
        $rules = [
            $root => ['required', 'array:version,fields,blocks'],
            "$root.version" => ['required', 'integer:strict', 'in:1'],
            "$root.fields" => ['present', 'array:'.implode(',', array_keys($fieldKinds))],
            ...self::observationRules("$root.blocks", $blocks, [
                "$root.blocks.value" => ['array', 'list', 'max:100'],
                "$root.blocks.value.*" => ['required', 'array:kind,title,text,cost,value'],
                "$root.blocks.value.*.kind" => ['required', 'string', Rule::in($profile->blocks)],
            ]),
        ];

        foreach ($fieldKinds as $field => $kind) {
            if (! is_array($fields) || ! array_key_exists($field, $fields)) {
                continue;
            }

            $path = "$root.fields.$field";
            $valueRules = match ($kind) {
                'text', 'terms', 'long-text' => $this->textRules("$path.value", $kind, $languages, $unknownLanguage),
                default => CardStructuredData::fieldRules("$path.value", $kind),
            };
            $rules += self::observationRules($path, $fields[$field], $valueRules);
        }

        $blockList = is_array($blocks) && ($blocks['status'] ?? null) === 'known' ? ($blocks['value'] ?? null) : null;
        if (is_array($blockList) && array_is_list($blockList)) {
            foreach (array_slice($blockList, 0, 100) as $index => $block) {
                if (! is_array($block)) {
                    continue;
                }
                $path = "$root.blocks.value.$index";
                foreach (['title' => 'text', 'text' => 'long-text', 'cost' => 'cost', 'value' => 'symbol'] as $field => $kind) {
                    $key = "$path.$field";
                    $valueRules = in_array($kind, ['text', 'long-text'], true)
                        ? $this->textRules("$key.value", $kind, $languages, $unknownLanguage)
                        : CardStructuredData::fieldRules("$key.value", $kind);
                    $rules += self::observationRules($key, $block[$field] ?? null, $valueRules);
                }
            }
        }

        $validator = Validator::make([$root => $snapshot], $rules);
        CardStructuredData::checkJsonShapes($validator, $json, $root);
        $validator->validate();
    }

    public static function usesPrintedLanguage(CardPrinting $printing, ?int $languageId): bool
    {
        // The closed transcription schema uses language_id only in printed text entries.
        return $printing->placements()->whereRaw(
            "jsonb_path_exists(printed_snapshot, '$.**.language_id ? (@ == \$language)', jsonb_build_object('language', CAST(? AS bigint)))",
            [$languageId],
        )->exists();
    }

    /**
     * @param  array<string, list<In|string|Closure>>  $valueRules
     * @return array<string, list<In|string|Closure>>
     */
    public static function observationRules(string $path, mixed $observation, array $valueRules, bool $allowUnknown = true): array
    {
        $known = is_array($observation) && ($observation['status'] ?? null) === 'known';
        $rules = [
            $path => ['required', $known ? 'array:status,value' : 'array:status'],
            "$path.status" => ['required', 'string', $allowUnknown ? 'in:known,absent,unknown' : 'in:known,absent'],
        ];
        if (! $known) {
            return $rules;
        }

        $value = $observation['value'] ?? null;
        $valuePath = "$path.value";
        $presence = $value === null || (is_string($value) && trim($value) === '') ? 'required' : 'present';
        $valueRules[$valuePath] = [$presence, ...array_filter($valueRules[$valuePath], static fn (mixed $rule): bool => $rule !== 'nullable')];

        return $rules + $valueRules;
    }

    /**
     * @param  list<int>  $languages
     * @return array<string, list<In|string>>
     */
    private function textRules(string $path, string $kind, array $languages, bool $unknownLanguage): array
    {
        return [
            $path => ['array', 'list', 'min:1', 'max:100'],
            "$path.*" => ['required', 'array:language_id,text'],
            "$path.*.language_id" => ['present', $unknownLanguage ? 'nullable' : 'required', 'integer:strict', Rule::in($languages)],
            "$path.*.text" => ['required', 'string', $kind === 'long-text' ? 'max:10000' : 'max:255'],
        ];
    }
}
