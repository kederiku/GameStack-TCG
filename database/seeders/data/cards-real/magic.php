<?php

// Définitions mécaniques réutilisées dans plusieurs éditions de ce jeu.
$sharedDefinitions = [
    'magic-dfec65a0-6fb6-463d-aa62-e84a427db217' => [
        'name' => 'Arahbo, the First Fang',
        'fields' => [
            'mana_cost' => [
                ['kind' => 'resource', 'symbol' => 'Generic', 'quantity' => '2'],
                ['kind' => 'resource', 'symbol' => 'W', 'quantity' => '1'],
            ],
            'mana_value' => '3',
            'colors' => ['W'],
            'color_identity' => ['W'],
            'supertypes' => ['Legendary'],
            'types' => ['Creature'],
            'subtypes' => ['Cat', 'Avatar'],
            'power' => '2',
            'toughness' => '2',
        ],
        'reference_flavor_text' => 'It\'s said all cats in the Multiverse trace their lineage back to him, from the meekest kitten to the mightiest lion.',
        'abilities' => [
            'text-1' => ['kind' => 'ability', 'reference_text' => 'Other Cats you control get +1/+1.'],
            'text-2' => [
                'kind' => 'ability',
                'reference_text' => 'Whenever Arahbo or another nontoken Cat you control enters, create a 1/1 white Cat creature token.',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://api.scryfall.com/cards/search?order=released&q=oracleid%3Adfec65a0-6fb6-463d-aa62-e84a427db217&unique=prints',
                'organization' => 'Scryfall',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'oracle_rules'],
            ],
        ],
        'external_references' => [
            [
                'kind' => 'scryfall-oracle',
                'identifier' => 'dfec65a0-6fb6-463d-aa62-e84a427db217',
                'url' => 'https://api.scryfall.com/cards/search?order=released&q=oracleid%3Adfec65a0-6fb6-463d-aa62-e84a427db217&unique=prints',
            ],
        ],
    ],
    'magic-1d4e7422-2e26-49ce-beef-08f61583089a' => [
        'name' => 'Armasaur Guide',
        'fields' => [
            'mana_cost' => [
                ['kind' => 'resource', 'symbol' => 'Generic', 'quantity' => '4'],
                ['kind' => 'resource', 'symbol' => 'W', 'quantity' => '1'],
            ],
            'mana_value' => '5',
            'colors' => ['W'],
            'color_identity' => ['W'],
            'types' => ['Creature'],
            'subtypes' => ['Dinosaur'],
            'power' => '4',
            'toughness' => '4',
        ],
        'reference_flavor_text' => 'The armasaur was skittish about the lanterns, until it noticed the captivating dance of its shadow along the walls.',
        'abilities' => [
            'text-1' => ['kind' => 'ability', 'reference_text' => 'Vigilance (Attacking doesn\'t cause this creature to tap.)'],
            'text-2' => [
                'kind' => 'ability',
                'reference_text' => 'Whenever you attack with three or more creatures, put a +1/+1 counter on target creature you control.',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://api.scryfall.com/cards/search?order=released&q=oracleid%3A1d4e7422-2e26-49ce-beef-08f61583089a&unique=prints',
                'organization' => 'Scryfall',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'oracle_rules'],
            ],
        ],
        'external_references' => [
            [
                'kind' => 'scryfall-oracle',
                'identifier' => '1d4e7422-2e26-49ce-beef-08f61583089a',
                'url' => 'https://api.scryfall.com/cards/search?order=released&q=oracleid%3A1d4e7422-2e26-49ce-beef-08f61583089a&unique=prints',
            ],
        ],
    ],
    'magic-4f1b68d7-7d16-4bb1-af5f-f1708b23ca73' => [
        'name' => 'Celestial Armor',
        'fields' => [
            'mana_cost' => [
                ['kind' => 'resource', 'symbol' => 'Generic', 'quantity' => '2'],
                ['kind' => 'resource', 'symbol' => 'W', 'quantity' => '1'],
            ],
            'mana_value' => '3',
            'colors' => ['W'],
            'color_identity' => ['W'],
            'types' => ['Artifact'],
            'subtypes' => ['Equipment'],
        ],
        'abilities' => [
            'text-1' => [
                'kind' => 'ability',
                'reference_text' => 'Flash (You may cast this spell any time you could cast an instant.)',
            ],
            'text-2' => [
                'kind' => 'ability',
                'reference_text' => 'When this Equipment enters, attach it to target creature you control. That creature gains hexproof and indestructible until end of turn.',
            ],
            'text-3' => ['kind' => 'ability', 'reference_text' => 'Equipped creature gets +2/+0 and has flying.'],
            'text-4' => [
                'kind' => 'ability',
                'reference_text' => 'Equip {3}{W} ({3}{W}: Attach to target creature you control. Equip only as a sorcery.)',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://api.scryfall.com/cards/search?order=released&q=oracleid%3A4f1b68d7-7d16-4bb1-af5f-f1708b23ca73&unique=prints',
                'organization' => 'Scryfall',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'oracle_rules'],
            ],
        ],
        'external_references' => [
            [
                'kind' => 'scryfall-oracle',
                'identifier' => '4f1b68d7-7d16-4bb1-af5f-f1708b23ca73',
                'url' => 'https://api.scryfall.com/cards/search?order=released&q=oracleid%3A4f1b68d7-7d16-4bb1-af5f-f1708b23ca73&unique=prints',
            ],
        ],
    ],
    'magic-291c7abf-9d64-4ba0-ae21-e3459edc9a95' => [
        'name' => 'Crystal Barricade',
        'fields' => [
            'mana_cost' => [
                ['kind' => 'resource', 'symbol' => 'Generic', 'quantity' => '1'],
                ['kind' => 'resource', 'symbol' => 'W', 'quantity' => '1'],
            ],
            'mana_value' => '2',
            'colors' => ['W'],
            'color_identity' => ['W'],
            'types' => ['Artifact', 'Creature'],
            'subtypes' => ['Wall'],
            'power' => '0',
            'toughness' => '4',
        ],
        'reference_flavor_text' => "\"Good as new!\"\n—Krek, daysquad captain",
        'abilities' => [
            'text-1' => ['kind' => 'ability', 'reference_text' => 'Defender (This creature can\'t attack.)'],
            'text-2' => [
                'kind' => 'ability',
                'reference_text' => 'You have hexproof. (You can\'t be the target of spells or abilities your opponents control.)',
            ],
            'text-3' => [
                'kind' => 'ability',
                'reference_text' => 'Prevent all noncombat damage that would be dealt to other creatures you control.',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://api.scryfall.com/cards/search?order=released&q=oracleid%3A291c7abf-9d64-4ba0-ae21-e3459edc9a95&unique=prints',
                'organization' => 'Scryfall',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'oracle_rules'],
            ],
        ],
        'external_references' => [
            [
                'kind' => 'scryfall-oracle',
                'identifier' => '291c7abf-9d64-4ba0-ae21-e3459edc9a95',
                'url' => 'https://api.scryfall.com/cards/search?order=released&q=oracleid%3A291c7abf-9d64-4ba0-ae21-e3459edc9a95&unique=prints',
            ],
        ],
    ],
    'magic-fe1556cc-32d0-4e51-bb15-f3fce669a5e1' => [
        'name' => 'Arcane Epiphany',
        'fields' => [
            'mana_cost' => [
                ['kind' => 'resource', 'symbol' => 'Generic', 'quantity' => '3'],
                ['kind' => 'resource', 'symbol' => 'U', 'quantity' => '1'],
                ['kind' => 'resource', 'symbol' => 'U', 'quantity' => '1'],
            ],
            'mana_value' => '5',
            'colors' => ['U'],
            'color_identity' => ['U'],
            'types' => ['Instant'],
        ],
        'reference_flavor_text' => 'For years, the tome pulsed with forgotten spells and secrets, hungry for a mind strong enough to read it.',
        'abilities' => [
            'text-1' => ['kind' => 'ability', 'reference_text' => 'This spell costs {1} less to cast if you control a Wizard.'],
            'text-2' => ['kind' => 'ability', 'reference_text' => 'Draw three cards.'],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://api.scryfall.com/cards/search?order=released&q=oracleid%3Afe1556cc-32d0-4e51-bb15-f3fce669a5e1&unique=prints',
                'organization' => 'Scryfall',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'oracle_rules'],
            ],
        ],
        'external_references' => [
            [
                'kind' => 'scryfall-oracle',
                'identifier' => 'fe1556cc-32d0-4e51-bb15-f3fce669a5e1',
                'url' => 'https://api.scryfall.com/cards/search?order=released&q=oracleid%3Afe1556cc-32d0-4e51-bb15-f3fce669a5e1&unique=prints',
            ],
        ],
    ],
    'magic-28045b32-4c1a-40e5-a15d-524d0f8fe6ec' => [
        'name' => 'Archmage of Runes',
        'fields' => [
            'mana_cost' => [
                ['kind' => 'resource', 'symbol' => 'Generic', 'quantity' => '3'],
                ['kind' => 'resource', 'symbol' => 'U', 'quantity' => '1'],
                ['kind' => 'resource', 'symbol' => 'U', 'quantity' => '1'],
            ],
            'mana_value' => '5',
            'colors' => ['U'],
            'color_identity' => ['U'],
            'types' => ['Creature'],
            'subtypes' => ['Giant', 'Wizard'],
            'power' => '3',
            'toughness' => '6',
        ],
        'reference_flavor_text' => 'He\'s so intent on his study that others think him frozen in place.',
        'abilities' => [
            'text-1' => ['kind' => 'ability', 'reference_text' => 'Instant and sorcery spells you cast cost {1} less to cast.'],
            'text-2' => ['kind' => 'ability', 'reference_text' => 'Whenever you cast an instant or sorcery spell, draw a card.'],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://api.scryfall.com/cards/search?order=released&q=oracleid%3A28045b32-4c1a-40e5-a15d-524d0f8fe6ec&unique=prints',
                'organization' => 'Scryfall',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'oracle_rules'],
            ],
        ],
        'external_references' => [
            [
                'kind' => 'scryfall-oracle',
                'identifier' => '28045b32-4c1a-40e5-a15d-524d0f8fe6ec',
                'url' => 'https://api.scryfall.com/cards/search?order=released&q=oracleid%3A28045b32-4c1a-40e5-a15d-524d0f8fe6ec&unique=prints',
            ],
        ],
    ],
    'magic-4e473298-0b67-42b8-90a8-3bcdd73da473' => [
        'name' => 'Bigfin Bouncer',
        'fields' => [
            'mana_cost' => [
                ['kind' => 'resource', 'symbol' => 'Generic', 'quantity' => '3'],
                ['kind' => 'resource', 'symbol' => 'U', 'quantity' => '1'],
            ],
            'mana_value' => '4',
            'colors' => ['U'],
            'color_identity' => ['U'],
            'types' => ['Creature'],
            'subtypes' => ['Shark', 'Pirate'],
            'power' => '3',
            'toughness' => '2',
        ],
        'reference_flavor_text' => '"You know how to swim, don\'t ya, chum?"',
        'abilities' => [
            'text-1' => [
                'kind' => 'ability',
                'reference_text' => 'When this creature enters, return target creature an opponent controls to its owner\'s hand.',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://api.scryfall.com/cards/search?order=released&q=oracleid%3A4e473298-0b67-42b8-90a8-3bcdd73da473&unique=prints',
                'organization' => 'Scryfall',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'oracle_rules'],
            ],
        ],
        'external_references' => [
            [
                'kind' => 'scryfall-oracle',
                'identifier' => '4e473298-0b67-42b8-90a8-3bcdd73da473',
                'url' => 'https://api.scryfall.com/cards/search?order=released&q=oracleid%3A4e473298-0b67-42b8-90a8-3bcdd73da473&unique=prints',
            ],
        ],
    ],
    'magic-68cc5065-0514-4adf-885f-da554e1db00a' => [
        'name' => 'Abyssal Harvester',
        'fields' => [
            'mana_cost' => [
                ['kind' => 'resource', 'symbol' => 'Generic', 'quantity' => '1'],
                ['kind' => 'resource', 'symbol' => 'B', 'quantity' => '1'],
                ['kind' => 'resource', 'symbol' => 'B', 'quantity' => '1'],
            ],
            'mana_value' => '3',
            'colors' => ['B'],
            'color_identity' => ['B'],
            'types' => ['Creature'],
            'subtypes' => ['Demon', 'Warlock'],
            'power' => '3',
            'toughness' => '2',
        ],
        'reference_flavor_text' => "\"Till the soil, spare no soul. / Neath the darkness, nightmares grow.\"\n—Children's nursery rhyme",
        'abilities' => [
            'text-1' => [
                'kind' => 'ability',
                'reference_text' => '{T}: Exile target creature card from a graveyard that was put there this turn. Create a token that\'s a copy of it, except it\'s a Nightmare in addition to its other types. Then exile all other Nightmare tokens you control.',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://api.scryfall.com/cards/search?order=released&q=oracleid%3A68cc5065-0514-4adf-885f-da554e1db00a&unique=prints',
                'organization' => 'Scryfall',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'oracle_rules'],
            ],
        ],
        'external_references' => [
            [
                'kind' => 'scryfall-oracle',
                'identifier' => '68cc5065-0514-4adf-885f-da554e1db00a',
                'url' => 'https://api.scryfall.com/cards/search?order=released&q=oracleid%3A68cc5065-0514-4adf-885f-da554e1db00a&unique=prints',
            ],
        ],
    ],
    'magic-6cf50e21-0f60-4e9a-b910-ebe1bad2a29e' => [
        'name' => 'Blasphemous Edict',
        'fields' => [
            'mana_cost' => [
                ['kind' => 'resource', 'symbol' => 'Generic', 'quantity' => '3'],
                ['kind' => 'resource', 'symbol' => 'B', 'quantity' => '1'],
                ['kind' => 'resource', 'symbol' => 'B', 'quantity' => '1'],
            ],
            'mana_value' => '5',
            'colors' => ['B'],
            'color_identity' => ['B'],
            'types' => ['Sorcery'],
        ],
        'reference_flavor_text' => "\"A demonic pact is all fun and games until the bill comes due.\"\n—Liliana Vess",
        'abilities' => [
            'text-1' => [
                'kind' => 'ability',
                'reference_text' => 'You may pay {B} rather than pay this spell\'s mana cost if there are thirteen or more creatures on the battlefield.',
            ],
            'text-2' => ['kind' => 'ability', 'reference_text' => 'Each player sacrifices thirteen creatures of their choice.'],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://api.scryfall.com/cards/search?order=released&q=oracleid%3A6cf50e21-0f60-4e9a-b910-ebe1bad2a29e&unique=prints',
                'organization' => 'Scryfall',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'oracle_rules'],
            ],
        ],
        'external_references' => [
            [
                'kind' => 'scryfall-oracle',
                'identifier' => '6cf50e21-0f60-4e9a-b910-ebe1bad2a29e',
                'url' => 'https://api.scryfall.com/cards/search?order=released&q=oracleid%3A6cf50e21-0f60-4e9a-b910-ebe1bad2a29e&unique=prints',
            ],
        ],
    ],
    'magic-fd505c02-c59e-476d-8e88-35da862ddc23' => [
        'name' => 'Bloodthirsty Conqueror',
        'fields' => [
            'mana_cost' => [
                ['kind' => 'resource', 'symbol' => 'Generic', 'quantity' => '3'],
                ['kind' => 'resource', 'symbol' => 'B', 'quantity' => '1'],
                ['kind' => 'resource', 'symbol' => 'B', 'quantity' => '1'],
            ],
            'mana_value' => '5',
            'colors' => ['B'],
            'color_identity' => ['B'],
            'types' => ['Creature'],
            'subtypes' => ['Vampire', 'Knight'],
            'power' => '5',
            'toughness' => '5',
        ],
        'reference_flavor_text' => '"This town swims with such exquisite blood. I will take every drop for my own."',
        'abilities' => [
            'text-1' => ['kind' => 'ability', 'reference_text' => 'Flying, deathtouch'],
            'text-2' => [
                'kind' => 'ability',
                'reference_text' => 'Whenever an opponent loses life, you gain that much life. (Damage causes loss of life.)',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://api.scryfall.com/cards/search?order=released&q=oracleid%3Afd505c02-c59e-476d-8e88-35da862ddc23&unique=prints',
                'organization' => 'Scryfall',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'oracle_rules'],
            ],
        ],
        'external_references' => [
            [
                'kind' => 'scryfall-oracle',
                'identifier' => 'fd505c02-c59e-476d-8e88-35da862ddc23',
                'url' => 'https://api.scryfall.com/cards/search?order=released&q=oracleid%3Afd505c02-c59e-476d-8e88-35da862ddc23&unique=prints',
            ],
        ],
    ],
    'magic-bb8cccc8-e56f-42fa-a0d7-fc889b5e1c7b' => [
        'name' => 'Boltwave',
        'fields' => [
            'mana_cost' => [['kind' => 'resource', 'symbol' => 'R', 'quantity' => '1']],
            'mana_value' => '1',
            'colors' => ['R'],
            'color_identity' => ['R'],
            'types' => ['Sorcery'],
        ],
        'reference_flavor_text' => "\"Taming a storm is like taming a wild beast; once you understand its wants and needs, you can direct it any way you like.\"\n—Ral Zarek",
        'abilities' => ['text-1' => ['kind' => 'ability', 'reference_text' => 'Boltwave deals 3 damage to each opponent.']],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://api.scryfall.com/cards/search?order=released&q=oracleid%3Abb8cccc8-e56f-42fa-a0d7-fc889b5e1c7b&unique=prints',
                'organization' => 'Scryfall',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'oracle_rules'],
            ],
        ],
        'external_references' => [
            [
                'kind' => 'scryfall-oracle',
                'identifier' => 'bb8cccc8-e56f-42fa-a0d7-fc889b5e1c7b',
                'url' => 'https://api.scryfall.com/cards/search?order=released&q=oracleid%3Abb8cccc8-e56f-42fa-a0d7-fc889b5e1c7b&unique=prints',
            ],
        ],
    ],
    'magic-818f908c-9af6-4edc-bb0e-193bc830e2e4' => [
        'name' => 'Chandra, Flameshaper',
        'fields' => [
            'mana_cost' => [
                ['kind' => 'resource', 'symbol' => 'Generic', 'quantity' => '5'],
                ['kind' => 'resource', 'symbol' => 'R', 'quantity' => '1'],
                ['kind' => 'resource', 'symbol' => 'R', 'quantity' => '1'],
            ],
            'mana_value' => '7',
            'colors' => ['R'],
            'color_identity' => ['R'],
            'supertypes' => ['Legendary'],
            'types' => ['Planeswalker'],
            'subtypes' => ['Chandra'],
            'loyalty' => '6',
        ],
        'abilities' => [
            'text-1' => [
                'kind' => 'ability',
                'reference_text' => '+2: Add {R}{R}{R}. Exile the top three cards of your library. Choose one. You may play that card this turn.',
            ],
            'text-2' => [
                'kind' => 'ability',
                'reference_text' => '+1: Create a token that\'s a copy of target creature you control, except it has haste and "At the beginning of the end step, sacrifice this token."',
            ],
            'text-3' => [
                'kind' => 'ability',
                'reference_text' => '−4: Chandra deals 8 damage divided as you choose among any number of target creatures and/or planeswalkers.',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://api.scryfall.com/cards/search?order=released&q=oracleid%3A818f908c-9af6-4edc-bb0e-193bc830e2e4&unique=prints',
                'organization' => 'Scryfall',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'oracle_rules'],
            ],
        ],
        'external_references' => [
            [
                'kind' => 'scryfall-oracle',
                'identifier' => '818f908c-9af6-4edc-bb0e-193bc830e2e4',
                'url' => 'https://api.scryfall.com/cards/search?order=released&q=oracleid%3A818f908c-9af6-4edc-bb0e-193bc830e2e4&unique=prints',
            ],
        ],
    ],
    'magic-4c48de92-e053-4af7-b936-d7ec0875e0d3' => [
        'name' => 'Ambush Wolf',
        'fields' => [
            'mana_cost' => [
                ['kind' => 'resource', 'symbol' => 'Generic', 'quantity' => '2'],
                ['kind' => 'resource', 'symbol' => 'G', 'quantity' => '1'],
            ],
            'mana_value' => '3',
            'colors' => ['G'],
            'color_identity' => ['G'],
            'types' => ['Creature'],
            'subtypes' => ['Wolf'],
            'power' => '4',
            'toughness' => '2',
        ],
        'reference_flavor_text' => 'It lies perfectly still and silent for hours, concealed in the undergrowth, until its prey draws close enough to strike.',
        'abilities' => [
            'text-1' => [
                'kind' => 'ability',
                'reference_text' => 'Flash (You may cast this spell any time you could cast an instant.)',
            ],
            'text-2' => [
                'kind' => 'ability',
                'reference_text' => 'When this creature enters, exile up to one target card from a graveyard.',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://api.scryfall.com/cards/search?order=released&q=oracleid%3A4c48de92-e053-4af7-b936-d7ec0875e0d3&unique=prints',
                'organization' => 'Scryfall',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'oracle_rules'],
            ],
        ],
        'external_references' => [
            [
                'kind' => 'scryfall-oracle',
                'identifier' => '4c48de92-e053-4af7-b936-d7ec0875e0d3',
                'url' => 'https://api.scryfall.com/cards/search?order=released&q=oracleid%3A4c48de92-e053-4af7-b936-d7ec0875e0d3&unique=prints',
            ],
        ],
    ],
    'magic-f1d8e9a6-1903-4be5-8609-1009a463f393' => [
        'name' => 'Anthem of Champions',
        'fields' => [
            'mana_cost' => [
                ['kind' => 'resource', 'symbol' => 'G', 'quantity' => '1'],
                ['kind' => 'resource', 'symbol' => 'W', 'quantity' => '1'],
            ],
            'mana_value' => '2',
            'colors' => ['G', 'W'],
            'color_identity' => ['G', 'W'],
            'types' => ['Enchantment'],
        ],
        'reference_flavor_text' => 'Setessa is protected by four warrior factions, each named for an animal. United, they can repel any threat to their polis.',
        'abilities' => ['text-1' => ['kind' => 'ability', 'reference_text' => 'Creatures you control get +1/+1.']],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://api.scryfall.com/cards/search?order=released&q=oracleid%3Af1d8e9a6-1903-4be5-8609-1009a463f393&unique=prints',
                'organization' => 'Scryfall',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'oracle_rules'],
            ],
        ],
        'external_references' => [
            [
                'kind' => 'scryfall-oracle',
                'identifier' => 'f1d8e9a6-1903-4be5-8609-1009a463f393',
                'url' => 'https://api.scryfall.com/cards/search?order=released&q=oracleid%3Af1d8e9a6-1903-4be5-8609-1009a463f393&unique=prints',
            ],
        ],
    ],
    'magic-8c220dbd-6572-4715-aae6-dd09a4252d68' => [
        'name' => 'Banner of Kinship',
        'fields' => [
            'mana_cost' => [['kind' => 'resource', 'symbol' => 'Generic', 'quantity' => '5']],
            'mana_value' => '5',
            'types' => ['Artifact'],
        ],
        'abilities' => [
            'text-1' => [
                'kind' => 'ability',
                'reference_text' => 'As this artifact enters, choose a creature type. This artifact enters with a fellowship counter on it for each creature you control of the chosen type.',
            ],
            'text-2' => [
                'kind' => 'ability',
                'reference_text' => 'Creatures you control of the chosen type get +1/+1 for each fellowship counter on this artifact.',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://api.scryfall.com/cards/search?order=released&q=oracleid%3A8c220dbd-6572-4715-aae6-dd09a4252d68&unique=prints',
                'organization' => 'Scryfall',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'oracle_rules'],
            ],
        ],
        'external_references' => [
            [
                'kind' => 'scryfall-oracle',
                'identifier' => '8c220dbd-6572-4715-aae6-dd09a4252d68',
                'url' => 'https://api.scryfall.com/cards/search?order=released&q=oracleid%3A8c220dbd-6572-4715-aae6-dd09a4252d68&unique=prints',
            ],
        ],
    ],
    'magic-f9db72dc-9a5b-48a4-a86e-7464d9a2166a' => [
        'name' => 'Abrade',
        'fields' => [
            'mana_cost' => [
                ['kind' => 'resource', 'symbol' => 'Generic', 'quantity' => '1'],
                ['kind' => 'resource', 'symbol' => 'R', 'quantity' => '1'],
            ],
            'mana_value' => '2',
            'colors' => ['R'],
            'color_identity' => ['R'],
            'types' => ['Instant'],
        ],
        'reference_flavor_text' => 'The desert is a voracious beast, devouring both flesh and stone.',
        'abilities' => [
            'text-1' => ['kind' => 'ability', 'reference_text' => 'Choose one —'],
            'text-2' => ['kind' => 'ability', 'reference_text' => '• Abrade deals 3 damage to target creature.'],
            'text-3' => ['kind' => 'ability', 'reference_text' => '• Destroy target artifact.'],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://api.scryfall.com/cards/search?order=released&q=oracleid%3Af9db72dc-9a5b-48a4-a86e-7464d9a2166a&unique=prints',
                'organization' => 'Scryfall',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'oracle_rules'],
            ],
        ],
        'external_references' => [
            [
                'kind' => 'scryfall-oracle',
                'identifier' => 'f9db72dc-9a5b-48a4-a86e-7464d9a2166a',
                'url' => 'https://api.scryfall.com/cards/search?order=released&q=oracleid%3Af9db72dc-9a5b-48a4-a86e-7464d9a2166a&unique=prints',
            ],
        ],
    ],
    'magic-64e29bfc-9313-4e8c-808c-bc27f6b018a6' => [
        'name' => 'Bloodfell Caves',
        'fields' => ['mana_value' => '0', 'color_identity' => ['B', 'R'], 'types' => ['Land']],
        'abilities' => [
            'text-1' => ['kind' => 'ability', 'reference_text' => 'This land enters tapped.'],
            'text-2' => ['kind' => 'ability', 'reference_text' => 'When this land enters, you gain 1 life.'],
            'text-3' => ['kind' => 'ability', 'reference_text' => '{T}: Add {B} or {R}.'],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://api.scryfall.com/cards/search?order=released&q=oracleid%3A64e29bfc-9313-4e8c-808c-bc27f6b018a6&unique=prints',
                'organization' => 'Scryfall',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'oracle_rules'],
            ],
        ],
        'external_references' => [
            [
                'kind' => 'scryfall-oracle',
                'identifier' => '64e29bfc-9313-4e8c-808c-bc27f6b018a6',
                'url' => 'https://api.scryfall.com/cards/search?order=released&q=oracleid%3A64e29bfc-9313-4e8c-808c-bc27f6b018a6&unique=prints',
            ],
        ],
    ],
    'magic-3b7d4206-0d88-407b-ace5-d5d28881bf95' => [
        'name' => 'Abzan Ascendancy',
        'fields' => [
            'mana_cost' => [
                ['kind' => 'resource', 'symbol' => 'W', 'quantity' => '1'],
                ['kind' => 'resource', 'symbol' => 'B', 'quantity' => '1'],
                ['kind' => 'resource', 'symbol' => 'G', 'quantity' => '1'],
            ],
            'mana_value' => '3',
            'colors' => ['B', 'G', 'W'],
            'color_identity' => ['B', 'G', 'W'],
            'types' => ['Enchantment'],
        ],
        'abilities' => [
            'text-1' => [
                'kind' => 'ability',
                'reference_text' => 'When this enchantment enters, put a +1/+1 counter on each creature you control.',
            ],
            'text-2' => [
                'kind' => 'ability',
                'reference_text' => 'Whenever a nontoken creature you control dies, create a 1/1 white Spirit creature token with flying.',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://api.scryfall.com/cards/search?order=released&q=oracleid%3A3b7d4206-0d88-407b-ace5-d5d28881bf95&unique=prints',
                'organization' => 'Scryfall',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'oracle_rules'],
            ],
        ],
        'external_references' => [
            [
                'kind' => 'scryfall-oracle',
                'identifier' => '3b7d4206-0d88-407b-ace5-d5d28881bf95',
                'url' => 'https://api.scryfall.com/cards/search?order=released&q=oracleid%3A3b7d4206-0d88-407b-ace5-d5d28881bf95&unique=prints',
            ],
        ],
    ],
    'magic-3d98af5f-7a0b-4a5a-b3e4-f3c9d150c993' => [
        'name' => 'Abomination of Gudul',
        'fields' => [
            'mana_cost' => [
                ['kind' => 'resource', 'symbol' => 'Generic', 'quantity' => '3'],
                ['kind' => 'resource', 'symbol' => 'B', 'quantity' => '1'],
                ['kind' => 'resource', 'symbol' => 'G', 'quantity' => '1'],
                ['kind' => 'resource', 'symbol' => 'U', 'quantity' => '1'],
            ],
            'mana_value' => '6',
            'colors' => ['B', 'G', 'U'],
            'color_identity' => ['B', 'G', 'U'],
            'types' => ['Creature'],
            'subtypes' => ['Horror'],
            'power' => '3',
            'toughness' => '4',
        ],
        'abilities' => [
            'text-1' => ['kind' => 'ability', 'reference_text' => 'Flying'],
            'text-2' => [
                'kind' => 'ability',
                'reference_text' => 'Whenever this creature deals combat damage to a player, you may draw a card. If you do, discard a card.',
            ],
            'text-3' => [
                'kind' => 'ability',
                'reference_text' => 'Morph {2}{B}{G}{U} (You may cast this card face down as a 2/2 creature for {3}. Turn it face up any time for its morph cost.)',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://api.scryfall.com/cards/search?order=released&q=oracleid%3A3d98af5f-7a0b-4a5a-b3e4-f3c9d150c993&unique=prints',
                'organization' => 'Scryfall',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'oracle_rules'],
            ],
        ],
        'external_references' => [
            [
                'kind' => 'scryfall-oracle',
                'identifier' => '3d98af5f-7a0b-4a5a-b3e4-f3c9d150c993',
                'url' => 'https://api.scryfall.com/cards/search?order=released&q=oracleid%3A3d98af5f-7a0b-4a5a-b3e4-f3c9d150c993&unique=prints',
            ],
        ],
    ],
];

