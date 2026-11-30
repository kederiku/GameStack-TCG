<?php

namespace App\Support\Localization;

use App\Models\Card;
use App\Models\CardAbility;
use App\Models\CardAssembly;
use App\Models\CardImage;
use App\Models\CardPart;
use App\Models\CardPrinting;
use App\Models\CardPrintingLanguage;
use App\Models\CardPrintingPart;
use App\Models\CardPrintingSide;
use App\Models\CardPrintingState;
use App\Models\CardRecord;
use App\Models\CardTraitTerm;
use App\Models\CardVariantGroup;
use App\Models\Catalog;
use App\Models\Expansion;
use App\Models\ExpansionRelease;
use App\Models\Game;
use App\Models\Language;
use App\Models\Market;
use App\Models\Series;
use App\Support\Catalog\CatalogRules;
use Illuminate\Database\Connection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

final class ContentLanguageUsage
{
    /**
     * @param  list<string>  $codes
     * @return list<string>
     */
    public static function orderedCodes(array $codes): array
    {
        $codes = array_values(array_unique(array_map(static fn (string $code): string => strtolower(CatalogRules::languageCode($code)), $codes)));
        sort($codes);

        return $codes;
    }

    /** @param list<string> $codes */
    public static function lock(array $codes, ?Connection $connection = null): void
    {
        $connection ??= DB::connection();
        foreach (self::orderedCodes($codes) as $code) {
            if ($connection->table('languages')->whereRaw('lower(code) = ?', [$code])->lockForUpdate()->first() === null) {
                throw ValidationException::withMessages(['locale' => __('validation.catalog.exists')]);
            }
        }
    }

    /** @return list<string> */
    public static function cardCodes(CardRecord $proposal): array
    {
        $ids = [];
        if ($proposal instanceof Card || $proposal instanceof CardPrintingLanguage) {
            $field = $proposal instanceof Card ? 'reference_language_id' : 'language_id';
            $id = $proposal->getAttribute($field);
            if ($id === null && $proposal->exists && ! array_key_exists($field, $proposal->getAttributes())) {
                $id = $proposal->newQuery()->whereKey((int) $proposal->getRawOriginal('id'))->value($field);
            }
            $ids[$field] = $id;
        }

        foreach ((array) $proposal->getAttribute('sources') as $index => $source) {
            $ids["sources.$index.scope.language_id"] = data_get($source, 'scope.language_id');
        }
        if ($proposal instanceof CardPrintingPart && is_array($proposal->getAttribute('printed_snapshot'))) {
            $snapshot = $proposal->printed_snapshot;
            array_walk_recursive($snapshot, static function (mixed $value, mixed $key) use (&$ids): void {
                if ($key === 'language_id' && is_int($value)) {
                    $ids[] = $value;
                }
            });
        }
        $validIds = array_filter($ids, fn (mixed $id): bool => filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) !== false);

        if ($validIds === []) {
            return [];
        }
        $codes = $proposal->getConnection()->table('languages')->whereIntegerInRaw('id', $validIds)->pluck('code', 'id');
        foreach ($validIds as $field => $id) {
            if (is_string($field) && str_starts_with($field, 'sources.') && ! $codes->has($id)) {
                throw ValidationException::withMessages([$field => __('validation.catalog.exists')]);
            }
        }

        return array_values($codes->all());
    }

    public static function assertDeletable(Language $language): void
    {
        $code = CatalogRules::languageCode($language->code);
        if (in_array($code, array_map(CatalogRules::languageCode(...), array_keys(Locales::all())), true)) {
            self::reject();
        }
        foreach (['cards' => 'reference_language_id', 'card_printing_languages' => 'language_id'] as $table => $column) {
            if ($language->getConnection()->table($table)->where($column, $language->id)->exists()) {
                self::reject();
            }
        }
        foreach (['cards', 'card_relations', 'card_printings', 'card_printing_relations', 'card_distributions', 'card_assemblies', 'card_images'] as $table) {
            if ($language->getConnection()->table($table)->whereJsonContains('sources', [['scope' => ['language_id' => $language->id]]])->exists()) {
                self::reject();
            }
        }
        foreach ([
            Game::class, Catalog::class, Series::class, Expansion::class, Market::class, ExpansionRelease::class,
            Card::class, CardPart::class, CardAbility::class, CardPrinting::class, CardVariantGroup::class,
            CardPrintingSide::class, CardPrintingState::class, CardTraitTerm::class, CardAssembly::class, CardImage::class,
        ] as $model) {
            $record = new $model;
            foreach (TranslationPatch::attributes($record) as $attribute) {
                // jsonb_exists includes present nulls. Identifiers are model-owned constants.
                if ($language->getConnection()->table($record->getTable())->whereJsonContainsKey($attribute.'->'.$code)->exists()) {
                    self::reject();
                }
            }
        }
    }

    private static function reject(): never
    {
        throw ValidationException::withMessages(['record' => __('validation.catalog.language_in_use')]);
    }
}
