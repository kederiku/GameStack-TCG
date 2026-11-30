<?php

namespace App\Support\Cards;

use App\Models\CardAbility;
use App\Models\CardPart;
use Illuminate\Support\Facades\Validator;

final class CardProfileRules
{
    public function __construct(private readonly CardProfileRegistry $profiles) {}

    public function validatePart(CardPart $part): void
    {
        $profile = $this->profiles->forGame($part->game);
        $characteristics = $part->getAttribute('characteristics');
        $rules = [
            'profile_version' => ['required', 'integer', 'in:'.$profile->version],
            'characteristics' => ['present', 'array:'.implode(',', array_keys($profile->fields))],
        ];

        foreach ($profile->fields as $field) {
            $path = 'characteristics.'.$field['key'];
            $rules += CardStructuredData::fieldRules($path, $field['kind']);

            // Laravel skips ordinary type rules for blank strings.
            $value = is_array($characteristics) ? ($characteristics[$field['key']] ?? null) : null;
            if (is_string($value) && trim($value) === '') {
                $rules[$path][] = 'required';
            }
        }

        Validator::make([
            'profile_version' => $part->getAttributes()['profile_version'] ?? null,
            'characteristics' => $characteristics,
        ], $rules)->validate();
    }

    public function validateAbility(CardAbility $ability): void
    {
        $profile = $this->profiles->forGame($ability->game);
        Validator::make([
            'kind' => $ability->kind,
            'value' => $ability->value,
            'cost' => $ability->getAttribute('cost'),
        ], [
            'kind' => ['required', 'string', 'in:'.implode(',', $profile->blocks)],
            'value' => ['nullable', 'string', 'max:64'],
            ...CardStructuredData::fieldRules('cost', 'cost'),
            'cost' => ['present', 'array', 'list', 'max:30'],
        ])->validate();
    }
}
