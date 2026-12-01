<?php

// Définitions mécaniques réutilisées dans plusieurs éditions de ce jeu.
$sharedDefinitions = [
    'flesh-and-blood-adaptive-plating' => [
        'name' => 'Adaptive Plating',
        'fields' => [
            'classes' => ['Mechanologist'],
            'category' => 'Equipment',
            'types' => ['Mechanologist Equipment'],
            'defense' => '1',
        ],
        'abilities' => [
            'text-1' => ['kind' => 'ability', 'reference_text' => 'Modular'],
            'text-2' => ['kind' => 'ability', 'reference_text' => 'Action — 0: Equip this to another equipment zone.'],
            'text-3' => [
                'kind' => 'ability',
                'reference_text' => 'Galvanize - When this defends, you may destroy an item you control. If you do, this gets +2{d} until end of turn.',
            ],
            'text-4' => ['kind' => 'ability', 'reference_text' => 'Blade Break'],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://api.cardvault.fabtcg.com/carddb/api/v1/card_id/adaptive-plating/',
                'organization' => 'Legend Story Studios',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
            ],
        ],
    ],
    'flesh-and-blood-annihilator-engine-1' => [
        'name' => 'Annihilator Engine',
        'fields' => [
            'classes' => ['Mechanologist'],
            'category' => 'Action',
            'types' => ['Mechanologist Action - Attack'],
            'pitch' => 1,
            'cost' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '6']],
            'power' => '6',
            'defense' => '3',
        ],
        'abilities' => [
            'text-1' => [
                'kind' => 'ability',
                'reference_text' => 'If you have 1 or more Evos equipped, this gets "When this hits a hero, destroy all cards defending this." 2 or more, this costs {r}{r}{r} less to play. 3 or more, this gets overpower. 4 or more, this gets +3{p}.',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://api.cardvault.fabtcg.com/carddb/api/v1/card_id/annihilator-engine-1/',
                'organization' => 'Legend Story Studios',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
            ],
        ],
    ],
    'flesh-and-blood-autosave-script-3' => [
        'name' => 'Autosave Script',
        'fields' => [
            'classes' => ['Mechanologist'],
            'category' => 'Action',
            'types' => ['Mechanologist Action - Item'],
            'pitch' => 3,
            'cost' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '0']],
        ],
        'abilities' => [
            'text-1' => ['kind' => 'ability', 'reference_text' => 'Crank'],
            'text-2' => [
                'kind' => 'ability',
                'reference_text' => 'This enters the arena with a steam counter. At the start of your turn, destroy this unless you remove a steam counter from it.',
            ],
            'text-3' => [
                'kind' => 'ability',
                'reference_text' => 'Mechanologist attack action cards you control get "When this hits, put it on the bottom of its owner\'s deck."',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://api.cardvault.fabtcg.com/carddb/api/v1/card_id/autosave-script-3/',
                'organization' => 'Legend Story Studios',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
            ],
        ],
    ],
    'flesh-and-blood-backup-protocol-blu-3' => [
        'name' => 'Backup Protocol: BLU',
        'fields' => [
            'classes' => ['Mechanologist'],
            'category' => 'Action',
            'types' => ['Mechanologist Action - Item'],
            'pitch' => 3,
            'cost' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '0']],
        ],
        'abilities' => [
            'text-1' => ['kind' => 'ability', 'reference_text' => 'Crank'],
            'text-2' => [
                'kind' => 'ability',
                'reference_text' => 'This enters the arena with a steam counter. At the start of your turn, destroy this unless you remove a steam counter from it.',
            ],
            'text-3' => [
                'kind' => 'ability',
                'reference_text' => 'Instant — {r}{r}, destroy this: Return a blue Mechanologist attack action card from your graveyard to your hand.',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://api.cardvault.fabtcg.com/carddb/api/v1/card_id/backup-protocol-blu-3/',
                'organization' => 'Legend Story Studios',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
            ],
        ],
    ],
    'flesh-and-blood-backup-protocol-red-1' => [
        'name' => 'Backup Protocol: RED',
        'fields' => [
            'classes' => ['Mechanologist'],
            'category' => 'Action',
            'types' => ['Mechanologist Action - Item'],
            'pitch' => 1,
            'cost' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '0']],
        ],
        'abilities' => [
            'text-1' => ['kind' => 'ability', 'reference_text' => 'Crank'],
            'text-2' => [
                'kind' => 'ability',
                'reference_text' => 'This enters the arena with a steam counter. At the start of your turn, destroy this unless you remove a steam counter from it.',
            ],
            'text-3' => [
                'kind' => 'ability',
                'reference_text' => 'Instant — {r}{r}, destroy this: Return a red Mechanologist attack action card from your graveyard to your hand.',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://api.cardvault.fabtcg.com/carddb/api/v1/card_id/backup-protocol-red-1/',
                'organization' => 'Legend Story Studios',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
            ],
        ],
    ],
    'flesh-and-blood-backup-protocol-yel-2' => [
        'name' => 'Backup Protocol: YEL',
        'fields' => [
            'classes' => ['Mechanologist'],
            'category' => 'Action',
            'types' => ['Mechanologist Action - Item'],
            'pitch' => 2,
            'cost' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '0']],
        ],
        'abilities' => [
            'text-1' => ['kind' => 'ability', 'reference_text' => 'Crank'],
            'text-2' => [
                'kind' => 'ability',
                'reference_text' => 'This enters the arena with a steam counter. At the start of your turn, destroy this unless you remove a steam counter from it.',
            ],
            'text-3' => [
                'kind' => 'ability',
                'reference_text' => 'Instant — {r}{r}, destroy this: Return a yellow Mechanologist attack action card from your graveyard to your hand.',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://api.cardvault.fabtcg.com/carddb/api/v1/card_id/backup-protocol-yel-2/',
                'organization' => 'Legend Story Studios',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
            ],
        ],
    ],
    'flesh-and-blood-big-bertha-1' => [
        'name' => 'Big Bertha',
        'fields' => [
            'classes' => ['Mechanologist'],
            'category' => 'Action',
            'types' => ['Mechanologist Action - Attack'],
            'pitch' => 1,
            'cost' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '3']],
            'power' => '6',
            'defense' => '3',
        ],
        'abilities' => [
            'text-1' => ['kind' => 'ability', 'reference_text' => 'Boost'],
            'text-2' => [
                'kind' => 'ability',
                'reference_text' => 'When this is banished from boosting, put a steam counter on a Hyper Driver you control.',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://api.cardvault.fabtcg.com/carddb/api/v1/card_id/big-bertha-1/',
                'organization' => 'Legend Story Studios',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
            ],
        ],
    ],
    'flesh-and-blood-big-bertha-2' => [
        'name' => 'Big Bertha',
        'fields' => [
            'classes' => ['Mechanologist'],
            'category' => 'Action',
            'types' => ['Mechanologist Action - Attack'],
            'pitch' => 2,
            'cost' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '3']],
            'power' => '5',
            'defense' => '3',
        ],
        'abilities' => [
            'text-1' => ['kind' => 'ability', 'reference_text' => 'Boost'],
            'text-2' => [
                'kind' => 'ability',
                'reference_text' => 'When this is banished from boosting, put a steam counter on a Hyper Driver you control.',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://api.cardvault.fabtcg.com/carddb/api/v1/card_id/big-bertha-2/',
                'organization' => 'Legend Story Studios',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
            ],
        ],
    ],
    'flesh-and-blood-big-bertha-3' => [
        'name' => 'Big Bertha',
        'fields' => [
            'classes' => ['Mechanologist'],
            'category' => 'Action',
            'types' => ['Mechanologist Action - Attack'],
            'pitch' => 3,
            'cost' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '3']],
            'power' => '4',
            'defense' => '3',
        ],
        'abilities' => [
            'text-1' => ['kind' => 'ability', 'reference_text' => 'Boost'],
            'text-2' => [
                'kind' => 'ability',
                'reference_text' => 'When this is banished from boosting, put a steam counter on a Hyper Driver you control.',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://api.cardvault.fabtcg.com/carddb/api/v1/card_id/big-bertha-3/',
                'organization' => 'Legend Story Studios',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
            ],
        ],
    ],
    'flesh-and-blood-big-shot-1' => [
        'name' => 'Big Shot',
        'fields' => [
            'classes' => ['Mechanologist'],
            'category' => 'Action',
            'types' => ['Mechanologist Action - Attack'],
            'pitch' => 1,
            'cost' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '3']],
            'power' => '6',
            'defense' => '3',
        ],
        'abilities' => [
            'text-1' => ['kind' => 'ability', 'reference_text' => 'If you\'ve boosted 2 or more times this turn, this gets +2{p}.'],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://api.cardvault.fabtcg.com/carddb/api/v1/card_id/big-shot-1/',
                'organization' => 'Legend Story Studios',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
            ],
        ],
    ],
    'flesh-and-blood-boom-grenade-1' => [
        'name' => 'Boom Grenade',
        'fields' => [
            'classes' => ['Mechanologist'],
            'category' => 'Action',
            'types' => ['Mechanologist Action - Item'],
            'pitch' => 1,
            'cost' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '0']],
        ],
        'abilities' => [
            'text-1' => ['kind' => 'ability', 'reference_text' => 'Crank'],
            'text-2' => [
                'kind' => 'ability',
                'reference_text' => 'This enters the arena with a steam counter. At the start of your turn, destroy this unless you remove a steam counter from it.',
            ],
            'text-3' => [
                'kind' => 'ability',
                'reference_text' => 'When a Mechanologist attack action card you control hits a hero, destroy this and deal 4 damage to them.',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://api.cardvault.fabtcg.com/carddb/api/v1/card_id/boom-grenade-1/',
                'organization' => 'Legend Story Studios',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
            ],
        ],
    ],
    'flesh-and-blood-boom-grenade-2' => [
        'name' => 'Boom Grenade',
        'fields' => [
            'classes' => ['Mechanologist'],
            'category' => 'Action',
            'types' => ['Mechanologist Action - Item'],
            'pitch' => 2,
            'cost' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '0']],
        ],
        'abilities' => [
            'text-1' => ['kind' => 'ability', 'reference_text' => 'Crank'],
            'text-2' => [
                'kind' => 'ability',
                'reference_text' => 'This enters the arena with a steam counter. At the start of your turn, destroy this unless you remove a steam counter from it.',
            ],
            'text-3' => [
                'kind' => 'ability',
                'reference_text' => 'When a Mechanologist attack action card you control hits a hero, destroy this and deal 3 damage to them.',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://api.cardvault.fabtcg.com/carddb/api/v1/card_id/boom-grenade-2/',
                'organization' => 'Legend Story Studios',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
            ],
        ],
    ],
    'flesh-and-blood-burn-rubber-1' => [
        'name' => 'Burn Rubber',
        'fields' => [
            'classes' => ['Mechanologist'],
            'category' => 'Action',
            'types' => ['Mechanologist Action - Attack'],
            'pitch' => 1,
            'cost' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '3']],
            'power' => '5',
            'defense' => '3',
        ],
        'abilities' => [
            'text-1' => [
                'kind' => 'ability',
                'reference_text' => 'If you\'ve boosted 2 or more times this turn, this gets +2{p} and can\'t be defended by equipment.',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://api.cardvault.fabtcg.com/carddb/api/v1/card_id/burn-rubber-1/',
                'organization' => 'Legend Story Studios',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
            ],
        ],
    ],
    'flesh-and-blood-cognition-field-1' => [
        'name' => 'Cognition Field',
        'fields' => [
            'classes' => ['Mechanologist'],
            'category' => 'Block',
            'types' => ['Mechanologist Block'],
            'pitch' => 1,
            'defense' => '3',
        ],
        'abilities' => [
            'text-1' => [
                'kind' => 'ability',
                'reference_text' => 'Galvanize - When this defends, you may destroy an item you control. If you do, this gets +2{d}.',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://api.cardvault.fabtcg.com/carddb/api/v1/card_id/cognition-field-1/',
                'organization' => 'Legend Story Studios',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
            ],
        ],
    ],
    'flesh-and-blood-cognition-field-2' => [
        'name' => 'Cognition Field',
        'fields' => [
            'classes' => ['Mechanologist'],
            'category' => 'Block',
            'types' => ['Mechanologist Block'],
            'pitch' => 2,
            'defense' => '2',
        ],
        'abilities' => [
            'text-1' => [
                'kind' => 'ability',
                'reference_text' => 'Galvanize - When this defends, you may destroy an item you control. If you do, this gets +2{d}.',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://api.cardvault.fabtcg.com/carddb/api/v1/card_id/cognition-field-2/',
                'organization' => 'Legend Story Studios',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
            ],
        ],
    ],
    'flesh-and-blood-cogwerx-base-arms' => [
        'name' => 'Cogwerx Base Arms',
        'fields' => ['classes' => ['Mechanologist'], 'category' => 'Equipment', 'types' => ['Mechanologist Equipment - Base Arms']],
        'abilities' => [
            'text-1' => ['kind' => 'ability', 'reference_text' => 'When this is equipped, put a steam counter on it.'],
            'text-2' => [
                'kind' => 'ability',
                'reference_text' => 'Once per Turn Instant — {r}, remove a steam counter from this: Your next Mechanologist attack this turn gets +1{p}. Activate this only if you\'ve boosted this turn.',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://api.cardvault.fabtcg.com/carddb/api/v1/card_id/cogwerx-base-arms/',
                'organization' => 'Legend Story Studios',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
            ],
        ],
    ],
    'flesh-and-blood-cogwerx-base-legs' => [
        'name' => 'Cogwerx Base Legs',
        'fields' => ['classes' => ['Mechanologist'], 'category' => 'Equipment', 'types' => ['Mechanologist Equipment - Base Legs']],
        'abilities' => [
            'text-1' => ['kind' => 'ability', 'reference_text' => 'When this is equipped, put a steam counter on it.'],
            'text-2' => [
                'kind' => 'ability',
                'reference_text' => 'Once per Turn Instant — {r}, remove a steam counter from this: Gain 1 action point. Activate this only if you\'ve boosted this turn.',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://api.cardvault.fabtcg.com/carddb/api/v1/card_id/cogwerx-base-legs/',
                'organization' => 'Legend Story Studios',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
            ],
        ],
    ],
    'flesh-and-blood-bull-bar-2' => [
        'name' => 'Bull Bar',
        'fields' => [
            'classes' => ['Mechanologist'],
            'category' => 'Action',
            'types' => ['Mechanologist Action - Attack'],
            'pitch' => 2,
            'cost' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '2']],
            'power' => '4',
            'defense' => '3',
        ],
        'abilities' => [
            'text-1' => ['kind' => 'ability', 'reference_text' => 'Boost'],
            'text-2' => ['kind' => 'ability', 'reference_text' => 'If you control a Hyper Driver, this gets overpower.'],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://api.cardvault.fabtcg.com/carddb/api/v1/card_id/bull-bar-2/',
                'organization' => 'Legend Story Studios',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
            ],
        ],
    ],
];

