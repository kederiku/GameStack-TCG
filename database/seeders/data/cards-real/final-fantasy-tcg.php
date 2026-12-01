<?php

// Définitions mécaniques réutilisées dans plusieurs éditions de ce jeu.
$sharedDefinitions = [
    'final-fantasy-tcg-1-080h' => [
        'name' => 'Bartz',
        'fields' => [
            'elements' => ['wind'],
            'cp_cost' => [['kind' => 'resource', 'symbol' => 'CP', 'quantity' => '5']],
            'category' => 'forward',
            'job' => ['Wanderer'],
            'universe_categories' => ['DFF', 'V'],
            'power' => '9000',
        ],
        'abilities' => [
            'text-1' => [
                'kind' => 'ability',
                'reference_text' => 'EX BURST When Bartz enters the field, *activate* all the Wind Characters you control.',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://api.kupodb.com/tcg/cards/4a0616ef?lang=en',
                'organization' => 'KupoDB',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
            ],
        ],
    ],
    'final-fantasy-tcg-1-130c' => [
        'name' => 'Black Mage',
        'fields' => [
            'elements' => ['lightning'],
            'cp_cost' => [['kind' => 'resource', 'symbol' => 'CP', 'quantity' => '2']],
            'category' => 'backup',
            'job' => ['Standard Unit'],
            'universe_categories' => ['FFT'],
        ],
        'abilities' => [
            'text-1' => [
                'kind' => 'ability',
                'reference_text' => '{lightningicon}{lightningicon}{dullicon}, put Black Mage into the Break Zone: Choose 1 damaged Forward. Break it.',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://api.kupodb.com/tcg/cards/c63346c4?lang=en',
                'organization' => 'KupoDB',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
            ],
        ],
    ],
    'final-fantasy-tcg-1-023r' => [
        'name' => 'Brynhildr',
        'fields' => [
            'elements' => ['fire'],
            'cp_cost' => [['kind' => 'resource', 'symbol' => 'CP', 'quantity' => '3']],
            'category' => 'summon',
            'universe_categories' => ['XIII'],
        ],
        'abilities' => ['text-1' => ['kind' => 'ability', 'reference_text' => 'EX BURST Choose 1 Forward. Deal it 7000 damage.']],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://api.kupodb.com/tcg/cards/1b193ea4?lang=en',
                'organization' => 'KupoDB',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
            ],
        ],
    ],
    'final-fantasy-tcg-1-032c' => [
        'name' => 'Chemist',
        'fields' => [
            'elements' => ['ice'],
            'cp_cost' => [['kind' => 'resource', 'symbol' => 'CP', 'quantity' => '2']],
            'category' => 'backup',
            'job' => ['Standard Unit'],
            'universe_categories' => ['FFT'],
        ],
        'abilities' => [
            'text-1' => [
                'kind' => 'ability',
                'reference_text' => 'When Chemist enters the field, choose 1 Forward. It cannot be broken this turn.',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://api.kupodb.com/tcg/cards/66e48e95?lang=en',
                'organization' => 'KupoDB',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
            ],
        ],
    ],
    'final-fantasy-tcg-1-158h' => [
        'name' => 'Cloud of Darkness',
        'fields' => [
            'elements' => ['water'],
            'cp_cost' => [['kind' => 'resource', 'symbol' => 'CP', 'quantity' => '6']],
            'category' => 'forward',
            'job' => ['Wraith'],
            'universe_categories' => ['DFF', 'III'],
            'power' => '7000',
        ],
        'abilities' => [
            'text-1' => [
                'kind' => 'ability',
                'reference_text' => 'When Cloud of Darkness enters the field, each Player selects 1 Forward he/she controls. All the Forwards that were not selected are put into the Break Zone.',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://api.kupodb.com/tcg/cards/a5af9019?lang=en',
                'organization' => 'KupoDB',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
            ],
        ],
    ],
    'final-fantasy-tcg-1-048c' => [
        'name' => 'Devout',
        'fields' => [
            'elements' => ['ice'],
            'cp_cost' => [['kind' => 'resource', 'symbol' => 'CP', 'quantity' => '4']],
            'category' => 'backup',
            'job' => ['Standard Unit'],
            'universe_categories' => ['III'],
        ],
        'abilities' => [
            'text-1' => [
                'kind' => 'ability',
                'reference_text' => '{dullicon}, put Devout into the Break Zone: Choose 1 Forward of cost 4 or less from your Break Zone. Play it onto the field. You can only use this ability during your turn.',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://api.kupodb.com/tcg/cards/f02c2444?lang=en',
                'organization' => 'KupoDB',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
            ],
        ],
    ],
    'final-fantasy-tcg-1-057r' => [
        'name' => 'Duke Larg',
        'fields' => [
            'elements' => ['ice'],
            'cp_cost' => [['kind' => 'resource', 'symbol' => 'CP', 'quantity' => '3']],
            'category' => 'backup',
            'job' => ['Duke'],
            'universe_categories' => ['FFT'],
        ],
        'abilities' => ['text-1' => ['kind' => 'ability', 'reference_text' => 'The Ice Forwards you control gain +1000 power.']],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://api.kupodb.com/tcg/cards/6d4ff1c7?lang=en',
                'organization' => 'KupoDB',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
            ],
        ],
    ],
    'final-fantasy-tcg-1-020r' => [
        'name' => 'Fang',
        'fields' => [
            'elements' => ['fire'],
            'cp_cost' => [['kind' => 'resource', 'symbol' => 'CP', 'quantity' => '4']],
            'category' => 'forward',
            'job' => ['Commando'],
            'universe_categories' => ['XIII'],
            'power' => '7000',
        ],
        'abilities' => [
            'text-1' => [
                'kind' => 'ability',
                'reference_text' => 'The cost required to cast [Card Name (Bahamut)] is reduced by 2 (it cannot become 0).',
            ],
            'text-2' => [
                'kind' => 'ability',
                'reference_text' => 'When Fang attacks, Fang gains *First Strike* until the end of the turn.',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://api.kupodb.com/tcg/cards/52be034b?lang=en',
                'organization' => 'KupoDB',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
            ],
        ],
    ],
    'final-fantasy-tcg-1-022r' => [
        'name' => 'Firion',
        'fields' => [
            'elements' => ['fire'],
            'cp_cost' => [['kind' => 'resource', 'symbol' => 'CP', 'quantity' => '4']],
            'category' => 'forward',
            'job' => ['Warrior'],
            'universe_categories' => ['DFF', 'II'],
            'power' => '7000',
        ],
        'abilities' => [
            'text-1' => ['kind' => 'ability', 'reference_text' => '{1}: Firion gains *First Strike* until the end of the turn.'],
            'text-2' => ['kind' => 'ability', 'reference_text' => '{1}: Firion gains *Brave* until the end of the turn.'],
            'text-3' => ['kind' => 'ability', 'reference_text' => '{2}: Choose 1 Forward. Deal it 1000 damage.'],
            'text-4' => ['kind' => 'ability', 'reference_text' => '{2}: Firion gains +1000 power until the end of the turn.'],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://api.kupodb.com/tcg/cards/43354012?lang=en',
                'organization' => 'KupoDB',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
            ],
        ],
    ],
    'final-fantasy-tcg-1-117r' => [
        'name' => 'Hecatoncheir',
        'fields' => [
            'elements' => ['earth'],
            'cp_cost' => [['kind' => 'resource', 'symbol' => 'CP', 'quantity' => '3']],
            'category' => 'summon',
            'universe_categories' => ['XIII'],
        ],
        'abilities' => ['text-1' => ['kind' => 'ability', 'reference_text' => 'Choose 1 Backup of cost 3 or more. Break it.']],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://api.kupodb.com/tcg/cards/18eeff7e?lang=en',
                'organization' => 'KupoDB',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
            ],
        ],
    ],
    'final-fantasy-tcg-1-004c' => [
        'name' => 'Ifrit',
        'fields' => [
            'elements' => ['fire'],
            'cp_cost' => [['kind' => 'resource', 'symbol' => 'CP', 'quantity' => '1']],
            'category' => 'summon',
            'universe_categories' => ['FFT'],
        ],
        'abilities' => ['text-1' => ['kind' => 'ability', 'reference_text' => 'EX BURST Choose 1 Forward. Deal it 4000 damage.']],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://api.kupodb.com/tcg/cards/30a32f48?lang=en',
                'organization' => 'KupoDB',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
            ],
        ],
    ],
    'final-fantasy-tcg-1-059r' => [
        'name' => 'Laguna',
        'fields' => [
            'elements' => ['ice'],
            'cp_cost' => [['kind' => 'resource', 'symbol' => 'CP', 'quantity' => '4']],
            'category' => 'forward',
            'job' => ['Marksman'],
            'universe_categories' => ['DFF', 'VIII'],
            'power' => '7000',
        ],
        'abilities' => [
            'text-1' => [
                'kind' => 'ability',
                'reference_text' => 'EX BURST When Laguna enters the field, choose 1 Forward opponent controls. *Dull* it. If you control [Card Name (Squall)], *Freeze* this forward also.',
            ],
            'text-2' => ['kind' => 'ability', 'reference_text' => 'If you control [Card Name (Squall)], Laguna gains +2000 power.'],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://api.kupodb.com/tcg/cards/8d1ac61c?lang=en',
                'organization' => 'KupoDB',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
            ],
        ],
    ],
    'final-fantasy-tcg-1-030r' => [
        'name' => 'Lebreau',
        'fields' => [
            'elements' => ['fire'],
            'cp_cost' => [['kind' => 'resource', 'symbol' => 'CP', 'quantity' => '3']],
            'category' => 'backup',
            'job' => ['NORA'],
            'universe_categories' => ['XIII'],
        ],
        'abilities' => ['text-1' => ['kind' => 'ability', 'reference_text' => 'The Fire Forwards you control gain +1000 power.']],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://api.kupodb.com/tcg/cards/47edd65a?lang=en',
                'organization' => 'KupoDB',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
            ],
        ],
    ],
    'final-fantasy-tcg-1-186l' => [
        'name' => 'Sephiroth',
        'fields' => [
            'elements' => ['dark'],
            'cp_cost' => [['kind' => 'resource', 'symbol' => 'CP', 'quantity' => '8']],
            'category' => 'forward',
            'job' => ['War Hero'],
            'universe_categories' => ['DFF', 'VII'],
            'power' => '8000',
        ],
        'abilities' => [
            'text-1' => ['kind' => 'ability', 'reference_text' => '*First Strike*'],
            'text-2' => ['kind' => 'ability', 'reference_text' => 'When Sephiroth enters the field, choose 1 Backup. Break it.'],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://api.kupodb.com/tcg/cards/97e4813b?lang=en',
                'organization' => 'KupoDB',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
            ],
        ],
    ],
    'final-fantasy-tcg-1-001h' => [
        'name' => 'Auron',
        'fields' => [
            'elements' => ['fire'],
            'cp_cost' => [['kind' => 'resource', 'symbol' => 'CP', 'quantity' => '6']],
            'category' => 'forward',
            'job' => ['Guardian'],
            'universe_categories' => ['X'],
            'power' => '9000',
        ],
        'abilities' => [
            'text-1' => [
                'kind' => 'ability',
                'reference_text' => 'When Auron deals damage to your opponent, you may play 1 Fire Backup from your hand onto the field *dull*.',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://api.kupodb.com/tcg/cards/53e19144?lang=en',
                'organization' => 'KupoDB',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
            ],
        ],
    ],
    'final-fantasy-tcg-1-005r' => [
        'name' => 'Warrior of Light',
        'fields' => [
            'elements' => ['fire'],
            'cp_cost' => [['kind' => 'resource', 'symbol' => 'CP', 'quantity' => '2']],
            'category' => 'forward',
            'job' => ['Warrior'],
            'universe_categories' => ['DFF', 'I'],
            'power' => '5000',
        ],
        'abilities' => [
            'text-1' => [
                'kind' => 'ability',
                'reference_text' => 'If Warrior of Light deals damage to a Forward of cost 4 or more, double the damage instead.',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://api.kupodb.com/tcg/cards/9e422191?lang=en',
                'organization' => 'KupoDB',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
            ],
        ],
    ],
    'final-fantasy-tcg-1-007r' => [
        'name' => 'Gadot',
        'fields' => [
            'elements' => ['fire'],
            'cp_cost' => [['kind' => 'resource', 'symbol' => 'CP', 'quantity' => '2']],
            'category' => 'forward',
            'job' => ['NORA'],
            'universe_categories' => ['XIII'],
            'power' => '4000',
        ],
        'abilities' => [
            'text-1' => [
                'kind' => 'ability',
                'reference_text' => 'When Gadot enters the field, you may play 1 Fire Forward of cost 2 or less from your hand onto the field.',
            ],
            'text-2' => [
                'kind' => 'ability',
                'reference_text' => 'When Gadot enters the field, all the Forwards you control gain +1000 power until the end of the turn.',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://api.kupodb.com/tcg/cards/3a5dae22?lang=en',
                'organization' => 'KupoDB',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
            ],
        ],
    ],
];

