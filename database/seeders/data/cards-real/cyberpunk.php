<?php

// Définitions mécaniques réutilisées dans plusieurs éditions de ce jeu.
$sharedDefinitions = [
    'cyberpunk-v-streetkid' => [
        'name' => 'V',
        'subtitle' => 'Streetkid',
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://cyberpunktcg.com/cards/v-streetkid',
                'organization' => 'WeirdCo / CD PROJEKT',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
            ],
        ],
        'fields' => [
            'category' => 'Legend',
            'tags' => ['Merc'],
            'ram' => 2,
            'cost' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '5']],
            'power' => '6',
            'colors' => ['Red'],
            'sell_tag' => true,
        ],
        'abilities' => [
            'block-1' => [
                'kind' => 'keyword',
                'name' => 'CALL',
                'reference_text' => 'Trash 3. Then, add 1 BRAINDANCE Program from your trash to your hand.',
            ],
            'block-2' => [
                'kind' => 'keyword',
                'name' => 'GO SOLO',
                'reference_text' => '(Pay this Legend\'s cost to play it as a ready Unit. It can attack this turn. If it leaves the field, remove it from the game.)',
            ],
        ],
        'external_references' => [['kind' => 'weirdco-card', 'identifier' => '81a8dec7-9541-4020-93e1-7d798a57dcbc']],
    ],
];