return [
    [
        'parent' => ['flesh-and-blood', 'international', 'bright-lights', 'en'],
        'definitions' => [
            'flesh-and-blood-adaptive-plating' => $sharedDefinitions['flesh-and-blood-adaptive-plating'],
            'flesh-and-blood-already-dead-1' => [
                'name' => 'Already Dead',
                'fields' => [
                    'classes' => ['Assassin'],
                    'category' => 'Action',
                    'types' => ['Assassin Action - Attack'],
                    'pitch' => 1,
                    'cost' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '2']],
                    'power' => '6',
                    'defense' => '3',
                ],
                'abilities' => [
                    'text-1' => [
                        'kind' => 'ability',
                        'reference_text' => 'Contract - You are contracted to banish opponents\' non-action cards. Whenever you complete this contract, create a Silver token.',
                    ],
                    'text-2' => [
                        'kind' => 'ability',
                        'reference_text' => 'When this hits a hero, banish the top card of their deck and a defending card.',
                    ],
                ],
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://api.cardvault.fabtcg.com/carddb/api/v1/card_id/already-dead-1/',
                        'organization' => 'Legend Story Studios',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
            ],
            'flesh-and-blood-annihilator-engine-1' => $sharedDefinitions['flesh-and-blood-annihilator-engine-1'],
            'flesh-and-blood-autosave-script-3' => $sharedDefinitions['flesh-and-blood-autosave-script-3'],
            'flesh-and-blood-backup-protocol-blu-3' => $sharedDefinitions['flesh-and-blood-backup-protocol-blu-3'],
            'flesh-and-blood-backup-protocol-red-1' => $sharedDefinitions['flesh-and-blood-backup-protocol-red-1'],
            'flesh-and-blood-backup-protocol-yel-2' => $sharedDefinitions['flesh-and-blood-backup-protocol-yel-2'],
            'flesh-and-blood-big-bertha-1' => $sharedDefinitions['flesh-and-blood-big-bertha-1'],
            'flesh-and-blood-big-bertha-2' => $sharedDefinitions['flesh-and-blood-big-bertha-2'],
            'flesh-and-blood-big-bertha-3' => $sharedDefinitions['flesh-and-blood-big-bertha-3'],
            'flesh-and-blood-big-shot-1' => $sharedDefinitions['flesh-and-blood-big-shot-1'],
            'flesh-and-blood-boom-grenade-1' => $sharedDefinitions['flesh-and-blood-boom-grenade-1'],
            'flesh-and-blood-boom-grenade-2' => $sharedDefinitions['flesh-and-blood-boom-grenade-2'],
            'flesh-and-blood-burn-rubber-1' => $sharedDefinitions['flesh-and-blood-burn-rubber-1'],
            'flesh-and-blood-cognition-field-1' => $sharedDefinitions['flesh-and-blood-cognition-field-1'],
            'flesh-and-blood-cognition-field-2' => $sharedDefinitions['flesh-and-blood-cognition-field-2'],
            'flesh-and-blood-cogwerx-base-arms' => $sharedDefinitions['flesh-and-blood-cogwerx-base-arms'],
            'flesh-and-blood-cogwerx-base-legs' => $sharedDefinitions['flesh-and-blood-cogwerx-base-legs'],
            'flesh-and-blood-data-link-1' => [
                'name' => 'Data Link',
                'fields' => [
                    'classes' => ['Mechanologist'],
                    'category' => 'Action',
                    'types' => ['Mechanologist Action - Attack'],
                    'pitch' => 1,
                    'cost' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '0']],
                    'power' => '3',
                    'defense' => '3',
                ],
                'abilities' => [
                    'text-1' => ['kind' => 'ability', 'reference_text' => 'Boost'],
                    'text-2' => ['kind' => 'ability', 'reference_text' => 'When this hits, opt 1'],
                ],
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://api.cardvault.fabtcg.com/carddb/api/v1/card_id/data-link-1/',
                        'organization' => 'Legend Story Studios',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
            ],
            'flesh-and-blood-data-link-2' => [
                'name' => 'Data Link',
                'fields' => [
                    'classes' => ['Mechanologist'],
                    'category' => 'Action',
                    'types' => ['Mechanologist Action - Attack'],
                    'pitch' => 2,
                    'cost' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '0']],
                    'power' => '2',
                    'defense' => '3',
                ],
                'abilities' => [
                    'text-1' => ['kind' => 'ability', 'reference_text' => 'Boost'],
                    'text-2' => ['kind' => 'ability', 'reference_text' => 'When this hits, opt 1'],
                ],
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://api.cardvault.fabtcg.com/carddb/api/v1/card_id/data-link-2/',
                        'organization' => 'Legend Story Studios',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
            ],
        ],
        'printings' => [
            'flesh-and-blood-bright-lights-en-evo013-rf' => [
                'number' => 'EVO013',
                'rarity' => 'Legendary',
                'name' => 'Adaptive Plating',
                'artist' => 'Carlos Cruchaga',
                'card' => 'flesh-and-blood-adaptive-plating',
                'traits' => ['finish' => 'Rainbow Foil'],
                'source_identity' => [
                    'provider' => 'card-vault',
                    'identifier' => 'EVO013-RF',
                    'language_code' => 'en',
                    'release' => 'bright-lights',
                    'illustration' => 'regular',
                    'finish' => 'rainbow-foil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.cardvault.fabtcg.com/carddb/api/v1/card_id/adaptive-plating/',
                        'organization' => 'Legend Story Studios',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'flesh-and-blood-bright-lights-en-evo013-rf-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Adaptive Plating']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Equipment']]],
                            'defense' => ['status' => 'known', 'value' => '1'],
                            'types' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => 'Mechanologist Equipment']],
                            ],
                            'classes' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Mechanologist']]],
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
                                                'text' => 'Modular (This may be equipped to any equipment zone. It has the subtype of the zone it\'s equipped to.)',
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
                                            ['language_code' => 'en', 'text' => 'Action — 0: Equip this to another equipment zone.'],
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
                                                'text' => 'Galvanize - When this defends, you may destroy an item you control. If you do, this gets +2{d} until end of turn.',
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
                                                'text' => 'Blade Break (When the combat chain closes, if this defended, destroy it.)',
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
            'flesh-and-blood-bright-lights-en-evo236' => [
                'number' => 'EVO236',
                'rarity' => 'Majestic',
                'name' => 'Already Dead',
                'artist' => 'Alexander Mokhov',
                'card' => 'flesh-and-blood-already-dead-1',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'card-vault',
                    'identifier' => 'EVO236',
                    'language_code' => 'en',
                    'release' => 'bright-lights',
                    'illustration' => 'regular',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.cardvault.fabtcg.com/carddb/api/v1/card_id/already-dead-1/',
                        'organization' => 'Legend Story Studios',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'flesh-and-blood-bright-lights-en-evo236-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Already Dead']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'pitch' => ['status' => 'known', 'value' => 1],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Action']]],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '2']],
                            ],
                            'defense' => ['status' => 'known', 'value' => '3'],
                            'types' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => 'Assassin Action - Attack']],
                            ],
                            'power' => ['status' => 'known', 'value' => '6'],
                            'classes' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Assassin']]],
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
                                                'text' => 'Contract - You are contracted to banish opponents\' non-action cards. Whenever you complete this contract, create a Silver token.',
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
                                                'text' => 'When this hits a hero, banish the top card of their deck and a defending card.',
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
            'flesh-and-blood-bright-lights-en-evo054' => [
                'number' => 'EVO054',
                'rarity' => 'Majestic',
                'name' => 'Annihilator Engine',
                'artist' => 'Isuardi Therianto',
                'card' => 'flesh-and-blood-annihilator-engine-1',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'card-vault',
                    'identifier' => 'EVO054',
                    'language_code' => 'en',
                    'release' => 'bright-lights',
                    'illustration' => 'regular',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.cardvault.fabtcg.com/carddb/api/v1/card_id/annihilator-engine-1/',
                        'organization' => 'Legend Story Studios',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'flesh-and-blood-bright-lights-en-evo054-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Annihilator Engine']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'pitch' => ['status' => 'known', 'value' => 1],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Action']]],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '6']],
                            ],
                            'defense' => ['status' => 'known', 'value' => '3'],
                            'types' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => 'Mechanologist Action - Attack']],
                            ],
                            'power' => ['status' => 'known', 'value' => '6'],
                            'classes' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Mechanologist']]],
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
                                                'text' => 'If you have 1 or more Evos equipped, this gets "When this hits a hero, destroy all cards defending this,"',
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
                                            ['language_code' => 'en', 'text' => '2 or more, this costs {r}{r}{r} less to play,'],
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
                                        'value' => [['language_code' => 'en', 'text' => '3 or more, this gets overpower,']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'en', 'text' => '4 or more, this gets +3{p}.']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'flesh-and-blood-bright-lights-en-evo098' => [
                'number' => 'EVO098',
                'rarity' => 'Common',
                'name' => 'Autosave Script',
                'artist' => 'Mariusz Gandzel',
                'card' => 'flesh-and-blood-autosave-script-3',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'card-vault',
                    'identifier' => 'EVO098',
                    'language_code' => 'en',
                    'release' => 'bright-lights',
                    'illustration' => 'regular',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.cardvault.fabtcg.com/carddb/api/v1/card_id/autosave-script-3/',
                        'organization' => 'Legend Story Studios',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'flesh-and-blood-bright-lights-en-evo098-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Autosave Script']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'pitch' => ['status' => 'known', 'value' => 3],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Action']]],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '0']],
                            ],
                            'types' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => 'Mechanologist Action - Item']],
                            ],
                            'classes' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Mechanologist']]],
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
                                                'text' => 'Crank (As this enters the arena, you may remove a steam counter from it. If you do, gain an action point.)',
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
                                                'text' => 'This enters the arena with a steam counter. At the start of your turn, destroy this unless you remove a steam counter from it.',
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
                                                'text' => 'Your Mechanologist attack action cards get "When this hits, put it on the bottom of its owner\'s deck."',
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
            'flesh-and-blood-bright-lights-en-evo083' => [
                'number' => 'EVO083',
                'rarity' => 'Common',
                'name' => 'Backup Protocol: BLU',
                'artist' => 'Rachel Alderson',
                'card' => 'flesh-and-blood-backup-protocol-blu-3',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'card-vault',
                    'identifier' => 'EVO083',
                    'language_code' => 'en',
                    'release' => 'bright-lights',
                    'illustration' => 'regular',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.cardvault.fabtcg.com/carddb/api/v1/card_id/backup-protocol-blu-3/',
                        'organization' => 'Legend Story Studios',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'flesh-and-blood-bright-lights-en-evo083-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Backup Protocol: BLU']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'pitch' => ['status' => 'known', 'value' => 3],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Action']]],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '0']],
                            ],
                            'types' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => 'Mechanologist Action - Item']],
                            ],
                            'classes' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Mechanologist']]],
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
                                                'text' => 'Crank (As this enters the arena, you may remove a steam counter from it. If you do, gain an action point.)',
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
                                                'text' => 'This enters the arena with a steam counter. At the start of your turn, destroy this unless you remove a steam counter from it.',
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
                                                'text' => 'Instant — {r}{r}, destroy this: Return a blue Mechanologist attack action card from your graveyard to your hand.',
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
            'flesh-and-blood-bright-lights-en-evo081' => [
                'number' => 'EVO081',
                'rarity' => 'Common',
                'name' => 'Backup Protocol: RED',
                'artist' => 'Rachel Alderson',
                'card' => 'flesh-and-blood-backup-protocol-red-1',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'card-vault',
                    'identifier' => 'EVO081',
                    'language_code' => 'en',
                    'release' => 'bright-lights',
                    'illustration' => 'regular',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.cardvault.fabtcg.com/carddb/api/v1/card_id/backup-protocol-red-1/',
                        'organization' => 'Legend Story Studios',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'flesh-and-blood-bright-lights-en-evo081-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Backup Protocol: RED']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'pitch' => ['status' => 'known', 'value' => 1],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Action']]],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '0']],
                            ],
                            'types' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => 'Mechanologist Action - Item']],
                            ],
                            'classes' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Mechanologist']]],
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
                                                'text' => 'Crank (As this enters the arena, you may remove a steam counter from it. If you do, gain an action point.)',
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
                                                'text' => 'This enters the arena with a steam counter. At the start of your turn, destroy this unless you remove a steam counter from it.',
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
                                                'text' => 'Instant — {r}{r}, destroy this: Return a red Mechanologist attack action card from your graveyard to your hand.',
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
            'flesh-and-blood-bright-lights-en-evo082' => [
                'number' => 'EVO082',
                'rarity' => 'Common',
                'name' => 'Backup Protocol: YEL',
                'artist' => 'Rachel Alderson',
                'card' => 'flesh-and-blood-backup-protocol-yel-2',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'card-vault',
                    'identifier' => 'EVO082',
                    'language_code' => 'en',
                    'release' => 'bright-lights',
                    'illustration' => 'regular',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.cardvault.fabtcg.com/carddb/api/v1/card_id/backup-protocol-yel-2/',
                        'organization' => 'Legend Story Studios',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'flesh-and-blood-bright-lights-en-evo082-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Backup Protocol: YEL']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'pitch' => ['status' => 'known', 'value' => 2],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Action']]],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '0']],
                            ],
                            'types' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => 'Mechanologist Action - Item']],
                            ],
                            'classes' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Mechanologist']]],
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
                                                'text' => 'Crank (As this enters the arena, you may remove a steam counter from it. If you do, gain an action point.)',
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
                                                'text' => 'This enters the arena with a steam counter. At the start of your turn, destroy this unless you remove a steam counter from it.',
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
                                                'text' => 'Instant — {r}{r}, destroy this: Return a yellow Mechanologist attack action card from your graveyard to your hand.',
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
            'flesh-and-blood-bright-lights-en-evo177' => [
                'number' => 'EVO177',
                'rarity' => 'Common',
                'name' => 'Big Bertha',
                'artist' => 'Ausonia',
                'card' => 'flesh-and-blood-big-bertha-1',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'card-vault',
                    'identifier' => 'EVO177',
                    'language_code' => 'en',
                    'release' => 'bright-lights',
                    'illustration' => 'regular',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.cardvault.fabtcg.com/carddb/api/v1/card_id/big-bertha-1/',
                        'organization' => 'Legend Story Studios',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'flesh-and-blood-bright-lights-en-evo177-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Big Bertha']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'pitch' => ['status' => 'known', 'value' => 1],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Action']]],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '3']],
                            ],
                            'defense' => ['status' => 'known', 'value' => '3'],
                            'types' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => 'Mechanologist Action - Attack']],
                            ],
                            'power' => ['status' => 'known', 'value' => '6'],
                            'classes' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Mechanologist']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Boost']]],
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
                                                'text' => 'When this is banished from boosting, put a steam counter on a Hyper Driver you control.',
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
            'flesh-and-blood-bright-lights-en-evo178' => [
                'number' => 'EVO178',
                'rarity' => 'Common',
                'name' => 'Big Bertha',
                'artist' => 'Ausonia',
                'card' => 'flesh-and-blood-big-bertha-2',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'card-vault',
                    'identifier' => 'EVO178',
                    'language_code' => 'en',
                    'release' => 'bright-lights',
                    'illustration' => 'regular',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.cardvault.fabtcg.com/carddb/api/v1/card_id/big-bertha-2/',
                        'organization' => 'Legend Story Studios',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'flesh-and-blood-bright-lights-en-evo178-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Big Bertha']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'pitch' => ['status' => 'known', 'value' => 2],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Action']]],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '3']],
                            ],
                            'defense' => ['status' => 'known', 'value' => '3'],
                            'types' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => 'Mechanologist Action - Attack']],
                            ],
                            'power' => ['status' => 'known', 'value' => '5'],
                            'classes' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Mechanologist']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Boost']]],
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
                                                'text' => 'When this is banished from boosting, put a steam counter on a Hyper Driver you control.',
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
            'flesh-and-blood-bright-lights-en-evo179' => [
                'number' => 'EVO179',
                'rarity' => 'Common',
                'name' => 'Big Bertha',
                'artist' => 'Ausonia',
                'card' => 'flesh-and-blood-big-bertha-3',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'card-vault',
                    'identifier' => 'EVO179',
                    'language_code' => 'en',
                    'release' => 'bright-lights',
                    'illustration' => 'regular',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.cardvault.fabtcg.com/carddb/api/v1/card_id/big-bertha-3/',
                        'organization' => 'Legend Story Studios',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'flesh-and-blood-bright-lights-en-evo179-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Big Bertha']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'pitch' => ['status' => 'known', 'value' => 3],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Action']]],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '3']],
                            ],
                            'defense' => ['status' => 'known', 'value' => '3'],
                            'types' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => 'Mechanologist Action - Attack']],
                            ],
                            'power' => ['status' => 'known', 'value' => '4'],
                            'classes' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Mechanologist']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Boost']]],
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
                                                'text' => 'When this is banished from boosting, put a steam counter on a Hyper Driver you control.',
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
            'flesh-and-blood-bright-lights-en-evo153' => [
                'number' => 'EVO153',
                'rarity' => 'Rare',
                'name' => 'Big Shot',
                'artist' => 'Sandeep Karunakaran',
                'card' => 'flesh-and-blood-big-shot-1',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'card-vault',
                    'identifier' => 'EVO153',
                    'language_code' => 'en',
                    'release' => 'bright-lights',
                    'illustration' => 'regular',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.cardvault.fabtcg.com/carddb/api/v1/card_id/big-shot-1/',
                        'organization' => 'Legend Story Studios',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'flesh-and-blood-bright-lights-en-evo153-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Big Shot']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'pitch' => ['status' => 'known', 'value' => 1],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Action']]],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '3']],
                            ],
                            'defense' => ['status' => 'known', 'value' => '3'],
                            'types' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => 'Mechanologist Action - Attack']],
                            ],
                            'power' => ['status' => 'known', 'value' => '6'],
                            'classes' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Mechanologist']]],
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
                                                'text' => 'If you\'ve boosted 2 or more times this turn, this gets +2{p}.',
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
            'flesh-and-blood-bright-lights-en-evo084' => [
                'number' => 'EVO084',
                'rarity' => 'Common',
                'name' => 'Boom Grenade',
                'artist' => 'Sebastian Szmyd',
                'card' => 'flesh-and-blood-boom-grenade-1',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'card-vault',
                    'identifier' => 'EVO084',
                    'language_code' => 'en',
                    'release' => 'bright-lights',
                    'illustration' => 'regular',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.cardvault.fabtcg.com/carddb/api/v1/card_id/boom-grenade-1/',
                        'organization' => 'Legend Story Studios',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'flesh-and-blood-bright-lights-en-evo084-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Boom Grenade']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'pitch' => ['status' => 'known', 'value' => 1],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Action']]],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '0']],
                            ],
                            'types' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => 'Mechanologist Action - Item']],
                            ],
                            'classes' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Mechanologist']]],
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
                                                'text' => 'Crank (As this enters the arena, you may remove a steam counter from it. If you do, gain an action point.)',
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
                                                'text' => 'This enters the arena with a steam counter. At the start of your turn, destroy this unless you remove a steam counter from it.',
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
                                                'text' => 'When a Mechanologist attack action card you control hits a hero, destroy this and deal 4 damage to them.',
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
            'flesh-and-blood-bright-lights-en-evo085' => [
                'number' => 'EVO085',
                'rarity' => 'Common',
                'name' => 'Boom Grenade',
                'artist' => 'Sebastian Szmyd',
                'card' => 'flesh-and-blood-boom-grenade-2',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'card-vault',
                    'identifier' => 'EVO085',
                    'language_code' => 'en',
                    'release' => 'bright-lights',
                    'illustration' => 'regular',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.cardvault.fabtcg.com/carddb/api/v1/card_id/boom-grenade-2/',
                        'organization' => 'Legend Story Studios',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'flesh-and-blood-bright-lights-en-evo085-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Boom Grenade']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'pitch' => ['status' => 'known', 'value' => 2],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Action']]],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '0']],
                            ],
                            'types' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => 'Mechanologist Action - Item']],
                            ],
                            'classes' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Mechanologist']]],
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
                                                'text' => 'Crank (As this enters the arena, you may remove a steam counter from it. If you do, gain an action point.)',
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
                                                'text' => 'This enters the arena with a steam counter. At the start of your turn, destroy this unless you remove a steam counter from it.',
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
                                                'text' => 'When a Mechanologist attack action card you control hits a hero, destroy this and deal 3 damage to them.',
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
            'flesh-and-blood-bright-lights-en-evo154' => [
                'number' => 'EVO154',
                'rarity' => 'Rare',
                'name' => 'Burn Rubber',
                'artist' => 'Maerel Hibadita',
                'card' => 'flesh-and-blood-burn-rubber-1',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'card-vault',
                    'identifier' => 'EVO154',
                    'language_code' => 'en',
                    'release' => 'bright-lights',
                    'illustration' => 'regular',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.cardvault.fabtcg.com/carddb/api/v1/card_id/burn-rubber-1/',
                        'organization' => 'Legend Story Studios',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'flesh-and-blood-bright-lights-en-evo154-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Burn Rubber']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'pitch' => ['status' => 'known', 'value' => 1],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Action']]],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '3']],
                            ],
                            'defense' => ['status' => 'known', 'value' => '3'],
                            'types' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => 'Mechanologist Action - Attack']],
                            ],
                            'power' => ['status' => 'known', 'value' => '5'],
                            'classes' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Mechanologist']]],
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
                                                'text' => 'If you\'ve boosted 2 or more times this turn, this gets +2{p} and can\'t be defended by equipment.',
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
            'flesh-and-blood-bright-lights-en-evo117' => [
                'number' => 'EVO117',
                'rarity' => 'Rare',
                'name' => 'Cognition Field',
                'artist' => 'Rio Sabda',
                'card' => 'flesh-and-blood-cognition-field-1',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'card-vault',
                    'identifier' => 'EVO117',
                    'language_code' => 'en',
                    'release' => 'bright-lights',
                    'illustration' => 'regular',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.cardvault.fabtcg.com/carddb/api/v1/card_id/cognition-field-1/',
                        'organization' => 'Legend Story Studios',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'flesh-and-blood-bright-lights-en-evo117-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Cognition Field']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'pitch' => ['status' => 'known', 'value' => 1],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Block']]],
                            'defense' => ['status' => 'known', 'value' => '3'],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Mechanologist Block']]],
                            'classes' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Mechanologist']]],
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
                                                'text' => 'Galvanize - When this defends, you may destroy an item you control. If you do, this gets +2{d}.',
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
            'flesh-and-blood-bright-lights-en-evo118' => [
                'number' => 'EVO118',
                'rarity' => 'Rare',
                'name' => 'Cognition Field',
                'artist' => 'Rio Sabda',
                'card' => 'flesh-and-blood-cognition-field-2',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'card-vault',
                    'identifier' => 'EVO118',
                    'language_code' => 'en',
                    'release' => 'bright-lights',
                    'illustration' => 'regular',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.cardvault.fabtcg.com/carddb/api/v1/card_id/cognition-field-2/',
                        'organization' => 'Legend Story Studios',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'flesh-and-blood-bright-lights-en-evo118-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Cognition Field']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'pitch' => ['status' => 'known', 'value' => 2],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Block']]],
                            'defense' => ['status' => 'known', 'value' => '2'],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Mechanologist Block']]],
                            'classes' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Mechanologist']]],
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
                                                'text' => 'Galvanize - When this defends, you may destroy an item you control. If you do, this gets +2{d}.',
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
            'flesh-and-blood-bright-lights-en-evo016' => [
                'number' => 'EVO016',
                'rarity' => 'Common',
                'name' => 'Cogwerx Base Arms',
                'artist' => 'Elizaveta Alipatova',
                'card' => 'flesh-and-blood-cogwerx-base-arms',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'card-vault',
                    'identifier' => 'EVO016',
                    'language_code' => 'en',
                    'release' => 'bright-lights',
                    'illustration' => 'regular',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.cardvault.fabtcg.com/carddb/api/v1/card_id/cogwerx-base-arms/',
                        'organization' => 'Legend Story Studios',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'flesh-and-blood-bright-lights-en-evo016-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Cogwerx Base Arms']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Equipment']]],
                            'types' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => 'Mechanologist Equipment - Base Arms']],
                            ],
                            'classes' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Mechanologist']]],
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
                                            ['language_code' => 'en', 'text' => 'When this is equipped, put a steam counter on it.'],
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
                                                'text' => 'Once per Turn Instant — {r}, remove a steam counter from this: Your next Mechanologist attack this turn gets +1{p}. Activate this ability only if you\'ve boosted this turn.',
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
            'flesh-and-blood-bright-lights-en-evo017' => [
                'number' => 'EVO017',
                'rarity' => 'Common',
                'name' => 'Cogwerx Base Legs',
                'artist' => 'Irina Si',
                'card' => 'flesh-and-blood-cogwerx-base-legs',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'card-vault',
                    'identifier' => 'EVO017',
                    'language_code' => 'en',
                    'release' => 'bright-lights',
                    'illustration' => 'regular',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.cardvault.fabtcg.com/carddb/api/v1/card_id/cogwerx-base-legs/',
                        'organization' => 'Legend Story Studios',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'flesh-and-blood-bright-lights-en-evo017-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Cogwerx Base Legs']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Equipment']]],
                            'types' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => 'Mechanologist Equipment - Base Legs']],
                            ],
                            'classes' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Mechanologist']]],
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
                                            ['language_code' => 'en', 'text' => 'When this is equipped, put a steam counter on it.'],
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
                                                'text' => 'Once per Turn Instant — {r}, remove a steam counter from this: Gain 1 action point. Activate this ability only if you\'ve boosted this turn.',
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
            'flesh-and-blood-bright-lights-en-evo186' => [
                'number' => 'EVO186',
                'rarity' => 'Common',
                'name' => 'Data Link',
                'artist' => 'Samuel Perin',
                'card' => 'flesh-and-blood-data-link-1',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'card-vault',
                    'identifier' => 'EVO186',
                    'language_code' => 'en',
                    'release' => 'bright-lights',
                    'illustration' => 'regular',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.cardvault.fabtcg.com/carddb/api/v1/card_id/data-link-1/',
                        'organization' => 'Legend Story Studios',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'flesh-and-blood-bright-lights-en-evo186-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Data Link']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'pitch' => ['status' => 'known', 'value' => 1],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Action']]],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '0']],
                            ],
                            'defense' => ['status' => 'known', 'value' => '3'],
                            'types' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => 'Mechanologist Action - Attack']],
                            ],
                            'power' => ['status' => 'known', 'value' => '3'],
                            'classes' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Mechanologist']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Boost']]],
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
                                                'text' => 'When this hits, opt 1. (Look at the top card of your deck. You may put it on the bottom.)',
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
            'flesh-and-blood-bright-lights-en-evo187' => [
                'number' => 'EVO187',
                'rarity' => 'Common',
                'name' => 'Data Link',
                'artist' => 'Samuel Perin',
                'card' => 'flesh-and-blood-data-link-2',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'card-vault',
                    'identifier' => 'EVO187',
                    'language_code' => 'en',
                    'release' => 'bright-lights',
                    'illustration' => 'regular',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.cardvault.fabtcg.com/carddb/api/v1/card_id/data-link-2/',
                        'organization' => 'Legend Story Studios',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'flesh-and-blood-bright-lights-en-evo187-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Data Link']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'pitch' => ['status' => 'known', 'value' => 2],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Action']]],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '0']],
                            ],
                            'defense' => ['status' => 'known', 'value' => '3'],
                            'types' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => 'Mechanologist Action - Attack']],
                            ],
                            'power' => ['status' => 'known', 'value' => '2'],
                            'classes' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Mechanologist']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Boost']]],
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
                                                'text' => 'When this hits, opt 1. (Look at the top card of your deck. You may put it on the bottom.)',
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
        'parent' => ['flesh-and-blood', 'international', 'bright-lights', 'fr'],
        'definitions' => [
            'flesh-and-blood-adaptive-plating' => $sharedDefinitions['flesh-and-blood-adaptive-plating'],
            'flesh-and-blood-annihilator-engine-1' => $sharedDefinitions['flesh-and-blood-annihilator-engine-1'],
            'flesh-and-blood-autosave-script-3' => $sharedDefinitions['flesh-and-blood-autosave-script-3'],
            'flesh-and-blood-backup-protocol-blu-3' => $sharedDefinitions['flesh-and-blood-backup-protocol-blu-3'],
            'flesh-and-blood-backup-protocol-red-1' => $sharedDefinitions['flesh-and-blood-backup-protocol-red-1'],
            'flesh-and-blood-backup-protocol-yel-2' => $sharedDefinitions['flesh-and-blood-backup-protocol-yel-2'],
            'flesh-and-blood-big-bertha-1' => $sharedDefinitions['flesh-and-blood-big-bertha-1'],
            'flesh-and-blood-big-bertha-2' => $sharedDefinitions['flesh-and-blood-big-bertha-2'],
            'flesh-and-blood-big-bertha-3' => $sharedDefinitions['flesh-and-blood-big-bertha-3'],
            'flesh-and-blood-big-shot-1' => $sharedDefinitions['flesh-and-blood-big-shot-1'],
            'flesh-and-blood-boom-grenade-1' => $sharedDefinitions['flesh-and-blood-boom-grenade-1'],
            'flesh-and-blood-boom-grenade-2' => $sharedDefinitions['flesh-and-blood-boom-grenade-2'],
            'flesh-and-blood-bull-bar-1' => [
                'name' => 'Bull Bar',
                'fields' => [
                    'classes' => ['Mechanologist'],
                    'category' => 'Action',
                    'types' => ['Mechanologist Action - Attack'],
                    'pitch' => 1,
                    'cost' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '2']],
                    'power' => '5',
                    'defense' => '3',
                ],
                'abilities' => [
                    'text-1' => ['kind' => 'ability', 'reference_text' => 'Boost'],
                    'text-2' => ['kind' => 'ability', 'reference_text' => 'If you control a Hyper Driver, this gets overpower.'],
                ],
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://api.cardvault.fabtcg.com/carddb/api/v1/card_id/bull-bar-1/',
                        'organization' => 'Legend Story Studios',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
            ],
            'flesh-and-blood-bull-bar-2' => $sharedDefinitions['flesh-and-blood-bull-bar-2'],
            'flesh-and-blood-burn-rubber-1' => $sharedDefinitions['flesh-and-blood-burn-rubber-1'],
            'flesh-and-blood-cognition-field-1' => $sharedDefinitions['flesh-and-blood-cognition-field-1'],
            'flesh-and-blood-cognition-field-2' => $sharedDefinitions['flesh-and-blood-cognition-field-2'],
            'flesh-and-blood-cogwerx-base-arms' => $sharedDefinitions['flesh-and-blood-cogwerx-base-arms'],
            'flesh-and-blood-cogwerx-base-legs' => $sharedDefinitions['flesh-and-blood-cogwerx-base-legs'],
        ],
        'printings' => [
            'flesh-and-blood-bright-lights-fr-fr-evo013-rf' => [
                'number' => 'EVO013',
                'rarity' => 'Legendary',
                'name' => 'Blindage adaptatif',
                'artist' => 'Carlos Cruchaga',
                'card' => 'flesh-and-blood-adaptive-plating',
                'group' => 'evo-adaptive-plating',
                'traits' => ['finish' => 'Rainbow Foil'],
                'source_identity' => [
                    'provider' => 'card-vault',
                    'identifier' => 'FR_EVO013-RF',
                    'language_code' => 'fr',
                    'release' => 'bright-lights',
                    'illustration' => 'regular',
                    'finish' => 'rainbow-foil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.cardvault.fabtcg.com/carddb/api/v1/card_id/adaptive-plating/',
                        'organization' => 'Legend Story Studios',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'flesh-and-blood-bright-lights-fr-fr-evo013-rf-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Blindage adaptatif']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Équipement']]],
                            'defense' => ['status' => 'known', 'value' => '1'],
                            'types' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Mécanologue Équipement']],
                            ],
                            'classes' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Mécanologue']]],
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
                                                'text' => 'Modulaire (Cette carte peut être équipée à n’importe quelle zone d’équipement. Elle a le sous-type de la zone à laquelle elle est équipée.)',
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
                                                'text' => 'Action — 0 : équipez cette carte à une autre zone d’équipement.',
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
                                                'text' => 'Galvaniser - Quand cette carte défend, vous pouvez détruire un objet que vous contrôlez. Si vous le faites, cette carte gagne +2{d} jusqu’à la fin du tour.',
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
                                                'text' => 'Armure cassante (Quand la chaîne de combat se termine, si vous avez défendu avec cette carte, détruisez-la.)',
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
            'flesh-and-blood-bright-lights-fr-fr-evo054' => [
                'number' => 'EVO054',
                'rarity' => 'Majestic',
                'name' => 'Moteur d’annihilation',
                'artist' => 'Isuardi Therianto',
                'card' => 'flesh-and-blood-annihilator-engine-1',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'card-vault',
                    'identifier' => 'FR_EVO054',
                    'language_code' => 'fr',
                    'release' => 'bright-lights',
                    'illustration' => 'regular',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.cardvault.fabtcg.com/carddb/api/v1/card_id/annihilator-engine-1/',
                        'organization' => 'Legend Story Studios',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'flesh-and-blood-bright-lights-fr-fr-evo054-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Moteur d’annihilation']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'pitch' => ['status' => 'known', 'value' => 1],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Action']]],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '6']],
                            ],
                            'defense' => ['status' => 'known', 'value' => '3'],
                            'types' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Mécanologue Action - Attaque']],
                            ],
                            'power' => ['status' => 'known', 'value' => '6'],
                            'classes' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Mécanologue']]],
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
                                                'text' => 'Si vous avez au moins 1 Évo équipée, cette carte gagne « Quand cette carte touche un héros, détruisez toutes les cartes qui défendent cette carte »,',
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
                                            ['language_code' => 'fr', 'text' => 'au moins 2, elle coûte {r}{r}{r} de moins à jouer,'],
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
                                        'value' => [['language_code' => 'fr', 'text' => 'au moins 3, elle gagne maîtrise,']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'fr', 'text' => 'au moins 4, elle gagne +3{p}.']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'flesh-and-blood-bright-lights-fr-fr-evo098' => [
                'number' => 'EVO098',
                'rarity' => 'Common',
                'name' => 'Script de sauvegarde automatique',
                'artist' => 'Mariusz Gandzel',
                'card' => 'flesh-and-blood-autosave-script-3',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'card-vault',
                    'identifier' => 'FR_EVO098',
                    'language_code' => 'fr',
                    'release' => 'bright-lights',
                    'illustration' => 'regular',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.cardvault.fabtcg.com/carddb/api/v1/card_id/autosave-script-3/',
                        'organization' => 'Legend Story Studios',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'flesh-and-blood-bright-lights-fr-fr-evo098-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Script de sauvegarde automatique']],
                            ],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'pitch' => ['status' => 'known', 'value' => 3],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Action']]],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '0']],
                            ],
                            'types' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Mécanologue Action - Objet']],
                            ],
                            'classes' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Mécanologue']]],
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
                                                'text' => 'Démarrer (Au moment où cette carte entre dans l’arène, vous pouvez lui retirer un marqueur Vapeur. Si vous le faites, gagnez un point d’action.)',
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
                                                'text' => 'Cette carte entre dans l’arène avec un marqueur Vapeur. Au début de votre tour, détruisez cette carte à moins que vous ne lui retiriez un marqueur Vapeur.',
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
                                                'text' => 'Vos cartes action d’attaque Mécanologue gagnent « Quand cette carte touche, mettez-la au-dessous du deck de son propriétaire ».',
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
            'flesh-and-blood-bright-lights-fr-fr-evo083' => [
                'number' => 'EVO083',
                'rarity' => 'Common',
                'name' => 'Protocole de sauvegarde : BLE',
                'artist' => 'Rachel Alderson',
                'card' => 'flesh-and-blood-backup-protocol-blu-3',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'card-vault',
                    'identifier' => 'FR_EVO083',
                    'language_code' => 'fr',
                    'release' => 'bright-lights',
                    'illustration' => 'regular',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.cardvault.fabtcg.com/carddb/api/v1/card_id/backup-protocol-blu-3/',
                        'organization' => 'Legend Story Studios',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'flesh-and-blood-bright-lights-fr-fr-evo083-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Protocole de sauvegarde : BLE']],
                            ],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'pitch' => ['status' => 'known', 'value' => 3],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Action']]],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '0']],
                            ],
                            'types' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Mécanologue Action - Objet']],
                            ],
                            'classes' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Mécanologue']]],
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
                                                'text' => 'Démarrer (Au moment où cette carte entre dans l’arène, vous pouvez lui retirer un marqueur Vapeur. Si vous le faites, gagnez un point d’action.)',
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
                                                'text' => 'Cette carte entre dans l’arène avec un marqueur Vapeur. Au début de votre tour, détruisez cette carte à moins que vous ne lui retiriez un marqueur Vapeur.',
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
                                                'text' => 'Instantané — {r}{r}, détruisez cette carte : renvoyez une carte action d’attaque Mécanologue bleue depuis votre cimetière dans votre main.',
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
            'flesh-and-blood-bright-lights-fr-fr-evo081' => [
                'number' => 'EVO081',
                'rarity' => 'Common',
                'name' => 'Protocole de sauvegarde : ROU',
                'artist' => 'Rachel Alderson',
                'card' => 'flesh-and-blood-backup-protocol-red-1',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'card-vault',
                    'identifier' => 'FR_EVO081',
                    'language_code' => 'fr',
                    'release' => 'bright-lights',
                    'illustration' => 'regular',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.cardvault.fabtcg.com/carddb/api/v1/card_id/backup-protocol-red-1/',
                        'organization' => 'Legend Story Studios',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'flesh-and-blood-bright-lights-fr-fr-evo081-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Protocole de sauvegarde : ROU']],
                            ],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'pitch' => ['status' => 'known', 'value' => 1],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Action']]],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '0']],
                            ],
                            'types' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Mécanologue Action - Objet']],
                            ],
                            'classes' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Mécanologue']]],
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
                                                'text' => 'Démarrer (Au moment où cette carte entre dans l’arène, vous pouvez lui retirer un marqueur Vapeur. Si vous le faites, gagnez un point d’action.)',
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
                                                'text' => 'Cette carte entre dans l’arène avec un marqueur Vapeur. Au début de votre tour, détruisez cette carte à moins que vous ne lui retiriez un marqueur Vapeur.',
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
                                                'text' => 'Instantané — {r}{r}, détruisez cette carte : renvoyez une carte action d’attaque Mécanologue rouge depuis votre cimetière dans votre main.',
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
            'flesh-and-blood-bright-lights-fr-fr-evo082' => [
                'number' => 'EVO082',
                'rarity' => 'Common',
                'name' => 'Protocole de sauvegarde : JAU',
                'artist' => 'Rachel Alderson',
                'card' => 'flesh-and-blood-backup-protocol-yel-2',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'card-vault',
                    'identifier' => 'FR_EVO082',
                    'language_code' => 'fr',
                    'release' => 'bright-lights',
                    'illustration' => 'regular',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.cardvault.fabtcg.com/carddb/api/v1/card_id/backup-protocol-yel-2/',
                        'organization' => 'Legend Story Studios',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'flesh-and-blood-bright-lights-fr-fr-evo082-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Protocole de sauvegarde : JAU']],
                            ],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'pitch' => ['status' => 'known', 'value' => 2],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Action']]],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '0']],
                            ],
                            'types' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Mécanologue Action - Objet']],
                            ],
                            'classes' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Mécanologue']]],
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
                                                'text' => 'Démarrer (Au moment où cette carte entre dans l’arène, vous pouvez lui retirer un marqueur Vapeur. Si vous le faites, gagnez un point d’action.)',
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
                                                'text' => 'Cette carte entre dans l’arène avec un marqueur Vapeur. Au début de votre tour, détruisez cette carte à moins que vous ne lui retiriez un marqueur Vapeur.',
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
                                                'text' => 'Instantané — {r}{r}, détruisez cette carte : renvoyez une carte action d’attaque Mécanologue jaune depuis votre cimetière dans votre main.',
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
            'flesh-and-blood-bright-lights-fr-fr-evo177' => [
                'number' => 'EVO177',
                'rarity' => 'Common',
                'name' => 'Grosse Bertha',
                'artist' => 'Ausonia',
                'card' => 'flesh-and-blood-big-bertha-1',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'card-vault',
                    'identifier' => 'FR_EVO177',
                    'language_code' => 'fr',
                    'release' => 'bright-lights',
                    'illustration' => 'regular',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.cardvault.fabtcg.com/carddb/api/v1/card_id/big-bertha-1/',
                        'organization' => 'Legend Story Studios',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'flesh-and-blood-bright-lights-fr-fr-evo177-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Grosse Bertha']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'pitch' => ['status' => 'known', 'value' => 1],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Action']]],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '3']],
                            ],
                            'defense' => ['status' => 'known', 'value' => '3'],
                            'types' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Mécanologue Action - Attaque']],
                            ],
                            'power' => ['status' => 'known', 'value' => '6'],
                            'classes' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Mécanologue']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Boostez']]],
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
                                                'text' => 'Quand cette carte est bannie en boostant, mettez un marqueur Vapeur sur un Hyper pilote que vous contrôlez.',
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
            'flesh-and-blood-bright-lights-fr-fr-evo178' => [
                'number' => 'EVO178',
                'rarity' => 'Common',
                'name' => 'Grosse Bertha',
                'artist' => 'Ausonia',
                'card' => 'flesh-and-blood-big-bertha-2',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'card-vault',
                    'identifier' => 'FR_EVO178',
                    'language_code' => 'fr',
                    'release' => 'bright-lights',
                    'illustration' => 'regular',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.cardvault.fabtcg.com/carddb/api/v1/card_id/big-bertha-2/',
                        'organization' => 'Legend Story Studios',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'flesh-and-blood-bright-lights-fr-fr-evo178-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Grosse Bertha']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'pitch' => ['status' => 'known', 'value' => 2],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Action']]],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '3']],
                            ],
                            'defense' => ['status' => 'known', 'value' => '3'],
                            'types' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Mécanologue Action - Attaque']],
                            ],
                            'power' => ['status' => 'known', 'value' => '5'],
                            'classes' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Mécanologue']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Boostez']]],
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
                                                'text' => 'Quand cette carte est bannie en boostant, mettez un marqueur Vapeur sur un Hyper pilote que vous contrôlez.',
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
            'flesh-and-blood-bright-lights-fr-fr-evo179' => [
                'number' => 'EVO179',
                'rarity' => 'Common',
                'name' => 'Grosse Bertha',
                'artist' => 'Ausonia',
                'card' => 'flesh-and-blood-big-bertha-3',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'card-vault',
                    'identifier' => 'FR_EVO179',
                    'language_code' => 'fr',
                    'release' => 'bright-lights',
                    'illustration' => 'regular',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.cardvault.fabtcg.com/carddb/api/v1/card_id/big-bertha-3/',
                        'organization' => 'Legend Story Studios',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'flesh-and-blood-bright-lights-fr-fr-evo179-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Grosse Bertha']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'pitch' => ['status' => 'known', 'value' => 3],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Action']]],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '3']],
                            ],
                            'defense' => ['status' => 'known', 'value' => '3'],
                            'types' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Mécanologue Action - Attaque']],
                            ],
                            'power' => ['status' => 'known', 'value' => '4'],
                            'classes' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Mécanologue']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Boostez']]],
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
                                                'text' => 'Quand cette carte est bannie en boostant, mettez un marqueur Vapeur sur un Hyper pilote que vous contrôlez.',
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
            'flesh-and-blood-bright-lights-fr-fr-evo153' => [
                'number' => 'EVO153',
                'rarity' => 'Rare',
                'name' => 'Gros bonnet',
                'artist' => 'Sandeep Karunakaran',
                'card' => 'flesh-and-blood-big-shot-1',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'card-vault',
                    'identifier' => 'FR_EVO153',
                    'language_code' => 'fr',
                    'release' => 'bright-lights',
                    'illustration' => 'regular',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.cardvault.fabtcg.com/carddb/api/v1/card_id/big-shot-1/',
                        'organization' => 'Legend Story Studios',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'flesh-and-blood-bright-lights-fr-fr-evo153-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Gros bonnet']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'fr',
                                        'text' => '_« Ici, on est dans une méritocratie, et j’ai tout le mérite dont j’ai besoin ici. » - Rex Grosflingue_',
                                    ],
                                ],
                            ],
                            'pitch' => ['status' => 'known', 'value' => 1],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Action']]],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '3']],
                            ],
                            'defense' => ['status' => 'known', 'value' => '3'],
                            'types' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Mécanologue Action - Attaque']],
                            ],
                            'power' => ['status' => 'known', 'value' => '6'],
                            'classes' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Mécanologue']]],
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
                                                'text' => 'Si vous avez boosté au moins 2 fois ce tour-ci, cette carte gagne +2{p}.',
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
            'flesh-and-blood-bright-lights-fr-fr-evo084' => [
                'number' => 'EVO084',
                'rarity' => 'Common',
                'name' => 'Grenade boom',
                'artist' => 'Sebastian Szmyd',
                'card' => 'flesh-and-blood-boom-grenade-1',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'card-vault',
                    'identifier' => 'FR_EVO084',
                    'language_code' => 'fr',
                    'release' => 'bright-lights',
                    'illustration' => 'regular',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.cardvault.fabtcg.com/carddb/api/v1/card_id/boom-grenade-1/',
                        'organization' => 'Legend Story Studios',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'flesh-and-blood-bright-lights-fr-fr-evo084-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Grenade boom']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'pitch' => ['status' => 'known', 'value' => 1],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Action']]],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '0']],
                            ],
                            'types' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Mécanologue Action - Objet']],
                            ],
                            'classes' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Mécanologue']]],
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
                                                'text' => 'Démarrer (Au moment où cette carte entre dans l’arène, vous pouvez lui retirer un marqueur Vapeur. Si vous le faites, gagnez un point d’action.)',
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
                                                'text' => 'Cette carte entre dans l’arène avec un marqueur Vapeur. Au début de votre tour, détruisez cette carte à moins que vous ne lui retiriez un marqueur Vapeur.',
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
                                                'text' => 'Quand une carte action d’attaque Mécanologue que vous contrôlez touche un héros, détruisez cette carte et infligez-lui 4 dégâts.',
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
            'flesh-and-blood-bright-lights-fr-fr-evo085' => [
                'number' => 'EVO085',
                'rarity' => 'Common',
                'name' => 'Grenade boom',
                'artist' => 'Sebastian Szmyd',
                'card' => 'flesh-and-blood-boom-grenade-2',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'card-vault',
                    'identifier' => 'FR_EVO085',
                    'language_code' => 'fr',
                    'release' => 'bright-lights',
                    'illustration' => 'regular',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.cardvault.fabtcg.com/carddb/api/v1/card_id/boom-grenade-2/',
                        'organization' => 'Legend Story Studios',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'flesh-and-blood-bright-lights-fr-fr-evo085-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Grenade boom']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'pitch' => ['status' => 'known', 'value' => 2],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Action']]],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '0']],
                            ],
                            'types' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Mécanologue Action - Objet']],
                            ],
                            'classes' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Mécanologue']]],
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
                                                'text' => 'Démarrer (Au moment où cette carte entre dans l’arène, vous pouvez lui retirer un marqueur Vapeur. Si vous le faites, gagnez un point d’action.)',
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
                                                'text' => 'Cette carte entre dans l’arène avec un marqueur Vapeur. Au début de votre tour, détruisez cette carte à moins que vous ne lui retiriez un marqueur Vapeur.',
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
                                                'text' => 'Quand une carte action d’attaque Mécanologue que vous contrôlez touche un héros, détruisez cette carte et infligez-lui 3 dégâts.',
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
            'flesh-and-blood-bright-lights-fr-fr-evo147' => [
                'number' => 'EVO147',
                'rarity' => 'Rare',
                'name' => 'Pare-buffle',
                'artist' => 'Faizal Fikri',
                'card' => 'flesh-and-blood-bull-bar-1',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'card-vault',
                    'identifier' => 'FR_EVO147',
                    'language_code' => 'fr',
                    'release' => 'bright-lights',
                    'illustration' => 'regular',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.cardvault.fabtcg.com/carddb/api/v1/card_id/bull-bar-1/',
                        'organization' => 'Legend Story Studios',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'flesh-and-blood-bright-lights-fr-fr-evo147-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Pare-buffle']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'pitch' => ['status' => 'known', 'value' => 1],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Action']]],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '2']],
                            ],
                            'defense' => ['status' => 'known', 'value' => '3'],
                            'types' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Mécanologue Action - Attaque']],
                            ],
                            'power' => ['status' => 'known', 'value' => '5'],
                            'classes' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Mécanologue']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Boostez']]],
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
                                                'text' => 'Si vous contrôlez un Hyper pilote, cette carte gagne maîtrise (Cette carte ne peut pas être défendue par plus d’une carte d’action.)',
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
            'flesh-and-blood-bright-lights-fr-fr-evo148' => [
                'number' => 'EVO148',
                'rarity' => 'Rare',
                'name' => 'Pare-buffle',
                'artist' => 'Faizal Fikri',
                'card' => 'flesh-and-blood-bull-bar-2',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'card-vault',
                    'identifier' => 'FR_EVO148',
                    'language_code' => 'fr',
                    'release' => 'bright-lights',
                    'illustration' => 'regular',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.cardvault.fabtcg.com/carddb/api/v1/card_id/bull-bar-2/',
                        'organization' => 'Legend Story Studios',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'flesh-and-blood-bright-lights-fr-fr-evo148-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Pare-buffle']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'pitch' => ['status' => 'known', 'value' => 2],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Action']]],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '2']],
                            ],
                            'defense' => ['status' => 'known', 'value' => '3'],
                            'types' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Mécanologue Action - Attaque']],
                            ],
                            'power' => ['status' => 'known', 'value' => '4'],
                            'classes' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Mécanologue']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Boostez']]],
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
                                                'text' => 'Si vous contrôlez un Hyper pilote, cette carte gagne maîtrise (Cette carte ne peut pas être défendue par plus d’une carte d’action.)',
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
            'flesh-and-blood-bright-lights-fr-fr-evo154' => [
                'number' => 'EVO154',
                'rarity' => 'Rare',
                'name' => 'Dévorer l’asphalte',
                'artist' => 'Maerel Hibadita',
                'card' => 'flesh-and-blood-burn-rubber-1',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'card-vault',
                    'identifier' => 'FR_EVO154',
                    'language_code' => 'fr',
                    'release' => 'bright-lights',
                    'illustration' => 'regular',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.cardvault.fabtcg.com/carddb/api/v1/card_id/burn-rubber-1/',
                        'organization' => 'Legend Story Studios',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'flesh-and-blood-bright-lights-fr-fr-evo154-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Dévorer l’asphalte']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'pitch' => ['status' => 'known', 'value' => 1],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Action']]],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '3']],
                            ],
                            'defense' => ['status' => 'known', 'value' => '3'],
                            'types' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Mécanologue Action - Attaque']],
                            ],
                            'power' => ['status' => 'known', 'value' => '5'],
                            'classes' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Mécanologue']]],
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
                                                'text' => 'Si vous avez boosté au moins 2 fois ce tour-ci, cette carte gagne +2{p} et ne peut pas être défendue par des équipements.',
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
            'flesh-and-blood-bright-lights-fr-fr-evo117' => [
                'number' => 'EVO117',
                'rarity' => 'Rare',
                'name' => 'Champ de cognition',
                'artist' => 'Rio Sabda',
                'card' => 'flesh-and-blood-cognition-field-1',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'card-vault',
                    'identifier' => 'FR_EVO117',
                    'language_code' => 'fr',
                    'release' => 'bright-lights',
                    'illustration' => 'regular',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.cardvault.fabtcg.com/carddb/api/v1/card_id/cognition-field-1/',
                        'organization' => 'Legend Story Studios',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'flesh-and-blood-bright-lights-fr-fr-evo117-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Champ de cognition']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'fr',
                                        'text' => '_« Repliez-vous et fortifiez vos positions... Argousins en marche ! » - Huxley, surveillant de l’Assemblée de Fer_',
                                    ],
                                ],
                            ],
                            'pitch' => ['status' => 'known', 'value' => 1],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Blocage']]],
                            'defense' => ['status' => 'known', 'value' => '3'],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Mécanologue Blocage']]],
                            'classes' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Mécanologue']]],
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
                                                'text' => 'Galvaniser - Quand cette carte défend, vous pouvez détruire un objet que vous contrôlez. Si vous le faites, cette carte gagne +2{d}.',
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
            'flesh-and-blood-bright-lights-fr-fr-evo118' => [
                'number' => 'EVO118',
                'rarity' => 'Rare',
                'name' => 'Champ de cognition',
                'artist' => 'Rio Sabda',
                'card' => 'flesh-and-blood-cognition-field-2',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'card-vault',
                    'identifier' => 'FR_EVO118',
                    'language_code' => 'fr',
                    'release' => 'bright-lights',
                    'illustration' => 'regular',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.cardvault.fabtcg.com/carddb/api/v1/card_id/cognition-field-2/',
                        'organization' => 'Legend Story Studios',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'flesh-and-blood-bright-lights-fr-fr-evo118-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Champ de cognition']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'fr',
                                        'text' => '_« Repliez-vous et fortifiez vos positions... Argousins en marche ! » - Huxley, surveillant de l’Assemblée de Fer_',
                                    ],
                                ],
                            ],
                            'pitch' => ['status' => 'known', 'value' => 2],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Blocage']]],
                            'defense' => ['status' => 'known', 'value' => '2'],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Mécanologue Blocage']]],
                            'classes' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Mécanologue']]],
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
                                                'text' => 'Galvaniser - Quand cette carte défend, vous pouvez détruire un objet que vous contrôlez. Si vous le faites, cette carte gagne +2{d}.',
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
            'flesh-and-blood-bright-lights-fr-fr-evo016' => [
                'number' => 'EVO016',
                'rarity' => 'Common',
                'name' => 'Bras de base Cogwerx',
                'artist' => 'Elizaveta Alipatova',
                'card' => 'flesh-and-blood-cogwerx-base-arms',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'card-vault',
                    'identifier' => 'FR_EVO016',
                    'language_code' => 'fr',
                    'release' => 'bright-lights',
                    'illustration' => 'regular',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.cardvault.fabtcg.com/carddb/api/v1/card_id/cogwerx-base-arms/',
                        'organization' => 'Legend Story Studios',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'flesh-and-blood-bright-lights-fr-fr-evo016-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Bras de base Cogwerx']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Équipement']]],
                            'types' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Mécanologue Équipement - Bras de base']],
                            ],
                            'classes' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Mécanologue']]],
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
                                                'text' => 'Quand cette carte est équipée, mettez un marqueur Vapeur sur elle.',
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
                                                'text' => 'Instantané une fois par tour —{r}, retirez un marqueur Vapeur de cette carte : votre prochaine attaque Mécanologue ce tour-ci gagne +1{p}. N’activez cette capacité que si vous avez boosté ce tour-ci.',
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
            'flesh-and-blood-bright-lights-fr-fr-evo017' => [
                'number' => 'EVO017',
                'rarity' => 'Common',
                'name' => 'Jambes de base Cogwerx',
                'artist' => 'Irina Si',
                'card' => 'flesh-and-blood-cogwerx-base-legs',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'card-vault',
                    'identifier' => 'FR_EVO017',
                    'language_code' => 'fr',
                    'release' => 'bright-lights',
                    'illustration' => 'regular',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.cardvault.fabtcg.com/carddb/api/v1/card_id/cogwerx-base-legs/',
                        'organization' => 'Legend Story Studios',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'flesh-and-blood-bright-lights-fr-fr-evo017-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Jambes de base Cogwerx']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Équipement']]],
                            'types' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Mécanologue Équipement - Jambes de base']],
                            ],
                            'classes' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Mécanologue']]],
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
                                                'text' => 'Quand cette carte est équipée, mettez un marqueur Vapeur sur elle.',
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
                                                'text' => 'Instantané une fois par tour —{r}, retirez un marqueur Vapeur de cette carte : gagnez 1 point d’action. N’activez cette capacité que si vous avez boosté ce tour-ci.',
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
            'flesh-and-blood-bright-lights-fr-fr-evo013-cf' => [
                'number' => 'EVO013',
                'rarity' => 'Legendary',
                'name' => 'Blindage adaptatif',
                'artist' => 'Carlos Cruchaga',
                'card' => 'flesh-and-blood-adaptive-plating',
                'group' => 'evo-adaptive-plating',
                'traits' => ['finish' => 'Cold Foil'],
                'source_identity' => [
                    'provider' => 'card-vault',
                    'identifier' => 'FR_EVO013-CF',
                    'language_code' => 'fr',
                    'release' => 'bright-lights',
                    'illustration' => 'regular',
                    'finish' => 'cold-foil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.cardvault.fabtcg.com/carddb/api/v1/card_id/adaptive-plating/',
                        'organization' => 'Legend Story Studios',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'flesh-and-blood-bright-lights-fr-fr-evo013-cf-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Blindage adaptatif']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Équipement']]],
                            'defense' => ['status' => 'known', 'value' => '1'],
                            'types' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Mécanologue Équipement']],
                            ],
                            'classes' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Mécanologue']]],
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
                                                'text' => 'Modulaire (Cette carte peut être équipée à n’importe quelle zone d’équipement. Elle a le sous-type de la zone à laquelle elle est équipée.)',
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
                                                'text' => 'Action — 0 : équipez cette carte à une autre zone d’équipement.',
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
                                                'text' => 'Galvaniser - Quand cette carte défend, vous pouvez détruire un objet que vous contrôlez. Si vous le faites, cette carte gagne +2{d} jusqu’à la fin du tour.',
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
                                                'text' => 'Armure cassante (Quand la chaîne de combat se termine, si vous avez défendu avec cette carte, détruisez-la.)',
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
        'parent' => ['flesh-and-blood', 'international', 'bright-lights', 'de'],
        'definitions' => [
            'flesh-and-blood-autosave-script-3' => $sharedDefinitions['flesh-and-blood-autosave-script-3'],
            'flesh-and-blood-boom-grenade-3' => [
                'name' => 'Boom Grenade',
                'fields' => [
                    'classes' => ['Mechanologist'],
                    'category' => 'Action',
                    'types' => ['Mechanologist Action - Item'],
                    'pitch' => 3,
                    'cost' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '0']],
                ],
                'abilities' => [
                    'text-1' => ['kind' => 'ability', 'reference_text' => 'Crank'],
                    'text-2' => [
                        'kind' => 'ability',
                        'reference_text' => 'This enters the arena with a steam counter. At the start of your turn, destroy this unless you remove a steam counter from it.',
                    ],
                    'text-3' => [
                        'kind' => 'ability',
                        'reference_text' => 'When a Mechanologist attack action card you control hits a hero, destroy this and deal 2 damage to them.',
                    ],
                ],
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://api.cardvault.fabtcg.com/carddb/api/v1/card_id/boom-grenade-3/',
                        'organization' => 'Legend Story Studios',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
            ],
            'flesh-and-blood-bull-bar-2' => $sharedDefinitions['flesh-and-blood-bull-bar-2'],
        ],
        'printings' => [
            'flesh-and-blood-bright-lights-de-de-evo098' => [
                'number' => 'EVO098',
                'rarity' => 'Common',
                'name' => 'Sicherungsautomatik-Skript',
                'artist' => 'Mariusz Gandzel',
                'card' => 'flesh-and-blood-autosave-script-3',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'card-vault',
                    'identifier' => 'DE_EVO098',
                    'language_code' => 'de',
                    'release' => 'bright-lights',
                    'illustration' => 'regular',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.cardvault.fabtcg.com/carddb/api/v1/card_id/autosave-script-3/',
                        'organization' => 'Legend Story Studios',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'flesh-and-blood-bright-lights-de-de-evo098-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'de', 'text' => 'Sicherungsautomatik-Skript']],
                            ],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'pitch' => ['status' => 'known', 'value' => 3],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'de', 'text' => 'Aktion']]],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '0']],
                            ],
                            'types' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'de', 'text' => 'Mechanologist Aktion - Gegenstand']],
                            ],
                            'classes' => ['status' => 'known', 'value' => [['language_code' => 'de', 'text' => 'Mechanologist']]],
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
                                                'text' => 'Ankurbeln (Sowie dies in die Arena kommt, darfst du eine Dampf-Marke davon entfernen. Falls du dies tust, erhältst du einen Aktionspunkt.)',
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
                                                'text' => 'Dies kommt mit einer Dampf-Marke in die Arena. Zu Beginn deines Zuges zerstöre dies, es sei denn, du entfernst eine Dampf-Marke davon.',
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
                                                'text' => 'Deine Mechanologist-Angriff-Aktionskarten erhalten „Wenn dies trifft, lege es unter das Deck seines Besitzers.“',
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
            'flesh-and-blood-bright-lights-de-de-evo086' => [
                'number' => 'EVO086',
                'rarity' => 'Common',
                'name' => 'Bummgranate',
                'artist' => 'Sebastian Szmyd',
                'card' => 'flesh-and-blood-boom-grenade-3',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'card-vault',
                    'identifier' => 'DE_EVO086',
                    'language_code' => 'de',
                    'release' => 'bright-lights',
                    'illustration' => 'regular',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.cardvault.fabtcg.com/carddb/api/v1/card_id/boom-grenade-3/',
                        'organization' => 'Legend Story Studios',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'flesh-and-blood-bright-lights-de-de-evo086-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'de', 'text' => 'Bummgranate']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'pitch' => ['status' => 'known', 'value' => 3],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'de', 'text' => 'Aktion']]],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '0']],
                            ],
                            'types' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'de', 'text' => 'Mechanologist Aktion - Gegenstand']],
                            ],
                            'classes' => ['status' => 'known', 'value' => [['language_code' => 'de', 'text' => 'Mechanologist']]],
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
                                                'text' => 'Ankurbeln (Sowie dies in die Arena kommt, darfst du eine Dampf-Marke davon entfernen. Falls du dies tust, erhältst du einen Aktionspunkt.)',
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
                                                'text' => 'Dies kommt mit einer Dampf-Marke in die Arena. Zu Beginn deines Zuges zerstöre dies, es sei denn, du entfernst eine Dampf-Marke davon.',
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
                                                'text' => 'Wenn eine Mechanologist-Angriff-Aktionskarte, die du kontrollierst, einen Helden trifft, zerstöre dies und füge dem Helden 2 Schaden zu.',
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
            'flesh-and-blood-bright-lights-de-de-evo148' => [
                'number' => 'EVO148',
                'rarity' => 'Rare',
                'name' => 'Kuhfänger',
                'artist' => 'Faizal Fikri',
                'card' => 'flesh-and-blood-bull-bar-2',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'card-vault',
                    'identifier' => 'DE_EVO148',
                    'language_code' => 'de',
                    'release' => 'bright-lights',
                    'illustration' => 'regular',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.cardvault.fabtcg.com/carddb/api/v1/card_id/bull-bar-2/',
                        'organization' => 'Legend Story Studios',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'flesh-and-blood-bright-lights-de-de-evo148-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'de', 'text' => 'Kuhfänger']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'pitch' => ['status' => 'known', 'value' => 2],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'de', 'text' => 'Aktion']]],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '2']],
                            ],
                            'defense' => ['status' => 'known', 'value' => '3'],
                            'types' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'de', 'text' => 'Mechanologist Aktion - Angriff']],
                            ],
                            'power' => ['status' => 'known', 'value' => '4'],
                            'classes' => ['status' => 'known', 'value' => [['language_code' => 'de', 'text' => 'Mechanologist']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => ['status' => 'known', 'value' => [['language_code' => 'de', 'text' => 'Boost']]],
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
                                                'text' => 'Falls du einen Hyper-Antrieb kontrollierst, erhält dies Überwältigen. (Hiergegen kann mit max. 1 Aktionskarte verteidigt werden.)',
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
        'parent' => ['flesh-and-blood', 'international', 'bright-lights', 'it'],
        'definitions' => [
            'flesh-and-blood-backup-protocol-blu-3' => $sharedDefinitions['flesh-and-blood-backup-protocol-blu-3'],
            'flesh-and-blood-big-bertha-2' => $sharedDefinitions['flesh-and-blood-big-bertha-2'],
            'flesh-and-blood-burn-rubber-1' => $sharedDefinitions['flesh-and-blood-burn-rubber-1'],
        ],
        'printings' => [
            'flesh-and-blood-bright-lights-it-it-evo083' => [
                'number' => 'EVO083',
                'rarity' => 'Common',
                'name' => 'Protocollo di Backup: BLU',
                'artist' => 'Rachel Alderson',
                'card' => 'flesh-and-blood-backup-protocol-blu-3',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'card-vault',
                    'identifier' => 'IT_EVO083',
                    'language_code' => 'it',
                    'release' => 'bright-lights',
                    'illustration' => 'regular',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.cardvault.fabtcg.com/carddb/api/v1/card_id/backup-protocol-blu-3/',
                        'organization' => 'Legend Story Studios',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'flesh-and-blood-bright-lights-it-it-evo083-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'it', 'text' => 'Protocollo di Backup: BLU']],
                            ],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'pitch' => ['status' => 'known', 'value' => 3],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'it', 'text' => 'Azione']]],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '0']],
                            ],
                            'types' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'it', 'text' => 'Azione Meccanologo - Oggetto']],
                            ],
                            'classes' => ['status' => 'known', 'value' => [['language_code' => 'it', 'text' => 'Meccanologo']]],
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
                                                'text' => 'Avviamento (Mentre entra nell\'arena, puoi rimuovere uno dei suoi segnalini vapore. Se lo fai, ottieni un punto azione.)',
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
                                                'language_code' => 'it',
                                                'text' => 'Questa carta entra nell\'arena con un segnalino vapore. All\'inizio del tuo turno, distruggi questa carta a meno che tu non rimuova uno dei suoi segnalini vapore.',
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
                                                'language_code' => 'it',
                                                'text' => 'Istantaneo — {r}{r}, distruggi questa carta: Riprendi in mano una carta azione di attacco Meccanologo blu dal tuo cimitero.',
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
            'flesh-and-blood-bright-lights-it-it-evo178' => [
                'number' => 'EVO178',
                'rarity' => 'Common',
                'name' => 'Grande Berta',
                'artist' => 'Ausonia',
                'card' => 'flesh-and-blood-big-bertha-2',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'card-vault',
                    'identifier' => 'IT_EVO178',
                    'language_code' => 'it',
                    'release' => 'bright-lights',
                    'illustration' => 'regular',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.cardvault.fabtcg.com/carddb/api/v1/card_id/big-bertha-2/',
                        'organization' => 'Legend Story Studios',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'flesh-and-blood-bright-lights-it-it-evo178-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'it', 'text' => 'Grande Berta']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'pitch' => ['status' => 'known', 'value' => 2],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'it', 'text' => 'Azione']]],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '3']],
                            ],
                            'defense' => ['status' => 'known', 'value' => '3'],
                            'types' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'it', 'text' => 'Azione Meccanologo - Attacco']],
                            ],
                            'power' => ['status' => 'known', 'value' => '5'],
                            'classes' => ['status' => 'known', 'value' => [['language_code' => 'it', 'text' => 'Meccanologo']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => ['status' => 'known', 'value' => [['language_code' => 'it', 'text' => 'Potenzia']]],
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
                                                'language_code' => 'it',
                                                'text' => 'Quando questa carta viene bandita per un potenziamento, metti un segnalino vapore su un Ipermotore che controlli.',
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
            'flesh-and-blood-bright-lights-it-it-evo154' => [
                'number' => 'EVO154',
                'rarity' => 'Rare',
                'name' => 'Bruciare le Gomme',
                'artist' => 'Maerel Hibadita',
                'card' => 'flesh-and-blood-burn-rubber-1',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'card-vault',
                    'identifier' => 'IT_EVO154',
                    'language_code' => 'it',
                    'release' => 'bright-lights',
                    'illustration' => 'regular',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.cardvault.fabtcg.com/carddb/api/v1/card_id/burn-rubber-1/',
                        'organization' => 'Legend Story Studios',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'flesh-and-blood-bright-lights-it-it-evo154-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'it', 'text' => 'Bruciare le Gomme']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'pitch' => ['status' => 'known', 'value' => 1],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'it', 'text' => 'Azione']]],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '3']],
                            ],
                            'defense' => ['status' => 'known', 'value' => '3'],
                            'types' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'it', 'text' => 'Azione Meccanologo - Attacco']],
                            ],
                            'power' => ['status' => 'known', 'value' => '5'],
                            'classes' => ['status' => 'known', 'value' => [['language_code' => 'it', 'text' => 'Meccanologo']]],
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
                                                'text' => 'Se hai potenziato 2 o più volte in questo turno, questa carta guadagna +2{p} e non può essere difesa da equipaggiamenti.',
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
        'parent' => ['flesh-and-blood', 'international', 'bright-lights', 'es'],
        'definitions' => [
            'flesh-and-blood-backup-protocol-red-1' => $sharedDefinitions['flesh-and-blood-backup-protocol-red-1'],
            'flesh-and-blood-big-bertha-1' => $sharedDefinitions['flesh-and-blood-big-bertha-1'],
        ],
        'printings' => [
            'flesh-and-blood-bright-lights-es-es-evo081' => [
                'number' => 'EVO081',
                'rarity' => 'Common',
                'name' => 'Protocolo de seguridad: ROJ',
                'artist' => 'Rachel Alderson',
                'card' => 'flesh-and-blood-backup-protocol-red-1',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'card-vault',
                    'identifier' => 'ES_EVO081',
                    'language_code' => 'es',
                    'release' => 'bright-lights',
                    'illustration' => 'regular',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.cardvault.fabtcg.com/carddb/api/v1/card_id/backup-protocol-red-1/',
                        'organization' => 'Legend Story Studios',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'flesh-and-blood-bright-lights-es-es-evo081-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'es', 'text' => 'Protocolo de seguridad: ROJ']],
                            ],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'pitch' => ['status' => 'known', 'value' => 1],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'es', 'text' => 'Acción']]],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '0']],
                            ],
                            'types' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'es', 'text' => 'Acción de mecanólogo - Artículo']],
                            ],
                            'classes' => ['status' => 'known', 'value' => [['language_code' => 'es', 'text' => 'Mecanólogo']]],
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
                                                'text' => 'Arrancar (Cuando esta carta entre en la arena, puedes quitarle un contador de vapor. Si lo haces, gana un punto de acción).',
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
                                                'language_code' => 'es',
                                                'text' => 'Esta carta entra en la arena con un contador de vapor. Al principio de tu turno, destruye esta carta salvo que le quites un contador de vapor.',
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
                                                'language_code' => 'es',
                                                'text' => 'Instantáneo — {r}{r}, destruye esta carta: Devuelve una carta de acción de ataque de Mecanólogo roja de tu cementerio a tu mano.',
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
            'flesh-and-blood-bright-lights-es-es-evo177' => [
                'number' => 'EVO177',
                'rarity' => 'Common',
                'name' => 'Gran Berta',
                'artist' => 'Ausonia',
                'card' => 'flesh-and-blood-big-bertha-1',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'card-vault',
                    'identifier' => 'ES_EVO177',
                    'language_code' => 'es',
                    'release' => 'bright-lights',
                    'illustration' => 'regular',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.cardvault.fabtcg.com/carddb/api/v1/card_id/big-bertha-1/',
                        'organization' => 'Legend Story Studios',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'flesh-and-blood-bright-lights-es-es-evo177-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'es', 'text' => 'Gran Berta']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'pitch' => ['status' => 'known', 'value' => 1],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'es', 'text' => 'Acción']]],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '3']],
                            ],
                            'defense' => ['status' => 'known', 'value' => '3'],
                            'types' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'es', 'text' => 'Acción de mecanólogo - Ataque']],
                            ],
                            'power' => ['status' => 'known', 'value' => '6'],
                            'classes' => ['status' => 'known', 'value' => [['language_code' => 'es', 'text' => 'Mecanólogo']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => ['status' => 'known', 'value' => [['language_code' => 'es', 'text' => 'Potenciar.']]],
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
                                                'language_code' => 'es',
                                                'text' => 'Cuando esta carta se destierre al potenciar, pon un contador de vapor en un Hipercargador que controles.',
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
        'parent' => ['flesh-and-blood', 'international', 'part-the-mistveil', 'ja'],
        'definitions' => [
            'flesh-and-blood-10000-year-reunion-1' => [
                'name' => '10,000 Year Reunion',
                'fields' => [
                    'classes' => ['Illusionist'],
                    'category' => 'Action',
                    'types' => ['Illusionist Action - Aura'],
                    'pitch' => 1,
                    'cost' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '8']],
                    'defense' => '3',
                ],
                'abilities' => [
                    'text-1' => [
                        'kind' => 'ability',
                        'reference_text' => 'You may remove three +1{p} counters from among auras you control rather than pay this card\'s {r} cost.',
                    ],
                    'text-2' => ['kind' => 'ability', 'reference_text' => 'Ward 10'],
                ],
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://api.cardvault.fabtcg.com/carddb/api/v1/card_id/10000-year-reunion-1/',
                        'organization' => 'Legend Story Studios',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
            ],
            'flesh-and-blood-aqua-laps' => [
                'name' => 'Aqua Laps',
                'fields' => [
                    'talents' => ['Mystic'],
                    'category' => 'Equipment',
                    'types' => ['Mystic Equipment - Legs'],
                    'defense' => '1',
                ],
                'abilities' => [
                    'text-1' => ['kind' => 'ability', 'reference_text' => 'Cloaked'],
                    'text-2' => [
                        'kind' => 'ability',
                        'reference_text' => 'Attack Reaction — {r}, turn this face-up: Target attack gets go again.',
                    ],
                    'text-3' => ['kind' => 'ability', 'reference_text' => 'At the start of your turn, destroy this.'],
                ],
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://api.cardvault.fabtcg.com/carddb/api/v1/card_id/aqua-laps/',
                        'organization' => 'Legend Story Studios',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
            ],
        ],
        'printings' => [
            'flesh-and-blood-part-the-mistveil-ja-ja-mst131' => [
                'number' => 'MST131',
                'rarity' => 'Majestic',
                'name' => '一万年の再結成',
                'artist' => 'Faizal Fikri',
                'card' => 'flesh-and-blood-10000-year-reunion-1',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'card-vault',
                    'identifier' => 'JA_MST131',
                    'language_code' => 'ja',
                    'release' => 'part-the-mistveil',
                    'illustration' => 'regular',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.cardvault.fabtcg.com/carddb/api/v1/card_id/10000-year-reunion-1/',
                        'organization' => 'Legend Story Studios',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'flesh-and-blood-part-the-mistveil-ja-ja-mst131-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'ja', 'text' => '一万年の再結成']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'pitch' => ['status' => 'known', 'value' => 1],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'ja', 'text' => 'アクション']]],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '8']],
                            ],
                            'defense' => ['status' => 'known', 'value' => '3'],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'ja', 'text' => '幻術士・アクション － オーラ']]],
                            'classes' => ['status' => 'known', 'value' => [['language_code' => 'ja', 'text' => '幻術士']]],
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
                                                'text' => 'あなたは一万年の再結成の{r}コストを支払うのではなく、あなたのオーラの＋１{p}カウンターを合計３つ取り除いてよい。',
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
                                            ['language_code' => 'ja', 'text' => '結界10（あなたがダメージを受ける場合、これを破壊することで、そのダメージのうち10点を軽減する）'],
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
            'flesh-and-blood-part-the-mistveil-ja-ja-mst070' => [
                'number' => 'MST070',
                'rarity' => 'Common',
                'name' => '水の覆い',
                'artist' => 'Nailsen Ivanderlie',
                'card' => 'flesh-and-blood-aqua-laps',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'card-vault',
                    'identifier' => 'JA_MST070',
                    'language_code' => 'ja',
                    'release' => 'part-the-mistveil',
                    'illustration' => 'regular',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.cardvault.fabtcg.com/carddb/api/v1/card_id/aqua-laps/',
                        'organization' => 'Legend Story Studios',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'flesh-and-blood-part-the-mistveil-ja-ja-mst070-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'ja', 'text' => '水の覆い']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'talents' => ['status' => 'known', 'value' => [['language_code' => 'ja', 'text' => '神秘']]],
                            'defense' => ['status' => 'known', 'value' => '1'],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'ja', 'text' => '神秘・装備品 － 足']]],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'ja', 'text' => '装備品']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'ja', 'text' => '秘匿（これは裏向きに装備する）']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'ja', 'text' => '攻撃リアクション — {r}, これを表向きにする：対象の攻撃１つは続行を得る。']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'ja', 'text' => 'あなたのターンの開始時、これを破壊する。']],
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
