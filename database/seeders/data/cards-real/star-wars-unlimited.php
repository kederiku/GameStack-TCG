<?php

// Définitions mécaniques réutilisées dans plusieurs éditions de ce jeu.
$sharedDefinitions = [
    'star-wars-unlimited-229' => [
        'name' => 'Cell Block Guard',
        'fields' => [
            'category' => 'Unit',
            'aspects' => ['Villainy'],
            'arena' => 'Ground',
            'cost' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '3']],
            'power' => '3',
            'hp' => 3,
            'traits' => ['Imperial', 'Trooper'],
        ],
        'abilities' => [
            'text-1' => [
                'kind' => 'ability',
                'reference_text' => 'Sentinel (Units in this arena can\'t attack your non-Sentinel units or your base.)',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://admin.starwarsunlimited.com/api/card-list?locale=en',
                'organization' => 'Fantasy Flight Games',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
            ],
        ],
    ],
    'star-wars-unlimited-240' => [
        'name' => 'Fleet Lieutenant',
        'fields' => [
            'category' => 'Unit',
            'aspects' => ['Heroism'],
            'arena' => 'Ground',
            'cost' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '3']],
            'power' => '3',
            'hp' => 3,
            'traits' => ['Rebel', 'Trooper'],
        ],
        'abilities' => [
            'text-1' => [
                'kind' => 'ability',
                'reference_text' => 'When Played: You may attack with a unit. If it\'s a Rebel unit, it gets +2/+0 for this attack.',
            ],
            'text-2' => ['kind' => 'ability', 'reference_text' => 'Units must be ready in order to attack.'],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://admin.starwarsunlimited.com/api/card-list?locale=en',
                'organization' => 'Fantasy Flight Games',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
            ],
        ],
    ],
    'star-wars-unlimited-084' => [
        'name' => 'Grand Moff Tarkin',
        'subtitle' => 'Death Star Overseer',
        'fields' => [
            'category' => 'Unit',
            'aspects' => ['Command', 'Villainy'],
            'arena' => 'Ground',
            'cost' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '4']],
            'power' => '2',
            'hp' => 3,
            'traits' => ['Imperial', 'Official'],
        ],
        'abilities' => [
            'text-1' => [
                'kind' => 'ability',
                'reference_text' => 'When Played: Search the top 5 cards of your deck for up to 2 Imperial cards, reveal them, and draw them. (Put the other cards on the bottom of your deck in a random order.)',
            ],
            'text-2' => [
                'kind' => 'ability',
                'reference_text' => 'After searching, put any cards not chosen on the bottom of your deck in a random order.',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://admin.starwarsunlimited.com/api/card-list?locale=en',
                'organization' => 'Fantasy Flight Games',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
            ],
        ],
    ],
    'star-wars-unlimited-189' => [
        'name' => 'Leia Organa',
        'subtitle' => 'Defiant Princess',
        'fields' => [
            'category' => 'Unit',
            'aspects' => ['Cunning', 'Heroism'],
            'arena' => 'Ground',
            'cost' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '2']],
            'power' => '2',
            'hp' => 2,
            'traits' => ['Rebel', 'Official'],
        ],
        'abilities' => [
            'text-1' => ['kind' => 'ability', 'reference_text' => 'When Played: Either ready a resource or exhaust a unit.'],
            'text-2' => ['kind' => 'ability', 'reference_text' => 'You may choose whether to ready a resource or exhaust a unit.'],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://admin.starwarsunlimited.com/api/card-list?locale=en',
                'organization' => 'Fantasy Flight Games',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
            ],
        ],
    ],
    'star-wars-unlimited-225' => [
        'name' => 'TIE/ln Fighter',
        'fields' => [
            'category' => 'Unit',
            'aspects' => ['Villainy'],
            'arena' => 'Space',
            'cost' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '1']],
            'power' => '2',
            'hp' => 1,
            'traits' => ['Imperial', 'Vehicle', 'Fighter'],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://admin.starwarsunlimited.com/api/card-list?locale=en',
                'organization' => 'Fantasy Flight Games',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
            ],
        ],
    ],
    'star-wars-unlimited-235' => [
        'name' => 'Galactic Ambition',
        'fields' => [
            'category' => 'Event',
            'aspects' => ['Villainy'],
            'cost' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '7']],
            'traits' => ['Innate'],
        ],
        'abilities' => [
            'text-1' => [
                'kind' => 'ability',
                'reference_text' => 'Play a non-[Heroism] unit from your hand for free. Deal damage to your base equal to its cost.',
            ],
            'text-2' => [
                'kind' => 'ability',
                'reference_text' => "Abilities that refer to a card’s cost always refer to its printed cost, regardless of modifiers.\n“Play for free” ignores all resource costs, including the aspect penalty, but not other additional costs.",
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://admin.starwarsunlimited.com/api/card-list?locale=en',
                'organization' => 'Fantasy Flight Games',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
            ],
        ],
    ],
    'star-wars-unlimited-237' => [
        'name' => 'Alliance X-Wing',
        'fields' => [
            'category' => 'Unit',
            'aspects' => ['Heroism'],
            'arena' => 'Space',
            'cost' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '2']],
            'power' => '2',
            'hp' => 3,
            'traits' => ['Rebel', 'Vehicle', 'Fighter'],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://admin.starwarsunlimited.com/api/card-list?locale=en',
                'organization' => 'Fantasy Flight Games',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
            ],
        ],
    ],
    'star-wars-unlimited-246' => [
        'name' => 'You\'re My Only Hope',
        'fields' => [
            'category' => 'Event',
            'aspects' => ['Heroism'],
            'cost' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '3']],
            'traits' => ['Gambit'],
        ],
        'abilities' => [
            'text-1' => [
                'kind' => 'ability',
                'reference_text' => 'Look at the top card of your deck. You may play it. It costs [5 resources] less. If your base has 5 or less remaining HP, you may play it for free instead.',
            ],
            'text-2' => [
                'kind' => 'ability',
                'reference_text' => '“Play for free” ignores all resource costs, including the aspect penalty, but not other additional costs.',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://admin.starwarsunlimited.com/api/card-list?locale=en',
                'organization' => 'Fantasy Flight Games',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
            ],
        ],
    ],
    'star-wars-unlimited-029' => [
        'name' => 'Administrator\'s Tower',
        'fields' => ['category' => 'Base', 'aspects' => ['Cunning'], 'hp' => 30],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://admin.starwarsunlimited.com/api/card-list?locale=en',
                'organization' => 'Fantasy Flight Games',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
            ],
        ],
    ],
    'star-wars-unlimited-035' => [
        'name' => 'Lieutenant Childsen',
        'subtitle' => 'Death Star Prison Warden',
        'fields' => [
            'category' => 'Unit',
            'aspects' => ['Villainy', 'Vigilance'],
            'arena' => 'Ground',
            'cost' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '4']],
            'power' => '2',
            'hp' => 2,
            'traits' => ['Imperial', 'Official'],
        ],
        'abilities' => [
            'text-1' => [
                'kind' => 'ability',
                'reference_text' => 'Sentinel (Units in this arena can\'t attack your non-Sentinel units or your base.)',
            ],
            'text-2' => [
                'kind' => 'ability',
                'reference_text' => 'When Played: Reveal up to 4 [Vigilance] cards from your hand. For each card revealed this way, give an Experience token to this unit.',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://admin.starwarsunlimited.com/api/card-list?locale=en',
                'organization' => 'Fantasy Flight Games',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
            ],
        ],
    ],
    'star-wars-unlimited-058' => [
        'name' => 'Vigilance',
        'fields' => [
            'category' => 'Event',
            'aspects' => ['Vigilance'],
            'cost' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '4']],
            'traits' => ['Innate'],
        ],
        'abilities' => [
            'text-1' => ['kind' => 'ability', 'reference_text' => 'Choose two, in any order:'],
            'text-2' => ['kind' => 'ability', 'reference_text' => 'Discard 6 cards from an opponent\'s deck.'],
            'text-3' => ['kind' => 'ability', 'reference_text' => 'Heal 5 damage from a base.'],
            'text-4' => ['kind' => 'ability', 'reference_text' => 'Defeat a unit with 3 or less remaining HP.'],
            'text-5' => ['kind' => 'ability', 'reference_text' => 'Give a Shield token to a unit.'],
            'text-6' => [
                'kind' => 'ability',
                'reference_text' => 'Always discard from the top of a deck unless an ability says otherwise.',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://admin.starwarsunlimited.com/api/card-list?locale=en',
                'organization' => 'Fantasy Flight Games',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
            ],
        ],
    ],
    'star-wars-unlimited-074' => [
        'name' => 'Repair',
        'fields' => [
            'category' => 'Event',
            'aspects' => ['Vigilance'],
            'cost' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '1']],
            'traits' => ['Supply'],
        ],
        'abilities' => ['text-1' => ['kind' => 'ability', 'reference_text' => 'Heal 3 damage from a unit or base.']],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://admin.starwarsunlimited.com/api/card-list?locale=en',
                'organization' => 'Fantasy Flight Games',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
            ],
        ],
    ],
    'star-wars-unlimited-078' => [
        'name' => 'Vanquish',
        'fields' => [
            'category' => 'Event',
            'aspects' => ['Vigilance'],
            'cost' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '5']],
            'traits' => ['Tactic'],
        ],
        'abilities' => ['text-1' => ['kind' => 'ability', 'reference_text' => 'Defeat a non-leader unit.']],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://admin.starwarsunlimited.com/api/card-list?locale=en',
                'organization' => 'Fantasy Flight Games',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
            ],
        ],
    ],
    'star-wars-unlimited-023' => [
        'name' => 'Command Center',
        'fields' => ['category' => 'Base', 'aspects' => ['Command'], 'hp' => 30],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://admin.starwarsunlimited.com/api/card-list?locale=en',
                'organization' => 'Fantasy Flight Games',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
            ],
        ],
    ],
    'star-wars-unlimited-053' => [
        'name' => 'Luke\'s Lightsaber',
        'fields' => [
            'category' => 'Upgrade',
            'aspects' => ['Vigilance', 'Heroism'],
            'cost' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '2']],
            'power' => '+3',
            'hp' => 1,
            'traits' => ['Item', 'Weapon', 'Lightsaber'],
        ],
        'abilities' => [
            'text-1' => ['kind' => 'ability', 'reference_text' => 'Attach to a non-Vehicle unit.'],
            'text-2' => [
                'kind' => 'ability',
                'reference_text' => 'When Played: If attached unit is Luke Skywalker, heal all damage from him and give a Shield token to him.',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://admin.starwarsunlimited.com/api/card-list?locale=en',
                'organization' => 'Fantasy Flight Games',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
            ],
        ],
    ],
    'star-wars-unlimited-083' => [
        'name' => 'Superlaser Technician',
        'fields' => [
            'category' => 'Unit',
            'aspects' => ['Command', 'Villainy'],
            'arena' => 'Ground',
            'cost' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '3']],
            'power' => '2',
            'hp' => 1,
            'traits' => ['Imperial'],
        ],
        'abilities' => [
            'text-1' => [
                'kind' => 'ability',
                'reference_text' => 'When Defeated: You may put this unit into play as a resource and ready it.',
            ],
            'text-2' => [
                'kind' => 'ability',
                'reference_text' => '(ERRATA) Templating update: “Put into play as a resource” becomes “resource”.',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://admin.starwarsunlimited.com/api/card-list?locale=en',
                'organization' => 'Fantasy Flight Games',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
            ],
        ],
    ],
    'star-wars-unlimited-129' => [
        'name' => 'Admiral Ozzel',
        'subtitle' => 'Overconfident',
        'fields' => [
            'category' => 'Unit',
            'aspects' => ['Aggression', 'Villainy'],
            'arena' => 'Ground',
            'cost' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '2']],
            'power' => '2',
            'hp' => 3,
            'traits' => ['Imperial', 'Official'],
        ],
        'abilities' => [
            'text-1' => [
                'kind' => 'ability',
                'reference_text' => 'Action [exhaust]: Play an Imperial unit from your hand (paying its cost). It enters play ready. Each opponent may ready a unit.',
            ],
            'text-2' => [
                'kind' => 'ability',
                'reference_text' => "Abilities that let you play a card require you to pay that card’s cost unless specified otherwise.\nOpponents choose and ready their units before resolving any “When Played” abilities or other abilities that trigger when you play your unit.",
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://admin.starwarsunlimited.com/api/card-list?locale=en',
                'organization' => 'Fantasy Flight Games',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
            ],
        ],
    ],
    'star-wars-unlimited-136' => [
        'name' => 'Vader\'s Lightsaber',
        'fields' => [
            'category' => 'Upgrade',
            'aspects' => ['Aggression', 'Villainy'],
            'cost' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '2']],
            'power' => '+3',
            'hp' => 1,
            'traits' => ['Item', 'Weapon', 'Lightsaber'],
        ],
        'abilities' => [
            'text-1' => ['kind' => 'ability', 'reference_text' => 'Attach to a non-Vehicle unit.'],
            'text-2' => [
                'kind' => 'ability',
                'reference_text' => 'When Played: If attached unit is Darth Vader, you may deal 4 damage to a ground unit.',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://admin.starwarsunlimited.com/api/card-list?locale=en',
                'organization' => 'Fantasy Flight Games',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
            ],
        ],
    ],
];