return [
    [
        'parent' => ['cyberpunk', 'international', 'welcome-to-night-city', 'en'],
        'definitions' => [
            'cyberpunk-v-streetkid' => $sharedDefinitions['cyberpunk-v-streetkid'],
            'cyberpunk-royce-psycho-on-the-edge' => [
                'name' => 'Royce',
                'subtitle' => 'Psycho on the Edge',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/royce-psycho-on-the-edge',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'fields' => [
                    'category' => 'Legend',
                    'tags' => ['Maelstrom', 'Ganger'],
                    'ram' => 2,
                    'cost' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '6']],
                    'power' => '6',
                    'colors' => ['Red'],
                    'sell_tag' => true,
                ],
                'abilities' => [
                    'block-1' => [
                        'kind' => 'keyword',
                        'name' => 'GO SOLO',
                        'reference_text' => '(Pay this Legend\'s cost to play it as a ready Unit. It can attack this turn. If it leaves the field, remove it from the game.)',
                    ],
                    'block-2' => [
                        'kind' => 'ability',
                        'reference_text' => 'During your turn, this Legend has +2 power for each of its equipped Gear.',
                    ],
                ],
                'external_references' => [['kind' => 'weirdco-card', 'identifier' => '9e681d3e-cbfd-4c7b-a69a-72a83dc8b847']],
            ],
            'cyberpunk-adam-smasher-ender-of-legends' => [
                'name' => 'Adam Smasher',
                'subtitle' => 'Ender of Legends',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/adam-smasher-ender-of-legends',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'fields' => [
                    'category' => 'Legend',
                    'tags' => ['Arasaka', 'Merc'],
                    'ram' => 2,
                    'cost' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '9']],
                    'power' => '9',
                    'colors' => ['Red'],
                    'sell_tag' => true,
                ],
                'abilities' => [
                    'block-1' => [
                        'kind' => 'keyword',
                        'name' => 'GO SOLO',
                        'reference_text' => '(Pay this Legend\'s cost to play it as a ready Unit. It can attack this turn. If it leaves the field, remove it from the game.)',
                    ],
                    'block-2' => ['kind' => 'keyword', 'name' => 'PLAY', 'reference_text' => 'Defeat a rival Unit.'],
                ],
                'external_references' => [['kind' => 'weirdco-card', 'identifier' => 'eff41c12-b872-4101-9779-00e691532893']],
            ],
            'cyberpunk-dexter-deshawn-off-the-grid' => [
                'name' => 'Dexter DeShawn',
                'subtitle' => 'Off the Grid',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/dexter-deshawn-off-the-grid',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'fields' => ['category' => 'Legend', 'tags' => ['Fixer'], 'ram' => 2, 'colors' => ['Red'], 'sell_tag' => true],
                'abilities' => [
                    'block-1' => [
                        'kind' => 'keyword',
                        'name' => 'CALL',
                        'reference_text' => "Choose one effect.\n- Give a friendly Unit +2 power this turn.\n- Draw 1.",
                    ],
                    'block-2' => [
                        'kind' => 'ability',
                        'reference_text' => 'Increase a Gig by up to 2.',
                        'cost' => [['kind' => 'action', 'symbol' => 'Spend', 'quantity' => null]],
                    ],
                ],
                'external_references' => [['kind' => 'weirdco-card', 'identifier' => '91df478a-91d5-4d42-a624-4c20ec61121c']],
            ],
            'cyberpunk-johnny-silverhand-rocking-renegade' => [
                'name' => 'Johnny Silverhand',
                'subtitle' => 'Rocking Renegade',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/johnny-silverhand-rocking-renegade',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'fields' => [
                    'category' => 'Legend',
                    'tags' => ['Merc', 'Rocker', 'Samurai'],
                    'ram' => 2,
                    'colors' => ['Red'],
                    'sell_tag' => true,
                ],
                'abilities' => [
                    'block-1' => [
                        'kind' => 'ability',
                        'reference_text' => 'A friendly Unit can attack spent rival Units the turn it\'s played. If it\'s a ROCKER Unit, also give it +2 power this turn. This effect costs -1 €$ for each friendly Gig with 8+ value.',
                        'cost' => [
                            ['kind' => 'resource', 'symbol' => '€$', 'quantity' => '2'],
                            ['kind' => 'action', 'symbol' => 'Spend', 'quantity' => null],
                        ],
                    ],
                ],
                'external_references' => [['kind' => 'weirdco-card', 'identifier' => '56947a14-0b1e-4c3d-89e0-17839bcf4280']],
            ],
            'cyberpunk-japantown-jonin' => [
                'name' => 'Japantown Jonin',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/japantown-jonin',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'fields' => [
                    'category' => 'Unit',
                    'tags' => ['Tyger Claws'],
                    'ram' => 2,
                    'cost' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '2']],
                    'power' => '0',
                    'colors' => ['Red'],
                    'sell_tag' => false,
                ],
                'abilities' => [
                    'block-1' => [
                        'kind' => 'keyword',
                        'name' => 'PLAY',
                        'reference_text' => 'Give a friendly Unit +2 power this turn.',
                    ],
                    'block-2' => ['kind' => 'ability', 'reference_text' => '(Units with power 0 don\'t steal Gigs.)'],
                ],
                'external_references' => [['kind' => 'weirdco-card', 'identifier' => 'e8b0432c-4d2d-4464-9a00-f3626917a7f0']],
            ],
            'cyberpunk-ruthless-lowlife' => [
                'name' => 'Ruthless Lowlife',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/ruthless-lowlife',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'fields' => [
                    'category' => 'Unit',
                    'tags' => ['Ganger', 'Maelstrom'],
                    'ram' => 1,
                    'cost' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '2']],
                    'power' => '4',
                    'colors' => ['Red'],
                    'sell_tag' => false,
                ],
                'abilities' => [
                    'block-1' => [
                        'kind' => 'ability',
                        'reference_text' => 'This Unit can only attack rival Units. (It can\'t attack Gig areas.)',
                    ],
                ],
                'external_references' => [['kind' => 'weirdco-card', 'identifier' => 'fee335a7-2546-48a5-9bb8-b0886014ce66']],
            ],
            'cyberpunk-la-llorona-ghost-of-the-past' => [
                'name' => 'La Llorona',
                'subtitle' => 'Ghost of the Past',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/la-llorona-ghost-of-the-past',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'fields' => [
                    'category' => 'Unit',
                    'tags' => ['Ganger', 'Valentino'],
                    'ram' => 1,
                    'cost' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '3']],
                    'power' => '3',
                    'colors' => ['Red'],
                    'sell_tag' => false,
                ],
                'abilities' => [
                    'block-1' => [
                        'kind' => 'keyword',
                        'name' => 'BLOCKER',
                        'reference_text' => '(You may spend this Unit to redirect a rival Unit\'s attack to it instead.)',
                    ],
                    'block-2' => ['kind' => 'ability', 'reference_text' => 'When this Unit uses {Blocker}, increase a Gig by up to 3.'],
                ],
                'external_references' => [['kind' => 'weirdco-card', 'identifier' => '1b516742-cdf3-4597-8ba1-be787240ab3b']],
            ],
            'cyberpunk-swordwise-huscle' => [
                'name' => 'Swordwise Huscle',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/swordwise-huscle',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'fields' => [
                    'category' => 'Unit',
                    'tags' => ['Merc'],
                    'ram' => 2,
                    'cost' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '3']],
                    'power' => '3',
                    'colors' => ['Red'],
                    'sell_tag' => false,
                ],
                'abilities' => [
                    'block-1' => ['kind' => 'keyword', 'name' => 'ATTACK', 'reference_text' => 'If this Unit has power 5+, draw 1.'],
                ],
                'external_references' => [['kind' => 'weirdco-card', 'identifier' => '3c4e7fcb-933d-4712-9ce7-6052a14f8e94']],
            ],
            'cyberpunk-valentino-guerrera' => [
                'name' => 'Valentino Guerrera',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/valentino-guerrera',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'fields' => [
                    'category' => 'Unit',
                    'tags' => ['Ganger', 'Valentino'],
                    'ram' => 2,
                    'cost' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '3']],
                    'power' => '4',
                    'colors' => ['Red'],
                    'sell_tag' => false,
                ],
                'abilities' => [
                    'block-1' => [
                        'kind' => 'ability',
                        'reference_text' => 'If you have more ☆ (Street Cred) than a Rival, this Unit can attack ready Units with {Blocker}.',
                    ],
                ],
                'external_references' => [['kind' => 'weirdco-card', 'identifier' => '5cf0c12a-814e-4801-8171-7fe8c09fad21']],
            ],
            'cyberpunk-6th-street-recruits' => [
                'name' => '6th Street Recruits',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/6th-street-recruits',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'fields' => [
                    'category' => 'Unit',
                    'tags' => ['6th Street', 'Ganger'],
                    'ram' => 1,
                    'cost' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '4']],
                    'power' => '6',
                    'colors' => ['Red'],
                    'sell_tag' => false,
                ],
                'abilities' => [
                    'block-1' => [
                        'kind' => 'ability',
                        'reference_text' => 'When a friendly Unit steals a d6, increase a Gig by up to 6.',
                    ],
                ],
                'external_references' => [['kind' => 'weirdco-card', 'identifier' => 'e48c9d39-ef27-4b8f-8690-d75c3a4807b0']],
            ],
            'cyberpunk-kerry-eurodyne-the-last-rockerboy' => [
                'name' => 'Kerry Eurodyne',
                'subtitle' => 'The Last Rockerboy',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/kerry-eurodyne-the-last-rockerboy',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'fields' => [
                    'category' => 'Unit',
                    'tags' => ['Rocker', 'Samurai'],
                    'ram' => 1,
                    'cost' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '4']],
                    'power' => '5',
                    'colors' => ['Red'],
                    'sell_tag' => false,
                ],
                'abilities' => [
                    'block-1' => [
                        'kind' => 'ability',
                        'reference_text' => 'If you control a Gig with 8+ value, draw 2.',
                        'cost' => [['kind' => 'action', 'symbol' => 'Spend', 'quantity' => null]],
                    ],
                ],
                'external_references' => [['kind' => 'weirdco-card', 'identifier' => '5c4d4058-9185-4305-9e8f-7eca41cf6674']],
            ],
            'cyberpunk-meredith-stout-stone-cold-corpo' => [
                'name' => 'Meredith Stout',
                'subtitle' => 'Stone Cold Corpo',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/meredith-stout-stone-cold-corpo',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'fields' => [
                    'category' => 'Unit',
                    'tags' => ['Corpo', 'Militech'],
                    'ram' => 1,
                    'cost' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '4']],
                    'power' => '5',
                    'colors' => ['Red'],
                    'sell_tag' => false,
                ],
                'abilities' => [
                    'block-1' => ['kind' => 'keyword', 'name' => 'BLOCKER'],
                    'block-2' => ['kind' => 'ability', 'reference_text' => 'This Unit has +2 power while fighting a Legend.'],
                    'block-3' => [
                        'kind' => 'ability',
                        'reference_text' => 'When a Rival adjusts or swaps 1 or more friendly Gigs, you may add a card from your trash to your hand.',
                    ],
                ],
                'external_references' => [['kind' => 'weirdco-card', 'identifier' => '21f68be2-c664-4ae0-a7ef-965a3a5a14c8']],
            ],
            'cyberpunk-chrome-fang' => [
                'name' => 'Chrome Fang',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/chrome-fang',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'fields' => [
                    'category' => 'Unit',
                    'tags' => ['Ganger', 'Netrunner', 'Tyger Claws'],
                    'ram' => 1,
                    'cost' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '5']],
                    'power' => '6',
                    'colors' => ['Red'],
                    'sell_tag' => false,
                ],
                'abilities' => [
                    'block-1' => [
                        'kind' => 'keyword',
                        'name' => 'PLAY',
                        'reference_text' => 'Until your next turn, rival Units can\'t steal friendly Gigs with value higher than their power.',
                    ],
                ],
                'external_references' => [['kind' => 'weirdco-card', 'identifier' => '3c4cf61f-c469-4ad6-a209-67e715f9d45b']],
            ],
            'cyberpunk-el-sombrero-n-la-venganza-lenta' => [
                'name' => 'El Sombrerón',
                'subtitle' => 'La Venganza Lenta',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/el-sombrero-n-la-venganza-lenta',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'fields' => [
                    'category' => 'Unit',
                    'tags' => ['Ganger', 'Valentino'],
                    'ram' => 4,
                    'cost' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '5']],
                    'power' => '4',
                    'colors' => ['Red'],
                    'sell_tag' => false,
                ],
                'abilities' => [
                    'block-1' => [
                        'kind' => 'keyword',
                        'name' => 'ATTACK',
                        'reference_text' => 'You may pay 2 €$. If you do, this Unit gains power equal to a friendly max Gig this turn.',
                    ],
                ],
                'external_references' => [['kind' => 'weirdco-card', 'identifier' => 'c688ca08-b3b7-441d-b161-78b9a63a8a9e']],
            ],
            'cyberpunk-royce-don-t-call-me-simon' => [
                'name' => 'Royce',
                'subtitle' => 'Don\'t Call Me Simon',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/royce-don-t-call-me-simon',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'fields' => [
                    'category' => 'Unit',
                    'tags' => ['Ganger', 'Maelstrom'],
                    'ram' => 2,
                    'cost' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '5']],
                    'power' => '4',
                    'colors' => ['Red'],
                    'sell_tag' => false,
                ],
                'abilities' => [
                    'block-1' => [
                        'kind' => 'keyword',
                        'name' => 'PLAY',
                        'reference_text' => 'Defeat a rival Unit with power 2 or less. If you have more ☆ (Street Cred) than a Rival, defeat a rival Unit with power 3 or less instead.',
                    ],
                ],
                'external_references' => [['kind' => 'weirdco-card', 'identifier' => '9e465b11-9743-4275-a71d-d701b059eef0']],
            ],
            'cyberpunk-screw-lovelorn-fool' => [
                'name' => 'Screw',
                'subtitle' => 'Lovelorn Fool',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/screw-lovelorn-fool',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'fields' => [
                    'category' => 'Unit',
                    'tags' => ['Ganger', 'Maelstrom'],
                    'ram' => 2,
                    'cost' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '5']],
                    'power' => '7',
                    'colors' => ['Red'],
                    'sell_tag' => false,
                ],
                'abilities' => [
                    'block-1' => [
                        'kind' => 'keyword',
                        'name' => 'DEFEATED',
                        'reference_text' => 'Add another Unit from your trash to your hand.',
                    ],
                ],
                'external_references' => [['kind' => 'weirdco-card', 'identifier' => '7a62beca-ac54-4c0d-847d-ed85838c5093']],
            ],
            'cyberpunk-v-roamer-of-the-badlands' => [
                'name' => 'V',
                'subtitle' => 'Roamer of the Badlands',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/v-roamer-of-the-badlands',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'fields' => [
                    'category' => 'Unit',
                    'tags' => ['Merc', 'Nomad'],
                    'ram' => 2,
                    'cost' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '5']],
                    'power' => '6',
                    'colors' => ['Red'],
                    'sell_tag' => false,
                ],
                'abilities' => [
                    'block-1' => ['kind' => 'ability', 'reference_text' => 'When this Unit steals a Gig, increase it by up to 5.'],
                    'block-2' => [
                        'kind' => 'ability',
                        'reference_text' => 'At the end of your turn, if you control 2 or more Gigs with 8+ value, draw 1.',
                    ],
                ],
                'external_references' => [['kind' => 'weirdco-card', 'identifier' => '9ed58d18-df78-4689-b28f-77260243c522']],
            ],
            'cyberpunk-animals-wrecker' => [
                'name' => 'Animals Wrecker',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/animals-wrecker',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'fields' => [
                    'category' => 'Unit',
                    'tags' => ['Animal', 'Ganger'],
                    'ram' => 3,
                    'cost' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '6']],
                    'power' => '10',
                    'colors' => ['Red'],
                    'sell_tag' => false,
                ],
                'reference_flavor_text' => 'Takes a lot of juice to break bones like they do.',
                'external_references' => [['kind' => 'weirdco-card', 'identifier' => 'e8aa7757-e5e3-4137-8970-4fa546b9bed9']],
            ],
            'cyberpunk-johnny-silverhand-never-stop-fighting' => [
                'name' => 'Johnny Silverhand',
                'subtitle' => 'Never Stop Fighting',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/johnny-silverhand-never-stop-fighting',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'fields' => [
                    'category' => 'Unit',
                    'tags' => ['Merc', 'Rocker', 'Samurai'],
                    'ram' => 2,
                    'cost' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '6']],
                    'power' => '8',
                    'colors' => ['Red'],
                    'sell_tag' => false,
                ],
                'abilities' => [
                    'block-1' => [
                        'kind' => 'ability',
                        'reference_text' => 'The first time this Unit wins a fight each turn, ready it.',
                    ],
                    'block-2' => ['kind' => 'ability', 'reference_text' => 'This Unit wins all fights against CORPO Units.'],
                ],
                'external_references' => [['kind' => 'weirdco-card', 'identifier' => '9a4002b0-0f0b-4c9a-a198-691d058b6dcc']],
            ],
            'cyberpunk-octant' => [
                'name' => 'Octant',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/octant',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'fields' => [
                    'category' => 'Unit',
                    'tags' => ['Drone', 'Militech', 'Zetatech'],
                    'ram' => 4,
                    'cost' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '7']],
                    'power' => '8',
                    'colors' => ['Red'],
                    'sell_tag' => false,
                ],
                'abilities' => [
                    'block-1' => [
                        'kind' => 'ability',
                        'reference_text' => 'Play this Unit for -1 €$ for each friendly Gig with 8+ value, to a minimum of 1 €$.',
                    ],
                ],
                'external_references' => [['kind' => 'weirdco-card', 'identifier' => '4c098450-e3ae-47e5-98d4-d51a2ab132ce']],
            ],
            'cyberpunk-yorinobu-arasaka-steel-dragon' => [
                'name' => 'Yorinobu Arasaka',
                'subtitle' => 'Steel Dragon',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/yorinobu-arasaka-steel-dragon',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'fields' => [
                    'category' => 'Unit',
                    'tags' => ['Arasaka', 'Corpo'],
                    'ram' => 3,
                    'cost' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '7']],
                    'power' => '9',
                    'colors' => ['Red'],
                    'sell_tag' => false,
                ],
                'abilities' => [
                    'block-1' => [
                        'kind' => 'keyword',
                        'name' => 'PLAY',
                        'reference_text' => 'You may play a Unit with cost 4 or less from your hand or trash for free. It can attack rival Units this turn.',
                    ],
                    'block-2' => [
                        'kind' => 'ability',
                        'reference_text' => 'The first time an ARASAKA Unit is defeated each turn, draw 1.',
                    ],
                ],
                'external_references' => [['kind' => 'weirdco-card', 'identifier' => '6cf6456d-d020-4c6c-9041-66d503a01a0a']],
            ],
            'cyberpunk-mantis-blades' => [
                'name' => 'Mantis Blades',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/mantis-blades',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'fields' => [
                    'category' => 'Gear',
                    'tags' => ['Cyberware'],
                    'ram' => 1,
                    'cost' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '1']],
                    'power' => '2',
                    'colors' => ['Red'],
                    'sell_tag' => true,
                ],
                'reference_flavor_text' => '"One cut, one kill."',
                'abilities' => [
                    'block-1' => ['kind' => 'ability', 'reference_text' => '(Equip to a friendly Unit or face-up Legend.)'],
                ],
                'external_references' => [['kind' => 'weirdco-card', 'identifier' => '28198e04-60e2-4f81-9786-903a9a947d7a']],
            ],
            'cyberpunk-arasaka-emergency-radioport' => [
                'name' => 'Arasaka Emergency Radioport',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/arasaka-emergency-radioport',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'fields' => [
                    'category' => 'Gear',
                    'tags' => ['Arasaka', 'Cyberware'],
                    'ram' => 2,
                    'cost' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '2']],
                    'power' => '2',
                    'colors' => ['Red'],
                    'sell_tag' => true,
                ],
                'abilities' => [
                    'block-1' => ['kind' => 'ability', 'reference_text' => '(Equip to a friendly Unit or face-up Legend.)'],
                    'block-2' => [
                        'kind' => 'ability',
                        'reference_text' => 'When this Unit or Legend is spent, you may look at a friendly face-down Legend. If that Legend is ARASAKA or has {Go Solo}, you may Call it for free. (You may only Call a Legend once per turn.)',
                    ],
                ],
                'external_references' => [['kind' => 'weirdco-card', 'identifier' => '5233bacc-f39f-4383-8e25-57ef634735ca']],
            ],
        ],
        'printings' => [
            'cyberpunk-3fc63c58-5954-4744-a5af-047bfc5cb159' => [
                'number' => '005a',
                'rarity' => 'Rare',
                'name' => 'V — Streetkid',
                'card' => 'cyberpunk-v-streetkid',
                'artist' => 'Olgierd Ciszak',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/v-streetkid?printing=3fc63c58-5954-4744-a5af-047bfc5cb159',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'cyberpunk-3fc63c58-5954-4744-a5af-047bfc5cb159-front'],
                'namespace' => 'MS01 - WNC [A]',
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Legend']]],
                            'tags' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'MERC']]],
                            'ram' => ['status' => 'known', 'value' => 2],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '5']]],
                            'power' => ['status' => 'known', 'value' => '6'],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'V']]],
                            'subtitle' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Streetkid']]],
                            'flavor_text' => ['status' => 'absent'],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Red']]],
                            'sell_tag' => ['status' => 'known', 'value' => true],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'keyword',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'CALL']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => 'Trash 3. Then, add 1 BRAINDANCE Program from your trash to your hand.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'keyword',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'GO SOLO']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => '(Pay this Legend\'s cost to play it as a ready Unit. It can attack this turn. If it leaves the field, remove it from the game.)',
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
                'source_identity' => [
                    'provider' => 'weirdco',
                    'identifier' => '3fc63c58-5954-4744-a5af-047bfc5cb159',
                    'language_code' => 'en',
                    'release' => 'welcometonightcityretail',
                    'illustration' => '005a',
                ],
                'group' => 'cyberpunk-v-streetkid-art',
            ],
            'cyberpunk-3e2e228b-dbfb-484b-b82d-6972ff184aab' => [
                'number' => '004',
                'rarity' => 'Rare',
                'name' => 'Royce — Psycho on the Edge',
                'card' => 'cyberpunk-royce-psycho-on-the-edge',
                'artist' => 'Michal Ivan',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/royce-psycho-on-the-edge?printing=3e2e228b-dbfb-484b-b82d-6972ff184aab',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'cyberpunk-3e2e228b-dbfb-484b-b82d-6972ff184aab-front'],
                'namespace' => 'MS01 - WNC [A]',
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Legend']]],
                            'tags' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'MAELSTROM'],
                                    ['language_code' => 'en', 'text' => 'GANGER'],
                                ],
                            ],
                            'ram' => ['status' => 'known', 'value' => 2],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '6']]],
                            'power' => ['status' => 'known', 'value' => '6'],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Royce']]],
                            'subtitle' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Psycho on the Edge']]],
                            'flavor_text' => ['status' => 'absent'],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Red']]],
                            'sell_tag' => ['status' => 'known', 'value' => true],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'keyword',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'GO SOLO']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => '(Pay this Legend\'s cost to play it as a ready Unit. It can attack this turn. If it leaves the field, remove it from the game.)',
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
                                                'text' => 'During your turn, this Legend has +2 power for each of its equipped Gear.',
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
                'source_identity' => [
                    'provider' => 'weirdco',
                    'identifier' => '3e2e228b-dbfb-484b-b82d-6972ff184aab',
                    'language_code' => 'en',
                    'release' => 'welcometonightcityretail',
                ],
            ],
            'cyberpunk-a9c1137e-2e33-4293-9dcc-9351c9a0bbee' => [
                'number' => '001',
                'rarity' => 'Epic',
                'name' => 'Adam Smasher — Ender of Legends',
                'card' => 'cyberpunk-adam-smasher-ender-of-legends',
                'artist' => 'Michał Dziekan',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/adam-smasher-ender-of-legends?printing=a9c1137e-2e33-4293-9dcc-9351c9a0bbee',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'cyberpunk-a9c1137e-2e33-4293-9dcc-9351c9a0bbee-front'],
                'namespace' => 'MS01 - WNC [A]',
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Legend']]],
                            'tags' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'ARASAKA'],
                                    ['language_code' => 'en', 'text' => 'MERC'],
                                ],
                            ],
                            'ram' => ['status' => 'known', 'value' => 2],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '9']]],
                            'power' => ['status' => 'known', 'value' => '9'],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Adam Smasher']]],
                            'subtitle' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Ender of Legends']]],
                            'flavor_text' => ['status' => 'absent'],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Red']]],
                            'sell_tag' => ['status' => 'known', 'value' => true],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'keyword',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'GO SOLO']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => '(Pay this Legend\'s cost to play it as a ready Unit. It can attack this turn. If it leaves the field, remove it from the game.)',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'keyword',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'PLAY']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'en', 'text' => 'Defeat a rival Unit.']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
                'source_identity' => [
                    'provider' => 'weirdco',
                    'identifier' => 'a9c1137e-2e33-4293-9dcc-9351c9a0bbee',
                    'language_code' => 'en',
                    'release' => 'welcometonightcityretail',
                ],
            ],
            'cyberpunk-9a298f42-3a9f-4510-b2fd-9cf1b34ade27' => [
                'number' => '002',
                'rarity' => 'Rare',
                'name' => 'Dexter DeShawn — Off the Grid',
                'card' => 'cyberpunk-dexter-deshawn-off-the-grid',
                'artist' => 'Envar',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/dexter-deshawn-off-the-grid?printing=9a298f42-3a9f-4510-b2fd-9cf1b34ade27',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'cyberpunk-9a298f42-3a9f-4510-b2fd-9cf1b34ade27-front'],
                'namespace' => 'MS01 - WNC [A]',
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Legend']]],
                            'tags' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'FIXER']]],
                            'ram' => ['status' => 'known', 'value' => 2],
                            'power' => ['status' => 'known', 'value' => '0'],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Dexter DeShawn']]],
                            'subtitle' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Off the Grid']]],
                            'flavor_text' => ['status' => 'absent'],
                            'cost' => ['status' => 'absent'],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Red']]],
                            'sell_tag' => ['status' => 'known', 'value' => true],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'keyword',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'CALL']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => "Choose one effect.\n- Give a friendly Unit +2 power this turn.\n- Draw 1.",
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
                                        'value' => [['language_code' => 'en', 'text' => 'Increase a Gig by up to 2.']],
                                    ],
                                    'cost' => [
                                        'status' => 'known',
                                        'value' => [['kind' => 'action', 'symbol' => 'Spend', 'quantity' => null]],
                                    ],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
                'source_identity' => [
                    'provider' => 'weirdco',
                    'identifier' => '9a298f42-3a9f-4510-b2fd-9cf1b34ade27',
                    'language_code' => 'en',
                    'release' => 'welcometonightcityretail',
                ],
            ],
            'cyberpunk-a8a7d286-0c66-4f01-aca7-45570474d9e4' => [
                'number' => '003',
                'rarity' => 'Secret',
                'name' => 'Johnny Silverhand — Rocking Renegade',
                'card' => 'cyberpunk-johnny-silverhand-rocking-renegade',
                'artist' => 'Daniel Valaisis',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/johnny-silverhand-rocking-renegade?printing=a8a7d286-0c66-4f01-aca7-45570474d9e4',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'cyberpunk-a8a7d286-0c66-4f01-aca7-45570474d9e4-front'],
                'namespace' => 'MS01 - WNC [A]',
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Legend']]],
                            'tags' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'MERC'],
                                    ['language_code' => 'en', 'text' => 'ROCKER'],
                                    ['language_code' => 'en', 'text' => 'SAMURAI'],
                                ],
                            ],
                            'ram' => ['status' => 'known', 'value' => 2],
                            'power' => ['status' => 'known', 'value' => '0'],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Johnny Silverhand']]],
                            'subtitle' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Rocking Renegade']]],
                            'flavor_text' => ['status' => 'absent'],
                            'cost' => ['status' => 'absent'],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Red']]],
                            'sell_tag' => ['status' => 'known', 'value' => true],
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
                                                'text' => 'A friendly Unit can attack spent rival Units the turn it\'s played. If it\'s a ROCKER Unit, also give it +2 power this turn. This effect costs -1 €$ for each friendly Gig with 8+ value.',
                                            ],
                                        ],
                                    ],
                                    'cost' => [
                                        'status' => 'known',
                                        'value' => [
                                            ['kind' => 'resource', 'symbol' => '€$', 'quantity' => '2'],
                                            ['kind' => 'action', 'symbol' => 'Spend', 'quantity' => null],
                                        ],
                                    ],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
                'source_identity' => [
                    'provider' => 'weirdco',
                    'identifier' => 'a8a7d286-0c66-4f01-aca7-45570474d9e4',
                    'language_code' => 'en',
                    'release' => 'welcometonightcityretail',
                ],
            ],
            'cyberpunk-30619097-d9d7-42fe-bf4c-cd4ae822792d' => [
                'number' => '010',
                'rarity' => 'Common',
                'name' => 'Japantown Jonin',
                'card' => 'cyberpunk-japantown-jonin',
                'artist' => 'Michał Dziekan',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/japantown-jonin?printing=30619097-d9d7-42fe-bf4c-cd4ae822792d',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'cyberpunk-30619097-d9d7-42fe-bf4c-cd4ae822792d-front'],
                'namespace' => 'MS01 - WNC [A]',
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Unit']]],
                            'tags' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'TYGER CLAWS']]],
                            'ram' => ['status' => 'known', 'value' => 2],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '2']]],
                            'power' => ['status' => 'known', 'value' => '0'],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Japantown Jonin']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Red']]],
                            'sell_tag' => ['status' => 'known', 'value' => false],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'keyword',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'PLAY']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'en', 'text' => 'Give a friendly Unit +2 power this turn.']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'en', 'text' => '(Units with power 0 don\'t steal Gigs.)']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
                'source_identity' => [
                    'provider' => 'weirdco',
                    'identifier' => '30619097-d9d7-42fe-bf4c-cd4ae822792d',
                    'language_code' => 'en',
                    'release' => 'welcometonightcityretail',
                ],
            ],
            'cyberpunk-e1b674d0-4ac7-4523-be19-809308871d49' => [
                'number' => '017',
                'rarity' => 'Common',
                'name' => 'Ruthless Lowlife',
                'card' => 'cyberpunk-ruthless-lowlife',
                'artist' => 'Jeffrey Alan Love',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/ruthless-lowlife?printing=e1b674d0-4ac7-4523-be19-809308871d49',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'cyberpunk-e1b674d0-4ac7-4523-be19-809308871d49-front'],
                'namespace' => 'MS01 - WNC [A]',
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Unit']]],
                            'tags' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'GANGER'],
                                    ['language_code' => 'en', 'text' => 'MAELSTROM'],
                                ],
                            ],
                            'ram' => ['status' => 'known', 'value' => 1],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '2']]],
                            'power' => ['status' => 'known', 'value' => '4'],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Ruthless Lowlife']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Red']]],
                            'sell_tag' => ['status' => 'known', 'value' => false],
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
                                                'text' => 'This Unit can only attack rival Units. (It can\'t attack Gig areas.)',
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
                'source_identity' => [
                    'provider' => 'weirdco',
                    'identifier' => 'e1b674d0-4ac7-4523-be19-809308871d49',
                    'language_code' => 'en',
                    'release' => 'welcometonightcityretail',
                ],
            ],
            'cyberpunk-e3d1d8a0-1d53-4c85-84ca-66439fd3639a' => [
                'number' => '013',
                'rarity' => 'Uncommon',
                'name' => 'La Llorona — Ghost of the Past',
                'card' => 'cyberpunk-la-llorona-ghost-of-the-past',
                'artist' => 'Jesus Hervás',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/la-llorona-ghost-of-the-past?printing=e3d1d8a0-1d53-4c85-84ca-66439fd3639a',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'cyberpunk-e3d1d8a0-1d53-4c85-84ca-66439fd3639a-front'],
                'namespace' => 'MS01 - WNC [A]',
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Unit']]],
                            'tags' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'GANGER'],
                                    ['language_code' => 'en', 'text' => 'VALENTINO'],
                                ],
                            ],
                            'ram' => ['status' => 'known', 'value' => 1],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '3']]],
                            'power' => ['status' => 'known', 'value' => '3'],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'La Llorona']]],
                            'subtitle' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Ghost of the Past']]],
                            'flavor_text' => ['status' => 'absent'],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Red']]],
                            'sell_tag' => ['status' => 'known', 'value' => false],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'keyword',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'BLOCKER']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => '(You may spend this Unit to redirect a rival Unit\'s attack to it instead.)',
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
                                                'text' => 'When this Unit uses BLOCKER, increase a Gig by up to 3.',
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
                'source_identity' => [
                    'provider' => 'weirdco',
                    'identifier' => 'e3d1d8a0-1d53-4c85-84ca-66439fd3639a',
                    'language_code' => 'en',
                    'release' => 'welcometonightcityretail',
                ],
            ],
            'cyberpunk-1c053198-187e-49ab-a9e0-0661b4c3b337' => [
                'number' => '019',
                'rarity' => 'Common',
                'name' => 'Swordwise Huscle',
                'card' => 'cyberpunk-swordwise-huscle',
                'artist' => 'Olgierd Ciszak',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/swordwise-huscle?printing=1c053198-187e-49ab-a9e0-0661b4c3b337',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'cyberpunk-1c053198-187e-49ab-a9e0-0661b4c3b337-front'],
                'namespace' => 'MS01 - WNC [A]',
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Unit']]],
                            'tags' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'MERC']]],
                            'ram' => ['status' => 'known', 'value' => 2],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '3']]],
                            'power' => ['status' => 'known', 'value' => '3'],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Swordwise Huscle']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Red']]],
                            'sell_tag' => ['status' => 'known', 'value' => false],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'keyword',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'ATTACK']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'en', 'text' => 'If this Unit has power 5+, draw 1.']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
                'source_identity' => [
                    'provider' => 'weirdco',
                    'identifier' => '1c053198-187e-49ab-a9e0-0661b4c3b337',
                    'language_code' => 'en',
                    'release' => 'welcometonightcityretail',
                ],
            ],
            'cyberpunk-67b82386-5cb0-4ae7-b940-ac0d982b773c' => [
                'number' => '021',
                'rarity' => 'Common',
                'name' => 'Valentino Guerrera',
                'card' => 'cyberpunk-valentino-guerrera',
                'artist' => 'Michał Dziekan',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/valentino-guerrera?printing=67b82386-5cb0-4ae7-b940-ac0d982b773c',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'cyberpunk-67b82386-5cb0-4ae7-b940-ac0d982b773c-front'],
                'namespace' => 'MS01 - WNC [A]',
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Unit']]],
                            'tags' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'GANGER'],
                                    ['language_code' => 'en', 'text' => 'VALENTINO'],
                                ],
                            ],
                            'ram' => ['status' => 'known', 'value' => 2],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '3']]],
                            'power' => ['status' => 'known', 'value' => '4'],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Valentino Guerrera']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Red']]],
                            'sell_tag' => ['status' => 'known', 'value' => false],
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
                                                'text' => 'If you have more ★ (Street Cred) than a Rival, this Unit can attack ready Units with BLOCKER.',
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
                'source_identity' => [
                    'provider' => 'weirdco',
                    'identifier' => '67b82386-5cb0-4ae7-b940-ac0d982b773c',
                    'language_code' => 'en',
                    'release' => 'welcometonightcityretail',
                ],
            ],
            'cyberpunk-756f3e53-9ff3-4c01-9f33-bb27a1cd5957' => [
                'number' => '006',
                'rarity' => 'Common',
                'name' => '6th Street Recruits',
                'card' => 'cyberpunk-6th-street-recruits',
                'artist' => 'Daniel Valaisis',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/6th-street-recruits?printing=756f3e53-9ff3-4c01-9f33-bb27a1cd5957',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'cyberpunk-756f3e53-9ff3-4c01-9f33-bb27a1cd5957-front'],
                'namespace' => 'MS01 - WNC [A]',
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Unit']]],
                            'tags' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => '6TH STREET'],
                                    ['language_code' => 'en', 'text' => 'GANGER'],
                                ],
                            ],
                            'ram' => ['status' => 'known', 'value' => 1],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '4']]],
                            'power' => ['status' => 'known', 'value' => '6'],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => '6th Street Recruits']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Red']]],
                            'sell_tag' => ['status' => 'known', 'value' => false],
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
                                                'text' => 'When a friendly Unit steals a d6, increase a Gig by up to 6.',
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
                'source_identity' => [
                    'provider' => 'weirdco',
                    'identifier' => '756f3e53-9ff3-4c01-9f33-bb27a1cd5957',
                    'language_code' => 'en',
                    'release' => 'welcometonightcityretail',
                ],
            ],
            'cyberpunk-c26c7db6-f540-4073-ab33-b09335631764' => [
                'number' => '012',
                'rarity' => 'Uncommon',
                'name' => 'Kerry Eurodyne — The Last Rockerboy',
                'card' => 'cyberpunk-kerry-eurodyne-the-last-rockerboy',
                'artist' => 'Bogna Gawrońska',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/kerry-eurodyne-the-last-rockerboy?printing=c26c7db6-f540-4073-ab33-b09335631764',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'cyberpunk-c26c7db6-f540-4073-ab33-b09335631764-front'],
                'namespace' => 'MS01 - WNC [A]',
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Unit']]],
                            'tags' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'ROCKER'],
                                    ['language_code' => 'en', 'text' => 'SAMURAI'],
                                ],
                            ],
                            'ram' => ['status' => 'known', 'value' => 1],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '4']]],
                            'power' => ['status' => 'known', 'value' => '5'],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Kerry Eurodyne']]],
                            'subtitle' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'The Last Rockerboy']]],
                            'flavor_text' => ['status' => 'absent'],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Red']]],
                            'sell_tag' => ['status' => 'known', 'value' => false],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'en', 'text' => 'If you control a Gig with 8+ value, draw 2.']],
                                    ],
                                    'cost' => [
                                        'status' => 'known',
                                        'value' => [['kind' => 'action', 'symbol' => 'Spend', 'quantity' => null]],
                                    ],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
                'source_identity' => [
                    'provider' => 'weirdco',
                    'identifier' => 'c26c7db6-f540-4073-ab33-b09335631764',
                    'language_code' => 'en',
                    'release' => 'welcometonightcityretail',
                ],
            ],
            'cyberpunk-5939771d-bdcc-4b42-aea4-376311189e93' => [
                'number' => '014',
                'rarity' => 'Rare',
                'name' => 'Meredith Stout — Stone Cold Corpo',
                'card' => 'cyberpunk-meredith-stout-stone-cold-corpo',
                'artist' => 'Daniel Valaisis',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/meredith-stout-stone-cold-corpo?printing=5939771d-bdcc-4b42-aea4-376311189e93',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'cyberpunk-5939771d-bdcc-4b42-aea4-376311189e93-front'],
                'namespace' => 'MS01 - WNC [A]',
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Unit']]],
                            'tags' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'CORPO'],
                                    ['language_code' => 'en', 'text' => 'MILITECH'],
                                ],
                            ],
                            'ram' => ['status' => 'known', 'value' => 1],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '4']]],
                            'power' => ['status' => 'known', 'value' => '5'],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Meredith Stout']]],
                            'subtitle' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Stone Cold Corpo']]],
                            'flavor_text' => ['status' => 'absent'],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Red']]],
                            'sell_tag' => ['status' => 'known', 'value' => false],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'keyword',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'BLOCKER']]],
                                    'text' => ['status' => 'absent'],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            ['language_code' => 'en', 'text' => 'This Unit has +2 power while fighting a Legend.'],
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
                                                'text' => 'When a Rival adjusts or swaps 1 or more friendly Gigs, you may add a card from your trash to your hand.',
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
                'source_identity' => [
                    'provider' => 'weirdco',
                    'identifier' => '5939771d-bdcc-4b42-aea4-376311189e93',
                    'language_code' => 'en',
                    'release' => 'welcometonightcityretail',
                ],
            ],
            'cyberpunk-40db55a6-0220-4cb9-8854-0e23f7cb91f8' => [
                'number' => '008',
                'rarity' => 'Common',
                'name' => 'Chrome Fang',
                'card' => 'cyberpunk-chrome-fang',
                'artist' => 'Bernard Kowalczuk',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/chrome-fang?printing=40db55a6-0220-4cb9-8854-0e23f7cb91f8',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'cyberpunk-40db55a6-0220-4cb9-8854-0e23f7cb91f8-front'],
                'namespace' => 'MS01 - WNC [A]',
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Unit']]],
                            'tags' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'GANGER'],
                                    ['language_code' => 'en', 'text' => 'NETRUNNER'],
                                    ['language_code' => 'en', 'text' => 'TYGER CLAWS'],
                                ],
                            ],
                            'ram' => ['status' => 'known', 'value' => 1],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '5']]],
                            'power' => ['status' => 'known', 'value' => '6'],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Chrome Fang']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Red']]],
                            'sell_tag' => ['status' => 'known', 'value' => false],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'keyword',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'PLAY']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => 'Until your next turn, rival Units can\'t steal friendly Gigs with value higher than their power.',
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
                'source_identity' => [
                    'provider' => 'weirdco',
                    'identifier' => '40db55a6-0220-4cb9-8854-0e23f7cb91f8',
                    'language_code' => 'en',
                    'release' => 'welcometonightcityretail',
                ],
            ],
            'cyberpunk-94180516-28a6-4f5c-b79e-de38a95ed47b' => [
                'number' => '009',
                'rarity' => 'Rare',
                'name' => 'El Sombrerón — La Venganza Lenta',
                'card' => 'cyberpunk-el-sombrero-n-la-venganza-lenta',
                'artist' => 'Rafael de Latorre & Clonerh',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/el-sombrero-n-la-venganza-lenta?printing=94180516-28a6-4f5c-b79e-de38a95ed47b',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'cyberpunk-94180516-28a6-4f5c-b79e-de38a95ed47b-front'],
                'namespace' => 'MS01 - WNC [A]',
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Unit']]],
                            'tags' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'GANGER'],
                                    ['language_code' => 'en', 'text' => 'VALENTINO'],
                                ],
                            ],
                            'ram' => ['status' => 'known', 'value' => 4],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '5']]],
                            'power' => ['status' => 'known', 'value' => '4'],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'El Sombrerón']]],
                            'subtitle' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'La Venganza Lenta']]],
                            'flavor_text' => ['status' => 'absent'],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Red']]],
                            'sell_tag' => ['status' => 'known', 'value' => false],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'keyword',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'ATTACK']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => 'You may pay 2 €$. If you do, this Unit gains power equal to a friendly max Gig this turn.',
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
                'source_identity' => [
                    'provider' => 'weirdco',
                    'identifier' => '94180516-28a6-4f5c-b79e-de38a95ed47b',
                    'language_code' => 'en',
                    'release' => 'welcometonightcityretail',
                ],
            ],
            'cyberpunk-b749ce16-1b44-47d8-bce4-4fd373007a5c' => [
                'number' => '016',
                'rarity' => 'Uncommon',
                'name' => 'Royce — Don\'t Call Me Simon',
                'card' => 'cyberpunk-royce-don-t-call-me-simon',
                'artist' => 'Mooncolony',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/royce-don-t-call-me-simon?printing=b749ce16-1b44-47d8-bce4-4fd373007a5c',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'cyberpunk-b749ce16-1b44-47d8-bce4-4fd373007a5c-front'],
                'namespace' => 'MS01 - WNC [A]',
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Unit']]],
                            'tags' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'GANGER'],
                                    ['language_code' => 'en', 'text' => 'MAELSTROM'],
                                ],
                            ],
                            'ram' => ['status' => 'known', 'value' => 2],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '5']]],
                            'power' => ['status' => 'known', 'value' => '4'],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Royce']]],
                            'subtitle' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => 'Don\'t Call Me Simon']],
                            ],
                            'flavor_text' => ['status' => 'absent'],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Red']]],
                            'sell_tag' => ['status' => 'known', 'value' => false],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'keyword',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'PLAY']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => 'Defeat a rival Unit with power 2 or less. If you have more ★ (Street Cred) than a Rival, defeat a rival Unit with power 3 or less instead.',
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
                'source_identity' => [
                    'provider' => 'weirdco',
                    'identifier' => 'b749ce16-1b44-47d8-bce4-4fd373007a5c',
                    'language_code' => 'en',
                    'release' => 'welcometonightcityretail',
                ],
            ],
            'cyberpunk-a7117b0f-74ab-44b5-87fb-de267d0f2164' => [
                'number' => '018',
                'rarity' => 'Common',
                'name' => 'Screw — Lovelorn Fool',
                'card' => 'cyberpunk-screw-lovelorn-fool',
                'artist' => 'Rion Chow',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/screw-lovelorn-fool?printing=a7117b0f-74ab-44b5-87fb-de267d0f2164',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'cyberpunk-a7117b0f-74ab-44b5-87fb-de267d0f2164-front'],
                'namespace' => 'MS01 - WNC [A]',
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Unit']]],
                            'tags' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'GANGER'],
                                    ['language_code' => 'en', 'text' => 'MAELSTROM'],
                                ],
                            ],
                            'ram' => ['status' => 'known', 'value' => 2],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '5']]],
                            'power' => ['status' => 'known', 'value' => '7'],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Screw']]],
                            'subtitle' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Lovelorn Fool']]],
                            'flavor_text' => ['status' => 'absent'],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Red']]],
                            'sell_tag' => ['status' => 'known', 'value' => false],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'keyword',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'DEFEATED']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            ['language_code' => 'en', 'text' => 'Add another Unit from your trash to your hand.'],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
                'source_identity' => [
                    'provider' => 'weirdco',
                    'identifier' => 'a7117b0f-74ab-44b5-87fb-de267d0f2164',
                    'language_code' => 'en',
                    'release' => 'welcometonightcityretail',
                ],
            ],
            'cyberpunk-c1747b7d-de5c-43eb-a4ed-b632f1861712' => [
                'number' => '020',
                'rarity' => 'Epic',
                'name' => 'V — Roamer of the Badlands',
                'card' => 'cyberpunk-v-roamer-of-the-badlands',
                'artist' => 'Dardo Studios',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/v-roamer-of-the-badlands?printing=c1747b7d-de5c-43eb-a4ed-b632f1861712',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'cyberpunk-c1747b7d-de5c-43eb-a4ed-b632f1861712-front'],
                'namespace' => 'MS01 - WNC [A]',
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Unit']]],
                            'tags' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => 'MERC'], ['language_code' => 'en', 'text' => 'NOMAD']],
                            ],
                            'ram' => ['status' => 'known', 'value' => 2],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '5']]],
                            'power' => ['status' => 'known', 'value' => '6'],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'V']]],
                            'subtitle' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => 'Roamer of the Badlands']],
                            ],
                            'flavor_text' => ['status' => 'absent'],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Red']]],
                            'sell_tag' => ['status' => 'known', 'value' => false],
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
                                            ['language_code' => 'en', 'text' => 'When this Unit steals a Gig, increase it by up to 5.'],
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
                                                'text' => 'At the end of your turn, if you control 2 or more Gigs with 8+ value, draw 1.',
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
                'source_identity' => [
                    'provider' => 'weirdco',
                    'identifier' => 'c1747b7d-de5c-43eb-a4ed-b632f1861712',
                    'language_code' => 'en',
                    'release' => 'welcometonightcityretail',
                ],
            ],
            'cyberpunk-7514dd38-6e2d-43dd-9715-6b3a32615382' => [
                'number' => '007',
                'rarity' => 'Common',
                'name' => 'Animals Wrecker',
                'card' => 'cyberpunk-animals-wrecker',
                'artist' => 'Michal Ivan',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/animals-wrecker?printing=7514dd38-6e2d-43dd-9715-6b3a32615382',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'cyberpunk-7514dd38-6e2d-43dd-9715-6b3a32615382-front'],
                'namespace' => 'MS01 - WNC [A]',
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Unit']]],
                            'tags' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'ANIMAL'],
                                    ['language_code' => 'en', 'text' => 'GANGER'],
                                ],
                            ],
                            'ram' => ['status' => 'known', 'value' => 3],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '6']]],
                            'power' => ['status' => 'known', 'value' => '10'],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Animals Wrecker']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => 'Takes a lot of juice to break bones like they do.']],
                            ],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Red']]],
                            'sell_tag' => ['status' => 'known', 'value' => false],
                        ],
                        'blocks' => ['status' => 'absent'],
                    ],
                ],
                'source_identity' => [
                    'provider' => 'weirdco',
                    'identifier' => '7514dd38-6e2d-43dd-9715-6b3a32615382',
                    'language_code' => 'en',
                    'release' => 'welcometonightcityretail',
                ],
            ],
            'cyberpunk-14ab188f-2ce3-4790-8823-5a352371ff1f' => [
                'number' => '011',
                'rarity' => 'Epic',
                'name' => 'Johnny Silverhand — Never Stop Fighting',
                'card' => 'cyberpunk-johnny-silverhand-never-stop-fighting',
                'artist' => 'Łukasz Poller',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/johnny-silverhand-never-stop-fighting?printing=14ab188f-2ce3-4790-8823-5a352371ff1f',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'cyberpunk-14ab188f-2ce3-4790-8823-5a352371ff1f-front'],
                'namespace' => 'MS01 - WNC [A]',
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Unit']]],
                            'tags' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'MERC'],
                                    ['language_code' => 'en', 'text' => 'ROCKER'],
                                    ['language_code' => 'en', 'text' => 'SAMURAI'],
                                ],
                            ],
                            'ram' => ['status' => 'known', 'value' => 2],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '6']]],
                            'power' => ['status' => 'known', 'value' => '8'],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Johnny Silverhand']]],
                            'subtitle' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => 'Never Stop Fighting']],
                            ],
                            'flavor_text' => ['status' => 'absent'],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Red']]],
                            'sell_tag' => ['status' => 'known', 'value' => false],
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
                                                'text' => 'The first time this Unit wins a fight each turn, ready it.',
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
                                            ['language_code' => 'en', 'text' => 'This Unit wins all fights against CORPO Units.'],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
                'source_identity' => [
                    'provider' => 'weirdco',
                    'identifier' => '14ab188f-2ce3-4790-8823-5a352371ff1f',
                    'language_code' => 'en',
                    'release' => 'welcometonightcityretail',
                ],
            ],
            'cyberpunk-089df0e6-0000-4e6c-b6d3-d9119466b624' => [
                'number' => '015',
                'rarity' => 'Common',
                'name' => 'Octant',
                'card' => 'cyberpunk-octant',
                'artist' => 'CD Projekt Red',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/octant?printing=089df0e6-0000-4e6c-b6d3-d9119466b624',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'cyberpunk-089df0e6-0000-4e6c-b6d3-d9119466b624-front'],
                'namespace' => 'MS01 - WNC [A]',
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Unit']]],
                            'tags' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'DRONE'],
                                    ['language_code' => 'en', 'text' => 'MILITECH'],
                                    ['language_code' => 'en', 'text' => 'ZETATECH'],
                                ],
                            ],
                            'ram' => ['status' => 'known', 'value' => 4],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '7']]],
                            'power' => ['status' => 'known', 'value' => '8'],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Octant']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Red']]],
                            'sell_tag' => ['status' => 'known', 'value' => false],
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
                                                'text' => 'Play this Unit for -1 €$ for each friendly Gig with 8+ value, to a minimum of 1 €$.',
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
                'source_identity' => [
                    'provider' => 'weirdco',
                    'identifier' => '089df0e6-0000-4e6c-b6d3-d9119466b624',
                    'language_code' => 'en',
                    'release' => 'welcometonightcityretail',
                ],
            ],
            'cyberpunk-c057ccc4-bb15-4efd-8115-8d223568134b' => [
                'number' => '022',
                'rarity' => 'Rare',
                'name' => 'Yorinobu Arasaka — Steel Dragon',
                'card' => 'cyberpunk-yorinobu-arasaka-steel-dragon',
                'artist' => 'Mooncolony',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/yorinobu-arasaka-steel-dragon?printing=c057ccc4-bb15-4efd-8115-8d223568134b',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'cyberpunk-c057ccc4-bb15-4efd-8115-8d223568134b-front'],
                'namespace' => 'MS01 - WNC [A]',
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Unit']]],
                            'tags' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'ARASAKA'],
                                    ['language_code' => 'en', 'text' => 'CORPO'],
                                ],
                            ],
                            'ram' => ['status' => 'known', 'value' => 3],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '7']]],
                            'power' => ['status' => 'known', 'value' => '9'],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Yorinobu Arasaka']]],
                            'subtitle' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Steel Dragon']]],
                            'flavor_text' => ['status' => 'absent'],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Red']]],
                            'sell_tag' => ['status' => 'known', 'value' => false],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'keyword',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'PLAY']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => 'You may play a Unit with cost 4 or less from your hand or trash for free. It can attack rival Units this turn.',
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
                                                'text' => 'The first time an ARASAKA Unit is defeated each turn, draw 1.',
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
                'source_identity' => [
                    'provider' => 'weirdco',
                    'identifier' => 'c057ccc4-bb15-4efd-8115-8d223568134b',
                    'language_code' => 'en',
                    'release' => 'welcometonightcityretail',
                ],
            ],
            'cyberpunk-7ffa8ba4-f187-4ba0-a719-fa8ebf45a03b' => [
                'number' => '025',
                'rarity' => 'Common',
                'name' => 'Mantis Blades',
                'card' => 'cyberpunk-mantis-blades',
                'artist' => 'Ricardo Padierne Silvera',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/mantis-blades?printing=7ffa8ba4-f187-4ba0-a719-fa8ebf45a03b',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'cyberpunk-7ffa8ba4-f187-4ba0-a719-fa8ebf45a03b-front'],
                'namespace' => 'MS01 - WNC [A]',
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Gear']]],
                            'tags' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'CYBERWARE']]],
                            'ram' => ['status' => 'known', 'value' => 1],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '1']]],
                            'power' => ['status' => 'known', 'value' => '+2'],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Mantis Blades']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => '"One cut, one kill."']],
                            ],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Red']]],
                            'sell_tag' => ['status' => 'known', 'value' => true],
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
                                            ['language_code' => 'en', 'text' => '(Equip to a friendly Unit or face-up Legend.)'],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
                'source_identity' => [
                    'provider' => 'weirdco',
                    'identifier' => '7ffa8ba4-f187-4ba0-a719-fa8ebf45a03b',
                    'language_code' => 'en',
                    'release' => 'welcometonightcityretail',
                ],
            ],
            'cyberpunk-d2da65d5-fdaf-44f4-a692-a5672d2c1cca' => [
                'number' => '023',
                'rarity' => 'Common',
                'name' => 'Arasaka Emergency Radioport',
                'card' => 'cyberpunk-arasaka-emergency-radioport',
                'artist' => 'ADIA',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/arasaka-emergency-radioport?printing=d2da65d5-fdaf-44f4-a692-a5672d2c1cca',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'cyberpunk-d2da65d5-fdaf-44f4-a692-a5672d2c1cca-front'],
                'namespace' => 'MS01 - WNC [A]',
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Gear']]],
                            'tags' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'ARASAKA'],
                                    ['language_code' => 'en', 'text' => 'CYBERWARE'],
                                ],
                            ],
                            'ram' => ['status' => 'known', 'value' => 2],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '2']]],
                            'power' => ['status' => 'known', 'value' => '+2'],
                            'name' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => 'Arasaka Emergency Radioport']],
                            ],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Red']]],
                            'sell_tag' => ['status' => 'known', 'value' => true],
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
                                            ['language_code' => 'en', 'text' => '(Equip to a friendly Unit or face-up Legend.)'],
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
                                                'text' => 'When this Unit or Legend is spent, you may look at a friendly face-down Legend. If that Legend is ARASAKA or has GO SOLO, you may Call it for free. (You may only Call a Legend once per turn.)',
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
                'source_identity' => [
                    'provider' => 'weirdco',
                    'identifier' => 'd2da65d5-fdaf-44f4-a692-a5672d2c1cca',
                    'language_code' => 'en',
                    'release' => 'welcometonightcityretail',
                ],
            ],
            'cyberpunk-c2d0e2a7-470f-4498-b6d5-5df1e3ecc3ef' => [
                'number' => '005b',
                'rarity' => 'Rare',
                'name' => 'V — Streetkid',
                'card' => 'cyberpunk-v-streetkid',
                'artist' => 'Olgierd Ciszak',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/v-streetkid?printing=c2d0e2a7-470f-4498-b6d5-5df1e3ecc3ef',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'cyberpunk-c2d0e2a7-470f-4498-b6d5-5df1e3ecc3ef-front'],
                'namespace' => 'MS01 - WNC [A]',
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Legend']]],
                            'tags' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'MERC']]],
                            'ram' => ['status' => 'known', 'value' => 2],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '5']]],
                            'power' => ['status' => 'known', 'value' => '6'],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'V']]],
                            'subtitle' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Streetkid']]],
                            'flavor_text' => ['status' => 'absent'],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Red']]],
                            'sell_tag' => ['status' => 'known', 'value' => true],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'keyword',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'CALL']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => 'Trash 3. Then, add 1 BRAINDANCE Program from your trash to your hand.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'keyword',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'GO SOLO']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => '(Pay this Legend\'s cost to play it as a ready Unit. It can attack this turn. If it leaves the field, remove it from the game.)',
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
                'source_identity' => [
                    'provider' => 'weirdco',
                    'identifier' => 'c2d0e2a7-470f-4498-b6d5-5df1e3ecc3ef',
                    'language_code' => 'en',
                    'release' => 'welcometonightcityretail',
                    'illustration' => '005b',
                ],
                'group' => 'cyberpunk-v-streetkid-art',
            ],
        ],
    ],
    [
        'parent' => ['cyberpunk', 'international', 'welcome-to-night-city', 'fr'],
        'definitions' => [
            'cyberpunk-v-streetkid' => $sharedDefinitions['cyberpunk-v-streetkid'],
            'cyberpunk-satori-sword-of-saburo' => [
                'name' => 'Satori',
                'subtitle' => 'Sword of Saburo',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/satori-sword-of-saburo',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'fields' => [
                    'category' => 'Gear',
                    'tags' => ['Arasaka', 'Weapon'],
                    'ram' => 1,
                    'cost' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '2']],
                    'power' => '2',
                    'colors' => ['Red'],
                    'sell_tag' => true,
                ],
                'abilities' => [
                    'block-1' => ['kind' => 'ability', 'reference_text' => '(Equip to a friendly Unit or face-up Legend.)'],
                    'block-2' => ['kind' => 'ability', 'reference_text' => 'When this Unit wins a fight against a rival Unit, draw 1.'],
                ],
                'external_references' => [['kind' => 'weirdco-card', 'identifier' => '4670d02b-b97a-4771-bb7e-65bdc012530e']],
            ],
            'cyberpunk-deadman-transmitter' => [
                'name' => 'Deadman Transmitter',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/deadman-transmitter',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'fields' => [
                    'category' => 'Gear',
                    'tags' => ['Cyberware', 'Trauma Team'],
                    'ram' => 3,
                    'cost' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '3']],
                    'power' => '1',
                    'colors' => ['Red'],
                    'sell_tag' => true,
                ],
                'abilities' => [
                    'block-1' => ['kind' => 'ability', 'reference_text' => '(Equip to a friendly Unit or face-up Legend.)'],
                    'block-2' => [
                        'kind' => 'ability',
                        'reference_text' => 'If this Unit would be defeated, defeat its "DEADMAN TRANSMITTER" instead.',
                    ],
                ],
                'external_references' => [['kind' => 'weirdco-card', 'identifier' => '1d8f611c-dd08-48d1-82eb-451d56dcf651']],
            ],
            'cyberpunk-all-is-lost' => [
                'name' => 'All is Lost',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/all-is-lost',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'fields' => [
                    'category' => 'Program',
                    'tags' => ['Zetatech'],
                    'ram' => 2,
                    'cost' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '1']],
                    'colors' => ['Red'],
                    'sell_tag' => true,
                ],
                'abilities' => [
                    'block-1' => ['kind' => 'ability', 'reference_text' => 'Trash 3. Add a Unit from among them to your hand.'],
                ],
                'external_references' => [['kind' => 'weirdco-card', 'identifier' => '1f969c27-dddb-4971-9ab5-bd728c3e3e52']],
            ],
            'cyberpunk-detonate' => [
                'name' => 'Detonate',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/detonate',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'fields' => [
                    'category' => 'Program',
                    'tags' => ['Quickhack'],
                    'ram' => 2,
                    'cost' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '1']],
                    'colors' => ['Red'],
                    'sell_tag' => true,
                ],
                'abilities' => [
                    'block-1' => [
                        'kind' => 'keyword',
                        'name' => 'QUICK',
                        'reference_text' => 'Defeat a rival Gear with power 2 or less.',
                    ],
                ],
                'external_references' => [['kind' => 'weirdco-card', 'identifier' => '2697ed9d-72fc-4658-9c94-977668911a67']],
            ],
            'cyberpunk-industrial-assembly' => [
                'name' => 'Industrial Assembly',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/industrial-assembly',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'fields' => [
                    'category' => 'Program',
                    'tags' => ['Arasaka', 'Braindance'],
                    'ram' => 1,
                    'cost' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '1']],
                    'colors' => ['Red'],
                    'sell_tag' => true,
                ],
                'abilities' => [
                    'block-1' => [
                        'kind' => 'ability',
                        'reference_text' => 'Increase a Gig by up to 4. If you control a Gig with 8+ value, draw 1.',
                    ],
                ],
                'external_references' => [['kind' => 'weirdco-card', 'identifier' => 'a708461f-1f91-4789-bb0d-96e3de5fcf44']],
            ],
            'cyberpunk-appetite-for-destruction' => [
                'name' => 'Appetite for Destruction',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/appetite-for-destruction',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'fields' => [
                    'category' => 'Program',
                    'tags' => ['Ganger'],
                    'ram' => 4,
                    'cost' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '3']],
                    'colors' => ['Red'],
                    'sell_tag' => true,
                ],
                'abilities' => [
                    'block-1' => [
                        'kind' => 'ability',
                        'reference_text' => 'The next time a friendly Unit wins a fight by 3+ power this turn, it also steals a Gig.',
                    ],
                ],
                'external_references' => [['kind' => 'weirdco-card', 'identifier' => '59ddecca-1501-492a-b8b1-d4b38d4486c9']],
            ],
            'cyberpunk-bonnie-and-clyde' => [
                'name' => 'Bonnie and Clyde',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/bonnie-and-clyde',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'fields' => [
                    'category' => 'Program',
                    'tags' => ['Braindance'],
                    'ram' => 3,
                    'cost' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '3']],
                    'colors' => ['Red'],
                    'sell_tag' => true,
                ],
                'abilities' => [
                    'block-1' => [
                        'kind' => 'ability',
                        'reference_text' => 'Defeat a rival Unit with power 4 or less. You may defeat 2 instead if a Rival controls at least 2 Gigs more than you.',
                    ],
                ],
                'external_references' => [['kind' => 'weirdco-card', 'identifier' => '3eb0f8bf-afb9-42a7-a4fa-710e2eb5c89c']],
            ],
            'cyberpunk-over-the-edge' => [
                'name' => 'Over the Edge',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/over-the-edge',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'fields' => [
                    'category' => 'Program',
                    'tags' => ['Merc'],
                    'ram' => 2,
                    'cost' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '3']],
                    'colors' => ['Red'],
                    'sell_tag' => true,
                ],
                'abilities' => [
                    'block-1' => [
                        'kind' => 'ability',
                        'reference_text' => 'Defeat a Unit with power equal to or less than the value of a friendly d20.',
                    ],
                ],
                'external_references' => [['kind' => 'weirdco-card', 'identifier' => '144c3559-3518-4c01-b9e6-af42b7166661']],
            ],
            'cyberpunk-gunpoint-diplomacy' => [
                'name' => 'Gunpoint Diplomacy',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/gunpoint-diplomacy',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'fields' => [
                    'category' => 'Program',
                    'tags' => ['Ganger', 'Plan'],
                    'ram' => 3,
                    'cost' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '4']],
                    'colors' => ['Red'],
                    'sell_tag' => true,
                ],
                'abilities' => [
                    'block-1' => [
                        'kind' => 'ability',
                        'reference_text' => "Give a friendly Unit these effects. If you have less ☆ (Street Cred) than a Rival, they instead choose one effect for you.\n- The next time this Unit attacks this turn, it may attack ready Units.\n- Give this Unit +3 power this turn.",
                    ],
                ],
                'external_references' => [['kind' => 'weirdco-card', 'identifier' => '27c01b18-2a9c-4d66-ad21-b75869fba666']],
            ],
            'cyberpunk-shattered-memories' => [
                'name' => 'Shattered Memories',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/shattered-memories',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'fields' => [
                    'category' => 'Program',
                    'tags' => ['Braindance'],
                    'ram' => 2,
                    'cost' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '4']],
                    'colors' => ['Red'],
                    'sell_tag' => true,
                ],
                'abilities' => [
                    'block-1' => ['kind' => 'ability', 'reference_text' => 'Each player discards their hand and may draw 5.'],
                    'block-2' => [
                        'kind' => 'ability',
                        'reference_text' => 'If the total number of discarded cards equals the value of a friendly Gig, draw 2.',
                    ],
                ],
                'external_references' => [['kind' => 'weirdco-card', 'identifier' => '050d0502-94b0-4bee-a7e6-a9b00f31b4ae']],
            ],
            'cyberpunk-carnage-at-the-colosseum' => [
                'name' => 'Carnage at the Colosseum',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/carnage-at-the-colosseum',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'fields' => [
                    'category' => 'Program',
                    'tags' => ['Braindance', 'Extreme'],
                    'ram' => 3,
                    'cost' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '6']],
                    'colors' => ['Red'],
                    'sell_tag' => true,
                ],
                'abilities' => [
                    'block-1' => [
                        'kind' => 'ability',
                        'reference_text' => 'Play this Program for -1 €$ for each friendly Gig with 8+ value, to a minimum of 1 €$.',
                    ],
                    'block-2' => ['kind' => 'ability', 'reference_text' => 'Defeat a rival Unit with less power than a friendly Unit.'],
                ],
                'external_references' => [['kind' => 'weirdco-card', 'identifier' => '81fb66ee-b054-4f78-b0c9-7d2c9ff53435']],
            ],
            'cyberpunk-rogue-amendiares-preem-solo' => [
                'name' => 'Rogue Amendiares',
                'subtitle' => 'Preem Solo',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/rogue-amendiares-preem-solo',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'fields' => [
                    'category' => 'Legend',
                    'tags' => ['Merc'],
                    'ram' => 2,
                    'cost' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '7']],
                    'power' => '7',
                    'colors' => ['Yellow'],
                    'sell_tag' => true,
                ],
                'abilities' => [
                    'block-1' => [
                        'kind' => 'keyword',
                        'name' => 'GO SOLO',
                        'reference_text' => '(Pay this Legend\'s cost to play it as a ready Unit. It can attack this turn. If it leaves the field, remove it from the game.)',
                    ],
                    'block-2' => [
                        'kind' => 'ability',
                        'reference_text' => 'When a friendly Legend steals a Gig, if its value is even, draw 1. If its value is odd, a Rival discards 1.',
                    ],
                ],
                'external_references' => [['kind' => 'weirdco-card', 'identifier' => '012b0300-6af1-417e-86a2-dc208a60ac15']],
            ],
            'cyberpunk-dum-dum-maelstrom-triggerman' => [
                'name' => 'Dum Dum',
                'subtitle' => 'Maelstrom Triggerman',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/dum-dum-maelstrom-triggerman',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'fields' => [
                    'category' => 'Legend',
                    'tags' => ['Ganger', 'Maelstrom'],
                    'ram' => 2,
                    'colors' => ['Yellow'],
                    'sell_tag' => true,
                ],
                'abilities' => [
                    'block-1' => [
                        'kind' => 'keyword',
                        'name' => 'CALL',
                        'reference_text' => 'You may defeat a friendly Gear. If you do, draw 2. Otherwise, draw 1.',
                    ],
                    'block-2' => [
                        'kind' => 'keyword',
                        'name' => 'QUICK',
                        'reference_text' => 'Give a friendly Unit +1 power this turn for each of its equipped Gear.',
                        'cost' => [
                            ['kind' => 'resource', 'symbol' => '€$', 'quantity' => '1'],
                            ['kind' => 'action', 'symbol' => 'Spend', 'quantity' => null],
                        ],
                    ],
                ],
                'external_references' => [['kind' => 'weirdco-card', 'identifier' => '3b3f941d-aa58-4337-99dc-4af3fd3ccd47']],
            ],
            'cyberpunk-kerry-eurodyne-axe-attitude-audience' => [
                'name' => 'Kerry Eurodyne',
                'subtitle' => 'Axe, Attitude, Audience',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/kerry-eurodyne-axe-attitude-audience',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'fields' => [
                    'category' => 'Legend',
                    'tags' => ['Rocker', 'Samurai'],
                    'ram' => 2,
                    'colors' => ['Yellow'],
                    'sell_tag' => true,
                ],
                'abilities' => [
                    'block-1' => [
                        'kind' => 'ability',
                        'reference_text' => 'When you roll in a Gig from your fixer area, you may ignore the result and reroll it once.',
                    ],
                    'block-2' => [
                        'kind' => 'ability',
                        'reference_text' => 'When you roll a min or max value on a Gig, draw 1. If it\'s a d20, draw 3 instead.',
                    ],
                ],
                'external_references' => [['kind' => 'weirdco-card', 'identifier' => '5a441989-2997-40a2-a72e-08ca1442a7f3']],
            ],
            'cyberpunk-muamar-reyes-el-capita-n' => [
                'name' => 'Muamar Reyes',
                'subtitle' => 'El Capitán',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/muamar-reyes-el-capita-n',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'fields' => ['category' => 'Legend', 'tags' => ['Fixer'], 'ram' => 2, 'colors' => ['Yellow'], 'sell_tag' => true],
                'abilities' => [
                    'block-1' => [
                        'kind' => 'keyword',
                        'name' => 'CALL',
                        'reference_text' => "Choose one effect.\n- A friendly Unit can't be defeated in a fight this turn.\n- Draw 1.",
                    ],
                    'block-2' => [
                        'kind' => 'ability',
                        'reference_text' => 'Adjust a Gig by 1.',
                        'cost' => [['kind' => 'action', 'symbol' => 'Spend', 'quantity' => null]],
                    ],
                ],
                'external_references' => [['kind' => 'weirdco-card', 'identifier' => 'fc516d53-5fd8-43dd-8349-9e60f0606efa']],
            ],
            'cyberpunk-river-ward-detective-on-the-hunt' => [
                'name' => 'River Ward',
                'subtitle' => 'Detective on the Hunt',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/river-ward-detective-on-the-hunt',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'fields' => ['category' => 'Legend', 'tags' => ['NCPD'], 'ram' => 2, 'colors' => ['Yellow'], 'sell_tag' => true],
                'abilities' => [
                    'block-1' => [
                        'kind' => 'keyword',
                        'name' => 'QUICK',
                        'reference_text' => 'Play a Gear with cost 2 or less from your hand for free.',
                        'cost' => [['kind' => 'action', 'symbol' => 'Spend', 'quantity' => null]],
                    ],
                    'block-2' => [
                        'kind' => 'ability',
                        'reference_text' => 'When a friendly equipped Unit is defeated, search the top 2 cards of your deck and trash 1.',
                    ],
                ],
                'external_references' => [['kind' => 'weirdco-card', 'identifier' => 'e64e2978-695b-4fc5-b17b-62c710a11c47']],
            ],
            'cyberpunk-secondhand-bombus' => [
                'name' => 'Secondhand Bombus',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/secondhand-bombus',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'fields' => [
                    'category' => 'Unit',
                    'tags' => ['Drone', 'Zetatech'],
                    'ram' => 2,
                    'cost' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '2']],
                    'power' => '0',
                    'colors' => ['Yellow'],
                    'sell_tag' => false,
                ],
                'abilities' => [
                    'block-1' => [
                        'kind' => 'keyword',
                        'name' => 'BLOCKER',
                        'reference_text' => '(You may spend this Unit to redirect a rival Unit\'s attack to it instead.)',
                    ],
                    'block-2' => ['kind' => 'ability', 'reference_text' => '(Units with power 0 don\'t steal Gigs.)'],
                ],
                'external_references' => [['kind' => 'weirdco-card', 'identifier' => 'b05cb065-309e-45a3-bbe0-20f4b6ea71aa']],
            ],
            'cyberpunk-sketchy-ripper' => [
                'name' => 'Sketchy Ripper',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/sketchy-ripper',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'fields' => [
                    'category' => 'Unit',
                    'tags' => ['Ganger', 'Ripperdoc', 'Scavenger'],
                    'ram' => 2,
                    'cost' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '2']],
                    'power' => '0',
                    'colors' => ['Yellow'],
                    'sell_tag' => false,
                ],
                'abilities' => [
                    'block-1' => [
                        'kind' => 'keyword',
                        'name' => 'ATTACK',
                        'reference_text' => 'Search the top 3 cards of your deck. Reveal a Gear and add it to your hand. Bottom-deck the rest.',
                    ],
                    'block-2' => ['kind' => 'ability', 'reference_text' => '(Units with power 0 don\'t steal Gigs.)'],
                ],
                'external_references' => [['kind' => 'weirdco-card', 'identifier' => 'b3b40c68-705b-41ff-ae10-4132497c4a39']],
            ],
            'cyberpunk-augmented-negotiators' => [
                'name' => 'Augmented Negotiators',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/augmented-negotiators',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'fields' => [
                    'category' => 'Unit',
                    'tags' => ['Arasaka', 'Corpo'],
                    'ram' => 1,
                    'cost' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '3']],
                    'power' => '2',
                    'colors' => ['Yellow'],
                    'sell_tag' => false,
                ],
                'abilities' => [
                    'block-1' => [
                        'kind' => 'keyword',
                        'name' => 'BLOCKER',
                        'reference_text' => '(You may spend this Unit to redirect a rival Unit\'s attack to it instead.)',
                    ],
                    'block-2' => ['kind' => 'ability', 'reference_text' => 'When this Unit uses {Blocker}, a Rival discards 1.'],
                ],
                'external_references' => [['kind' => 'weirdco-card', 'identifier' => 'ce45cb9d-430a-4ccf-bb4b-acf0b76120e0']],
            ],
            'cyberpunk-maelstrom-goons' => [
                'name' => 'Maelstrom Goons',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/maelstrom-goons',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'fields' => [
                    'category' => 'Unit',
                    'tags' => ['Ganger', 'Maelstrom'],
                    'ram' => 2,
                    'cost' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '3']],
                    'power' => '3',
                    'colors' => ['Yellow'],
                    'sell_tag' => false,
                ],
                'abilities' => [
                    'block-1' => [
                        'kind' => 'ability',
                        'reference_text' => 'When this Unit steals a Gig, if it\'s equipped, a Rival discards 1.',
                    ],
                ],
                'external_references' => [['kind' => 'weirdco-card', 'identifier' => 'f57094f7-0720-4ba5-9a71-aafbc714d65a']],
            ],
            'cyberpunk-viktor-vektor-you-might-feel-a-little-pinch' => [
                'name' => 'Viktor Vektor',
                'subtitle' => 'You Might Feel a Little Pinch',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/viktor-vektor-you-might-feel-a-little-pinch',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'fields' => [
                    'category' => 'Unit',
                    'tags' => ['Ripperdoc'],
                    'ram' => 2,
                    'cost' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '3']],
                    'power' => '3',
                    'colors' => ['Yellow'],
                    'sell_tag' => false,
                ],
                'abilities' => [
                    'block-1' => [
                        'kind' => 'keyword',
                        'name' => 'PLAY',
                        'reference_text' => 'Play a CYBERWARE Gear with cost 2 or less from your trash for free. Equip it only to another friendly Unit.',
                    ],
                ],
                'external_references' => [['kind' => 'weirdco-card', 'identifier' => '647bb074-197f-4059-bac5-251b47c98287']],
            ],
            'cyberpunk-gilded-mato-n' => [
                'name' => 'Gilded Matón',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/gilded-mato-n',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'fields' => [
                    'category' => 'Unit',
                    'tags' => ['Ganger', 'Valentino'],
                    'ram' => 2,
                    'cost' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '4']],
                    'power' => '3',
                    'colors' => ['Yellow'],
                    'sell_tag' => false,
                ],
                'abilities' => [
                    'block-1' => [
                        'kind' => 'keyword',
                        'name' => 'PLAY',
                        'reference_text' => 'You may defeat a friendly Gear. If you do, defeat a rival Unit with cost 3 or less.',
                    ],
                ],
                'external_references' => [['kind' => 'weirdco-card', 'identifier' => '1f71ec32-3c11-466b-bcdd-a8a3009ea8ac']],
            ],
            'cyberpunk-hanako-arasaka-in-a-gilded-cage' => [
                'name' => 'Hanako Arasaka',
                'subtitle' => 'In a Gilded Cage',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/hanako-arasaka-in-a-gilded-cage',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'fields' => [
                    'category' => 'Unit',
                    'tags' => ['Arasaka', 'Corpo', 'Netrunner'],
                    'ram' => 2,
                    'cost' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '4']],
                    'power' => '1',
                    'colors' => ['Yellow'],
                    'sell_tag' => false,
                ],
                'abilities' => [
                    'block-1' => [
                        'kind' => 'keyword',
                        'name' => 'PLAY',
                        'reference_text' => 'Search the top 4 cards of your deck. Reveal any number of cards with cost equal to any friendly Gig values and add them to your hand. Bottom-deck the rest.',
                    ],
                ],
                'external_references' => [['kind' => 'weirdco-card', 'identifier' => '2902da45-ec28-4971-a731-ea1eda4c6ba1']],
            ],
            'cyberpunk-offduty-malfini' => [
                'name' => 'Offduty Malfini',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/offduty-malfini',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'fields' => [
                    'category' => 'Unit',
                    'tags' => ['Ganger', 'Voodoo Boys'],
                    'ram' => 2,
                    'cost' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '4']],
                    'power' => '5',
                    'colors' => ['Yellow'],
                    'sell_tag' => false,
                ],
                'abilities' => [
                    'block-1' => ['kind' => 'keyword', 'name' => 'PLAY', 'reference_text' => 'Spend this Unit and a rival Unit.'],
                ],
                'external_references' => [['kind' => 'weirdco-card', 'identifier' => '3ce6b982-7bba-46f1-8832-8867ec3588d4']],
            ],
        ],
        'printings' => [
            'cyberpunk-1c3de235-c8a3-4d05-8f8a-7e9c12b799b2' => [
                'number' => '005a',
                'rarity' => 'Rare',
                'name' => 'V — Gosse Des Rues',
                'card' => 'cyberpunk-v-streetkid',
                'artist' => 'Olgierd Ciszak',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/v-streetkid?printing=1c3de235-c8a3-4d05-8f8a-7e9c12b799b2',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'cyberpunk-1c3de235-c8a3-4d05-8f8a-7e9c12b799b2-front'],
                'namespace' => 'MS01 - WNC [A]',
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Legend']]],
                            'tags' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'MERC']]],
                            'ram' => ['status' => 'known', 'value' => 2],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '5']]],
                            'power' => ['status' => 'known', 'value' => '6'],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'V']]],
                            'subtitle' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Gosse Des Rues']]],
                            'flavor_text' => ['status' => 'absent'],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Red']]],
                            'sell_tag' => ['status' => 'known', 'value' => true],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'keyword',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'CALL']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => 'Jetez 3. Puis, ajoutez 1 Programme BRAINDANCE de votre défausse à votre main.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'keyword',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'GO SOLO']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => '(Payez le coût de cette Légende pour la jouer comme une Unité préparée. Elle peut attaquer ce tour-ci. Si elle quitte le terrain, retirez-la de la partie.)',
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
                'source_identity' => [
                    'provider' => 'weirdco',
                    'identifier' => '1c3de235-c8a3-4d05-8f8a-7e9c12b799b2',
                    'language_code' => 'fr',
                    'release' => 'welcometonightcityretail-fr',
                    'illustration' => '005a',
                ],
                'group' => 'cyberpunk-v-streetkid-art',
            ],
            'cyberpunk-27a443ba-ff83-4814-adb2-6607e741c150' => [
                'number' => '026',
                'rarity' => 'Uncommon',
                'name' => 'Satori — Lame De Saburo',
                'card' => 'cyberpunk-satori-sword-of-saburo',
                'artist' => 'Ivan Shavrin',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/satori-sword-of-saburo?printing=27a443ba-ff83-4814-adb2-6607e741c150',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'cyberpunk-27a443ba-ff83-4814-adb2-6607e741c150-front'],
                'namespace' => 'MS01 - WNC [A]',
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Gear']]],
                            'tags' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'ARASAKA'],
                                    ['language_code' => 'fr', 'text' => 'WEAPON'],
                                ],
                            ],
                            'ram' => ['status' => 'known', 'value' => 1],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '2']]],
                            'power' => ['status' => 'known', 'value' => '+2'],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Satori']]],
                            'subtitle' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Lame De Saburo']]],
                            'flavor_text' => ['status' => 'absent'],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Red']]],
                            'sell_tag' => ['status' => 'known', 'value' => true],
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
                                                'text' => '(Équipez à une Unité alliée ou Légende alliée face visible.)',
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
                                                'text' => 'Quand cette Unité gagne un combat contre une Unité rivale, piochez 1.',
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
                'source_identity' => [
                    'provider' => 'weirdco',
                    'identifier' => '27a443ba-ff83-4814-adb2-6607e741c150',
                    'language_code' => 'fr',
                    'release' => 'welcometonightcityretail-fr',
                ],
            ],
            'cyberpunk-60646f9f-d3bd-465f-9ae2-fc16e40d5543' => [
                'number' => '024',
                'rarity' => 'Uncommon',
                'name' => 'Émetteur Deadman',
                'card' => 'cyberpunk-deadman-transmitter',
                'artist' => 'ADIA',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/deadman-transmitter?printing=60646f9f-d3bd-465f-9ae2-fc16e40d5543',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'cyberpunk-60646f9f-d3bd-465f-9ae2-fc16e40d5543-front'],
                'namespace' => 'MS01 - WNC [A]',
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Gear']]],
                            'tags' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'CYBERWARE'],
                                    ['language_code' => 'fr', 'text' => 'TRAUMA TEAM'],
                                ],
                            ],
                            'ram' => ['status' => 'known', 'value' => 3],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '3']]],
                            'power' => ['status' => 'known', 'value' => '+1'],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Émetteur Deadman']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Red']]],
                            'sell_tag' => ['status' => 'known', 'value' => true],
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
                                                'text' => '(Équipez à une Unité alliée ou Légende alliée face visible.)',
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
                                                'text' => 'Si cette Unité devait être éliminée, éliminez son « ÉMETTEUR DEADMAN » à la place.',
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
                'source_identity' => [
                    'provider' => 'weirdco',
                    'identifier' => '60646f9f-d3bd-465f-9ae2-fc16e40d5543',
                    'language_code' => 'fr',
                    'release' => 'welcometonightcityretail-fr',
                ],
            ],
            'cyberpunk-2a126574-6fa8-4fd4-81c0-7b210acf9140' => [
                'number' => '027',
                'rarity' => 'Common',
                'name' => 'Tout Est Perdu',
                'card' => 'cyberpunk-all-is-lost',
                'artist' => 'Fabrizio De Tommaso',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/all-is-lost?printing=2a126574-6fa8-4fd4-81c0-7b210acf9140',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'cyberpunk-2a126574-6fa8-4fd4-81c0-7b210acf9140-front'],
                'namespace' => 'MS01 - WNC [A]',
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Program']]],
                            'tags' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'ZETATECH']]],
                            'ram' => ['status' => 'known', 'value' => 2],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '1']]],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Tout Est Perdu']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'power' => ['status' => 'absent'],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Red']]],
                            'sell_tag' => ['status' => 'known', 'value' => true],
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
                                            ['language_code' => 'fr', 'text' => 'Jetez 3. Ajoutez une Unité parmi elles à votre main.'],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
                'source_identity' => [
                    'provider' => 'weirdco',
                    'identifier' => '2a126574-6fa8-4fd4-81c0-7b210acf9140',
                    'language_code' => 'fr',
                    'release' => 'welcometonightcityretail-fr',
                ],
            ],
            'cyberpunk-28361642-44c6-4cda-8159-138f3f8c9ca4' => [
                'number' => '031',
                'rarity' => 'Common',
                'name' => 'Détonation',
                'card' => 'cyberpunk-detonate',
                'artist' => 'Michal Ivan',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/detonate?printing=28361642-44c6-4cda-8159-138f3f8c9ca4',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'cyberpunk-28361642-44c6-4cda-8159-138f3f8c9ca4-front'],
                'namespace' => 'MS01 - WNC [A]',
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Program']]],
                            'tags' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'QUICKHACK']]],
                            'ram' => ['status' => 'known', 'value' => 2],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '1']]],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Détonation']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'power' => ['status' => 'absent'],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Red']]],
                            'sell_tag' => ['status' => 'known', 'value' => true],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'keyword',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'QUICK']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'fr', 'text' => 'Éliminez un Gear rival de Power 2 ou moins.']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
                'source_identity' => [
                    'provider' => 'weirdco',
                    'identifier' => '28361642-44c6-4cda-8159-138f3f8c9ca4',
                    'language_code' => 'fr',
                    'release' => 'welcometonightcityretail-fr',
                ],
            ],
            'cyberpunk-7aa164ad-6d15-4177-862d-77c44662eda0' => [
                'number' => '033',
                'rarity' => 'Uncommon',
                'name' => 'Assemblage Industriel',
                'card' => 'cyberpunk-industrial-assembly',
                'artist' => 'Alexander Dudar',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/industrial-assembly?printing=7aa164ad-6d15-4177-862d-77c44662eda0',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'cyberpunk-7aa164ad-6d15-4177-862d-77c44662eda0-front'],
                'namespace' => 'MS01 - WNC [A]',
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Program']]],
                            'tags' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'ARASAKA'],
                                    ['language_code' => 'fr', 'text' => 'BRAINDANCE'],
                                ],
                            ],
                            'ram' => ['status' => 'known', 'value' => 1],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '1']]],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Assemblage Industriel']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'power' => ['status' => 'absent'],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Red']]],
                            'sell_tag' => ['status' => 'known', 'value' => true],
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
                                                'text' => 'Augmentez un Gig jusqu\'à +4. Si vous contrôlez un Gig de valeur 8+, piochez 1.',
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
                'source_identity' => [
                    'provider' => 'weirdco',
                    'identifier' => '7aa164ad-6d15-4177-862d-77c44662eda0',
                    'language_code' => 'fr',
                    'release' => 'welcometonightcityretail-fr',
                ],
            ],
            'cyberpunk-cd1dafa4-e995-4035-81c8-cd516c6348dc' => [
                'number' => '028',
                'rarity' => 'Uncommon',
                'name' => 'Soif de Destruction',
                'card' => 'cyberpunk-appetite-for-destruction',
                'artist' => 'Miguel Valderrama & Jason Wordie',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/appetite-for-destruction?printing=cd1dafa4-e995-4035-81c8-cd516c6348dc',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'cyberpunk-cd1dafa4-e995-4035-81c8-cd516c6348dc-front'],
                'namespace' => 'MS01 - WNC [A]',
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Program']]],
                            'tags' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'GANGER']]],
                            'ram' => ['status' => 'known', 'value' => 4],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '3']]],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Soif de Destruction']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'power' => ['status' => 'absent'],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Red']]],
                            'sell_tag' => ['status' => 'known', 'value' => true],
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
                                                'text' => 'La prochaine fois qu\'une Unité alliée gagne un combat avec 3+ Power d\'écart ce tour-ci, elle vole aussi un Gig.',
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
                'source_identity' => [
                    'provider' => 'weirdco',
                    'identifier' => 'cd1dafa4-e995-4035-81c8-cd516c6348dc',
                    'language_code' => 'fr',
                    'release' => 'welcometonightcityretail-fr',
                ],
            ],
            'cyberpunk-7efd500f-d130-46e0-a3dd-7cf77d34e6c8' => [
                'number' => '029',
                'rarity' => 'Uncommon',
                'name' => 'Bonnie et Clyde',
                'card' => 'cyberpunk-bonnie-and-clyde',
                'artist' => 'Rion Chow',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/bonnie-and-clyde?printing=7efd500f-d130-46e0-a3dd-7cf77d34e6c8',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'cyberpunk-7efd500f-d130-46e0-a3dd-7cf77d34e6c8-front'],
                'namespace' => 'MS01 - WNC [A]',
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Program']]],
                            'tags' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'BRAINDANCE']]],
                            'ram' => ['status' => 'known', 'value' => 3],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '3']]],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Bonnie et Clyde']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'power' => ['status' => 'absent'],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Red']]],
                            'sell_tag' => ['status' => 'known', 'value' => true],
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
                                                'text' => 'Éliminez une Unité rivale de Power 4 ou moins. Vous pouvez en éliminer 2 à la place si un Rival contrôle au moins 2 Gigs de plus que vous.',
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
                'source_identity' => [
                    'provider' => 'weirdco',
                    'identifier' => '7efd500f-d130-46e0-a3dd-7cf77d34e6c8',
                    'language_code' => 'fr',
                    'release' => 'welcometonightcityretail-fr',
                ],
            ],
            'cyberpunk-a0c8883d-7b8b-4b1f-bb6b-8f4c762f3fdd' => [
                'number' => '034',
                'rarity' => 'Common',
                'name' => 'Au Bord du Gouffre',
                'card' => 'cyberpunk-over-the-edge',
                'artist' => 'Roberto Ricci',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/over-the-edge?printing=a0c8883d-7b8b-4b1f-bb6b-8f4c762f3fdd',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'cyberpunk-a0c8883d-7b8b-4b1f-bb6b-8f4c762f3fdd-front'],
                'namespace' => 'MS01 - WNC [A]',
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Program']]],
                            'tags' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'MERC']]],
                            'ram' => ['status' => 'known', 'value' => 2],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '3']]],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Au Bord du Gouffre']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'power' => ['status' => 'absent'],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Red']]],
                            'sell_tag' => ['status' => 'known', 'value' => true],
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
                                                'text' => 'Éliminez une Unité de Power inférieur ou égal à la valeur d\'un d20 allié.',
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
                'source_identity' => [
                    'provider' => 'weirdco',
                    'identifier' => 'a0c8883d-7b8b-4b1f-bb6b-8f4c762f3fdd',
                    'language_code' => 'fr',
                    'release' => 'welcometonightcityretail-fr',
                ],
            ],
            'cyberpunk-4b69c5fd-0c32-46f8-9dc5-9b00a7b992db' => [
                'number' => '032',
                'rarity' => 'Uncommon',
                'name' => 'Diplomatie du Pistolet',
                'card' => 'cyberpunk-gunpoint-diplomacy',
                'artist' => 'Rafael de Latorre',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/gunpoint-diplomacy?printing=4b69c5fd-0c32-46f8-9dc5-9b00a7b992db',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'cyberpunk-4b69c5fd-0c32-46f8-9dc5-9b00a7b992db-front'],
                'namespace' => 'MS01 - WNC [A]',
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Program']]],
                            'tags' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'GANGER'], ['language_code' => 'fr', 'text' => 'PLAN']],
                            ],
                            'ram' => ['status' => 'known', 'value' => 3],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '4']]],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Diplomatie du Pistolet']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'power' => ['status' => 'absent'],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Red']]],
                            'sell_tag' => ['status' => 'known', 'value' => true],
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
                                                'text' => "Donnez ces effets à une Unité alliée. Si vous avez moins de ★ (Street Cred) qu'un Rival, il choisit un effet pour vous à la place.\n- La prochaine fois que cette Unité attaque ce tour-ci, elle peut attaquer les Unités préparées.\n- Donnez +3 Power à cette Unité ce tour-ci.",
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
                'source_identity' => [
                    'provider' => 'weirdco',
                    'identifier' => '4b69c5fd-0c32-46f8-9dc5-9b00a7b992db',
                    'language_code' => 'fr',
                    'release' => 'welcometonightcityretail-fr',
                ],
            ],
            'cyberpunk-7fc9d781-e615-418b-a85e-0a15d1870df0' => [
                'number' => '035',
                'rarity' => 'Rare',
                'name' => 'Souvenirs en Lambeaux',
                'card' => 'cyberpunk-shattered-memories',
                'artist' => 'Max Fiumara',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/shattered-memories?printing=7fc9d781-e615-418b-a85e-0a15d1870df0',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'cyberpunk-7fc9d781-e615-418b-a85e-0a15d1870df0-front'],
                'namespace' => 'MS01 - WNC [A]',
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Program']]],
                            'tags' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'BRAINDANCE']]],
                            'ram' => ['status' => 'known', 'value' => 2],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '4']]],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Souvenirs en Lambeaux']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'power' => ['status' => 'absent'],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Red']]],
                            'sell_tag' => ['status' => 'known', 'value' => true],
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
                                            ['language_code' => 'fr', 'text' => 'Chaque joueur défausse sa main et peut piocher 5.'],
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
                                                'text' => 'Si le nombre total de cartes défaussées est égal à la valeur d\'un Gig allié, piochez 2.',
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
                'source_identity' => [
                    'provider' => 'weirdco',
                    'identifier' => '7fc9d781-e615-418b-a85e-0a15d1870df0',
                    'language_code' => 'fr',
                    'release' => 'welcometonightcityretail-fr',
                ],
            ],
            'cyberpunk-150dad5f-7c0a-4a39-a69b-9f4c118bc28f' => [
                'number' => '030',
                'rarity' => 'Common',
                'name' => 'Massacre au Colisée',
                'card' => 'cyberpunk-carnage-at-the-colosseum',
                'artist' => 'Matías Bergara',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/carnage-at-the-colosseum?printing=150dad5f-7c0a-4a39-a69b-9f4c118bc28f',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'cyberpunk-150dad5f-7c0a-4a39-a69b-9f4c118bc28f-front'],
                'namespace' => 'MS01 - WNC [A]',
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Program']]],
                            'tags' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'BRAINDANCE'],
                                    ['language_code' => 'fr', 'text' => 'EXTREME'],
                                ],
                            ],
                            'ram' => ['status' => 'known', 'value' => 3],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '6']]],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Massacre au Colisée']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'power' => ['status' => 'absent'],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Red']]],
                            'sell_tag' => ['status' => 'known', 'value' => true],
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
                                                'text' => 'Jouez ce Programme pour -1 €$ par Gig allié de valeur 8+, jusqu\'à un minimum de 1 €$.',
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
                                                'text' => 'Éliminez une Unité rivale de Power inférieur à une Unité alliée.',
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
                'source_identity' => [
                    'provider' => 'weirdco',
                    'identifier' => '150dad5f-7c0a-4a39-a69b-9f4c118bc28f',
                    'language_code' => 'fr',
                    'release' => 'welcometonightcityretail-fr',
                ],
            ],
            'cyberpunk-d4d4e4b0-0180-4252-bad6-b1aab80f9544' => [
                'number' => '040',
                'rarity' => 'Rare',
                'name' => 'Rogue Amendiares — Solo Premios',
                'card' => 'cyberpunk-rogue-amendiares-preem-solo',
                'artist' => 'Olgierd Ciszak',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/rogue-amendiares-preem-solo?printing=d4d4e4b0-0180-4252-bad6-b1aab80f9544',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'cyberpunk-d4d4e4b0-0180-4252-bad6-b1aab80f9544-front'],
                'namespace' => 'MS01 - WNC [A]',
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Legend']]],
                            'tags' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'MERC']]],
                            'ram' => ['status' => 'known', 'value' => 2],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '7']]],
                            'power' => ['status' => 'known', 'value' => '7'],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Rogue Amendiares']]],
                            'subtitle' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Solo Premios']]],
                            'flavor_text' => ['status' => 'absent'],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Yellow']]],
                            'sell_tag' => ['status' => 'known', 'value' => true],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'keyword',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'GO SOLO']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => '(Payez le coût de cette Légende pour la jouer comme une Unité préparée. Elle peut attaquer ce tour-ci. Si elle quitte le terrain, retirez-la de la partie.)',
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
                                                'text' => 'Quand une Légende alliée vole un Gig, si sa valeur est paire, piochez 1. Si sa valeur est impaire, un Rival défausse 1.',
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
                'source_identity' => [
                    'provider' => 'weirdco',
                    'identifier' => 'd4d4e4b0-0180-4252-bad6-b1aab80f9544',
                    'language_code' => 'fr',
                    'release' => 'welcometonightcityretail-fr',
                ],
            ],
            'cyberpunk-65a67458-6a1f-47f8-913d-281ce8585f78' => [
                'number' => '036',
                'rarity' => 'Rare',
                'name' => 'Dum Dum — As de la Gâchette du Maelstrom',
                'card' => 'cyberpunk-dum-dum-maelstrom-triggerman',
                'artist' => 'Łukasz Poller',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/dum-dum-maelstrom-triggerman?printing=65a67458-6a1f-47f8-913d-281ce8585f78',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'cyberpunk-65a67458-6a1f-47f8-913d-281ce8585f78-front'],
                'namespace' => 'MS01 - WNC [A]',
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Legend']]],
                            'tags' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'GANGER'],
                                    ['language_code' => 'fr', 'text' => 'MAELSTROM'],
                                ],
                            ],
                            'ram' => ['status' => 'known', 'value' => 2],
                            'power' => ['status' => 'known', 'value' => '0'],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Dum Dum']]],
                            'subtitle' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'As de la Gâchette du Maelstrom']],
                            ],
                            'flavor_text' => ['status' => 'absent'],
                            'cost' => ['status' => 'absent'],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Yellow']]],
                            'sell_tag' => ['status' => 'known', 'value' => true],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'keyword',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'CALL']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => 'Vous pouvez éliminer un Gear allié. Si vous le faites, piochez 2. Sinon, piochez 1.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'keyword',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'QUICK']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => 'Donnez +1 Power à une Unité alliée ce tour-ci pour chacun de ses Gears équipés.',
                                            ],
                                        ],
                                    ],
                                    'cost' => [
                                        'status' => 'known',
                                        'value' => [
                                            ['kind' => 'resource', 'symbol' => '€$', 'quantity' => '1'],
                                            ['kind' => 'action', 'symbol' => 'Spend', 'quantity' => null],
                                        ],
                                    ],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
                'source_identity' => [
                    'provider' => 'weirdco',
                    'identifier' => '65a67458-6a1f-47f8-913d-281ce8585f78',
                    'language_code' => 'fr',
                    'release' => 'welcometonightcityretail-fr',
                ],
            ],
            'cyberpunk-f4d379a4-7279-4ea7-a38a-86aafc4e5351' => [
                'number' => '037',
                'rarity' => 'Rare',
                'name' => 'Kerry Eurodyne — Une Gratte, du Style et un Public',
                'card' => 'cyberpunk-kerry-eurodyne-axe-attitude-audience',
                'artist' => 'Daniel Valaisis',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/kerry-eurodyne-axe-attitude-audience?printing=f4d379a4-7279-4ea7-a38a-86aafc4e5351',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'cyberpunk-f4d379a4-7279-4ea7-a38a-86aafc4e5351-front'],
                'namespace' => 'MS01 - WNC [A]',
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Legend']]],
                            'tags' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'ROCKER'],
                                    ['language_code' => 'fr', 'text' => 'SAMURAI'],
                                ],
                            ],
                            'ram' => ['status' => 'known', 'value' => 2],
                            'power' => ['status' => 'known', 'value' => '0'],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Kerry Eurodyne']]],
                            'subtitle' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Une Gratte, du Style et un Public']],
                            ],
                            'flavor_text' => ['status' => 'absent'],
                            'cost' => ['status' => 'absent'],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Yellow']]],
                            'sell_tag' => ['status' => 'known', 'value' => true],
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
                                                'text' => 'Quand vous lancez un Gig de votre zone Fixer, vous pouvez ignorer le résultat et le relancer une fois.',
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
                                                'text' => 'Quand vous obtenez la valeur minimum ou maximum d\'un Gig sur un lancer, piochez 1. Si c\'est un d20, piochez 3',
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
                'source_identity' => [
                    'provider' => 'weirdco',
                    'identifier' => 'f4d379a4-7279-4ea7-a38a-86aafc4e5351',
                    'language_code' => 'fr',
                    'release' => 'welcometonightcityretail-fr',
                ],
            ],
            'cyberpunk-cccf3bd9-d7c1-4950-a7c7-9167c197a2f3' => [
                'number' => '038',
                'rarity' => 'Rare',
                'name' => 'Muamar Reyes — El Capitán',
                'card' => 'cyberpunk-muamar-reyes-el-capita-n',
                'artist' => 'Mooncolony',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/muamar-reyes-el-capita-n?printing=cccf3bd9-d7c1-4950-a7c7-9167c197a2f3',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'cyberpunk-cccf3bd9-d7c1-4950-a7c7-9167c197a2f3-front'],
                'namespace' => 'MS01 - WNC [A]',
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Legend']]],
                            'tags' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'FIXER']]],
                            'ram' => ['status' => 'known', 'value' => 2],
                            'power' => ['status' => 'known', 'value' => '0'],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Muamar Reyes']]],
                            'subtitle' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'El Capitán']]],
                            'flavor_text' => ['status' => 'absent'],
                            'cost' => ['status' => 'absent'],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Yellow']]],
                            'sell_tag' => ['status' => 'known', 'value' => true],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'keyword',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'CALL']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => "Choisissez un effet.\n- Une Unité alliée ne peut pas être éliminée au combat ce tour-ci.\n- Piochez 1.",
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
                                        'value' => [['language_code' => 'fr', 'text' => 'Ajustez un Gig de +1 ou -1.']],
                                    ],
                                    'cost' => [
                                        'status' => 'known',
                                        'value' => [['kind' => 'action', 'symbol' => 'Spend', 'quantity' => null]],
                                    ],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
                'source_identity' => [
                    'provider' => 'weirdco',
                    'identifier' => 'cccf3bd9-d7c1-4950-a7c7-9167c197a2f3',
                    'language_code' => 'fr',
                    'release' => 'welcometonightcityretail-fr',
                ],
            ],
            'cyberpunk-ca4226eb-715f-4b3b-89a6-07a3208e3a90' => [
                'number' => '039',
                'rarity' => 'Rare',
                'name' => 'River Ward — Détective en Action',
                'card' => 'cyberpunk-river-ward-detective-on-the-hunt',
                'artist' => 'Daniel Valaisis',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/river-ward-detective-on-the-hunt?printing=ca4226eb-715f-4b3b-89a6-07a3208e3a90',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'cyberpunk-ca4226eb-715f-4b3b-89a6-07a3208e3a90-front'],
                'namespace' => 'MS01 - WNC [A]',
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Legend']]],
                            'tags' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'NCPD']]],
                            'ram' => ['status' => 'known', 'value' => 2],
                            'power' => ['status' => 'known', 'value' => '0'],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'River Ward']]],
                            'subtitle' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Détective en Action']],
                            ],
                            'flavor_text' => ['status' => 'absent'],
                            'cost' => ['status' => 'absent'],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Yellow']]],
                            'sell_tag' => ['status' => 'known', 'value' => true],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'keyword',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'QUICK']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => 'Jouez gratuitement un Gear de coût 2 ou moins de votre main.',
                                            ],
                                        ],
                                    ],
                                    'cost' => [
                                        'status' => 'known',
                                        'value' => [['kind' => 'action', 'symbol' => 'Spend', 'quantity' => null]],
                                    ],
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
                                                'text' => 'Quand une Unité alliée équipée est éliminée, regardez les 2 cartes du dessus de votre deck et jetez 1.',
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
                'source_identity' => [
                    'provider' => 'weirdco',
                    'identifier' => 'ca4226eb-715f-4b3b-89a6-07a3208e3a90',
                    'language_code' => 'fr',
                    'release' => 'welcometonightcityretail-fr',
                ],
            ],
            'cyberpunk-efa44196-731f-467d-8cbe-fce7a2c06d58' => [
                'number' => '053',
                'rarity' => 'Common',
                'name' => 'Bombus d\'Occasion',
                'card' => 'cyberpunk-secondhand-bombus',
                'artist' => 'Luca Claretti',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/secondhand-bombus?printing=efa44196-731f-467d-8cbe-fce7a2c06d58',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'cyberpunk-efa44196-731f-467d-8cbe-fce7a2c06d58-front'],
                'namespace' => 'MS01 - WNC [A]',
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Unit']]],
                            'tags' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'DRONE'],
                                    ['language_code' => 'fr', 'text' => 'ZETATECH'],
                                ],
                            ],
                            'ram' => ['status' => 'known', 'value' => 2],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '2']]],
                            'power' => ['status' => 'known', 'value' => '0'],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Bombus d\'Occasion']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Yellow']]],
                            'sell_tag' => ['status' => 'known', 'value' => false],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'keyword',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'BLOCKER']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => '(Vous pouvez épuiser cette Unité pour rediriger vers elle l\'attaque d\'une Unité rivale.)',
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
                                            ['language_code' => 'fr', 'text' => '(Les Unités de Power 0 ne volent pas de Gig.)'],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
                'source_identity' => [
                    'provider' => 'weirdco',
                    'identifier' => 'efa44196-731f-467d-8cbe-fce7a2c06d58',
                    'language_code' => 'fr',
                    'release' => 'welcometonightcityretail-fr',
                ],
            ],
            'cyberpunk-43e12ad7-f28e-4b1a-8abe-12307b0ace17' => [
                'number' => '054',
                'rarity' => 'Common',
                'name' => 'Charcu Louche',
                'card' => 'cyberpunk-sketchy-ripper',
                'artist' => 'Michał Dziekan',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/sketchy-ripper?printing=43e12ad7-f28e-4b1a-8abe-12307b0ace17',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'cyberpunk-43e12ad7-f28e-4b1a-8abe-12307b0ace17-front'],
                'namespace' => 'MS01 - WNC [A]',
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Unit']]],
                            'tags' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'GANGER'],
                                    ['language_code' => 'fr', 'text' => 'RIPPERDOC'],
                                    ['language_code' => 'fr', 'text' => 'SCAVENGER'],
                                ],
                            ],
                            'ram' => ['status' => 'known', 'value' => 2],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '2']]],
                            'power' => ['status' => 'known', 'value' => '0'],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Charcu Louche']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Yellow']]],
                            'sell_tag' => ['status' => 'known', 'value' => false],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'keyword',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'ATTACK']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => 'Regardez les 3 cartes du dessus de votre deck. Révélez un Gear et ajoutez-le à votre main. Archivez le reste.',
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
                                            ['language_code' => 'fr', 'text' => '(Les Unités de Power 0 ne volent pas de Gig.)'],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
                'source_identity' => [
                    'provider' => 'weirdco',
                    'identifier' => '43e12ad7-f28e-4b1a-8abe-12307b0ace17',
                    'language_code' => 'fr',
                    'release' => 'welcometonightcityretail-fr',
                ],
            ],
            'cyberpunk-14a66e56-2567-452d-b4e7-d3d4fde3dec8' => [
                'number' => '043',
                'rarity' => 'Common',
                'name' => 'Négociateurs Augmentés',
                'card' => 'cyberpunk-augmented-negotiators',
                'artist' => 'Bernard Kowalczuk',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/augmented-negotiators?printing=14a66e56-2567-452d-b4e7-d3d4fde3dec8',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'cyberpunk-14a66e56-2567-452d-b4e7-d3d4fde3dec8-front'],
                'namespace' => 'MS01 - WNC [A]',
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Unit']]],
                            'tags' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'ARASAKA'],
                                    ['language_code' => 'fr', 'text' => 'CORPO'],
                                ],
                            ],
                            'ram' => ['status' => 'known', 'value' => 1],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '3']]],
                            'power' => ['status' => 'known', 'value' => '2'],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Négociateurs Augmentés']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Yellow']]],
                            'sell_tag' => ['status' => 'known', 'value' => false],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'keyword',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'BLOCKER']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => '(Vous pouvez épuiser cette Unité pour rediriger vers elle l\'attaque d\'une Unité rivale.)',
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
                                                'text' => 'Quand cette Unité utilise BLOCKER, un Rival défausse 1.',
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
                'source_identity' => [
                    'provider' => 'weirdco',
                    'identifier' => '14a66e56-2567-452d-b4e7-d3d4fde3dec8',
                    'language_code' => 'fr',
                    'release' => 'welcometonightcityretail-fr',
                ],
            ],
            'cyberpunk-2cfce483-dd05-48b4-a525-ca88c31de39b' => [
                'number' => '049',
                'rarity' => 'Common',
                'name' => 'Sbires du Maelstrom',
                'card' => 'cyberpunk-maelstrom-goons',
                'artist' => 'Alexander Dudar',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/maelstrom-goons?printing=2cfce483-dd05-48b4-a525-ca88c31de39b',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'cyberpunk-2cfce483-dd05-48b4-a525-ca88c31de39b-front'],
                'namespace' => 'MS01 - WNC [A]',
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Unit']]],
                            'tags' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'GANGER'],
                                    ['language_code' => 'fr', 'text' => 'MAELSTROM'],
                                ],
                            ],
                            'ram' => ['status' => 'known', 'value' => 2],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '3']]],
                            'power' => ['status' => 'known', 'value' => '3'],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Sbires du Maelstrom']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Yellow']]],
                            'sell_tag' => ['status' => 'known', 'value' => false],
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
                                                'text' => 'Quand cette Unité vole un Gig, si elle est équipée, un Rival défausse 1.',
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
                'source_identity' => [
                    'provider' => 'weirdco',
                    'identifier' => '2cfce483-dd05-48b4-a525-ca88c31de39b',
                    'language_code' => 'fr',
                    'release' => 'welcometonightcityretail-fr',
                ],
            ],
            'cyberpunk-18a73987-9eb9-4ae7-8902-6a9ebeb263ac' => [
                'number' => '058',
                'rarity' => 'Uncommon',
                'name' => 'Viktor Vektor — Ça va Picoter un Peu',
                'card' => 'cyberpunk-viktor-vektor-you-might-feel-a-little-pinch',
                'artist' => 'Łukasz Poller',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/viktor-vektor-you-might-feel-a-little-pinch?printing=18a73987-9eb9-4ae7-8902-6a9ebeb263ac',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'cyberpunk-18a73987-9eb9-4ae7-8902-6a9ebeb263ac-front'],
                'namespace' => 'MS01 - WNC [A]',
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Unit']]],
                            'tags' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'RIPPERDOC']]],
                            'ram' => ['status' => 'known', 'value' => 2],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '3']]],
                            'power' => ['status' => 'known', 'value' => '3'],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Viktor Vektor']]],
                            'subtitle' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Ça va Picoter un Peu']],
                            ],
                            'flavor_text' => ['status' => 'absent'],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Yellow']]],
                            'sell_tag' => ['status' => 'known', 'value' => false],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'keyword',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'PLAY']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => 'Jouez gratuitement un Gear CYBERWARE de coût 2 ou moins de votre défausse. Équipez-le uniquement à une autre Unité alliée.',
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
                'source_identity' => [
                    'provider' => 'weirdco',
                    'identifier' => '18a73987-9eb9-4ae7-8902-6a9ebeb263ac',
                    'language_code' => 'fr',
                    'release' => 'welcometonightcityretail-fr',
                ],
            ],
            'cyberpunk-a99d8153-9cb4-40f8-9fb3-0b4c6390d836' => [
                'number' => '045',
                'rarity' => 'Common',
                'name' => 'Matón Doré',
                'card' => 'cyberpunk-gilded-mato-n',
                'artist' => 'Josan Gonzalez (Deathburger)',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/gilded-mato-n?printing=a99d8153-9cb4-40f8-9fb3-0b4c6390d836',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'cyberpunk-a99d8153-9cb4-40f8-9fb3-0b4c6390d836-front'],
                'namespace' => 'MS01 - WNC [A]',
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Unit']]],
                            'tags' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'GANGER'],
                                    ['language_code' => 'fr', 'text' => 'VALENTINO'],
                                ],
                            ],
                            'ram' => ['status' => 'known', 'value' => 2],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '4']]],
                            'power' => ['status' => 'known', 'value' => '3'],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Matón Doré']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Yellow']]],
                            'sell_tag' => ['status' => 'known', 'value' => false],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'keyword',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'PLAY']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => 'Vous pouvez éliminer un Gear allié. Si vous le faites, éliminez une Unité rivale de coût 3 ou moins.',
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
                'source_identity' => [
                    'provider' => 'weirdco',
                    'identifier' => 'a99d8153-9cb4-40f8-9fb3-0b4c6390d836',
                    'language_code' => 'fr',
                    'release' => 'welcometonightcityretail-fr',
                ],
            ],
            'cyberpunk-3751ba00-e41e-4eb7-81a3-32c3351109c0' => [
                'number' => '046',
                'rarity' => 'Rare',
                'name' => 'Hanako Arasaka — Mise en Cage Dorée',
                'card' => 'cyberpunk-hanako-arasaka-in-a-gilded-cage',
                'artist' => 'Daniel Valaisis',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/hanako-arasaka-in-a-gilded-cage?printing=3751ba00-e41e-4eb7-81a3-32c3351109c0',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'cyberpunk-3751ba00-e41e-4eb7-81a3-32c3351109c0-front'],
                'namespace' => 'MS01 - WNC [A]',
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Unit']]],
                            'tags' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'ARASAKA'],
                                    ['language_code' => 'fr', 'text' => 'CORPO'],
                                    ['language_code' => 'fr', 'text' => 'NETRUNNER'],
                                ],
                            ],
                            'ram' => ['status' => 'known', 'value' => 2],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '4']]],
                            'power' => ['status' => 'known', 'value' => '1'],
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Hanako Arasaka']]],
                            'subtitle' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Mise en Cage Dorée']]],
                            'flavor_text' => ['status' => 'absent'],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Yellow']]],
                            'sell_tag' => ['status' => 'known', 'value' => false],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'keyword',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'PLAY']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => 'Regardez les 4 cartes du dessus de votre deck. Révélez n\'importe quel nombre de cartes de coût égal aux valeurs des Gigs alliés et ajoutez-les à votre main. Archivez le reste.',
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
                'source_identity' => [
                    'provider' => 'weirdco',
                    'identifier' => '3751ba00-e41e-4eb7-81a3-32c3351109c0',
                    'language_code' => 'fr',
                    'release' => 'welcometonightcityretail-fr',
                ],
            ],
            'cyberpunk-315e7022-bac3-44c1-84a5-2ee5e4dc8d8c' => [
                'number' => '051',
                'rarity' => 'Common',
                'name' => 'Malfini Après le Boulot',
                'card' => 'cyberpunk-offduty-malfini',
                'artist' => 'Bernard Kowalczuk',
                'sources' => [
                    [
                        'url' => 'https://cyberpunktcg.com/cards/offduty-malfini?printing=315e7022-bac3-44c1-84a5-2ee5e4dc8d8c',
                        'organization' => 'WeirdCo / CD PROJEKT',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'cyberpunk-315e7022-bac3-44c1-84a5-2ee5e4dc8d8c-front'],
                'namespace' => 'MS01 - WNC [A]',
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Unit']]],
                            'tags' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'GANGER'],
                                    ['language_code' => 'fr', 'text' => 'VOODOO BOYS'],
                                ],
                            ],
                            'ram' => ['status' => 'known', 'value' => 2],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => '€$', 'quantity' => '4']]],
                            'power' => ['status' => 'known', 'value' => '5'],
                            'name' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Malfini Après le Boulot']],
                            ],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Yellow']]],
                            'sell_tag' => ['status' => 'known', 'value' => false],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'keyword',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'PLAY']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'fr', 'text' => 'Épuisez cette Unité et une Unité rivale.']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
                'source_identity' => [
                    'provider' => 'weirdco',
                    'identifier' => '315e7022-bac3-44c1-84a5-2ee5e4dc8d8c',
                    'language_code' => 'fr',
                    'release' => 'welcometonightcityretail-fr',
                ],
            ],
        ],
    ],
];
