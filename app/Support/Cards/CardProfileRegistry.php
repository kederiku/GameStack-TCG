<?php

namespace App\Support\Cards;

use App\Models\Game;
use InvalidArgumentException;

/**
 * @phpstan-import-type FieldKind from CardStructuredData
 *
 * @phpstan-type ProfileDefinition array{fields: array<string, FieldKind>, blocks: list<string>}
 */
final class CardProfileRegistry
{
    public const GENERIC = 'generic';

    /** @return list<string> */
    public function keys(): array
    {
        return array_keys($this->definitions());
    }

    public function get(string $key): CardProfile
    {
        $definition = $this->definitions()[$key] ?? throw new InvalidArgumentException("Unknown card profile [$key].");
        $fields = [];
        foreach ($definition['fields'] as $field => $kind) {
            $fields[$field] = ['key' => $field, 'kind' => $kind, 'label_key' => 'validation.card_profiles.fields.'.$field];
        }

        return new CardProfile($key, 1, $fields, $definition['blocks']);
    }

    public function forGame(Game $game): CardProfile
    {
        return $this->get($game->card_profile_key ?? self::GENERIC);
    }

    /** @return array<string, ProfileDefinition> */
    private function definitions(): array
    {
        /** @var array<string, ProfileDefinition> $definitions */
        $definitions = config('card-profiles');

        return $definitions;
    }
}
