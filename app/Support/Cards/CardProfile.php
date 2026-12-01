<?php

namespace App\Support\Cards;

/**
 * @phpstan-import-type ProfileField from CardStructuredData
 */
final readonly class CardProfile
{
    /**
     * @param  array<string, ProfileField>  $fields
     * @param  list<string>  $blocks
     */
    public function __construct(
        public string $key,
        public int $version,
        public array $fields,
        public array $blocks,
    ) {}
}