return [
    [
        'parent' => ['star-wars-unlimited', 'international', 'spark-of-rebellion', 'en'],
        'definitions' => [
            'star-wars-unlimited-229' => $sharedDefinitions['star-wars-unlimited-229'],
            'star-wars-unlimited-240' => $sharedDefinitions['star-wars-unlimited-240'],
            'star-wars-unlimited-084' => $sharedDefinitions['star-wars-unlimited-084'],
            'star-wars-unlimited-189' => $sharedDefinitions['star-wars-unlimited-189'],
            'star-wars-unlimited-225' => $sharedDefinitions['star-wars-unlimited-225'],
            'star-wars-unlimited-235' => $sharedDefinitions['star-wars-unlimited-235'],
            'star-wars-unlimited-237' => $sharedDefinitions['star-wars-unlimited-237'],
            'star-wars-unlimited-246' => $sharedDefinitions['star-wars-unlimited-246'],
            'star-wars-unlimited-029' => $sharedDefinitions['star-wars-unlimited-029'],
            'star-wars-unlimited-035' => $sharedDefinitions['star-wars-unlimited-035'],
            'star-wars-unlimited-058' => $sharedDefinitions['star-wars-unlimited-058'],
            'star-wars-unlimited-074' => $sharedDefinitions['star-wars-unlimited-074'],
            'star-wars-unlimited-078' => $sharedDefinitions['star-wars-unlimited-078'],
            'star-wars-unlimited-023' => $sharedDefinitions['star-wars-unlimited-023'],
            'star-wars-unlimited-053' => $sharedDefinitions['star-wars-unlimited-053'],
            'star-wars-unlimited-083' => $sharedDefinitions['star-wars-unlimited-083'],
            'star-wars-unlimited-129' => $sharedDefinitions['star-wars-unlimited-129'],
            'star-wars-unlimited-136' => $sharedDefinitions['star-wars-unlimited-136'],
            'star-wars-unlimited-051' => [
                'name' => 'Luke Skywalker',
                'subtitle' => 'Jedi Knight',
                'fields' => [
                    'category' => 'Unit',
                    'aspects' => ['Vigilance', 'Heroism'],
                    'arena' => 'Ground',
                    'cost' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '7']],
                    'power' => '6',
                    'hp' => 7,
                    'traits' => ['FORCE', 'JEDI', 'REBEL'],
                ],
                'abilities' => [
                    'text-1' => ['kind' => 'ability', 'reference_text' => 'RESTORE 3'],
                    'text-2' => [
                        'kind' => 'ability',
                        'reference_text' => 'When Played: Give an enemy unit -3/-3 for this phase. If a friendly unit was defeated this phase, give that enemy unit -6/-6 for this phase instead.',
                    ],
                ],
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://api.swu-db.com/cards/sor/051',
                        'organization' => 'SWU-DB',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
            ],
        ],
        'printings' => [
            'star-wars-unlimited-spark-of-rebellion-en-15' => [
                'number' => '229',
                'denominator' => '252',
                'rarity' => 'Common',
                'name' => 'Cell Block Guard',
                'artist' => 'French Carlomagno',
                'card' => 'star-wars-unlimited-229',
                'source_identity' => [
                    'provider' => 'fantasy-flight-games',
                    'identifier' => '15',
                    'language_code' => 'en',
                    'release' => 'spark-of-rebellion',
                    'illustration' => 'Standard',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://admin.starwarsunlimited.com/api/card-list?locale=en',
                        'organization' => 'Fantasy Flight Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'star-wars-unlimited-spark-of-rebellion-en-15-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Cell Block Guard']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'arena' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Ground']]],
                            'hp' => ['status' => 'known', 'value' => 3],
                            'traits' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'Imperial'],
                                    ['language_code' => 'en', 'text' => 'Trooper'],
                                ],
                            ],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '3']],
                            ],
                            'aspects' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Villainy']]],
                            'power' => ['status' => 'known', 'value' => '3'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Unit']]],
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
                                                'text' => 'Sentinel (Units in this arena can\'t attack your non-Sentinel units or your base.)',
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
            'star-wars-unlimited-spark-of-rebellion-en-20' => [
                'number' => '240',
                'denominator' => '252',
                'rarity' => 'Common',
                'name' => 'Fleet Lieutenant',
                'artist' => 'Hoan Nguyen',
                'card' => 'star-wars-unlimited-240',
                'source_identity' => [
                    'provider' => 'fantasy-flight-games',
                    'identifier' => '20',
                    'language_code' => 'en',
                    'release' => 'spark-of-rebellion',
                    'illustration' => 'Standard',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://admin.starwarsunlimited.com/api/card-list?locale=en',
                        'organization' => 'Fantasy Flight Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'star-wars-unlimited-spark-of-rebellion-en-20-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Fleet Lieutenant']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'arena' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Ground']]],
                            'hp' => ['status' => 'known', 'value' => 3],
                            'traits' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'Rebel'],
                                    ['language_code' => 'en', 'text' => 'Trooper'],
                                ],
                            ],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '3']],
                            ],
                            'aspects' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Heroism']]],
                            'power' => ['status' => 'known', 'value' => '3'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Unit']]],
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
                                                'text' => 'When Played: You may attack with a unit. If it\'s a Rebel unit, it gets +2/+0 for this attack.',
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
                                        'value' => [['language_code' => 'en', 'text' => 'Units must be ready in order to attack.']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'star-wars-unlimited-spark-of-rebellion-en-25' => [
                'number' => '084',
                'denominator' => '252',
                'rarity' => 'Special',
                'name' => 'Grand Moff Tarkin',
                'artist' => 'Steve Morris',
                'card' => 'star-wars-unlimited-084',
                'source_identity' => [
                    'provider' => 'fantasy-flight-games',
                    'identifier' => '25',
                    'language_code' => 'en',
                    'release' => 'spark-of-rebellion',
                    'illustration' => 'Standard',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://admin.starwarsunlimited.com/api/card-list?locale=en',
                        'organization' => 'Fantasy Flight Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'star-wars-unlimited-spark-of-rebellion-en-25-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Grand Moff Tarkin']]],
                            'subtitle' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => 'Death Star Overseer']],
                            ],
                            'flavor_text' => ['status' => 'absent'],
                            'arena' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Ground']]],
                            'hp' => ['status' => 'known', 'value' => 3],
                            'traits' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'Imperial'],
                                    ['language_code' => 'en', 'text' => 'Official'],
                                ],
                            ],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '4']],
                            ],
                            'aspects' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'Command'],
                                    ['language_code' => 'en', 'text' => 'Villainy'],
                                ],
                            ],
                            'power' => ['status' => 'known', 'value' => '2'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Unit']]],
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
                                                'text' => 'When Played: Search the top 5 cards of your deck for up to 2 Imperial cards, reveal them, and draw them. (Put the other cards on the bottom of your deck in a random order.)',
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
                                                'text' => 'After searching, put any cards not chosen on the bottom of your deck in a random order.',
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
            'star-wars-unlimited-spark-of-rebellion-en-30' => [
                'number' => '189',
                'denominator' => '252',
                'rarity' => 'Special',
                'name' => 'Leia Organa',
                'artist' => 'Robynn Frauhn',
                'card' => 'star-wars-unlimited-189',
                'source_identity' => [
                    'provider' => 'fantasy-flight-games',
                    'identifier' => '30',
                    'language_code' => 'en',
                    'release' => 'spark-of-rebellion',
                    'illustration' => 'Standard',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://admin.starwarsunlimited.com/api/card-list?locale=en',
                        'organization' => 'Fantasy Flight Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'star-wars-unlimited-spark-of-rebellion-en-30-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Leia Organa']]],
                            'subtitle' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Defiant Princess']]],
                            'flavor_text' => ['status' => 'absent'],
                            'arena' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Ground']]],
                            'hp' => ['status' => 'known', 'value' => 2],
                            'traits' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'Rebel'],
                                    ['language_code' => 'en', 'text' => 'Official'],
                                ],
                            ],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '2']],
                            ],
                            'aspects' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'Cunning'],
                                    ['language_code' => 'en', 'text' => 'Heroism'],
                                ],
                            ],
                            'power' => ['status' => 'known', 'value' => '2'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Unit']]],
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
                                                'text' => 'When Played: Either ready a resource or exhaust a unit.',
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
                                                'text' => 'You may choose whether to ready a resource or exhaust a unit.',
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
            'star-wars-unlimited-spark-of-rebellion-en-35' => [
                'number' => '225',
                'denominator' => '252',
                'rarity' => 'Common',
                'name' => 'TIE/ln Fighter',
                'artist' => 'French Carlomagno',
                'card' => 'star-wars-unlimited-225',
                'source_identity' => [
                    'provider' => 'fantasy-flight-games',
                    'identifier' => '35',
                    'language_code' => 'en',
                    'release' => 'spark-of-rebellion',
                    'illustration' => 'Standard',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://admin.starwarsunlimited.com/api/card-list?locale=en',
                        'organization' => 'Fantasy Flight Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'star-wars-unlimited-spark-of-rebellion-en-35-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'TIE/ln Fighter']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'arena' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Space']]],
                            'hp' => ['status' => 'known', 'value' => 1],
                            'traits' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'Imperial'],
                                    ['language_code' => 'en', 'text' => 'Vehicle'],
                                    ['language_code' => 'en', 'text' => 'Fighter'],
                                ],
                            ],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '1']],
                            ],
                            'aspects' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Villainy']]],
                            'power' => ['status' => 'known', 'value' => '2'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Unit']]],
                        ],
                        'blocks' => ['status' => 'absent'],
                    ],
                ],
            ],
            'star-wars-unlimited-spark-of-rebellion-en-40' => [
                'number' => '235',
                'denominator' => '252',
                'rarity' => 'Rare',
                'name' => 'Galactic Ambition',
                'artist' => 'André Mealha',
                'card' => 'star-wars-unlimited-235',
                'source_identity' => [
                    'provider' => 'fantasy-flight-games',
                    'identifier' => '40',
                    'language_code' => 'en',
                    'release' => 'spark-of-rebellion',
                    'illustration' => 'Standard',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://admin.starwarsunlimited.com/api/card-list?locale=en',
                        'organization' => 'Fantasy Flight Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'star-wars-unlimited-spark-of-rebellion-en-40-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Galactic Ambition']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'traits' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Innate']]],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '7']],
                            ],
                            'aspects' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Villainy']]],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Event']]],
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
                                                'text' => 'Play a non-[Heroism] unit from your hand for free. Deal damage to your base equal to its cost.',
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
                                                'text' => "Abilities that refer to a card’s cost always refer to its printed cost, regardless of modifiers.\n“Play for free” ignores all resource costs, including the aspect penalty, but not other additional costs.",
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
            'star-wars-unlimited-spark-of-rebellion-en-45' => [
                'number' => '237',
                'denominator' => '252',
                'rarity' => 'Common',
                'name' => 'Alliance X-Wing',
                'artist' => 'Francois Cannels',
                'card' => 'star-wars-unlimited-237',
                'source_identity' => [
                    'provider' => 'fantasy-flight-games',
                    'identifier' => '45',
                    'language_code' => 'en',
                    'release' => 'spark-of-rebellion',
                    'illustration' => 'Standard',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://admin.starwarsunlimited.com/api/card-list?locale=en',
                        'organization' => 'Fantasy Flight Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'star-wars-unlimited-spark-of-rebellion-en-45-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Alliance X-Wing']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'arena' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Space']]],
                            'hp' => ['status' => 'known', 'value' => 3],
                            'traits' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'Rebel'],
                                    ['language_code' => 'en', 'text' => 'Vehicle'],
                                    ['language_code' => 'en', 'text' => 'Fighter'],
                                ],
                            ],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '2']],
                            ],
                            'aspects' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Heroism']]],
                            'power' => ['status' => 'known', 'value' => '2'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Unit']]],
                        ],
                        'blocks' => ['status' => 'absent'],
                    ],
                ],
            ],
            'star-wars-unlimited-spark-of-rebellion-en-50' => [
                'number' => '246',
                'denominator' => '252',
                'rarity' => 'Rare',
                'name' => 'You\'re My Only Hope',
                'artist' => 'Gretel Lusky',
                'card' => 'star-wars-unlimited-246',
                'source_identity' => [
                    'provider' => 'fantasy-flight-games',
                    'identifier' => '50',
                    'language_code' => 'en',
                    'release' => 'spark-of-rebellion',
                    'illustration' => 'Standard',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://admin.starwarsunlimited.com/api/card-list?locale=en',
                        'organization' => 'Fantasy Flight Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'star-wars-unlimited-spark-of-rebellion-en-50-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'You\'re My Only Hope']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'traits' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Gambit']]],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '3']],
                            ],
                            'aspects' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Heroism']]],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Event']]],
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
                                                'text' => 'Look at the top card of your deck. You may play it. It costs [5 resources] less. If your base has 5 or less remaining HP, you may play it for free instead.',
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
                                                'text' => '“Play for free” ignores all resource costs, including the aspect penalty, but not other additional costs.',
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
            'star-wars-unlimited-spark-of-rebellion-en-55' => [
                'number' => '029',
                'denominator' => '252',
                'rarity' => 'Common',
                'name' => 'Administrator\'s Tower',
                'artist' => 'Tyler Edlin',
                'card' => 'star-wars-unlimited-029',
                'source_identity' => [
                    'provider' => 'fantasy-flight-games',
                    'identifier' => '55',
                    'language_code' => 'en',
                    'release' => 'spark-of-rebellion',
                    'illustration' => 'Standard',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://admin.starwarsunlimited.com/api/card-list?locale=en',
                        'organization' => 'Fantasy Flight Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'star-wars-unlimited-spark-of-rebellion-en-55-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Administrator\'s Tower']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'aspects' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Cunning']]],
                            'hp' => ['status' => 'known', 'value' => 30],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Base']]],
                        ],
                        'blocks' => ['status' => 'absent'],
                    ],
                ],
            ],
            'star-wars-unlimited-spark-of-rebellion-en-70' => [
                'number' => '035',
                'denominator' => '252',
                'rarity' => 'Uncommon',
                'name' => 'Lieutenant Childsen',
                'artist' => 'Yvette Chua',
                'card' => 'star-wars-unlimited-035',
                'source_identity' => [
                    'provider' => 'fantasy-flight-games',
                    'identifier' => '70',
                    'language_code' => 'en',
                    'release' => 'spark-of-rebellion',
                    'illustration' => 'Standard',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://admin.starwarsunlimited.com/api/card-list?locale=en',
                        'organization' => 'Fantasy Flight Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'star-wars-unlimited-spark-of-rebellion-en-70-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Lieutenant Childsen']]],
                            'subtitle' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => 'Death Star Prison Warden']],
                            ],
                            'flavor_text' => ['status' => 'absent'],
                            'arena' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Ground']]],
                            'hp' => ['status' => 'known', 'value' => 2],
                            'traits' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'Imperial'],
                                    ['language_code' => 'en', 'text' => 'Official'],
                                ],
                            ],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '4']],
                            ],
                            'aspects' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'Villainy'],
                                    ['language_code' => 'en', 'text' => 'Vigilance'],
                                ],
                            ],
                            'power' => ['status' => 'known', 'value' => '2'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Unit']]],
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
                                                'text' => 'Sentinel (Units in this arena can\'t attack your non-Sentinel units or your base.)',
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
                                                'text' => 'When Played: Reveal up to 4 [Vigilance] cards from your hand. For each card revealed this way, give an Experience token to this unit.',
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
            'star-wars-unlimited-spark-of-rebellion-en-80' => [
                'number' => '058',
                'denominator' => '252',
                'rarity' => 'Legendary',
                'name' => 'Vigilance',
                'artist' => 'Cristina Laviña',
                'card' => 'star-wars-unlimited-058',
                'source_identity' => [
                    'provider' => 'fantasy-flight-games',
                    'identifier' => '80',
                    'language_code' => 'en',
                    'release' => 'spark-of-rebellion',
                    'illustration' => 'Standard',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://admin.starwarsunlimited.com/api/card-list?locale=en',
                        'organization' => 'Fantasy Flight Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'star-wars-unlimited-spark-of-rebellion-en-80-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Vigilance']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'traits' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Innate']]],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '4']],
                            ],
                            'aspects' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Vigilance']]],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Event']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'en', 'text' => 'Choose two, in any order:']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'en', 'text' => 'Discard 6 cards from an opponent\'s deck.']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'en', 'text' => 'Heal 5 damage from a base.']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'en', 'text' => 'Defeat a unit with 3 or less remaining HP.']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'en', 'text' => 'Give a Shield token to a unit.']],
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
                                                'text' => 'Always discard from the top of a deck unless an ability says otherwise.',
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
            'star-wars-unlimited-spark-of-rebellion-en-85' => [
                'number' => '074',
                'denominator' => '252',
                'rarity' => 'Common',
                'name' => 'Repair',
                'artist' => 'Joshua Carson',
                'card' => 'star-wars-unlimited-074',
                'source_identity' => [
                    'provider' => 'fantasy-flight-games',
                    'identifier' => '85',
                    'language_code' => 'en',
                    'release' => 'spark-of-rebellion',
                    'illustration' => 'Standard',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://admin.starwarsunlimited.com/api/card-list?locale=en',
                        'organization' => 'Fantasy Flight Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'star-wars-unlimited-spark-of-rebellion-en-85-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Repair']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'traits' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Supply']]],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '1']],
                            ],
                            'aspects' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Vigilance']]],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Event']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'en', 'text' => 'Heal 3 damage from a unit or base.']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'star-wars-unlimited-spark-of-rebellion-en-90' => [
                'number' => '078',
                'denominator' => '252',
                'rarity' => 'Common',
                'name' => 'Vanquish',
                'artist' => 'Eslam AboShady',
                'card' => 'star-wars-unlimited-078',
                'source_identity' => [
                    'provider' => 'fantasy-flight-games',
                    'identifier' => '90',
                    'language_code' => 'en',
                    'release' => 'spark-of-rebellion',
                    'illustration' => 'Standard',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://admin.starwarsunlimited.com/api/card-list?locale=en',
                        'organization' => 'Fantasy Flight Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'star-wars-unlimited-spark-of-rebellion-en-90-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Vanquish']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'traits' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Tactic']]],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '5']],
                            ],
                            'aspects' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Vigilance']]],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Event']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'en', 'text' => 'Defeat a non-leader unit.']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'star-wars-unlimited-spark-of-rebellion-en-95' => [
                'number' => '023',
                'denominator' => '252',
                'rarity' => 'Common',
                'name' => 'Command Center',
                'artist' => 'Stephen Zavala',
                'card' => 'star-wars-unlimited-023',
                'source_identity' => [
                    'provider' => 'fantasy-flight-games',
                    'identifier' => '95',
                    'language_code' => 'en',
                    'release' => 'spark-of-rebellion',
                    'illustration' => 'Standard',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://admin.starwarsunlimited.com/api/card-list?locale=en',
                        'organization' => 'Fantasy Flight Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'star-wars-unlimited-spark-of-rebellion-en-95-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Command Center']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'aspects' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Command']]],
                            'hp' => ['status' => 'known', 'value' => 30],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Base']]],
                        ],
                        'blocks' => ['status' => 'absent'],
                    ],
                ],
            ],
            'star-wars-unlimited-spark-of-rebellion-en-100' => [
                'number' => '053',
                'denominator' => '252',
                'rarity' => 'Special',
                'name' => 'Luke\'s Lightsaber',
                'artist' => 'French Carlomagno',
                'card' => 'star-wars-unlimited-053',
                'source_identity' => [
                    'provider' => 'fantasy-flight-games',
                    'identifier' => '100',
                    'language_code' => 'en',
                    'release' => 'spark-of-rebellion',
                    'illustration' => 'Standard',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://admin.starwarsunlimited.com/api/card-list?locale=en',
                        'organization' => 'Fantasy Flight Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'star-wars-unlimited-spark-of-rebellion-en-100-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Luke\'s Lightsaber']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'hp' => ['status' => 'known', 'value' => 1],
                            'traits' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'Item'],
                                    ['language_code' => 'en', 'text' => 'Weapon'],
                                    ['language_code' => 'en', 'text' => 'Lightsaber'],
                                ],
                            ],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '2']],
                            ],
                            'aspects' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'Vigilance'],
                                    ['language_code' => 'en', 'text' => 'Heroism'],
                                ],
                            ],
                            'power' => ['status' => 'known', 'value' => '+3'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Upgrade']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'en', 'text' => 'Attach to a non-Vehicle unit.']],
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
                                                'text' => 'When Played: If attached unit is Luke Skywalker, heal all damage from him and give a Shield token to him.',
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
            'star-wars-unlimited-spark-of-rebellion-en-105' => [
                'number' => '083',
                'denominator' => '252',
                'rarity' => 'Common',
                'name' => 'Superlaser Technician',
                'artist' => 'Denis Medri',
                'card' => 'star-wars-unlimited-083',
                'source_identity' => [
                    'provider' => 'fantasy-flight-games',
                    'identifier' => '105',
                    'language_code' => 'en',
                    'release' => 'spark-of-rebellion',
                    'illustration' => 'Standard',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://admin.starwarsunlimited.com/api/card-list?locale=en',
                        'organization' => 'Fantasy Flight Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'star-wars-unlimited-spark-of-rebellion-en-105-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Superlaser Technician']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'arena' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Ground']]],
                            'hp' => ['status' => 'known', 'value' => 1],
                            'traits' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Imperial']]],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '3']],
                            ],
                            'aspects' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'Command'],
                                    ['language_code' => 'en', 'text' => 'Villainy'],
                                ],
                            ],
                            'power' => ['status' => 'known', 'value' => '2'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Unit']]],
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
                                                'text' => 'When Defeated: You may put this unit into play as a resource and ready it.',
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
                                                'text' => '(ERRATA) Templating update: “Put into play as a resource” becomes “resource”.',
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
            'star-wars-unlimited-spark-of-rebellion-en-115' => [
                'number' => '129',
                'denominator' => '252',
                'rarity' => 'Uncommon',
                'name' => 'Admiral Ozzel',
                'artist' => 'Yvette Chua',
                'card' => 'star-wars-unlimited-129',
                'source_identity' => [
                    'provider' => 'fantasy-flight-games',
                    'identifier' => '115',
                    'language_code' => 'en',
                    'release' => 'spark-of-rebellion',
                    'illustration' => 'Standard',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://admin.starwarsunlimited.com/api/card-list?locale=en',
                        'organization' => 'Fantasy Flight Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'star-wars-unlimited-spark-of-rebellion-en-115-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Admiral Ozzel']]],
                            'subtitle' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Overconfident']]],
                            'flavor_text' => ['status' => 'absent'],
                            'arena' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Ground']]],
                            'hp' => ['status' => 'known', 'value' => 3],
                            'traits' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'Imperial'],
                                    ['language_code' => 'en', 'text' => 'Official'],
                                ],
                            ],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '2']],
                            ],
                            'aspects' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'Aggression'],
                                    ['language_code' => 'en', 'text' => 'Villainy'],
                                ],
                            ],
                            'power' => ['status' => 'known', 'value' => '2'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Unit']]],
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
                                                'text' => 'Action [exhaust]: Play an Imperial unit from your hand (paying its cost). It enters play ready. Each opponent may ready a unit.',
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
                                                'text' => "Abilities that let you play a card require you to pay that card’s cost unless specified otherwise.\nOpponents choose and ready their units before resolving any “When Played” abilities or other abilities that trigger when you play your unit.",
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
            'star-wars-unlimited-spark-of-rebellion-en-125' => [
                'number' => '136',
                'denominator' => '252',
                'rarity' => 'Special',
                'name' => 'Vader\'s Lightsaber',
                'artist' => 'Arthur Mougne',
                'card' => 'star-wars-unlimited-136',
                'source_identity' => [
                    'provider' => 'fantasy-flight-games',
                    'identifier' => '125',
                    'language_code' => 'en',
                    'release' => 'spark-of-rebellion',
                    'illustration' => 'Standard',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://admin.starwarsunlimited.com/api/card-list?locale=en',
                        'organization' => 'Fantasy Flight Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'star-wars-unlimited-spark-of-rebellion-en-125-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Vader\'s Lightsaber']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'hp' => ['status' => 'known', 'value' => 1],
                            'traits' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'Item'],
                                    ['language_code' => 'en', 'text' => 'Weapon'],
                                    ['language_code' => 'en', 'text' => 'Lightsaber'],
                                ],
                            ],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '2']],
                            ],
                            'aspects' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'Aggression'],
                                    ['language_code' => 'en', 'text' => 'Villainy'],
                                ],
                            ],
                            'power' => ['status' => 'known', 'value' => '+3'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Upgrade']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'en', 'text' => 'Attach to a non-Vehicle unit.']],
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
                                                'text' => 'When Played: If attached unit is Darth Vader, you may deal 4 damage to a ground unit.',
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
            'star-wars-unlimited-spark-of-rebellion-en-sor-051' => [
                'number' => '051',
                'denominator' => '252',
                'rarity' => 'Legendary',
                'name' => 'Luke Skywalker',
                'artist' => 'Eric Hibbeler',
                'card' => 'star-wars-unlimited-051',
                'group' => 'sor-luke-jedi-knight',
                'source_identity' => [
                    'provider' => 'swu-db',
                    'identifier' => 'SOR-051',
                    'language_code' => 'en',
                    'release' => 'spark-of-rebellion',
                    'illustration' => 'Standard',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.swu-db.com/cards/sor/051',
                        'organization' => 'SWU-DB',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://starwarsunlimited.com/articles/boosting-ahead-of-release',
                        'organization' => 'Fantasy Flight Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'star-wars-unlimited-spark-of-rebellion-en-sor-051-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Luke Skywalker']]],
                            'subtitle' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Jedi Knight']]],
                            'flavor_text' => ['status' => 'absent'],
                            'arena' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Ground']]],
                            'hp' => ['status' => 'known', 'value' => 7],
                            'traits' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'FORCE'],
                                    ['language_code' => 'en', 'text' => 'JEDI'],
                                    ['language_code' => 'en', 'text' => 'REBEL'],
                                ],
                            ],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '7']],
                            ],
                            'aspects' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'Vigilance'],
                                    ['language_code' => 'en', 'text' => 'Heroism'],
                                ],
                            ],
                            'power' => ['status' => 'known', 'value' => '6'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Unit']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'RESTORE 3']]],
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
                                                'text' => 'When Played: Give an enemy unit -3/-3 for this phase. If a friendly unit was defeated this phase, give that enemy unit -6/-6 for this phase instead.',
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
            'star-wars-unlimited-spark-of-rebellion-en-sor-317' => [
                'number' => '317',
                'rarity' => 'Legendary',
                'name' => 'Luke Skywalker',
                'artist' => 'Eric Hibbeler',
                'card' => 'star-wars-unlimited-051',
                'group' => 'sor-luke-jedi-knight',
                'source_identity' => [
                    'provider' => 'swu-db',
                    'identifier' => 'SOR-317',
                    'language_code' => 'en',
                    'release' => 'spark-of-rebellion',
                    'illustration' => 'Hyperspace',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.swu-db.com/cards/sor/317',
                        'organization' => 'SWU-DB',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://starwarsunlimited.com/articles/boosting-ahead-of-release',
                        'organization' => 'Fantasy Flight Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'star-wars-unlimited-spark-of-rebellion-en-sor-317-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Luke Skywalker']]],
                            'subtitle' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Jedi Knight']]],
                            'flavor_text' => ['status' => 'absent'],
                            'arena' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Ground']]],
                            'hp' => ['status' => 'known', 'value' => 7],
                            'traits' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'FORCE'],
                                    ['language_code' => 'en', 'text' => 'JEDI'],
                                    ['language_code' => 'en', 'text' => 'REBEL'],
                                ],
                            ],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '7']],
                            ],
                            'aspects' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'Vigilance'],
                                    ['language_code' => 'en', 'text' => 'Heroism'],
                                ],
                            ],
                            'power' => ['status' => 'known', 'value' => '6'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Unit']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'RESTORE 3']]],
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
                                                'text' => 'When Played: Give an enemy unit -3/-3 for this phase. If a friendly unit was defeated this phase, give that enemy unit -6/-6 for this phase instead.',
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
        'parent' => ['star-wars-unlimited', 'international', 'spark-of-rebellion', 'fr'],
        'definitions' => [
            'star-wars-unlimited-005' => [
                'name' => 'Luke Skywalker',
                'parts' => [
                    'leader' => [
                        'name' => 'Luke Skywalker',
                        'subtitle' => 'Faithful Friend',
                        'fields' => ['category' => 'Leader', 'aspects' => ['Vigilance', 'Heroism'], 'traits' => ['Force', 'Rebel']],
                        'abilities' => [
                            'text-1' => [
                                'kind' => 'leader',
                                'reference_text' => 'Action [1 resource, exhaust]: Give a Shield token to a [Heroism] unit you played this phase.',
                            ],
                            'text-2' => [
                                'kind' => 'deploy',
                                'reference_text' => 'Epic Action: If you control 6 or more resources, deploy this leader. (Flip him, ready him, and move him to the ground arena.)',
                            ],
                        ],
                        'role' => 'leader',
                    ],
                    'deployed' => [
                        'name' => 'Luke Skywalker',
                        'subtitle' => 'Faithful Friend',
                        'fields' => [
                            'category' => 'Leader Unit',
                            'aspects' => ['Vigilance', 'Heroism'],
                            'arena' => 'Ground',
                            'cost' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '6']],
                            'power' => '4',
                            'hp' => 7,
                            'traits' => ['Force', 'Rebel'],
                        ],
                        'abilities' => [
                            'text-1' => [
                                'kind' => 'ability',
                                'reference_text' => 'On Attack: You may give another unit a Shield token.',
                            ],
                        ],
                        'role' => 'deployed',
                    ],
                ],
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://admin.starwarsunlimited.com/api/card-list?locale=en',
                        'organization' => 'Fantasy Flight Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
            ],
            'star-wars-unlimited-229' => $sharedDefinitions['star-wars-unlimited-229'],
            'star-wars-unlimited-240' => $sharedDefinitions['star-wars-unlimited-240'],
            'star-wars-unlimited-084' => $sharedDefinitions['star-wars-unlimited-084'],
            'star-wars-unlimited-189' => $sharedDefinitions['star-wars-unlimited-189'],
            'star-wars-unlimited-225' => $sharedDefinitions['star-wars-unlimited-225'],
            'star-wars-unlimited-235' => $sharedDefinitions['star-wars-unlimited-235'],
            'star-wars-unlimited-237' => $sharedDefinitions['star-wars-unlimited-237'],
            'star-wars-unlimited-246' => $sharedDefinitions['star-wars-unlimited-246'],
            'star-wars-unlimited-029' => $sharedDefinitions['star-wars-unlimited-029'],
            'star-wars-unlimited-035' => $sharedDefinitions['star-wars-unlimited-035'],
            'star-wars-unlimited-058' => $sharedDefinitions['star-wars-unlimited-058'],
            'star-wars-unlimited-074' => $sharedDefinitions['star-wars-unlimited-074'],
            'star-wars-unlimited-078' => $sharedDefinitions['star-wars-unlimited-078'],
            'star-wars-unlimited-023' => $sharedDefinitions['star-wars-unlimited-023'],
            'star-wars-unlimited-053' => $sharedDefinitions['star-wars-unlimited-053'],
            'star-wars-unlimited-083' => $sharedDefinitions['star-wars-unlimited-083'],
            'star-wars-unlimited-126' => [
                'name' => 'Resupply',
                'fields' => [
                    'category' => 'Event',
                    'aspects' => ['Command'],
                    'cost' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '3']],
                    'traits' => ['Supply'],
                ],
                'abilities' => [
                    'text-1' => ['kind' => 'ability', 'reference_text' => 'Put this event into play as a resource.'],
                    'text-2' => [
                        'kind' => 'ability',
                        'reference_text' => "A card put into play as a resource enters play exhausted.\n(ERRATA) Templating update: “Put into play as a resource” becomes “resource”.",
                    ],
                ],
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://admin.starwarsunlimited.com/api/card-list?locale=en',
                        'organization' => 'Fantasy Flight Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
            ],
            'star-wars-unlimited-129' => $sharedDefinitions['star-wars-unlimited-129'],
            'star-wars-unlimited-132' => [
                'name' => 'Imperial Interceptor',
                'fields' => [
                    'category' => 'Unit',
                    'aspects' => ['Aggression', 'Villainy'],
                    'arena' => 'Space',
                    'cost' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '4']],
                    'power' => '3',
                    'hp' => 2,
                    'traits' => ['Imperial', 'Vehicle', 'Fighter'],
                ],
                'abilities' => [
                    'text-1' => ['kind' => 'ability', 'reference_text' => 'When Played: You may deal 3 damage to a space unit.'],
                ],
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://admin.starwarsunlimited.com/api/card-list?locale=en',
                        'organization' => 'Fantasy Flight Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
            ],
        ],
        'printings' => [
            'star-wars-unlimited-spark-of-rebellion-fr-9' => [
                'number' => '005',
                'denominator' => '252',
                'rarity' => 'Spéciale',
                'name' => 'Luke Skywalker',
                'artist' => 'Borja Pindado',
                'card' => 'star-wars-unlimited-005',
                'source_identity' => [
                    'provider' => 'fantasy-flight-games',
                    'identifier' => '9',
                    'language_code' => 'fr',
                    'release' => 'spark-of-rebellion',
                    'illustration' => 'Standard',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://admin.starwarsunlimited.com/api/card-list?locale=fr',
                        'organization' => 'Fantasy Flight Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => [
                    'front' => 'star-wars-unlimited-spark-of-rebellion-fr-9-front',
                    'back' => 'star-wars-unlimited-spark-of-rebellion-fr-9-back',
                ],
                'faces' => [
                    'front' => [
                        'star-wars-unlimited-005/leader' => [
                            'snapshot' => [
                                'version' => 1,
                                'fields' => [
                                    'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Luke Skywalker']]],
                                    'subtitle' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Ami Fidèle']]],
                                    'flavor_text' => ['status' => 'absent'],
                                    'traits' => [
                                        'status' => 'known',
                                        'value' => [
                                            ['language_code' => 'fr', 'text' => 'Force'],
                                            ['language_code' => 'fr', 'text' => 'Rebelle'],
                                        ],
                                    ],
                                    'aspects' => [
                                        'status' => 'known',
                                        'value' => [
                                            ['language_code' => 'fr', 'text' => 'Vigilance'],
                                            ['language_code' => 'fr', 'text' => 'Héroïsme'],
                                        ],
                                    ],
                                    'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Leader']]],
                                ],
                                'blocks' => [
                                    'status' => 'known',
                                    'value' => [
                                        [
                                            'kind' => 'leader',
                                            'title' => ['status' => 'absent'],
                                            'text' => [
                                                'status' => 'known',
                                                'value' => [
                                                    [
                                                        'language_code' => 'fr',
                                                        'text' => 'Action [1 ressource, Inclinez] : donnez un jeton Bouclier à une unité [Héroïsme] que vous avez jouée à cette phase.',
                                                    ],
                                                ],
                                            ],
                                            'cost' => ['status' => 'absent'],
                                            'value' => ['status' => 'absent'],
                                        ],
                                        [
                                            'kind' => 'deploy',
                                            'title' => ['status' => 'absent'],
                                            'text' => [
                                                'status' => 'known',
                                                'value' => [
                                                    [
                                                        'language_code' => 'fr',
                                                        'text' => 'Action Épique : si vous contrôlez au moins 6 ressources, déployez ce leader. (Retournez-le, redressez-le et déplacez-le dans l’arène terrestre.)',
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
                        'star-wars-unlimited-005/deployed' => [
                            'snapshot' => [
                                'version' => 1,
                                'fields' => [
                                    'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Luke Skywalker']]],
                                    'subtitle' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Ami Fidèle']]],
                                    'flavor_text' => ['status' => 'absent'],
                                    'arena' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Terrestre']]],
                                    'hp' => ['status' => 'known', 'value' => 7],
                                    'traits' => [
                                        'status' => 'known',
                                        'value' => [
                                            ['language_code' => 'fr', 'text' => 'Force'],
                                            ['language_code' => 'fr', 'text' => 'Rebelle'],
                                        ],
                                    ],
                                    'cost' => [
                                        'status' => 'known',
                                        'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '6']],
                                    ],
                                    'aspects' => [
                                        'status' => 'known',
                                        'value' => [
                                            ['language_code' => 'fr', 'text' => 'Vigilance'],
                                            ['language_code' => 'fr', 'text' => 'Héroïsme'],
                                        ],
                                    ],
                                    'power' => ['status' => 'known', 'value' => '4'],
                                    'category' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'fr', 'text' => 'Leader Unité']],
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
                                                        'text' => 'En attaque : vous pouvez donner un jeton Bouclier à une autre unité.',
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
            'star-wars-unlimited-spark-of-rebellion-fr-17' => [
                'number' => '229',
                'denominator' => '252',
                'rarity' => 'Commune',
                'name' => 'Garde du Bloc de Détention',
                'artist' => 'French Carlomagno',
                'card' => 'star-wars-unlimited-229',
                'source_identity' => [
                    'provider' => 'fantasy-flight-games',
                    'identifier' => '17',
                    'language_code' => 'fr',
                    'release' => 'spark-of-rebellion',
                    'illustration' => 'Standard',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://admin.starwarsunlimited.com/api/card-list?locale=fr',
                        'organization' => 'Fantasy Flight Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'star-wars-unlimited-spark-of-rebellion-fr-17-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Garde du Bloc de Détention']],
                            ],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'arena' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Terrestre']]],
                            'hp' => ['status' => 'known', 'value' => 3],
                            'traits' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'Impérial'],
                                    ['language_code' => 'fr', 'text' => 'Soldat'],
                                ],
                            ],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '3']],
                            ],
                            'aspects' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Infâmie']]],
                            'power' => ['status' => 'known', 'value' => '3'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Unité']]],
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
                                                'text' => 'Sentinelle (Les unités dans cette arène ne peuvent pas attaquer vos unités non-Sentinelle ou votre base.)',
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
            'star-wars-unlimited-spark-of-rebellion-fr-22' => [
                'number' => '240',
                'denominator' => '252',
                'rarity' => 'Commune',
                'name' => 'Lieutenant de Flotte',
                'artist' => 'Hoan Nguyen',
                'card' => 'star-wars-unlimited-240',
                'source_identity' => [
                    'provider' => 'fantasy-flight-games',
                    'identifier' => '22',
                    'language_code' => 'fr',
                    'release' => 'spark-of-rebellion',
                    'illustration' => 'Standard',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://admin.starwarsunlimited.com/api/card-list?locale=fr',
                        'organization' => 'Fantasy Flight Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'star-wars-unlimited-spark-of-rebellion-fr-22-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Lieutenant de Flotte']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'arena' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Terrestre']]],
                            'hp' => ['status' => 'known', 'value' => 3],
                            'traits' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'Rebelle'],
                                    ['language_code' => 'fr', 'text' => 'Soldat'],
                                ],
                            ],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '3']],
                            ],
                            'aspects' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Héroïsme']]],
                            'power' => ['status' => 'known', 'value' => '3'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Unité']]],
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
                                                'text' => 'Une fois jouée : vous pouvez attaquer avec une unité. Si c\'est une unité REBELLE, elle a +2/+0 pour cette attaque.',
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
                                                'text' => 'Les unités doivent être en position « redressée » pour attaquer.',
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
            'star-wars-unlimited-spark-of-rebellion-fr-27' => [
                'number' => '084',
                'denominator' => '252',
                'rarity' => 'Spéciale',
                'name' => 'Grand Moff Tarkin',
                'artist' => 'Steve Morris',
                'card' => 'star-wars-unlimited-084',
                'source_identity' => [
                    'provider' => 'fantasy-flight-games',
                    'identifier' => '27',
                    'language_code' => 'fr',
                    'release' => 'spark-of-rebellion',
                    'illustration' => 'Standard',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://admin.starwarsunlimited.com/api/card-list?locale=fr',
                        'organization' => 'Fantasy Flight Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'star-wars-unlimited-spark-of-rebellion-fr-27-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Grand Moff Tarkin']]],
                            'subtitle' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Superviseur De L\'Étoil Noire']],
                            ],
                            'flavor_text' => ['status' => 'absent'],
                            'arena' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Terrestre']]],
                            'hp' => ['status' => 'known', 'value' => 3],
                            'traits' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'Impérial'],
                                    ['language_code' => 'fr', 'text' => 'Officiel'],
                                ],
                            ],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '4']],
                            ],
                            'aspects' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'Commandement'],
                                    ['language_code' => 'fr', 'text' => 'Infâmie'],
                                ],
                            ],
                            'power' => ['status' => 'known', 'value' => '2'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Unité']]],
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
                                                'text' => 'Une fois jouée : cherchez jusqu\'à 2 cartes IMPÉRIAL parmi les 5 cartes du dessus de votre deck, révélez-les et piochez-les. (Mettez les autres cartes sous votre deck dans un ordre aléatoire.)',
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
                                                'text' => 'Après avoir cherché parmi vos cartes, remettez les cartes non-choisies sous votre deck dans un ordre aléatoire.',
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
            'star-wars-unlimited-spark-of-rebellion-fr-32' => [
                'number' => '189',
                'denominator' => '252',
                'rarity' => 'Spéciale',
                'name' => 'Leia Organa',
                'artist' => 'Robynn Frauhn',
                'card' => 'star-wars-unlimited-189',
                'source_identity' => [
                    'provider' => 'fantasy-flight-games',
                    'identifier' => '32',
                    'language_code' => 'fr',
                    'release' => 'spark-of-rebellion',
                    'illustration' => 'Standard',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://admin.starwarsunlimited.com/api/card-list?locale=fr',
                        'organization' => 'Fantasy Flight Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'star-wars-unlimited-spark-of-rebellion-fr-32-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Leia Organa']]],
                            'subtitle' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Princesse Provocatrice']],
                            ],
                            'flavor_text' => ['status' => 'absent'],
                            'arena' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Terrestre']]],
                            'hp' => ['status' => 'known', 'value' => 2],
                            'traits' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'Rebelle'],
                                    ['language_code' => 'fr', 'text' => 'Officiel'],
                                ],
                            ],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '2']],
                            ],
                            'aspects' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'Ruse'],
                                    ['language_code' => 'fr', 'text' => 'Héroïsme'],
                                ],
                            ],
                            'power' => ['status' => 'known', 'value' => '2'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Unité']]],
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
                                                'text' => 'Une fois jouée : soit vous redressez une ressource, soit vous inclinez une unité.',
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
                                                'text' => 'Vous pouvez choisir entre : redresser une ressource ; incliner une unité.',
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
            'star-wars-unlimited-spark-of-rebellion-fr-37' => [
                'number' => '225',
                'denominator' => '252',
                'rarity' => 'Commune',
                'name' => 'Chasseur TIE/ln',
                'artist' => 'French Carlomagno',
                'card' => 'star-wars-unlimited-225',
                'source_identity' => [
                    'provider' => 'fantasy-flight-games',
                    'identifier' => '37',
                    'language_code' => 'fr',
                    'release' => 'spark-of-rebellion',
                    'illustration' => 'Standard',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://admin.starwarsunlimited.com/api/card-list?locale=fr',
                        'organization' => 'Fantasy Flight Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'star-wars-unlimited-spark-of-rebellion-fr-37-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Chasseur TIE/ln']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'arena' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Spatiale']]],
                            'hp' => ['status' => 'known', 'value' => 1],
                            'traits' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'Véhicule'],
                                    ['language_code' => 'fr', 'text' => 'Impérial'],
                                    ['language_code' => 'fr', 'text' => 'Chasseur'],
                                ],
                            ],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '1']],
                            ],
                            'aspects' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Infâmie']]],
                            'power' => ['status' => 'known', 'value' => '2'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Unité']]],
                        ],
                        'blocks' => ['status' => 'absent'],
                    ],
                ],
            ],
            'star-wars-unlimited-spark-of-rebellion-fr-42' => [
                'number' => '235',
                'denominator' => '252',
                'rarity' => 'Rare',
                'name' => 'Ambition Galactique',
                'artist' => 'André Mealha',
                'card' => 'star-wars-unlimited-235',
                'source_identity' => [
                    'provider' => 'fantasy-flight-games',
                    'identifier' => '42',
                    'language_code' => 'fr',
                    'release' => 'spark-of-rebellion',
                    'illustration' => 'Standard',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://admin.starwarsunlimited.com/api/card-list?locale=fr',
                        'organization' => 'Fantasy Flight Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'star-wars-unlimited-spark-of-rebellion-fr-42-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Ambition Galactique']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'traits' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Inné']]],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '7']],
                            ],
                            'aspects' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Infâmie']]],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Évènement']]],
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
                                                'text' => 'Jouez gratuitement une unité non-[Héroïsme] de votre main. Infligez à votre base des dégâts égaux à son coût.',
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
                                                'text' => "Les capacités faisant référence au coût d’une carte, se réfèrent toujours à son coût imprimé, sans tenir compte d’éventuels modificateurs.\n« Jouer gratuitement une carte », vous permet de jouer la carte en ignorant tous ses coûts en ressource (ignorez aussi ses pénalité d’affinité), mais vous devrez tout de même payer les éventuels « coûts supplémentaires ».",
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
            'star-wars-unlimited-spark-of-rebellion-fr-47' => [
                'number' => '237',
                'denominator' => '252',
                'rarity' => 'Commune',
                'name' => 'X-Wing de l\'Alliance',
                'artist' => 'Francois Cannels',
                'card' => 'star-wars-unlimited-237',
                'source_identity' => [
                    'provider' => 'fantasy-flight-games',
                    'identifier' => '47',
                    'language_code' => 'fr',
                    'release' => 'spark-of-rebellion',
                    'illustration' => 'Standard',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://admin.starwarsunlimited.com/api/card-list?locale=fr',
                        'organization' => 'Fantasy Flight Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'star-wars-unlimited-spark-of-rebellion-fr-47-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'X-Wing de l\'Alliance']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'arena' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Spatiale']]],
                            'hp' => ['status' => 'known', 'value' => 3],
                            'traits' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'Rebelle'],
                                    ['language_code' => 'fr', 'text' => 'Véhicule'],
                                    ['language_code' => 'fr', 'text' => 'Chasseur'],
                                ],
                            ],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '2']],
                            ],
                            'aspects' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Héroïsme']]],
                            'power' => ['status' => 'known', 'value' => '2'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Unité']]],
                        ],
                        'blocks' => ['status' => 'absent'],
                    ],
                ],
            ],
            'star-wars-unlimited-spark-of-rebellion-fr-52' => [
                'number' => '246',
                'denominator' => '252',
                'rarity' => 'Rare',
                'name' => 'Vous Êtes Mon Seul Espoir',
                'artist' => 'Gretel Lusky',
                'card' => 'star-wars-unlimited-246',
                'source_identity' => [
                    'provider' => 'fantasy-flight-games',
                    'identifier' => '52',
                    'language_code' => 'fr',
                    'release' => 'spark-of-rebellion',
                    'illustration' => 'Standard',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://admin.starwarsunlimited.com/api/card-list?locale=fr',
                        'organization' => 'Fantasy Flight Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'star-wars-unlimited-spark-of-rebellion-fr-52-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Vous Êtes Mon Seul Espoir']],
                            ],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'traits' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Gambit']]],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '3']],
                            ],
                            'aspects' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Héroïsme']]],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Évènement']]],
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
                                                'text' => 'Regardez la carte du dessus de votre deck. Vous pouvez la jouer. Elle coûte [5 ressources] de moins. Si les PV restants de votre base sont de 5 ou moins, vous pouvez la jouer gratuitement à la place.',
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
                                                'text' => '« Jouer gratuitement une carte », vous permet de jouer la carte en ignorant tous ses coûts en ressource (ignorez aussi ses pénalité d’affinité), mais vous devrez tout de même payer les éventuels « coûts supplémentaires ».',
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
            'star-wars-unlimited-spark-of-rebellion-fr-57' => [
                'number' => '029',
                'denominator' => '252',
                'rarity' => 'Commune',
                'name' => 'Tour de l\'Administrateur',
                'artist' => 'Tyler Edlin',
                'card' => 'star-wars-unlimited-029',
                'source_identity' => [
                    'provider' => 'fantasy-flight-games',
                    'identifier' => '57',
                    'language_code' => 'fr',
                    'release' => 'spark-of-rebellion',
                    'illustration' => 'Standard',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://admin.starwarsunlimited.com/api/card-list?locale=fr',
                        'organization' => 'Fantasy Flight Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'star-wars-unlimited-spark-of-rebellion-fr-57-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Tour de l\'Administrateur']],
                            ],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'aspects' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Ruse']]],
                            'hp' => ['status' => 'known', 'value' => 30],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Base']]],
                        ],
                        'blocks' => ['status' => 'absent'],
                    ],
                ],
            ],
            'star-wars-unlimited-spark-of-rebellion-fr-72' => [
                'number' => '035',
                'denominator' => '252',
                'rarity' => 'Peu Commune',
                'name' => 'Lieutenant Childsen',
                'artist' => 'Yvette Chua',
                'card' => 'star-wars-unlimited-035',
                'source_identity' => [
                    'provider' => 'fantasy-flight-games',
                    'identifier' => '72',
                    'language_code' => 'fr',
                    'release' => 'spark-of-rebellion',
                    'illustration' => 'Standard',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://admin.starwarsunlimited.com/api/card-list?locale=fr',
                        'organization' => 'Fantasy Flight Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'star-wars-unlimited-spark-of-rebellion-fr-72-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Lieutenant Childsen']]],
                            'subtitle' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Responsable Du Bloc De Détention']],
                            ],
                            'flavor_text' => ['status' => 'absent'],
                            'arena' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Terrestre']]],
                            'hp' => ['status' => 'known', 'value' => 2],
                            'traits' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'Impérial'],
                                    ['language_code' => 'fr', 'text' => 'Officiel'],
                                ],
                            ],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '4']],
                            ],
                            'aspects' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'Vigilance'],
                                    ['language_code' => 'fr', 'text' => 'Infâmie'],
                                ],
                            ],
                            'power' => ['status' => 'known', 'value' => '2'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Unité']]],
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
                                                'text' => 'Sentinelle (Les unités dans cette arène ne peuvent pas attaquer vos unités non-Sentinelle ou votre base.)',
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
                                                'text' => 'Une fois jouée : révélez jusqu\'à 4 cartes [Vigilance] de votre main. Pour chaque carte ainsi révélée, donnez un jeton Expérience à cette unité.',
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
            'star-wars-unlimited-spark-of-rebellion-fr-82' => [
                'number' => '058',
                'denominator' => '252',
                'rarity' => 'Légendaire',
                'name' => 'Vigilance',
                'artist' => 'Cristina Laviña',
                'card' => 'star-wars-unlimited-058',
                'source_identity' => [
                    'provider' => 'fantasy-flight-games',
                    'identifier' => '82',
                    'language_code' => 'fr',
                    'release' => 'spark-of-rebellion',
                    'illustration' => 'Standard',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://admin.starwarsunlimited.com/api/card-list?locale=fr',
                        'organization' => 'Fantasy Flight Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'star-wars-unlimited-spark-of-rebellion-fr-82-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Vigilance']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'traits' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Inné']]],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '4']],
                            ],
                            'aspects' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Vigilance']]],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Évènement']]],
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
                                            ['language_code' => 'fr', 'text' => 'Choisissez deux, dans n\'importe quel ordre :'],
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
                                            ['language_code' => 'fr', 'text' => 'Défaussez 6 cartes du deck d\'un adversaire.'],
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
                                        'value' => [['language_code' => 'fr', 'text' => 'Soignez 5 dégâts d\'une base.']],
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
                                                'text' => 'Éliminez une unité dont les PV restants sont de 3 ou moins.',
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
                                        'value' => [['language_code' => 'fr', 'text' => 'Donnez un jeton Bouclier à une unité.']],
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
                                                'text' => 'Défaussez toujours à partir du sommet du deck du joueur, sauf si une capacité indique le contraire.',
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
            'star-wars-unlimited-spark-of-rebellion-fr-87' => [
                'number' => '074',
                'denominator' => '252',
                'rarity' => 'Commune',
                'name' => 'Réparation',
                'artist' => 'Joshua Carson',
                'card' => 'star-wars-unlimited-074',
                'source_identity' => [
                    'provider' => 'fantasy-flight-games',
                    'identifier' => '87',
                    'language_code' => 'fr',
                    'release' => 'spark-of-rebellion',
                    'illustration' => 'Standard',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://admin.starwarsunlimited.com/api/card-list?locale=fr',
                        'organization' => 'Fantasy Flight Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'star-wars-unlimited-spark-of-rebellion-fr-87-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Réparation']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'traits' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Réserve']]],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '1']],
                            ],
                            'aspects' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Vigilance']]],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Évènement']]],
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
                                            ['language_code' => 'fr', 'text' => 'Soignez 3 dégâts d\'une unité ou d\'une base.'],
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
            'star-wars-unlimited-spark-of-rebellion-fr-92' => [
                'number' => '078',
                'denominator' => '252',
                'rarity' => 'Commune',
                'name' => 'Triompher',
                'artist' => 'Eslam AboShady',
                'card' => 'star-wars-unlimited-078',
                'source_identity' => [
                    'provider' => 'fantasy-flight-games',
                    'identifier' => '92',
                    'language_code' => 'fr',
                    'release' => 'spark-of-rebellion',
                    'illustration' => 'Standard',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://admin.starwarsunlimited.com/api/card-list?locale=fr',
                        'organization' => 'Fantasy Flight Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'star-wars-unlimited-spark-of-rebellion-fr-92-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Triompher']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'traits' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Tactique']]],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '5']],
                            ],
                            'aspects' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Vigilance']]],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Évènement']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'fr', 'text' => 'Éliminez une unité non-leader.']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'star-wars-unlimited-spark-of-rebellion-fr-97' => [
                'number' => '023',
                'denominator' => '252',
                'rarity' => 'Commune',
                'name' => 'Centre de Commandement',
                'artist' => 'Stephen Zavala',
                'card' => 'star-wars-unlimited-023',
                'source_identity' => [
                    'provider' => 'fantasy-flight-games',
                    'identifier' => '97',
                    'language_code' => 'fr',
                    'release' => 'spark-of-rebellion',
                    'illustration' => 'Standard',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://admin.starwarsunlimited.com/api/card-list?locale=fr',
                        'organization' => 'Fantasy Flight Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'star-wars-unlimited-spark-of-rebellion-fr-97-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Centre de Commandement']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'aspects' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Commandement']]],
                            'hp' => ['status' => 'known', 'value' => 30],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Base']]],
                        ],
                        'blocks' => ['status' => 'absent'],
                    ],
                ],
            ],
            'star-wars-unlimited-spark-of-rebellion-fr-102' => [
                'number' => '053',
                'denominator' => '252',
                'rarity' => 'Spéciale',
                'name' => 'Sabre Laser de Luke',
                'artist' => 'French Carlomagno',
                'card' => 'star-wars-unlimited-053',
                'source_identity' => [
                    'provider' => 'fantasy-flight-games',
                    'identifier' => '102',
                    'language_code' => 'fr',
                    'release' => 'spark-of-rebellion',
                    'illustration' => 'Standard',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://admin.starwarsunlimited.com/api/card-list?locale=fr',
                        'organization' => 'Fantasy Flight Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'star-wars-unlimited-spark-of-rebellion-fr-102-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Sabre Laser de Luke']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'hp' => ['status' => 'known', 'value' => 1],
                            'traits' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'Objet'],
                                    ['language_code' => 'fr', 'text' => 'Arme'],
                                    ['language_code' => 'fr', 'text' => 'Sabre Laser'],
                                ],
                            ],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '2']],
                            ],
                            'aspects' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'Héroïsme'],
                                    ['language_code' => 'fr', 'text' => 'Vigilance'],
                                ],
                            ],
                            'power' => ['status' => 'known', 'value' => '+3'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Amélioration']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'fr', 'text' => 'À attacher à une unité non-VÉHICULE.']],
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
                                                'text' => 'Une fois jouée : si l\'unité attachée est Luke Skywalker, soignez tous ses dégâts et donnez-lui un jeton Bouclier.',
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
            'star-wars-unlimited-spark-of-rebellion-fr-107' => [
                'number' => '083',
                'denominator' => '252',
                'rarity' => 'Commune',
                'name' => 'Technicien du Superlaser',
                'artist' => 'Denis Medri',
                'card' => 'star-wars-unlimited-083',
                'source_identity' => [
                    'provider' => 'fantasy-flight-games',
                    'identifier' => '107',
                    'language_code' => 'fr',
                    'release' => 'spark-of-rebellion',
                    'illustration' => 'Standard',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://admin.starwarsunlimited.com/api/card-list?locale=fr',
                        'organization' => 'Fantasy Flight Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'star-wars-unlimited-spark-of-rebellion-fr-107-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Technicien du Superlaser']],
                            ],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'arena' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Terrestre']]],
                            'hp' => ['status' => 'known', 'value' => 1],
                            'traits' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Impérial']]],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '3']],
                            ],
                            'aspects' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'Commandement'],
                                    ['language_code' => 'fr', 'text' => 'Infâmie'],
                                ],
                            ],
                            'power' => ['status' => 'known', 'value' => '2'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Unité']]],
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
                                                'text' => 'Une fois éliminée : vous pouvez mettre cette unité en jeu en tant que ressource et la redresser.',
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
                                                'text' => '(ERRATA) Maj de Tournure : « mettre en jeu en tant que ressource » devient « mettre en ressource ».',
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
            'star-wars-unlimited-spark-of-rebellion-fr-112' => [
                'number' => '126',
                'denominator' => '252',
                'rarity' => 'Commune',
                'name' => 'Réapprovisionnement',
                'artist' => 'Robynn Frauhn',
                'card' => 'star-wars-unlimited-126',
                'source_identity' => [
                    'provider' => 'fantasy-flight-games',
                    'identifier' => '112',
                    'language_code' => 'fr',
                    'release' => 'spark-of-rebellion',
                    'illustration' => 'Standard',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://admin.starwarsunlimited.com/api/card-list?locale=fr',
                        'organization' => 'Fantasy Flight Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'star-wars-unlimited-spark-of-rebellion-fr-112-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Réapprovisionnement']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'traits' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Réserve']]],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '3']],
                            ],
                            'aspects' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Commandement']]],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Évènement']]],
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
                                            ['language_code' => 'fr', 'text' => 'Mettez cet évènement en jeu en tant que ressource.'],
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
                                                'text' => "Une carte mise en jeu en tant que ressource, entre en jeu inclinée.\n(ERRATA) Maj de Tournure : « mettre en jeu en tant que ressource » devient « mettre en ressource ».",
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
            'star-wars-unlimited-spark-of-rebellion-fr-117' => [
                'number' => '129',
                'denominator' => '252',
                'rarity' => 'Peu Commune',
                'name' => 'Amiral Ozzel',
                'artist' => 'Yvette Chua',
                'card' => 'star-wars-unlimited-129',
                'source_identity' => [
                    'provider' => 'fantasy-flight-games',
                    'identifier' => '117',
                    'language_code' => 'fr',
                    'release' => 'spark-of-rebellion',
                    'illustration' => 'Standard',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://admin.starwarsunlimited.com/api/card-list?locale=fr',
                        'organization' => 'Fantasy Flight Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'star-wars-unlimited-spark-of-rebellion-fr-117-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Amiral Ozzel']]],
                            'subtitle' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Présomptueux']]],
                            'flavor_text' => ['status' => 'absent'],
                            'arena' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Terrestre']]],
                            'hp' => ['status' => 'known', 'value' => 3],
                            'traits' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'Impérial'],
                                    ['language_code' => 'fr', 'text' => 'Officiel'],
                                ],
                            ],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '2']],
                            ],
                            'aspects' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'Agressivité'],
                                    ['language_code' => 'fr', 'text' => 'Infâmie'],
                                ],
                            ],
                            'power' => ['status' => 'known', 'value' => '2'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Unité']]],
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
                                                'text' => 'Action [Inclinez] : jouez une unité IMPÉRIAL de votre main (en payant son coût). Elle entre en jeu redressée. Chaque adversaire peut redresser une unité.',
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
                                                'text' => 'Les capacités qui vous permettent de jouer une carte impliquent que vous payiez le coût de la carte, sauf indication contraire.',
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
            'star-wars-unlimited-spark-of-rebellion-fr-122' => [
                'number' => '132',
                'denominator' => '252',
                'rarity' => 'Commune',
                'name' => 'Intercepteur Impérial',
                'artist' => 'Francois Cannels',
                'card' => 'star-wars-unlimited-132',
                'source_identity' => [
                    'provider' => 'fantasy-flight-games',
                    'identifier' => '122',
                    'language_code' => 'fr',
                    'release' => 'spark-of-rebellion',
                    'illustration' => 'Standard',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://admin.starwarsunlimited.com/api/card-list?locale=fr',
                        'organization' => 'Fantasy Flight Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'star-wars-unlimited-spark-of-rebellion-fr-122-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Intercepteur Impérial']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'arena' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Spatiale']]],
                            'hp' => ['status' => 'known', 'value' => 2],
                            'traits' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'Chasseur'],
                                    ['language_code' => 'fr', 'text' => 'Impérial'],
                                    ['language_code' => 'fr', 'text' => 'Véhicule'],
                                ],
                            ],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '4']],
                            ],
                            'aspects' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'Agressivité'],
                                    ['language_code' => 'fr', 'text' => 'Infâmie'],
                                ],
                            ],
                            'power' => ['status' => 'known', 'value' => '3'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Unité']]],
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
                                                'text' => 'Une fois jouée : vous pouvez infliger 3 dégâts à une unité spatiale.',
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
        'parent' => ['star-wars-unlimited', 'international', 'spark-of-rebellion', 'de'],
        'definitions' => [
            'star-wars-unlimited-229' => $sharedDefinitions['star-wars-unlimited-229'],
            'star-wars-unlimited-084' => $sharedDefinitions['star-wars-unlimited-084'],
            'star-wars-unlimited-235' => $sharedDefinitions['star-wars-unlimited-235'],
            'star-wars-unlimited-029' => $sharedDefinitions['star-wars-unlimited-029'],
        ],
        'printings' => [
            'star-wars-unlimited-spark-of-rebellion-de-16' => [
                'number' => '229',
                'denominator' => '252',
                'rarity' => 'Gewöhnlich',
                'name' => 'Inhaftierungsblock-Wache',
                'artist' => 'French Carlomagno',
                'card' => 'star-wars-unlimited-229',
                'source_identity' => [
                    'provider' => 'fantasy-flight-games',
                    'identifier' => '16',
                    'language_code' => 'de',
                    'release' => 'spark-of-rebellion',
                    'illustration' => 'Standard',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://admin.starwarsunlimited.com/api/card-list?locale=de',
                        'organization' => 'Fantasy Flight Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'star-wars-unlimited-spark-of-rebellion-de-16-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'de', 'text' => 'Inhaftierungsblock-Wache']],
                            ],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'arena' => ['status' => 'known', 'value' => [['language_code' => 'de', 'text' => 'Boden']]],
                            'hp' => ['status' => 'known', 'value' => 3],
                            'traits' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'de', 'text' => 'Imperium'],
                                    ['language_code' => 'de', 'text' => 'Truppler'],
                                ],
                            ],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '3']],
                            ],
                            'aspects' => ['status' => 'known', 'value' => [['language_code' => 'de', 'text' => 'Niedertracht']]],
                            'power' => ['status' => 'known', 'value' => '3'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'de', 'text' => 'Einheit']]],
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
                                                'text' => 'Wachposten (Einheiten in diesem Kampfgebiet können deine Nicht-Wachposten- Einheiten und deine Basis nicht angreifen.)',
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
            'star-wars-unlimited-spark-of-rebellion-de-26' => [
                'number' => '084',
                'denominator' => '252',
                'rarity' => 'Special',
                'name' => 'Großmoff Tarkin',
                'artist' => 'Steve Morris',
                'card' => 'star-wars-unlimited-084',
                'source_identity' => [
                    'provider' => 'fantasy-flight-games',
                    'identifier' => '26',
                    'language_code' => 'de',
                    'release' => 'spark-of-rebellion',
                    'illustration' => 'Standard',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://admin.starwarsunlimited.com/api/card-list?locale=de',
                        'organization' => 'Fantasy Flight Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'star-wars-unlimited-spark-of-rebellion-de-26-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'de', 'text' => 'Großmoff Tarkin']]],
                            'subtitle' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'de', 'text' => 'Befehlshaber Des Todessterns']],
                            ],
                            'flavor_text' => ['status' => 'absent'],
                            'arena' => ['status' => 'known', 'value' => [['language_code' => 'de', 'text' => 'Boden']]],
                            'hp' => ['status' => 'known', 'value' => 3],
                            'traits' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'de', 'text' => 'Imperium'],
                                    ['language_code' => 'de', 'text' => 'Amtsträger'],
                                ],
                            ],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '4']],
                            ],
                            'aspects' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'de', 'text' => 'Kommando'],
                                    ['language_code' => 'de', 'text' => 'Niedertracht'],
                                ],
                            ],
                            'power' => ['status' => 'known', 'value' => '2'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'de', 'text' => 'Einheit']]],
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
                                                'text' => 'Wenn gespielt: Durchsuche die obersten 5 Karten deines Decks nach bis zu 2 IMPERIUM-Karten, decke sie auf und ziehe sie. (Lege die anderen Karten in zufälliger Reihenfolge unter dein Deck.)',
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
                                                'text' => 'Lege nach dem Durchsuchen alle nicht gewählten Karten in zufälliger Reihenfolge unter dein Deck.',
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
            'star-wars-unlimited-spark-of-rebellion-de-41' => [
                'number' => '235',
                'denominator' => '252',
                'rarity' => 'Selten',
                'name' => 'Galaktischer Ehrgeiz',
                'artist' => 'André Mealha',
                'card' => 'star-wars-unlimited-235',
                'source_identity' => [
                    'provider' => 'fantasy-flight-games',
                    'identifier' => '41',
                    'language_code' => 'de',
                    'release' => 'spark-of-rebellion',
                    'illustration' => 'Standard',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://admin.starwarsunlimited.com/api/card-list?locale=de',
                        'organization' => 'Fantasy Flight Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'star-wars-unlimited-spark-of-rebellion-de-41-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'de', 'text' => 'Galaktischer Ehrgeiz']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'traits' => ['status' => 'known', 'value' => [['language_code' => 'de', 'text' => 'Angeboren']]],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '7']],
                            ],
                            'aspects' => ['status' => 'known', 'value' => [['language_code' => 'de', 'text' => 'Niedertracht']]],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'de', 'text' => 'Ereignis']]],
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
                                                'text' => 'Spiele eine Nicht-[Heldentum]-Einheit kostenlos von deiner Hand. Füge deiner Basis Schaden in Höhe der Kosten der gespielten Einheit zu.',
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
                                                'text' => "Fähigkeiten, die sich auf die Kosten einer Karte beziehen, beziehen sich immer auf die aufgedruckten Kosten der Karte. Modifikatoren werden dabei nicht berücksichtigt.\nBei „kostenlos“ gespielten Karten ignorierst du alle Ressourcen-Kosten, einschließlich der Aspekt-Strafe. Falls es zusätzliche Nicht-Ressourcen-Kosten gibt, musst du sie trotzdem zahlen.",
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
            'star-wars-unlimited-spark-of-rebellion-de-56' => [
                'number' => '029',
                'denominator' => '252',
                'rarity' => 'Gewöhnlich',
                'name' => 'Turm des Administrators',
                'artist' => 'Tyler Edlin',
                'card' => 'star-wars-unlimited-029',
                'source_identity' => [
                    'provider' => 'fantasy-flight-games',
                    'identifier' => '56',
                    'language_code' => 'de',
                    'release' => 'spark-of-rebellion',
                    'illustration' => 'Standard',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://admin.starwarsunlimited.com/api/card-list?locale=de',
                        'organization' => 'Fantasy Flight Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'star-wars-unlimited-spark-of-rebellion-de-56-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'de', 'text' => 'Turm des Administrators']],
                            ],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'aspects' => ['status' => 'known', 'value' => [['language_code' => 'de', 'text' => 'Raffinesse']]],
                            'hp' => ['status' => 'known', 'value' => 30],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'de', 'text' => 'Basis']]],
                        ],
                        'blocks' => ['status' => 'absent'],
                    ],
                ],
            ],
        ],
    ],
    [
        'parent' => ['star-wars-unlimited', 'international', 'spark-of-rebellion', 'it'],
        'definitions' => [
            'star-wars-unlimited-240' => $sharedDefinitions['star-wars-unlimited-240'],
            'star-wars-unlimited-225' => $sharedDefinitions['star-wars-unlimited-225'],
            'star-wars-unlimited-053' => $sharedDefinitions['star-wars-unlimited-053'],
        ],
        'printings' => [
            'star-wars-unlimited-spark-of-rebellion-it-24' => [
                'number' => '240',
                'denominator' => '252',
                'rarity' => 'Comune',
                'name' => 'Tenente di Flotta',
                'artist' => 'Hoan Nguyen',
                'card' => 'star-wars-unlimited-240',
                'source_identity' => [
                    'provider' => 'fantasy-flight-games',
                    'identifier' => '24',
                    'language_code' => 'it',
                    'release' => 'spark-of-rebellion',
                    'illustration' => 'Standard',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://admin.starwarsunlimited.com/api/card-list?locale=it',
                        'organization' => 'Fantasy Flight Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'star-wars-unlimited-spark-of-rebellion-it-24-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'it', 'text' => 'Tenente di Flotta']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'arena' => ['status' => 'known', 'value' => [['language_code' => 'it', 'text' => 'Terrestre']]],
                            'hp' => ['status' => 'known', 'value' => 3],
                            'traits' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'it', 'text' => 'Ribelle'],
                                    ['language_code' => 'it', 'text' => 'Soldato'],
                                ],
                            ],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '3']],
                            ],
                            'aspects' => ['status' => 'known', 'value' => [['language_code' => 'it', 'text' => 'Eroismo']]],
                            'power' => ['status' => 'known', 'value' => '3'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'it', 'text' => 'Unità']]],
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
                                                'text' => 'Quando Giocata: Puoi attaccare con una unità. Se è un\'unità RIBELLE, riceve +2/+0 per questo attacco.',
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
                                            ['language_code' => 'it', 'text' => 'Per poter attaccare, le unità devono essere pronte.'],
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
            'star-wars-unlimited-spark-of-rebellion-it-39' => [
                'number' => '225',
                'denominator' => '252',
                'rarity' => 'Comune',
                'name' => 'Caccia TIE/ln',
                'artist' => 'French Carlomagno',
                'card' => 'star-wars-unlimited-225',
                'source_identity' => [
                    'provider' => 'fantasy-flight-games',
                    'identifier' => '39',
                    'language_code' => 'it',
                    'release' => 'spark-of-rebellion',
                    'illustration' => 'Standard',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://admin.starwarsunlimited.com/api/card-list?locale=it',
                        'organization' => 'Fantasy Flight Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'star-wars-unlimited-spark-of-rebellion-it-39-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'it', 'text' => 'Caccia TIE/ln']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'arena' => ['status' => 'known', 'value' => [['language_code' => 'it', 'text' => 'Spaziale']]],
                            'hp' => ['status' => 'known', 'value' => 1],
                            'traits' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'it', 'text' => 'Veicolo'],
                                    ['language_code' => 'it', 'text' => 'Imperiale'],
                                    ['language_code' => 'it', 'text' => 'Caccia'],
                                ],
                            ],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '1']],
                            ],
                            'aspects' => ['status' => 'known', 'value' => [['language_code' => 'it', 'text' => 'Malvagità']]],
                            'power' => ['status' => 'known', 'value' => '2'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'it', 'text' => 'Unità']]],
                        ],
                        'blocks' => ['status' => 'absent'],
                    ],
                ],
            ],
            'star-wars-unlimited-spark-of-rebellion-it-104' => [
                'number' => '053',
                'denominator' => '252',
                'rarity' => 'Speciale',
                'name' => 'Spada Laser di Luke',
                'artist' => 'French Carlomagno',
                'card' => 'star-wars-unlimited-053',
                'source_identity' => [
                    'provider' => 'fantasy-flight-games',
                    'identifier' => '104',
                    'language_code' => 'it',
                    'release' => 'spark-of-rebellion',
                    'illustration' => 'Standard',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://admin.starwarsunlimited.com/api/card-list?locale=it',
                        'organization' => 'Fantasy Flight Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'star-wars-unlimited-spark-of-rebellion-it-104-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'it', 'text' => 'Spada Laser di Luke']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'hp' => ['status' => 'known', 'value' => 1],
                            'traits' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'it', 'text' => 'Oggetto'],
                                    ['language_code' => 'it', 'text' => 'Arma'],
                                    ['language_code' => 'it', 'text' => 'Spada Laser'],
                                ],
                            ],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '2']],
                            ],
                            'aspects' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'it', 'text' => 'Vigilanza'],
                                    ['language_code' => 'it', 'text' => 'Eroismo'],
                                ],
                            ],
                            'power' => ['status' => 'known', 'value' => '+3'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'it', 'text' => 'Miglioria']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'it', 'text' => 'Assegna a un\'unità non VEICOLO.']],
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
                                                'text' => 'Quando Giocata: Se l\'unità con questa miglioria è Luke Skywalker, curagli tutti i danni e dagli 1 segnalino Scudo.',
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
        'parent' => ['star-wars-unlimited', 'international', 'spark-of-rebellion', 'es'],
        'definitions' => [
            'star-wars-unlimited-237' => $sharedDefinitions['star-wars-unlimited-237'],
            'star-wars-unlimited-246' => $sharedDefinitions['star-wars-unlimited-246'],
            'star-wars-unlimited-136' => $sharedDefinitions['star-wars-unlimited-136'],
        ],
        'printings' => [
            'star-wars-unlimited-spark-of-rebellion-es-48' => [
                'number' => '237',
                'denominator' => '252',
                'rarity' => 'Común',
                'name' => 'Ala-X de la Alianza',
                'artist' => 'Francois Cannels',
                'card' => 'star-wars-unlimited-237',
                'source_identity' => [
                    'provider' => 'fantasy-flight-games',
                    'identifier' => '48',
                    'language_code' => 'es',
                    'release' => 'spark-of-rebellion',
                    'illustration' => 'Standard',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://admin.starwarsunlimited.com/api/card-list?locale=es',
                        'organization' => 'Fantasy Flight Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'star-wars-unlimited-spark-of-rebellion-es-48-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'es', 'text' => 'Ala-X de la Alianza']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'arena' => ['status' => 'known', 'value' => [['language_code' => 'es', 'text' => 'Espacial']]],
                            'hp' => ['status' => 'known', 'value' => 3],
                            'traits' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'es', 'text' => 'Rebelde'],
                                    ['language_code' => 'es', 'text' => 'Vehículo'],
                                    ['language_code' => 'es', 'text' => 'Caza'],
                                ],
                            ],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '2']],
                            ],
                            'aspects' => ['status' => 'known', 'value' => [['language_code' => 'es', 'text' => 'Heroísmo']]],
                            'power' => ['status' => 'known', 'value' => '2'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'es', 'text' => 'Unidad']]],
                        ],
                        'blocks' => ['status' => 'absent'],
                    ],
                ],
            ],
            'star-wars-unlimited-spark-of-rebellion-es-53' => [
                'number' => '246',
                'denominator' => '252',
                'rarity' => 'Rara',
                'name' => 'Eres mi única esperanza',
                'artist' => 'Gretel Lusky',
                'card' => 'star-wars-unlimited-246',
                'source_identity' => [
                    'provider' => 'fantasy-flight-games',
                    'identifier' => '53',
                    'language_code' => 'es',
                    'release' => 'spark-of-rebellion',
                    'illustration' => 'Standard',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://admin.starwarsunlimited.com/api/card-list?locale=es',
                        'organization' => 'Fantasy Flight Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'star-wars-unlimited-spark-of-rebellion-es-53-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'es', 'text' => 'Eres mi única esperanza']],
                            ],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'traits' => ['status' => 'known', 'value' => [['language_code' => 'es', 'text' => 'Baza']]],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '3']],
                            ],
                            'aspects' => ['status' => 'known', 'value' => [['language_code' => 'es', 'text' => 'Heroísmo']]],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'es', 'text' => 'Evento']]],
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
                                                'text' => 'Mira la primera carta de tu mazo. Puedes jugarla. Cuesta [5 recursos] menos. Si a tu base le quedan 5 PG o menos, en vez de eso puedes jugar esa carta gratis.',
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
                                                'text' => '«Jugar gratis» ignora todos los costes en recursos, incluida la penalización por aspecto, pero no otros costes adicionales.',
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
            'star-wars-unlimited-spark-of-rebellion-es-128' => [
                'number' => '136',
                'denominator' => '252',
                'rarity' => 'Especial',
                'name' => 'Sable de luz de Vader',
                'artist' => 'Arthur Mougne',
                'card' => 'star-wars-unlimited-136',
                'source_identity' => [
                    'provider' => 'fantasy-flight-games',
                    'identifier' => '128',
                    'language_code' => 'es',
                    'release' => 'spark-of-rebellion',
                    'illustration' => 'Standard',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://admin.starwarsunlimited.com/api/card-list?locale=es',
                        'organization' => 'Fantasy Flight Games',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'star-wars-unlimited-spark-of-rebellion-es-128-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'es', 'text' => 'Sable de luz de Vader']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'hp' => ['status' => 'known', 'value' => 1],
                            'traits' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'es', 'text' => 'Objeto'],
                                    ['language_code' => 'es', 'text' => 'Arma'],
                                    ['language_code' => 'es', 'text' => 'Sable De Luz'],
                                ],
                            ],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Resource', 'quantity' => '2']],
                            ],
                            'aspects' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'es', 'text' => 'Agresividad'],
                                    ['language_code' => 'es', 'text' => 'Maldad'],
                                ],
                            ],
                            'power' => ['status' => 'known', 'value' => '+3'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'es', 'text' => 'Mejora']]],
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
                                            ['language_code' => 'es', 'text' => 'Vincula esta carta a una unidad que no sea VEHÍCULO.'],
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
                                                'text' => 'Cuando se juegue: Si la unidad vinculada es Darth Vader, puedes infligir 4 de daño a una unidad terrestre.',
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
];
