<?php

namespace Database\Seeders\Cards;

use App\Support\Cards\CardStructuredData;
use App\Support\Catalog\CatalogRules;
use Illuminate\Validation\ValidationException;

/**
 * @phpstan-import-type Source from CardStructuredData
 * @phpstan-import-type CostComponent from CardStructuredData
 * @phpstan-import-type Measure from CardStructuredData
 * @phpstan-import-type Property from CardStructuredData
 * @phpstan-import-type PrintedFieldObservation from CardStructuredData
 * @phpstan-import-type PrintedTextObservation from CardStructuredData
 * @phpstan-import-type PrintedField from CardStructuredData
 * @phpstan-import-type PrintedSnapshot from CardStructuredData
 * @phpstan-import-type PrintedText from CardStructuredData
 * @phpstan-import-type Snapshot from RealCardManifest
 * @phpstan-import-type SnapshotField from RealCardManifest
 * @phpstan-import-type SnapshotText from RealCardManifest
 * @phpstan-import-type TextObservation from RealCardManifest
 *
 * @phpstan-type SourceInput array{url: string, organization: string, kind: 'publisher'|'observation', accessed_on: string, scope?: array{field?: string, language_code?: string, language_id?: int, market_id?: int, period?: string}}
 */
final class CardSeedData
{
    /**
     * @param  list<SourceInput>  $sources
     * @param  array<string, int>  $languageIds
     * @return list<Source>
     */
    public static function sources(array $sources, array $languageIds, string $fallback): array
    {
        $languages = self::languageIndex($languageIds);
        $resolved = [];
        foreach ($sources as $index => $source) {
            $scope = $source['scope'] ?? [];
            $id = $scope['language_id'] ?? null;
            if ($id !== null && ! in_array($id, $languages, true)) {
                throw ValidationException::withMessages(["sources.$index.scope.language_id" => __('validation.catalog.exists')]);
            }

            if (isset($scope['language_code'])) {
                $language = self::languageId($languages, $scope['language_code'], "sources.$index.scope.language_code");
                if ($id !== null && $id !== $language) {
                    throw ValidationException::withMessages(["sources.$index.scope.language_code" => __('validation.same', [
                        'attribute' => 'language_code', 'other' => 'language_id',
                    ])]);
                }
                $id = $language;
            }

            $scope['language_id'] = $id ?? self::languageId($languages, $fallback, "sources.$index.scope.language_code");
            unset($scope['language_code']);
            $resolved[] = [...$source, 'scope' => $scope];
        }

        return $resolved;
    }

    /**
     * @param  Snapshot  $snapshot
     * @param  array<string, int>  $languageIds
     * @return PrintedSnapshot
     */
    public static function snapshot(array $snapshot, array $languageIds): array
    {
        $languages = self::languageIndex($languageIds);
        $fields = [];
        foreach ($snapshot['fields'] as $name => $field) {
            $fields[$name] = $field['status'] === 'known'
                ? ['status' => 'known', 'value' => self::field($field['value'], $languages, "snapshot.fields.$name.value")]
                : $field;
        }

        $blocks = $snapshot['blocks'];
        $printedBlocks = [];
        if ($blocks['status'] === 'known') {
            foreach ($blocks['value'] as $index => $block) {
                $path = "snapshot.blocks.value.$index";
                $printedBlocks[] = [
                    ...$block,
                    'title' => self::textObservation($block['title'], $languages, "$path.title.value"),
                    'text' => self::textObservation($block['text'], $languages, "$path.text.value"),
                ];
            }
        }

        /** @var array<string, PrintedFieldObservation> $fields */
        return [
            'version' => $snapshot['version'],
            'fields' => $fields,
            'blocks' => $blocks['status'] === 'known' ? ['status' => 'known', 'value' => $printedBlocks] : $blocks,
        ];
    }

    /**
     * @param  SnapshotField  $field
     * @param  array<string, int>  $languages
     * @return PrintedField
     */
    private static function field(array|bool|int|string $field, array $languages, string $path): array|bool|int|string
    {
        if (! is_array($field)) {
            return $field;
        }
        // The manifest validates homogeneous lists. Only transcriptions have a language code.
        if (isset($field[0]['language_code'])) {
            /** @var SnapshotText $field */
            return self::text($field, $languages, $path);
        }

        /** @var list<CostComponent>|list<Measure>|list<Property> $field */
        return $field;
    }

    /**
     * @param  TextObservation  $observation
     * @param  array<string, int>  $languages
     * @return PrintedTextObservation
     */
    private static function textObservation(array $observation, array $languages, string $path): array
    {
        return $observation['status'] === 'known'
            ? ['status' => 'known', 'value' => self::text($observation['value'], $languages, $path)]
            : $observation;
    }

    /**
     * @param  SnapshotText  $texts
     * @param  array<string, int>  $languages
     * @return PrintedText
     */
    private static function text(array $texts, array $languages, string $path): array
    {
        $translated = [];
        foreach ($texts as $index => $entry) {
            $translated[] = [
                'language_id' => self::languageId($languages, $entry['language_code'], "$path.$index.language_code"),
                'text' => $entry['text'],
            ];
        }

        return $translated;
    }

    /**
     * @param  array<string, int>  $languageIds
     * @return array<string, int>
     */
    private static function languageIndex(array $languageIds): array
    {
        $languages = [];
        foreach ($languageIds as $code => $id) {
            $canonical = CatalogRules::languageCode($code);
            if (isset($languages[$canonical]) && $languages[$canonical] !== $id) {
                throw ValidationException::withMessages(["languageIds.$code" => __('validation.distinct', ['attribute' => $code])]);
            }
            $languages[$canonical] = $id;
        }

        return $languages;
    }

    /** @param array<string, int> $languages */
    private static function languageId(array $languages, string $code, string $path): int
    {
        return $languages[CatalogRules::languageCode($code)]
            ?? throw ValidationException::withMessages([$path => __('validation.catalog.exists')]);
    }
}
