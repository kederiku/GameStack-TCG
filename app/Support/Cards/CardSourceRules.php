<?php

namespace App\Support\Cards;

use Illuminate\Database\Connection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

final class CardSourceRules
{
    public static function validate(mixed $input, ?string $connection = null): void
    {
        $json = is_array($input) ? json_encode($input, JSON_THROW_ON_ERROR | JSON_PRESERVE_ZERO_FRACTION) : $input;
        $sources = CardStructuredData::decodeContainer($json, 'sources', list: true);
        $validator = Validator::make(['sources' => $sources], [
            'sources' => ['present', 'array', 'list', 'max:30'],
            'sources.*' => ['required', 'array:url,organization,kind,accessed_on,scope'],
            'sources.*.url' => ['required', 'string', 'url:http,https', 'max:2048'],
            'sources.*.organization' => ['required', 'string', 'max:255'],
            'sources.*.kind' => ['required', 'string', 'in:publisher,observation'],
            'sources.*.accessed_on' => ['required', 'string', 'date_format:Y-m-d'],
            'sources.*.scope' => ['sometimes', 'array:field,language_id,market_id,period'],
            'sources.*.scope.field' => ['sometimes', 'required', 'string', 'max:255'],
            'sources.*.scope.language_id' => ['bail', 'sometimes', 'required', 'integer:strict', 'min:1', Rule::exists($connection === null ? 'languages' : $connection.'.languages', 'id')],
            'sources.*.scope.market_id' => ['sometimes', 'required', 'integer:strict', 'min:1'],
            'sources.*.scope.period' => ['sometimes', 'required', 'string', 'max:255'],
        ]);

        CardStructuredData::checkJsonShapes($validator, $json, 'sources');
        $validator->validate();

        $markets = array_column(array_column($sources, 'scope'), 'market_id');
        if ($markets !== []) {
            // Card writers already hold their graph locks. Market deletion takes only the market
            // row lock and checks usage without locking card rows. Concurrent writers can share it.
            $found = DB::connection($connection)->table('markets')->whereIntegerInRaw('id', $markets)
                ->orderBy('id')->lock('for key share')->pluck('id')->all();
            foreach ($sources as $index => $source) {
                if (isset($source['scope']['market_id']) && ! in_array($source['scope']['market_id'], $found, true)) {
                    throw ValidationException::withMessages(["sources.$index.scope.market_id" => __('validation.catalog.exists')]);
                }
            }
        }
    }

    /** @param 'market_id'|'language_id' $field */
    public static function usesScope(Connection $connection, string $field, int $id): bool
    {
        foreach (['cards', 'card_relations', 'card_printings', 'card_printing_relations', 'card_distributions', 'card_assemblies', 'card_images'] as $table) {
            if ($connection->table($table)->whereJsonContains('sources', [['scope' => [$field => $id]]])->exists()) {
                return true;
            }
        }

        return false;
    }
}