return [
    [
        'parent' => ['magic', 'international', 'foundations', 'fr'],
        'definitions' => [
            'magic-dfec65a0-6fb6-463d-aa62-e84a427db217' => $sharedDefinitions['magic-dfec65a0-6fb6-463d-aa62-e84a427db217'],
            'magic-1d4e7422-2e26-49ce-beef-08f61583089a' => $sharedDefinitions['magic-1d4e7422-2e26-49ce-beef-08f61583089a'],
            'magic-4f1b68d7-7d16-4bb1-af5f-f1708b23ca73' => $sharedDefinitions['magic-4f1b68d7-7d16-4bb1-af5f-f1708b23ca73'],
            'magic-291c7abf-9d64-4ba0-ae21-e3459edc9a95' => $sharedDefinitions['magic-291c7abf-9d64-4ba0-ae21-e3459edc9a95'],
            'magic-4f6e2e47-34df-4bf3-a546-e06b42840167' => [
                'name' => 'Divine Resilience',
                'fields' => [
                    'mana_cost' => [['kind' => 'resource', 'symbol' => 'W', 'quantity' => '1']],
                    'mana_value' => '1',
                    'colors' => ['W'],
                    'color_identity' => ['W'],
                    'types' => ['Instant'],
                ],
                'abilities' => [
                    'text-1' => [
                        'kind' => 'ability',
                        'reference_text' => 'Kicker {2}{W} (You may pay an additional {2}{W} as you cast this spell.)',
                    ],
                    'text-2' => [
                        'kind' => 'ability',
                        'reference_text' => 'Target creature you control gains indestructible until end of turn. If this spell was kicked, instead any number of target creatures you control gain indestructible until end of turn. (Damage and effects that say "destroy" don\'t destroy them.)',
                    ],
                ],
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://api.scryfall.com/cards/search?order=released&q=oracleid%3A4f6e2e47-34df-4bf3-a546-e06b42840167&unique=prints',
                        'organization' => 'Scryfall',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'oracle_rules'],
                    ],
                ],
                'external_references' => [
                    [
                        'kind' => 'scryfall-oracle',
                        'identifier' => '4f6e2e47-34df-4bf3-a546-e06b42840167',
                        'url' => 'https://api.scryfall.com/cards/search?order=released&q=oracleid%3A4f6e2e47-34df-4bf3-a546-e06b42840167&unique=prints',
                    ],
                ],
            ],
            'magic-fe1556cc-32d0-4e51-bb15-f3fce669a5e1' => $sharedDefinitions['magic-fe1556cc-32d0-4e51-bb15-f3fce669a5e1'],
            'magic-28045b32-4c1a-40e5-a15d-524d0f8fe6ec' => $sharedDefinitions['magic-28045b32-4c1a-40e5-a15d-524d0f8fe6ec'],
            'magic-4e473298-0b67-42b8-90a8-3bcdd73da473' => $sharedDefinitions['magic-4e473298-0b67-42b8-90a8-3bcdd73da473'],
            'magic-68cc5065-0514-4adf-885f-da554e1db00a' => $sharedDefinitions['magic-68cc5065-0514-4adf-885f-da554e1db00a'],
            'magic-6cf50e21-0f60-4e9a-b910-ebe1bad2a29e' => $sharedDefinitions['magic-6cf50e21-0f60-4e9a-b910-ebe1bad2a29e'],
            'magic-fd505c02-c59e-476d-8e88-35da862ddc23' => $sharedDefinitions['magic-fd505c02-c59e-476d-8e88-35da862ddc23'],
            'magic-bb8cccc8-e56f-42fa-a0d7-fc889b5e1c7b' => $sharedDefinitions['magic-bb8cccc8-e56f-42fa-a0d7-fc889b5e1c7b'],
            'magic-818f908c-9af6-4edc-bb0e-193bc830e2e4' => $sharedDefinitions['magic-818f908c-9af6-4edc-bb0e-193bc830e2e4'],
            'magic-4c48de92-e053-4af7-b936-d7ec0875e0d3' => $sharedDefinitions['magic-4c48de92-e053-4af7-b936-d7ec0875e0d3'],
            'magic-fbfa19ca-98bb-4c7d-a04e-920a8aafb031' => [
                'name' => 'Felling Blow',
                'fields' => [
                    'mana_cost' => [
                        ['kind' => 'resource', 'symbol' => 'Generic', 'quantity' => '2'],
                        ['kind' => 'resource', 'symbol' => 'G', 'quantity' => '1'],
                    ],
                    'mana_value' => '3',
                    'colors' => ['G'],
                    'color_identity' => ['G'],
                    'types' => ['Sorcery'],
                ],
                'abilities' => [
                    'text-1' => [
                        'kind' => 'ability',
                        'reference_text' => 'Put a +1/+1 counter on target creature you control. Then that creature deals damage equal to its power to target creature an opponent controls.',
                    ],
                ],
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://api.scryfall.com/cards/search?order=released&q=oracleid%3Afbfa19ca-98bb-4c7d-a04e-920a8aafb031&unique=prints',
                        'organization' => 'Scryfall',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'oracle_rules'],
                    ],
                ],
                'external_references' => [
                    [
                        'kind' => 'scryfall-oracle',
                        'identifier' => 'fbfa19ca-98bb-4c7d-a04e-920a8aafb031',
                        'url' => 'https://api.scryfall.com/cards/search?order=released&q=oracleid%3Afbfa19ca-98bb-4c7d-a04e-920a8aafb031&unique=prints',
                    ],
                ],
            ],
            'magic-f1d8e9a6-1903-4be5-8609-1009a463f393' => $sharedDefinitions['magic-f1d8e9a6-1903-4be5-8609-1009a463f393'],
            'magic-8c220dbd-6572-4715-aae6-dd09a4252d68' => $sharedDefinitions['magic-8c220dbd-6572-4715-aae6-dd09a4252d68'],
            'magic-f9db72dc-9a5b-48a4-a86e-7464d9a2166a' => $sharedDefinitions['magic-f9db72dc-9a5b-48a4-a86e-7464d9a2166a'],
            'magic-01546b7d-a233-4176-8843-d732074dc5b6' => [
                'name' => 'Doubling Season',
                'fields' => [
                    'mana_cost' => [
                        ['kind' => 'resource', 'symbol' => 'Generic', 'quantity' => '4'],
                        ['kind' => 'resource', 'symbol' => 'G', 'quantity' => '1'],
                    ],
                    'mana_value' => '5',
                    'colors' => ['G'],
                    'color_identity' => ['G'],
                    'types' => ['Enchantment'],
                ],
                'abilities' => [
                    'text-1' => [
                        'kind' => 'ability',
                        'reference_text' => 'If an effect would create one or more tokens under your control, it creates twice that many of those tokens instead.',
                    ],
                    'text-2' => [
                        'kind' => 'ability',
                        'reference_text' => 'If an effect would put one or more counters on a permanent you control, it puts twice that many of those counters on that permanent instead.',
                    ],
                ],
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://api.scryfall.com/cards/search?order=released&q=oracleid%3A01546b7d-a233-4176-8843-d732074dc5b6&unique=prints',
                        'organization' => 'Scryfall',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'oracle_rules'],
                    ],
                ],
                'external_references' => [
                    [
                        'kind' => 'scryfall-oracle',
                        'identifier' => '01546b7d-a233-4176-8843-d732074dc5b6',
                        'url' => 'https://api.scryfall.com/cards/search?order=released&q=oracleid%3A01546b7d-a233-4176-8843-d732074dc5b6&unique=prints',
                    ],
                ],
            ],
            'magic-64e29bfc-9313-4e8c-808c-bc27f6b018a6' => $sharedDefinitions['magic-64e29bfc-9313-4e8c-808c-bc27f6b018a6'],
        ],
        'printings' => [
            'magic-international-foundations-fr-e5f2053d-c8e1-4063-81d6-a6e2fa70752f' => [
                'number' => '0002',
                'namespace' => 'FDN',
                'rarity' => 'rare',
                'name' => 'Arahbo, le premier croc',
                'artist' => 'Simon Dominic',
                'card' => 'magic-dfec65a0-6fb6-463d-aa62-e84a427db217',
                'source_identity' => [
                    'provider' => 'scryfall',
                    'identifier' => 'e5f2053d-c8e1-4063-81d6-a6e2fa70752f',
                    'language_code' => 'fr',
                    'release' => '2024-11-15',
                    'illustration' => 'c3685bbd-d6b1-4daa-809b-a5e579daa8b2',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.scryfall.com/cards/e5f2053d-c8e1-4063-81d6-a6e2fa70752f',
                        'organization' => 'Scryfall',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data_and_scan'],
                    ],
                ],
                'images' => ['front' => 'magic-international-foundations-fr-e5f2053d-c8e1-4063-81d6-a6e2fa70752f-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Arahbo, le premier croc']],
                            ],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'fr',
                                        'text' => 'On raconte que tous les félins du Multivers descendraient de lui, du plus doux des chatons au plus féroce des lions.',
                                    ],
                                ],
                            ],
                            'mana_value' => ['status' => 'known', 'value' => '3'],
                            'mana_cost' => [
                                'status' => 'known',
                                'value' => [
                                    ['kind' => 'resource', 'symbol' => 'Generic', 'quantity' => '2'],
                                    ['kind' => 'resource', 'symbol' => 'W', 'quantity' => '1'],
                                ],
                            ],
                            'toughness' => ['status' => 'known', 'value' => '2'],
                            'subtypes' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'chat'], ['language_code' => 'fr', 'text' => 'avatar']],
                            ],
                            'supertypes' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'légendaire']]],
                            'power' => ['status' => 'known', 'value' => '2'],
                            'color_identity' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'W']]],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Créature']]],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'W']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            ['language_code' => 'fr', 'text' => 'Les autres chats que vous contrôlez gagnent +1/+1.'],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => 'À chaque fois qu\'Arahbo ou un autre chat non-jeton que vous contrôlez arrive, créez un jeton de créature 1/1 blanche Chat.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'magic-international-foundations-fr-e8f649e9-e4ba-4df0-98e9-a8bd748a43c8' => [
                'number' => '0003',
                'namespace' => 'FDN',
                'rarity' => 'common',
                'name' => 'Guide armosaure',
                'artist' => 'Loïc Canavaggia',
                'card' => 'magic-1d4e7422-2e26-49ce-beef-08f61583089a',
                'source_identity' => [
                    'provider' => 'scryfall',
                    'identifier' => 'e8f649e9-e4ba-4df0-98e9-a8bd748a43c8',
                    'language_code' => 'fr',
                    'release' => '2024-11-15',
                    'illustration' => '5fb65b2c-0131-425e-a43a-44343e0e27da',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.scryfall.com/cards/e8f649e9-e4ba-4df0-98e9-a8bd748a43c8',
                        'organization' => 'Scryfall',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data_and_scan'],
                    ],
                ],
                'images' => ['front' => 'magic-international-foundations-fr-e8f649e9-e4ba-4df0-98e9-a8bd748a43c8-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Guide armosaure']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'fr',
                                        'text' => 'L\'armosaure avait peur des lanternes, jusqu\'à ce qu\'il remarque la danse captivante de son ombre sur les parois.',
                                    ],
                                ],
                            ],
                            'mana_value' => ['status' => 'known', 'value' => '5'],
                            'mana_cost' => [
                                'status' => 'known',
                                'value' => [
                                    ['kind' => 'resource', 'symbol' => 'Generic', 'quantity' => '4'],
                                    ['kind' => 'resource', 'symbol' => 'W', 'quantity' => '1'],
                                ],
                            ],
                            'toughness' => ['status' => 'known', 'value' => '4'],
                            'subtypes' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'dinosaure']]],
                            'power' => ['status' => 'known', 'value' => '4'],
                            'color_identity' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'W']]],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Créature']]],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'W']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => 'Vigilance (Attaquer avec cette créature ne la fait pas s\'engager.)',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => 'À chaque fois que vous attaquez avec au moins trois créatures, mettez un marqueur +1/+1 sur une créature ciblée que vous contrôlez.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'magic-international-foundations-fr-11caba29-ac7c-478d-bffb-8fc90bc66cab' => [
                'number' => '0005',
                'namespace' => 'FDN',
                'rarity' => 'rare',
                'name' => 'Armure céleste',
                'artist' => 'Olena Richards',
                'card' => 'magic-4f1b68d7-7d16-4bb1-af5f-f1708b23ca73',
                'source_identity' => [
                    'provider' => 'scryfall',
                    'identifier' => '11caba29-ac7c-478d-bffb-8fc90bc66cab',
                    'language_code' => 'fr',
                    'release' => '2024-11-15',
                    'illustration' => '3f307c71-df5f-453b-9164-57c2b64467bb',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.scryfall.com/cards/11caba29-ac7c-478d-bffb-8fc90bc66cab',
                        'organization' => 'Scryfall',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data_and_scan'],
                    ],
                ],
                'images' => ['front' => 'magic-international-foundations-fr-11caba29-ac7c-478d-bffb-8fc90bc66cab-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Armure céleste']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'color_identity' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'W']]],
                            'mana_value' => ['status' => 'known', 'value' => '3'],
                            'mana_cost' => [
                                'status' => 'known',
                                'value' => [
                                    ['kind' => 'resource', 'symbol' => 'Generic', 'quantity' => '2'],
                                    ['kind' => 'resource', 'symbol' => 'W', 'quantity' => '1'],
                                ],
                            ],
                            'subtypes' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'équipement']]],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Artefact']]],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'W']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => 'Flash (Vous pouvez lancer ce sort à tout moment où vous pourriez lancer un éphémère.)',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => 'Quand cet équipement arrive, attachez-le à une créature ciblée que vous contrôlez. Cette créature acquiert la défense talismanique et l\'indestructible jusqu\'à la fin du tour.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            ['language_code' => 'fr', 'text' => 'La créature équipée gagne +2/+0 et a le vol.'],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => 'Équipement {3}{W} ({3}{W} : Attachez à une créature ciblée que vous contrôlez. N\'attachez l\'équipement que lorsque vous pourriez lancer un rituel.)',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'magic-international-foundations-fr-8a834e36-a701-4946-8a00-71a84a5b3562' => [
                'number' => '0007',
                'namespace' => 'FDN',
                'rarity' => 'rare',
                'name' => 'Barricade de cristal',
                'artist' => 'Rockey Chen',
                'card' => 'magic-291c7abf-9d64-4ba0-ae21-e3459edc9a95',
                'source_identity' => [
                    'provider' => 'scryfall',
                    'identifier' => '8a834e36-a701-4946-8a00-71a84a5b3562',
                    'language_code' => 'fr',
                    'release' => '2024-11-15',
                    'illustration' => 'c8440ca1-667a-4e68-aecd-79436db4c8e9',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.scryfall.com/cards/8a834e36-a701-4946-8a00-71a84a5b3562',
                        'organization' => 'Scryfall',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data_and_scan'],
                    ],
                ],
                'images' => ['front' => 'magic-international-foundations-fr-8a834e36-a701-4946-8a00-71a84a5b3562-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Barricade de cristal']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => "« Comme neuve ! »\n—Krek, capitaine de l'escouade diurne"],
                                ],
                            ],
                            'mana_value' => ['status' => 'known', 'value' => '2'],
                            'mana_cost' => [
                                'status' => 'known',
                                'value' => [
                                    ['kind' => 'resource', 'symbol' => 'Generic', 'quantity' => '1'],
                                    ['kind' => 'resource', 'symbol' => 'W', 'quantity' => '1'],
                                ],
                            ],
                            'toughness' => ['status' => 'known', 'value' => '4'],
                            'subtypes' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'mur']]],
                            'power' => ['status' => 'known', 'value' => '0'],
                            'color_identity' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'W']]],
                            'types' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'Créature'],
                                    ['language_code' => 'fr', 'text' => 'artefact'],
                                ],
                            ],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'W']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            ['language_code' => 'fr', 'text' => 'Défenseur (Cette créature ne peut pas attaquer.)'],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => 'Vous avez la défense talismanique. (Vous ne pouvez pas être la cible de sorts ou de capacités que vos adversaires contrôlent.)',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => 'Prévenez toutes les blessures non-combat qui devraient être infligées aux autres créatures que vous contrôlez.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'magic-international-foundations-fr-5a5e5dca-6823-416b-8b28-43eef8c00d62' => [
                'number' => '0010',
                'namespace' => 'FDN',
                'rarity' => 'uncommon',
                'name' => 'Résistance divine',
                'artist' => 'Svetlin Velinov',
                'card' => 'magic-4f6e2e47-34df-4bf3-a546-e06b42840167',
                'source_identity' => [
                    'provider' => 'scryfall',
                    'identifier' => '5a5e5dca-6823-416b-8b28-43eef8c00d62',
                    'language_code' => 'fr',
                    'release' => '2024-11-15',
                    'illustration' => '443196db-4c2c-49f0-be96-df5ffc37c0d9',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.scryfall.com/cards/5a5e5dca-6823-416b-8b28-43eef8c00d62',
                        'organization' => 'Scryfall',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data_and_scan'],
                    ],
                ],
                'images' => ['front' => 'magic-international-foundations-fr-5a5e5dca-6823-416b-8b28-43eef8c00d62-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Résistance divine']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'color_identity' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'W']]],
                            'mana_value' => ['status' => 'known', 'value' => '1'],
                            'mana_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'W', 'quantity' => '1']],
                            ],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Éphémère']]],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'W']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => 'Kick {2}{W} (Vous pouvez payer {2}{W} supplémentaires au moment où vous lancez ce sort.)',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => 'Une créature ciblée que vous contrôlez acquiert l\'indestructible jusqu\'à la fin du tour. Si ce sort a été kické, à la place n\'importe quel nombre de créatures ciblées que vous contrôlez acquièrent l\'indestructible jusqu\'à la fin du tour. (Les blessures et les effets qui disent « détruisez » ne les détruisent pas.)',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'magic-international-foundations-fr-6090a19b-a5ff-473b-8355-acdf11656c78' => [
                'number' => '0029',
                'namespace' => 'FDN',
                'rarity' => 'uncommon',
                'name' => 'Révélation ésotérique',
                'artist' => 'Andrew Mar',
                'card' => 'magic-fe1556cc-32d0-4e51-bb15-f3fce669a5e1',
                'source_identity' => [
                    'provider' => 'scryfall',
                    'identifier' => '6090a19b-a5ff-473b-8355-acdf11656c78',
                    'language_code' => 'fr',
                    'release' => '2024-11-15',
                    'illustration' => '612aa8d4-8bed-4f5d-9c1c-8cc407b50cff',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.scryfall.com/cards/6090a19b-a5ff-473b-8355-acdf11656c78',
                        'organization' => 'Scryfall',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data_and_scan'],
                    ],
                ],
                'images' => ['front' => 'magic-international-foundations-fr-6090a19b-a5ff-473b-8355-acdf11656c78-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Révélation ésotérique']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'fr',
                                        'text' => 'Des années durant, le tome, avide d\'un esprit assez puissant pour le lire, pulsa sous l\'effet des sorts et des secrets oubliés qu\'il contenait.',
                                    ],
                                ],
                            ],
                            'color_identity' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'U']]],
                            'mana_value' => ['status' => 'known', 'value' => '5'],
                            'mana_cost' => [
                                'status' => 'known',
                                'value' => [
                                    ['kind' => 'resource', 'symbol' => 'Generic', 'quantity' => '3'],
                                    ['kind' => 'resource', 'symbol' => 'U', 'quantity' => '1'],
                                    ['kind' => 'resource', 'symbol' => 'U', 'quantity' => '1'],
                                ],
                            ],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Éphémère']]],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'U']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => 'Ce sort coûte {1} de moins à lancer si vous contrôlez un sorcier.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'fr', 'text' => 'Piochez trois cartes.']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'magic-international-foundations-fr-c9b408cc-67a8-4f5e-82f7-5b66b88dc6f5' => [
                'number' => '0030',
                'namespace' => 'FDN',
                'rarity' => 'rare',
                'name' => 'Archimage des runes',
                'artist' => 'Kai Carpenter',
                'card' => 'magic-28045b32-4c1a-40e5-a15d-524d0f8fe6ec',
                'source_identity' => [
                    'provider' => 'scryfall',
                    'identifier' => 'c9b408cc-67a8-4f5e-82f7-5b66b88dc6f5',
                    'language_code' => 'fr',
                    'release' => '2024-11-15',
                    'illustration' => 'd8dba0b7-cc09-4b36-a06a-cf31bef693d2',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.scryfall.com/cards/c9b408cc-67a8-4f5e-82f7-5b66b88dc6f5',
                        'organization' => 'Scryfall',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data_and_scan'],
                    ],
                ],
                'images' => ['front' => 'magic-international-foundations-fr-c9b408cc-67a8-4f5e-82f7-5b66b88dc6f5-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Archimage des runes']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'fr',
                                        'text' => 'Il se dévoue tant à ses études que les autres le pensent figé sur place.',
                                    ],
                                ],
                            ],
                            'mana_value' => ['status' => 'known', 'value' => '5'],
                            'mana_cost' => [
                                'status' => 'known',
                                'value' => [
                                    ['kind' => 'resource', 'symbol' => 'Generic', 'quantity' => '3'],
                                    ['kind' => 'resource', 'symbol' => 'U', 'quantity' => '1'],
                                    ['kind' => 'resource', 'symbol' => 'U', 'quantity' => '1'],
                                ],
                            ],
                            'toughness' => ['status' => 'known', 'value' => '6'],
                            'subtypes' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'géant'],
                                    ['language_code' => 'fr', 'text' => 'sorcier'],
                                ],
                            ],
                            'power' => ['status' => 'known', 'value' => '3'],
                            'color_identity' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'U']]],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Créature']]],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'U']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => 'Les sorts d\'éphémère et de rituel que vous lancez coûtent {1} de moins à lancer.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => 'À chaque fois que vous lancez un sort d\'éphémère ou de rituel, piochez une carte.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'magic-international-foundations-fr-6ff224b3-d250-472c-a568-e94bb76ff853' => [
                'number' => '0031',
                'namespace' => 'FDN',
                'rarity' => 'common',
                'name' => 'Videur à gros aileron',
                'artist' => 'Brent Hollowell',
                'card' => 'magic-4e473298-0b67-42b8-90a8-3bcdd73da473',
                'source_identity' => [
                    'provider' => 'scryfall',
                    'identifier' => '6ff224b3-d250-472c-a568-e94bb76ff853',
                    'language_code' => 'fr',
                    'release' => '2024-11-15',
                    'illustration' => 'a69aa9f4-b607-480b-a84c-a3f29b1e8cf3',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.scryfall.com/cards/6ff224b3-d250-472c-a568-e94bb76ff853',
                        'organization' => 'Scryfall',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data_and_scan'],
                    ],
                ],
                'images' => ['front' => 'magic-international-foundations-fr-6ff224b3-d250-472c-a568-e94bb76ff853-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Videur à gros aileron']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => '« Tu sais nager, menu fretin ? »']],
                            ],
                            'mana_value' => ['status' => 'known', 'value' => '4'],
                            'mana_cost' => [
                                'status' => 'known',
                                'value' => [
                                    ['kind' => 'resource', 'symbol' => 'Generic', 'quantity' => '3'],
                                    ['kind' => 'resource', 'symbol' => 'U', 'quantity' => '1'],
                                ],
                            ],
                            'toughness' => ['status' => 'known', 'value' => '2'],
                            'subtypes' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'requin'],
                                    ['language_code' => 'fr', 'text' => 'pirate'],
                                ],
                            ],
                            'power' => ['status' => 'known', 'value' => '3'],
                            'color_identity' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'U']]],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Créature']]],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'U']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => 'Quand cette créature arrive, renvoyez une créature ciblée qu\'un adversaire contrôle dans la main de son propriétaire.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'magic-international-foundations-fr-1a964c49-da7e-443a-a8e9-5f0a6de75e64' => [
                'number' => '0054',
                'namespace' => 'FDN',
                'rarity' => 'rare',
                'name' => 'Moissonneur des abysses',
                'artist' => 'Diana Franco',
                'card' => 'magic-68cc5065-0514-4adf-885f-da554e1db00a',
                'source_identity' => [
                    'provider' => 'scryfall',
                    'identifier' => '1a964c49-da7e-443a-a8e9-5f0a6de75e64',
                    'language_code' => 'fr',
                    'release' => '2024-11-15',
                    'illustration' => 'bdd28109-f034-4bd4-9244-69311b04a4d5',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.scryfall.com/cards/1a964c49-da7e-443a-a8e9-5f0a6de75e64',
                        'organization' => 'Scryfall',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data_and_scan'],
                    ],
                ],
                'images' => ['front' => 'magic-international-foundations-fr-1a964c49-da7e-443a-a8e9-5f0a6de75e64-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Moissonneur des abysses']],
                            ],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'fr',
                                        'text' => "« Laboure le sol, sois sans pitié. / Sous les ténèbres, les cauchemars peuvent pousser. »\n—Comptine enfantine",
                                    ],
                                ],
                            ],
                            'mana_value' => ['status' => 'known', 'value' => '3'],
                            'mana_cost' => [
                                'status' => 'known',
                                'value' => [
                                    ['kind' => 'resource', 'symbol' => 'Generic', 'quantity' => '1'],
                                    ['kind' => 'resource', 'symbol' => 'B', 'quantity' => '1'],
                                    ['kind' => 'resource', 'symbol' => 'B', 'quantity' => '1'],
                                ],
                            ],
                            'toughness' => ['status' => 'known', 'value' => '2'],
                            'subtypes' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'démon'],
                                    ['language_code' => 'fr', 'text' => 'psychagogue'],
                                ],
                            ],
                            'power' => ['status' => 'known', 'value' => '3'],
                            'color_identity' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'B']]],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Créature']]],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'B']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => '{T} : Exilez une carte de créature ciblée depuis un cimetière qui y a été mise ce tour-ci. Créez un jeton qui en est une copie, excepté que c\'est un cauchemar en plus de ses autres types. Puis exilez tous les autres jetons Cauchemar que vous contrôlez.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'magic-international-foundations-fr-7a28571b-1708-470d-b9b8-423592dda5c4' => [
                'number' => '0057',
                'namespace' => 'FDN',
                'rarity' => 'rare',
                'name' => 'Édit blasphématoire',
                'artist' => 'Andrew Mar',
                'card' => 'magic-6cf50e21-0f60-4e9a-b910-ebe1bad2a29e',
                'source_identity' => [
                    'provider' => 'scryfall',
                    'identifier' => '7a28571b-1708-470d-b9b8-423592dda5c4',
                    'language_code' => 'fr',
                    'release' => '2024-11-15',
                    'illustration' => 'f0443b74-a85a-4ef6-9098-426c8e15cf9c',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.scryfall.com/cards/7a28571b-1708-470d-b9b8-423592dda5c4',
                        'organization' => 'Scryfall',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data_and_scan'],
                    ],
                ],
                'images' => ['front' => 'magic-international-foundations-fr-7a28571b-1708-470d-b9b8-423592dda5c4-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Édit blasphématoire']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'fr',
                                        'text' => "« Les pactes démoniaques sont bien moins drôles quand arrive le moment de payer son dû. »\n—Liliana Vess",
                                    ],
                                ],
                            ],
                            'color_identity' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'B']]],
                            'mana_value' => ['status' => 'known', 'value' => '5'],
                            'mana_cost' => [
                                'status' => 'known',
                                'value' => [
                                    ['kind' => 'resource', 'symbol' => 'Generic', 'quantity' => '3'],
                                    ['kind' => 'resource', 'symbol' => 'B', 'quantity' => '1'],
                                    ['kind' => 'resource', 'symbol' => 'B', 'quantity' => '1'],
                                ],
                            ],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Rituel']]],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'B']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => 'Vous pouvez payer {B} à la place de payer le coût de mana de ce sort s\'il y a au moins treize créatures sur le champ de bataille.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => 'Chaque joueur sacrifie treize créatures de son choix.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'magic-international-foundations-fr-c19e0d62-7f19-4592-a99f-dac95deb6526' => [
                'number' => '0058',
                'namespace' => 'FDN',
                'rarity' => 'mythic',
                'name' => 'Conquérant assoiffé de sang',
                'artist' => 'Dmitry Burmak',
                'card' => 'magic-fd505c02-c59e-476d-8e88-35da862ddc23',
                'source_identity' => [
                    'provider' => 'scryfall',
                    'identifier' => 'c19e0d62-7f19-4592-a99f-dac95deb6526',
                    'language_code' => 'fr',
                    'release' => '2024-11-15',
                    'illustration' => '8de741a4-aa6e-4ce3-abf9-4e8b5a7b783f',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.scryfall.com/cards/c19e0d62-7f19-4592-a99f-dac95deb6526',
                        'organization' => 'Scryfall',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data_and_scan'],
                    ],
                ],
                'images' => ['front' => 'magic-international-foundations-fr-c19e0d62-7f19-4592-a99f-dac95deb6526-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Conquérant assoiffé de sang']],
                            ],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'fr',
                                        'text' => '« Ce village baigne dans un sang si exquis. J\'en savourerai seul chaque goutte. »',
                                    ],
                                ],
                            ],
                            'mana_value' => ['status' => 'known', 'value' => '5'],
                            'mana_cost' => [
                                'status' => 'known',
                                'value' => [
                                    ['kind' => 'resource', 'symbol' => 'Generic', 'quantity' => '3'],
                                    ['kind' => 'resource', 'symbol' => 'B', 'quantity' => '1'],
                                    ['kind' => 'resource', 'symbol' => 'B', 'quantity' => '1'],
                                ],
                            ],
                            'toughness' => ['status' => 'known', 'value' => '5'],
                            'subtypes' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'vampire'],
                                    ['language_code' => 'fr', 'text' => 'chevalier'],
                                ],
                            ],
                            'power' => ['status' => 'known', 'value' => '5'],
                            'color_identity' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'B']]],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Créature']]],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'B']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'fr', 'text' => 'Vol, contact mortel']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => 'À chaque fois qu\'un adversaire perd des points de vie, vous gagnez autant de points de vie. (Les blessures provoquent la perte de points de vie.)',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'magic-international-foundations-fr-53bda97e-e32b-4a79-af48-f8356f3d5ce1' => [
                'number' => '0079',
                'namespace' => 'FDN',
                'rarity' => 'uncommon',
                'name' => 'Ondefoudre',
                'artist' => 'Caio Monteiro',
                'card' => 'magic-bb8cccc8-e56f-42fa-a0d7-fc889b5e1c7b',
                'source_identity' => [
                    'provider' => 'scryfall',
                    'identifier' => '53bda97e-e32b-4a79-af48-f8356f3d5ce1',
                    'language_code' => 'fr',
                    'release' => '2024-11-15',
                    'illustration' => '229ae5f9-7768-438c-a212-496ac4c9a1a5',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.scryfall.com/cards/53bda97e-e32b-4a79-af48-f8356f3d5ce1',
                        'organization' => 'Scryfall',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data_and_scan'],
                    ],
                ],
                'images' => ['front' => 'magic-international-foundations-fr-53bda97e-e32b-4a79-af48-f8356f3d5ce1-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Ondefoudre']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'fr',
                                        'text' => "« Dompter un orage, c'est comme dompter une bête sauvage : une fois qu'on comprend ses besoins et ses désirs, on peut le diriger comme on l'entend. »\n—Ral Zarek",
                                    ],
                                ],
                            ],
                            'color_identity' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'R']]],
                            'mana_value' => ['status' => 'known', 'value' => '1'],
                            'mana_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'R', 'quantity' => '1']],
                            ],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Rituel']]],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'R']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => 'L\'Ondefoudre inflige 3 blessures à chaque adversaire.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'magic-international-foundations-fr-bf686a2a-3d20-4ae6-be27-66b5e21b44db' => [
                'number' => '0081',
                'namespace' => 'FDN',
                'rarity' => 'mythic',
                'name' => 'Chandra, forgeflamme',
                'artist' => 'Mark Winters',
                'card' => 'magic-818f908c-9af6-4edc-bb0e-193bc830e2e4',
                'source_identity' => [
                    'provider' => 'scryfall',
                    'identifier' => 'bf686a2a-3d20-4ae6-be27-66b5e21b44db',
                    'language_code' => 'fr',
                    'release' => '2024-11-15',
                    'illustration' => 'cbef1ef8-5b39-4d2c-8a7d-aa309f786ad6',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.scryfall.com/cards/bf686a2a-3d20-4ae6-be27-66b5e21b44db',
                        'organization' => 'Scryfall',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data_and_scan'],
                    ],
                ],
                'images' => ['front' => 'magic-international-foundations-fr-bf686a2a-3d20-4ae6-be27-66b5e21b44db-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Chandra, forgeflamme']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'mana_value' => ['status' => 'known', 'value' => '7'],
                            'mana_cost' => [
                                'status' => 'known',
                                'value' => [
                                    ['kind' => 'resource', 'symbol' => 'Generic', 'quantity' => '5'],
                                    ['kind' => 'resource', 'symbol' => 'R', 'quantity' => '1'],
                                    ['kind' => 'resource', 'symbol' => 'R', 'quantity' => '1'],
                                ],
                            ],
                            'loyalty' => ['status' => 'known', 'value' => '6'],
                            'subtypes' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Chandra']]],
                            'supertypes' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'légendaire']]],
                            'color_identity' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'R']]],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Planeswalker']]],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'R']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => '+2 : Ajoutez {R}{R}{R}. Exilez les trois cartes du dessus de votre bibliothèque. Choisissez-en une. Vous pouvez jouer cette carte ce tour-ci.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => '+1: Créez un jeton qui est une copie d\'une créature ciblée que vous contrôlez, excepté qu\'il a la célérité et « Au début de l\'étape de fin, sacrifiez ce jeton. »',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => '−4: Chandra inflige 8 blessures réparties comme vous le désirez entre n\'importe quel nombre de cibles, créatures et/ou planeswalkers.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'magic-international-foundations-fr-251bc73f-d39e-4b2b-8b52-13585e7550d6' => [
                'number' => '0098',
                'namespace' => 'FDN',
                'rarity' => 'common',
                'name' => 'Loup embusqué',
                'artist' => 'Paolo Parente',
                'card' => 'magic-4c48de92-e053-4af7-b936-d7ec0875e0d3',
                'source_identity' => [
                    'provider' => 'scryfall',
                    'identifier' => '251bc73f-d39e-4b2b-8b52-13585e7550d6',
                    'language_code' => 'fr',
                    'release' => '2024-11-15',
                    'illustration' => 'dc7acc4c-c7cc-4cd3-bcd9-fbba3c2c4f16',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.scryfall.com/cards/251bc73f-d39e-4b2b-8b52-13585e7550d6',
                        'organization' => 'Scryfall',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data_and_scan'],
                    ],
                ],
                'images' => ['front' => 'magic-international-foundations-fr-251bc73f-d39e-4b2b-8b52-13585e7550d6-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Loup embusqué']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'fr',
                                        'text' => 'Il reste parfaitement immobile et silencieux pendant des heures, caché dans le sous-bois, attendant que sa proie soit assez proche pour frapper.',
                                    ],
                                ],
                            ],
                            'mana_value' => ['status' => 'known', 'value' => '3'],
                            'mana_cost' => [
                                'status' => 'known',
                                'value' => [
                                    ['kind' => 'resource', 'symbol' => 'Generic', 'quantity' => '2'],
                                    ['kind' => 'resource', 'symbol' => 'G', 'quantity' => '1'],
                                ],
                            ],
                            'toughness' => ['status' => 'known', 'value' => '2'],
                            'subtypes' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'loup']]],
                            'power' => ['status' => 'known', 'value' => '4'],
                            'color_identity' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'G']]],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Créature']]],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'G']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => 'Flash (Vous pouvez lancer ce sort à tout moment où vous pourriez lancer un éphémère.)',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => 'Quand cette créature arrive, exilez jusqu\'à une carte ciblée depuis un cimetière.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'magic-international-foundations-fr-bdd8698c-83dc-40e9-9e3d-c00a077c0461' => [
                'number' => '0105',
                'namespace' => 'FDN',
                'rarity' => 'uncommon',
                'name' => 'Coup d\'abattage',
                'artist' => 'Miro Petrov',
                'card' => 'magic-fbfa19ca-98bb-4c7d-a04e-920a8aafb031',
                'source_identity' => [
                    'provider' => 'scryfall',
                    'identifier' => 'bdd8698c-83dc-40e9-9e3d-c00a077c0461',
                    'language_code' => 'fr',
                    'release' => '2024-11-15',
                    'illustration' => '59e41920-6519-43de-8997-7047184c4f05',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.scryfall.com/cards/bdd8698c-83dc-40e9-9e3d-c00a077c0461',
                        'organization' => 'Scryfall',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data_and_scan'],
                    ],
                ],
                'images' => ['front' => 'magic-international-foundations-fr-bdd8698c-83dc-40e9-9e3d-c00a077c0461-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Coup d\'abattage']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => '« Vous n\'êtes pas le bienvenu à Skemfar. »']],
                            ],
                            'color_identity' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'G']]],
                            'mana_value' => ['status' => 'known', 'value' => '3'],
                            'mana_cost' => [
                                'status' => 'known',
                                'value' => [
                                    ['kind' => 'resource', 'symbol' => 'Generic', 'quantity' => '2'],
                                    ['kind' => 'resource', 'symbol' => 'G', 'quantity' => '1'],
                                ],
                            ],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Rituel']]],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'G']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => 'Mettez un marqueur +1/+1 sur une créature ciblée que vous contrôlez. Ensuite, cette créature inflige un nombre de blessures égal à sa force à une créature ciblée qu\'un adversaire contrôle.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'magic-international-foundations-fr-a8e51f9d-53c7-454a-8642-d780fa93d39f' => [
                'number' => '0116',
                'namespace' => 'FDN',
                'rarity' => 'rare',
                'name' => 'Antienne des champions',
                'artist' => 'Chris Rallis',
                'card' => 'magic-f1d8e9a6-1903-4be5-8609-1009a463f393',
                'source_identity' => [
                    'provider' => 'scryfall',
                    'identifier' => 'a8e51f9d-53c7-454a-8642-d780fa93d39f',
                    'language_code' => 'fr',
                    'release' => '2024-11-15',
                    'illustration' => '624699f7-fdad-4a73-9cf8-63b62e880a9d',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.scryfall.com/cards/a8e51f9d-53c7-454a-8642-d780fa93d39f',
                        'organization' => 'Scryfall',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data_and_scan'],
                    ],
                ],
                'images' => ['front' => 'magic-international-foundations-fr-a8e51f9d-53c7-454a-8642-d780fa93d39f-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Antienne des champions']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'fr',
                                        'text' => 'Setessa est protégée par quatre factions de guerriers, chacune nommée d\'après un animal. Unies, elles peuvent repousser tout ce qui menace leur polis.',
                                    ],
                                ],
                            ],
                            'color_identity' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'G'], ['language_code' => 'fr', 'text' => 'W']],
                            ],
                            'mana_value' => ['status' => 'known', 'value' => '2'],
                            'mana_cost' => [
                                'status' => 'known',
                                'value' => [
                                    ['kind' => 'resource', 'symbol' => 'G', 'quantity' => '1'],
                                    ['kind' => 'resource', 'symbol' => 'W', 'quantity' => '1'],
                                ],
                            ],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Enchantement']]],
                            'colors' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'G'], ['language_code' => 'fr', 'text' => 'W']],
                            ],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            ['language_code' => 'fr', 'text' => 'Les créatures que vous contrôlez gagnent +1/+1.'],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'magic-international-foundations-fr-16c03d74-77d1-4461-84a2-eedb9bc337fb' => [
                'number' => '0127',
                'namespace' => 'FDN',
                'rarity' => 'rare',
                'name' => 'Étendard de parenté',
                'artist' => 'Olena Richards',
                'card' => 'magic-8c220dbd-6572-4715-aae6-dd09a4252d68',
                'source_identity' => [
                    'provider' => 'scryfall',
                    'identifier' => '16c03d74-77d1-4461-84a2-eedb9bc337fb',
                    'language_code' => 'fr',
                    'release' => '2024-11-15',
                    'illustration' => 'd0b8f42a-3415-4f28-b282-89be36917724',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.scryfall.com/cards/16c03d74-77d1-4461-84a2-eedb9bc337fb',
                        'organization' => 'Scryfall',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data_and_scan'],
                    ],
                ],
                'images' => ['front' => 'magic-international-foundations-fr-16c03d74-77d1-4461-84a2-eedb9bc337fb-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Étendard de parenté']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Artefact']]],
                            'mana_value' => ['status' => 'known', 'value' => '5'],
                            'mana_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Generic', 'quantity' => '5']],
                            ],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => 'Au moment où cet artefact arrive, choisissez un type de créature. Cet artefact arrive avec un marqueur « communauté » sur lui pour chaque créature que vous contrôlez du type choisi.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => 'Les créatures que vous contrôlez du type choisi gagnent +1/+1 pour chaque marqueur « communauté » sur cet artefact.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'magic-international-foundations-fr-7714823f-fa7d-4a03-8d99-34a9a4020d76' => [
                'number' => '0188',
                'namespace' => 'FDN',
                'rarity' => 'uncommon',
                'name' => 'Fissuration',
                'artist' => 'Jonas De Ro',
                'card' => 'magic-f9db72dc-9a5b-48a4-a86e-7464d9a2166a',
                'source_identity' => [
                    'provider' => 'scryfall',
                    'identifier' => '7714823f-fa7d-4a03-8d99-34a9a4020d76',
                    'language_code' => 'fr',
                    'release' => '2024-11-15',
                    'illustration' => 'e8fe1220-5413-4c41-92e3-9e32275c7bd5',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.scryfall.com/cards/7714823f-fa7d-4a03-8d99-34a9a4020d76',
                        'organization' => 'Scryfall',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data_and_scan'],
                    ],
                ],
                'images' => ['front' => 'magic-international-foundations-fr-7714823f-fa7d-4a03-8d99-34a9a4020d76-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Fissuration']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'fr',
                                        'text' => 'Le désert est une bête vorace, tout autant avide de chair que de pierre.',
                                    ],
                                ],
                            ],
                            'color_identity' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'R']]],
                            'mana_value' => ['status' => 'known', 'value' => '2'],
                            'mana_cost' => [
                                'status' => 'known',
                                'value' => [
                                    ['kind' => 'resource', 'symbol' => 'Generic', 'quantity' => '1'],
                                    ['kind' => 'resource', 'symbol' => 'R', 'quantity' => '1'],
                                ],
                            ],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Éphémère']]],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'R']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'fr', 'text' => 'Choisissez l\'un —']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => '• La Fissuration inflige 3 blessures à une créature ciblée.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'fr', 'text' => '• Détruisez un artefact ciblé.']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'magic-international-foundations-fr-aae18e75-9e29-423a-a22f-f97c4f249d18' => [
                'number' => '0216',
                'namespace' => 'FDN',
                'rarity' => 'mythic',
                'name' => 'Saison de dédoublement',
                'artist' => 'Chuck Lukacs',
                'card' => 'magic-01546b7d-a233-4176-8843-d732074dc5b6',
                'source_identity' => [
                    'provider' => 'scryfall',
                    'identifier' => 'aae18e75-9e29-423a-a22f-f97c4f249d18',
                    'language_code' => 'fr',
                    'release' => '2024-11-15',
                    'illustration' => '325884d5-0e57-4cbf-aa39-2a7b7ec645ae',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.scryfall.com/cards/aae18e75-9e29-423a-a22f-f97c4f249d18',
                        'organization' => 'Scryfall',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data_and_scan'],
                    ],
                ],
                'images' => ['front' => 'magic-international-foundations-fr-aae18e75-9e29-423a-a22f-f97c4f249d18-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Saison de dédoublement']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'color_identity' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'G']]],
                            'mana_value' => ['status' => 'known', 'value' => '5'],
                            'mana_cost' => [
                                'status' => 'known',
                                'value' => [
                                    ['kind' => 'resource', 'symbol' => 'Generic', 'quantity' => '4'],
                                    ['kind' => 'resource', 'symbol' => 'G', 'quantity' => '1'],
                                ],
                            ],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Enchantement']]],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'G']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => 'Si un effet devait créer au moins un jeton sous votre contrôle, il crée deux fois ce nombre de jetons à la place.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => 'Si un effet devait mettre au moins un marqueur sur un permanent que vous contrôlez, il met deux fois ce nombre de marqueurs sur ce permanent à la place.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'magic-international-foundations-fr-eb31bbef-8b93-4051-bb74-e468297e4d36' => [
                'number' => '0259',
                'namespace' => 'FDN',
                'rarity' => 'common',
                'name' => 'Cavernes du Sacrifice',
                'artist' => 'Adam Paquette',
                'card' => 'magic-64e29bfc-9313-4e8c-808c-bc27f6b018a6',
                'source_identity' => [
                    'provider' => 'scryfall',
                    'identifier' => 'eb31bbef-8b93-4051-bb74-e468297e4d36',
                    'language_code' => 'fr',
                    'release' => '2024-11-15',
                    'illustration' => '66494038-9f9f-4c39-8e92-812a0d17cc66',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.scryfall.com/cards/eb31bbef-8b93-4051-bb74-e468297e4d36',
                        'organization' => 'Scryfall',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data_and_scan'],
                    ],
                ],
                'images' => ['front' => 'magic-international-foundations-fr-eb31bbef-8b93-4051-bb74-e468297e4d36-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Cavernes du Sacrifice']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'color_identity' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'B'], ['language_code' => 'fr', 'text' => 'R']],
                            ],
                            'mana_value' => ['status' => 'known', 'value' => '0'],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Terrain']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'fr', 'text' => 'Ce terrain arrive engagé.']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            ['language_code' => 'fr', 'text' => 'Quand ce terrain arrive, vous gagnez 1 point de vie.'],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'fr', 'text' => '{T} : Ajoutez {B} ou {R}.']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ],
    [
        'parent' => ['magic', 'international', 'foundations', 'en'],
        'definitions' => [
            'magic-dfec65a0-6fb6-463d-aa62-e84a427db217' => $sharedDefinitions['magic-dfec65a0-6fb6-463d-aa62-e84a427db217'],
            'magic-1d4e7422-2e26-49ce-beef-08f61583089a' => $sharedDefinitions['magic-1d4e7422-2e26-49ce-beef-08f61583089a'],
            'magic-4f1b68d7-7d16-4bb1-af5f-f1708b23ca73' => $sharedDefinitions['magic-4f1b68d7-7d16-4bb1-af5f-f1708b23ca73'],
            'magic-291c7abf-9d64-4ba0-ae21-e3459edc9a95' => $sharedDefinitions['magic-291c7abf-9d64-4ba0-ae21-e3459edc9a95'],
            'magic-fe1556cc-32d0-4e51-bb15-f3fce669a5e1' => $sharedDefinitions['magic-fe1556cc-32d0-4e51-bb15-f3fce669a5e1'],
            'magic-28045b32-4c1a-40e5-a15d-524d0f8fe6ec' => $sharedDefinitions['magic-28045b32-4c1a-40e5-a15d-524d0f8fe6ec'],
            'magic-4e473298-0b67-42b8-90a8-3bcdd73da473' => $sharedDefinitions['magic-4e473298-0b67-42b8-90a8-3bcdd73da473'],
            'magic-68cc5065-0514-4adf-885f-da554e1db00a' => $sharedDefinitions['magic-68cc5065-0514-4adf-885f-da554e1db00a'],
            'magic-6cf50e21-0f60-4e9a-b910-ebe1bad2a29e' => $sharedDefinitions['magic-6cf50e21-0f60-4e9a-b910-ebe1bad2a29e'],
            'magic-fd505c02-c59e-476d-8e88-35da862ddc23' => $sharedDefinitions['magic-fd505c02-c59e-476d-8e88-35da862ddc23'],
            'magic-bb8cccc8-e56f-42fa-a0d7-fc889b5e1c7b' => $sharedDefinitions['magic-bb8cccc8-e56f-42fa-a0d7-fc889b5e1c7b'],
            'magic-818f908c-9af6-4edc-bb0e-193bc830e2e4' => $sharedDefinitions['magic-818f908c-9af6-4edc-bb0e-193bc830e2e4'],
            'magic-4c48de92-e053-4af7-b936-d7ec0875e0d3' => $sharedDefinitions['magic-4c48de92-e053-4af7-b936-d7ec0875e0d3'],
            'magic-f1d8e9a6-1903-4be5-8609-1009a463f393' => $sharedDefinitions['magic-f1d8e9a6-1903-4be5-8609-1009a463f393'],
            'magic-8c220dbd-6572-4715-aae6-dd09a4252d68' => $sharedDefinitions['magic-8c220dbd-6572-4715-aae6-dd09a4252d68'],
            'magic-f9db72dc-9a5b-48a4-a86e-7464d9a2166a' => $sharedDefinitions['magic-f9db72dc-9a5b-48a4-a86e-7464d9a2166a'],
            'magic-64e29bfc-9313-4e8c-808c-bc27f6b018a6' => $sharedDefinitions['magic-64e29bfc-9313-4e8c-808c-bc27f6b018a6'],
            'magic-68954295-54e3-4303-a6bc-fc4547a4e3a3' => [
                'name' => 'Llanowar Elves',
                'fields' => [
                    'mana_cost' => [['kind' => 'resource', 'symbol' => 'G', 'quantity' => '1']],
                    'mana_value' => '1',
                    'colors' => ['G'],
                    'color_identity' => ['G'],
                    'types' => ['Creature'],
                    'subtypes' => ['Elf', 'Druid'],
                    'power' => '1',
                    'toughness' => '1',
                ],
                'reference_flavor_text' => 'The elves of the Llanowar forest have defended it for generations. It is their sacred duty to keep outside influences from corrupting their ancestral home.',
                'abilities' => ['text-1' => ['kind' => 'ability', 'reference_text' => '{T}: Add {G}.']],
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://api.scryfall.com/cards/search?order=released&q=oracleid%3A68954295-54e3-4303-a6bc-fc4547a4e3a3&unique=prints',
                        'organization' => 'Scryfall',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'oracle_rules'],
                    ],
                ],
                'external_references' => [
                    [
                        'kind' => 'scryfall-oracle',
                        'identifier' => '68954295-54e3-4303-a6bc-fc4547a4e3a3',
                        'url' => 'https://api.scryfall.com/cards/search?order=released&q=oracleid%3A68954295-54e3-4303-a6bc-fc4547a4e3a3&unique=prints',
                    ],
                ],
            ],
        ],
        'printings' => [
            'magic-international-foundations-en-524a5d93-26ed-436d-a437-dc9460acce98' => [
                'number' => '0002',
                'namespace' => 'FDN',
                'rarity' => 'rare',
                'name' => 'Arahbo, the First Fang',
                'artist' => 'Simon Dominic',
                'card' => 'magic-dfec65a0-6fb6-463d-aa62-e84a427db217',
                'source_identity' => [
                    'provider' => 'scryfall',
                    'identifier' => '524a5d93-26ed-436d-a437-dc9460acce98',
                    'language_code' => 'en',
                    'release' => '2024-11-15',
                    'illustration' => 'c3685bbd-d6b1-4daa-809b-a5e579daa8b2',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.scryfall.com/cards/524a5d93-26ed-436d-a437-dc9460acce98',
                        'organization' => 'Scryfall',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data_and_scan'],
                    ],
                ],
                'images' => ['front' => 'magic-international-foundations-en-524a5d93-26ed-436d-a437-dc9460acce98-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Arahbo, the First Fang']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'en',
                                        'text' => 'It\'s said all cats in the Multiverse trace their lineage back to him, from the meekest kitten to the mightiest lion.',
                                    ],
                                ],
                            ],
                            'mana_value' => ['status' => 'known', 'value' => '3'],
                            'mana_cost' => [
                                'status' => 'known',
                                'value' => [
                                    ['kind' => 'resource', 'symbol' => 'Generic', 'quantity' => '2'],
                                    ['kind' => 'resource', 'symbol' => 'W', 'quantity' => '1'],
                                ],
                            ],
                            'toughness' => ['status' => 'known', 'value' => '2'],
                            'subtypes' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => 'Cat'], ['language_code' => 'en', 'text' => 'Avatar']],
                            ],
                            'supertypes' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Legendary']]],
                            'power' => ['status' => 'known', 'value' => '2'],
                            'color_identity' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'W']]],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Creature']]],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'W']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'en', 'text' => 'Other Cats you control get +1/+1.']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => 'Whenever Arahbo or another nontoken Cat you control enters, create a 1/1 white Cat creature token.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'magic-international-foundations-en-c80fc380-0499-4499-8a60-c43844c02c9b' => [
                'number' => '0003',
                'namespace' => 'FDN',
                'rarity' => 'common',
                'name' => 'Armasaur Guide',
                'artist' => 'Loïc Canavaggia',
                'card' => 'magic-1d4e7422-2e26-49ce-beef-08f61583089a',
                'source_identity' => [
                    'provider' => 'scryfall',
                    'identifier' => 'c80fc380-0499-4499-8a60-c43844c02c9b',
                    'language_code' => 'en',
                    'release' => '2024-11-15',
                    'illustration' => '5fb65b2c-0131-425e-a43a-44343e0e27da',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.scryfall.com/cards/c80fc380-0499-4499-8a60-c43844c02c9b',
                        'organization' => 'Scryfall',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data_and_scan'],
                    ],
                ],
                'images' => ['front' => 'magic-international-foundations-en-c80fc380-0499-4499-8a60-c43844c02c9b-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Armasaur Guide']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'en',
                                        'text' => 'The armasaur was skittish about the lanterns, until it noticed the captivating dance of its shadow along the walls.',
                                    ],
                                ],
                            ],
                            'mana_value' => ['status' => 'known', 'value' => '5'],
                            'mana_cost' => [
                                'status' => 'known',
                                'value' => [
                                    ['kind' => 'resource', 'symbol' => 'Generic', 'quantity' => '4'],
                                    ['kind' => 'resource', 'symbol' => 'W', 'quantity' => '1'],
                                ],
                            ],
                            'toughness' => ['status' => 'known', 'value' => '4'],
                            'subtypes' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Dinosaur']]],
                            'power' => ['status' => 'known', 'value' => '4'],
                            'color_identity' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'W']]],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Creature']]],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'W']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => 'Vigilance (Attacking doesn\'t cause this creature to tap.)',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => 'Whenever you attack with three or more creatures, put a +1/+1 counter on target creature you control.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'magic-international-foundations-en-809ee8ad-1573-49e5-9e84-b7cdd29efcae' => [
                'number' => '0005',
                'namespace' => 'FDN',
                'rarity' => 'rare',
                'name' => 'Celestial Armor',
                'artist' => 'Olena Richards',
                'card' => 'magic-4f1b68d7-7d16-4bb1-af5f-f1708b23ca73',
                'source_identity' => [
                    'provider' => 'scryfall',
                    'identifier' => '809ee8ad-1573-49e5-9e84-b7cdd29efcae',
                    'language_code' => 'en',
                    'release' => '2024-11-15',
                    'illustration' => '3f307c71-df5f-453b-9164-57c2b64467bb',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.scryfall.com/cards/809ee8ad-1573-49e5-9e84-b7cdd29efcae',
                        'organization' => 'Scryfall',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data_and_scan'],
                    ],
                ],
                'images' => ['front' => 'magic-international-foundations-en-809ee8ad-1573-49e5-9e84-b7cdd29efcae-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Celestial Armor']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'color_identity' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'W']]],
                            'mana_value' => ['status' => 'known', 'value' => '3'],
                            'mana_cost' => [
                                'status' => 'known',
                                'value' => [
                                    ['kind' => 'resource', 'symbol' => 'Generic', 'quantity' => '2'],
                                    ['kind' => 'resource', 'symbol' => 'W', 'quantity' => '1'],
                                ],
                            ],
                            'subtypes' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Equipment']]],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Artifact']]],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'W']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => 'Flash (You may cast this spell any time you could cast an instant.)',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => 'When this Equipment enters, attach it to target creature you control. That creature gains hexproof and indestructible until end of turn.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            ['language_code' => 'en', 'text' => 'Equipped creature gets +2/+0 and has flying.'],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => 'Equip {3}{W} ({3}{W}: Attach to target creature you control. Equip only as a sorcery.)',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'magic-international-foundations-en-905d3e02-ea06-45e7-9adb-c8e7583323a2' => [
                'number' => '0007',
                'namespace' => 'FDN',
                'rarity' => 'rare',
                'name' => 'Crystal Barricade',
                'artist' => 'Rockey Chen',
                'card' => 'magic-291c7abf-9d64-4ba0-ae21-e3459edc9a95',
                'source_identity' => [
                    'provider' => 'scryfall',
                    'identifier' => '905d3e02-ea06-45e7-9adb-c8e7583323a2',
                    'language_code' => 'en',
                    'release' => '2024-11-15',
                    'illustration' => 'c8440ca1-667a-4e68-aecd-79436db4c8e9',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.scryfall.com/cards/905d3e02-ea06-45e7-9adb-c8e7583323a2',
                        'organization' => 'Scryfall',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data_and_scan'],
                    ],
                ],
                'images' => ['front' => 'magic-international-foundations-en-905d3e02-ea06-45e7-9adb-c8e7583323a2-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Crystal Barricade']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => "\"Good as new!\"\n—Krek, daysquad captain"]],
                            ],
                            'mana_value' => ['status' => 'known', 'value' => '2'],
                            'mana_cost' => [
                                'status' => 'known',
                                'value' => [
                                    ['kind' => 'resource', 'symbol' => 'Generic', 'quantity' => '1'],
                                    ['kind' => 'resource', 'symbol' => 'W', 'quantity' => '1'],
                                ],
                            ],
                            'toughness' => ['status' => 'known', 'value' => '4'],
                            'subtypes' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Wall']]],
                            'power' => ['status' => 'known', 'value' => '0'],
                            'color_identity' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'W']]],
                            'types' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'Artifact'],
                                    ['language_code' => 'en', 'text' => 'Creature'],
                                ],
                            ],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'W']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'en', 'text' => 'Defender (This creature can\'t attack.)']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => 'You have hexproof. (You can\'t be the target of spells or abilities your opponents control.)',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => 'Prevent all noncombat damage that would be dealt to other creatures you control.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'magic-international-foundations-en-06431793-5dfe-4cbf-990b-4bcc960d1f31' => [
                'number' => '0029',
                'namespace' => 'FDN',
                'rarity' => 'uncommon',
                'name' => 'Arcane Epiphany',
                'artist' => 'Andrew Mar',
                'card' => 'magic-fe1556cc-32d0-4e51-bb15-f3fce669a5e1',
                'source_identity' => [
                    'provider' => 'scryfall',
                    'identifier' => '06431793-5dfe-4cbf-990b-4bcc960d1f31',
                    'language_code' => 'en',
                    'release' => '2024-11-15',
                    'illustration' => '612aa8d4-8bed-4f5d-9c1c-8cc407b50cff',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.scryfall.com/cards/06431793-5dfe-4cbf-990b-4bcc960d1f31',
                        'organization' => 'Scryfall',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data_and_scan'],
                    ],
                ],
                'images' => ['front' => 'magic-international-foundations-en-06431793-5dfe-4cbf-990b-4bcc960d1f31-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Arcane Epiphany']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'en',
                                        'text' => 'For years, the tome pulsed with forgotten spells and secrets, hungry for a mind strong enough to read it.',
                                    ],
                                ],
                            ],
                            'color_identity' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'U']]],
                            'mana_value' => ['status' => 'known', 'value' => '5'],
                            'mana_cost' => [
                                'status' => 'known',
                                'value' => [
                                    ['kind' => 'resource', 'symbol' => 'Generic', 'quantity' => '3'],
                                    ['kind' => 'resource', 'symbol' => 'U', 'quantity' => '1'],
                                    ['kind' => 'resource', 'symbol' => 'U', 'quantity' => '1'],
                                ],
                            ],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Instant']]],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'U']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => 'This spell costs {1} less to cast if you control a Wizard.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'en', 'text' => 'Draw three cards.']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'magic-international-foundations-en-334b5018-2da9-49f1-9d09-83d312ecfb02' => [
                'number' => '0030',
                'namespace' => 'FDN',
                'rarity' => 'rare',
                'name' => 'Archmage of Runes',
                'artist' => 'Kai Carpenter',
                'card' => 'magic-28045b32-4c1a-40e5-a15d-524d0f8fe6ec',
                'source_identity' => [
                    'provider' => 'scryfall',
                    'identifier' => '334b5018-2da9-49f1-9d09-83d312ecfb02',
                    'language_code' => 'en',
                    'release' => '2024-11-15',
                    'illustration' => 'd8dba0b7-cc09-4b36-a06a-cf31bef693d2',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.scryfall.com/cards/334b5018-2da9-49f1-9d09-83d312ecfb02',
                        'organization' => 'Scryfall',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data_and_scan'],
                    ],
                ],
                'images' => ['front' => 'magic-international-foundations-en-334b5018-2da9-49f1-9d09-83d312ecfb02-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Archmage of Runes']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'en',
                                        'text' => 'He\'s so intent on his study that others think him frozen in place.',
                                    ],
                                ],
                            ],
                            'mana_value' => ['status' => 'known', 'value' => '5'],
                            'mana_cost' => [
                                'status' => 'known',
                                'value' => [
                                    ['kind' => 'resource', 'symbol' => 'Generic', 'quantity' => '3'],
                                    ['kind' => 'resource', 'symbol' => 'U', 'quantity' => '1'],
                                    ['kind' => 'resource', 'symbol' => 'U', 'quantity' => '1'],
                                ],
                            ],
                            'toughness' => ['status' => 'known', 'value' => '6'],
                            'subtypes' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'Giant'],
                                    ['language_code' => 'en', 'text' => 'Wizard'],
                                ],
                            ],
                            'power' => ['status' => 'known', 'value' => '3'],
                            'color_identity' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'U']]],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Creature']]],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'U']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => 'Instant and sorcery spells you cast cost {1} less to cast.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => 'Whenever you cast an instant or sorcery spell, draw a card.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'magic-international-foundations-en-9b1d5b76-b07e-45c6-800d-4cfce085164f' => [
                'number' => '0031',
                'namespace' => 'FDN',
                'rarity' => 'common',
                'name' => 'Bigfin Bouncer',
                'artist' => 'Brent Hollowell',
                'card' => 'magic-4e473298-0b67-42b8-90a8-3bcdd73da473',
                'source_identity' => [
                    'provider' => 'scryfall',
                    'identifier' => '9b1d5b76-b07e-45c6-800d-4cfce085164f',
                    'language_code' => 'en',
                    'release' => '2024-11-15',
                    'illustration' => 'a69aa9f4-b607-480b-a84c-a3f29b1e8cf3',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.scryfall.com/cards/9b1d5b76-b07e-45c6-800d-4cfce085164f',
                        'organization' => 'Scryfall',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data_and_scan'],
                    ],
                ],
                'images' => ['front' => 'magic-international-foundations-en-9b1d5b76-b07e-45c6-800d-4cfce085164f-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Bigfin Bouncer']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => '"You know how to swim, don\'t ya, chum?"']],
                            ],
                            'mana_value' => ['status' => 'known', 'value' => '4'],
                            'mana_cost' => [
                                'status' => 'known',
                                'value' => [
                                    ['kind' => 'resource', 'symbol' => 'Generic', 'quantity' => '3'],
                                    ['kind' => 'resource', 'symbol' => 'U', 'quantity' => '1'],
                                ],
                            ],
                            'toughness' => ['status' => 'known', 'value' => '2'],
                            'subtypes' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'Shark'],
                                    ['language_code' => 'en', 'text' => 'Pirate'],
                                ],
                            ],
                            'power' => ['status' => 'known', 'value' => '3'],
                            'color_identity' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'U']]],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Creature']]],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'U']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => 'When this creature enters, return target creature an opponent controls to its owner\'s hand.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'magic-international-foundations-en-f2e0f538-5825-47e9-883c-3ec6fd5b25ea' => [
                'number' => '0054',
                'namespace' => 'FDN',
                'rarity' => 'rare',
                'name' => 'Abyssal Harvester',
                'artist' => 'Diana Franco',
                'card' => 'magic-68cc5065-0514-4adf-885f-da554e1db00a',
                'source_identity' => [
                    'provider' => 'scryfall',
                    'identifier' => 'f2e0f538-5825-47e9-883c-3ec6fd5b25ea',
                    'language_code' => 'en',
                    'release' => '2024-11-15',
                    'illustration' => 'bdd28109-f034-4bd4-9244-69311b04a4d5',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.scryfall.com/cards/f2e0f538-5825-47e9-883c-3ec6fd5b25ea',
                        'organization' => 'Scryfall',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data_and_scan'],
                    ],
                ],
                'images' => ['front' => 'magic-international-foundations-en-f2e0f538-5825-47e9-883c-3ec6fd5b25ea-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Abyssal Harvester']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'en',
                                        'text' => "\"Till the soil, spare no soul. / Neath the darkness, nightmares grow.\"\n—Children's nursery rhyme",
                                    ],
                                ],
                            ],
                            'mana_value' => ['status' => 'known', 'value' => '3'],
                            'mana_cost' => [
                                'status' => 'known',
                                'value' => [
                                    ['kind' => 'resource', 'symbol' => 'Generic', 'quantity' => '1'],
                                    ['kind' => 'resource', 'symbol' => 'B', 'quantity' => '1'],
                                    ['kind' => 'resource', 'symbol' => 'B', 'quantity' => '1'],
                                ],
                            ],
                            'toughness' => ['status' => 'known', 'value' => '2'],
                            'subtypes' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'Demon'],
                                    ['language_code' => 'en', 'text' => 'Warlock'],
                                ],
                            ],
                            'power' => ['status' => 'known', 'value' => '3'],
                            'color_identity' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'B']]],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Creature']]],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'B']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => '{T}: Exile target creature card from a graveyard that was put there this turn. Create a token that\'s a copy of it, except it\'s a Nightmare in addition to its other types. Then exile all other Nightmare tokens you control.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'magic-international-foundations-en-11040ecd-3153-4029-b42b-1441bc51ec34' => [
                'number' => '0057',
                'namespace' => 'FDN',
                'rarity' => 'rare',
                'name' => 'Blasphemous Edict',
                'artist' => 'Andrew Mar',
                'card' => 'magic-6cf50e21-0f60-4e9a-b910-ebe1bad2a29e',
                'source_identity' => [
                    'provider' => 'scryfall',
                    'identifier' => '11040ecd-3153-4029-b42b-1441bc51ec34',
                    'language_code' => 'en',
                    'release' => '2024-11-15',
                    'illustration' => 'f0443b74-a85a-4ef6-9098-426c8e15cf9c',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.scryfall.com/cards/11040ecd-3153-4029-b42b-1441bc51ec34',
                        'organization' => 'Scryfall',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data_and_scan'],
                    ],
                ],
                'images' => ['front' => 'magic-international-foundations-en-11040ecd-3153-4029-b42b-1441bc51ec34-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Blasphemous Edict']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'en',
                                        'text' => "\"A demonic pact is all fun and games until the bill comes due.\"\n—Liliana Vess",
                                    ],
                                ],
                            ],
                            'color_identity' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'B']]],
                            'mana_value' => ['status' => 'known', 'value' => '5'],
                            'mana_cost' => [
                                'status' => 'known',
                                'value' => [
                                    ['kind' => 'resource', 'symbol' => 'Generic', 'quantity' => '3'],
                                    ['kind' => 'resource', 'symbol' => 'B', 'quantity' => '1'],
                                    ['kind' => 'resource', 'symbol' => 'B', 'quantity' => '1'],
                                ],
                            ],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Sorcery']]],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'B']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => 'You may pay {B} rather than pay this spell\'s mana cost if there are thirteen or more creatures on the battlefield.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => 'Each player sacrifices thirteen creatures of their choice.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'magic-international-foundations-en-ce860ed4-a5bd-4347-9eab-dd716ea84db1' => [
                'number' => '0058',
                'namespace' => 'FDN',
                'rarity' => 'mythic',
                'name' => 'Bloodthirsty Conqueror',
                'artist' => 'Dmitry Burmak',
                'card' => 'magic-fd505c02-c59e-476d-8e88-35da862ddc23',
                'source_identity' => [
                    'provider' => 'scryfall',
                    'identifier' => 'ce860ed4-a5bd-4347-9eab-dd716ea84db1',
                    'language_code' => 'en',
                    'release' => '2024-11-15',
                    'illustration' => '8de741a4-aa6e-4ce3-abf9-4e8b5a7b783f',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.scryfall.com/cards/ce860ed4-a5bd-4347-9eab-dd716ea84db1',
                        'organization' => 'Scryfall',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data_and_scan'],
                    ],
                ],
                'images' => ['front' => 'magic-international-foundations-en-ce860ed4-a5bd-4347-9eab-dd716ea84db1-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Bloodthirsty Conqueror']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'en',
                                        'text' => '"This town swims with such exquisite blood. I will take every drop for my own."',
                                    ],
                                ],
                            ],
                            'mana_value' => ['status' => 'known', 'value' => '5'],
                            'mana_cost' => [
                                'status' => 'known',
                                'value' => [
                                    ['kind' => 'resource', 'symbol' => 'Generic', 'quantity' => '3'],
                                    ['kind' => 'resource', 'symbol' => 'B', 'quantity' => '1'],
                                    ['kind' => 'resource', 'symbol' => 'B', 'quantity' => '1'],
                                ],
                            ],
                            'toughness' => ['status' => 'known', 'value' => '5'],
                            'subtypes' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'Vampire'],
                                    ['language_code' => 'en', 'text' => 'Knight'],
                                ],
                            ],
                            'power' => ['status' => 'known', 'value' => '5'],
                            'color_identity' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'B']]],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Creature']]],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'B']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'en', 'text' => 'Flying, deathtouch']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => 'Whenever an opponent loses life, you gain that much life. (Damage causes loss of life.)',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'magic-international-foundations-en-8d1ec351-5e70-4eb2-b590-6bff94ef8178' => [
                'number' => '0079',
                'namespace' => 'FDN',
                'rarity' => 'uncommon',
                'name' => 'Boltwave',
                'artist' => 'Caio Monteiro',
                'card' => 'magic-bb8cccc8-e56f-42fa-a0d7-fc889b5e1c7b',
                'source_identity' => [
                    'provider' => 'scryfall',
                    'identifier' => '8d1ec351-5e70-4eb2-b590-6bff94ef8178',
                    'language_code' => 'en',
                    'release' => '2024-11-15',
                    'illustration' => '229ae5f9-7768-438c-a212-496ac4c9a1a5',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.scryfall.com/cards/8d1ec351-5e70-4eb2-b590-6bff94ef8178',
                        'organization' => 'Scryfall',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data_and_scan'],
                    ],
                ],
                'images' => ['front' => 'magic-international-foundations-en-8d1ec351-5e70-4eb2-b590-6bff94ef8178-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Boltwave']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'en',
                                        'text' => "\"Taming a storm is like taming a wild beast; once you understand its wants and needs, you can direct it any way you like.\"\n—Ral Zarek",
                                    ],
                                ],
                            ],
                            'color_identity' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'R']]],
                            'mana_value' => ['status' => 'known', 'value' => '1'],
                            'mana_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'R', 'quantity' => '1']],
                            ],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Sorcery']]],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'R']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'en', 'text' => 'Boltwave deals 3 damage to each opponent.']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'magic-international-foundations-en-a22d21ec-0fb3-4574-a803-6442ec13167e' => [
                'number' => '0081',
                'namespace' => 'FDN',
                'rarity' => 'mythic',
                'name' => 'Chandra, Flameshaper',
                'artist' => 'Mark Winters',
                'card' => 'magic-818f908c-9af6-4edc-bb0e-193bc830e2e4',
                'source_identity' => [
                    'provider' => 'scryfall',
                    'identifier' => 'a22d21ec-0fb3-4574-a803-6442ec13167e',
                    'language_code' => 'en',
                    'release' => '2024-11-15',
                    'illustration' => 'cbef1ef8-5b39-4d2c-8a7d-aa309f786ad6',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.scryfall.com/cards/a22d21ec-0fb3-4574-a803-6442ec13167e',
                        'organization' => 'Scryfall',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data_and_scan'],
                    ],
                ],
                'images' => ['front' => 'magic-international-foundations-en-a22d21ec-0fb3-4574-a803-6442ec13167e-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Chandra, Flameshaper']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'mana_value' => ['status' => 'known', 'value' => '7'],
                            'mana_cost' => [
                                'status' => 'known',
                                'value' => [
                                    ['kind' => 'resource', 'symbol' => 'Generic', 'quantity' => '5'],
                                    ['kind' => 'resource', 'symbol' => 'R', 'quantity' => '1'],
                                    ['kind' => 'resource', 'symbol' => 'R', 'quantity' => '1'],
                                ],
                            ],
                            'loyalty' => ['status' => 'known', 'value' => '6'],
                            'subtypes' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Chandra']]],
                            'supertypes' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Legendary']]],
                            'color_identity' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'R']]],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Planeswalker']]],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'R']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => '+2: Add {R}{R}{R}. Exile the top three cards of your library. Choose one. You may play that card this turn.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => '+1: Create a token that\'s a copy of target creature you control, except it has haste and "At the beginning of the end step, sacrifice this token."',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => '−4: Chandra deals 8 damage divided as you choose among any number of target creatures and/or planeswalkers.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'magic-international-foundations-en-2903832c-318e-42ab-bf58-c682ec2f7afd' => [
                'number' => '0098',
                'namespace' => 'FDN',
                'rarity' => 'common',
                'name' => 'Ambush Wolf',
                'artist' => 'Paolo Parente',
                'card' => 'magic-4c48de92-e053-4af7-b936-d7ec0875e0d3',
                'source_identity' => [
                    'provider' => 'scryfall',
                    'identifier' => '2903832c-318e-42ab-bf58-c682ec2f7afd',
                    'language_code' => 'en',
                    'release' => '2024-11-15',
                    'illustration' => 'dc7acc4c-c7cc-4cd3-bcd9-fbba3c2c4f16',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.scryfall.com/cards/2903832c-318e-42ab-bf58-c682ec2f7afd',
                        'organization' => 'Scryfall',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data_and_scan'],
                    ],
                ],
                'images' => ['front' => 'magic-international-foundations-en-2903832c-318e-42ab-bf58-c682ec2f7afd-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Ambush Wolf']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'en',
                                        'text' => 'It lies perfectly still and silent for hours, concealed in the undergrowth, until its prey draws close enough to strike.',
                                    ],
                                ],
                            ],
                            'mana_value' => ['status' => 'known', 'value' => '3'],
                            'mana_cost' => [
                                'status' => 'known',
                                'value' => [
                                    ['kind' => 'resource', 'symbol' => 'Generic', 'quantity' => '2'],
                                    ['kind' => 'resource', 'symbol' => 'G', 'quantity' => '1'],
                                ],
                            ],
                            'toughness' => ['status' => 'known', 'value' => '2'],
                            'subtypes' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Wolf']]],
                            'power' => ['status' => 'known', 'value' => '4'],
                            'color_identity' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'G']]],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Creature']]],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'G']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => 'Flash (You may cast this spell any time you could cast an instant.)',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => 'When this creature enters, exile up to one target card from a graveyard.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'magic-international-foundations-en-42fe3a40-9cbe-4235-86f9-32576aaebba8' => [
                'number' => '0116',
                'namespace' => 'FDN',
                'rarity' => 'rare',
                'name' => 'Anthem of Champions',
                'artist' => 'Chris Rallis',
                'card' => 'magic-f1d8e9a6-1903-4be5-8609-1009a463f393',
                'source_identity' => [
                    'provider' => 'scryfall',
                    'identifier' => '42fe3a40-9cbe-4235-86f9-32576aaebba8',
                    'language_code' => 'en',
                    'release' => '2024-11-15',
                    'illustration' => '624699f7-fdad-4a73-9cf8-63b62e880a9d',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.scryfall.com/cards/42fe3a40-9cbe-4235-86f9-32576aaebba8',
                        'organization' => 'Scryfall',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data_and_scan'],
                    ],
                ],
                'images' => ['front' => 'magic-international-foundations-en-42fe3a40-9cbe-4235-86f9-32576aaebba8-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Anthem of Champions']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'en',
                                        'text' => 'Setessa is protected by four warrior factions, each named for an animal. United, they can repel any threat to their polis.',
                                    ],
                                ],
                            ],
                            'color_identity' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => 'G'], ['language_code' => 'en', 'text' => 'W']],
                            ],
                            'mana_value' => ['status' => 'known', 'value' => '2'],
                            'mana_cost' => [
                                'status' => 'known',
                                'value' => [
                                    ['kind' => 'resource', 'symbol' => 'G', 'quantity' => '1'],
                                    ['kind' => 'resource', 'symbol' => 'W', 'quantity' => '1'],
                                ],
                            ],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Enchantment']]],
                            'colors' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => 'G'], ['language_code' => 'en', 'text' => 'W']],
                            ],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'en', 'text' => 'Creatures you control get +1/+1.']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'magic-international-foundations-en-a14c16c0-4053-46b0-8fa6-be8b4a7a1c8a' => [
                'number' => '0127',
                'namespace' => 'FDN',
                'rarity' => 'rare',
                'name' => 'Banner of Kinship',
                'artist' => 'Olena Richards',
                'card' => 'magic-8c220dbd-6572-4715-aae6-dd09a4252d68',
                'source_identity' => [
                    'provider' => 'scryfall',
                    'identifier' => 'a14c16c0-4053-46b0-8fa6-be8b4a7a1c8a',
                    'language_code' => 'en',
                    'release' => '2024-11-15',
                    'illustration' => 'd0b8f42a-3415-4f28-b282-89be36917724',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.scryfall.com/cards/a14c16c0-4053-46b0-8fa6-be8b4a7a1c8a',
                        'organization' => 'Scryfall',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data_and_scan'],
                    ],
                ],
                'images' => ['front' => 'magic-international-foundations-en-a14c16c0-4053-46b0-8fa6-be8b4a7a1c8a-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Banner of Kinship']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Artifact']]],
                            'mana_value' => ['status' => 'known', 'value' => '5'],
                            'mana_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Generic', 'quantity' => '5']],
                            ],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => 'As this artifact enters, choose a creature type. This artifact enters with a fellowship counter on it for each creature you control of the chosen type.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => 'Creatures you control of the chosen type get +1/+1 for each fellowship counter on this artifact.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'magic-international-foundations-en-548947dc-a5ca-43b5-9531-bcef20fa4ae5' => [
                'number' => '0188',
                'namespace' => 'FDN',
                'rarity' => 'uncommon',
                'name' => 'Abrade',
                'artist' => 'Jonas De Ro',
                'card' => 'magic-f9db72dc-9a5b-48a4-a86e-7464d9a2166a',
                'source_identity' => [
                    'provider' => 'scryfall',
                    'identifier' => '548947dc-a5ca-43b5-9531-bcef20fa4ae5',
                    'language_code' => 'en',
                    'release' => '2024-11-15',
                    'illustration' => 'e8fe1220-5413-4c41-92e3-9e32275c7bd5',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.scryfall.com/cards/548947dc-a5ca-43b5-9531-bcef20fa4ae5',
                        'organization' => 'Scryfall',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data_and_scan'],
                    ],
                ],
                'images' => ['front' => 'magic-international-foundations-en-548947dc-a5ca-43b5-9531-bcef20fa4ae5-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Abrade']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'en',
                                        'text' => 'The desert is a voracious beast, devouring both flesh and stone.',
                                    ],
                                ],
                            ],
                            'color_identity' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'R']]],
                            'mana_value' => ['status' => 'known', 'value' => '2'],
                            'mana_cost' => [
                                'status' => 'known',
                                'value' => [
                                    ['kind' => 'resource', 'symbol' => 'Generic', 'quantity' => '1'],
                                    ['kind' => 'resource', 'symbol' => 'R', 'quantity' => '1'],
                                ],
                            ],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Instant']]],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'R']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Choose one —']]],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'en', 'text' => '• Abrade deals 3 damage to target creature.']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'en', 'text' => '• Destroy target artifact.']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'magic-international-foundations-en-8b90dc92-cb66-41d9-89f9-2b6e3cfc8082' => [
                'number' => '0259',
                'namespace' => 'FDN',
                'rarity' => 'common',
                'name' => 'Bloodfell Caves',
                'artist' => 'Adam Paquette',
                'card' => 'magic-64e29bfc-9313-4e8c-808c-bc27f6b018a6',
                'source_identity' => [
                    'provider' => 'scryfall',
                    'identifier' => '8b90dc92-cb66-41d9-89f9-2b6e3cfc8082',
                    'language_code' => 'en',
                    'release' => '2024-11-15',
                    'illustration' => '66494038-9f9f-4c39-8e92-812a0d17cc66',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.scryfall.com/cards/8b90dc92-cb66-41d9-89f9-2b6e3cfc8082',
                        'organization' => 'Scryfall',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data_and_scan'],
                    ],
                ],
                'images' => ['front' => 'magic-international-foundations-en-8b90dc92-cb66-41d9-89f9-2b6e3cfc8082-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Bloodfell Caves']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'color_identity' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => 'B'], ['language_code' => 'en', 'text' => 'R']],
                            ],
                            'mana_value' => ['status' => 'known', 'value' => '0'],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Land']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'en', 'text' => 'This land enters tapped.']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'en', 'text' => 'When this land enters, you gain 1 life.']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'en', 'text' => '{T}: Add {B} or {R}.']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'magic-international-foundations-en-6a0b230b-d391-4998-a3f7-7b158a0ec2cd' => [
                'number' => '0227',
                'namespace' => 'FDN',
                'rarity' => 'common',
                'name' => 'Llanowar Elves',
                'artist' => 'Kev Walker',
                'card' => 'magic-68954295-54e3-4303-a6bc-fc4547a4e3a3',
                'group' => 'magic-fdn-llanowar-elves',
                'source_identity' => [
                    'provider' => 'scryfall',
                    'identifier' => '6a0b230b-d391-4998-a3f7-7b158a0ec2cd',
                    'language_code' => 'en',
                    'release' => '2024-11-15',
                    'illustration' => '96ffb0f9-113f-4fff-a45f-69cbb8d60890',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.scryfall.com/cards/6a0b230b-d391-4998-a3f7-7b158a0ec2cd',
                        'organization' => 'Scryfall',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data_and_scan'],
                    ],
                ],
                'images' => ['front' => 'magic-international-foundations-en-6a0b230b-d391-4998-a3f7-7b158a0ec2cd-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Llanowar Elves']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'en',
                                        'text' => 'The elves of the Llanowar forest have defended it for generations. It is their sacred duty to keep outside influences from corrupting their ancestral home.',
                                    ],
                                ],
                            ],
                            'mana_value' => ['status' => 'known', 'value' => '1'],
                            'mana_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'G', 'quantity' => '1']],
                            ],
                            'toughness' => ['status' => 'known', 'value' => '1'],
                            'subtypes' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => 'Elf'], ['language_code' => 'en', 'text' => 'Druid']],
                            ],
                            'power' => ['status' => 'known', 'value' => '1'],
                            'color_identity' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'G']]],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Creature']]],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'G']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => '{T}: Add {G}.']]],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'magic-international-foundations-en-cd43a84a-cde2-48f8-b6ab-1ec023c9e0c3' => [
                'number' => '0429',
                'namespace' => 'FDN',
                'rarity' => 'mythic',
                'name' => 'Llanowar Elves',
                'artist' => 'Hisashi Momose',
                'card' => 'magic-68954295-54e3-4303-a6bc-fc4547a4e3a3',
                'group' => 'magic-fdn-llanowar-elves',
                'source_identity' => [
                    'provider' => 'scryfall',
                    'identifier' => 'cd43a84a-cde2-48f8-b6ab-1ec023c9e0c3',
                    'language_code' => 'en',
                    'release' => '2024-11-15',
                    'illustration' => '192aa46e-d04f-447f-ac1b-f9b7424eb689',
                    'finish' => 'foil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.scryfall.com/cards/cd43a84a-cde2-48f8-b6ab-1ec023c9e0c3',
                        'organization' => 'Scryfall',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data_and_scan'],
                    ],
                ],
                'images' => ['front' => 'magic-international-foundations-en-cd43a84a-cde2-48f8-b6ab-1ec023c9e0c3-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Llanowar Elves']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'mana_value' => ['status' => 'known', 'value' => '1'],
                            'mana_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'G', 'quantity' => '1']],
                            ],
                            'toughness' => ['status' => 'known', 'value' => '1'],
                            'subtypes' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => 'Elf'], ['language_code' => 'en', 'text' => 'Druid']],
                            ],
                            'power' => ['status' => 'known', 'value' => '1'],
                            'color_identity' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'G']]],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Creature']]],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'G']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => '{T}: Add {G}.']]],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ],
    [
        'parent' => ['magic', 'international', 'innistrad', 'en'],
        'definitions' => [
            'magic-edd531b9-f615-4399-8c8c-1c5e18c4acbf' => [
                'name' => 'Delver of Secrets',
                'parts' => [
                    'front' => [
                        'role' => 'front',
                        'name' => 'Delver of Secrets',
                        'fields' => [
                            'mana_cost' => [['kind' => 'resource', 'symbol' => 'U', 'quantity' => '1']],
                            'mana_value' => '1',
                            'colors' => ['U'],
                            'color_identity' => ['U'],
                            'types' => ['Creature'],
                            'subtypes' => ['Human', 'Wizard'],
                            'power' => '1',
                            'toughness' => '1',
                        ],
                        'abilities' => [
                            'text-1' => [
                                'kind' => 'ability',
                                'reference_text' => 'At the beginning of your upkeep, look at the top card of your library. You may reveal that card. If an instant or sorcery card is revealed this way, transform this creature.',
                            ],
                        ],
                    ],
                    'back' => [
                        'role' => 'back',
                        'name' => 'Insectile Aberration',
                        'fields' => [
                            'colors' => ['U'],
                            'color_identity' => ['U'],
                            'types' => ['Creature'],
                            'subtypes' => ['Human', 'Insect'],
                            'power' => '3',
                            'toughness' => '2',
                        ],
                        'reference_flavor_text' => "\"Unfortunately, all my test animals have died or escaped, so I shall be the final subject. I feel no fear. This is a momentous night.\"\n—Laboratory notes, final entry",
                        'abilities' => ['text-1' => ['kind' => 'ability', 'reference_text' => 'Flying']],
                    ],
                ],
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://api.scryfall.com/cards/search?order=released&q=oracleid%3Aedd531b9-f615-4399-8c8c-1c5e18c4acbf&unique=prints',
                        'organization' => 'Scryfall',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'oracle_rules'],
                    ],
                ],
                'external_references' => [
                    [
                        'kind' => 'scryfall-oracle',
                        'identifier' => 'edd531b9-f615-4399-8c8c-1c5e18c4acbf',
                        'url' => 'https://api.scryfall.com/cards/search?order=released&q=oracleid%3Aedd531b9-f615-4399-8c8c-1c5e18c4acbf&unique=prints',
                    ],
                ],
            ],
        ],
        'printings' => [
            'magic-international-innistrad-en-11bf83bb-c95b-4b4f-9a56-ce7a1816307a' => [
                'number' => '51a',
                'denominator' => '264',
                'namespace' => 'ISD',
                'rarity' => 'common',
                'name' => 'Delver of Secrets',
                'artist' => 'Nils Hamm',
                'card' => 'magic-edd531b9-f615-4399-8c8c-1c5e18c4acbf',
                'references' => [['type' => 'collector-number', 'value' => '51b', 'namespace' => 'ISD', 'denominator' => '264']],
                'source_identity' => [
                    'provider' => 'scryfall',
                    'identifier' => '11bf83bb-c95b-4b4f-9a56-ce7a1816307a',
                    'language_code' => 'en',
                    'release' => '2011-09-30',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.scryfall.com/cards/11bf83bb-c95b-4b4f-9a56-ce7a1816307a',
                        'organization' => 'Scryfall',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data_and_scan'],
                    ],
                ],
                'images' => [
                    'front' => 'magic-international-innistrad-en-11bf83bb-c95b-4b4f-9a56-ce7a1816307a-front',
                    'back' => 'magic-international-innistrad-en-11bf83bb-c95b-4b4f-9a56-ce7a1816307a-back',
                ],
                'faces' => [
                    'front' => [
                        'magic-edd531b9-f615-4399-8c8c-1c5e18c4acbf/front' => [
                            'snapshot' => [
                                'version' => 1,
                                'fields' => [
                                    'name' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'en', 'text' => 'Delver of Secrets']],
                                    ],
                                    'subtitle' => ['status' => 'absent'],
                                    'flavor_text' => ['status' => 'absent'],
                                    'mana_value' => ['status' => 'known', 'value' => '1'],
                                    'mana_cost' => [
                                        'status' => 'known',
                                        'value' => [['kind' => 'resource', 'symbol' => 'U', 'quantity' => '1']],
                                    ],
                                    'toughness' => ['status' => 'known', 'value' => '1'],
                                    'subtypes' => [
                                        'status' => 'known',
                                        'value' => [
                                            ['language_code' => 'en', 'text' => 'Human'],
                                            ['language_code' => 'en', 'text' => 'Wizard'],
                                        ],
                                    ],
                                    'power' => ['status' => 'known', 'value' => '1'],
                                    'color_identity' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'U']]],
                                    'types' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Creature']]],
                                    'colors' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'U']]],
                                ],
                                'blocks' => [
                                    'status' => 'known',
                                    'value' => [
                                        [
                                            'kind' => 'ability',
                                            'title' => ['status' => 'absent'],
                                            'text' => [
                                                'status' => 'known',
                                                'value' => [
                                                    [
                                                        'language_code' => 'en',
                                                        'text' => 'At the beginning of your upkeep, look at the top card of your library. You may reveal that card. If an instant or sorcery card is revealed this way, transform Delver of Secrets.',
                                                    ],
                                                ],
                                            ],
                                            'cost' => ['status' => 'absent'],
                                            'value' => ['status' => 'absent'],
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                    'back' => [
                        'magic-edd531b9-f615-4399-8c8c-1c5e18c4acbf/back' => [
                            'snapshot' => [
                                'version' => 1,
                                'fields' => [
                                    'name' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'en', 'text' => 'Insectile Aberration']],
                                    ],
                                    'subtitle' => ['status' => 'absent'],
                                    'flavor_text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => "\"Unfortunately, all my test animals have died or escaped, so I shall be the final subject. I feel no fear. This is a momentous night.\"\n—Laboratory notes, final entry",
                                            ],
                                        ],
                                    ],
                                    'color_identity' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'U']]],
                                    'power' => ['status' => 'known', 'value' => '3'],
                                    'toughness' => ['status' => 'known', 'value' => '2'],
                                    'subtypes' => [
                                        'status' => 'known',
                                        'value' => [
                                            ['language_code' => 'en', 'text' => 'Human'],
                                            ['language_code' => 'en', 'text' => 'Insect'],
                                        ],
                                    ],
                                    'types' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Creature']]],
                                    'colors' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'U']]],
                                ],
                                'blocks' => [
                                    'status' => 'known',
                                    'value' => [
                                        [
                                            'kind' => 'ability',
                                            'title' => ['status' => 'absent'],
                                            'text' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Flying']]],
                                            'cost' => ['status' => 'absent'],
                                            'value' => ['status' => 'absent'],
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ],
    [
        'parent' => ['magic', 'international', 'foundations', 'de'],
        'definitions' => [
            'magic-4f1b68d7-7d16-4bb1-af5f-f1708b23ca73' => $sharedDefinitions['magic-4f1b68d7-7d16-4bb1-af5f-f1708b23ca73'],
        ],
        'printings' => [
            'magic-international-foundations-de-94cc3baf-77d3-4a73-bbc0-76f4e27602c0' => [
                'number' => '0005',
                'namespace' => 'FDN',
                'rarity' => 'rare',
                'name' => 'Himmlischer Harnisch',
                'artist' => 'Olena Richards',
                'card' => 'magic-4f1b68d7-7d16-4bb1-af5f-f1708b23ca73',
                'source_identity' => [
                    'provider' => 'scryfall',
                    'identifier' => '94cc3baf-77d3-4a73-bbc0-76f4e27602c0',
                    'language_code' => 'de',
                    'release' => '2024-11-15',
                    'illustration' => '3f307c71-df5f-453b-9164-57c2b64467bb',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.scryfall.com/cards/94cc3baf-77d3-4a73-bbc0-76f4e27602c0',
                        'organization' => 'Scryfall',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'de', 'field' => 'printed_data_and_scan'],
                    ],
                ],
                'images' => ['front' => 'magic-international-foundations-de-94cc3baf-77d3-4a73-bbc0-76f4e27602c0-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'de', 'text' => 'Himmlischer Harnisch']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'color_identity' => ['status' => 'known', 'value' => [['language_code' => 'de', 'text' => 'W']]],
                            'mana_value' => ['status' => 'known', 'value' => '3'],
                            'mana_cost' => [
                                'status' => 'known',
                                'value' => [
                                    ['kind' => 'resource', 'symbol' => 'Generic', 'quantity' => '2'],
                                    ['kind' => 'resource', 'symbol' => 'W', 'quantity' => '1'],
                                ],
                            ],
                            'subtypes' => ['status' => 'known', 'value' => [['language_code' => 'de', 'text' => 'Ausrüstung']]],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'de', 'text' => 'Artefakt']]],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'de', 'text' => 'W']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'de',
                                                'text' => 'Aufblitzen (Du kannst diesen Zauberspruch zu jedem Zeitpunkt wirken, zu dem du einen Spontanzauber wirken könntest.)',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'de',
                                                'text' => 'Wenn diese Ausrüstung ins Spiel kommt, lege sie an eine Kreatur deiner Wahl an, die du kontrollierst. Jene Kreatur erhält Fluchsicherheit und Unzerstörbarkeit bis zum Ende des Zuges.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'de',
                                                'text' => 'Die ausgerüstete Kreatur erhält +2/+0 und hat Flugfähigkeit.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'de',
                                                'text' => 'Ausrüsten {3}{W} ({3}{W}: Lege diese Karte an eine Kreatur deiner Wahl an, die du kontrollierst. Spiele Ausrüsten wie eine Hexerei.)',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ],
    [
        'parent' => ['magic', 'international', 'foundations', 'es'],
        'definitions' => [
            'magic-fe1556cc-32d0-4e51-bb15-f3fce669a5e1' => $sharedDefinitions['magic-fe1556cc-32d0-4e51-bb15-f3fce669a5e1'],
        ],
        'printings' => [
            'magic-international-foundations-es-8f3cddc4-4556-4b15-99cb-3877ba35fd40' => [
                'number' => '0029',
                'namespace' => 'FDN',
                'rarity' => 'uncommon',
                'name' => 'Epifanía arcana',
                'artist' => 'Andrew Mar',
                'card' => 'magic-fe1556cc-32d0-4e51-bb15-f3fce669a5e1',
                'source_identity' => [
                    'provider' => 'scryfall',
                    'identifier' => '8f3cddc4-4556-4b15-99cb-3877ba35fd40',
                    'language_code' => 'es',
                    'release' => '2024-11-15',
                    'illustration' => '612aa8d4-8bed-4f5d-9c1c-8cc407b50cff',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.scryfall.com/cards/8f3cddc4-4556-4b15-99cb-3877ba35fd40',
                        'organization' => 'Scryfall',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'es', 'field' => 'printed_data_and_scan'],
                    ],
                ],
                'images' => ['front' => 'magic-international-foundations-es-8f3cddc4-4556-4b15-99cb-3877ba35fd40-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'es', 'text' => 'Epifanía arcana']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'es',
                                        'text' => 'Durante años, el tomo vibró con hechizos y secretos olvidados, en busca de una mente lo suficientemente fuerte como para leerlo.',
                                    ],
                                ],
                            ],
                            'color_identity' => ['status' => 'known', 'value' => [['language_code' => 'es', 'text' => 'U']]],
                            'mana_value' => ['status' => 'known', 'value' => '5'],
                            'mana_cost' => [
                                'status' => 'known',
                                'value' => [
                                    ['kind' => 'resource', 'symbol' => 'Generic', 'quantity' => '3'],
                                    ['kind' => 'resource', 'symbol' => 'U', 'quantity' => '1'],
                                    ['kind' => 'resource', 'symbol' => 'U', 'quantity' => '1'],
                                ],
                            ],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'es', 'text' => 'Instantáneo']]],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'es', 'text' => 'U']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'es',
                                                'text' => 'Te cuesta {1} menos lanzar este hechizo si controlas un Hechicero.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'es', 'text' => 'Roba tres cartas.']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ],
    [
        'parent' => ['magic', 'international', 'foundations', 'it'],
        'definitions' => [
            'magic-bb8cccc8-e56f-42fa-a0d7-fc889b5e1c7b' => $sharedDefinitions['magic-bb8cccc8-e56f-42fa-a0d7-fc889b5e1c7b'],
        ],
        'printings' => [
            'magic-international-foundations-it-ee237fc0-32e3-494b-bd99-865c80faf4c4' => [
                'number' => '0079',
                'namespace' => 'FDN',
                'rarity' => 'uncommon',
                'name' => 'Onda Elettrostatica',
                'artist' => 'Caio Monteiro',
                'card' => 'magic-bb8cccc8-e56f-42fa-a0d7-fc889b5e1c7b',
                'source_identity' => [
                    'provider' => 'scryfall',
                    'identifier' => 'ee237fc0-32e3-494b-bd99-865c80faf4c4',
                    'language_code' => 'it',
                    'release' => '2024-11-15',
                    'illustration' => '229ae5f9-7768-438c-a212-496ac4c9a1a5',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.scryfall.com/cards/ee237fc0-32e3-494b-bd99-865c80faf4c4',
                        'organization' => 'Scryfall',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'it', 'field' => 'printed_data_and_scan'],
                    ],
                ],
                'images' => ['front' => 'magic-international-foundations-it-ee237fc0-32e3-494b-bd99-865c80faf4c4-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'it', 'text' => 'Onda Elettrostatica']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'it',
                                        'text' => "\"Domare una tempesta è come domare una bestia selvatica; una volta capito cosa vuole e di cosa ha bisogno, puoi reindirizzarla come vuoi.\"\n—Ral Zarek",
                                    ],
                                ],
                            ],
                            'color_identity' => ['status' => 'known', 'value' => [['language_code' => 'it', 'text' => 'R']]],
                            'mana_value' => ['status' => 'known', 'value' => '1'],
                            'mana_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'R', 'quantity' => '1']],
                            ],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'it', 'text' => 'Stregoneria']]],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'it', 'text' => 'R']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'it',
                                                'text' => 'L\'Onda Elettrostatica infligge 3 danni a ogni avversario.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ],
    [
        'parent' => ['magic', 'international', 'foundations', 'ja'],
        'definitions' => [
            'magic-818f908c-9af6-4edc-bb0e-193bc830e2e4' => $sharedDefinitions['magic-818f908c-9af6-4edc-bb0e-193bc830e2e4'],
            'magic-fd505c02-c59e-476d-8e88-35da862ddc23' => $sharedDefinitions['magic-fd505c02-c59e-476d-8e88-35da862ddc23'],
        ],
        'printings' => [
            'magic-international-foundations-ja-c912db6f-d4e4-4e34-92a8-881b3a0473aa' => [
                'number' => '0081',
                'namespace' => 'FDN',
                'rarity' => 'mythic',
                'name' => '整炎師、チャンドラ',
                'artist' => 'Mark Winters',
                'card' => 'magic-818f908c-9af6-4edc-bb0e-193bc830e2e4',
                'source_identity' => [
                    'provider' => 'scryfall',
                    'identifier' => 'c912db6f-d4e4-4e34-92a8-881b3a0473aa',
                    'language_code' => 'ja',
                    'release' => '2024-11-15',
                    'illustration' => 'cbef1ef8-5b39-4d2c-8a7d-aa309f786ad6',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.scryfall.com/cards/c912db6f-d4e4-4e34-92a8-881b3a0473aa',
                        'organization' => 'Scryfall',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'ja', 'field' => 'printed_data_and_scan'],
                    ],
                ],
                'images' => ['front' => 'magic-international-foundations-ja-c912db6f-d4e4-4e34-92a8-881b3a0473aa-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'ja', 'text' => '整炎師、チャンドラ']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'color_identity' => ['status' => 'known', 'value' => [['language_code' => 'ja', 'text' => 'R']]],
                            'mana_value' => ['status' => 'known', 'value' => '7'],
                            'mana_cost' => [
                                'status' => 'known',
                                'value' => [
                                    ['kind' => 'resource', 'symbol' => 'Generic', 'quantity' => '5'],
                                    ['kind' => 'resource', 'symbol' => 'R', 'quantity' => '1'],
                                    ['kind' => 'resource', 'symbol' => 'R', 'quantity' => '1'],
                                ],
                            ],
                            'loyalty' => ['status' => 'known', 'value' => '6'],
                            'subtypes' => ['status' => 'known', 'value' => [['language_code' => 'ja', 'text' => 'チャンドラ']]],
                            'supertypes' => ['status' => 'known', 'value' => [['language_code' => 'ja', 'text' => '伝説の']]],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'ja', 'text' => 'プレインズウォーカー']]],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'ja', 'text' => 'R']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'ja',
                                                'text' => '+2：{R}{R}{R}を加える。あなたのライブラリーの一番上にあるカード３枚を追放する。そのうちの１枚を選ぶ。このターン、それをプレイしてもよい。',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'ja',
                                                'text' => '+1：あなたがコントロールしているクリーチャー１体を対象とする。速攻と「終了ステップの開始時に、このトークンを生け贄に捧げる。」を持つことを除き、それのコピーであるトークン１つを生成する。',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'ja',
                                                'text' => '-4：望む数の、クリーチャーやプレインズウォーカーを対象とし、８点分を割り振る。これはそれらにその割り振ったダメージを与える。',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'magic-international-foundations-ja-10b08f22-82d8-42f3-af4b-6da9d4018713' => [
                'number' => '0058',
                'namespace' => 'FDN',
                'rarity' => 'mythic',
                'name' => '血に飢えた征服者',
                'artist' => 'Dmitry Burmak',
                'card' => 'magic-fd505c02-c59e-476d-8e88-35da862ddc23',
                'source_identity' => [
                    'provider' => 'scryfall',
                    'identifier' => '10b08f22-82d8-42f3-af4b-6da9d4018713',
                    'language_code' => 'ja',
                    'release' => '2024-11-15',
                    'illustration' => '8de741a4-aa6e-4ce3-abf9-4e8b5a7b783f',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.scryfall.com/cards/10b08f22-82d8-42f3-af4b-6da9d4018713',
                        'organization' => 'Scryfall',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'ja', 'field' => 'printed_data_and_scan'],
                    ],
                ],
                'images' => ['front' => 'magic-international-foundations-ja-10b08f22-82d8-42f3-af4b-6da9d4018713-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'ja', 'text' => '血に飢えた征服者']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'ja', 'text' => '「この街にはかくも絶品の血が溢れている。その雫、一滴たりとも零さず、我が飲み干そう。」']],
                            ],
                            'mana_value' => ['status' => 'known', 'value' => '5'],
                            'mana_cost' => [
                                'status' => 'known',
                                'value' => [
                                    ['kind' => 'resource', 'symbol' => 'Generic', 'quantity' => '3'],
                                    ['kind' => 'resource', 'symbol' => 'B', 'quantity' => '1'],
                                    ['kind' => 'resource', 'symbol' => 'B', 'quantity' => '1'],
                                ],
                            ],
                            'toughness' => ['status' => 'known', 'value' => '5'],
                            'subtypes' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'ja', 'text' => '吸血鬼'], ['language_code' => 'ja', 'text' => '騎士']],
                            ],
                            'power' => ['status' => 'known', 'value' => '5'],
                            'color_identity' => ['status' => 'known', 'value' => [['language_code' => 'ja', 'text' => 'B']]],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'ja', 'text' => 'クリーチャー']]],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'ja', 'text' => 'B']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => ['status' => 'known', 'value' => [['language_code' => 'ja', 'text' => '飛行、接死']]],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'ja',
                                                'text' => '対戦相手がライフを失うたび、あなたはその点数に等しい点数のライフを得る。（ダメージによりライフは失われる。）',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ],
    [
        'parent' => ['magic', 'international', 'khans-of-tarkir', 'ko'],
        'definitions' => [
            'magic-3b7d4206-0d88-407b-ace5-d5d28881bf95' => $sharedDefinitions['magic-3b7d4206-0d88-407b-ace5-d5d28881bf95'],
        ],
        'printings' => [
            'magic-international-khans-of-tarkir-ko-112e03d4-ed93-458b-8794-ce9cd7f7b74d' => [
                'number' => '160',
                'denominator' => '269',
                'namespace' => 'KTK',
                'rarity' => 'rare',
                'name' => '아브잔의 지배력',
                'artist' => 'Mark Winters',
                'card' => 'magic-3b7d4206-0d88-407b-ace5-d5d28881bf95',
                'source_identity' => [
                    'provider' => 'scryfall',
                    'identifier' => '112e03d4-ed93-458b-8794-ce9cd7f7b74d',
                    'language_code' => 'ko',
                    'release' => '2014-09-26',
                    'illustration' => 'f0e9fd90-a137-4d57-b0c9-3cb3e51e1a18',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.scryfall.com/cards/112e03d4-ed93-458b-8794-ce9cd7f7b74d',
                        'organization' => 'Scryfall',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'ko', 'field' => 'printed_data_and_scan'],
                    ],
                ],
                'images' => ['front' => 'magic-international-khans-of-tarkir-ko-112e03d4-ed93-458b-8794-ce9cd7f7b74d-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'ko', 'text' => '아브잔의 지배력']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'color_identity' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'ko', 'text' => 'B'],
                                    ['language_code' => 'ko', 'text' => 'G'],
                                    ['language_code' => 'ko', 'text' => 'W'],
                                ],
                            ],
                            'mana_value' => ['status' => 'known', 'value' => '3'],
                            'mana_cost' => [
                                'status' => 'known',
                                'value' => [
                                    ['kind' => 'resource', 'symbol' => 'W', 'quantity' => '1'],
                                    ['kind' => 'resource', 'symbol' => 'B', 'quantity' => '1'],
                                    ['kind' => 'resource', 'symbol' => 'G', 'quantity' => '1'],
                                ],
                            ],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'ko', 'text' => '부여마법']]],
                            'colors' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'ko', 'text' => 'B'],
                                    ['language_code' => 'ko', 'text' => 'G'],
                                    ['language_code' => 'ko', 'text' => 'W'],
                                ],
                            ],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'ko',
                                                'text' => '아브잔의 지배력이 전장에 들어올 때, 당신이 조종하는 각 생물에 +1/+1 카운터 한 개를 올려놓는다.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'ko',
                                                'text' => '당신이 조종하는 생물 중 토큰이 아닌 생물이 죽을 때마다, 비행을 가진 1/1 백색 신령 생물 토큰 한 개를 전장에 놓는다.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ],
    [
        'parent' => ['magic', 'international', 'khans-of-tarkir', 'pt'],
        'definitions' => [
            'magic-3d98af5f-7a0b-4a5a-b3e4-f3c9d150c993' => $sharedDefinitions['magic-3d98af5f-7a0b-4a5a-b3e4-f3c9d150c993'],
        ],
        'printings' => [
            'magic-international-khans-of-tarkir-pt-07716bea-8896-40c3-8da5-3f249f251a36' => [
                'number' => '159',
                'denominator' => '269',
                'namespace' => 'KTK',
                'rarity' => 'common',
                'name' => 'Abominação de Gudul',
                'artist' => 'Erica Yang',
                'card' => 'magic-3d98af5f-7a0b-4a5a-b3e4-f3c9d150c993',
                'source_identity' => [
                    'provider' => 'scryfall',
                    'identifier' => '07716bea-8896-40c3-8da5-3f249f251a36',
                    'language_code' => 'pt',
                    'release' => '2014-09-26',
                    'illustration' => 'ef59d0ae-0b5d-422b-ad71-8fd66ddadd47',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.scryfall.com/cards/07716bea-8896-40c3-8da5-3f249f251a36',
                        'organization' => 'Scryfall',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'pt', 'field' => 'printed_data_and_scan'],
                    ],
                ],
                'images' => ['front' => 'magic-international-khans-of-tarkir-pt-07716bea-8896-40c3-8da5-3f249f251a36-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'pt', 'text' => 'Abominação de Gudul']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'mana_value' => ['status' => 'known', 'value' => '6'],
                            'mana_cost' => [
                                'status' => 'known',
                                'value' => [
                                    ['kind' => 'resource', 'symbol' => 'Generic', 'quantity' => '3'],
                                    ['kind' => 'resource', 'symbol' => 'B', 'quantity' => '1'],
                                    ['kind' => 'resource', 'symbol' => 'G', 'quantity' => '1'],
                                    ['kind' => 'resource', 'symbol' => 'U', 'quantity' => '1'],
                                ],
                            ],
                            'toughness' => ['status' => 'known', 'value' => '4'],
                            'subtypes' => ['status' => 'known', 'value' => [['language_code' => 'pt', 'text' => 'Horror']]],
                            'power' => ['status' => 'known', 'value' => '3'],
                            'color_identity' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'pt', 'text' => 'B'],
                                    ['language_code' => 'pt', 'text' => 'G'],
                                    ['language_code' => 'pt', 'text' => 'U'],
                                ],
                            ],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'pt', 'text' => 'Criatura']]],
                            'colors' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'pt', 'text' => 'B'],
                                    ['language_code' => 'pt', 'text' => 'G'],
                                    ['language_code' => 'pt', 'text' => 'U'],
                                ],
                            ],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => ['status' => 'known', 'value' => [['language_code' => 'pt', 'text' => 'Voar']]],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'pt',
                                                'text' => 'Toda vez que Abominação de Gudul causa dano de combate a um jogador, você pode comprar um card. Se fizer isso, descarte um card.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'pt',
                                                'text' => 'Metamorfose {2}{B}{G}{U} (Você pode conjurar este card com a face voltada para baixo como uma criatura 2/2 por {3}. Volte sua face para cima a qualquer momento pagando seu custo de metamorfose.)',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ],
    [
        'parent' => ['magic', 'international', 'khans-of-tarkir', 'ru'],
        'definitions' => [
            'magic-3b7d4206-0d88-407b-ace5-d5d28881bf95' => $sharedDefinitions['magic-3b7d4206-0d88-407b-ace5-d5d28881bf95'],
        ],
        'printings' => [
            'magic-international-khans-of-tarkir-ru-9c3911e3-c9f7-4c07-9662-629d39a2bbbb' => [
                'number' => '160',
                'denominator' => '269',
                'namespace' => 'KTK',
                'rarity' => 'rare',
                'name' => 'Возвышение Абзана',
                'artist' => 'Mark Winters',
                'card' => 'magic-3b7d4206-0d88-407b-ace5-d5d28881bf95',
                'source_identity' => [
                    'provider' => 'scryfall',
                    'identifier' => '9c3911e3-c9f7-4c07-9662-629d39a2bbbb',
                    'language_code' => 'ru',
                    'release' => '2014-09-26',
                    'illustration' => 'f0e9fd90-a137-4d57-b0c9-3cb3e51e1a18',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.scryfall.com/cards/9c3911e3-c9f7-4c07-9662-629d39a2bbbb',
                        'organization' => 'Scryfall',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'ru', 'field' => 'printed_data_and_scan'],
                    ],
                ],
                'images' => ['front' => 'magic-international-khans-of-tarkir-ru-9c3911e3-c9f7-4c07-9662-629d39a2bbbb-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'ru', 'text' => 'Возвышение Абзана']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'color_identity' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'ru', 'text' => 'B'],
                                    ['language_code' => 'ru', 'text' => 'G'],
                                    ['language_code' => 'ru', 'text' => 'W'],
                                ],
                            ],
                            'mana_value' => ['status' => 'known', 'value' => '3'],
                            'mana_cost' => [
                                'status' => 'known',
                                'value' => [
                                    ['kind' => 'resource', 'symbol' => 'W', 'quantity' => '1'],
                                    ['kind' => 'resource', 'symbol' => 'B', 'quantity' => '1'],
                                    ['kind' => 'resource', 'symbol' => 'G', 'quantity' => '1'],
                                ],
                            ],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'ru', 'text' => 'Чары']]],
                            'colors' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'ru', 'text' => 'B'],
                                    ['language_code' => 'ru', 'text' => 'G'],
                                    ['language_code' => 'ru', 'text' => 'W'],
                                ],
                            ],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'ru',
                                                'text' => 'Когда Возвышение Абзана выходит на поле битвы, положите один жетон +1/+1 на каждое существо под вашим контролем.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'ru',
                                                'text' => 'Каждый раз, когда не являющееся фишкой существо под вашим контролем умирает, положите на поле битвы одну фишку существа 1/1 белый Дух с Полетом.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ],
    [
        'parent' => ['magic', 'international', 'khans-of-tarkir', 'zh-Hans'],
        'definitions' => [
            'magic-3d98af5f-7a0b-4a5a-b3e4-f3c9d150c993' => $sharedDefinitions['magic-3d98af5f-7a0b-4a5a-b3e4-f3c9d150c993'],
        ],
        'printings' => [
            'magic-international-khans-of-tarkir-zh-hans-8de1c511-069b-479a-b03a-fd97998892f2' => [
                'number' => '159',
                'denominator' => '269',
                'namespace' => 'KTK',
                'rarity' => 'common',
                'name' => '谷渡憎恨兽',
                'artist' => 'Erica Yang',
                'card' => 'magic-3d98af5f-7a0b-4a5a-b3e4-f3c9d150c993',
                'source_identity' => [
                    'provider' => 'scryfall',
                    'identifier' => '8de1c511-069b-479a-b03a-fd97998892f2',
                    'language_code' => 'zh-Hans',
                    'release' => '2014-09-26',
                    'illustration' => 'ef59d0ae-0b5d-422b-ad71-8fd66ddadd47',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.scryfall.com/cards/8de1c511-069b-479a-b03a-fd97998892f2',
                        'organization' => 'Scryfall',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'zh-Hans', 'field' => 'printed_data_and_scan'],
                    ],
                ],
                'images' => ['front' => 'magic-international-khans-of-tarkir-zh-hans-8de1c511-069b-479a-b03a-fd97998892f2-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'zh-Hans', 'text' => '谷渡憎恨兽']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'subtypes' => ['status' => 'known', 'value' => [['language_code' => 'zh-Hans', 'text' => '惊惧兽']]],
                            'color_identity' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'zh-Hans', 'text' => 'B'],
                                    ['language_code' => 'zh-Hans', 'text' => 'G'],
                                    ['language_code' => 'zh-Hans', 'text' => 'U'],
                                ],
                            ],
                            'mana_value' => ['status' => 'known', 'value' => '6'],
                            'mana_cost' => [
                                'status' => 'known',
                                'value' => [
                                    ['kind' => 'resource', 'symbol' => 'Generic', 'quantity' => '3'],
                                    ['kind' => 'resource', 'symbol' => 'B', 'quantity' => '1'],
                                    ['kind' => 'resource', 'symbol' => 'G', 'quantity' => '1'],
                                    ['kind' => 'resource', 'symbol' => 'U', 'quantity' => '1'],
                                ],
                            ],
                            'power' => ['status' => 'known', 'value' => '3'],
                            'toughness' => ['status' => 'known', 'value' => '4'],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'zh-Hans', 'text' => '生物']]],
                            'colors' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'zh-Hans', 'text' => 'B'],
                                    ['language_code' => 'zh-Hans', 'text' => 'G'],
                                    ['language_code' => 'zh-Hans', 'text' => 'U'],
                                ],
                            ],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => ['status' => 'known', 'value' => [['language_code' => 'zh-Hans', 'text' => '飞行']]],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            ['language_code' => 'zh-Hans', 'text' => '每当谷渡憎恨兽对任一牌手造成战斗伤害时，你可以抓一张牌。若你如此作，则弃一张牌。'],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'zh-Hans',
                                                'text' => '变身{2}{B}{G}{U}（你可牌面朝下地施放此牌并支付{3}，将其当成2/2生物。可随时支付其变身费用使其翻回正面。）',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ],
    [
        'parent' => ['magic', 'international', 'khans-of-tarkir', 'zh-Hant'],
        'definitions' => [
            'magic-3b7d4206-0d88-407b-ace5-d5d28881bf95' => $sharedDefinitions['magic-3b7d4206-0d88-407b-ace5-d5d28881bf95'],
        ],
        'printings' => [
            'magic-international-khans-of-tarkir-zh-hant-f563a566-1d18-4370-bd80-7459a2049a94' => [
                'number' => '160',
                'denominator' => '269',
                'namespace' => 'KTK',
                'rarity' => 'rare',
                'name' => '阿布贊霸權',
                'artist' => 'Mark Winters',
                'card' => 'magic-3b7d4206-0d88-407b-ace5-d5d28881bf95',
                'source_identity' => [
                    'provider' => 'scryfall',
                    'identifier' => 'f563a566-1d18-4370-bd80-7459a2049a94',
                    'language_code' => 'zh-Hant',
                    'release' => '2014-09-26',
                    'illustration' => 'f0e9fd90-a137-4d57-b0c9-3cb3e51e1a18',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.scryfall.com/cards/f563a566-1d18-4370-bd80-7459a2049a94',
                        'organization' => 'Scryfall',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'zh-Hant', 'field' => 'printed_data_and_scan'],
                    ],
                ],
                'images' => ['front' => 'magic-international-khans-of-tarkir-zh-hant-f563a566-1d18-4370-bd80-7459a2049a94-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'zh-Hant', 'text' => '阿布贊霸權']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'color_identity' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'zh-Hant', 'text' => 'B'],
                                    ['language_code' => 'zh-Hant', 'text' => 'G'],
                                    ['language_code' => 'zh-Hant', 'text' => 'W'],
                                ],
                            ],
                            'mana_value' => ['status' => 'known', 'value' => '3'],
                            'mana_cost' => [
                                'status' => 'known',
                                'value' => [
                                    ['kind' => 'resource', 'symbol' => 'W', 'quantity' => '1'],
                                    ['kind' => 'resource', 'symbol' => 'B', 'quantity' => '1'],
                                    ['kind' => 'resource', 'symbol' => 'G', 'quantity' => '1'],
                                ],
                            ],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'zh-Hant', 'text' => '結界']]],
                            'colors' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'zh-Hant', 'text' => 'B'],
                                    ['language_code' => 'zh-Hant', 'text' => 'G'],
                                    ['language_code' => 'zh-Hant', 'text' => 'W'],
                                ],
                            ],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'zh-Hant', 'text' => '當阿布贊霸權進戰場時，在每個由你操控的生物上各放置一個+1/+1指示物。']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            ['language_code' => 'zh-Hant', 'text' => '每當一個由你操控且非衍生物的生物死去時，將一個1/1白色，具飛行異能的精靈衍生生物放進戰場。'],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ],
];
