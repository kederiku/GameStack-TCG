<?php

// Définitions mécaniques réutilisées dans plusieurs éditions de ce jeu.
$sharedDefinitions = [
    'riftbound-blazing-scorcher' => [
        'name' => 'Blazing Scorcher',
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://openrift.app/cards/blazing-scorcher',
                'organization' => 'OpenRift',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
            ],
            [
                'url' => 'https://playriftbound.com/en-us/card-gallery/',
                'organization' => 'Riot Games',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
            ],
        ],
        'fields' => ['category' => 'Unit', 'domains' => ['Fury'], 'energy' => 5, 'might' => 5, 'tags' => ['Noxus', 'Dragon']],
        'abilities' => [
            'block-1' => [
                'kind' => 'keyword',
                'name' => 'Accelerate',
                'reference_text' => '(You may pay :rb_energy_1: :rb_rune_fury: as an additional cost to have me enter ready.)',
            ],
        ],
        'external_references' => [['kind' => 'openrift-card', 'identifier' => '019cfc3b-038a-7ea9-9009-8ef594b67b64']],
    ],
    'riftbound-brazen-buccaneer' => [
        'name' => 'Brazen Buccaneer',
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://openrift.app/cards/brazen-buccaneer',
                'organization' => 'OpenRift',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
            ],
            [
                'url' => 'https://playriftbound.com/en-us/card-gallery/',
                'organization' => 'Riot Games',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
            ],
        ],
        'fields' => ['category' => 'Unit', 'domains' => ['Fury'], 'energy' => 6, 'might' => 5, 'tags' => ['Bilgewater', 'Pirate']],
        'reference_flavor_text' => '“They called my crew ‘scurvy dogs,’ and I took that personally.”',
        'abilities' => [
            'block-1' => [
                'kind' => 'ability',
                'reference_text' => 'As you play me, you may discard a card as an additional cost. If you do, reduce my cost by :rb_energy_2:.',
            ],
        ],
        'external_references' => [['kind' => 'openrift-card', 'identifier' => '019cfc3b-0387-7e0b-9def-7deed2585b2c']],
    ],
    'riftbound-chemtech-enforcer' => [
        'name' => 'Chemtech Enforcer',
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://openrift.app/cards/chemtech-enforcer',
                'organization' => 'OpenRift',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
            ],
            [
                'url' => 'https://playriftbound.com/en-us/card-gallery/',
                'organization' => 'Riot Games',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
            ],
        ],
        'fields' => ['category' => 'Unit', 'domains' => ['Fury'], 'energy' => 2, 'might' => 2, 'tags' => ['Zaun']],
        'reference_flavor_text' => '“Knock, knock.”',
        'abilities' => [
            'block-1' => ['kind' => 'keyword', 'name' => 'Assault 2', 'reference_text' => '(+2 :rb_might: while I’m an attacker.)'],
            'block-2' => ['kind' => 'ability', 'reference_text' => 'When you play me, discard 1.'],
        ],
        'external_references' => [['kind' => 'openrift-card', 'identifier' => '019cfc3b-0387-7b19-8fb2-7431f784997a']],
    ],
    'riftbound-cleave' => [
        'name' => 'Cleave',
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://openrift.app/cards/cleave',
                'organization' => 'OpenRift',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
            ],
            [
                'url' => 'https://playriftbound.com/en-us/card-gallery/',
                'organization' => 'Riot Games',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
            ],
        ],
        'fields' => ['category' => 'Spell', 'domains' => ['Fury'], 'energy' => 1],
        'reference_flavor_text' => 'Nobody ever won a war without attacking.',
        'abilities' => [
            'block-1' => ['kind' => 'keyword', 'name' => 'Action', 'reference_text' => '(Play on your turn or in showdowns.)'],
            'block-2' => [
                'kind' => 'ability',
                'reference_text' => 'Give a unit [Assault 3] this turn. (+3 :rb_might: while it’s an attacker.)',
            ],
        ],
        'external_references' => [['kind' => 'openrift-card', 'identifier' => '019cfc3b-0387-7b2a-85f2-0c8c6d0b47b1']],
    ],
];

