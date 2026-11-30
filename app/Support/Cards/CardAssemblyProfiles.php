<?php

namespace App\Support\Cards;

use InvalidArgumentException;

final class CardAssemblyProfiles
{
    private const SLOTS = [
        'v_union' => ['top-left', 'top-right', 'bottom-left', 'bottom-right'],
        'legend' => ['top', 'bottom'],
        'meld' => ['left', 'right'],
        'custom' => [],
    ];

    /** @return list<string> */
    public static function keys(): array
    {
        return array_keys(self::SLOTS);
    }

    /**
     * @param  list<string>  $customSlots
     * @return list<string>
     */
    public static function slots(string $profile, array $customSlots = []): array
    {
        return $profile === 'custom' ? $customSlots
            : (self::SLOTS[$profile] ?? throw new InvalidArgumentException("Unknown assembly profile [$profile]."));
    }
}
