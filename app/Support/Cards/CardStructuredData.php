<?php

namespace App\Support\Cards;

use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Validator;
use LogicException;
use stdClass;

/**
 * @phpstan-type Source array{url: string, organization: string, kind: 'publisher'|'observation', accessed_on: string, scope?: array{field?: string, language_id?: int, market_id?: int, period?: string}}
 * @phpstan-type ExternalReference array{kind: string, identifier: string, url?: string}
 * @phpstan-type CostComponent array{kind: 'resource'|'action'|'condition', symbol: string, quantity: ?string, condition?: ?string}
 * @phpstan-type Measure array{type: string, value: string}
 * @phpstan-type Property array{label: string, value: string, unit?: string}
 * @phpstan-type FieldKind 'text'|'symbol'|'integer'|'decimal'|'boolean'|'terms'|'cost'|'measures'|'properties'
 * @phpstan-type ProfileField array{key: string, kind: FieldKind, label_key: string}
 * @phpstan-type ProfileValue null|bool|int|string|list<string>|list<CostComponent>|list<Measure>|list<Property>
 * @phpstan-type PrintedText list<array{language_id: ?int, text: string}>
 * @phpstan-type UnrecordedObservation array{status: 'absent'|'unknown'}
 * @phpstan-type PrintedField bool|int|string|PrintedText|list<CostComponent>|list<Measure>|list<Property>
 * @phpstan-type PrintedTextObservation UnrecordedObservation|array{status: 'known', value: PrintedText}
 * @phpstan-type PrintedFieldObservation UnrecordedObservation|array{status: 'known', value: PrintedField}
 * @phpstan-type PrintedBlock array{kind: string, title: PrintedTextObservation, text: PrintedTextObservation, cost: UnrecordedObservation|array{status: 'known', value: list<CostComponent>}, value: UnrecordedObservation|array{status: 'known', value: string}}
 * @phpstan-type PrintedSnapshot array{version: 1, fields: array<string, PrintedFieldObservation>, blocks: UnrecordedObservation|array{status: 'known', value: list<PrintedBlock>}}
 */
final class CardStructuredData
{
    /** @return array<array-key, mixed> */
    public static function decodeContainer(mixed $json, string $field, bool $list): array
    {
        // Associative decoding alone turns both empty objects and lists into [].
        $opening = $list ? '[' : '{';
        $value = is_string($json) && str_starts_with(ltrim($json), $opening) ? json_decode($json, true) : null;
        if (! is_array($value)) {
            throw ValidationException::withMessages([$field => __('validation.array', ['attribute' => $field])]);
        }

        return $value;
    }

    public static function checkJsonShapes(Validator $validator, mixed $json, string $field): void
    {
        if (! is_string($json)) {
            return;
        }

        // Reuse the expanded validation paths, but inspect the original JSON containers.
        $original = [$field => json_decode($json)];
        $validator->after(static function (Validator $validator) use ($original, $field): void {
            foreach ($validator->getRules() as $path => $rules) {
                if ($path !== $field && ! str_starts_with($path, $field.'.')) {
                    continue;
                }

                $value = data_get($original, $path);
                if ($value === null) {
                    continue;
                }

                if (is_string($value) && trim($value) === '') {
                    self::validateBlankString($validator, $path, $value, $rules);
                }

                $expectsList = in_array('list', $rules, true);
                $expectsObject = preg_grep('/\Aarray:/', array_filter($rules, 'is_string')) !== [];
                if (($expectsList && ! is_array($value)) || ($expectsObject && ! $value instanceof stdClass)) {
                    $validator->errors()->add($path, __('validation.array', ['attribute' => $path]));
                }
            }
        });
    }

    /** @param list<mixed> $rules */
    private static function validateBlankString(Validator $validator, string $path, string $value, array $rules): void
    {
        // Laravel skips non-implicit type and length rules for blank strings.
        if (in_array('integer:strict', $rules, true)) {
            $validator->errors()->add($path, __('validation.integer', ['attribute' => $path]));
        }
        if (in_array('nullable', $rules, true) && in_array('string', $rules, true)) {
            foreach ($rules as $rule) {
                if (is_string($rule) && preg_match('/\Amax:(\d+)\z/', $rule, $limit) && mb_strlen($value) > (int) $limit[1]) {
                    $validator->errors()->add($path, __('validation.max.string', ['attribute' => $path, 'max' => $limit[1]]));
                }
            }
        }
    }

    /** @return array<string, list<string>> */
    public static function fieldRules(string $path, string $kind): array
    {
        $rules = match ($kind) {
            'text' => ['string', 'max:255'],
            'symbol' => ['string', 'max:64'],
            'integer' => ['integer:strict'],
            'decimal' => ['string', 'max:64', 'regex:/\A-?[0-9]+(?:\.[0-9]+)?\z/'],
            'boolean' => ['boolean:strict'],
            'terms', 'measures', 'properties' => ['array', 'list', 'max:100'],
            'cost' => ['array', 'list', 'max:30'],
            default => throw new LogicException("Unknown card field kind [$kind]."),
        };

        $items = match ($kind) {
            'terms' => ["$path.*" => ['required', 'string', 'max:255']],
            'cost' => [
                "$path.*" => ['required', 'array:kind,symbol,quantity,condition'],
                "$path.*.kind" => ['required', 'string', 'in:resource,action,condition'],
                "$path.*.symbol" => ['required', 'string', 'max:64'],
                "$path.*.quantity" => ['present', 'nullable', 'string', 'max:64'],
                "$path.*.condition" => ['sometimes', 'nullable', 'string', 'max:255'],
            ],
            'measures' => [
                "$path.*" => ['required', 'array:type,value'],
                "$path.*.type" => ['required', 'string', 'max:255'],
                "$path.*.value" => ['required', 'string', 'max:64'],
            ],
            'properties' => [
                "$path.*" => ['required', 'array:label,value,unit'],
                "$path.*.label" => ['required', 'string', 'max:255'],
                "$path.*.value" => ['required', 'string', 'max:255'],
                "$path.*.unit" => ['sometimes', 'required', 'string', 'max:64'],
            ],
            default => [],
        };

        return [$path => ['nullable', ...$rules], ...$items];
    }
}