return [
    [
        'parent' => ['final-fantasy-tcg', 'opus', 'opus-i', 'fr'],
        'definitions' => [
            'final-fantasy-tcg-1-080h' => $sharedDefinitions['final-fantasy-tcg-1-080h'],
            'final-fantasy-tcg-1-130c' => $sharedDefinitions['final-fantasy-tcg-1-130c'],
            'final-fantasy-tcg-1-023r' => $sharedDefinitions['final-fantasy-tcg-1-023r'],
            'final-fantasy-tcg-1-032c' => $sharedDefinitions['final-fantasy-tcg-1-032c'],
            'final-fantasy-tcg-1-158h' => $sharedDefinitions['final-fantasy-tcg-1-158h'],
            'final-fantasy-tcg-1-048c' => $sharedDefinitions['final-fantasy-tcg-1-048c'],
            'final-fantasy-tcg-1-057r' => $sharedDefinitions['final-fantasy-tcg-1-057r'],
            'final-fantasy-tcg-1-095r' => [
                'name' => 'Enna Kros',
                'fields' => [
                    'elements' => ['earth'],
                    'cp_cost' => [['kind' => 'resource', 'symbol' => 'CP', 'quantity' => '3']],
                    'category' => 'backup',
                    'job' => ['Creator of Worlds'],
                    'universe_categories' => ['WOFF'],
                ],
                'abilities' => [
                    'text-1' => ['kind' => 'ability', 'reference_text' => 'The Earth Forwards you control gain +1000 power.'],
                ],
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://api.kupodb.com/tcg/cards/9c1a83da?lang=en',
                        'organization' => 'KupoDB',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
            ],
            'final-fantasy-tcg-1-020r' => $sharedDefinitions['final-fantasy-tcg-1-020r'],
            'final-fantasy-tcg-1-022r' => $sharedDefinitions['final-fantasy-tcg-1-022r'],
            'final-fantasy-tcg-1-168c' => [
                'name' => 'Geomancer',
                'fields' => [
                    'elements' => ['water'],
                    'cp_cost' => [['kind' => 'resource', 'symbol' => 'CP', 'quantity' => '3']],
                    'category' => 'forward',
                    'job' => ['Standard Unit'],
                    'universe_categories' => ['FFT'],
                    'power' => '6000',
                ],
                'abilities' => [
                    'text-1' => [
                        'kind' => 'ability',
                        'reference_text' => 'When Geomancer is put from the field into the Break Zone, draw 1 card.',
                    ],
                ],
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://api.kupodb.com/tcg/cards/c0d123c5?lang=en',
                        'organization' => 'KupoDB',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
            ],
            'final-fantasy-tcg-1-117r' => $sharedDefinitions['final-fantasy-tcg-1-117r'],
            'final-fantasy-tcg-1-004c' => $sharedDefinitions['final-fantasy-tcg-1-004c'],
            'final-fantasy-tcg-1-059r' => $sharedDefinitions['final-fantasy-tcg-1-059r'],
            'final-fantasy-tcg-1-030r' => $sharedDefinitions['final-fantasy-tcg-1-030r'],
            'final-fantasy-tcg-1-029c' => [
                'name' => 'Red XIII',
                'fields' => [
                    'elements' => ['fire'],
                    'cp_cost' => [['kind' => 'resource', 'symbol' => 'CP', 'quantity' => '2']],
                    'category' => 'forward',
                    'job' => ['Warrior'],
                    'universe_categories' => ['VII'],
                    'power' => '5000',
                ],
                'abilities' => [
                    'text-1' => [
                        'kind' => 'ability',
                        'reference_text' => '*First Strike* (If this Forward blocks or is blocked by a Forward without *First Strike*, this Forward deals damage first.)',
                    ],
                ],
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://api.kupodb.com/tcg/cards/46f9c1b3?lang=en',
                        'organization' => 'KupoDB',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
            ],
            'final-fantasy-tcg-1-090r' => [
                'name' => 'Rikku',
                'fields' => [
                    'elements' => ['wind'],
                    'cp_cost' => [['kind' => 'resource', 'symbol' => 'CP', 'quantity' => '4']],
                    'category' => 'forward',
                    'job' => ['Al Bhed'],
                    'universe_categories' => ['X'],
                    'power' => '7000',
                ],
                'abilities' => [
                    'text-1' => [
                        'kind' => 'ability',
                        'reference_text' => 'When Rikku enters the field, choose up to 5 Backups you control. Return them to their owners\' hands.',
                    ],
                ],
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://api.kupodb.com/tcg/cards/e84c7c77?lang=en',
                        'organization' => 'KupoDB',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
            ],
            'final-fantasy-tcg-1-186l' => $sharedDefinitions['final-fantasy-tcg-1-186l'],
        ],
        'printings' => [
            'final-fantasy-tcg-opus-i-fr-4a0616ef' => [
                'number' => '1-080H',
                'rarity' => 'Héros',
                'name' => 'Bartz',
                'artist' => 'Tetsuya Nomura',
                'card' => 'final-fantasy-tcg-1-080h',
                'traits' => ['finish' => 'Non-Foil'],
                'source_identity' => [
                    'provider' => 'kupodb',
                    'identifier' => '4a0616ef',
                    'language_code' => 'fr',
                    'release' => 'opus-i',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.kupodb.com/tcg/cards/4a0616ef?lang=fr',
                        'organization' => 'KupoDB',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'final-fantasy-tcg-opus-i-fr-4a0616ef-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Bartz']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'elements' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'wind']]],
                            'job' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Voyageur']]],
                            'universe_categories' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'DFF'], ['language_code' => 'fr', 'text' => 'V']],
                            ],
                            'cp_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'CP', 'quantity' => '5']],
                            ],
                            'power' => ['status' => 'known', 'value' => '9000'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Avant']]],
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
                                                'text' => 'EX BURST Lorsque Bartz entre sur le terrain, activez tous les Personnages Vent que vous contrôlez.',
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
            'final-fantasy-tcg-opus-i-fr-c63346c4' => [
                'number' => '1-130C',
                'rarity' => 'Commune',
                'name' => 'Mage noir',
                'card' => 'final-fantasy-tcg-1-130c',
                'traits' => ['finish' => 'Non-Foil'],
                'source_identity' => [
                    'provider' => 'kupodb',
                    'identifier' => 'c63346c4',
                    'language_code' => 'fr',
                    'release' => 'opus-i',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.kupodb.com/tcg/cards/c63346c4?lang=fr',
                        'organization' => 'KupoDB',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'final-fantasy-tcg-opus-i-fr-c63346c4-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Mage noir']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'elements' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'lightning']]],
                            'job' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Unité normale']]],
                            'universe_categories' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'FFT']]],
                            'cp_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'CP', 'quantity' => '2']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Soutien']]],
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
                                                'text' => '{lightningicon}{lightningicon}{dullicon}, mettez Mage noir dans la Break Zone : Choisissez 1 Avant ayant reçu des dégâts. Détruisez-le.',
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
            'final-fantasy-tcg-opus-i-fr-1b193ea4' => [
                'number' => '1-023R',
                'rarity' => 'Rare',
                'name' => 'Brynhildr',
                'artist' => 'Tetsuya Nomura',
                'card' => 'final-fantasy-tcg-1-023r',
                'traits' => ['finish' => 'Non-Foil'],
                'source_identity' => [
                    'provider' => 'kupodb',
                    'identifier' => '1b193ea4',
                    'language_code' => 'fr',
                    'release' => 'opus-i',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.kupodb.com/tcg/cards/1b193ea4?lang=fr',
                        'organization' => 'KupoDB',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'final-fantasy-tcg-opus-i-fr-1b193ea4-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Brynhildr']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'elements' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'fire']]],
                            'universe_categories' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'XIII']]],
                            'cp_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'CP', 'quantity' => '3']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Invocation']]],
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
                                                'text' => 'EX BURST Choisissez 1 Avant. Infligez-lui 7000 points de dégâts.',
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
            'final-fantasy-tcg-opus-i-fr-66e48e95' => [
                'number' => '1-032C',
                'rarity' => 'Commune',
                'name' => 'Apothicaire',
                'card' => 'final-fantasy-tcg-1-032c',
                'traits' => ['finish' => 'Non-Foil'],
                'source_identity' => [
                    'provider' => 'kupodb',
                    'identifier' => '66e48e95',
                    'language_code' => 'fr',
                    'release' => 'opus-i',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.kupodb.com/tcg/cards/66e48e95?lang=fr',
                        'organization' => 'KupoDB',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'final-fantasy-tcg-opus-i-fr-66e48e95-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Apothicaire']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'elements' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'ice']]],
                            'job' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Unité normale']]],
                            'universe_categories' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'FFT']]],
                            'cp_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'CP', 'quantity' => '2']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Soutien']]],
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
                                                'text' => 'Lorsqu\'Apothicaire entre sur le terrain, choisissez 1 Avant. Il ne peut pas être détruit ce tour.',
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
            'final-fantasy-tcg-opus-i-fr-a5af9019' => [
                'number' => '1-158H',
                'rarity' => 'Héros',
                'name' => 'Nuage de Ténèbres',
                'artist' => 'Tetsuya Nomura',
                'card' => 'final-fantasy-tcg-1-158h',
                'traits' => ['finish' => 'Non-Foil'],
                'source_identity' => [
                    'provider' => 'kupodb',
                    'identifier' => 'a5af9019',
                    'language_code' => 'fr',
                    'release' => 'opus-i',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.kupodb.com/tcg/cards/a5af9019?lang=fr',
                        'organization' => 'KupoDB',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'final-fantasy-tcg-opus-i-fr-a5af9019-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Nuage de Ténèbres']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'elements' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'water']]],
                            'job' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Démon']]],
                            'universe_categories' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'DFF'], ['language_code' => 'fr', 'text' => 'III']],
                            ],
                            'cp_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'CP', 'quantity' => '6']],
                            ],
                            'power' => ['status' => 'known', 'value' => '7000'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Avant']]],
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
                                                'text' => 'Lorsque Nuage de Ténèbres entre sur le terrain, chaque Joueur sélectionne 1 Avant qu\'il/elle contrôle. Tous les Avants qui n\'ont pas été sélectionnés sont mis dans la Break Zone.',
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
            'final-fantasy-tcg-opus-i-fr-f02c2444' => [
                'number' => '1-048C',
                'rarity' => 'Commune',
                'name' => 'Dévot',
                'artist' => 'Akihiko Yoshida',
                'card' => 'final-fantasy-tcg-1-048c',
                'traits' => ['finish' => 'Non-Foil'],
                'source_identity' => [
                    'provider' => 'kupodb',
                    'identifier' => 'f02c2444',
                    'language_code' => 'fr',
                    'release' => 'opus-i',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.kupodb.com/tcg/cards/f02c2444?lang=fr',
                        'organization' => 'KupoDB',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'final-fantasy-tcg-opus-i-fr-f02c2444-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Dévot']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'elements' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'ice']]],
                            'job' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Unité normale']]],
                            'universe_categories' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'III']]],
                            'cp_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'CP', 'quantity' => '4']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Soutien']]],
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
                                                'text' => '{dullicon}, mettez Dévot dans la Break Zone : Choisissez 1 Avant de coût 4 ou moins dans votre Break Zone. Jouez-le sur le terrain. Vous ne pouvez utiliser cette compétence que durant votre tour.',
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
            'final-fantasy-tcg-opus-i-fr-6d4ff1c7' => [
                'number' => '1-057R',
                'rarity' => 'Rare',
                'name' => 'Larg',
                'card' => 'final-fantasy-tcg-1-057r',
                'traits' => ['finish' => 'Non-Foil'],
                'source_identity' => [
                    'provider' => 'kupodb',
                    'identifier' => '6d4ff1c7',
                    'language_code' => 'fr',
                    'release' => 'opus-i',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.kupodb.com/tcg/cards/6d4ff1c7?lang=fr',
                        'organization' => 'KupoDB',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'final-fantasy-tcg-opus-i-fr-6d4ff1c7-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Larg']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'elements' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'ice']]],
                            'job' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Duc']]],
                            'universe_categories' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'FFT']]],
                            'cp_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'CP', 'quantity' => '3']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Soutien']]],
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
                                                'text' => 'Les Avants Glace que vous contrôlez gagnent +1000 de force.',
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
            'final-fantasy-tcg-opus-i-fr-9c1a83da' => [
                'number' => '1-095R',
                'rarity' => 'Rare',
                'name' => 'Enna Kros',
                'artist' => 'Tetsuya Nomura / Yasuhisa Izumisawa',
                'card' => 'final-fantasy-tcg-1-095r',
                'traits' => ['finish' => 'Non-Foil'],
                'source_identity' => [
                    'provider' => 'kupodb',
                    'identifier' => '9c1a83da',
                    'language_code' => 'fr',
                    'release' => 'opus-i',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.kupodb.com/tcg/cards/9c1a83da?lang=fr',
                        'organization' => 'KupoDB',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'final-fantasy-tcg-opus-i-fr-9c1a83da-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Enna Kros']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'elements' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'earth']]],
                            'job' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Divinité créatrice']]],
                            'universe_categories' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'WOFF']]],
                            'cp_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'CP', 'quantity' => '3']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Soutien']]],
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
                                                'text' => 'Les Avants Terre que vous contrôlez gagnent +1000 de force.',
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
            'final-fantasy-tcg-opus-i-fr-52be034b' => [
                'number' => '1-020R',
                'rarity' => 'Rare',
                'name' => 'Fang',
                'artist' => 'Tetsuya Nomura',
                'card' => 'final-fantasy-tcg-1-020r',
                'traits' => ['finish' => 'Non-Foil'],
                'source_identity' => [
                    'provider' => 'kupodb',
                    'identifier' => '52be034b',
                    'language_code' => 'fr',
                    'release' => 'opus-i',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.kupodb.com/tcg/cards/52be034b?lang=fr',
                        'organization' => 'KupoDB',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'final-fantasy-tcg-opus-i-fr-52be034b-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Fang']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'elements' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'fire']]],
                            'job' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Attaquant']]],
                            'universe_categories' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'XIII']]],
                            'cp_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'CP', 'quantity' => '4']],
                            ],
                            'power' => ['status' => 'known', 'value' => '7000'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Avant']]],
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
                                                'text' => 'Le coût requis pour lancer [Nom de Carte (Bahamut)] baisse de 2 (Il ne peut pas tomber à 0).',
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
                                                'text' => 'Lorsque Fang attaque, elle gagne *Initiative* jusqu\'à la fin du tour.',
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
            'final-fantasy-tcg-opus-i-fr-43354012' => [
                'number' => '1-022R',
                'rarity' => 'Rare',
                'name' => 'Firion',
                'artist' => 'Tetsuya Nomura',
                'card' => 'final-fantasy-tcg-1-022r',
                'traits' => ['finish' => 'Non-Foil'],
                'source_identity' => [
                    'provider' => 'kupodb',
                    'identifier' => '43354012',
                    'language_code' => 'fr',
                    'release' => 'opus-i',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.kupodb.com/tcg/cards/43354012?lang=fr',
                        'organization' => 'KupoDB',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'final-fantasy-tcg-opus-i-fr-43354012-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Firion']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'elements' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'fire']]],
                            'job' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Guerrier']]],
                            'universe_categories' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'DFF'], ['language_code' => 'fr', 'text' => 'II']],
                            ],
                            'cp_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'CP', 'quantity' => '4']],
                            ],
                            'power' => ['status' => 'known', 'value' => '7000'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Avant']]],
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
                                                'text' => '{1} : Firion gagne *Initiative* jusqu\'à la fin du tour.',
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
                                                'text' => '{1} : Firion gagne *Bravoure* jusqu\'à la fin du tour.',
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
                                                'text' => '{2} : Choisissez 1 Avant. Infligez-lui 1000 points de dégâts.',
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
                                                'text' => '{2} : Firion gagne +1000 de force jusqu\'à la fin du tour.',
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
            'final-fantasy-tcg-opus-i-fr-c0d123c5' => [
                'number' => '1-168C',
                'rarity' => 'Commune',
                'name' => 'Géomancien',
                'card' => 'final-fantasy-tcg-1-168c',
                'traits' => ['finish' => 'Non-Foil'],
                'source_identity' => [
                    'provider' => 'kupodb',
                    'identifier' => 'c0d123c5',
                    'language_code' => 'fr',
                    'release' => 'opus-i',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.kupodb.com/tcg/cards/c0d123c5?lang=fr',
                        'organization' => 'KupoDB',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'final-fantasy-tcg-opus-i-fr-c0d123c5-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Géomancien']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'elements' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'water']]],
                            'job' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Unité normale']]],
                            'universe_categories' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'FFT']]],
                            'cp_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'CP', 'quantity' => '3']],
                            ],
                            'power' => ['status' => 'known', 'value' => '6000'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Avant']]],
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
                                                'text' => 'Lorsque Géomancien est mis du terrain dans la Break Zone, piochez 1 carte.',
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
            'final-fantasy-tcg-opus-i-fr-18eeff7e' => [
                'number' => '1-117R',
                'rarity' => 'Rare',
                'name' => 'Hécatonchire',
                'artist' => 'Tetsuya Nomura',
                'card' => 'final-fantasy-tcg-1-117r',
                'traits' => ['finish' => 'Non-Foil'],
                'source_identity' => [
                    'provider' => 'kupodb',
                    'identifier' => '18eeff7e',
                    'language_code' => 'fr',
                    'release' => 'opus-i',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.kupodb.com/tcg/cards/18eeff7e?lang=fr',
                        'organization' => 'KupoDB',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'final-fantasy-tcg-opus-i-fr-18eeff7e-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Hécatonchire']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'elements' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'earth']]],
                            'universe_categories' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'XIII']]],
                            'cp_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'CP', 'quantity' => '3']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Invocation']]],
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
                                                'text' => 'Choisissez 1 Soutien de coût 3 ou plus. Détruisez-le.',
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
            'final-fantasy-tcg-opus-i-fr-30a32f48' => [
                'number' => '1-004C',
                'rarity' => 'Commune',
                'name' => 'Ifrit',
                'card' => 'final-fantasy-tcg-1-004c',
                'traits' => ['finish' => 'Non-Foil'],
                'source_identity' => [
                    'provider' => 'kupodb',
                    'identifier' => '30a32f48',
                    'language_code' => 'fr',
                    'release' => 'opus-i',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.kupodb.com/tcg/cards/30a32f48?lang=fr',
                        'organization' => 'KupoDB',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'final-fantasy-tcg-opus-i-fr-30a32f48-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Ifrit']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'elements' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'fire']]],
                            'universe_categories' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'FFT']]],
                            'cp_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'CP', 'quantity' => '1']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Invocation']]],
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
                                                'text' => 'EX BURST Choisissez 1 Avant. Infligez-lui 4000 points de dégâts.',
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
            'final-fantasy-tcg-opus-i-fr-8d1ac61c' => [
                'number' => '1-059R',
                'rarity' => 'Rare',
                'name' => 'Laguna',
                'artist' => 'Tetsuya Nomura',
                'card' => 'final-fantasy-tcg-1-059r',
                'traits' => ['finish' => 'Non-Foil'],
                'source_identity' => [
                    'provider' => 'kupodb',
                    'identifier' => '8d1ac61c',
                    'language_code' => 'fr',
                    'release' => 'opus-i',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.kupodb.com/tcg/cards/8d1ac61c?lang=fr',
                        'organization' => 'KupoDB',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'final-fantasy-tcg-opus-i-fr-8d1ac61c-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Laguna']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'elements' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'ice']]],
                            'job' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Artilleur']]],
                            'universe_categories' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'DFF'], ['language_code' => 'fr', 'text' => 'VIII']],
                            ],
                            'cp_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'CP', 'quantity' => '4']],
                            ],
                            'power' => ['status' => 'known', 'value' => '7000'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Avant']]],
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
                                                'text' => 'EX BURST Lorsque Laguna entre sur le terrain, choisissez 1 Avant contrôlé par votre adversaire. Dullez-le. Si vous contrôlez [Nom de Carte (Squall)], Gelez-le également.',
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
                                                'text' => 'Si vous contrôlez [Nom de Carte (Squall)], Laguna gagne +2000 de force.',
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
            'final-fantasy-tcg-opus-i-fr-47edd65a' => [
                'number' => '1-030R',
                'rarity' => 'Rare',
                'name' => 'Lebreau',
                'artist' => 'Tetsuya Nomura',
                'card' => 'final-fantasy-tcg-1-030r',
                'traits' => ['finish' => 'Non-Foil'],
                'source_identity' => [
                    'provider' => 'kupodb',
                    'identifier' => '47edd65a',
                    'language_code' => 'fr',
                    'release' => 'opus-i',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.kupodb.com/tcg/cards/47edd65a?lang=fr',
                        'organization' => 'KupoDB',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'final-fantasy-tcg-opus-i-fr-47edd65a-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Lebreau']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'elements' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'fire']]],
                            'job' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'NORA']]],
                            'universe_categories' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'XIII']]],
                            'cp_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'CP', 'quantity' => '3']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Soutien']]],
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
                                                'text' => 'Les Avants Feu que vous contrôlez gagnent +1000 de force.',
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
            'final-fantasy-tcg-opus-i-fr-46f9c1b3' => [
                'number' => '1-029C',
                'rarity' => 'Commune',
                'name' => 'Rouge XIII',
                'artist' => 'Tetsuya Nomura',
                'card' => 'final-fantasy-tcg-1-029c',
                'traits' => ['finish' => 'Non-Foil'],
                'source_identity' => [
                    'provider' => 'kupodb',
                    'identifier' => '46f9c1b3',
                    'language_code' => 'fr',
                    'release' => 'opus-i',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.kupodb.com/tcg/cards/46f9c1b3?lang=fr',
                        'organization' => 'KupoDB',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'final-fantasy-tcg-opus-i-fr-46f9c1b3-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Rouge XIII']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'elements' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'fire']]],
                            'job' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Guerrier']]],
                            'universe_categories' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'VII']]],
                            'cp_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'CP', 'quantity' => '2']],
                            ],
                            'power' => ['status' => 'known', 'value' => '5000'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Avant']]],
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
                                                'text' => '*Initiative* (Si cet Avant bloque ou se fait bloquer par un Avant ne possédant pas *Initiative*, cet Avant lui inflige des dégâts en premier.)',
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
            'final-fantasy-tcg-opus-i-fr-e84c7c77' => [
                'number' => '1-090R',
                'rarity' => 'Rare',
                'name' => 'Rikku',
                'artist' => 'Tetsuya Nomura',
                'card' => 'final-fantasy-tcg-1-090r',
                'traits' => ['finish' => 'Non-Foil'],
                'source_identity' => [
                    'provider' => 'kupodb',
                    'identifier' => 'e84c7c77',
                    'language_code' => 'fr',
                    'release' => 'opus-i',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.kupodb.com/tcg/cards/e84c7c77?lang=fr',
                        'organization' => 'KupoDB',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'final-fantasy-tcg-opus-i-fr-e84c7c77-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Rikku']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'elements' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'wind']]],
                            'job' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Al Bhed']]],
                            'universe_categories' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'X']]],
                            'cp_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'CP', 'quantity' => '4']],
                            ],
                            'power' => ['status' => 'known', 'value' => '7000'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Avant']]],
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
                                                'text' => 'Lorsque Rikku entre sur le terrain, choisissez jusqu\'à 5 Soutiens que vous contrôlez. Renvoyez-les dans la main de leur propriétaire.',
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
            'final-fantasy-tcg-opus-i-fr-97e4813b' => [
                'number' => '1-186L',
                'rarity' => 'Légendaire',
                'name' => 'Séphiroth',
                'artist' => 'Tetsuya Nomura',
                'card' => 'final-fantasy-tcg-1-186l',
                'traits' => ['finish' => 'Non-Foil'],
                'source_identity' => [
                    'provider' => 'kupodb',
                    'identifier' => '97e4813b',
                    'language_code' => 'fr',
                    'release' => 'opus-i',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.kupodb.com/tcg/cards/97e4813b?lang=fr',
                        'organization' => 'KupoDB',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'final-fantasy-tcg-opus-i-fr-97e4813b-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Séphiroth']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'elements' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'dark']]],
                            'job' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Héros']]],
                            'universe_categories' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'DFF'], ['language_code' => 'fr', 'text' => 'VII']],
                            ],
                            'cp_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'CP', 'quantity' => '8']],
                            ],
                            'power' => ['status' => 'known', 'value' => '8000'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Avant']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => '*Initiative*']]],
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
                                                'text' => 'Lorsque Séphiroth entre sur le terrain, choisissez 1 Soutien. Détruisez-le.',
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
        'parent' => ['final-fantasy-tcg', 'opus', 'tears-of-the-planet', 'fr'],
        'definitions' => [
            'final-fantasy-tcg-25-083h' => [
                'name' => 'Adrammelech, the Wroth',
                'fields' => [
                    'elements' => ['lightning'],
                    'cp_cost' => [['kind' => 'resource', 'symbol' => 'CP', 'quantity' => '5']],
                    'category' => 'summon',
                    'universe_categories' => ['XII'],
                ],
                'abilities' => [
                    'text-1' => [
                        'kind' => 'ability',
                        'reference_text' => 'Before paying the cost to cast Adrammelech, the Wroth, you can remove 1 Lightning Backup you control from the game to reduce the cost required to cast Adrammelech, the Wroth by 2.',
                    ],
                    'text-2' => [
                        'kind' => 'ability',
                        'reference_text' => 'Deal 7000 damage to all the Forwards opponent controls. Adrammelech, the Wroth deals you 1 point of damage.',
                    ],
                ],
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://api.kupodb.com/tcg/cards/72ef6ac9?lang=en',
                        'organization' => 'KupoDB',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
            ],
        ],
        'printings' => [
            'final-fantasy-tcg-tears-of-the-planet-fr-72ef6ac9' => [
                'number' => '25-083H',
                'rarity' => 'Héros',
                'name' => 'Adrammelech, le Grand Courroux',
                'artist' => 'Ryoma Ito',
                'card' => 'final-fantasy-tcg-25-083h',
                'group' => 'opus-xxv-adrammelech',
                'traits' => ['finish' => 'Non-Foil'],
                'source_identity' => [
                    'provider' => 'kupodb',
                    'identifier' => '72ef6ac9',
                    'language_code' => 'fr',
                    'release' => 'tears-of-the-planet',
                    'illustration' => 'standard',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.kupodb.com/tcg/cards/72ef6ac9?lang=fr',
                        'organization' => 'KupoDB',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'final-fantasy-tcg-tears-of-the-planet-fr-72ef6ac9-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Adrammelech, le Grand Courroux']],
                            ],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'elements' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'lightning']]],
                            'universe_categories' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'XII']]],
                            'cp_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'CP', 'quantity' => '5']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Invocation']]],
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
                                                'text' => 'Avant de payer le coût pour lancer Adrammelech, le Grand Courroux, vous pouvez retirer du jeu 1 Soutien Foudre que vous contrôlez pour que le coût requis pour lancer Adrammelech, le Grand Courroux baisse de 2.',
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
                                                'text' => 'Infligez 7000 points de dégâts à tous les Avants contrôlés par votre adversaire. Adrammelech, le Grand Courroux vous inflige 1 point de dégâts.',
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
            'final-fantasy-tcg-tears-of-the-planet-fr-462e1cca' => [
                'number' => '25-083H',
                'rarity' => 'Héros',
                'name' => 'Adrammelech, le Grand Courroux',
                'artist' => 'Ryoma Ito',
                'card' => 'final-fantasy-tcg-25-083h',
                'group' => 'opus-xxv-adrammelech',
                'traits' => ['finish' => 'Foil'],
                'source_identity' => [
                    'provider' => 'kupodb',
                    'identifier' => '462e1cca',
                    'language_code' => 'fr',
                    'release' => 'tears-of-the-planet',
                    'illustration' => 'full-art',
                    'finish' => 'foil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.kupodb.com/tcg/cards/462e1cca?lang=fr',
                        'organization' => 'KupoDB',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'final-fantasy-tcg-tears-of-the-planet-fr-462e1cca-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Adrammelech, le Grand Courroux']],
                            ],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'elements' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'lightning']]],
                            'universe_categories' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'XII']]],
                            'cp_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'CP', 'quantity' => '5']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Invocation']]],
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
                                                'text' => 'Avant de payer le coût pour lancer Adrammelech, le Grand Courroux, vous pouvez retirer du jeu 1 Soutien Foudre que vous contrôlez pour que le coût requis pour lancer Adrammelech, le Grand Courroux baisse de 2.',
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
                                                'text' => 'Infligez 7000 points de dégâts à tous les Avants contrôlés par votre adversaire. Adrammelech, le Grand Courroux vous inflige 1 point de dégâts.',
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
        'parent' => ['final-fantasy-tcg', 'opus', 'opus-i', 'en'],
        'definitions' => [
            'final-fantasy-tcg-1-087c' => [
                'name' => 'Archer',
                'fields' => [
                    'elements' => ['wind'],
                    'cp_cost' => [['kind' => 'resource', 'symbol' => 'CP', 'quantity' => '1']],
                    'category' => 'forward',
                    'job' => ['Standard Unit'],
                    'universe_categories' => ['FFT'],
                    'power' => '3000',
                ],
                'abilities' => [
                    'text-1' => [
                        'kind' => 'ability',
                        'reference_text' => '*First Strike* (If this Forward blocks or is blocked by a Forward that doesn\'t have *First Strike*, this Forward deals damage first.)',
                    ],
                ],
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://api.kupodb.com/tcg/cards/3997986b?lang=en',
                        'organization' => 'KupoDB',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
            ],
            'final-fantasy-tcg-1-080h' => $sharedDefinitions['final-fantasy-tcg-1-080h'],
            'final-fantasy-tcg-1-130c' => $sharedDefinitions['final-fantasy-tcg-1-130c'],
            'final-fantasy-tcg-1-023r' => $sharedDefinitions['final-fantasy-tcg-1-023r'],
            'final-fantasy-tcg-1-032c' => $sharedDefinitions['final-fantasy-tcg-1-032c'],
            'final-fantasy-tcg-1-158h' => $sharedDefinitions['final-fantasy-tcg-1-158h'],
            'final-fantasy-tcg-1-048c' => $sharedDefinitions['final-fantasy-tcg-1-048c'],
            'final-fantasy-tcg-1-057r' => $sharedDefinitions['final-fantasy-tcg-1-057r'],
            'final-fantasy-tcg-1-020r' => $sharedDefinitions['final-fantasy-tcg-1-020r'],
            'final-fantasy-tcg-1-022r' => $sharedDefinitions['final-fantasy-tcg-1-022r'],
            'final-fantasy-tcg-1-117r' => $sharedDefinitions['final-fantasy-tcg-1-117r'],
            'final-fantasy-tcg-1-004c' => $sharedDefinitions['final-fantasy-tcg-1-004c'],
            'final-fantasy-tcg-1-059r' => $sharedDefinitions['final-fantasy-tcg-1-059r'],
            'final-fantasy-tcg-1-030r' => $sharedDefinitions['final-fantasy-tcg-1-030r'],
            'final-fantasy-tcg-1-024c' => [
                'name' => 'Magus',
                'fields' => [
                    'elements' => ['fire'],
                    'cp_cost' => [['kind' => 'resource', 'symbol' => 'CP', 'quantity' => '3']],
                    'category' => 'backup',
                    'job' => ['Standard Unit'],
                    'universe_categories' => ['III'],
                ],
                'abilities' => [
                    'text-1' => [
                        'kind' => 'ability',
                        'reference_text' => 'When Magus enters the field, deal 3000 damage to all the Forwards opponent controls.',
                    ],
                ],
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://api.kupodb.com/tcg/cards/9870c657?lang=en',
                        'organization' => 'KupoDB',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
            ],
            'final-fantasy-tcg-1-186l' => $sharedDefinitions['final-fantasy-tcg-1-186l'],
            'final-fantasy-tcg-1-001h' => $sharedDefinitions['final-fantasy-tcg-1-001h'],
            'final-fantasy-tcg-1-005r' => $sharedDefinitions['final-fantasy-tcg-1-005r'],
            'final-fantasy-tcg-1-007r' => $sharedDefinitions['final-fantasy-tcg-1-007r'],
            'final-fantasy-tcg-1-009c' => [
                'name' => 'Cloud',
                'fields' => [
                    'elements' => ['fire'],
                    'cp_cost' => [['kind' => 'resource', 'symbol' => 'CP', 'quantity' => '2']],
                    'category' => 'forward',
                    'job' => ['SOLDIER'],
                    'universe_categories' => ['VII'],
                    'power' => '5000',
                ],
                'abilities' => [
                    'text-1' => [
                        'kind' => 'ability',
                        'reference_text' => 'If you control a [Category (VII)] Forward other than Cloud, Cloud gains +2000 power.',
                    ],
                    'text-2' => [
                        'kind' => 'ability',
                        'reference_text' => 'When Cloud enters the field, choose 1 Forward opponent controls. Deal it 2000 damage.',
                    ],
                ],
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://api.kupodb.com/tcg/cards/f73b1c03?lang=en',
                        'organization' => 'KupoDB',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
            ],
        ],
        'printings' => [
            'final-fantasy-tcg-opus-i-en-3997986b' => [
                'number' => '1-087C',
                'rarity' => 'common',
                'name' => 'Archer',
                'card' => 'final-fantasy-tcg-1-087c',
                'traits' => ['finish' => 'Non-Foil'],
                'source_identity' => [
                    'provider' => 'kupodb',
                    'identifier' => '3997986b',
                    'language_code' => 'en',
                    'release' => 'opus-i',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.kupodb.com/tcg/cards/3997986b?lang=en',
                        'organization' => 'KupoDB',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'final-fantasy-tcg-opus-i-en-3997986b-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Archer']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'elements' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'wind']]],
                            'job' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Standard Unit']]],
                            'universe_categories' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'FFT']]],
                            'cp_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'CP', 'quantity' => '1']],
                            ],
                            'power' => ['status' => 'known', 'value' => '3000'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'forward']]],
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
                                                'text' => '*First Strike* (If this Forward blocks or is blocked by a Forward that doesn\'t have *First Strike*, this Forward deals damage first.)',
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
            'final-fantasy-tcg-opus-i-en-4a0616ef' => [
                'number' => '1-080H',
                'rarity' => 'hero',
                'name' => 'Bartz',
                'artist' => 'Tetsuya Nomura',
                'card' => 'final-fantasy-tcg-1-080h',
                'traits' => ['finish' => 'Non-Foil'],
                'source_identity' => [
                    'provider' => 'kupodb',
                    'identifier' => '4a0616ef',
                    'language_code' => 'en',
                    'release' => 'opus-i',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.kupodb.com/tcg/cards/4a0616ef?lang=en',
                        'organization' => 'KupoDB',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'final-fantasy-tcg-opus-i-en-4a0616ef-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Bartz']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'elements' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'wind']]],
                            'job' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Wanderer']]],
                            'universe_categories' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => 'DFF'], ['language_code' => 'en', 'text' => 'V']],
                            ],
                            'cp_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'CP', 'quantity' => '5']],
                            ],
                            'power' => ['status' => 'known', 'value' => '9000'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'forward']]],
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
                                                'text' => 'EX BURST When Bartz enters the field, *activate* all the Wind Characters you control.',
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
            'final-fantasy-tcg-opus-i-en-c63346c4' => [
                'number' => '1-130C',
                'rarity' => 'common',
                'name' => 'Black Mage',
                'card' => 'final-fantasy-tcg-1-130c',
                'traits' => ['finish' => 'Non-Foil'],
                'source_identity' => [
                    'provider' => 'kupodb',
                    'identifier' => 'c63346c4',
                    'language_code' => 'en',
                    'release' => 'opus-i',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.kupodb.com/tcg/cards/c63346c4?lang=en',
                        'organization' => 'KupoDB',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'final-fantasy-tcg-opus-i-en-c63346c4-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Black Mage']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'elements' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'lightning']]],
                            'job' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Standard Unit']]],
                            'universe_categories' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'FFT']]],
                            'cp_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'CP', 'quantity' => '2']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'backup']]],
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
                                                'text' => '{lightningicon}{lightningicon}{dullicon}, put Black Mage into the Break Zone: Choose 1 damaged Forward. Break it.',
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
            'final-fantasy-tcg-opus-i-en-1b193ea4' => [
                'number' => '1-023R',
                'rarity' => 'rare',
                'name' => 'Brynhildr',
                'artist' => 'Tetsuya Nomura',
                'card' => 'final-fantasy-tcg-1-023r',
                'traits' => ['finish' => 'Non-Foil'],
                'source_identity' => [
                    'provider' => 'kupodb',
                    'identifier' => '1b193ea4',
                    'language_code' => 'en',
                    'release' => 'opus-i',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.kupodb.com/tcg/cards/1b193ea4?lang=en',
                        'organization' => 'KupoDB',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'final-fantasy-tcg-opus-i-en-1b193ea4-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Brynhildr']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'elements' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'fire']]],
                            'universe_categories' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'XIII']]],
                            'cp_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'CP', 'quantity' => '3']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'summon']]],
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
                                                'text' => 'EX BURST Choose 1 Forward. Deal it 7000 damage.',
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
            'final-fantasy-tcg-opus-i-en-66e48e95' => [
                'number' => '1-032C',
                'rarity' => 'common',
                'name' => 'Chemist',
                'card' => 'final-fantasy-tcg-1-032c',
                'traits' => ['finish' => 'Non-Foil'],
                'source_identity' => [
                    'provider' => 'kupodb',
                    'identifier' => '66e48e95',
                    'language_code' => 'en',
                    'release' => 'opus-i',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.kupodb.com/tcg/cards/66e48e95?lang=en',
                        'organization' => 'KupoDB',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'final-fantasy-tcg-opus-i-en-66e48e95-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Chemist']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'elements' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'ice']]],
                            'job' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Standard Unit']]],
                            'universe_categories' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'FFT']]],
                            'cp_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'CP', 'quantity' => '2']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'backup']]],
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
                                                'text' => 'When Chemist enters the field, choose 1 Forward. It cannot be broken this turn.',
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
            'final-fantasy-tcg-opus-i-en-a5af9019' => [
                'number' => '1-158H',
                'rarity' => 'hero',
                'name' => 'Cloud of Darkness',
                'artist' => 'Tetsuya Nomura',
                'card' => 'final-fantasy-tcg-1-158h',
                'traits' => ['finish' => 'Non-Foil'],
                'source_identity' => [
                    'provider' => 'kupodb',
                    'identifier' => 'a5af9019',
                    'language_code' => 'en',
                    'release' => 'opus-i',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.kupodb.com/tcg/cards/a5af9019?lang=en',
                        'organization' => 'KupoDB',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'final-fantasy-tcg-opus-i-en-a5af9019-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Cloud of Darkness']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'elements' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'water']]],
                            'job' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Wraith']]],
                            'universe_categories' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => 'DFF'], ['language_code' => 'en', 'text' => 'III']],
                            ],
                            'cp_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'CP', 'quantity' => '6']],
                            ],
                            'power' => ['status' => 'known', 'value' => '7000'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'forward']]],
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
                                                'text' => 'When Cloud of Darkness enters the field, each Player selects 1 Forward he/she controls. All the Forwards that were not selected are put into the Break Zone.',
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
            'final-fantasy-tcg-opus-i-en-f02c2444' => [
                'number' => '1-048C',
                'rarity' => 'common',
                'name' => 'Devout',
                'artist' => 'Akihiko Yoshida',
                'card' => 'final-fantasy-tcg-1-048c',
                'traits' => ['finish' => 'Non-Foil'],
                'source_identity' => [
                    'provider' => 'kupodb',
                    'identifier' => 'f02c2444',
                    'language_code' => 'en',
                    'release' => 'opus-i',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.kupodb.com/tcg/cards/f02c2444?lang=en',
                        'organization' => 'KupoDB',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'final-fantasy-tcg-opus-i-en-f02c2444-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Devout']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'elements' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'ice']]],
                            'job' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Standard Unit']]],
                            'universe_categories' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'III']]],
                            'cp_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'CP', 'quantity' => '4']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'backup']]],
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
                                                'text' => '{dullicon}, put Devout into the Break Zone: Choose 1 Forward of cost 4 or less from your Break Zone. Play it onto the field. You can only use this ability during your turn.',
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
            'final-fantasy-tcg-opus-i-en-6d4ff1c7' => [
                'number' => '1-057R',
                'rarity' => 'rare',
                'name' => 'Duke Larg',
                'card' => 'final-fantasy-tcg-1-057r',
                'traits' => ['finish' => 'Non-Foil'],
                'source_identity' => [
                    'provider' => 'kupodb',
                    'identifier' => '6d4ff1c7',
                    'language_code' => 'en',
                    'release' => 'opus-i',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.kupodb.com/tcg/cards/6d4ff1c7?lang=en',
                        'organization' => 'KupoDB',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'final-fantasy-tcg-opus-i-en-6d4ff1c7-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Duke Larg']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'elements' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'ice']]],
                            'job' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Duke']]],
                            'universe_categories' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'FFT']]],
                            'cp_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'CP', 'quantity' => '3']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'backup']]],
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
                                            ['language_code' => 'en', 'text' => 'The Ice Forwards you control gain +1000 power.'],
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
            'final-fantasy-tcg-opus-i-en-52be034b' => [
                'number' => '1-020R',
                'rarity' => 'rare',
                'name' => 'Fang',
                'artist' => 'Tetsuya Nomura',
                'card' => 'final-fantasy-tcg-1-020r',
                'traits' => ['finish' => 'Non-Foil'],
                'source_identity' => [
                    'provider' => 'kupodb',
                    'identifier' => '52be034b',
                    'language_code' => 'en',
                    'release' => 'opus-i',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.kupodb.com/tcg/cards/52be034b?lang=en',
                        'organization' => 'KupoDB',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'final-fantasy-tcg-opus-i-en-52be034b-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Fang']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'elements' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'fire']]],
                            'job' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Commando']]],
                            'universe_categories' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'XIII']]],
                            'cp_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'CP', 'quantity' => '4']],
                            ],
                            'power' => ['status' => 'known', 'value' => '7000'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'forward']]],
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
                                                'text' => 'The cost required to cast [Card Name (Bahamut)] is reduced by 2 (it cannot become 0).',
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
                                                'text' => 'When Fang attacks, Fang gains *First Strike* until the end of the turn.',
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
            'final-fantasy-tcg-opus-i-en-43354012' => [
                'number' => '1-022R',
                'rarity' => 'rare',
                'name' => 'Firion',
                'artist' => 'Tetsuya Nomura',
                'card' => 'final-fantasy-tcg-1-022r',
                'traits' => ['finish' => 'Non-Foil'],
                'source_identity' => [
                    'provider' => 'kupodb',
                    'identifier' => '43354012',
                    'language_code' => 'en',
                    'release' => 'opus-i',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.kupodb.com/tcg/cards/43354012?lang=en',
                        'organization' => 'KupoDB',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'final-fantasy-tcg-opus-i-en-43354012-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Firion']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'elements' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'fire']]],
                            'job' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Warrior']]],
                            'universe_categories' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => 'DFF'], ['language_code' => 'en', 'text' => 'II']],
                            ],
                            'cp_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'CP', 'quantity' => '4']],
                            ],
                            'power' => ['status' => 'known', 'value' => '7000'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'forward']]],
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
                                                'text' => '{1}: Firion gains *First Strike* until the end of the turn.',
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
                                            ['language_code' => 'en', 'text' => '{1}: Firion gains *Brave* until the end of the turn.'],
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
                                        'value' => [['language_code' => 'en', 'text' => '{2}: Choose 1 Forward. Deal it 1000 damage.']],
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
                                                'text' => '{2}: Firion gains +1000 power until the end of the turn.',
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
            'final-fantasy-tcg-opus-i-en-18eeff7e' => [
                'number' => '1-117R',
                'rarity' => 'rare',
                'name' => 'Hecatoncheir',
                'artist' => 'Tetsuya Nomura',
                'card' => 'final-fantasy-tcg-1-117r',
                'traits' => ['finish' => 'Non-Foil'],
                'source_identity' => [
                    'provider' => 'kupodb',
                    'identifier' => '18eeff7e',
                    'language_code' => 'en',
                    'release' => 'opus-i',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.kupodb.com/tcg/cards/18eeff7e?lang=en',
                        'organization' => 'KupoDB',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'final-fantasy-tcg-opus-i-en-18eeff7e-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Hecatoncheir']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'elements' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'earth']]],
                            'universe_categories' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'XIII']]],
                            'cp_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'CP', 'quantity' => '3']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'summon']]],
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
                                            ['language_code' => 'en', 'text' => 'Choose 1 Backup of cost 3 or more. Break it.'],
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
            'final-fantasy-tcg-opus-i-en-30a32f48' => [
                'number' => '1-004C',
                'rarity' => 'common',
                'name' => 'Ifrit',
                'card' => 'final-fantasy-tcg-1-004c',
                'traits' => ['finish' => 'Non-Foil'],
                'source_identity' => [
                    'provider' => 'kupodb',
                    'identifier' => '30a32f48',
                    'language_code' => 'en',
                    'release' => 'opus-i',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.kupodb.com/tcg/cards/30a32f48?lang=en',
                        'organization' => 'KupoDB',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'final-fantasy-tcg-opus-i-en-30a32f48-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Ifrit']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'elements' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'fire']]],
                            'universe_categories' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'FFT']]],
                            'cp_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'CP', 'quantity' => '1']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'summon']]],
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
                                                'text' => 'EX BURST Choose 1 Forward. Deal it 4000 damage.',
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
            'final-fantasy-tcg-opus-i-en-8d1ac61c' => [
                'number' => '1-059R',
                'rarity' => 'rare',
                'name' => 'Laguna',
                'artist' => 'Tetsuya Nomura',
                'card' => 'final-fantasy-tcg-1-059r',
                'traits' => ['finish' => 'Non-Foil'],
                'source_identity' => [
                    'provider' => 'kupodb',
                    'identifier' => '8d1ac61c',
                    'language_code' => 'en',
                    'release' => 'opus-i',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.kupodb.com/tcg/cards/8d1ac61c?lang=en',
                        'organization' => 'KupoDB',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'final-fantasy-tcg-opus-i-en-8d1ac61c-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Laguna']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'elements' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'ice']]],
                            'job' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Marksman']]],
                            'universe_categories' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => 'DFF'], ['language_code' => 'en', 'text' => 'VIII']],
                            ],
                            'cp_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'CP', 'quantity' => '4']],
                            ],
                            'power' => ['status' => 'known', 'value' => '7000'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'forward']]],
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
                                                'text' => 'EX BURST When Laguna enters the field, choose 1 Forward opponent controls. *Dull* it. If you control [Card Name (Squall)], *Freeze* this forward also.',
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
                                                'text' => 'If you control [Card Name (Squall)], Laguna gains +2000 power.',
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
            'final-fantasy-tcg-opus-i-en-47edd65a' => [
                'number' => '1-030R',
                'rarity' => 'rare',
                'name' => 'Lebreau',
                'artist' => 'Tetsuya Nomura',
                'card' => 'final-fantasy-tcg-1-030r',
                'traits' => ['finish' => 'Non-Foil'],
                'source_identity' => [
                    'provider' => 'kupodb',
                    'identifier' => '47edd65a',
                    'language_code' => 'en',
                    'release' => 'opus-i',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.kupodb.com/tcg/cards/47edd65a?lang=en',
                        'organization' => 'KupoDB',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'final-fantasy-tcg-opus-i-en-47edd65a-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Lebreau']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'elements' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'fire']]],
                            'job' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'NORA']]],
                            'universe_categories' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'XIII']]],
                            'cp_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'CP', 'quantity' => '3']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'backup']]],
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
                                            ['language_code' => 'en', 'text' => 'The Fire Forwards you control gain +1000 power.'],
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
            'final-fantasy-tcg-opus-i-en-9870c657' => [
                'number' => '1-024C',
                'rarity' => 'common',
                'name' => 'Magus',
                'artist' => 'Akihiko Yoshida',
                'card' => 'final-fantasy-tcg-1-024c',
                'traits' => ['finish' => 'Non-Foil'],
                'source_identity' => [
                    'provider' => 'kupodb',
                    'identifier' => '9870c657',
                    'language_code' => 'en',
                    'release' => 'opus-i',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.kupodb.com/tcg/cards/9870c657?lang=en',
                        'organization' => 'KupoDB',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'final-fantasy-tcg-opus-i-en-9870c657-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Magus']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'elements' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'fire']]],
                            'job' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Standard Unit']]],
                            'universe_categories' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'III']]],
                            'cp_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'CP', 'quantity' => '3']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'backup']]],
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
                                                'text' => 'When Magus enters the field, deal 3000 damage to all the Forwards opponent controls.',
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
            'final-fantasy-tcg-opus-i-en-97e4813b' => [
                'number' => '1-186L',
                'rarity' => 'legend',
                'name' => 'Sephiroth',
                'artist' => 'Tetsuya Nomura',
                'card' => 'final-fantasy-tcg-1-186l',
                'traits' => ['finish' => 'Non-Foil'],
                'source_identity' => [
                    'provider' => 'kupodb',
                    'identifier' => '97e4813b',
                    'language_code' => 'en',
                    'release' => 'opus-i',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.kupodb.com/tcg/cards/97e4813b?lang=en',
                        'organization' => 'KupoDB',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'final-fantasy-tcg-opus-i-en-97e4813b-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Sephiroth']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'elements' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'dark']]],
                            'job' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'War Hero']]],
                            'universe_categories' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => 'DFF'], ['language_code' => 'en', 'text' => 'VII']],
                            ],
                            'cp_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'CP', 'quantity' => '8']],
                            ],
                            'power' => ['status' => 'known', 'value' => '8000'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'forward']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => '*First Strike*']]],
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
                                                'text' => 'When Sephiroth enters the field, choose 1 Backup. Break it.',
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
            'final-fantasy-tcg-opus-i-en-53e19144' => [
                'number' => '1-001H',
                'rarity' => 'hero',
                'name' => 'Auron',
                'artist' => 'Tetsuya Nomura',
                'card' => 'final-fantasy-tcg-1-001h',
                'traits' => ['finish' => 'Non-Foil'],
                'source_identity' => [
                    'provider' => 'kupodb',
                    'identifier' => '53e19144',
                    'language_code' => 'en',
                    'release' => 'opus-i',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.kupodb.com/tcg/cards/53e19144?lang=en',
                        'organization' => 'KupoDB',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'final-fantasy-tcg-opus-i-en-53e19144-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Auron']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'elements' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'fire']]],
                            'job' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Guardian']]],
                            'universe_categories' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'X']]],
                            'cp_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'CP', 'quantity' => '6']],
                            ],
                            'power' => ['status' => 'known', 'value' => '9000'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'forward']]],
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
                                                'text' => 'When Auron deals damage to your opponent, you may play 1 Fire Backup from your hand onto the field *dull*.',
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
            'final-fantasy-tcg-opus-i-en-9e422191' => [
                'number' => '1-005R',
                'rarity' => 'rare',
                'name' => 'Warrior of Light',
                'artist' => 'Tetsuya Nomura',
                'card' => 'final-fantasy-tcg-1-005r',
                'traits' => ['finish' => 'Non-Foil'],
                'source_identity' => [
                    'provider' => 'kupodb',
                    'identifier' => '9e422191',
                    'language_code' => 'en',
                    'release' => 'opus-i',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.kupodb.com/tcg/cards/9e422191?lang=en',
                        'organization' => 'KupoDB',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'final-fantasy-tcg-opus-i-en-9e422191-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Warrior of Light']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'elements' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'fire']]],
                            'job' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Warrior']]],
                            'universe_categories' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => 'DFF'], ['language_code' => 'en', 'text' => 'I']],
                            ],
                            'cp_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'CP', 'quantity' => '2']],
                            ],
                            'power' => ['status' => 'known', 'value' => '5000'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'forward']]],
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
                                                'text' => 'If Warrior of Light deals damage to a Forward of cost 4 or more, double the damage instead.',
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
            'final-fantasy-tcg-opus-i-en-3a5dae22' => [
                'number' => '1-007R',
                'rarity' => 'rare',
                'name' => 'Gadot',
                'artist' => 'Tetsuya Nomura',
                'card' => 'final-fantasy-tcg-1-007r',
                'traits' => ['finish' => 'Non-Foil'],
                'source_identity' => [
                    'provider' => 'kupodb',
                    'identifier' => '3a5dae22',
                    'language_code' => 'en',
                    'release' => 'opus-i',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.kupodb.com/tcg/cards/3a5dae22?lang=en',
                        'organization' => 'KupoDB',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'final-fantasy-tcg-opus-i-en-3a5dae22-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Gadot']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'elements' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'fire']]],
                            'job' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'NORA']]],
                            'universe_categories' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'XIII']]],
                            'cp_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'CP', 'quantity' => '2']],
                            ],
                            'power' => ['status' => 'known', 'value' => '4000'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'forward']]],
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
                                                'text' => 'When Gadot enters the field, you may play 1 Fire Forward of cost 2 or less from your hand onto the field.',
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
                                                'text' => 'When Gadot enters the field, all the Forwards you control gain +1000 power until the end of the turn.',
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
            'final-fantasy-tcg-opus-i-en-f73b1c03' => [
                'number' => '1-009C',
                'rarity' => 'common',
                'name' => 'Cloud',
                'artist' => 'Tetsuya Nomura',
                'card' => 'final-fantasy-tcg-1-009c',
                'traits' => ['finish' => 'Non-Foil'],
                'source_identity' => [
                    'provider' => 'kupodb',
                    'identifier' => 'f73b1c03',
                    'language_code' => 'en',
                    'release' => 'opus-i',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.kupodb.com/tcg/cards/f73b1c03?lang=en',
                        'organization' => 'KupoDB',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'final-fantasy-tcg-opus-i-en-f73b1c03-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Cloud']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'elements' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'fire']]],
                            'job' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'SOLDIER']]],
                            'universe_categories' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'VII']]],
                            'cp_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'CP', 'quantity' => '2']],
                            ],
                            'power' => ['status' => 'known', 'value' => '5000'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'forward']]],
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
                                                'text' => 'If you control a [Category (VII)] Forward other than Cloud, Cloud gains +2000 power.',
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
                                                'text' => 'When Cloud enters the field, choose 1 Forward opponent controls. Deal it 2000 damage.',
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
        'parent' => ['final-fantasy-tcg', 'opus', 'opus-i', 'de'],
        'definitions' => [
            'final-fantasy-tcg-1-001h' => $sharedDefinitions['final-fantasy-tcg-1-001h'],
            'final-fantasy-tcg-1-023r' => $sharedDefinitions['final-fantasy-tcg-1-023r'],
        ],
        'printings' => [
            'final-fantasy-tcg-opus-i-de-53e19144' => [
                'number' => '1-001H',
                'rarity' => 'Hero',
                'name' => 'Auron',
                'artist' => 'Tetsuya Nomura',
                'card' => 'final-fantasy-tcg-1-001h',
                'traits' => ['finish' => 'Non-Foil'],
                'source_identity' => [
                    'provider' => 'kupodb',
                    'identifier' => '53e19144',
                    'language_code' => 'de',
                    'release' => 'opus-i',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.kupodb.com/tcg/cards/53e19144?lang=de',
                        'organization' => 'KupoDB',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'final-fantasy-tcg-opus-i-de-53e19144-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'de', 'text' => 'Auron']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'elements' => ['status' => 'known', 'value' => [['language_code' => 'de', 'text' => 'fire']]],
                            'job' => ['status' => 'known', 'value' => [['language_code' => 'de', 'text' => 'Leibgarde']]],
                            'universe_categories' => ['status' => 'known', 'value' => [['language_code' => 'de', 'text' => 'X']]],
                            'cp_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'CP', 'quantity' => '6']],
                            ],
                            'power' => ['status' => 'known', 'value' => '9000'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'de', 'text' => 'Stürmer']]],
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
                                                'text' => 'Wenn Auron einem Gegner Schaden zufügt, kannst du 1 Feuer-Unterstützer von deiner Hand in *dull* auf das Spielfeld bringen.',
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
            'final-fantasy-tcg-opus-i-de-1b193ea4' => [
                'number' => '1-023R',
                'rarity' => 'Rare',
                'name' => 'Brynhildur',
                'artist' => 'Tetsuya Nomura',
                'card' => 'final-fantasy-tcg-1-023r',
                'traits' => ['finish' => 'Non-Foil'],
                'source_identity' => [
                    'provider' => 'kupodb',
                    'identifier' => '1b193ea4',
                    'language_code' => 'de',
                    'release' => 'opus-i',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.kupodb.com/tcg/cards/1b193ea4?lang=de',
                        'organization' => 'KupoDB',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'final-fantasy-tcg-opus-i-de-1b193ea4-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'de', 'text' => 'Brynhildur']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'elements' => ['status' => 'known', 'value' => [['language_code' => 'de', 'text' => 'fire']]],
                            'universe_categories' => ['status' => 'known', 'value' => [['language_code' => 'de', 'text' => 'XIII']]],
                            'cp_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'CP', 'quantity' => '3']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'de', 'text' => 'Beschwörung']]],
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
                                                'text' => 'EX BURST Wähle 1 Stürmer aus. Füge diesem 7000 Schaden zu.',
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
        'parent' => ['final-fantasy-tcg', 'opus', 'opus-i', 'it'],
        'definitions' => [
            'final-fantasy-tcg-1-001h' => $sharedDefinitions['final-fantasy-tcg-1-001h'],
            'final-fantasy-tcg-1-080h' => $sharedDefinitions['final-fantasy-tcg-1-080h'],
        ],
        'printings' => [
            'final-fantasy-tcg-opus-i-it-53e19144' => [
                'number' => '1-001H',
                'rarity' => 'Eroe',
                'name' => 'Auron',
                'artist' => 'Tetsuya Nomura',
                'card' => 'final-fantasy-tcg-1-001h',
                'traits' => ['finish' => 'Non-Foil'],
                'source_identity' => [
                    'provider' => 'kupodb',
                    'identifier' => '53e19144',
                    'language_code' => 'it',
                    'release' => 'opus-i',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.kupodb.com/tcg/cards/53e19144?lang=it',
                        'organization' => 'KupoDB',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'final-fantasy-tcg-opus-i-it-53e19144-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'it', 'text' => 'Auron']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'elements' => ['status' => 'known', 'value' => [['language_code' => 'it', 'text' => 'fire']]],
                            'job' => ['status' => 'known', 'value' => [['language_code' => 'it', 'text' => 'Guardiano']]],
                            'universe_categories' => ['status' => 'known', 'value' => [['language_code' => 'it', 'text' => 'X']]],
                            'cp_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'CP', 'quantity' => '6']],
                            ],
                            'power' => ['status' => 'known', 'value' => '9000'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'it', 'text' => 'Avanguardia']]],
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
                                                'text' => 'Quando Auron infligge danni al tuo avversario, puoi giocare 1 Retroguardia Fuoco dalla tua mano sul terreno in *dull*.',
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
            'final-fantasy-tcg-opus-i-it-4a0616ef' => [
                'number' => '1-080H',
                'rarity' => 'Eroe',
                'name' => 'Bartz',
                'artist' => 'Tetsuya Nomura',
                'card' => 'final-fantasy-tcg-1-080h',
                'traits' => ['finish' => 'Non-Foil'],
                'source_identity' => [
                    'provider' => 'kupodb',
                    'identifier' => '4a0616ef',
                    'language_code' => 'it',
                    'release' => 'opus-i',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.kupodb.com/tcg/cards/4a0616ef?lang=it',
                        'organization' => 'KupoDB',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'final-fantasy-tcg-opus-i-it-4a0616ef-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'it', 'text' => 'Bartz']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'elements' => ['status' => 'known', 'value' => [['language_code' => 'it', 'text' => 'wind']]],
                            'job' => ['status' => 'known', 'value' => [['language_code' => 'it', 'text' => 'Viaggiatore']]],
                            'universe_categories' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'it', 'text' => 'DFF'], ['language_code' => 'it', 'text' => 'V']],
                            ],
                            'cp_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'CP', 'quantity' => '5']],
                            ],
                            'power' => ['status' => 'known', 'value' => '9000'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'it', 'text' => 'Avanguardia']]],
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
                                                'text' => 'EX BURST Quando Bartz viene messo sul terreno, attiva tutti i Personaggi Aria che controlli.',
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
        'parent' => ['final-fantasy-tcg', 'opus', 'opus-i', 'es'],
        'definitions' => [
            'final-fantasy-tcg-1-001h' => $sharedDefinitions['final-fantasy-tcg-1-001h'],
            'final-fantasy-tcg-1-130c' => $sharedDefinitions['final-fantasy-tcg-1-130c'],
        ],
        'printings' => [
            'final-fantasy-tcg-opus-i-es-53e19144' => [
                'number' => '1-001H',
                'rarity' => 'Heroica',
                'name' => 'Auron',
                'artist' => 'Tetsuya Nomura',
                'card' => 'final-fantasy-tcg-1-001h',
                'traits' => ['finish' => 'Non-Foil'],
                'source_identity' => [
                    'provider' => 'kupodb',
                    'identifier' => '53e19144',
                    'language_code' => 'es',
                    'release' => 'opus-i',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.kupodb.com/tcg/cards/53e19144?lang=es',
                        'organization' => 'KupoDB',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'final-fantasy-tcg-opus-i-es-53e19144-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'es', 'text' => 'Auron']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'elements' => ['status' => 'known', 'value' => [['language_code' => 'es', 'text' => 'fire']]],
                            'job' => ['status' => 'known', 'value' => [['language_code' => 'es', 'text' => 'Guardián']]],
                            'universe_categories' => ['status' => 'known', 'value' => [['language_code' => 'es', 'text' => 'X']]],
                            'cp_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'CP', 'quantity' => '6']],
                            ],
                            'power' => ['status' => 'known', 'value' => '9000'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'es', 'text' => 'Delantero']]],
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
                                                'text' => 'Cuando Auron inflige daño a tu oponente, puedes jugar 1 Apoyo Fuego de tu mano al terreno de juego en *dull*.',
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
            'final-fantasy-tcg-opus-i-es-c63346c4' => [
                'number' => '1-130C',
                'rarity' => 'Común',
                'name' => 'Mago negro',
                'card' => 'final-fantasy-tcg-1-130c',
                'traits' => ['finish' => 'Non-Foil'],
                'source_identity' => [
                    'provider' => 'kupodb',
                    'identifier' => 'c63346c4',
                    'language_code' => 'es',
                    'release' => 'opus-i',
                    'finish' => 'nonfoil',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.kupodb.com/tcg/cards/c63346c4?lang=es',
                        'organization' => 'KupoDB',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'final-fantasy-tcg-opus-i-es-c63346c4-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'es', 'text' => 'Mago negro']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'elements' => ['status' => 'known', 'value' => [['language_code' => 'es', 'text' => 'lightning']]],
                            'job' => ['status' => 'known', 'value' => [['language_code' => 'es', 'text' => 'Soldado']]],
                            'universe_categories' => ['status' => 'known', 'value' => [['language_code' => 'es', 'text' => 'FFT']]],
                            'cp_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'CP', 'quantity' => '2']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'es', 'text' => 'Apoyo']]],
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
                                                'text' => '{lightningicon}{lightningicon}{dullicon}, pon Mago Negro en la Break Zone: Elige 1 Delantero dañado. Rómpelo.',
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
        'parent' => ['final-fantasy-tcg', 'opus', 'opus-i', 'ja'],
        'definitions' => [
            'final-fantasy-tcg-1-001h' => $sharedDefinitions['final-fantasy-tcg-1-001h'],
            'final-fantasy-tcg-1-005r' => $sharedDefinitions['final-fantasy-tcg-1-005r'],
        ],
        'printings' => [
            'final-fantasy-tcg-opus-i-ja-1-001h' => [
                'number' => '1-001H',
                'rarity' => 'Hero',
                'name' => 'アーロン',
                'artist' => 'TETSUYA NOMURA',
                'card' => 'final-fantasy-tcg-1-001h',
                'source_identity' => [
                    'provider' => 'square-enix',
                    'identifier' => '1-001H',
                    'language_code' => 'ja',
                    'release' => 'opus-i',
                ],
                'sources' => [
                    [
                        'url' => 'https://www.square-enix-shop.com/jp/ff-tcg/card/data/search_card.txt',
                        'organization' => 'Square Enix',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'final-fantasy-tcg-opus-i-ja-1-001h-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'ja', 'text' => 'アーロン']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'elements' => ['status' => 'known', 'value' => [['language_code' => 'ja', 'text' => '火']]],
                            'job' => ['status' => 'known', 'value' => [['language_code' => 'ja', 'text' => 'ガード']]],
                            'universe_categories' => ['status' => 'known', 'value' => [['language_code' => 'ja', 'text' => 'X']]],
                            'cp_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'CP', 'quantity' => '6']],
                            ],
                            'power' => ['status' => 'known', 'value' => '9000'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'ja', 'text' => 'フォワード']]],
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
                                                'text' => 'アーロンが対戦相手にダメージを与えたとき、手札から火属性のバックアップ1枚をフィールドに出してもよい(バックアップはダル状態でフィールドに出る)。',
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
            'final-fantasy-tcg-opus-i-ja-1-005r' => [
                'number' => '1-005R',
                'rarity' => 'Rare',
                'name' => 'ウォーリアオブライト',
                'artist' => 'TETSUYA NOMURA',
                'card' => 'final-fantasy-tcg-1-005r',
                'source_identity' => [
                    'provider' => 'square-enix',
                    'identifier' => '1-005R',
                    'language_code' => 'ja',
                    'release' => 'opus-i',
                ],
                'sources' => [
                    [
                        'url' => 'https://www.square-enix-shop.com/jp/ff-tcg/card/data/search_card.txt',
                        'organization' => 'Square Enix',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'final-fantasy-tcg-opus-i-ja-1-005r-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'ja', 'text' => 'ウォーリアオブライト']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'elements' => ['status' => 'known', 'value' => [['language_code' => 'ja', 'text' => '火']]],
                            'job' => ['status' => 'known', 'value' => [['language_code' => 'ja', 'text' => '戦士']]],
                            'universe_categories' => ['status' => 'known', 'value' => [['language_code' => 'ja', 'text' => 'DFF']]],
                            'cp_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'CP', 'quantity' => '2']],
                            ],
                            'power' => ['status' => 'known', 'value' => '5000'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'ja', 'text' => 'フォワード']]],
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
                                            ['language_code' => 'ja', 'text' => 'ウォーリアオブライトがコスト4以上のフォワードにダメージを与える場合、代わりにそのダメージは2倍になる。'],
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
        'parent' => ['final-fantasy-tcg', 'opus', 'opus-i', 'zh-Hans'],
        'definitions' => [
            'final-fantasy-tcg-1-001h' => $sharedDefinitions['final-fantasy-tcg-1-001h'],
            'final-fantasy-tcg-1-007r' => $sharedDefinitions['final-fantasy-tcg-1-007r'],
        ],
        'printings' => [
            'final-fantasy-tcg-opus-i-zh-hans-1-001h' => [
                'number' => '1-001H',
                'rarity' => 'Hero',
                'name' => '奥隆',
                'artist' => 'TETSUYA NOMURA',
                'card' => 'final-fantasy-tcg-1-001h',
                'source_identity' => [
                    'provider' => 'square-enix',
                    'identifier' => '1-001H',
                    'language_code' => 'zh-Hans',
                    'release' => 'opus-i',
                ],
                'sources' => [
                    [
                        'url' => 'https://ff-tcg.square-enix.net.cn/card/data/search_card.txt',
                        'organization' => 'Square Enix',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'final-fantasy-tcg-opus-i-zh-hans-1-001h-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'zh-Hans', 'text' => '奥隆']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'elements' => ['status' => 'known', 'value' => [['language_code' => 'zh-Hans', 'text' => '火']]],
                            'job' => ['status' => 'known', 'value' => [['language_code' => 'zh-Hans', 'text' => '护卫']]],
                            'universe_categories' => ['status' => 'known', 'value' => [['language_code' => 'zh-Hans', 'text' => 'X']]],
                            'cp_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'CP', 'quantity' => '6']],
                            ],
                            'power' => ['status' => 'known', 'value' => '9000'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'zh-Hans', 'text' => '前锋']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'zh-Hans', 'text' => '当奥隆给予对手伤害时，可从手牌中取1张火属性的后卫，以休止状态进场。']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'final-fantasy-tcg-opus-i-zh-hans-1-007r' => [
                'number' => '1-007R',
                'rarity' => 'Rare',
                'name' => '卡多',
                'artist' => 'TETSUYA NOMURA',
                'card' => 'final-fantasy-tcg-1-007r',
                'source_identity' => [
                    'provider' => 'square-enix',
                    'identifier' => '1-007R',
                    'language_code' => 'zh-Hans',
                    'release' => 'opus-i',
                ],
                'sources' => [
                    [
                        'url' => 'https://ff-tcg.square-enix.net.cn/card/data/search_card.txt',
                        'organization' => 'Square Enix',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'final-fantasy-tcg-opus-i-zh-hans-1-007r-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'zh-Hans', 'text' => '卡多']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'elements' => ['status' => 'known', 'value' => [['language_code' => 'zh-Hans', 'text' => '火']]],
                            'job' => ['status' => 'known', 'value' => [['language_code' => 'zh-Hans', 'text' => '诺拉']]],
                            'universe_categories' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'zh-Hans', 'text' => 'XIII']],
                            ],
                            'cp_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'CP', 'quantity' => '2']],
                            ],
                            'power' => ['status' => 'known', 'value' => '4000'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'zh-Hans', 'text' => '前锋']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'zh-Hans', 'text' => '卡多进场时，可从手牌中取1张消耗在2或以下的火属性前锋进场。']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'zh-Hans', 'text' => '卡多进场时，在回合结束前你控制的所有前锋的力量+1000。']],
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