return [
    [
        'parent' => ['riftbound', 'international', 'origins', 'en'],
        'definitions' => [
            'riftbound-blazing-scorcher' => $sharedDefinitions['riftbound-blazing-scorcher'],
            'riftbound-brazen-buccaneer' => $sharedDefinitions['riftbound-brazen-buccaneer'],
            'riftbound-chemtech-enforcer' => $sharedDefinitions['riftbound-chemtech-enforcer'],
            'riftbound-cleave' => $sharedDefinitions['riftbound-cleave'],
            'riftbound-disintegrate' => [
                'name' => 'Disintegrate',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://playriftbound.com/en-us/news/rules-and-releases/riftbound-origins-card-errata/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://openrift.app/cards/disintegrate',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://playriftbound.com/en-us/card-gallery/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'fields' => ['category' => 'Spell', 'domains' => ['Fury'], 'energy' => 4],
                'reference_flavor_text' => "“Ashes, ashes, they all fall down.”\n—Annie",
                'abilities' => [
                    'block-1' => ['kind' => 'keyword', 'name' => 'Action', 'reference_text' => '(Play on your turn or in showdowns.)'],
                    'block-2' => [
                        'kind' => 'ability',
                        'reference_text' => 'Deal 3 to a unit at a battlefield. If this kills it, do this: draw 1.',
                    ],
                ],
                'external_references' => [['kind' => 'openrift-card', 'identifier' => '019cfc3b-0387-7b3d-bd4e-301da65b81ae']],
            ],
            'riftbound-flame-chompers' => [
                'name' => 'Flame Chompers',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/flame-chompers',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://playriftbound.com/en-us/card-gallery/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'fields' => ['category' => 'Unit', 'domains' => ['Fury'], 'energy' => 3, 'might' => 3, 'tags' => ['Zaun']],
                'reference_flavor_text' => "“GET ’EM, CHOMPIES!”\n—Jinx",
                'abilities' => [
                    'block-1' => [
                        'kind' => 'ability',
                        'reference_text' => 'When you discard me, you may pay :rb_rune_fury: to play me.',
                    ],
                ],
                'external_references' => [['kind' => 'openrift-card', 'identifier' => '019cfc3b-0387-7b50-8217-b358cbae21d8']],
            ],
            'riftbound-fury-rune' => [
                'name' => 'Fury Rune',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/fury-rune',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://playriftbound.com/en-us/card-gallery/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'fields' => ['category' => 'Rune', 'domains' => ['Fury']],
                'external_references' => [['kind' => 'openrift-card', 'identifier' => '019cfc3b-0387-7b61-be7a-edfadddd1879']],
            ],
            'riftbound-get-excited' => [
                'name' => 'Get Excited!',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/get-excited',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://playriftbound.com/en-us/card-gallery/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'fields' => [
                    'category' => 'Spell',
                    'domains' => ['Fury'],
                    'energy' => 2,
                    'power_cost' => [['kind' => 'resource', 'symbol' => ':rb_rune_fury:', 'quantity' => '1']],
                ],
                'reference_flavor_text' => "“Everybody, panic!”\n—Jinx",
                'abilities' => [
                    'block-1' => ['kind' => 'keyword', 'name' => 'Action', 'reference_text' => '(Play on your turn or in showdowns.)'],
                    'block-2' => [
                        'kind' => 'ability',
                        'reference_text' => 'Discard 1. Deal its Energy cost as damage to a unit at a battlefield. (Ignore its Power cost.)',
                    ],
                ],
                'external_references' => [['kind' => 'openrift-card', 'identifier' => '019cfc3b-0387-7b76-a960-8f2bbc6e1198']],
            ],
            'riftbound-hextech-ray' => [
                'name' => 'Hextech Ray',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/hextech-ray',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://playriftbound.com/en-us/card-gallery/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'fields' => [
                    'category' => 'Spell',
                    'domains' => ['Fury'],
                    'energy' => 1,
                    'power_cost' => [['kind' => 'resource', 'symbol' => ':rb_rune_fury:', 'quantity' => '1']],
                ],
                'reference_flavor_text' => "“Destroy. Then Improve.”\n—Viktor",
                'abilities' => [
                    'block-1' => ['kind' => 'keyword', 'name' => 'Action', 'reference_text' => '(Play on your turn or in showdowns.)'],
                    'block-2' => ['kind' => 'ability', 'reference_text' => 'Deal 3 to a unit at a battlefield.'],
                ],
                'external_references' => [['kind' => 'openrift-card', 'identifier' => '019cfc3b-0387-7ad5-b4ef-57fb72470e47']],
            ],
            'riftbound-legion-rearguard' => [
                'name' => 'Legion Rearguard',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/legion-rearguard',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://playriftbound.com/en-us/card-gallery/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'fields' => [
                    'category' => 'Unit',
                    'domains' => ['Fury'],
                    'energy' => 2,
                    'might' => 2,
                    'tags' => ['Noxus', 'Trifarian'],
                ],
                'reference_flavor_text' => 'The last line of offense.',
                'abilities' => [
                    'block-1' => [
                        'kind' => 'keyword',
                        'name' => 'Accelerate',
                        'reference_text' => '(You may pay :rb_energy_1: :rb_rune_fury: as an additional cost to have me enter ready.)',
                    ],
                ],
                'external_references' => [['kind' => 'openrift-card', 'identifier' => '019cfc3b-0387-7be4-8158-a76007acdb01']],
            ],
            'riftbound-magma-wurm' => [
                'name' => 'Magma Wurm',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/magma-wurm',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://playriftbound.com/en-us/card-gallery/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'fields' => [
                    'category' => 'Unit',
                    'domains' => ['Fury'],
                    'energy' => 8,
                    'power_cost' => [['kind' => 'resource', 'symbol' => ':rb_rune_fury:', 'quantity' => '1']],
                    'might' => 8,
                    'tags' => ['Freljord'],
                ],
                'reference_flavor_text' => 'A river of flame in an ocean of ice.',
                'abilities' => ['block-1' => ['kind' => 'ability', 'reference_text' => 'Other friendly units enter ready.']],
                'external_references' => [['kind' => 'openrift-card', 'identifier' => '019cfc3b-0387-7bf5-954a-5d5d004257b1']],
            ],
            'riftbound-noxus-hopeful' => [
                'name' => 'Noxus Hopeful',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/noxus-hopeful',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://playriftbound.com/en-us/card-gallery/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'fields' => [
                    'category' => 'Unit',
                    'domains' => ['Fury'],
                    'energy' => 4,
                    'might' => 4,
                    'tags' => ['Noxus', 'Trifarian'],
                ],
                'reference_flavor_text' => 'First to the front, first to glory.',
                'abilities' => [
                    'block-1' => [
                        'kind' => 'keyword',
                        'name' => 'Legion',
                        'reference_text' => '— I cost :rb_energy_2: less. (Get the effect if you’ve played another card this turn.)',
                    ],
                ],
                'external_references' => [['kind' => 'openrift-card', 'identifier' => '019cfc3b-0387-7c06-9185-5bd79c85bb33']],
            ],
            'riftbound-pouty-poro' => [
                'name' => 'Pouty Poro',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/pouty-poro',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://playriftbound.com/en-us/card-gallery/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'fields' => ['category' => 'Unit', 'domains' => ['Fury'], 'energy' => 2, 'might' => 2, 'tags' => ['Poro']],
                'reference_flavor_text' => "“Braum takes medicine too, see?”\n—Braum",
                'abilities' => [
                    'block-1' => [
                        'kind' => 'keyword',
                        'name' => 'Deflect',
                        'reference_text' => '(Opponents must pay :rb_rune_rainbow: to choose me with a spell or ability.)',
                    ],
                ],
                'external_references' => [['kind' => 'openrift-card', 'identifier' => '019cfc3b-0387-7c19-b666-e4e2450ac219']],
            ],
            'riftbound-sky-splitter' => [
                'name' => 'Sky Splitter',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/sky-splitter',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://playriftbound.com/en-us/card-gallery/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'fields' => [
                    'category' => 'Spell',
                    'domains' => ['Fury'],
                    'energy' => 8,
                    'power_cost' => [['kind' => 'resource', 'symbol' => ':rb_rune_fury:', 'quantity' => '1']],
                ],
                'reference_flavor_text' => '“Puny mortals!” —Volibear',
                'abilities' => [
                    'block-1' => ['kind' => 'keyword', 'name' => 'Action', 'reference_text' => '(Play on your turn or in showdowns.)'],
                    'block-2' => [
                        'kind' => 'ability',
                        'reference_text' => 'This spell’s Energy cost is reduced by the highest Might among units you control.',
                    ],
                    'block-3' => ['kind' => 'ability', 'reference_text' => 'Deal 5 to a unit at a battlefield.'],
                ],
                'external_references' => [['kind' => 'openrift-card', 'identifier' => '019cfc3b-0387-7c2b-b01b-31ec54b95e0c']],
            ],
            'riftbound-captain-farron' => [
                'name' => 'Captain Farron',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/captain-farron',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://playriftbound.com/en-us/card-gallery/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'fields' => [
                    'category' => 'Unit',
                    'domains' => ['Fury'],
                    'energy' => 4,
                    'power_cost' => [['kind' => 'resource', 'symbol' => ':rb_rune_fury:', 'quantity' => '1']],
                    'might' => 5,
                    'tags' => ['Noxus', 'Trifarian'],
                ],
                'reference_flavor_text' => '“Forward! Always!”',
                'abilities' => [
                    'block-1' => [
                        'kind' => 'ability',
                        'reference_text' => 'Other friendly units here have [Assault]. (+1 :rb_might: while they’re attackers.)',
                    ],
                ],
                'external_references' => [['kind' => 'openrift-card', 'identifier' => '019cfc3b-0387-7c3d-b146-4e9313c53d24']],
            ],
            'riftbound-dangerous-duo' => [
                'name' => 'Dangerous Duo',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/dangerous-duo',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://playriftbound.com/en-us/card-gallery/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'fields' => [
                    'category' => 'Unit',
                    'domains' => ['Fury'],
                    'energy' => 3,
                    'might' => 3,
                    'tags' => ['Bandle City', 'Mech'],
                ],
                'abilities' => [
                    'block-1' => [
                        'kind' => 'keyword',
                        'name' => 'Legion',
                        'reference_text' => '— When you play me, give a unit +2 :rb_might: this turn. (Get the effect if you’ve played another card this turn.)',
                    ],
                ],
                'external_references' => [['kind' => 'openrift-card', 'identifier' => '019cfc3b-0387-7c4d-8157-8cf4db6de648']],
            ],
            'riftbound-iron-ballista' => [
                'name' => 'Iron Ballista',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/iron-ballista',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://playriftbound.com/en-us/card-gallery/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'fields' => ['category' => 'Gear', 'domains' => ['Fury'], 'energy' => 3],
                'reference_flavor_text' => '“There’s no way they can hit us at this dist—AUGH!”',
                'abilities' => [
                    'block-1' => ['kind' => 'ability', 'reference_text' => 'This enters exhausted.'],
                    'block-2' => [
                        'kind' => 'ability',
                        'reference_text' => 'Deal 2 to a unit at a battlefield.',
                        'cost' => [['kind' => 'action', 'symbol' => ':rb_exhaust:', 'quantity' => null]],
                    ],
                ],
                'external_references' => [['kind' => 'openrift-card', 'identifier' => '019cfc3b-0387-7c60-b891-d4404c25560f']],
            ],
            'riftbound-noxus-saboteur' => [
                'name' => 'Noxus Saboteur',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/noxus-saboteur',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://playriftbound.com/en-us/card-gallery/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'fields' => [
                    'category' => 'Unit',
                    'domains' => ['Fury'],
                    'energy' => 3,
                    'might' => 3,
                    'tags' => ['Noxus', 'Trifarian'],
                ],
                'reference_flavor_text' => 'Nothing fails like a perfect plan.',
                'abilities' => [
                    'block-1' => ['kind' => 'ability', 'reference_text' => 'Your opponents’ [Hidden] cards can’t be revealed here.'],
                ],
                'external_references' => [['kind' => 'openrift-card', 'identifier' => '019cfc3b-0387-7c72-a2e4-a93b4b2fe438']],
            ],
            'riftbound-raging-soul' => [
                'name' => 'Raging Soul',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/raging-soul',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://playriftbound.com/en-us/card-gallery/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'fields' => [
                    'category' => 'Unit',
                    'domains' => ['Fury'],
                    'energy' => 4,
                    'might' => 4,
                    'tags' => ['Shadow Isles', 'Spirit'],
                ],
                'abilities' => [
                    'block-1' => [
                        'kind' => 'ability',
                        'reference_text' => 'If you’ve discarded a card this turn, I have [Assault] and [Ganking]. (+1 :rb_might: while I’m an attacker. I can move from battlefield to battlefield.)',
                    ],
                ],
                'external_references' => [['kind' => 'openrift-card', 'identifier' => '019cfc3b-0387-7c85-82b7-40129652983e']],
            ],
        ],
        'printings' => [
            'riftbound-019cfc3b-03d6-7646-8e9a-339e6e7df6c7' => [
                'number' => '001',
                'denominator' => '298',
                'namespace' => 'OGN',
                'rarity' => 'Common',
                'name' => 'Blazing Scorcher',
                'card' => 'riftbound-blazing-scorcher',
                'artist' => 'Envar Studio',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/blazing-scorcher',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://openrift.app/api/v1/catalog',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://playriftbound.com/en-us/news/announcements/riftbound-origins-launch-learnings/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'riftbound-019cfc3b-03d6-7646-8e9a-339e6e7df6c7-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'UNIT']]],
                            'domains' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => ':rb_rune_fury:']]],
                            'energy' => ['status' => 'known', 'value' => 5],
                            'power_cost' => ['status' => 'absent'],
                            'might' => ['status' => 'known', 'value' => 5],
                            'tags' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'NOXUS'],
                                    ['language_code' => 'en', 'text' => 'DRAGON'],
                                ],
                            ],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Blazing Scorcher']]],
                            'flavor_text' => ['status' => 'absent'],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'keyword',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'ACCELERATE']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => '(You may pay :rb_energy_1: :rb_rune_fury: as an additional cost to have me enter ready.)',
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
                'traits' => ['finish' => 'Foil'],
                'source_identity' => [
                    'provider' => 'openrift',
                    'identifier' => '019cfc3b-03d6-7646-8e9a-339e6e7df6c7',
                    'language_code' => 'en',
                    'release' => 'OGN',
                    'illustration' => 'normal',
                    'finish' => 'foil',
                ],
                'references' => [['type' => 'openrift-code', 'value' => 'OGN-001/298', 'namespace' => 'OGN', 'denominator' => '298']],
            ],
            'riftbound-019cfc3b-03d6-769d-9ed1-eaa6db463f4a' => [
                'number' => '002',
                'denominator' => '298',
                'namespace' => 'OGN',
                'rarity' => 'Common',
                'name' => 'Brazen Buccaneer',
                'card' => 'riftbound-brazen-buccaneer',
                'artist' => 'Six More Vodka',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/brazen-buccaneer',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://openrift.app/api/v1/catalog',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://playriftbound.com/en-us/news/announcements/riftbound-origins-launch-learnings/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'riftbound-019cfc3b-03d6-769d-9ed1-eaa6db463f4a-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'UNIT']]],
                            'domains' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => ':rb_rune_fury:']]],
                            'energy' => ['status' => 'known', 'value' => 6],
                            'power_cost' => ['status' => 'absent'],
                            'might' => ['status' => 'known', 'value' => 5],
                            'tags' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'BILGEWATER'],
                                    ['language_code' => 'en', 'text' => 'PIRATE'],
                                ],
                            ],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Brazen Buccaneer']]],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'en',
                                        'text' => '“They called my crew ‘scurvy dogs,’ and I took that personally.”',
                                    ],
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
                                                'language_code' => 'en',
                                                'text' => 'As you play me, you may discard a card as an additional cost. If you do, reduce my cost by :rb_energy_2:.',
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
                'traits' => ['finish' => 'Foil'],
                'source_identity' => [
                    'provider' => 'openrift',
                    'identifier' => '019cfc3b-03d6-769d-9ed1-eaa6db463f4a',
                    'language_code' => 'en',
                    'release' => 'OGN',
                    'illustration' => 'normal',
                    'finish' => 'foil',
                ],
                'references' => [['type' => 'openrift-code', 'value' => 'OGN-002/298', 'namespace' => 'OGN', 'denominator' => '298']],
            ],
            'riftbound-019cfc3b-03d6-76c3-ad91-277794a09aec' => [
                'number' => '003',
                'denominator' => '298',
                'namespace' => 'OGN',
                'rarity' => 'Common',
                'name' => 'Chemtech Enforcer',
                'card' => 'riftbound-chemtech-enforcer',
                'artist' => 'Six More Vodka',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/chemtech-enforcer',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://openrift.app/api/v1/catalog',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://playriftbound.com/en-us/news/announcements/riftbound-origins-launch-learnings/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'riftbound-019cfc3b-03d6-76c3-ad91-277794a09aec-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'UNIT']]],
                            'domains' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => ':rb_rune_fury:']]],
                            'energy' => ['status' => 'known', 'value' => 2],
                            'power_cost' => ['status' => 'absent'],
                            'might' => ['status' => 'known', 'value' => 2],
                            'tags' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'ZAUN']]],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Chemtech Enforcer']]],
                            'flavor_text' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => '“Knock, knock.”']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'keyword',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'ASSAULT 2']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'en', 'text' => '(+2 :rb_might: while I’m an attacker.)']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'en', 'text' => 'When you play me, discard 1.']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
                'traits' => ['finish' => 'Foil'],
                'source_identity' => [
                    'provider' => 'openrift',
                    'identifier' => '019cfc3b-03d6-76c3-ad91-277794a09aec',
                    'language_code' => 'en',
                    'release' => 'OGN',
                    'illustration' => 'normal',
                    'finish' => 'foil',
                ],
                'references' => [['type' => 'openrift-code', 'value' => 'OGN-003/298', 'namespace' => 'OGN', 'denominator' => '298']],
            ],
            'riftbound-019cfc3b-03d6-76e7-be47-f9ab301edd57' => [
                'number' => '004',
                'denominator' => '298',
                'namespace' => 'OGN',
                'rarity' => 'Common',
                'name' => 'Cleave',
                'card' => 'riftbound-cleave',
                'artist' => 'Kudos Productions',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/cleave',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://openrift.app/api/v1/catalog',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://playriftbound.com/en-us/news/announcements/riftbound-origins-launch-learnings/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'riftbound-019cfc3b-03d6-76e7-be47-f9ab301edd57-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'SPELL']]],
                            'domains' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => ':rb_rune_fury:']]],
                            'energy' => ['status' => 'known', 'value' => 1],
                            'power_cost' => ['status' => 'absent'],
                            'might' => ['status' => 'absent'],
                            'tags' => ['status' => 'absent'],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Cleave']]],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => 'Nobody ever won a war without attacking.']],
                            ],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'keyword',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'ACTION']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'en', 'text' => '(Play on your turn or in showdowns.)']],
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
                                                'text' => 'Give a unit ASSAULT 3 this turn. (+3 :rb_might: while it’s an attacker.)',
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
                'traits' => ['finish' => 'Foil'],
                'source_identity' => [
                    'provider' => 'openrift',
                    'identifier' => '019cfc3b-03d6-76e7-be47-f9ab301edd57',
                    'language_code' => 'en',
                    'release' => 'OGN',
                    'illustration' => 'normal',
                    'finish' => 'foil',
                ],
                'references' => [['type' => 'openrift-code', 'value' => 'OGN-004/298', 'namespace' => 'OGN', 'denominator' => '298']],
            ],
            'riftbound-019cfc3b-03d6-770c-81ea-66665e61cb0d' => [
                'number' => '005',
                'denominator' => '298',
                'namespace' => 'OGN',
                'rarity' => 'Common',
                'name' => 'Disintegrate',
                'card' => 'riftbound-disintegrate',
                'artist' => 'Kudos Productions',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/disintegrate',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://openrift.app/api/v1/catalog',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://playriftbound.com/en-us/news/announcements/riftbound-origins-launch-learnings/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'riftbound-019cfc3b-03d6-770c-81ea-66665e61cb0d-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'SPELL']]],
                            'domains' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => ':rb_rune_fury:']]],
                            'energy' => ['status' => 'known', 'value' => 4],
                            'power_cost' => ['status' => 'absent'],
                            'might' => ['status' => 'absent'],
                            'tags' => ['status' => 'absent'],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Disintegrate']]],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => "“Ashes, ashes, they all fall down.”\n—Annie"]],
                            ],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'keyword',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'ACTION']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'en', 'text' => '(Play on your turn or in showdowns.)']],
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
                                                'text' => 'Deal 3 to a unit at a battlefield. If this kills it, draw 1.',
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
                'traits' => ['finish' => 'Foil'],
                'source_identity' => [
                    'provider' => 'openrift',
                    'identifier' => '019cfc3b-03d6-770c-81ea-66665e61cb0d',
                    'language_code' => 'en',
                    'release' => 'OGN',
                    'illustration' => 'normal',
                    'finish' => 'foil',
                ],
                'references' => [['type' => 'openrift-code', 'value' => 'OGN-005/298', 'namespace' => 'OGN', 'denominator' => '298']],
            ],
            'riftbound-019cfc3b-03d2-7596-9120-fa60b8ff1968' => [
                'number' => '006',
                'denominator' => '298',
                'namespace' => 'OGN',
                'rarity' => 'Common',
                'name' => 'Flame Chompers',
                'card' => 'riftbound-flame-chompers',
                'artist' => 'Six More Vodka',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/flame-chompers',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://openrift.app/api/v1/catalog',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://playriftbound.com/en-us/news/announcements/riftbound-origins-launch-learnings/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'riftbound-019cfc3b-03d2-7596-9120-fa60b8ff1968-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'UNIT']]],
                            'domains' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => ':rb_rune_fury:']]],
                            'energy' => ['status' => 'known', 'value' => 3],
                            'power_cost' => ['status' => 'absent'],
                            'might' => ['status' => 'known', 'value' => 3],
                            'tags' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'ZAUN']]],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Flame Chompers']]],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => "“GET ’EM, CHOMPIES!”\n—Jinx"]],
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
                                                'text' => 'When you discard me, you may pay :rb_rune_fury: to play me.',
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
                'traits' => ['finish' => 'Foil'],
                'source_identity' => [
                    'provider' => 'openrift',
                    'identifier' => '019cfc3b-03d2-7596-9120-fa60b8ff1968',
                    'language_code' => 'en',
                    'release' => 'OGN',
                    'illustration' => 'normal',
                    'finish' => 'foil',
                ],
                'references' => [['type' => 'openrift-code', 'value' => 'OGN-006/298', 'namespace' => 'OGN', 'denominator' => '298']],
            ],
            'riftbound-019cfc3b-03d2-75a9-b281-305c0ec46c9c' => [
                'number' => '007',
                'denominator' => '298',
                'namespace' => 'OGN',
                'rarity' => 'Common',
                'name' => 'Fury Rune',
                'card' => 'riftbound-fury-rune',
                'artist' => 'Greg Ghielmetti & Leah Chen',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/fury-rune',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://openrift.app/api/v1/catalog',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://playriftbound.com/en-us/news/announcements/riftbound-origins-launch-learnings/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'riftbound-019cfc3b-03d2-75a9-b281-305c0ec46c9c-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'RUNE']]],
                            'domains' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => ':rb_rune_fury:']]],
                            'energy' => ['status' => 'absent'],
                            'power_cost' => ['status' => 'absent'],
                            'might' => ['status' => 'absent'],
                            'tags' => ['status' => 'absent'],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Fury Rune']]],
                            'flavor_text' => ['status' => 'absent'],
                        ],
                        'blocks' => ['status' => 'absent'],
                    ],
                ],
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'openrift',
                    'identifier' => '019cfc3b-03d2-75a9-b281-305c0ec46c9c',
                    'language_code' => 'en',
                    'release' => 'OGN',
                    'illustration' => 'normal',
                    'finish' => 'normal',
                ],
                'references' => [['type' => 'openrift-code', 'value' => 'OGN-007/298', 'namespace' => 'OGN', 'denominator' => '298']],
                'group' => 'riftbound-fury-rune-variants',
            ],
            'riftbound-019cfc3b-03d6-7720-8723-081d1176d140' => [
                'number' => '008',
                'denominator' => '298',
                'namespace' => 'OGN',
                'rarity' => 'Common',
                'name' => 'Get Excited!',
                'card' => 'riftbound-get-excited',
                'artist' => 'Original Force Studio',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/get-excited',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://openrift.app/api/v1/catalog',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://playriftbound.com/en-us/news/announcements/riftbound-origins-launch-learnings/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'riftbound-019cfc3b-03d6-7720-8723-081d1176d140-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'SPELL']]],
                            'domains' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => ':rb_rune_fury:']]],
                            'energy' => ['status' => 'known', 'value' => 2],
                            'power_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => ':rb_rune_fury:', 'quantity' => '1']],
                            ],
                            'might' => ['status' => 'absent'],
                            'tags' => ['status' => 'absent'],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Get Excited!']]],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => "“Everybody, panic!”\n—Jinx"]],
                            ],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'keyword',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'ACTION']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'en', 'text' => '(Play on your turn or in showdowns.)']],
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
                                                'text' => 'Discard 1. Deal its Energy cost as damage to a unit at a battlefield. (Ignore its Power cost.)',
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
                'traits' => ['finish' => 'Foil'],
                'source_identity' => [
                    'provider' => 'openrift',
                    'identifier' => '019cfc3b-03d6-7720-8723-081d1176d140',
                    'language_code' => 'en',
                    'release' => 'OGN',
                    'illustration' => 'normal',
                    'finish' => 'foil',
                ],
                'references' => [['type' => 'openrift-code', 'value' => 'OGN-008/298', 'namespace' => 'OGN', 'denominator' => '298']],
            ],
            'riftbound-019cfc3b-03d6-7746-a200-62c918abe9dd' => [
                'number' => '009',
                'denominator' => '298',
                'namespace' => 'OGN',
                'rarity' => 'Common',
                'name' => 'Hextech Ray',
                'card' => 'riftbound-hextech-ray',
                'artist' => 'League of Legends',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/hextech-ray',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://openrift.app/api/v1/catalog',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://playriftbound.com/en-us/news/announcements/riftbound-origins-launch-learnings/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'riftbound-019cfc3b-03d6-7746-a200-62c918abe9dd-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'SPELL']]],
                            'domains' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => ':rb_rune_fury:']]],
                            'energy' => ['status' => 'known', 'value' => 1],
                            'power_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => ':rb_rune_fury:', 'quantity' => '1']],
                            ],
                            'might' => ['status' => 'absent'],
                            'tags' => ['status' => 'absent'],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Hextech Ray']]],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => "“Destroy. Then Improve.”\n—Viktor"]],
                            ],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'keyword',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'ACTION']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'en', 'text' => '(Play on your turn or in showdowns.)']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'en', 'text' => 'Deal 3 to a unit at a battlefield.']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
                'traits' => ['finish' => 'Foil'],
                'source_identity' => [
                    'provider' => 'openrift',
                    'identifier' => '019cfc3b-03d6-7746-a200-62c918abe9dd',
                    'language_code' => 'en',
                    'release' => 'OGN',
                    'illustration' => 'normal',
                    'finish' => 'foil',
                ],
                'references' => [['type' => 'openrift-code', 'value' => 'OGN-009/298', 'namespace' => 'OGN', 'denominator' => '298']],
            ],
            'riftbound-019cfc3b-03d6-776b-b55a-69d8410af582' => [
                'number' => '010',
                'denominator' => '298',
                'namespace' => 'OGN',
                'rarity' => 'Common',
                'name' => 'Legion Rearguard',
                'card' => 'riftbound-legion-rearguard',
                'artist' => 'Six More Vodka',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/legion-rearguard',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://openrift.app/api/v1/catalog',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://playriftbound.com/en-us/news/announcements/riftbound-origins-launch-learnings/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'riftbound-019cfc3b-03d6-776b-b55a-69d8410af582-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'UNIT']]],
                            'domains' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => ':rb_rune_fury:']]],
                            'energy' => ['status' => 'known', 'value' => 2],
                            'power_cost' => ['status' => 'absent'],
                            'might' => ['status' => 'known', 'value' => 2],
                            'tags' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'NOXUS'],
                                    ['language_code' => 'en', 'text' => 'TRIFARIAN'],
                                ],
                            ],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Legion Rearguard']]],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => 'The last line of offense.']],
                            ],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'keyword',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'ACCELERATE']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => '(You may pay :rb_energy_1: :rb_rune_fury: as an additional cost to have me enter ready.)',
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
                'traits' => ['finish' => 'Foil'],
                'source_identity' => [
                    'provider' => 'openrift',
                    'identifier' => '019cfc3b-03d6-776b-b55a-69d8410af582',
                    'language_code' => 'en',
                    'release' => 'OGN',
                    'illustration' => 'normal',
                    'finish' => 'foil',
                ],
                'references' => [['type' => 'openrift-code', 'value' => 'OGN-010/298', 'namespace' => 'OGN', 'denominator' => '298']],
            ],
            'riftbound-019cfc3b-03d2-75dc-afd8-c1f813fa524e' => [
                'number' => '011',
                'denominator' => '298',
                'namespace' => 'OGN',
                'rarity' => 'Common',
                'name' => 'Magma Wurm',
                'card' => 'riftbound-magma-wurm',
                'artist' => 'Envar Studio',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/magma-wurm',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://openrift.app/api/v1/catalog',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://playriftbound.com/en-us/news/announcements/riftbound-origins-launch-learnings/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'riftbound-019cfc3b-03d2-75dc-afd8-c1f813fa524e-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'UNIT']]],
                            'domains' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => ':rb_rune_fury:']]],
                            'energy' => ['status' => 'known', 'value' => 8],
                            'power_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => ':rb_rune_fury:', 'quantity' => '1']],
                            ],
                            'might' => ['status' => 'known', 'value' => 8],
                            'tags' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'FRELJORD']]],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Magma Wurm']]],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => 'A river of flame in an ocean of ice.']],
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
                                        'value' => [['language_code' => 'en', 'text' => 'Other friendly units enter ready.']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
                'traits' => ['finish' => 'Foil'],
                'source_identity' => [
                    'provider' => 'openrift',
                    'identifier' => '019cfc3b-03d2-75dc-afd8-c1f813fa524e',
                    'language_code' => 'en',
                    'release' => 'OGN',
                    'illustration' => 'normal',
                    'finish' => 'foil',
                ],
                'references' => [['type' => 'openrift-code', 'value' => 'OGN-011/298', 'namespace' => 'OGN', 'denominator' => '298']],
            ],
            'riftbound-019cfc3b-03d2-75ff-ac9f-ca6aa3eee1c3' => [
                'number' => '012',
                'denominator' => '298',
                'namespace' => 'OGN',
                'rarity' => 'Common',
                'name' => 'Noxus Hopeful',
                'card' => 'riftbound-noxus-hopeful',
                'artist' => 'Six More Vodka',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/noxus-hopeful',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://openrift.app/api/v1/catalog',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://playriftbound.com/en-us/news/announcements/riftbound-origins-launch-learnings/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'riftbound-019cfc3b-03d2-75ff-ac9f-ca6aa3eee1c3-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'UNIT']]],
                            'domains' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => ':rb_rune_fury:']]],
                            'energy' => ['status' => 'known', 'value' => 4],
                            'power_cost' => ['status' => 'absent'],
                            'might' => ['status' => 'known', 'value' => 4],
                            'tags' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'NOXUS'],
                                    ['language_code' => 'en', 'text' => 'TRIFARIAN'],
                                ],
                            ],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Noxus Hopeful']]],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => 'First to the front, first to glory.']],
                            ],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'keyword',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'LEGION']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => '— I cost :rb_energy_2: less. (Get the effect if you’ve played another card this turn.)',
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
                'traits' => ['finish' => 'Foil'],
                'source_identity' => [
                    'provider' => 'openrift',
                    'identifier' => '019cfc3b-03d2-75ff-ac9f-ca6aa3eee1c3',
                    'language_code' => 'en',
                    'release' => 'OGN',
                    'illustration' => 'normal',
                    'finish' => 'foil',
                ],
                'references' => [['type' => 'openrift-code', 'value' => 'OGN-012/298', 'namespace' => 'OGN', 'denominator' => '298']],
            ],
            'riftbound-019cfc3b-03d2-76b4-925a-b5bd41375ef4' => [
                'number' => '013',
                'denominator' => '298',
                'namespace' => 'OGN',
                'rarity' => 'Common',
                'name' => 'Pouty Poro',
                'card' => 'riftbound-pouty-poro',
                'artist' => 'Caravan Studio',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/pouty-poro',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://openrift.app/api/v1/catalog',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://playriftbound.com/en-us/news/announcements/riftbound-origins-launch-learnings/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'riftbound-019cfc3b-03d2-76b4-925a-b5bd41375ef4-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'UNIT']]],
                            'domains' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => ':rb_rune_fury:']]],
                            'energy' => ['status' => 'known', 'value' => 2],
                            'power_cost' => ['status' => 'absent'],
                            'might' => ['status' => 'known', 'value' => 2],
                            'tags' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'PORO']]],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Pouty Poro']]],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => "“Braum takes medicine too, see?”\n—Braum"]],
                            ],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'keyword',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'DEFLECT']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => '(Opponents must pay :rb_rune_rainbow: to choose me with a spell or ability.)',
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
                'traits' => ['finish' => 'Foil'],
                'source_identity' => [
                    'provider' => 'openrift',
                    'identifier' => '019cfc3b-03d2-76b4-925a-b5bd41375ef4',
                    'language_code' => 'en',
                    'release' => 'OGN',
                    'illustration' => 'normal',
                    'finish' => 'foil',
                ],
                'references' => [['type' => 'openrift-code', 'value' => 'OGN-013/298', 'namespace' => 'OGN', 'denominator' => '298']],
            ],
            'riftbound-019cfc3b-03d2-76dc-aa01-17f4d6d86d8a' => [
                'number' => '014',
                'denominator' => '298',
                'namespace' => 'OGN',
                'rarity' => 'Common',
                'name' => 'Sky Splitter',
                'card' => 'riftbound-sky-splitter',
                'artist' => 'Polar Engine Studio',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/sky-splitter',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://openrift.app/api/v1/catalog',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://playriftbound.com/en-us/news/announcements/riftbound-origins-launch-learnings/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'riftbound-019cfc3b-03d2-76dc-aa01-17f4d6d86d8a-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'SPELL']]],
                            'domains' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => ':rb_rune_fury:']]],
                            'energy' => ['status' => 'known', 'value' => 8],
                            'power_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => ':rb_rune_fury:', 'quantity' => '1']],
                            ],
                            'might' => ['status' => 'absent'],
                            'tags' => ['status' => 'absent'],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Sky Splitter']]],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => '“Puny mortals!” —Volibear']],
                            ],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'keyword',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'ACTION']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'en', 'text' => '(Play on your turn or in showdowns.)']],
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
                                                'text' => 'This spell’s Energy cost is reduced by the highest Might among units you control.',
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
                                        'value' => [['language_code' => 'en', 'text' => 'Deal 5 to a unit at a battlefield.']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
                'traits' => ['finish' => 'Foil'],
                'source_identity' => [
                    'provider' => 'openrift',
                    'identifier' => '019cfc3b-03d2-76dc-aa01-17f4d6d86d8a',
                    'language_code' => 'en',
                    'release' => 'OGN',
                    'illustration' => 'normal',
                    'finish' => 'foil',
                ],
                'references' => [['type' => 'openrift-code', 'value' => 'OGN-014/298', 'namespace' => 'OGN', 'denominator' => '298']],
            ],
            'riftbound-019cfc3b-03d2-7705-94e1-11715e68a561' => [
                'number' => '015',
                'denominator' => '298',
                'namespace' => 'OGN',
                'rarity' => 'Uncommon',
                'name' => 'Captain Farron',
                'card' => 'riftbound-captain-farron',
                'artist' => 'Six More Vodka',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/captain-farron',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://openrift.app/api/v1/catalog',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://playriftbound.com/en-us/news/announcements/riftbound-origins-launch-learnings/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'riftbound-019cfc3b-03d2-7705-94e1-11715e68a561-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'UNIT']]],
                            'domains' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => ':rb_rune_fury:']]],
                            'energy' => ['status' => 'known', 'value' => 4],
                            'power_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => ':rb_rune_fury:', 'quantity' => '1']],
                            ],
                            'might' => ['status' => 'known', 'value' => 5],
                            'tags' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'NOXUS'],
                                    ['language_code' => 'en', 'text' => 'TRIFARIAN'],
                                ],
                            ],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Captain Farron']]],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => '“Forward! Always!”']],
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
                                                'text' => 'Other friendly units here have ASSAULT. (+1 :rb_might: while they’re attackers.)',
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
                'traits' => ['finish' => 'Foil'],
                'source_identity' => [
                    'provider' => 'openrift',
                    'identifier' => '019cfc3b-03d2-7705-94e1-11715e68a561',
                    'language_code' => 'en',
                    'release' => 'OGN',
                    'illustration' => 'normal',
                    'finish' => 'foil',
                ],
                'references' => [['type' => 'openrift-code', 'value' => 'OGN-015/298', 'namespace' => 'OGN', 'denominator' => '298']],
            ],
            'riftbound-019cfc3b-03d2-7734-8bab-777444472d5f' => [
                'number' => '016',
                'denominator' => '298',
                'namespace' => 'OGN',
                'rarity' => 'Uncommon',
                'name' => 'Dangerous Duo',
                'card' => 'riftbound-dangerous-duo',
                'artist' => 'Envar Studio',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/dangerous-duo',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://openrift.app/api/v1/catalog',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://playriftbound.com/en-us/news/announcements/riftbound-origins-launch-learnings/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'riftbound-019cfc3b-03d2-7734-8bab-777444472d5f-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'UNIT']]],
                            'domains' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => ':rb_rune_fury:']]],
                            'energy' => ['status' => 'known', 'value' => 3],
                            'power_cost' => ['status' => 'absent'],
                            'might' => ['status' => 'known', 'value' => 3],
                            'tags' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'BANDLE CITY'],
                                    ['language_code' => 'en', 'text' => 'MECH'],
                                ],
                            ],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Dangerous Duo']]],
                            'flavor_text' => ['status' => 'absent'],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'keyword',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'LEGION']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => '— When you play me, give a unit +2 :rb_might: this turn. (Get the effect if you’ve played another card this turn.)',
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
                'traits' => ['finish' => 'Foil'],
                'source_identity' => [
                    'provider' => 'openrift',
                    'identifier' => '019cfc3b-03d2-7734-8bab-777444472d5f',
                    'language_code' => 'en',
                    'release' => 'OGN',
                    'illustration' => 'normal',
                    'finish' => 'foil',
                ],
                'references' => [['type' => 'openrift-code', 'value' => 'OGN-016/298', 'namespace' => 'OGN', 'denominator' => '298']],
            ],
            'riftbound-019cfc3b-03d2-775c-a285-2ed4b3cf4a55' => [
                'number' => '017',
                'denominator' => '298',
                'namespace' => 'OGN',
                'rarity' => 'Uncommon',
                'name' => 'Iron Ballista',
                'card' => 'riftbound-iron-ballista',
                'artist' => 'Kudos Productions',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/iron-ballista',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://openrift.app/api/v1/catalog',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://playriftbound.com/en-us/news/announcements/riftbound-origins-launch-learnings/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'riftbound-019cfc3b-03d2-775c-a285-2ed4b3cf4a55-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'GEAR']]],
                            'domains' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => ':rb_rune_fury:']]],
                            'energy' => ['status' => 'known', 'value' => 3],
                            'power_cost' => ['status' => 'absent'],
                            'might' => ['status' => 'absent'],
                            'tags' => ['status' => 'absent'],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Iron Ballista']]],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => '“There’s no way they can hit us at this dist—AUGH!”']],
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
                                        'value' => [['language_code' => 'en', 'text' => 'This enters exhausted.']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'en', 'text' => 'Deal 2 to a unit at a battlefield.']],
                                    ],
                                    'cost' => [
                                        'status' => 'known',
                                        'value' => [['kind' => 'action', 'symbol' => ':rb_exhaust:', 'quantity' => null]],
                                    ],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
                'traits' => ['finish' => 'Foil'],
                'source_identity' => [
                    'provider' => 'openrift',
                    'identifier' => '019cfc3b-03d2-775c-a285-2ed4b3cf4a55',
                    'language_code' => 'en',
                    'release' => 'OGN',
                    'illustration' => 'normal',
                    'finish' => 'foil',
                ],
                'references' => [['type' => 'openrift-code', 'value' => 'OGN-017/298', 'namespace' => 'OGN', 'denominator' => '298']],
            ],
            'riftbound-019cfc3b-03d2-7783-812c-7f4023f81281' => [
                'number' => '018',
                'denominator' => '298',
                'namespace' => 'OGN',
                'rarity' => 'Uncommon',
                'name' => 'Noxus Saboteur',
                'card' => 'riftbound-noxus-saboteur',
                'artist' => 'Six More Vodka',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/noxus-saboteur',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://openrift.app/api/v1/catalog',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://playriftbound.com/en-us/news/announcements/riftbound-origins-launch-learnings/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'riftbound-019cfc3b-03d2-7783-812c-7f4023f81281-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'UNIT']]],
                            'domains' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => ':rb_rune_fury:']]],
                            'energy' => ['status' => 'known', 'value' => 3],
                            'power_cost' => ['status' => 'absent'],
                            'might' => ['status' => 'known', 'value' => 3],
                            'tags' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'NOXUS'],
                                    ['language_code' => 'en', 'text' => 'TRIFARIAN'],
                                ],
                            ],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Noxus Saboteur']]],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => 'Nothing fails like a perfect plan.']],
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
                                            ['language_code' => 'en', 'text' => 'Your opponents’ HIDDEN cards can’t be revealed here.'],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
                'traits' => ['finish' => 'Foil'],
                'source_identity' => [
                    'provider' => 'openrift',
                    'identifier' => '019cfc3b-03d2-7783-812c-7f4023f81281',
                    'language_code' => 'en',
                    'release' => 'OGN',
                    'illustration' => 'normal',
                    'finish' => 'foil',
                ],
                'references' => [['type' => 'openrift-code', 'value' => 'OGN-018/298', 'namespace' => 'OGN', 'denominator' => '298']],
            ],
            'riftbound-019cfc3b-03d6-778f-896e-2814439deda1' => [
                'number' => '019',
                'denominator' => '298',
                'namespace' => 'OGN',
                'rarity' => 'Uncommon',
                'name' => 'Raging Soul',
                'card' => 'riftbound-raging-soul',
                'artist' => 'Six More Vodka',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/raging-soul',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://openrift.app/api/v1/catalog',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://playriftbound.com/en-us/news/announcements/riftbound-origins-launch-learnings/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'riftbound-019cfc3b-03d6-778f-896e-2814439deda1-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'UNIT']]],
                            'domains' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => ':rb_rune_fury:']]],
                            'energy' => ['status' => 'known', 'value' => 4],
                            'power_cost' => ['status' => 'absent'],
                            'might' => ['status' => 'known', 'value' => 4],
                            'tags' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'SHADOW ISLES'],
                                    ['language_code' => 'en', 'text' => 'SPIRIT'],
                                ],
                            ],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Raging Soul']]],
                            'flavor_text' => ['status' => 'absent'],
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
                                                'text' => 'If you’ve discarded a card this turn, I have ASSAULT and GANKING. (+1 :rb_might: while I’m an attacker. I can move from battlefield to battlefield.)',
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
                'traits' => ['finish' => 'Foil'],
                'source_identity' => [
                    'provider' => 'openrift',
                    'identifier' => '019cfc3b-03d6-778f-896e-2814439deda1',
                    'language_code' => 'en',
                    'release' => 'OGN',
                    'illustration' => 'normal',
                    'finish' => 'foil',
                ],
                'references' => [['type' => 'openrift-code', 'value' => 'OGN-019/298', 'namespace' => 'OGN', 'denominator' => '298']],
            ],
            'riftbound-019cfc3b-03d1-7eb9-b5d5-588deb7bd4a7' => [
                'number' => '007a',
                'denominator' => '298',
                'namespace' => 'OGN',
                'rarity' => 'Showcase',
                'name' => 'Fury Rune',
                'card' => 'riftbound-fury-rune',
                'artist' => 'Fairfoul',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/fury-rune',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://openrift.app/api/v1/catalog',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://playriftbound.com/en-us/news/announcements/riftbound-origins-launch-learnings/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'riftbound-019cfc3b-03d1-7eb9-b5d5-588deb7bd4a7-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'RUNE']]],
                            'domains' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => ':rb_rune_fury:']]],
                            'energy' => ['status' => 'absent'],
                            'power_cost' => ['status' => 'absent'],
                            'might' => ['status' => 'absent'],
                            'tags' => ['status' => 'absent'],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Fury Rune']]],
                            'flavor_text' => ['status' => 'absent'],
                        ],
                        'blocks' => ['status' => 'absent'],
                    ],
                ],
                'traits' => ['finish' => 'Foil'],
                'source_identity' => [
                    'provider' => 'openrift',
                    'identifier' => '019cfc3b-03d1-7eb9-b5d5-588deb7bd4a7',
                    'language_code' => 'en',
                    'release' => 'OGN',
                    'illustration' => 'altart',
                    'finish' => 'foil',
                ],
                'references' => [['type' => 'openrift-code', 'value' => 'OGN-007a/298', 'namespace' => 'OGN', 'denominator' => '298']],
                'group' => 'riftbound-fury-rune-variants',
            ],
        ],
    ],
    [
        'parent' => ['riftbound', 'international', 'origins', 'fr'],
        'definitions' => [
            'riftbound-stupefy' => [
                'name' => 'Stupefy',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/stupefy',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://playriftbound.com/en-us/card-gallery/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'fields' => ['category' => 'Spell', 'domains' => ['Mind'], 'energy' => 1],
                'reference_flavor_text' => 'It’s easier to outsmart an opponent with a concussion.',
                'abilities' => [
                    'block-1' => [
                        'kind' => 'reaction',
                        'name' => 'Reaction',
                        'reference_text' => '(Play any time, even before spells and abilities resolve.)',
                    ],
                    'block-2' => [
                        'kind' => 'ability',
                        'reference_text' => 'Give a unit −1 :rb_might: this turn, to a minimum of 1 :rb_might:.',
                    ],
                    'block-3' => ['kind' => 'ability', 'reference_text' => 'Draw 1.'],
                ],
                'external_references' => [['kind' => 'openrift-card', 'identifier' => '019cfc3b-0388-7318-8047-aa1968c65075']],
            ],
            'riftbound-thousand-tailed-watcher' => [
                'name' => 'Thousand-Tailed Watcher',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/thousand-tailed-watcher',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://playriftbound.com/en-us/card-gallery/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'fields' => [
                    'category' => 'Unit',
                    'domains' => ['Mind'],
                    'energy' => 7,
                    'power_cost' => [['kind' => 'resource', 'symbol' => ':rb_rune_mind:', 'quantity' => '1']],
                    'might' => 7,
                    'tags' => ['Ionia'],
                ],
                'reference_flavor_text' => 'You will know when you’ve pushed the wilds too far.',
                'abilities' => [
                    'block-1' => [
                        'kind' => 'keyword',
                        'name' => 'Accelerate',
                        'reference_text' => '(You may pay :rb_energy_1: :rb_rune_mind: as an additional cost to have me enter ready.)',
                    ],
                    'block-2' => [
                        'kind' => 'ability',
                        'reference_text' => 'When you play me, give enemy units −3 :rb_might: this turn, to a minimum of 1 :rb_might:.',
                    ],
                ],
                'external_references' => [['kind' => 'openrift-card', 'identifier' => '019cfc3b-0388-76b2-9b4f-3b78f4d80eff']],
            ],
            'riftbound-gust' => [
                'name' => 'Gust',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/gust',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://playriftbound.com/en-us/card-gallery/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'fields' => ['category' => 'Spell', 'domains' => ['Chaos'], 'energy' => 1],
                'abilities' => [
                    'block-1' => [
                        'kind' => 'reaction',
                        'name' => 'Reaction',
                        'reference_text' => '(Play any time, even before spells and abilities resolve.)',
                    ],
                    'block-2' => [
                        'kind' => 'ability',
                        'reference_text' => 'Return a unit at a battlefield with 3 :rb_might: or less to its owner’s hand.',
                    ],
                ],
                'external_references' => [['kind' => 'openrift-card', 'identifier' => '019cfc3b-0388-7ba9-b6a4-5b5c04483bf5']],
            ],
            'riftbound-rebuke' => [
                'name' => 'Rebuke',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/rebuke',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://playriftbound.com/en-us/card-gallery/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'fields' => [
                    'category' => 'Spell',
                    'domains' => ['Chaos'],
                    'energy' => 2,
                    'power_cost' => [['kind' => 'resource', 'symbol' => ':rb_rune_chaos:', 'quantity' => '2']],
                ],
                'reference_flavor_text' => '“Get out.”',
                'abilities' => [
                    'block-1' => ['kind' => 'keyword', 'name' => 'Action', 'reference_text' => '(Play on your turn or in showdowns.)'],
                    'block-2' => ['kind' => 'ability', 'reference_text' => 'Return a unit at a battlefield to its owner’s hand.'],
                ],
                'external_references' => [['kind' => 'openrift-card', 'identifier' => '019cfc3b-0388-7bbe-a017-7a94079d2dc3']],
            ],
            'riftbound-ride-the-wind' => [
                'name' => 'Ride the Wind',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/ride-the-wind',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://playriftbound.com/en-us/card-gallery/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'fields' => [
                    'category' => 'Spell',
                    'domains' => ['Chaos'],
                    'energy' => 2,
                    'power_cost' => [['kind' => 'resource', 'symbol' => ':rb_rune_chaos:', 'quantity' => '1']],
                ],
                'reference_flavor_text' => "“Follow the wind, but watch your back.”\n—Yasuo",
                'abilities' => [
                    'block-1' => ['kind' => 'keyword', 'name' => 'Action', 'reference_text' => '(Play on your turn or in showdowns.)'],
                    'block-2' => ['kind' => 'ability', 'reference_text' => 'Move a friendly unit and ready it.'],
                ],
                'external_references' => [['kind' => 'openrift-card', 'identifier' => '019cfc3b-0388-77e9-9219-28fa26ffe29c']],
            ],
            'riftbound-traveling-merchant' => [
                'name' => 'Traveling Merchant',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/traveling-merchant',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://playriftbound.com/en-us/card-gallery/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'fields' => ['category' => 'Unit', 'domains' => ['Chaos'], 'energy' => 2, 'might' => 2, 'tags' => ['Bilgewater']],
                'reference_flavor_text' => 'Payment first, refund never.',
                'abilities' => ['block-1' => ['kind' => 'ability', 'reference_text' => 'When I move, discard 1, then draw 1.']],
                'external_references' => [['kind' => 'openrift-card', 'identifier' => '019cfc3b-038a-7f96-bb70-bbc6402c3292']],
            ],
            'riftbound-cull-the-weak' => [
                'name' => 'Cull the Weak',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/cull-the-weak',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://playriftbound.com/en-us/card-gallery/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'fields' => [
                    'category' => 'Spell',
                    'domains' => ['Order'],
                    'energy' => 2,
                    'power_cost' => [['kind' => 'resource', 'symbol' => ':rb_rune_order:', 'quantity' => '1']],
                ],
                'reference_flavor_text' => 'What good is having a plank if nobody ever walks it?',
                'abilities' => ['block-1' => ['kind' => 'ability', 'reference_text' => 'Each player kills one of their units.']],
                'external_references' => [['kind' => 'openrift-card', 'identifier' => '019cfc3b-0388-7cc7-ab40-ec50f2a26052']],
            ],
            'riftbound-forge-of-the-future' => [
                'name' => 'Forge of the Future',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/forge-of-the-future',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://playriftbound.com/en-us/card-gallery/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'fields' => ['category' => 'Gear', 'domains' => ['Order'], 'energy' => 2],
                'reference_flavor_text' => '“What do we make? Beats me, but we do it better than anyone else.”',
                'abilities' => [
                    'block-1' => [
                        'kind' => 'ability',
                        'reference_text' => 'When you play this, play a 1 :rb_might: Recruit unit token at your base.',
                    ],
                    'block-2' => ['kind' => 'ability', 'reference_text' => 'Kill this: Recycle up to 4 cards from trashes.'],
                ],
                'external_references' => [['kind' => 'openrift-card', 'identifier' => '019cfc3b-0388-7cd8-aaed-cfc349bd3bca']],
            ],
            'riftbound-hidden-blade' => [
                'name' => 'Hidden Blade',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/hidden-blade',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://playriftbound.com/en-us/card-gallery/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'fields' => [
                    'category' => 'Spell',
                    'domains' => ['Order'],
                    'energy' => 2,
                    'power_cost' => [['kind' => 'resource', 'symbol' => ':rb_rune_order:', 'quantity' => '1']],
                ],
                'reference_flavor_text' => 'Not every Noxian decree is read aloud.',
                'abilities' => [
                    'block-1' => [
                        'kind' => 'keyword',
                        'name' => 'Hidden',
                        'reference_text' => '(Hide now for :rb_rune_rainbow: to react with later for :rb_energy_0:.)',
                    ],
                    'block-2' => ['kind' => 'keyword', 'name' => 'Action', 'reference_text' => '(Play on your turn or in showdowns.)'],
                    'block-3' => ['kind' => 'ability', 'reference_text' => 'Kill a unit at a battlefield. Its controller draws 2.'],
                ],
                'external_references' => [['kind' => 'openrift-card', 'identifier' => '019cfc3b-0389-7282-8a28-0c9678545717']],
            ],
            'riftbound-vanguard-captain' => [
                'name' => 'Vanguard Captain',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/vanguard-captain',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://playriftbound.com/en-us/card-gallery/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'fields' => [
                    'category' => 'Unit',
                    'domains' => ['Order'],
                    'energy' => 3,
                    'power_cost' => [['kind' => 'resource', 'symbol' => ':rb_rune_order:', 'quantity' => '1']],
                    'might' => 3,
                    'tags' => ['Demacia', 'Elite'],
                ],
                'reference_flavor_text' => '“Soldiers, to me!”',
                'abilities' => [
                    'block-1' => [
                        'kind' => 'keyword',
                        'name' => 'Legion',
                        'reference_text' => '— When you play me, play two 1 :rb_might: Recruit unit tokens here. (Get the effect if you’ve played another card this turn.)',
                    ],
                ],
                'external_references' => [['kind' => 'openrift-card', 'identifier' => '019cfc3b-0388-7cfc-9e12-466009512a75']],
            ],
            'riftbound-machine-evangel' => [
                'name' => 'Machine Evangel',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/machine-evangel',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://playriftbound.com/en-us/card-gallery/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'fields' => [
                    'category' => 'Unit',
                    'domains' => ['Order'],
                    'energy' => 5,
                    'power_cost' => [['kind' => 'resource', 'symbol' => ':rb_rune_order:', 'quantity' => '1']],
                    'might' => 4,
                    'tags' => ['Piltover'],
                ],
                'reference_flavor_text' => 'The future is built by those who never see it.',
                'abilities' => [
                    'block-1' => [
                        'kind' => 'keyword',
                        'name' => 'Deathknell',
                        'reference_text' => '— Play three 1 :rb_might: Recruit unit tokens into your base. (When I die, get the effect.)',
                    ],
                ],
                'external_references' => [['kind' => 'openrift-card', 'identifier' => '019cfc3b-0388-7e3c-9887-97005332c9df']],
            ],
            'riftbound-unforgiven' => [
                'name' => 'Unforgiven',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://playriftbound.com/en-us/news/rules-and-releases/riftbound-origins-card-errata/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://openrift.app/cards/unforgiven',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://playriftbound.com/en-us/card-gallery/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'fields' => ['category' => 'Legend', 'domains' => ['Calm', 'Chaos'], 'tags' => ['Yasuo']],
                'abilities' => [
                    'block-1' => [
                        'kind' => 'ability',
                        'reference_text' => 'Move a friendly unit to or from its base.',
                        'cost' => [
                            ['kind' => 'resource', 'symbol' => ':rb_energy:', 'quantity' => '2'],
                            ['kind' => 'action', 'symbol' => ':rb_exhaust:', 'quantity' => null],
                        ],
                    ],
                ],
                'external_references' => [['kind' => 'openrift-card', 'identifier' => '019cfc3b-0388-71a3-84b0-8cea8b242414']],
            ],
            'riftbound-bounty-hunter' => [
                'name' => 'Bounty Hunter',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/bounty-hunter',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://playriftbound.com/en-us/card-gallery/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'fields' => ['category' => 'Legend', 'domains' => ['Body', 'Chaos'], 'tags' => ['Miss Fortune']],
                'abilities' => [
                    'block-1' => [
                        'kind' => 'ability',
                        'reference_text' => 'Give a unit [Ganking] this turn. (It can move from battlefield to battlefield.)',
                        'cost' => [['kind' => 'action', 'symbol' => ':rb_exhaust:', 'quantity' => null]],
                    ],
                ],
                'external_references' => [['kind' => 'openrift-card', 'identifier' => '019cfc3b-0389-7b43-b0ca-e13b603f497f']],
            ],
            'riftbound-the-grand-plaza' => [
                'name' => 'The Grand Plaza',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/the-grand-plaza',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://playriftbound.com/en-us/card-gallery/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'fields' => ['category' => 'Battlefield', 'domains' => ['Colorless']],
                'abilities' => [
                    'block-1' => [
                        'kind' => 'ability',
                        'reference_text' => 'When you hold here, if you have 7+ units here, you win the game.',
                    ],
                ],
                'external_references' => [['kind' => 'openrift-card', 'identifier' => '019cfc3b-0389-76ab-aab0-d84709cac593']],
            ],
            'riftbound-trifarian-war-camp' => [
                'name' => 'Trifarian War Camp',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/trifarian-war-camp',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://playriftbound.com/en-us/card-gallery/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'fields' => ['category' => 'Battlefield', 'domains' => ['Colorless']],
                'abilities' => [
                    'block-1' => ['kind' => 'ability', 'reference_text' => 'Units here have +1 :rb_might:. (This includes attackers.)'],
                ],
                'external_references' => [['kind' => 'openrift-card', 'identifier' => '019cfc3b-0389-7a1d-8129-f52d604c1cf4']],
            ],
        ],
        'printings' => [
            'riftbound-019fa471-a7ca-7917-88f6-a6668dfcdbfe' => [
                'number' => '095',
                'denominator' => '298',
                'namespace' => 'OGN',
                'rarity' => 'Common',
                'name' => 'Assommoir',
                'card' => 'riftbound-stupefy',
                'artist' => 'Kudos Productions',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/stupefy',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://openrift.app/api/v1/catalog',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://playriftbound.com/fr-fr/news/announcements/bienvenue-france/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'riftbound-019fa471-a7ca-7917-88f6-a6668dfcdbfe-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'SORT']]],
                            'domains' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => ':rb_rune_mind:']]],
                            'energy' => ['status' => 'known', 'value' => 1],
                            'power_cost' => ['status' => 'absent'],
                            'might' => ['status' => 'absent'],
                            'tags' => ['status' => 'absent'],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Assommoir']]],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'Un coup sur la tête est toujours un argument de poids.'],
                                ],
                            ],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'reaction',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'RÉACTION']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => '(Jouez cette carte n’importe quand, même avant que des sorts ou compétences ne soient résolus.)',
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
                                                'text' => 'Octroyez −1 :rb_might: à une unité pendant ce tour, jusqu’à un minimum de 1 :rb_might:. Piochez 1 carte.',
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
                'traits' => ['finish' => 'Foil'],
                'source_identity' => [
                    'provider' => 'openrift',
                    'identifier' => '019fa471-a7ca-7917-88f6-a6668dfcdbfe',
                    'language_code' => 'fr',
                    'release' => 'OGN',
                    'illustration' => 'normal',
                    'finish' => 'foil',
                ],
                'references' => [
                    ['type' => 'openrift-code', 'value' => 'OGN-095/298-FR', 'namespace' => 'OGN', 'denominator' => '298'],
                ],
                'group' => 'riftbound-stupefy-variants',
            ],
            'riftbound-019fa471-a7e2-7091-9d91-0fa3585b5e05' => [
                'number' => '116',
                'denominator' => '298',
                'namespace' => 'OGN',
                'rarity' => 'Rare',
                'name' => 'Sentinelle aux mille queues',
                'card' => 'riftbound-thousand-tailed-watcher',
                'artist' => 'Six More Vodka',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/thousand-tailed-watcher',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://openrift.app/api/v1/catalog',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://playriftbound.com/fr-fr/news/announcements/bienvenue-france/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'riftbound-019fa471-a7e2-7091-9d91-0fa3585b5e05-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'UNITÉ']]],
                            'domains' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => ':rb_rune_mind:']]],
                            'energy' => ['status' => 'known', 'value' => 7],
                            'power_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => ':rb_rune_mind:', 'quantity' => '1']],
                            ],
                            'might' => ['status' => 'known', 'value' => 7],
                            'tags' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'IONIA']]],
                            'name' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Sentinelle aux mille queues']],
                            ],
                            'flavor_text' => ['status' => 'absent'],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'keyword',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'ACCÉLÉRATION']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => '(Vous pouvez payer un coût supplémentaire de :rb_energy_1: :rb_rune_mind: pour me jouer préparée.)',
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
                                                'text' => 'Lorsque vous me jouez, octroyez −3 :rb_might: aux unités ennemies pendant ce tour, jusqu’à un minimum de 1 :rb_might:.',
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
                'traits' => ['finish' => 'Foil'],
                'source_identity' => [
                    'provider' => 'openrift',
                    'identifier' => '019fa471-a7e2-7091-9d91-0fa3585b5e05',
                    'language_code' => 'fr',
                    'release' => 'OGN',
                    'illustration' => 'normal',
                    'finish' => 'foil',
                ],
                'references' => [
                    ['type' => 'openrift-code', 'value' => 'OGN-116/298-FR', 'namespace' => 'OGN', 'denominator' => '298'],
                ],
            ],
            'riftbound-019fa471-a7e2-75d2-9fd1-335b24553a64' => [
                'number' => '169',
                'denominator' => '298',
                'namespace' => 'OGN',
                'rarity' => 'Common',
                'name' => 'Bourrasque',
                'card' => 'riftbound-gust',
                'artist' => 'Kudos Productions',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/gust',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://openrift.app/api/v1/catalog',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://playriftbound.com/fr-fr/news/announcements/bienvenue-france/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'riftbound-019fa471-a7e2-75d2-9fd1-335b24553a64-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'SORT']]],
                            'domains' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => ':rb_rune_chaos:']]],
                            'energy' => ['status' => 'known', 'value' => 1],
                            'power_cost' => ['status' => 'absent'],
                            'might' => ['status' => 'absent'],
                            'tags' => ['status' => 'absent'],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Bourrasque']]],
                            'flavor_text' => ['status' => 'absent'],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'reaction',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'RÉACTION']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => '(Jouez cette carte n’importe quand, même avant que des sorts ou compétences ne soient résolus.)',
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
                                                'text' => 'Renvoyez une unité sur un champ de bataille avec 3 :rb_might: ou moins dans la main de son propriétaire.',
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
                'traits' => ['finish' => 'Foil'],
                'source_identity' => [
                    'provider' => 'openrift',
                    'identifier' => '019fa471-a7e2-75d2-9fd1-335b24553a64',
                    'language_code' => 'fr',
                    'release' => 'OGN',
                    'illustration' => 'normal',
                    'finish' => 'foil',
                ],
                'references' => [
                    ['type' => 'openrift-code', 'value' => 'OGN-169/298-FR', 'namespace' => 'OGN', 'denominator' => '298'],
                ],
                'group' => 'riftbound-gust-variants',
            ],
            'riftbound-019fa471-a7e2-77e1-b80b-d2a903a0a1aa' => [
                'number' => '172',
                'denominator' => '298',
                'namespace' => 'OGN',
                'rarity' => 'Common',
                'name' => 'Réprimande',
                'card' => 'riftbound-rebuke',
                'artist' => 'Kudos Productions',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/rebuke',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://openrift.app/api/v1/catalog',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://playriftbound.com/fr-fr/news/announcements/bienvenue-france/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'riftbound-019fa471-a7e2-77e1-b80b-d2a903a0a1aa-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'SORT']]],
                            'domains' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => ':rb_rune_chaos:']]],
                            'energy' => ['status' => 'known', 'value' => 2],
                            'power_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => ':rb_rune_chaos:', 'quantity' => '2']],
                            ],
                            'might' => ['status' => 'absent'],
                            'tags' => ['status' => 'absent'],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Réprimande']]],
                            'flavor_text' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => '« Va-t’en. »']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'keyword',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'ACTION']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => '(Jouez cette carte pendant votre tour ou lors des confrontations.)',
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
                                                'text' => 'Renvoyez une unité sur un champ de bataille dans la main de son propriétaire.',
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
                'traits' => ['finish' => 'Foil'],
                'source_identity' => [
                    'provider' => 'openrift',
                    'identifier' => '019fa471-a7e2-77e1-b80b-d2a903a0a1aa',
                    'language_code' => 'fr',
                    'release' => 'OGN',
                    'illustration' => 'normal',
                    'finish' => 'foil',
                ],
                'references' => [
                    ['type' => 'openrift-code', 'value' => 'OGN-172/298-FR', 'namespace' => 'OGN', 'denominator' => '298'],
                ],
                'group' => 'riftbound-rebuke-variants',
            ],
            'riftbound-019fa471-a7e2-7859-9ffb-efe549f12b62' => [
                'number' => '173',
                'denominator' => '298',
                'namespace' => 'OGN',
                'rarity' => 'Common',
                'name' => 'Courant d’air',
                'card' => 'riftbound-ride-the-wind',
                'artist' => 'Kudos Productions',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/ride-the-wind',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://openrift.app/api/v1/catalog',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://playriftbound.com/fr-fr/news/announcements/bienvenue-france/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'riftbound-019fa471-a7e2-7859-9ffb-efe549f12b62-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'SORT']]],
                            'domains' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => ':rb_rune_chaos:']]],
                            'energy' => ['status' => 'known', 'value' => 2],
                            'power_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => ':rb_rune_chaos:', 'quantity' => '1']],
                            ],
                            'might' => ['status' => 'absent'],
                            'tags' => ['status' => 'absent'],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Courant d’air']]],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => "« Suis le vent, mais surveille tes arrières. »\n— Yasuo"],
                                ],
                            ],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'keyword',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'ACTION']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => '(Jouez cette carte pendant votre tour ou lors des confrontations.)',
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
                                        'value' => [['language_code' => 'fr', 'text' => 'Déplacez une unité alliée et préparez-la.']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
                'traits' => ['finish' => 'Foil'],
                'source_identity' => [
                    'provider' => 'openrift',
                    'identifier' => '019fa471-a7e2-7859-9ffb-efe549f12b62',
                    'language_code' => 'fr',
                    'release' => 'OGN',
                    'illustration' => 'normal',
                    'finish' => 'foil',
                ],
                'references' => [
                    ['type' => 'openrift-code', 'value' => 'OGN-173/298-FR', 'namespace' => 'OGN', 'denominator' => '298'],
                ],
                'group' => 'riftbound-ride-the-wind-variants',
            ],
            'riftbound-019fa471-a7ea-7a39-a0f1-1f2390170c2c' => [
                'number' => '185',
                'denominator' => '298',
                'namespace' => 'OGN',
                'rarity' => 'Uncommon',
                'name' => 'Marchand itinérant',
                'card' => 'riftbound-traveling-merchant',
                'artist' => 'Six More Vodka',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/traveling-merchant',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://openrift.app/api/v1/catalog',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://playriftbound.com/fr-fr/news/announcements/bienvenue-france/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'riftbound-019fa471-a7ea-7a39-a0f1-1f2390170c2c-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'UNITÉ']]],
                            'domains' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => ':rb_rune_chaos:']]],
                            'energy' => ['status' => 'known', 'value' => 2],
                            'power_cost' => ['status' => 'absent'],
                            'might' => ['status' => 'known', 'value' => 2],
                            'tags' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'BILGEWATER']]],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Marchand itinérant']]],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Paiement d’abord. Pas de remboursement.']],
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
                                                'text' => 'Lorsque je me déplace, défaussez 1 carte puis piochez 1 carte.',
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
                'traits' => ['finish' => 'Foil'],
                'source_identity' => [
                    'provider' => 'openrift',
                    'identifier' => '019fa471-a7ea-7a39-a0f1-1f2390170c2c',
                    'language_code' => 'fr',
                    'release' => 'OGN',
                    'illustration' => 'normal',
                    'finish' => 'foil',
                ],
                'references' => [
                    ['type' => 'openrift-code', 'value' => 'OGN-185/298-FR', 'namespace' => 'OGN', 'denominator' => '298'],
                ],
            ],
            'riftbound-019fa471-a7dd-73f8-94d5-b910e7732345' => [
                'number' => '209',
                'denominator' => '298',
                'namespace' => 'OGN',
                'rarity' => 'Common',
                'name' => 'Supplice de la planche',
                'card' => 'riftbound-cull-the-weak',
                'artist' => 'Kudos Productions',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/cull-the-weak',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://openrift.app/api/v1/catalog',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://playriftbound.com/fr-fr/news/announcements/bienvenue-france/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'riftbound-019fa471-a7dd-73f8-94d5-b910e7732345-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'SORT']]],
                            'domains' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => ':rb_rune_order:']]],
                            'energy' => ['status' => 'known', 'value' => 2],
                            'power_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => ':rb_rune_order:', 'quantity' => '1']],
                            ],
                            'might' => ['status' => 'absent'],
                            'tags' => ['status' => 'absent'],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Supplice de la planche']]],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'À quoi bon avoir une planche si personne ne va dessus ?'],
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
                                        'value' => [['language_code' => 'fr', 'text' => 'Chaque joueur élimine une de ses unités.']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
                'traits' => ['finish' => 'Foil'],
                'source_identity' => [
                    'provider' => 'openrift',
                    'identifier' => '019fa471-a7dd-73f8-94d5-b910e7732345',
                    'language_code' => 'fr',
                    'release' => 'OGN',
                    'illustration' => 'normal',
                    'finish' => 'foil',
                ],
                'references' => [
                    ['type' => 'openrift-code', 'value' => 'OGN-209/298-FR', 'namespace' => 'OGN', 'denominator' => '298'],
                ],
            ],
            'riftbound-019fa471-a7e6-730a-8e44-27a35b95dddd' => [
                'number' => '212',
                'denominator' => '298',
                'namespace' => 'OGN',
                'rarity' => 'Common',
                'name' => 'Forge du futur',
                'card' => 'riftbound-forge-of-the-future',
                'artist' => 'Envar Studio',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/forge-of-the-future',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://openrift.app/api/v1/catalog',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://playriftbound.com/fr-fr/news/announcements/bienvenue-france/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'riftbound-019fa471-a7e6-730a-8e44-27a35b95dddd-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'ÉQUIPEMENT']]],
                            'domains' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => ':rb_rune_order:']]],
                            'energy' => ['status' => 'known', 'value' => 2],
                            'power_cost' => ['status' => 'absent'],
                            'might' => ['status' => 'absent'],
                            'tags' => ['status' => 'absent'],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Forge du futur']]],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'fr',
                                        'text' => '« Ce qu’on fabrique ? Aucune idée, mais on le fait mieux que personne. »',
                                    ],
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
                                                'language_code' => 'fr',
                                                'text' => 'Lorsque vous jouez cette carte, jouez une unité créée de type Recrue de 1 :rb_might: dans votre base.',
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
                                                'text' => 'Éliminez cette carte : recyclez jusqu’à 4 cartes depuis les défausses.',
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
                'traits' => ['finish' => 'Foil'],
                'source_identity' => [
                    'provider' => 'openrift',
                    'identifier' => '019fa471-a7e6-730a-8e44-27a35b95dddd',
                    'language_code' => 'fr',
                    'release' => 'OGN',
                    'illustration' => 'normal',
                    'finish' => 'foil',
                ],
                'references' => [
                    ['type' => 'openrift-code', 'value' => 'OGN-212/298-FR', 'namespace' => 'OGN', 'denominator' => '298'],
                ],
            ],
            'riftbound-019fa471-a7ea-7fda-93d8-015036ee69de' => [
                'number' => '213',
                'denominator' => '298',
                'namespace' => 'OGN',
                'rarity' => 'Common',
                'name' => 'Lame dissimulée',
                'card' => 'riftbound-hidden-blade',
                'artist' => 'Rafael Zanchetin',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/hidden-blade',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://openrift.app/api/v1/catalog',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://playriftbound.com/fr-fr/news/announcements/bienvenue-france/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'riftbound-019fa471-a7ea-7fda-93d8-015036ee69de-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'SORT']]],
                            'domains' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => ':rb_rune_order:']]],
                            'energy' => ['status' => 'known', 'value' => 2],
                            'power_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => ':rb_rune_order:', 'quantity' => '1']],
                            ],
                            'might' => ['status' => 'absent'],
                            'tags' => ['status' => 'absent'],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Lame dissimulée']]],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Toutes les lois de Noxus ne sont pas explicites.']],
                            ],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'keyword',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'CACHÉ']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => '(Payez :rb_rune_rainbow: pour cacher cette carte et réagir avec plus tard en payant :rb_energy_0:.)',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'keyword',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'ACTION']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => '(Jouez cette carte pendant votre tour ou lors des confrontations.)',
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
                                                'text' => 'Éliminez une unité sur un champ de bataille. Le joueur qui la contrôle pioche 2 cartes.',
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
                'traits' => ['finish' => 'Foil'],
                'source_identity' => [
                    'provider' => 'openrift',
                    'identifier' => '019fa471-a7ea-7fda-93d8-015036ee69de',
                    'language_code' => 'fr',
                    'release' => 'OGN',
                    'illustration' => 'normal',
                    'finish' => 'foil',
                ],
                'references' => [
                    ['type' => 'openrift-code', 'value' => 'OGN-213/298-FR', 'namespace' => 'OGN', 'denominator' => '298'],
                ],
            ],
            'riftbound-019fa471-a7e2-7d38-bb04-bd1321383554' => [
                'number' => '218',
                'denominator' => '298',
                'namespace' => 'OGN',
                'rarity' => 'Common',
                'name' => 'Capitaine de l’avant-garde',
                'card' => 'riftbound-vanguard-captain',
                'artist' => 'Six More Vodka',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/vanguard-captain',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://openrift.app/api/v1/catalog',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://playriftbound.com/fr-fr/news/announcements/bienvenue-france/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'riftbound-019fa471-a7e2-7d38-bb04-bd1321383554-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'UNITÉ']]],
                            'domains' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => ':rb_rune_order:']]],
                            'energy' => ['status' => 'known', 'value' => 3],
                            'power_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => ':rb_rune_order:', 'quantity' => '1']],
                            ],
                            'might' => ['status' => 'known', 'value' => 3],
                            'tags' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'DEMACIA'],
                                    ['language_code' => 'fr', 'text' => 'ELITE'],
                                ],
                            ],
                            'name' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Capitaine de l’avant-garde']],
                            ],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => '« Soldats, avec moi ! »']],
                            ],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'keyword',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'LÉGION']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => '— Lorsque vous me jouez, jouez 2 unités créées de type Recrue de 1 :rb_might: ici. (Bénéficiez de cet effet si vous avez joué une autre carte pendant ce tour.)',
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
                'traits' => ['finish' => 'Foil'],
                'source_identity' => [
                    'provider' => 'openrift',
                    'identifier' => '019fa471-a7e2-7d38-bb04-bd1321383554',
                    'language_code' => 'fr',
                    'release' => 'OGN',
                    'illustration' => 'normal',
                    'finish' => 'foil',
                ],
                'references' => [
                    ['type' => 'openrift-code', 'value' => 'OGN-218/298-FR', 'namespace' => 'OGN', 'denominator' => '298'],
                ],
            ],
            'riftbound-019fa471-a7e6-7648-ba70-59ae438053ab' => [
                'number' => '239',
                'denominator' => '298',
                'namespace' => 'OGN',
                'rarity' => 'Rare',
                'name' => 'Prêcheur mécanique',
                'card' => 'riftbound-machine-evangel',
                'artist' => 'Kudos Productions',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/machine-evangel',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://openrift.app/api/v1/catalog',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://playriftbound.com/fr-fr/news/announcements/bienvenue-france/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'riftbound-019fa471-a7e6-7648-ba70-59ae438053ab-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'UNITÉ']]],
                            'domains' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => ':rb_rune_order:']]],
                            'energy' => ['status' => 'known', 'value' => 5],
                            'power_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => ':rb_rune_order:', 'quantity' => '1']],
                            ],
                            'might' => ['status' => 'known', 'value' => 4],
                            'tags' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'PILTOVER']]],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Prêcheur mécanique']]],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'L’avenir est écrit par ceux qui ne le verront jamais.'],
                                ],
                            ],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'keyword',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'AGONIE']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => '— Jouez 3 unités créées de type Recrue de 1 :rb_might: dans votre base. (L’effet s’active à ma mort.)',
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
                'traits' => ['finish' => 'Foil'],
                'source_identity' => [
                    'provider' => 'openrift',
                    'identifier' => '019fa471-a7e6-7648-ba70-59ae438053ab',
                    'language_code' => 'fr',
                    'release' => 'OGN',
                    'illustration' => 'normal',
                    'finish' => 'foil',
                ],
                'references' => [
                    ['type' => 'openrift-code', 'value' => 'OGN-239/298-FR', 'namespace' => 'OGN', 'denominator' => '298'],
                ],
            ],
            'riftbound-019fa471-a7e3-7861-88ab-ae5e8e1b561a' => [
                'number' => '259',
                'denominator' => '298',
                'namespace' => 'OGN',
                'rarity' => 'Rare',
                'name' => 'Disgracié',
                'card' => 'riftbound-unforgiven',
                'artist' => 'TSWCK逍',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/unforgiven',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://openrift.app/api/v1/catalog',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://playriftbound.com/fr-fr/news/announcements/bienvenue-france/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'riftbound-019fa471-a7e3-7861-88ab-ae5e8e1b561a-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'LÉGENDE']]],
                            'domains' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => ':rb_rune_calm:'],
                                    ['language_code' => 'fr', 'text' => ':rb_rune_chaos:'],
                                ],
                            ],
                            'energy' => ['status' => 'absent'],
                            'power_cost' => ['status' => 'absent'],
                            'might' => ['status' => 'absent'],
                            'tags' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'YASUO']]],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Disgracié']]],
                            'flavor_text' => ['status' => 'absent'],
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
                                            ['language_code' => 'fr', 'text' => 'déplacez une unité alliée vers ou depuis sa base.'],
                                        ],
                                    ],
                                    'cost' => [
                                        'status' => 'known',
                                        'value' => [
                                            ['kind' => 'resource', 'symbol' => ':rb_energy:', 'quantity' => '2'],
                                            ['kind' => 'action', 'symbol' => ':rb_exhaust:', 'quantity' => null],
                                        ],
                                    ],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
                'traits' => ['finish' => 'Foil'],
                'source_identity' => [
                    'provider' => 'openrift',
                    'identifier' => '019fa471-a7e3-7861-88ab-ae5e8e1b561a',
                    'language_code' => 'fr',
                    'release' => 'OGN',
                    'illustration' => 'normal',
                    'finish' => 'foil',
                ],
                'references' => [
                    ['type' => 'openrift-code', 'value' => 'OGN-259/298-FR', 'namespace' => 'OGN', 'denominator' => '298'],
                ],
            ],
            'riftbound-019fa471-a7e3-7dcb-b2e5-f23d506fd19a' => [
                'number' => '267',
                'denominator' => '298',
                'namespace' => 'OGN',
                'rarity' => 'Rare',
                'name' => 'Chasseuse de primes',
                'card' => 'riftbound-bounty-hunter',
                'artist' => 'Six More Vodka',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/bounty-hunter',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://openrift.app/api/v1/catalog',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://playriftbound.com/fr-fr/news/announcements/bienvenue-france/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'riftbound-019fa471-a7e3-7dcb-b2e5-f23d506fd19a-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'LÉGENDE']]],
                            'domains' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => ':rb_rune_body:'],
                                    ['language_code' => 'fr', 'text' => ':rb_rune_chaos:'],
                                ],
                            ],
                            'energy' => ['status' => 'absent'],
                            'power_cost' => ['status' => 'absent'],
                            'might' => ['status' => 'absent'],
                            'tags' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'MISS FORTUNE']]],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Chasseuse de primes']]],
                            'flavor_text' => ['status' => 'absent'],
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
                                                'text' => 'octroyez GANK à une unité pendant ce tour. (Elle peut se déplacer entre les champs de bataille.)',
                                            ],
                                        ],
                                    ],
                                    'cost' => [
                                        'status' => 'known',
                                        'value' => [['kind' => 'action', 'symbol' => ':rb_exhaust:', 'quantity' => null]],
                                    ],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
                'traits' => ['finish' => 'Foil'],
                'source_identity' => [
                    'provider' => 'openrift',
                    'identifier' => '019fa471-a7e3-7dcb-b2e5-f23d506fd19a',
                    'language_code' => 'fr',
                    'release' => 'OGN',
                    'illustration' => 'normal',
                    'finish' => 'foil',
                ],
                'references' => [
                    ['type' => 'openrift-code', 'value' => 'OGN-267/298-FR', 'namespace' => 'OGN', 'denominator' => '298'],
                ],
            ],
            'riftbound-019fa471-a7e6-7dcc-91ac-64b04bf82110' => [
                'number' => '293',
                'denominator' => '298',
                'namespace' => 'OGN',
                'rarity' => 'Uncommon',
                'name' => 'La Grand-Place',
                'card' => 'riftbound-the-grand-plaza',
                'artist' => 'Six More Vodka',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/the-grand-plaza',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://openrift.app/api/v1/catalog',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://playriftbound.com/fr-fr/news/announcements/bienvenue-france/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'riftbound-019fa471-a7e6-7dcc-91ac-64b04bf82110-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'CHAMP DE BATAILLE']]],
                            'domains' => ['status' => 'absent'],
                            'energy' => ['status' => 'absent'],
                            'power_cost' => ['status' => 'absent'],
                            'might' => ['status' => 'absent'],
                            'tags' => ['status' => 'absent'],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'La Grand-Place']]],
                            'flavor_text' => ['status' => 'absent'],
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
                                                'text' => 'Lorsque vous occupez ici, si vous avez 7+ unités ici, vous gagnez la partie.',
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
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'openrift',
                    'identifier' => '019fa471-a7e6-7dcc-91ac-64b04bf82110',
                    'language_code' => 'fr',
                    'release' => 'OGN',
                    'illustration' => 'normal',
                    'finish' => 'normal',
                ],
                'references' => [
                    ['type' => 'openrift-code', 'value' => 'OGN-293/298-FR', 'namespace' => 'OGN', 'denominator' => '298'],
                ],
                'group' => 'riftbound-the-grand-plaza-variants',
            ],
            'riftbound-019fa471-a7e6-7df6-8e35-712c3b00181c' => [
                'number' => '293',
                'denominator' => '298',
                'namespace' => 'OGN',
                'rarity' => 'Uncommon',
                'name' => 'La Grand-Place',
                'card' => 'riftbound-the-grand-plaza',
                'artist' => 'Six More Vodka',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/the-grand-plaza',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://openrift.app/api/v1/catalog',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://playriftbound.com/fr-fr/news/announcements/bienvenue-france/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'riftbound-019fa471-a7e6-7df6-8e35-712c3b00181c-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'CHAMP DE BATAILLE']]],
                            'domains' => ['status' => 'absent'],
                            'energy' => ['status' => 'absent'],
                            'power_cost' => ['status' => 'absent'],
                            'might' => ['status' => 'absent'],
                            'tags' => ['status' => 'absent'],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'La Grand-Place']]],
                            'flavor_text' => ['status' => 'absent'],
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
                                                'text' => 'Lorsque vous occupez ici, si vous avez 7+ unités ici, vous gagnez la partie.',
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
                'traits' => ['finish' => 'Foil'],
                'source_identity' => [
                    'provider' => 'openrift',
                    'identifier' => '019fa471-a7e6-7df6-8e35-712c3b00181c',
                    'language_code' => 'fr',
                    'release' => 'OGN',
                    'illustration' => 'normal',
                    'finish' => 'foil',
                ],
                'references' => [
                    ['type' => 'openrift-code', 'value' => 'OGN-293/298-FR', 'namespace' => 'OGN', 'denominator' => '298'],
                ],
                'group' => 'riftbound-the-grand-plaza-variants',
            ],
            'riftbound-019fa471-a7e3-7220-a298-b5a789ad26df' => [
                'number' => '294',
                'denominator' => '298',
                'namespace' => 'OGN',
                'rarity' => 'Uncommon',
                'name' => 'Camp de guerre trifarian',
                'card' => 'riftbound-trifarian-war-camp',
                'artist' => 'Kudos Productions',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/trifarian-war-camp',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://openrift.app/api/v1/catalog',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://playriftbound.com/fr-fr/news/announcements/bienvenue-france/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'riftbound-019fa471-a7e3-7220-a298-b5a789ad26df-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'CHAMP DE BATAILLE']]],
                            'domains' => ['status' => 'absent'],
                            'energy' => ['status' => 'absent'],
                            'power_cost' => ['status' => 'absent'],
                            'might' => ['status' => 'absent'],
                            'tags' => ['status' => 'absent'],
                            'name' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Camp de guerre trifarian']],
                            ],
                            'flavor_text' => ['status' => 'absent'],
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
                                                'text' => 'Les unités ici ont +1 :rb_might:. (Y compris les attaquants.)',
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
                'traits' => ['finish' => 'Foil'],
                'source_identity' => [
                    'provider' => 'openrift',
                    'identifier' => '019fa471-a7e3-7220-a298-b5a789ad26df',
                    'language_code' => 'fr',
                    'release' => 'OGN',
                    'illustration' => 'normal',
                    'finish' => 'foil',
                ],
                'references' => [
                    ['type' => 'openrift-code', 'value' => 'OGN-294/298-FR', 'namespace' => 'OGN', 'denominator' => '298'],
                ],
            ],
            'riftbound-019fa471-a7cf-7ed5-9513-5ba00b7b61a3' => [
                'number' => '095',
                'denominator' => '298',
                'namespace' => 'OGN',
                'rarity' => 'Common',
                'name' => 'Assommoir',
                'card' => 'riftbound-stupefy',
                'artist' => 'Kudos Productions',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/stupefy',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://openrift.app/api/v1/catalog',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://playriftbound.com/fr-fr/news/announcements/bienvenue-france/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'riftbound-019fa471-a7cf-7ed5-9513-5ba00b7b61a3-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'SORT']]],
                            'domains' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => ':rb_rune_mind:']]],
                            'energy' => ['status' => 'known', 'value' => 1],
                            'power_cost' => ['status' => 'absent'],
                            'might' => ['status' => 'absent'],
                            'tags' => ['status' => 'absent'],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Assommoir']]],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'Un coup sur la tête est toujours un argument de poids.'],
                                ],
                            ],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'reaction',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'RÉACTION']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => '(Jouez cette carte n’importe quand, même avant que des sorts ou compétences ne soient résolus.)',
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
                                                'text' => 'Octroyez −1 :rb_might: à une unité pendant ce tour, jusqu’à un minimum de 1 :rb_might:. Piochez 1 carte.',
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
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'openrift',
                    'identifier' => '019fa471-a7cf-7ed5-9513-5ba00b7b61a3',
                    'language_code' => 'fr',
                    'release' => 'OGN',
                    'illustration' => 'normal',
                    'finish' => 'normal',
                ],
                'references' => [
                    ['type' => 'openrift-code', 'value' => 'OGN-095/298-FR', 'namespace' => 'OGN', 'denominator' => '298'],
                ],
                'group' => 'riftbound-stupefy-variants',
            ],
            'riftbound-019fa471-a7e2-7624-b1a7-5bebd018b583' => [
                'number' => '169',
                'denominator' => '298',
                'namespace' => 'OGN',
                'rarity' => 'Common',
                'name' => 'Bourrasque',
                'card' => 'riftbound-gust',
                'artist' => 'Kudos Productions',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/gust',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://openrift.app/api/v1/catalog',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://playriftbound.com/fr-fr/news/announcements/bienvenue-france/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'riftbound-019fa471-a7e2-7624-b1a7-5bebd018b583-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'SORT']]],
                            'domains' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => ':rb_rune_chaos:']]],
                            'energy' => ['status' => 'known', 'value' => 1],
                            'power_cost' => ['status' => 'absent'],
                            'might' => ['status' => 'absent'],
                            'tags' => ['status' => 'absent'],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Bourrasque']]],
                            'flavor_text' => ['status' => 'absent'],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'reaction',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'RÉACTION']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => '(Jouez cette carte n’importe quand, même avant que des sorts ou compétences ne soient résolus.)',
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
                                                'text' => 'Renvoyez une unité sur un champ de bataille avec 3 :rb_might: ou moins dans la main de son propriétaire.',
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
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'openrift',
                    'identifier' => '019fa471-a7e2-7624-b1a7-5bebd018b583',
                    'language_code' => 'fr',
                    'release' => 'OGN',
                    'illustration' => 'normal',
                    'finish' => 'normal',
                ],
                'references' => [
                    ['type' => 'openrift-code', 'value' => 'OGN-169/298-FR', 'namespace' => 'OGN', 'denominator' => '298'],
                ],
                'group' => 'riftbound-gust-variants',
            ],
            'riftbound-019fa471-a7e2-7828-a200-ea4e165851f1' => [
                'number' => '172',
                'denominator' => '298',
                'namespace' => 'OGN',
                'rarity' => 'Common',
                'name' => 'Réprimande',
                'card' => 'riftbound-rebuke',
                'artist' => 'Kudos Productions',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/rebuke',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://openrift.app/api/v1/catalog',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://playriftbound.com/fr-fr/news/announcements/bienvenue-france/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'riftbound-019fa471-a7e2-7828-a200-ea4e165851f1-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'SORT']]],
                            'domains' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => ':rb_rune_chaos:']]],
                            'energy' => ['status' => 'known', 'value' => 2],
                            'power_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => ':rb_rune_chaos:', 'quantity' => '2']],
                            ],
                            'might' => ['status' => 'absent'],
                            'tags' => ['status' => 'absent'],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Réprimande']]],
                            'flavor_text' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => '« Va-t’en. »']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'keyword',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'ACTION']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => '(Jouez cette carte pendant votre tour ou lors des confrontations.)',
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
                                                'text' => 'Renvoyez une unité sur un champ de bataille dans la main de son propriétaire.',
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
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'openrift',
                    'identifier' => '019fa471-a7e2-7828-a200-ea4e165851f1',
                    'language_code' => 'fr',
                    'release' => 'OGN',
                    'illustration' => 'normal',
                    'finish' => 'normal',
                ],
                'references' => [
                    ['type' => 'openrift-code', 'value' => 'OGN-172/298-FR', 'namespace' => 'OGN', 'denominator' => '298'],
                ],
                'group' => 'riftbound-rebuke-variants',
            ],
            'riftbound-019fa471-a7e2-78a8-9a48-19356c8ad531' => [
                'number' => '173',
                'denominator' => '298',
                'namespace' => 'OGN',
                'rarity' => 'Common',
                'name' => 'Courant d’air',
                'card' => 'riftbound-ride-the-wind',
                'artist' => 'Kudos Productions',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/ride-the-wind',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://openrift.app/api/v1/catalog',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://playriftbound.com/fr-fr/news/announcements/bienvenue-france/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'riftbound-019fa471-a7e2-78a8-9a48-19356c8ad531-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'SORT']]],
                            'domains' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => ':rb_rune_chaos:']]],
                            'energy' => ['status' => 'known', 'value' => 2],
                            'power_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => ':rb_rune_chaos:', 'quantity' => '1']],
                            ],
                            'might' => ['status' => 'absent'],
                            'tags' => ['status' => 'absent'],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Courant d’air']]],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => "« Suis le vent, mais surveille tes arrières. »\n— Yasuo"],
                                ],
                            ],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'keyword',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'ACTION']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => '(Jouez cette carte pendant votre tour ou lors des confrontations.)',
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
                                        'value' => [['language_code' => 'fr', 'text' => 'Déplacez une unité alliée et préparez-la.']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'openrift',
                    'identifier' => '019fa471-a7e2-78a8-9a48-19356c8ad531',
                    'language_code' => 'fr',
                    'release' => 'OGN',
                    'illustration' => 'normal',
                    'finish' => 'normal',
                ],
                'references' => [
                    ['type' => 'openrift-code', 'value' => 'OGN-173/298-FR', 'namespace' => 'OGN', 'denominator' => '298'],
                ],
                'group' => 'riftbound-ride-the-wind-variants',
            ],
        ],
    ],
    [
        'parent' => ['riftbound', 'international', 'origins', 'zh-Hans'],
        'definitions' => [
            'riftbound-blazing-scorcher' => $sharedDefinitions['riftbound-blazing-scorcher'],
            'riftbound-brazen-buccaneer' => $sharedDefinitions['riftbound-brazen-buccaneer'],
            'riftbound-chemtech-enforcer' => $sharedDefinitions['riftbound-chemtech-enforcer'],
            'riftbound-cleave' => $sharedDefinitions['riftbound-cleave'],
        ],
        'printings' => [
            'riftbound-019d69a0-3fdf-7a8f-bb69-56df79cfe204' => [
                'number' => '001',
                'denominator' => '298',
                'namespace' => 'OGN',
                'rarity' => 'Common',
                'name' => '灼焰飞龙',
                'card' => 'riftbound-blazing-scorcher',
                'artist' => 'Envar Studio',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/blazing-scorcher',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://openrift.app/api/v1/catalog',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://weibo.com/5115244704/PBEggggHS',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'riftbound-019d69a0-3fdf-7a8f-bb69-56df79cfe204-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'zh-Hans', 'text' => '单位']]],
                            'domains' => ['status' => 'known', 'value' => [['language_code' => 'zh-Hans', 'text' => ':rb_rune_fury:']]],
                            'energy' => ['status' => 'known', 'value' => 5],
                            'power_cost' => ['status' => 'absent'],
                            'might' => ['status' => 'known', 'value' => 5],
                            'tags' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'zh-Hans', 'text' => '诺克萨斯'],
                                    ['language_code' => 'zh-Hans', 'text' => '龙'],
                                ],
                            ],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'zh-Hans', 'text' => '灼焰飞龙']]],
                            'flavor_text' => ['status' => 'absent'],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'keyword',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'zh-Hans', 'text' => '急速']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'zh-Hans',
                                                'text' => '（你可以选择额外支付:rb_energy_1:和:rb_rune_fury:，让我以活跃状态进场。）',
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
                'traits' => ['finish' => 'Foil'],
                'source_identity' => [
                    'provider' => 'openrift',
                    'identifier' => '019d69a0-3fdf-7a8f-bb69-56df79cfe204',
                    'language_code' => 'zh-Hans',
                    'release' => 'OGN',
                    'illustration' => 'normal',
                    'finish' => 'foil',
                ],
                'references' => [['type' => 'openrift-code', 'value' => 'OGN-001/298', 'namespace' => 'OGN', 'denominator' => '298']],
            ],
            'riftbound-019d69a1-2f4c-7b56-ad2f-30c00144c674' => [
                'number' => '002',
                'denominator' => '298',
                'namespace' => 'OGN',
                'rarity' => 'Common',
                'name' => '粗鲁的海盗',
                'card' => 'riftbound-brazen-buccaneer',
                'artist' => 'Six More Vodka',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/brazen-buccaneer',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://openrift.app/api/v1/catalog',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://weibo.com/5115244704/PBEggggHS',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'riftbound-019d69a1-2f4c-7b56-ad2f-30c00144c674-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'zh-Hans', 'text' => '单位']]],
                            'domains' => ['status' => 'known', 'value' => [['language_code' => 'zh-Hans', 'text' => ':rb_rune_fury:']]],
                            'energy' => ['status' => 'known', 'value' => 6],
                            'power_cost' => ['status' => 'absent'],
                            'might' => ['status' => 'known', 'value' => 5],
                            'tags' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'zh-Hans', 'text' => '比尔吉沃特'],
                                    ['language_code' => 'zh-Hans', 'text' => '海盗'],
                                ],
                            ],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'zh-Hans', 'text' => '粗鲁的海盗']]],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'zh-Hans', 'text' => '“他们管我的船员叫‘臭海盗’，我当然不高兴了。”']],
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
                                            ['language_code' => 'zh-Hans', 'text' => '打出我时，你可以选择额外弃置一张手牌，以此让我的费用减少:rb_energy_2:。'],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
                'traits' => ['finish' => 'Foil'],
                'source_identity' => [
                    'provider' => 'openrift',
                    'identifier' => '019d69a1-2f4c-7b56-ad2f-30c00144c674',
                    'language_code' => 'zh-Hans',
                    'release' => 'OGN',
                    'illustration' => 'normal',
                    'finish' => 'foil',
                ],
                'references' => [['type' => 'openrift-code', 'value' => 'OGN-002/298', 'namespace' => 'OGN', 'denominator' => '298']],
            ],
            'riftbound-019d69a1-b4bb-760a-b991-bb2414b9265f' => [
                'number' => '003',
                'denominator' => '298',
                'namespace' => 'OGN',
                'rarity' => 'Common',
                'name' => '炼金太保',
                'card' => 'riftbound-chemtech-enforcer',
                'artist' => 'Six More Vodka',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/chemtech-enforcer',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://openrift.app/api/v1/catalog',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://weibo.com/5115244704/PBEggggHS',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'riftbound-019d69a1-b4bb-760a-b991-bb2414b9265f-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'zh-Hans', 'text' => '单位']]],
                            'domains' => ['status' => 'known', 'value' => [['language_code' => 'zh-Hans', 'text' => ':rb_rune_fury:']]],
                            'energy' => ['status' => 'known', 'value' => 2],
                            'power_cost' => ['status' => 'absent'],
                            'might' => ['status' => 'known', 'value' => 2],
                            'tags' => ['status' => 'known', 'value' => [['language_code' => 'zh-Hans', 'text' => '祖安']]],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'zh-Hans', 'text' => '炼金太保']]],
                            'flavor_text' => ['status' => 'known', 'value' => [['language_code' => 'zh-Hans', 'text' => '“开门，查通风管。”']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'keyword',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'zh-Hans', 'text' => '强攻2']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'zh-Hans', 'text' => '（如果我是进攻方，则:rb_might:+2。）']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'zh-Hans', 'text' => '当你打出我时，弃置一张手牌。']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
                'traits' => ['finish' => 'Foil'],
                'source_identity' => [
                    'provider' => 'openrift',
                    'identifier' => '019d69a1-b4bb-760a-b991-bb2414b9265f',
                    'language_code' => 'zh-Hans',
                    'release' => 'OGN',
                    'illustration' => 'normal',
                    'finish' => 'foil',
                ],
                'references' => [['type' => 'openrift-code', 'value' => 'OGN-003/298', 'namespace' => 'OGN', 'denominator' => '298']],
            ],
            'riftbound-019d69a2-6c5e-729f-aac6-bd98c24dd18e' => [
                'number' => '004',
                'denominator' => '298',
                'namespace' => 'OGN',
                'rarity' => 'Common',
                'name' => '顺劈',
                'card' => 'riftbound-cleave',
                'artist' => 'Kudos Productions',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/cleave',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://openrift.app/api/v1/catalog',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://weibo.com/5115244704/PBEggggHS',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'riftbound-019d69a2-6c5e-729f-aac6-bd98c24dd18e-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'zh-Hans', 'text' => '法术']]],
                            'domains' => ['status' => 'known', 'value' => [['language_code' => 'zh-Hans', 'text' => ':rb_rune_fury:']]],
                            'energy' => ['status' => 'known', 'value' => 1],
                            'power_cost' => ['status' => 'absent'],
                            'might' => ['status' => 'absent'],
                            'tags' => ['status' => 'absent'],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'zh-Hans', 'text' => '顺劈']]],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'zh-Hans', 'text' => '不进攻的话，就永远不会赢。']],
                            ],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'keyword',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'zh-Hans', 'text' => '迅捷']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'zh-Hans', 'text' => '（可在你的回合或法术对决中打出。）']],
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
                                            ['language_code' => 'zh-Hans', 'text' => '让一名单位本回合内获得强攻3。（如果它是进攻方，则:rb_might:+3。）'],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
                'traits' => ['finish' => 'Foil'],
                'source_identity' => [
                    'provider' => 'openrift',
                    'identifier' => '019d69a2-6c5e-729f-aac6-bd98c24dd18e',
                    'language_code' => 'zh-Hans',
                    'release' => 'OGN',
                    'illustration' => 'normal',
                    'finish' => 'foil',
                ],
                'references' => [['type' => 'openrift-code', 'value' => 'OGN-004/298', 'namespace' => 'OGN', 'denominator' => '298']],
            ],
        ],
    ],
    [
        'parent' => ['riftbound', 'international', 'origins', 'ko'],
        'definitions' => [
            'riftbound-blazing-scorcher' => $sharedDefinitions['riftbound-blazing-scorcher'],
            'riftbound-brazen-buccaneer' => $sharedDefinitions['riftbound-brazen-buccaneer'],
            'riftbound-chemtech-enforcer' => $sharedDefinitions['riftbound-chemtech-enforcer'],
        ],
        'printings' => [
            'riftbound-019ffab1-c073-70ed-8b7b-93b7ff062468' => [
                'number' => '001',
                'denominator' => '298',
                'namespace' => 'OGN',
                'rarity' => 'Common',
                'name' => '타오르는 화염용',
                'card' => 'riftbound-blazing-scorcher',
                'artist' => 'Envar Studio',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/blazing-scorcher',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://openrift.app/api/v1/catalog',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://playriftbound.com/ko-kr/news/announcements/koreas-rift-opens-on-september-18/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'riftbound-019ffab1-c073-70ed-8b7b-93b7ff062468-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'ko', 'text' => '유닛']]],
                            'domains' => ['status' => 'known', 'value' => [['language_code' => 'ko', 'text' => ':rb_rune_fury:']]],
                            'energy' => ['status' => 'known', 'value' => 5],
                            'power_cost' => ['status' => 'absent'],
                            'might' => ['status' => 'known', 'value' => 5],
                            'tags' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'ko', 'text' => '녹서스'], ['language_code' => 'ko', 'text' => '용']],
                            ],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'ko', 'text' => '타오르는 화염용']]],
                            'flavor_text' => ['status' => 'absent'],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'keyword',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'ko', 'text' => '가속']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'ko',
                                                'text' => '(추가 비용으로 :rb_energy_1: :rb_rune_fury:을 지불하고 이 카드를 준비 상태로 진입시킬 수 있습니다.)',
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
                'traits' => ['finish' => 'Foil'],
                'source_identity' => [
                    'provider' => 'openrift',
                    'identifier' => '019ffab1-c073-70ed-8b7b-93b7ff062468',
                    'language_code' => 'ko',
                    'release' => 'OGN',
                    'illustration' => 'normal',
                    'finish' => 'foil',
                ],
                'references' => [
                    ['type' => 'openrift-code', 'value' => 'OGN-001/298-KR', 'namespace' => 'OGN', 'denominator' => '298'],
                ],
            ],
            'riftbound-019ffab1-c476-7f84-b5b5-bb2c54a6a41c' => [
                'number' => '002',
                'denominator' => '298',
                'namespace' => 'OGN',
                'rarity' => 'Common',
                'name' => '뻔뻔한 해적',
                'card' => 'riftbound-brazen-buccaneer',
                'artist' => 'Six More Vodka',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/brazen-buccaneer',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://openrift.app/api/v1/catalog',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://playriftbound.com/ko-kr/news/announcements/koreas-rift-opens-on-september-18/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'riftbound-019ffab1-c476-7f84-b5b5-bb2c54a6a41c-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'ko', 'text' => '유닛']]],
                            'domains' => ['status' => 'known', 'value' => [['language_code' => 'ko', 'text' => ':rb_rune_fury:']]],
                            'energy' => ['status' => 'known', 'value' => 6],
                            'power_cost' => ['status' => 'absent'],
                            'might' => ['status' => 'known', 'value' => 5],
                            'tags' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'ko', 'text' => '빌지워터'], ['language_code' => 'ko', 'text' => '해적']],
                            ],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'ko', 'text' => '뻔뻔한 해적']]],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'ko', 'text' => '“놈들이 내 선원들을 ‘비쩍 마른 개떼’라고 하더군. 기분이 좋지 않았어.”']],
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
                                                'text' => '이 카드를 사용할 때, 추가 비용으로 카드 1장을 버릴 수 있습니다. 그렇게 할 경우, 이 카드의 비용이 :rb_energy_2: 감소합니다.',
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
                'traits' => ['finish' => 'Foil'],
                'source_identity' => [
                    'provider' => 'openrift',
                    'identifier' => '019ffab1-c476-7f84-b5b5-bb2c54a6a41c',
                    'language_code' => 'ko',
                    'release' => 'OGN',
                    'illustration' => 'normal',
                    'finish' => 'foil',
                ],
                'references' => [
                    ['type' => 'openrift-code', 'value' => 'OGN-002/298-KR', 'namespace' => 'OGN', 'denominator' => '298'],
                ],
            ],
            'riftbound-019ffab1-ccf0-7c73-91ee-0eabe5717582' => [
                'number' => '003',
                'denominator' => '298',
                'namespace' => 'OGN',
                'rarity' => 'Common',
                'name' => '화학공학 집행자',
                'card' => 'riftbound-chemtech-enforcer',
                'artist' => 'Six More Vodka',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/chemtech-enforcer',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://openrift.app/api/v1/catalog',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://playriftbound.com/ko-kr/news/announcements/koreas-rift-opens-on-september-18/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'riftbound-019ffab1-ccf0-7c73-91ee-0eabe5717582-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'ko', 'text' => '유닛']]],
                            'domains' => ['status' => 'known', 'value' => [['language_code' => 'ko', 'text' => ':rb_rune_fury:']]],
                            'energy' => ['status' => 'known', 'value' => 2],
                            'power_cost' => ['status' => 'absent'],
                            'might' => ['status' => 'known', 'value' => 2],
                            'tags' => ['status' => 'known', 'value' => [['language_code' => 'ko', 'text' => '자운']]],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'ko', 'text' => '화학공학 집행자']]],
                            'flavor_text' => ['status' => 'known', 'value' => [['language_code' => 'ko', 'text' => '“똑똑”']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'keyword',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'ko', 'text' => '맹공 2']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'ko', 'text' => '(이 카드가 공격자인 동안 +2 :rb_might:을 획득합니다.)']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'ko', 'text' => '이 카드를 사용하면, 카드 1장을 버립니다.']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
                'traits' => ['finish' => 'Foil'],
                'source_identity' => [
                    'provider' => 'openrift',
                    'identifier' => '019ffab1-ccf0-7c73-91ee-0eabe5717582',
                    'language_code' => 'ko',
                    'release' => 'OGN',
                    'illustration' => 'normal',
                    'finish' => 'foil',
                ],
                'references' => [
                    ['type' => 'openrift-code', 'value' => 'OGN-003/298-KR', 'namespace' => 'OGN', 'denominator' => '298'],
                ],
            ],
        ],
    ],
    [
        'parent' => ['riftbound', 'international', 'origins', 'zh-Hant'],
        'definitions' => [
            'riftbound-blazing-scorcher' => $sharedDefinitions['riftbound-blazing-scorcher'],
            'riftbound-brazen-buccaneer' => $sharedDefinitions['riftbound-brazen-buccaneer'],
            'riftbound-chemtech-enforcer' => $sharedDefinitions['riftbound-chemtech-enforcer'],
        ],
        'printings' => [
            'riftbound-01a0ce7c-6b05-7062-8cd8-17d0766ec6d8' => [
                'number' => '001',
                'denominator' => '298',
                'namespace' => 'OGN',
                'rarity' => 'Common',
                'name' => '烈焰灼魂者',
                'card' => 'riftbound-blazing-scorcher',
                'artist' => 'Envar Studio',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/blazing-scorcher',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://openrift.app/api/v1/catalog',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://playriftbound.com/en-us/news/announcements/august-2026-state-of-the-game/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'riftbound-01a0ce7c-6b05-7062-8cd8-17d0766ec6d8-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'zh-Hant', 'text' => '單位']]],
                            'domains' => ['status' => 'known', 'value' => [['language_code' => 'zh-Hant', 'text' => ':rb_rune_fury:']]],
                            'energy' => ['status' => 'known', 'value' => 5],
                            'power_cost' => ['status' => 'absent'],
                            'might' => ['status' => 'known', 'value' => 5],
                            'tags' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'zh-Hant', 'text' => '諾克薩斯'],
                                    ['language_code' => 'zh-Hant', 'text' => '龍族'],
                                ],
                            ],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'zh-Hant', 'text' => '烈焰灼魂者']]],
                            'flavor_text' => ['status' => 'absent'],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'keyword',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'zh-Hant', 'text' => '加速']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'zh-Hant',
                                                'text' => '(你可以支付:rb_energy_1: :rb_rune_fury:作為額外費用，讓我以活化狀態進場)',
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
                'traits' => ['finish' => 'Foil'],
                'source_identity' => [
                    'provider' => 'openrift',
                    'identifier' => '01a0ce7c-6b05-7062-8cd8-17d0766ec6d8',
                    'language_code' => 'zh-Hant',
                    'release' => 'OGN',
                    'illustration' => 'normal',
                    'finish' => 'foil',
                ],
                'references' => [
                    ['type' => 'openrift-code', 'value' => 'OGN-001/298-TC', 'namespace' => 'OGN', 'denominator' => '298'],
                ],
            ],
            'riftbound-01a0ce7c-7790-7797-af37-e8d2995b55f8' => [
                'number' => '002',
                'denominator' => '298',
                'namespace' => 'OGN',
                'rarity' => 'Common',
                'name' => '無懼海盜',
                'card' => 'riftbound-brazen-buccaneer',
                'artist' => 'Six More Vodka',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/brazen-buccaneer',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://openrift.app/api/v1/catalog',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://playriftbound.com/en-us/news/announcements/august-2026-state-of-the-game/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'riftbound-01a0ce7c-7790-7797-af37-e8d2995b55f8-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'zh-Hant', 'text' => '單位']]],
                            'domains' => ['status' => 'known', 'value' => [['language_code' => 'zh-Hant', 'text' => ':rb_rune_fury:']]],
                            'energy' => ['status' => 'known', 'value' => 6],
                            'power_cost' => ['status' => 'absent'],
                            'might' => ['status' => 'known', 'value' => 5],
                            'tags' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'zh-Hant', 'text' => '比爾吉沃特'],
                                    ['language_code' => 'zh-Hant', 'text' => '海盜'],
                                ],
                            ],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'zh-Hant', 'text' => '無懼海盜']]],
                            'flavor_text' => ['status' => 'absent'],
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
                                                'language_code' => 'zh-Hant',
                                                'text' => '你打出我的同時，你可以棄置1張卡牌作為額外費用。如果你這麼做，我的費用減:rb_energy_2:。',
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
                'traits' => ['finish' => 'Foil'],
                'source_identity' => [
                    'provider' => 'openrift',
                    'identifier' => '01a0ce7c-7790-7797-af37-e8d2995b55f8',
                    'language_code' => 'zh-Hant',
                    'release' => 'OGN',
                    'illustration' => 'normal',
                    'finish' => 'foil',
                ],
                'references' => [
                    ['type' => 'openrift-code', 'value' => 'OGN-002/298-TC', 'namespace' => 'OGN', 'denominator' => '298'],
                ],
            ],
            'riftbound-01a0ce7c-8d92-7179-b2f3-5ee0b1119c47' => [
                'number' => '003',
                'denominator' => '298',
                'namespace' => 'OGN',
                'rarity' => 'Common',
                'name' => '生化科技執法者',
                'card' => 'riftbound-chemtech-enforcer',
                'artist' => 'Six More Vodka',
                'sources' => [
                    [
                        'url' => 'https://openrift.app/cards/chemtech-enforcer',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://openrift.app/api/v1/catalog',
                        'organization' => 'OpenRift',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://playriftbound.com/en-us/news/announcements/august-2026-state-of-the-game/',
                        'organization' => 'Riot Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'riftbound-01a0ce7c-8d92-7179-b2f3-5ee0b1119c47-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'zh-Hant', 'text' => '單位']]],
                            'domains' => ['status' => 'known', 'value' => [['language_code' => 'zh-Hant', 'text' => ':rb_rune_fury:']]],
                            'energy' => ['status' => 'known', 'value' => 2],
                            'power_cost' => ['status' => 'absent'],
                            'might' => ['status' => 'known', 'value' => 2],
                            'tags' => ['status' => 'known', 'value' => [['language_code' => 'zh-Hant', 'text' => '佐恩']]],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'zh-Hant', 'text' => '生化科技執法者']]],
                            'flavor_text' => ['status' => 'known', 'value' => [['language_code' => 'zh-Hant', 'text' => '「有人在家嗎？」']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'keyword',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'zh-Hant', 'text' => '強襲2']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'zh-Hant', 'text' => '(我為進攻方時+2 :rb_might:)']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'zh-Hant', 'text' => '當你打出我，棄置1張卡牌。']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
                'traits' => ['finish' => 'Foil'],
                'source_identity' => [
                    'provider' => 'openrift',
                    'identifier' => '01a0ce7c-8d92-7179-b2f3-5ee0b1119c47',
                    'language_code' => 'zh-Hant',
                    'release' => 'OGN',
                    'illustration' => 'normal',
                    'finish' => 'foil',
                ],
                'references' => [
                    ['type' => 'openrift-code', 'value' => 'OGN-003/298-TC', 'namespace' => 'OGN', 'denominator' => '298'],
                ],
            ],
        ],
    ],
];
