<?php

namespace App\Support\Cards;

use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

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
    }
}
