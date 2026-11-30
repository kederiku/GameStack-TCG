<?php

namespace App\Support\Cards;

final class CardTraitDimensions
{
    /** @return array<string, array{multiple: bool}> */
    public static function all(): array
    {
        return [
            'rarity' => ['multiple' => false],
            'finish' => ['multiple' => true],
            'texture' => ['multiple' => true],
            'pattern' => ['multiple' => true],
            'frame' => ['multiple' => false],
            'border' => ['multiple' => false],
            'stamp' => ['multiple' => true],
            'print_run' => ['multiple' => true],
            'security' => ['multiple' => true],
            'printed_signature' => ['multiple' => true],
        ];
    }
}
