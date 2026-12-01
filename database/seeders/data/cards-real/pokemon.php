<?php

// Définitions mécaniques réutilisées dans plusieurs éditions de ce jeu.
$sharedDefinitions = [
    'pokemon-obsidian-flames-001' => [
        'name' => 'Oddish',
        'fields' => [
            'category' => 'Pokemon',
            'stage' => 'Basic',
            'hp' => 50,
            'types' => ['Grass'],
            'weakness' => [['type' => 'Fire', 'value' => '×2']],
            'retreat' => 1,
            'regulation_mark' => 'G',
        ],
        'reference_flavor_text' => 'During the day, it stays in the cold underground to avoid the sun. It grows by bathing in moonlight.',
        'abilities' => [
            'text-1' => [
                'kind' => 'attack',
                'name' => 'Feelin\' Fine',
                'reference_text' => 'Draw a card.',
                'cost' => [['kind' => 'resource', 'symbol' => 'Colorless', 'quantity' => '1']],
            ],
            'text-2' => [
                'kind' => 'attack',
                'name' => 'Stampede',
                'cost' => [['kind' => 'resource', 'symbol' => 'Grass', 'quantity' => '1']],
                'value' => '10',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://api.tcgdex.net/v2/en/cards/sv03-001',
                'organization' => 'TCGdex',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
            ],
        ],
    ],
    'pokemon-obsidian-flames-003' => [
        'name' => 'Bellossom',
        'fields' => [
            'category' => 'Pokemon',
            'stage' => 'Stage2',
            'hp' => 130,
            'types' => ['Grass'],
            'evolves_from' => 'Gloom',
            'weakness' => [['type' => 'Fire', 'value' => '×2']],
            'retreat' => 1,
            'regulation_mark' => 'G',
        ],
        'reference_flavor_text' => 'Bellossom gather at times and appear to dance. They say that the dance is a ritual to summon the sun.',
        'abilities' => [
            'text-1' => [
                'kind' => 'attack',
                'name' => 'Sleep Powder',
                'reference_text' => 'Your opponent\'s Active Pokémon is now Asleep.',
                'cost' => [['kind' => 'resource', 'symbol' => 'Colorless', 'quantity' => '1']],
                'value' => '30',
            ],
            'text-2' => [
                'kind' => 'attack',
                'name' => 'Powerful Dance',
                'reference_text' => 'Flip a coin for each Energy attached to this Pokémon. This attack does 90 damage for each heads.',
                'cost' => [['kind' => 'resource', 'symbol' => 'Grass', 'quantity' => '1']],
                'value' => '90×',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://api.tcgdex.net/v2/en/cards/sv03-003',
                'organization' => 'TCGdex',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
            ],
        ],
    ],
    'pokemon-obsidian-flames-005' => [
        'name' => 'Shuckle',
        'fields' => [
            'category' => 'Pokemon',
            'stage' => 'Basic',
            'hp' => 80,
            'types' => ['Grass'],
            'weakness' => [['type' => 'Fire', 'value' => '×2']],
            'retreat' => 1,
            'regulation_mark' => 'G',
        ],
        'reference_flavor_text' => 'The berries stored in its vaselike shell eventually become a thick, pulpy juice.',
        'abilities' => [
            'text-1' => [
                'kind' => 'attack',
                'name' => 'Berry Scent',
                'reference_text' => 'Search your deck for a Basic Pokémon and put it onto your Bench. Then, shuffle your deck.',
                'cost' => [['kind' => 'resource', 'symbol' => 'Colorless', 'quantity' => '1']],
            ],
            'text-2' => [
                'kind' => 'attack',
                'name' => 'Guard Press',
                'reference_text' => 'During your opponent\'s next turn, this Pokémon takes 30 less damage from attacks (after applying Weakness and Resistance).',
                'cost' => [
                    ['kind' => 'resource', 'symbol' => 'Colorless', 'quantity' => '1'],
                    ['kind' => 'resource', 'symbol' => 'Colorless', 'quantity' => '1'],
                ],
                'value' => '30',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://api.tcgdex.net/v2/en/cards/sv03-005',
                'organization' => 'TCGdex',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
            ],
        ],
    ],
    'pokemon-obsidian-flames-007' => [
        'name' => 'Masquerain',
        'fields' => [
            'category' => 'Pokemon',
            'stage' => 'Stage1',
            'hp' => 100,
            'types' => ['Grass'],
            'evolves_from' => 'Surskit',
            'weakness' => [['type' => 'Fire', 'value' => '×2']],
            'retreat' => 1,
            'regulation_mark' => 'G',
        ],
        'reference_flavor_text' => 'It flaps its four wings to hover and fly freely in any direction—to and fro and sideways.',
        'abilities' => [
            'text-1' => [
                'kind' => 'attack',
                'name' => 'Panic-Prompting Pattern',
                'reference_text' => 'Flip a coin until you get tails. For each heads, discard a random card from your opponent\'s hand.',
                'cost' => [['kind' => 'resource', 'symbol' => 'Colorless', 'quantity' => '1']],
            ],
            'text-2' => [
                'kind' => 'attack',
                'name' => 'Bug Buzz',
                'cost' => [
                    ['kind' => 'resource', 'symbol' => 'Grass', 'quantity' => '1'],
                    ['kind' => 'resource', 'symbol' => 'Colorless', 'quantity' => '1'],
                ],
                'value' => '70',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://api.tcgdex.net/v2/en/cards/sv03-007',
                'organization' => 'TCGdex',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
            ],
        ],
    ],
    'pokemon-obsidian-flames-009' => [
        'name' => 'Foongus',
        'fields' => [
            'category' => 'Pokemon',
            'stage' => 'Basic',
            'hp' => 50,
            'types' => ['Grass'],
            'weakness' => [['type' => 'Fire', 'value' => '×2']],
            'retreat' => 1,
            'regulation_mark' => 'G',
        ],
        'reference_flavor_text' => 'There is a theory that the developer of the modern-day Poké Ball really liked Foongus, but this has not been confirmed.',
        'abilities' => [
            'text-1' => [
                'kind' => 'attack',
                'name' => 'Enticing Pattern',
                'reference_text' => 'Search your deck for a Basic {G} Pokémon and put it onto your Bench. Then, shuffle your deck.',
                'cost' => [['kind' => 'resource', 'symbol' => 'Grass', 'quantity' => '1']],
            ],
            'text-2' => [
                'kind' => 'attack',
                'name' => 'Beat',
                'cost' => [
                    ['kind' => 'resource', 'symbol' => 'Grass', 'quantity' => '1'],
                    ['kind' => 'resource', 'symbol' => 'Colorless', 'quantity' => '1'],
                ],
                'value' => '20',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://api.tcgdex.net/v2/en/cards/sv03-009',
                'organization' => 'TCGdex',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
            ],
        ],
    ],
    'pokemon-obsidian-flames-012' => [
        'name' => 'Trevenant',
        'fields' => [
            'category' => 'Pokemon',
            'stage' => 'Stage1',
            'hp' => 140,
            'types' => ['Grass'],
            'evolves_from' => 'Phantump',
            'weakness' => [['type' => 'Fire', 'value' => '×2']],
            'retreat' => 3,
            'regulation_mark' => 'G',
        ],
        'reference_flavor_text' => 'Small roots that extend from the tips of this Pokémon\'s feet can tie into the trees of the forest and give Trevenant control over them.',
        'abilities' => [
            'text-1' => [
                'kind' => 'ability',
                'name' => 'Forest Miasma',
                'reference_text' => 'During Pokémon Checkup, if this Pokémon is in the Active Spot, put 1 damage counter on your opponent\'s Active Pokémon.',
            ],
            'text-2' => [
                'kind' => 'attack',
                'name' => 'Lock Up',
                'reference_text' => 'During your opponent\'s next turn, the Defending Pokémon can\'t retreat.',
                'cost' => [
                    ['kind' => 'resource', 'symbol' => 'Colorless', 'quantity' => '1'],
                    ['kind' => 'resource', 'symbol' => 'Colorless', 'quantity' => '1'],
                    ['kind' => 'resource', 'symbol' => 'Colorless', 'quantity' => '1'],
                ],
                'value' => '100',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://api.tcgdex.net/v2/en/cards/sv03-012',
                'organization' => 'TCGdex',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
            ],
        ],
    ],
    'pokemon-obsidian-flames-015' => [
        'name' => 'Decidueye ex',
        'fields' => [
            'category' => 'Pokemon',
            'stage' => 'Stage2',
            'hp' => 320,
            'types' => ['Grass'],
            'evolves_from' => 'Dartrix',
            'weakness' => [['type' => 'Fire', 'value' => '×2']],
            'retreat' => 2,
            'regulation_mark' => 'G',
        ],
        'abilities' => [
            'text-1' => [
                'kind' => 'ability',
                'name' => 'Total Freedom',
                'reference_text' => 'Once during your turn, you may use this Ability. If this Pokémon is on the Bench, switch it with your Active Pokémon. Or, if this Pokémon is in the Active Spot, switch it with 1 of your Benched Pokémon.',
            ],
            'text-2' => [
                'kind' => 'attack',
                'name' => 'Hunting Arrow',
                'reference_text' => 'This attack also does 30 damage to 1 of your opponent\'s Benched Pokémon. (Don\'t apply Weakness and Resistance for Benched Pokémon.)',
                'cost' => [
                    ['kind' => 'resource', 'symbol' => 'Grass', 'quantity' => '1'],
                    ['kind' => 'resource', 'symbol' => 'Colorless', 'quantity' => '1'],
                ],
                'value' => '130',
            ],
            'text-3' => [
                'kind' => 'rule',
                'name' => 'Pokémon ex rule',
                'reference_text' => 'When your Pokémon ex is Knocked Out, your opponent takes 2 Prize cards.',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://api.tcgdex.net/v2/en/cards/sv03-015',
                'organization' => 'TCGdex',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
            ],
        ],
    ],
    'pokemon-obsidian-flames-023' => [
        'name' => 'Capsakid',
        'fields' => [
            'category' => 'Pokemon',
            'stage' => 'Basic',
            'hp' => 50,
            'types' => ['Grass'],
            'weakness' => [['type' => 'Fire', 'value' => '×2']],
            'retreat' => 1,
            'regulation_mark' => 'G',
        ],
        'reference_flavor_text' => 'The more sunlight this Pokémon bathes in, the more spicy chemicals are produced by its body, and thus the spicier its moves become.',
        'abilities' => [
            'text-1' => [
                'kind' => 'attack',
                'name' => 'Reckless Charge',
                'reference_text' => 'This Pokémon also does 10 damage to itself.',
                'cost' => [['kind' => 'resource', 'symbol' => 'Colorless', 'quantity' => '1']],
                'value' => '30',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://api.tcgdex.net/v2/en/cards/sv03-023',
                'organization' => 'TCGdex',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
            ],
        ],
    ],
    'pokemon-obsidian-flames-026' => [
        'name' => 'Charmander',
        'fields' => [
            'category' => 'Pokemon',
            'stage' => 'Basic',
            'hp' => 60,
            'types' => ['Fire'],
            'weakness' => [['type' => 'Water', 'value' => '×2']],
            'retreat' => 1,
            'regulation_mark' => 'G',
        ],
        'reference_flavor_text' => 'From the time it is born, a flame burns at the tip of its tail. Its life would end if the flame were to go out.',
        'abilities' => [
            'text-1' => [
                'kind' => 'attack',
                'name' => 'Heat Tackle',
                'reference_text' => 'This Pokémon also does 10 damage to itself.',
                'cost' => [['kind' => 'resource', 'symbol' => 'Fire', 'quantity' => '1']],
                'value' => '30',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://api.tcgdex.net/v2/en/cards/sv03-026',
                'organization' => 'TCGdex',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
            ],
        ],
    ],
    'pokemon-obsidian-flames-036' => [
        'name' => 'Litwick',
        'fields' => [
            'category' => 'Pokemon',
            'stage' => 'Basic',
            'hp' => 60,
            'types' => ['Fire'],
            'weakness' => [['type' => 'Water', 'value' => '×2']],
            'retreat' => 1,
            'regulation_mark' => 'G',
        ],
        'reference_flavor_text' => 'The younger the life this Pokémon absorbs, the brighter and eerier the flame on its head burns.',
        'abilities' => [
            'text-1' => [
                'kind' => 'attack',
                'name' => 'Firebreathing',
                'reference_text' => 'Flip a coin. If heads, this attack does 10 more damage.',
                'cost' => [['kind' => 'resource', 'symbol' => 'Fire', 'quantity' => '1']],
                'value' => '10+',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://api.tcgdex.net/v2/en/cards/sv03-036',
                'organization' => 'TCGdex',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
            ],
        ],
    ],
    'pokemon-obsidian-flames-056' => [
        'name' => 'Froakie',
        'fields' => [
            'category' => 'Pokemon',
            'stage' => 'Basic',
            'hp' => 70,
            'types' => ['Water'],
            'weakness' => [['type' => 'Lightning', 'value' => '×2']],
            'retreat' => 1,
            'regulation_mark' => 'G',
        ],
        'reference_flavor_text' => 'It protects its skin by covering its body in delicate bubbles. Beneath its happy-go-lucky air, it keeps a watchful eye on its surroundings.',
        'abilities' => [
            'text-1' => [
                'kind' => 'attack',
                'name' => 'Try Bouncing',
                'reference_text' => 'Flip a coin. If tails, this attack does nothing.',
                'cost' => [['kind' => 'resource', 'symbol' => 'Water', 'quantity' => '1']],
                'value' => '30',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://api.tcgdex.net/v2/en/cards/sv03-056',
                'organization' => 'TCGdex',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
            ],
        ],
    ],
    'pokemon-obsidian-flames-067' => [
        'name' => 'Tynamo',
        'fields' => [
            'category' => 'Pokemon',
            'stage' => 'Basic',
            'hp' => 40,
            'types' => ['Lightning'],
            'weakness' => [['type' => 'Fighting', 'value' => '×2']],
            'retreat' => 1,
            'regulation_mark' => 'G',
        ],
        'reference_flavor_text' => 'While one alone doesn\'t have much power, a chain of many Tynamo can be as powerful as lightning.',
        'abilities' => [
            'text-1' => [
                'kind' => 'attack',
                'name' => 'Static Shock',
                'cost' => [['kind' => 'resource', 'symbol' => 'Lightning', 'quantity' => '1']],
                'value' => '10',
            ],
            'text-2' => [
                'kind' => 'attack',
                'name' => 'Tiny Bolt',
                'cost' => [
                    ['kind' => 'resource', 'symbol' => 'Lightning', 'quantity' => '1'],
                    ['kind' => 'resource', 'symbol' => 'Colorless', 'quantity' => '1'],
                ],
                'value' => '30',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://api.tcgdex.net/v2/en/cards/sv03-067',
                'organization' => 'TCGdex',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
            ],
        ],
    ],
    'pokemon-obsidian-flames-080' => [
        'name' => 'Cleffa',
        'fields' => [
            'category' => 'Pokemon',
            'stage' => 'Basic',
            'hp' => 30,
            'types' => ['Psychic'],
            'weakness' => [['type' => 'Metal', 'value' => '×2']],
            'retreat' => 0,
            'regulation_mark' => 'G',
        ],
        'reference_flavor_text' => 'Because of its unusual, starlike silhouette, people believe that it came here on a meteor.',
        'abilities' => [
            'text-1' => [
                'kind' => 'attack',
                'name' => 'Grasping Draw',
                'reference_text' => 'Draw cards until you have 7 cards in your hand.',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://api.tcgdex.net/v2/en/cards/sv03-080',
                'organization' => 'TCGdex',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
            ],
        ],
    ],
    'pokemon-obsidian-flames-086' => [
        'name' => 'Espeon',
        'fields' => [
            'category' => 'Pokemon',
            'stage' => 'Stage1',
            'hp' => 110,
            'types' => ['Psychic'],
            'evolves_from' => 'Eevee',
            'weakness' => [['type' => 'Darkness', 'value' => '×2']],
            'resistance' => [['type' => 'Fighting', 'value' => '-30']],
            'retreat' => 1,
            'regulation_mark' => 'G',
        ],
        'reference_flavor_text' => 'The tip of its forked tail quivers when it is predicting its opponent\'s next move.',
        'abilities' => [
            'text-1' => [
                'kind' => 'attack',
                'name' => 'Psychic Assault',
                'reference_text' => 'This attack does 10 more damage for each damage counter on your opponent\'s Active Pokémon.',
                'cost' => [['kind' => 'resource', 'symbol' => 'Psychic', 'quantity' => '1']],
                'value' => '30+',
            ],
            'text-2' => [
                'kind' => 'attack',
                'name' => 'Psy Bolt',
                'reference_text' => 'Flip a coin. If heads, your opponent\'s Active Pokémon is now Paralyzed.',
                'cost' => [
                    ['kind' => 'resource', 'symbol' => 'Psychic', 'quantity' => '1'],
                    ['kind' => 'resource', 'symbol' => 'Colorless', 'quantity' => '1'],
                ],
                'value' => '60',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://api.tcgdex.net/v2/en/cards/sv03-086',
                'organization' => 'TCGdex',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
            ],
        ],
    ],
    'pokemon-obsidian-flames-142' => [
        'name' => 'Skarmory',
        'fields' => [
            'category' => 'Pokemon',
            'stage' => 'Basic',
            'hp' => 120,
            'types' => ['Metal'],
            'weakness' => [['type' => 'Lightning', 'value' => '×2']],
            'resistance' => [['type' => 'Fighting', 'value' => '-30']],
            'retreat' => 1,
            'regulation_mark' => 'G',
        ],
        'reference_flavor_text' => 'People fashion swords from Skarmory’s shed feathers, so this Pokémon is a popular element in heraldic designs.',
        'abilities' => [
            'text-1' => [
                'kind' => 'attack',
                'name' => 'Peck',
                'cost' => [['kind' => 'resource', 'symbol' => 'Colorless', 'quantity' => '1']],
                'value' => '20',
            ],
            'text-2' => [
                'kind' => 'attack',
                'name' => 'Slashing Steel',
                'reference_text' => 'During your next turn, this Pokémon can\'t use Slashing Steel.',
                'cost' => [
                    ['kind' => 'resource', 'symbol' => 'Metal', 'quantity' => '1'],
                    ['kind' => 'resource', 'symbol' => 'Metal', 'quantity' => '1'],
                    ['kind' => 'resource', 'symbol' => 'Colorless', 'quantity' => '1'],
                ],
                'value' => '120',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://api.tcgdex.net/v2/en/cards/sv03-142',
                'organization' => 'TCGdex',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
            ],
        ],
    ],
    'pokemon-obsidian-flames-186' => [
        'name' => 'Arven',
        'fields' => ['category' => 'Trainer', 'retreat' => 0, 'regulation_mark' => 'G'],
        'abilities' => [
            'text-1' => [
                'kind' => 'effect',
                'reference_text' => 'Search your deck for an Item card and a Pokémon Tool card, reveal them, and put them into your hand. Then, shuffle your deck.',
            ],
            'text-2' => ['kind' => 'rule', 'reference_text' => 'You may play only 1 Supporter card during your turn.'],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://api.tcgdex.net/v2/en/cards/sv03-186',
                'organization' => 'TCGdex',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
            ],
        ],
    ],
    'pokemon-obsidian-flames-223' => [
        'name' => 'Charizard ex',
        'fields' => [
            'category' => 'Pokemon',
            'stage' => 'Stage2',
            'hp' => 330,
            'types' => ['Darkness'],
            'evolves_from' => 'Charmeleon',
            'weakness' => [['type' => 'Grass', 'value' => '×2']],
            'retreat' => 2,
            'regulation_mark' => 'G',
        ],
        'abilities' => [
            'text-1' => [
                'kind' => 'ability',
                'name' => 'Infernal Reign',
                'reference_text' => 'When you play this Pokémon from your hand to evolve 1 of your Pokémon during your turn, you may search your deck for up to 3 Basic {R} Energy cards and attach them to your Pokémon in any way you like. Then, shuffle your deck.',
            ],
            'text-2' => [
                'kind' => 'attack',
                'name' => 'Burning Darkness',
                'reference_text' => 'This attack does 30 more damage for each Prize card your opponent has taken.',
                'cost' => [
                    ['kind' => 'resource', 'symbol' => 'Fire', 'quantity' => '1'],
                    ['kind' => 'resource', 'symbol' => 'Fire', 'quantity' => '1'],
                ],
                'value' => '180+',
            ],
            'text-3' => [
                'kind' => 'rule',
                'reference_text' => 'As long as this Pokémon is on your Bench, prevent all damage done to this Pokémon by attacks (both yours and your opponent’s).',
            ],
            'text-4' => [
                'kind' => 'rule',
                'name' => 'Pokémon ex rule',
                'reference_text' => 'When your Pokémon ex is Knocked Out, your opponent takes 2 Prize cards.',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://api.tcgdex.net/v2/en/cards/sv03-223',
                'organization' => 'TCGdex',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
            ],
        ],
    ],
    'pokemon-151-001' => [
        'name' => 'フシギダネ',
        'fields' => [
            'category' => 'Pokemon',
            'stage' => 'Basic',
            'hp' => 70,
            'types' => ['Grass'],
            'weakness' => [['type' => 'Fire', 'value' => '×2']],
            'retreat' => 2,
            'regulation_mark' => 'G',
        ],
        'reference_flavor_text' => '生まれて しばらくの あいだ 背中の タネに つまった 栄養を とって 育つ。',
        'abilities' => [
            'text-1' => [
                'kind' => 'attack',
                'name' => 'やどりぎのタネ',
                'reference_text' => 'このポケモンのHPを「20」回復する。',
                'cost' => [
                    ['kind' => 'resource', 'symbol' => 'Grass', 'quantity' => '1'],
                    ['kind' => 'resource', 'symbol' => 'Colorless', 'quantity' => '1'],
                ],
                'value' => '20',
            ],
        ],
        'reference_language' => 'ja',
        'sources' => [
            [
                'url' => 'https://api.tcgdex.net/v2/ja/cards/SV2a-001',
                'organization' => 'TCGdex',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'ja', 'field' => 'printed_data'],
            ],
        ],
    ],
];

return [
    [
        'parent' => ['pokemon', 'international', 'obsidian-flames', 'fr'],
        'definitions' => [
            'pokemon-obsidian-flames-001' => $sharedDefinitions['pokemon-obsidian-flames-001'],
            'pokemon-obsidian-flames-003' => $sharedDefinitions['pokemon-obsidian-flames-003'],
            'pokemon-obsidian-flames-005' => $sharedDefinitions['pokemon-obsidian-flames-005'],
            'pokemon-obsidian-flames-007' => $sharedDefinitions['pokemon-obsidian-flames-007'],
            'pokemon-obsidian-flames-009' => $sharedDefinitions['pokemon-obsidian-flames-009'],
            'pokemon-obsidian-flames-012' => $sharedDefinitions['pokemon-obsidian-flames-012'],
            'pokemon-obsidian-flames-015' => $sharedDefinitions['pokemon-obsidian-flames-015'],
            'pokemon-obsidian-flames-023' => $sharedDefinitions['pokemon-obsidian-flames-023'],
            'pokemon-obsidian-flames-026' => $sharedDefinitions['pokemon-obsidian-flames-026'],
            'pokemon-obsidian-flames-036' => $sharedDefinitions['pokemon-obsidian-flames-036'],
            'pokemon-obsidian-flames-056' => $sharedDefinitions['pokemon-obsidian-flames-056'],
            'pokemon-obsidian-flames-067' => $sharedDefinitions['pokemon-obsidian-flames-067'],
            'pokemon-obsidian-flames-080' => $sharedDefinitions['pokemon-obsidian-flames-080'],
            'pokemon-obsidian-flames-086' => $sharedDefinitions['pokemon-obsidian-flames-086'],
            'pokemon-obsidian-flames-142' => $sharedDefinitions['pokemon-obsidian-flames-142'],
            'pokemon-obsidian-flames-186' => $sharedDefinitions['pokemon-obsidian-flames-186'],
            'pokemon-obsidian-flames-223' => $sharedDefinitions['pokemon-obsidian-flames-223'],
        ],
        'printings' => [
            'pokemon-international-obsidian-flames-fr-tcgdex-sv03-001' => [
                'number' => '001',
                'denominator' => '197',
                'rarity' => 'Commune',
                'name' => 'Mystherbe',
                'artist' => 'Midori Harada',
                'card' => 'pokemon-obsidian-flames-001',
                'traits' => ['finish' => 'Non-Holo'],
                'source_identity' => [
                    'provider' => 'tcgdex',
                    'identifier' => 'tcgdex:sv03-001',
                    'language_code' => 'fr',
                    'release' => 'obsidian-flames',
                    'finish' => 'non_holo',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.tcgdex.net/v2/fr/cards/sv03-001',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/french/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/text/french/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://assets.tcgdex.net/fr/sv/sv03/001/high.webp',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_face'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/french/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'finish'],
                    ],
                ],
                'images' => ['front' => 'pokemon-international-obsidian-flames-fr-tcgdex-sv03-001-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Mystherbe']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'fr',
                                        'text' => 'Pendant la journée, il reste en sous-sol et évite le soleil. Il grandit en se baignant au clair de lune.',
                                    ],
                                ],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Pokémon']]],
                            'regulation_mark' => ['status' => 'known', 'value' => 'G'],
                            'hp' => ['status' => 'known', 'value' => 50],
                            'stage' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Base']]],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Plante']]],
                            'weakness' => ['status' => 'known', 'value' => [['type' => 'Feu', 'value' => '×2']]],
                            'retreat' => ['status' => 'known', 'value' => 1],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'attack',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Mode Cool']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'fr', 'text' => 'Piochez une carte.']],
                                    ],
                                    'cost' => [
                                        'status' => 'known',
                                        'value' => [['kind' => 'resource', 'symbol' => 'Incolore', 'quantity' => '1']],
                                    ],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'attack',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Ruée']]],
                                    'text' => ['status' => 'absent'],
                                    'cost' => [
                                        'status' => 'known',
                                        'value' => [['kind' => 'resource', 'symbol' => 'Plante', 'quantity' => '1']],
                                    ],
                                    'value' => ['status' => 'known', 'value' => '10'],
                                ],
                            ],
                        ],
                    ],
                ],
                'references' => [['type' => 'source-variant', 'value' => 'endfynwn4n10gzq', 'namespace' => 'tcgdex']],
            ],
            'pokemon-international-obsidian-flames-fr-tcgdex-sv03-003' => [
                'number' => '003',
                'denominator' => '197',
                'rarity' => 'Peu Commune',
                'name' => 'Joliflor',
                'artist' => 'sui',
                'card' => 'pokemon-obsidian-flames-003',
                'traits' => ['finish' => 'Non-Holo'],
                'source_identity' => [
                    'provider' => 'tcgdex',
                    'identifier' => 'tcgdex:sv03-003',
                    'language_code' => 'fr',
                    'release' => 'obsidian-flames',
                    'finish' => 'non_holo',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.tcgdex.net/v2/fr/cards/sv03-003',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/french/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/text/french/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://assets.tcgdex.net/fr/sv/sv03/003/high.webp',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_face'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/french/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'finish'],
                    ],
                ],
                'images' => ['front' => 'pokemon-international-obsidian-flames-fr-tcgdex-sv03-003-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Joliflor']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'fr',
                                        'text' => 'Les Joliflor se réunissent parfois pour danser. On pense que c’est un rituel pour invoquer le soleil.',
                                    ],
                                ],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Pokémon']]],
                            'regulation_mark' => ['status' => 'known', 'value' => 'G'],
                            'stage' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Niveau 2']]],
                            'evolves_from' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Ortide']]],
                            'weakness' => ['status' => 'known', 'value' => [['type' => 'Feu', 'value' => '×2']]],
                            'hp' => ['status' => 'known', 'value' => 130],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Plante']]],
                            'retreat' => ['status' => 'known', 'value' => 1],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'attack',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Poudre Dodo']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => 'Le Pokémon Actif de votre adversaire est maintenant Endormi.',
                                            ],
                                        ],
                                    ],
                                    'cost' => [
                                        'status' => 'known',
                                        'value' => [['kind' => 'resource', 'symbol' => 'Incolore', 'quantity' => '1']],
                                    ],
                                    'value' => ['status' => 'known', 'value' => '30'],
                                ],
                                [
                                    'kind' => 'attack',
                                    'title' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'fr', 'text' => 'Danse Puissante']],
                                    ],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => 'Lancez une pièce pour chaque Énergie attachée à ce Pokémon. Cette attaque inflige 90 dégâts pour chaque côté face.',
                                            ],
                                        ],
                                    ],
                                    'cost' => [
                                        'status' => 'known',
                                        'value' => [['kind' => 'resource', 'symbol' => 'Plante', 'quantity' => '1']],
                                    ],
                                    'value' => ['status' => 'known', 'value' => '90×'],
                                ],
                            ],
                        ],
                    ],
                ],
                'references' => [['type' => 'source-variant', 'value' => 'endfynwn4n10gzq', 'namespace' => 'tcgdex']],
            ],
            'pokemon-international-obsidian-flames-fr-tcgdex-sv03-005' => [
                'number' => '005',
                'denominator' => '197',
                'rarity' => 'Commune',
                'name' => 'Caratroc',
                'artist' => 'Kurata So',
                'card' => 'pokemon-obsidian-flames-005',
                'traits' => ['finish' => 'Non-Holo'],
                'source_identity' => [
                    'provider' => 'tcgdex',
                    'identifier' => 'tcgdex:sv03-005',
                    'language_code' => 'fr',
                    'release' => 'obsidian-flames',
                    'finish' => 'non_holo',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.tcgdex.net/v2/fr/cards/sv03-005',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/french/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/text/french/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://assets.tcgdex.net/fr/sv/sv03/005/high.webp',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_face'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/french/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'finish'],
                    ],
                ],
                'images' => ['front' => 'pokemon-international-obsidian-flames-fr-tcgdex-sv03-005-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Caratroc']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'fr',
                                        'text' => 'Les Baies qu’il conserve dans sa carapace en forme d’urne se changent en jus onctueux après un certain temps.',
                                    ],
                                ],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Pokémon']]],
                            'regulation_mark' => ['status' => 'known', 'value' => 'G'],
                            'hp' => ['status' => 'known', 'value' => 80],
                            'stage' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Base']]],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Plante']]],
                            'weakness' => ['status' => 'known', 'value' => [['type' => 'Feu', 'value' => '×2']]],
                            'retreat' => ['status' => 'known', 'value' => 1],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'attack',
                                    'title' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'fr', 'text' => 'Parfum de Baies']],
                                    ],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => 'Cherchez dans votre deck un Pokémon de base, puis placez-le sur votre Banc. Mélangez ensuite votre deck.',
                                            ],
                                        ],
                                    ],
                                    'cost' => [
                                        'status' => 'known',
                                        'value' => [['kind' => 'resource', 'symbol' => 'Incolore', 'quantity' => '1']],
                                    ],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'attack',
                                    'title' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'fr', 'text' => 'Pression de Garde']],
                                    ],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => 'Pendant le prochain tour de votre adversaire, ce Pokémon subit 30 dégâts de moins provenant des attaques (après application de la Faiblesse et de la Résistance).',
                                            ],
                                        ],
                                    ],
                                    'cost' => [
                                        'status' => 'known',
                                        'value' => [
                                            ['kind' => 'resource', 'symbol' => 'Incolore', 'quantity' => '1'],
                                            ['kind' => 'resource', 'symbol' => 'Incolore', 'quantity' => '1'],
                                        ],
                                    ],
                                    'value' => ['status' => 'known', 'value' => '30'],
                                ],
                            ],
                        ],
                    ],
                ],
                'references' => [['type' => 'source-variant', 'value' => 'endfynwn4n10gzq', 'namespace' => 'tcgdex']],
            ],
            'pokemon-international-obsidian-flames-fr-tcgdex-sv03-007' => [
                'number' => '007',
                'denominator' => '197',
                'rarity' => 'Peu Commune',
                'name' => 'Maskadra',
                'artist' => 'Haru Akasaka',
                'card' => 'pokemon-obsidian-flames-007',
                'traits' => ['finish' => 'Non-Holo'],
                'source_identity' => [
                    'provider' => 'tcgdex',
                    'identifier' => 'tcgdex:sv03-007',
                    'language_code' => 'fr',
                    'release' => 'obsidian-flames',
                    'finish' => 'non_holo',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.tcgdex.net/v2/fr/cards/sv03-007',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/french/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/text/french/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://assets.tcgdex.net/fr/sv/sv03/007/high.webp',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_face'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/french/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'finish'],
                    ],
                ],
                'images' => ['front' => 'pokemon-international-obsidian-flames-fr-tcgdex-sv03-007-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Maskadra']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'fr',
                                        'text' => 'Il plane à l’aide de ses quatre ailes, qui lui permettent également de voler à sa guise dans toutes les directions.',
                                    ],
                                ],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Pokémon']]],
                            'regulation_mark' => ['status' => 'known', 'value' => 'G'],
                            'stage' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Niveau 1']]],
                            'evolves_from' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Arakdo']]],
                            'weakness' => ['status' => 'known', 'value' => [['type' => 'Feu', 'value' => '×2']]],
                            'hp' => ['status' => 'known', 'value' => 100],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Plante']]],
                            'retreat' => ['status' => 'known', 'value' => 1],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'attack',
                                    'title' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'fr', 'text' => 'Motif Affolant']],
                                    ],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => 'Lancez une pièce jusqu\'à obtenir un côté pile. Pour chaque côté face, défaussez au hasard une carte de la main de votre adversaire.',
                                            ],
                                        ],
                                    ],
                                    'cost' => [
                                        'status' => 'known',
                                        'value' => [['kind' => 'resource', 'symbol' => 'Incolore', 'quantity' => '1']],
                                    ],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'attack',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Bourdon']]],
                                    'text' => ['status' => 'absent'],
                                    'cost' => [
                                        'status' => 'known',
                                        'value' => [
                                            ['kind' => 'resource', 'symbol' => 'Plante', 'quantity' => '1'],
                                            ['kind' => 'resource', 'symbol' => 'Incolore', 'quantity' => '1'],
                                        ],
                                    ],
                                    'value' => ['status' => 'known', 'value' => '70'],
                                ],
                            ],
                        ],
                    ],
                ],
                'references' => [['type' => 'source-variant', 'value' => 'endfynwn4n10gzq', 'namespace' => 'tcgdex']],
            ],
            'pokemon-international-obsidian-flames-fr-tcgdex-sv03-009' => [
                'number' => '009',
                'denominator' => '197',
                'rarity' => 'Commune',
                'name' => 'Trompignon',
                'artist' => 'You Iribi',
                'card' => 'pokemon-obsidian-flames-009',
                'traits' => ['finish' => 'Non-Holo'],
                'source_identity' => [
                    'provider' => 'tcgdex',
                    'identifier' => 'tcgdex:sv03-009',
                    'language_code' => 'fr',
                    'release' => 'obsidian-flames',
                    'finish' => 'non_holo',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.tcgdex.net/v2/fr/cards/sv03-009',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/french/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/text/french/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://assets.tcgdex.net/fr/sv/sv03/009/high.webp',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_face'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/french/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'finish'],
                    ],
                ],
                'images' => ['front' => 'pokemon-international-obsidian-flames-fr-tcgdex-sv03-009-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Trompignon']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'fr',
                                        'text' => 'Une théorie dit que l’inventeur de la Poké Ball se serait inspiré des Trompignon, qu’il aimait beaucoup. Elle n’a cependant pas été confirmée.',
                                    ],
                                ],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Pokémon']]],
                            'regulation_mark' => ['status' => 'known', 'value' => 'G'],
                            'hp' => ['status' => 'known', 'value' => 50],
                            'stage' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Base']]],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Plante']]],
                            'weakness' => ['status' => 'known', 'value' => [['type' => 'Feu', 'value' => '×2']]],
                            'retreat' => ['status' => 'known', 'value' => 1],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'attack',
                                    'title' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'fr', 'text' => 'Motif Attirant']],
                                    ],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => 'Cherchez dans votre deck un Pokémon {G} de base, puis placez-le sur votre Banc. Mélangez ensuite votre deck.',
                                            ],
                                        ],
                                    ],
                                    'cost' => [
                                        'status' => 'known',
                                        'value' => [['kind' => 'resource', 'symbol' => 'Plante', 'quantity' => '1']],
                                    ],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'attack',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Bataille']]],
                                    'text' => ['status' => 'absent'],
                                    'cost' => [
                                        'status' => 'known',
                                        'value' => [
                                            ['kind' => 'resource', 'symbol' => 'Plante', 'quantity' => '1'],
                                            ['kind' => 'resource', 'symbol' => 'Incolore', 'quantity' => '1'],
                                        ],
                                    ],
                                    'value' => ['status' => 'known', 'value' => '20'],
                                ],
                            ],
                        ],
                    ],
                ],
                'references' => [['type' => 'source-variant', 'value' => 'endfynwn4n10gzq', 'namespace' => 'tcgdex']],
            ],
            'pokemon-international-obsidian-flames-fr-tcgdex-sv03-012' => [
                'number' => '012',
                'denominator' => '197',
                'rarity' => 'Peu Commune',
                'name' => 'Desséliande',
                'artist' => 'Anesaki Dynamic',
                'card' => 'pokemon-obsidian-flames-012',
                'traits' => ['finish' => 'Non-Holo'],
                'source_identity' => [
                    'provider' => 'tcgdex',
                    'identifier' => 'tcgdex:sv03-012',
                    'language_code' => 'fr',
                    'release' => 'obsidian-flames',
                    'finish' => 'non_holo',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.tcgdex.net/v2/fr/cards/sv03-012',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/french/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/text/french/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://assets.tcgdex.net/fr/sv/sv03/012/high.webp',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_face'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/french/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'finish'],
                    ],
                ],
                'images' => ['front' => 'pokemon-international-obsidian-flames-fr-tcgdex-sv03-012-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Desséliande']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'fr',
                                        'text' => 'Il étire les fines racines de ses pieds pour établir une connexion avec les autres arbres de la forêt et ainsi les contrôler.',
                                    ],
                                ],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Pokémon']]],
                            'regulation_mark' => ['status' => 'known', 'value' => 'G'],
                            'stage' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Niveau 1']]],
                            'evolves_from' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Brocélôme']]],
                            'weakness' => ['status' => 'known', 'value' => [['type' => 'Feu', 'value' => '×2']]],
                            'hp' => ['status' => 'known', 'value' => 140],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Plante']]],
                            'retreat' => ['status' => 'known', 'value' => 3],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'fr', 'text' => 'Miasme Sylvestre']],
                                    ],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => 'Pendant le Contrôle Pokémon, si ce Pokémon est sur le Poste Actif, placez un marqueur de dégâts sur le Pokémon Actif de votre adversaire.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'attack',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Cage']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => 'Pendant le prochain tour de votre adversaire, le Pokémon Défenseur ne peut pas battre en retraite.',
                                            ],
                                        ],
                                    ],
                                    'cost' => [
                                        'status' => 'known',
                                        'value' => [
                                            ['kind' => 'resource', 'symbol' => 'Incolore', 'quantity' => '1'],
                                            ['kind' => 'resource', 'symbol' => 'Incolore', 'quantity' => '1'],
                                            ['kind' => 'resource', 'symbol' => 'Incolore', 'quantity' => '1'],
                                        ],
                                    ],
                                    'value' => ['status' => 'known', 'value' => '100'],
                                ],
                            ],
                        ],
                    ],
                ],
                'references' => [['type' => 'source-variant', 'value' => 'endfynwn4n10gzq', 'namespace' => 'tcgdex']],
            ],
            'pokemon-international-obsidian-flames-fr-tcgdex-sv03-015' => [
                'number' => '015',
                'denominator' => '197',
                'rarity' => 'Double rare',
                'name' => 'Archéduc-ex',
                'artist' => 'PLANETA Mochizuki',
                'card' => 'pokemon-obsidian-flames-015',
                'traits' => ['finish' => 'Holo'],
                'source_identity' => [
                    'provider' => 'tcgdex',
                    'identifier' => 'tcgdex:sv03-015',
                    'language_code' => 'fr',
                    'release' => 'obsidian-flames',
                    'finish' => 'holo',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.tcgdex.net/v2/fr/cards/sv03-015',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/french/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/text/french/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://assets.tcgdex.net/fr/sv/sv03/015/high.webp',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_face'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/french/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'finish'],
                    ],
                ],
                'images' => ['front' => 'pokemon-international-obsidian-flames-fr-tcgdex-sv03-015-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Archéduc-ex']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Pokémon']]],
                            'regulation_mark' => ['status' => 'known', 'value' => 'G'],
                            'stage' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Niveau 2']]],
                            'evolves_from' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Efflèche']]],
                            'weakness' => ['status' => 'known', 'value' => [['type' => 'Feu', 'value' => '×2']]],
                            'hp' => ['status' => 'known', 'value' => 320],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Plante']]],
                            'retreat' => ['status' => 'known', 'value' => 2],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'fr', 'text' => 'Liberté Totale']],
                                    ],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => 'Une fois pendant votre tour, vous pouvez utiliser ce talent. Si ce Pokémon est sur le Banc, échangez-le contre votre Pokémon Actif. Ou, si ce Pokémon est sur le Poste Actif, échangez-le contre l\'un de vos Pokémon de Banc.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'attack',
                                    'title' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'fr', 'text' => 'Flèche de Chasse']],
                                    ],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => 'Cette attaque inflige aussi 30 dégâts à l\'un des Pokémon de Banc de votre adversaire. (N\'appliquez ni la Faiblesse ni la Résistance aux Pokémon de Banc.)',
                                            ],
                                        ],
                                    ],
                                    'cost' => [
                                        'status' => 'known',
                                        'value' => [
                                            ['kind' => 'resource', 'symbol' => 'Plante', 'quantity' => '1'],
                                            ['kind' => 'resource', 'symbol' => 'Incolore', 'quantity' => '1'],
                                        ],
                                    ],
                                    'value' => ['status' => 'known', 'value' => '130'],
                                ],
                                [
                                    'kind' => 'rule',
                                    'title' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'fr', 'text' => 'Règle des Pokémon-ex']],
                                    ],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => 'Lorsque votre Pokémon-ex est mis K.O., l\'adversaire récupère 2 cartes Récompense.',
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
                'references' => [['type' => 'source-variant', 'value' => 'jr7oetx1mqug9', 'namespace' => 'tcgdex']],
            ],
            'pokemon-international-obsidian-flames-fr-tcgdex-sv03-023' => [
                'number' => '023',
                'denominator' => '197',
                'rarity' => 'Commune',
                'name' => 'Pimito',
                'artist' => 'Shin Nagasawa',
                'card' => 'pokemon-obsidian-flames-023',
                'traits' => ['finish' => 'Non-Holo'],
                'source_identity' => [
                    'provider' => 'tcgdex',
                    'identifier' => 'tcgdex:sv03-023',
                    'language_code' => 'fr',
                    'release' => 'obsidian-flames',
                    'finish' => 'non_holo',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.tcgdex.net/v2/fr/cards/sv03-023',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/french/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/text/french/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://assets.tcgdex.net/fr/sv/sv03/023/high.webp',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_face'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/french/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'finish'],
                    ],
                ],
                'images' => ['front' => 'pokemon-international-obsidian-flames-fr-tcgdex-sv03-023-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Pimito']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'fr',
                                        'text' => 'Plus ce Pokémon s’expose au soleil, plus son corps produit de substance piquante, ce qui apporte un peu de piment à ses capacités.',
                                    ],
                                ],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Pokémon']]],
                            'regulation_mark' => ['status' => 'known', 'value' => 'G'],
                            'hp' => ['status' => 'known', 'value' => 50],
                            'stage' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Base']]],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Plante']]],
                            'weakness' => ['status' => 'known', 'value' => [['type' => 'Feu', 'value' => '×2']]],
                            'retreat' => ['status' => 'known', 'value' => 1],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'attack',
                                    'title' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'fr', 'text' => 'Attaque Imprudente']],
                                    ],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'fr', 'text' => 'Ce Pokémon s\'inflige aussi 10 dégâts.']],
                                    ],
                                    'cost' => [
                                        'status' => 'known',
                                        'value' => [['kind' => 'resource', 'symbol' => 'Incolore', 'quantity' => '1']],
                                    ],
                                    'value' => ['status' => 'known', 'value' => '30'],
                                ],
                            ],
                        ],
                    ],
                ],
                'references' => [['type' => 'source-variant', 'value' => 'endfynwn4n10gzq', 'namespace' => 'tcgdex']],
            ],
            'pokemon-international-obsidian-flames-fr-tcgdex-sv03-026' => [
                'number' => '026',
                'denominator' => '197',
                'rarity' => 'Commune',
                'name' => 'Salamèche',
                'artist' => 'DOM',
                'card' => 'pokemon-obsidian-flames-026',
                'traits' => ['finish' => 'Non-Holo'],
                'source_identity' => [
                    'provider' => 'tcgdex',
                    'identifier' => 'tcgdex:sv03-026',
                    'language_code' => 'fr',
                    'release' => 'obsidian-flames',
                    'finish' => 'non_holo',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.tcgdex.net/v2/fr/cards/sv03-026',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/french/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/text/french/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://assets.tcgdex.net/fr/sv/sv03/026/high.webp',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_face'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/french/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'finish'],
                    ],
                ],
                'images' => ['front' => 'pokemon-international-obsidian-flames-fr-tcgdex-sv03-026-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Salamèche']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'fr',
                                        'text' => 'Depuis sa naissance, une petite flamme brûle au bout de sa queue. Si cette flamme s’éteint, la vie de ce Pokémon s’éteindra elle aussi.',
                                    ],
                                ],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Pokémon']]],
                            'regulation_mark' => ['status' => 'known', 'value' => 'G'],
                            'hp' => ['status' => 'known', 'value' => 60],
                            'stage' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Base']]],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Feu']]],
                            'weakness' => ['status' => 'known', 'value' => [['type' => 'Eau', 'value' => '×2']]],
                            'retreat' => ['status' => 'known', 'value' => 1],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'attack',
                                    'title' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'fr', 'text' => 'Charge Énergétique']],
                                    ],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'fr', 'text' => 'Ce Pokémon s\'inflige aussi 10 dégâts.']],
                                    ],
                                    'cost' => [
                                        'status' => 'known',
                                        'value' => [['kind' => 'resource', 'symbol' => 'Feu', 'quantity' => '1']],
                                    ],
                                    'value' => ['status' => 'known', 'value' => '30'],
                                ],
                            ],
                        ],
                    ],
                ],
                'references' => [['type' => 'source-variant', 'value' => 'endfynwn4n10gzq', 'namespace' => 'tcgdex']],
            ],
            'pokemon-international-obsidian-flames-fr-tcgdex-sv03-036' => [
                'number' => '036',
                'denominator' => '197',
                'rarity' => 'Commune',
                'name' => 'Funécire',
                'artist' => 'Nagomi Nijo',
                'card' => 'pokemon-obsidian-flames-036',
                'traits' => ['finish' => 'Non-Holo'],
                'source_identity' => [
                    'provider' => 'tcgdex',
                    'identifier' => 'tcgdex:sv03-036',
                    'language_code' => 'fr',
                    'release' => 'obsidian-flames',
                    'finish' => 'non_holo',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.tcgdex.net/v2/fr/cards/sv03-036',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/french/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/text/french/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://assets.tcgdex.net/fr/sv/sv03/036/high.webp',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_face'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/french/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'finish'],
                    ],
                ],
                'images' => ['front' => 'pokemon-international-obsidian-flames-fr-tcgdex-sv03-036-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Funécire']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'fr',
                                        'text' => 'Plus les victimes dont il aspire l’énergie vitale sont jeunes, plus sa flamme grandit et luit lugubrement.',
                                    ],
                                ],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Pokémon']]],
                            'regulation_mark' => ['status' => 'known', 'value' => 'G'],
                            'hp' => ['status' => 'known', 'value' => 60],
                            'stage' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Base']]],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Feu']]],
                            'weakness' => ['status' => 'known', 'value' => [['type' => 'Eau', 'value' => '×2']]],
                            'retreat' => ['status' => 'known', 'value' => 1],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'attack',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Souffle-Feu']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => 'Lancez une pièce. Si c\'est face, cette attaque inflige 10 dégâts supplémentaires.',
                                            ],
                                        ],
                                    ],
                                    'cost' => [
                                        'status' => 'known',
                                        'value' => [['kind' => 'resource', 'symbol' => 'Feu', 'quantity' => '1']],
                                    ],
                                    'value' => ['status' => 'known', 'value' => '10+'],
                                ],
                            ],
                        ],
                    ],
                ],
                'references' => [['type' => 'source-variant', 'value' => 'endfynwn4n10gzq', 'namespace' => 'tcgdex']],
            ],
            'pokemon-international-obsidian-flames-fr-tcgdex-sv03-056' => [
                'number' => '056',
                'denominator' => '197',
                'rarity' => 'Commune',
                'name' => 'Grenousse',
                'artist' => 'Atsuya Uki',
                'card' => 'pokemon-obsidian-flames-056',
                'traits' => ['finish' => 'Non-Holo'],
                'source_identity' => [
                    'provider' => 'tcgdex',
                    'identifier' => 'tcgdex:sv03-056',
                    'language_code' => 'fr',
                    'release' => 'obsidian-flames',
                    'finish' => 'non_holo',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.tcgdex.net/v2/fr/cards/sv03-056',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/french/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/text/french/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://assets.tcgdex.net/fr/sv/sv03/056/high.webp',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_face'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/french/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'finish'],
                    ],
                ],
                'images' => ['front' => 'pokemon-international-obsidian-flames-fr-tcgdex-sv03-056-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Grenousse']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'fr',
                                        'text' => 'Il protège son corps en l’entourant d’une mousse délicate. Malgré son apparence insouciante, ce Pokémon est en fait constamment à l’affût.',
                                    ],
                                ],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Pokémon']]],
                            'regulation_mark' => ['status' => 'known', 'value' => 'G'],
                            'hp' => ['status' => 'known', 'value' => 70],
                            'stage' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Base']]],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Eau']]],
                            'weakness' => ['status' => 'known', 'value' => [['type' => 'Électrique', 'value' => '×2']]],
                            'retreat' => ['status' => 'known', 'value' => 1],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'attack',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Bond d\'Essai']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => 'Lancez une pièce. Si c\'est pile, cette attaque ne fait rien.',
                                            ],
                                        ],
                                    ],
                                    'cost' => [
                                        'status' => 'known',
                                        'value' => [['kind' => 'resource', 'symbol' => 'Eau', 'quantity' => '1']],
                                    ],
                                    'value' => ['status' => 'known', 'value' => '30'],
                                ],
                            ],
                        ],
                    ],
                ],
                'references' => [['type' => 'source-variant', 'value' => 'endfynwn4n10gzq', 'namespace' => 'tcgdex']],
            ],
            'pokemon-international-obsidian-flames-fr-tcgdex-sv03-067' => [
                'number' => '067',
                'denominator' => '197',
                'rarity' => 'Commune',
                'name' => 'Anchwatt',
                'artist' => 'Kagemaru Himeno',
                'card' => 'pokemon-obsidian-flames-067',
                'traits' => ['finish' => 'Non-Holo'],
                'source_identity' => [
                    'provider' => 'tcgdex',
                    'identifier' => 'tcgdex:sv03-067',
                    'language_code' => 'fr',
                    'release' => 'obsidian-flames',
                    'finish' => 'non_holo',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.tcgdex.net/v2/fr/cards/sv03-067',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/french/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/text/french/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://assets.tcgdex.net/fr/sv/sv03/067/high.webp',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_face'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/french/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'finish'],
                    ],
                ],
                'images' => ['front' => 'pokemon-international-obsidian-flames-fr-tcgdex-sv03-067-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Anchwatt']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'fr',
                                        'text' => 'Tout seuls, ils ne dégagent pas beaucoup d’électricité, mais un banc d’Anchwatt produit la même puissance qu’un éclair.',
                                    ],
                                ],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Pokémon']]],
                            'regulation_mark' => ['status' => 'known', 'value' => 'G'],
                            'hp' => ['status' => 'known', 'value' => 40],
                            'stage' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Base']]],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Électrique']]],
                            'weakness' => ['status' => 'known', 'value' => [['type' => 'Combat', 'value' => '×2']]],
                            'retreat' => ['status' => 'known', 'value' => 1],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'attack',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Choc Statique']]],
                                    'text' => ['status' => 'absent'],
                                    'cost' => [
                                        'status' => 'known',
                                        'value' => [['kind' => 'resource', 'symbol' => 'Électrique', 'quantity' => '1']],
                                    ],
                                    'value' => ['status' => 'known', 'value' => '10'],
                                ],
                                [
                                    'kind' => 'attack',
                                    'title' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'fr', 'text' => 'Foudre Minuscule']],
                                    ],
                                    'text' => ['status' => 'absent'],
                                    'cost' => [
                                        'status' => 'known',
                                        'value' => [
                                            ['kind' => 'resource', 'symbol' => 'Électrique', 'quantity' => '1'],
                                            ['kind' => 'resource', 'symbol' => 'Incolore', 'quantity' => '1'],
                                        ],
                                    ],
                                    'value' => ['status' => 'known', 'value' => '30'],
                                ],
                            ],
                        ],
                    ],
                ],
                'references' => [['type' => 'source-variant', 'value' => 'endfynwn4n10gzq', 'namespace' => 'tcgdex']],
            ],
            'pokemon-international-obsidian-flames-fr-tcgdex-sv03-080' => [
                'number' => '080',
                'denominator' => '197',
                'rarity' => 'Commune',
                'name' => 'Mélo',
                'artist' => 'kurumitsu',
                'card' => 'pokemon-obsidian-flames-080',
                'group' => 'pokemon-obf-cleffa',
                'traits' => ['finish' => 'Non-Holo'],
                'source_identity' => [
                    'provider' => 'tcgdex',
                    'identifier' => 'tcgdex:sv03-080',
                    'language_code' => 'fr',
                    'release' => 'obsidian-flames',
                    'finish' => 'non_holo',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.tcgdex.net/v2/fr/cards/sv03-080',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/french/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/text/french/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://assets.tcgdex.net/fr/sv/sv03/080/high.webp',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_face'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/french/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'finish'],
                    ],
                ],
                'images' => ['front' => 'pokemon-international-obsidian-flames-fr-tcgdex-sv03-080-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Mélo']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'fr',
                                        'text' => 'Il ressemble un peu à une étoile. On suppose qu’il est venu sur terre accroché à une météorite.',
                                    ],
                                ],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Pokémon']]],
                            'regulation_mark' => ['status' => 'known', 'value' => 'G'],
                            'hp' => ['status' => 'known', 'value' => 30],
                            'stage' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Base']]],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Psy']]],
                            'weakness' => ['status' => 'known', 'value' => [['type' => 'Métal', 'value' => '×2']]],
                            'retreat' => ['status' => 'known', 'value' => 0],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'attack',
                                    'title' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'fr', 'text' => 'Pioche Happante']],
                                    ],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            ['language_code' => 'fr', 'text' => 'Piochez des cartes jusqu\'à en avoir 7 en main.'],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
                'references' => [['type' => 'source-variant', 'value' => 'endfynwn4n10gzq', 'namespace' => 'tcgdex']],
            ],
            'pokemon-international-obsidian-flames-fr-tcgdex-sv03-086' => [
                'number' => '086',
                'denominator' => '197',
                'rarity' => 'Peu Commune',
                'name' => 'Mentali',
                'artist' => 'Cona Nitanda',
                'card' => 'pokemon-obsidian-flames-086',
                'traits' => ['finish' => 'Non-Holo'],
                'source_identity' => [
                    'provider' => 'tcgdex',
                    'identifier' => 'tcgdex:sv03-086',
                    'language_code' => 'fr',
                    'release' => 'obsidian-flames',
                    'finish' => 'non_holo',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.tcgdex.net/v2/fr/cards/sv03-086',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/french/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/text/french/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://assets.tcgdex.net/fr/sv/sv03/086/high.webp',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_face'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/french/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'finish'],
                    ],
                ],
                'images' => ['front' => 'pokemon-international-obsidian-flames-fr-tcgdex-sv03-086-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Mentali']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'fr',
                                        'text' => 'Quand il prédit la prochaine attaque de son adversaire, l’extrémité fourchue de sa queue frémit.',
                                    ],
                                ],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Pokémon']]],
                            'resistance' => ['status' => 'known', 'value' => [['type' => 'Combat', 'value' => '-30']]],
                            'regulation_mark' => ['status' => 'known', 'value' => 'G'],
                            'stage' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Niveau 1']]],
                            'evolves_from' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Évoli']]],
                            'weakness' => ['status' => 'known', 'value' => [['type' => 'Obscurité', 'value' => '×2']]],
                            'hp' => ['status' => 'known', 'value' => 110],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Psy']]],
                            'retreat' => ['status' => 'known', 'value' => 1],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'attack',
                                    'title' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'fr', 'text' => 'Assaut Psychique']],
                                    ],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => 'Cette attaque inflige 10 dégâts supplémentaires pour chaque marqueur de dégâts sur le Pokémon Actif de votre adversaire.',
                                            ],
                                        ],
                                    ],
                                    'cost' => [
                                        'status' => 'known',
                                        'value' => [['kind' => 'resource', 'symbol' => 'Psy', 'quantity' => '1']],
                                    ],
                                    'value' => ['status' => 'known', 'value' => '30+'],
                                ],
                                [
                                    'kind' => 'attack',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Choc Mental']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => 'Lancez une pièce. Si c\'est face, le Pokémon Actif de votre adversaire est maintenant Paralysé.',
                                            ],
                                        ],
                                    ],
                                    'cost' => [
                                        'status' => 'known',
                                        'value' => [
                                            ['kind' => 'resource', 'symbol' => 'Psy', 'quantity' => '1'],
                                            ['kind' => 'resource', 'symbol' => 'Incolore', 'quantity' => '1'],
                                        ],
                                    ],
                                    'value' => ['status' => 'known', 'value' => '60'],
                                ],
                            ],
                        ],
                    ],
                ],
                'references' => [['type' => 'source-variant', 'value' => 'endfynwn4n10gzq', 'namespace' => 'tcgdex']],
            ],
            'pokemon-international-obsidian-flames-fr-tcgdex-sv03-142' => [
                'number' => '142',
                'denominator' => '197',
                'rarity' => 'Peu Commune',
                'name' => 'Airmure',
                'artist' => 'Takeshi Nakamura',
                'card' => 'pokemon-obsidian-flames-142',
                'traits' => ['finish' => 'Non-Holo'],
                'source_identity' => [
                    'provider' => 'tcgdex',
                    'identifier' => 'tcgdex:sv03-142',
                    'language_code' => 'fr',
                    'release' => 'obsidian-flames',
                    'finish' => 'non_holo',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.tcgdex.net/v2/fr/cards/sv03-142',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/french/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/text/french/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://assets.tcgdex.net/fr/sv/sv03/142/high.webp',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_face'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/french/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'finish'],
                    ],
                ],
                'images' => ['front' => 'pokemon-international-obsidian-flames-fr-tcgdex-sv03-142-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Airmure']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'fr',
                                        'text' => 'Ce Pokémon orne souvent les blasons, car les plumes qu’il perd sont utilisées pour forger des épées.',
                                    ],
                                ],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Pokémon']]],
                            'resistance' => ['status' => 'known', 'value' => [['type' => 'Combat', 'value' => '-30']]],
                            'regulation_mark' => ['status' => 'known', 'value' => 'G'],
                            'stage' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Base']]],
                            'weakness' => ['status' => 'known', 'value' => [['type' => 'Électrique', 'value' => '×2']]],
                            'hp' => ['status' => 'known', 'value' => 120],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Métal']]],
                            'retreat' => ['status' => 'known', 'value' => 1],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'attack',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Picpic']]],
                                    'text' => ['status' => 'absent'],
                                    'cost' => [
                                        'status' => 'known',
                                        'value' => [['kind' => 'resource', 'symbol' => 'Incolore', 'quantity' => '1']],
                                    ],
                                    'value' => ['status' => 'known', 'value' => '20'],
                                ],
                                [
                                    'kind' => 'attack',
                                    'title' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'fr', 'text' => 'Acier Déchirant']],
                                    ],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => 'Pendant votre prochain tour, ce Pokémon ne peut pas utiliser Acier Déchirant.',
                                            ],
                                        ],
                                    ],
                                    'cost' => [
                                        'status' => 'known',
                                        'value' => [
                                            ['kind' => 'resource', 'symbol' => 'Métal', 'quantity' => '1'],
                                            ['kind' => 'resource', 'symbol' => 'Métal', 'quantity' => '1'],
                                            ['kind' => 'resource', 'symbol' => 'Incolore', 'quantity' => '1'],
                                        ],
                                    ],
                                    'value' => ['status' => 'known', 'value' => '120'],
                                ],
                            ],
                        ],
                    ],
                ],
                'references' => [['type' => 'source-variant', 'value' => 'endfynwn4n10gzq', 'namespace' => 'tcgdex']],
            ],
            'pokemon-international-obsidian-flames-fr-tcgdex-sv03-186' => [
                'number' => '186',
                'denominator' => '197',
                'rarity' => 'Peu Commune',
                'name' => 'Pepper',
                'artist' => 'GIDORA',
                'card' => 'pokemon-obsidian-flames-186',
                'traits' => ['finish' => 'Non-Holo'],
                'source_identity' => [
                    'provider' => 'tcgdex',
                    'identifier' => 'tcgdex:sv03-186',
                    'language_code' => 'fr',
                    'release' => 'obsidian-flames',
                    'finish' => 'non_holo',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.tcgdex.net/v2/fr/cards/sv03-186',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/french/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/text/french/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://assets.tcgdex.net/fr/sv/sv03/186/high.webp',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_face'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/french/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'finish'],
                    ],
                ],
                'images' => ['front' => 'pokemon-international-obsidian-flames-fr-tcgdex-sv03-186-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Pepper']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'retreat' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Dresseur']]],
                            'regulation_mark' => ['status' => 'known', 'value' => 'G'],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'effect',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => 'Cherchez dans votre deck une carte Objet et une carte Outil Pokémon, montrez-les, puis ajoutez-les à votre main. Mélangez ensuite votre deck.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'rule',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => 'Vous ne pouvez jouer qu\'une seule carte Supporter pendant votre tour.',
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
                'references' => [['type' => 'source-variant', 'value' => 'endfynwn4n10gzq', 'namespace' => 'tcgdex']],
            ],
            'pokemon-international-obsidian-flames-fr-tcgdex-sv03-202' => [
                'number' => '202',
                'denominator' => '197',
                'rarity' => 'Illustration rare',
                'name' => 'Mélo',
                'artist' => 'HYOGONOSUKE',
                'card' => 'pokemon-obsidian-flames-080',
                'group' => 'pokemon-obf-cleffa',
                'traits' => ['finish' => 'Illustration Rare Holo'],
                'source_identity' => [
                    'provider' => 'tcgdex',
                    'identifier' => 'tcgdex:sv03-202',
                    'language_code' => 'fr',
                    'release' => 'obsidian-flames',
                    'illustration' => 'illustration-rare',
                    'finish' => 'illustration-rare-holo',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.tcgdex.net/v2/fr/cards/sv03-202',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/french/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/text/french/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://assets.tcgdex.net/fr/sv/sv03/202/high.webp',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_face'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/french/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'finish'],
                    ],
                ],
                'images' => ['front' => 'pokemon-international-obsidian-flames-fr-tcgdex-sv03-202-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Mélo']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'fr',
                                        'text' => 'Il ressemble un peu à une étoile. On suppose qu’il est venu sur terre accroché à une météorite.',
                                    ],
                                ],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Pokémon']]],
                            'regulation_mark' => ['status' => 'known', 'value' => 'G'],
                            'hp' => ['status' => 'known', 'value' => 30],
                            'stage' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Base']]],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Psy']]],
                            'weakness' => ['status' => 'known', 'value' => [['type' => 'Métal', 'value' => '×2']]],
                            'retreat' => ['status' => 'known', 'value' => 0],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'attack',
                                    'title' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'fr', 'text' => 'Pioche Happante']],
                                    ],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            ['language_code' => 'fr', 'text' => 'Piochez des cartes jusqu\'à en avoir 7 en main.'],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
                'references' => [['type' => 'source-variant', 'value' => 'jr7oetx1mqug9', 'namespace' => 'tcgdex']],
            ],
            'pokemon-international-obsidian-flames-fr-tcgdex-sv03-223' => [
                'number' => '223',
                'denominator' => '197',
                'rarity' => 'Illustration spéciale rare',
                'name' => 'Dracaufeu-ex',
                'artist' => 'AKIRA EGAWA',
                'card' => 'pokemon-obsidian-flames-223',
                'traits' => ['finish' => 'Holo'],
                'source_identity' => [
                    'provider' => 'tcgdex',
                    'identifier' => 'tcgdex:sv03-223',
                    'language_code' => 'fr',
                    'release' => 'obsidian-flames',
                    'finish' => 'holo',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.tcgdex.net/v2/fr/cards/sv03-223',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/french/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/text/french/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://assets.tcgdex.net/fr/sv/sv03/223/high.webp',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_face'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/french/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'finish'],
                    ],
                ],
                'images' => ['front' => 'pokemon-international-obsidian-flames-fr-tcgdex-sv03-223-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Dracaufeu-ex']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Pokémon']]],
                            'regulation_mark' => ['status' => 'known', 'value' => 'G'],
                            'stage' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Niveau 2']]],
                            'evolves_from' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Reptincel']]],
                            'weakness' => ['status' => 'known', 'value' => [['type' => 'Plante', 'value' => '×2']]],
                            'hp' => ['status' => 'known', 'value' => 330],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Obscurité']]],
                            'retreat' => ['status' => 'known', 'value' => 2],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'fr', 'text' => 'Règne Infernal']],
                                    ],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => 'Lorsque vous jouez ce Pokémon de votre main pour faire évoluer l\'un de vos Pokémon pendant votre tour, vous pouvez chercher dans votre deck jusqu\'à 3 cartes Énergie {R} de base et les attacher à vos Pokémon comme il vous plaît. Mélangez ensuite votre deck.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'attack',
                                    'title' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'fr', 'text' => 'Obscurité Brûlante']],
                                    ],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => 'Cette attaque inflige 30 dégâts supplémentaires pour chaque carte Récompense que votre adversaire a récupérée.',
                                            ],
                                        ],
                                    ],
                                    'cost' => [
                                        'status' => 'known',
                                        'value' => [
                                            ['kind' => 'resource', 'symbol' => 'Feu', 'quantity' => '1'],
                                            ['kind' => 'resource', 'symbol' => 'Feu', 'quantity' => '1'],
                                        ],
                                    ],
                                    'value' => ['status' => 'known', 'value' => '180+'],
                                ],
                                [
                                    'kind' => 'effect',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => 'Tant que ce Pokémon est sur votre Banc, évitez tous les dégâts infligés à ce Pokémon par des attaques (les vôtres et celles de votre adversaire).',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'rule',
                                    'title' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'fr', 'text' => 'Règle des Pokémon-ex']],
                                    ],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => 'Lorsque votre Pokémon-ex est mis K.O., l\'adversaire récupère 2 cartes Récompense.',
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
                'references' => [['type' => 'source-variant', 'value' => 'jr7oetx1mqug9', 'namespace' => 'tcgdex']],
            ],
        ],
    ],
    [
        'parent' => ['pokemon', 'international', 'obsidian-flames', 'en'],
        'definitions' => [
            'pokemon-obsidian-flames-001' => $sharedDefinitions['pokemon-obsidian-flames-001'],
            'pokemon-obsidian-flames-003' => $sharedDefinitions['pokemon-obsidian-flames-003'],
            'pokemon-obsidian-flames-005' => $sharedDefinitions['pokemon-obsidian-flames-005'],
            'pokemon-obsidian-flames-007' => $sharedDefinitions['pokemon-obsidian-flames-007'],
            'pokemon-obsidian-flames-009' => $sharedDefinitions['pokemon-obsidian-flames-009'],
            'pokemon-obsidian-flames-012' => $sharedDefinitions['pokemon-obsidian-flames-012'],
            'pokemon-obsidian-flames-015' => $sharedDefinitions['pokemon-obsidian-flames-015'],
            'pokemon-obsidian-flames-023' => $sharedDefinitions['pokemon-obsidian-flames-023'],
            'pokemon-obsidian-flames-026' => $sharedDefinitions['pokemon-obsidian-flames-026'],
            'pokemon-obsidian-flames-036' => $sharedDefinitions['pokemon-obsidian-flames-036'],
            'pokemon-obsidian-flames-056' => $sharedDefinitions['pokemon-obsidian-flames-056'],
            'pokemon-obsidian-flames-067' => $sharedDefinitions['pokemon-obsidian-flames-067'],
            'pokemon-obsidian-flames-080' => $sharedDefinitions['pokemon-obsidian-flames-080'],
            'pokemon-obsidian-flames-086' => $sharedDefinitions['pokemon-obsidian-flames-086'],
            'pokemon-obsidian-flames-142' => $sharedDefinitions['pokemon-obsidian-flames-142'],
            'pokemon-obsidian-flames-186' => $sharedDefinitions['pokemon-obsidian-flames-186'],
            'pokemon-obsidian-flames-223' => $sharedDefinitions['pokemon-obsidian-flames-223'],
        ],
        'printings' => [
            'pokemon-international-obsidian-flames-en-tcgdex-sv03-001' => [
                'number' => '001',
                'denominator' => '197',
                'rarity' => 'Common',
                'name' => 'Oddish',
                'artist' => 'Midori Harada',
                'card' => 'pokemon-obsidian-flames-001',
                'traits' => ['finish' => 'Non-Holo'],
                'source_identity' => [
                    'provider' => 'tcgdex',
                    'identifier' => 'tcgdex:sv03-001',
                    'language_code' => 'en',
                    'release' => 'obsidian-flames',
                    'finish' => 'non_holo',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.tcgdex.net/v2/en/cards/sv03-001',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/english/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/text/english/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://assets.tcgdex.net/en/sv/sv03/001/high.webp',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_face'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/english/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'finish'],
                    ],
                ],
                'images' => ['front' => 'pokemon-international-obsidian-flames-en-tcgdex-sv03-001-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Oddish']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'en',
                                        'text' => 'During the day, it stays in the cold underground to avoid the sun. It grows by bathing in moonlight.',
                                    ],
                                ],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Pokemon']]],
                            'regulation_mark' => ['status' => 'known', 'value' => 'G'],
                            'hp' => ['status' => 'known', 'value' => 50],
                            'stage' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Basic']]],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Grass']]],
                            'weakness' => ['status' => 'known', 'value' => [['type' => 'Fire', 'value' => '×2']]],
                            'retreat' => ['status' => 'known', 'value' => 1],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'attack',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Feelin\' Fine']]],
                                    'text' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Draw a card.']]],
                                    'cost' => [
                                        'status' => 'known',
                                        'value' => [['kind' => 'resource', 'symbol' => 'Colorless', 'quantity' => '1']],
                                    ],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'attack',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Stampede']]],
                                    'text' => ['status' => 'absent'],
                                    'cost' => [
                                        'status' => 'known',
                                        'value' => [['kind' => 'resource', 'symbol' => 'Grass', 'quantity' => '1']],
                                    ],
                                    'value' => ['status' => 'known', 'value' => '10'],
                                ],
                            ],
                        ],
                    ],
                ],
                'references' => [['type' => 'source-variant', 'value' => 'endfynwn4n10gzq', 'namespace' => 'tcgdex']],
            ],
            'pokemon-international-obsidian-flames-en-tcgdex-sv03-003' => [
                'number' => '003',
                'denominator' => '197',
                'rarity' => 'Uncommon',
                'name' => 'Bellossom',
                'artist' => 'sui',
                'card' => 'pokemon-obsidian-flames-003',
                'traits' => ['finish' => 'Non-Holo'],
                'source_identity' => [
                    'provider' => 'tcgdex',
                    'identifier' => 'tcgdex:sv03-003',
                    'language_code' => 'en',
                    'release' => 'obsidian-flames',
                    'finish' => 'non_holo',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.tcgdex.net/v2/en/cards/sv03-003',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/english/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/text/english/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://assets.tcgdex.net/en/sv/sv03/003/high.webp',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_face'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/english/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'finish'],
                    ],
                ],
                'images' => ['front' => 'pokemon-international-obsidian-flames-en-tcgdex-sv03-003-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Bellossom']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'en',
                                        'text' => 'Bellossom gather at times and appear to dance. They say that the dance is a ritual to summon the sun.',
                                    ],
                                ],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Pokemon']]],
                            'regulation_mark' => ['status' => 'known', 'value' => 'G'],
                            'stage' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Stage2']]],
                            'evolves_from' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Gloom']]],
                            'weakness' => ['status' => 'known', 'value' => [['type' => 'Fire', 'value' => '×2']]],
                            'hp' => ['status' => 'known', 'value' => 130],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Grass']]],
                            'retreat' => ['status' => 'known', 'value' => 1],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'attack',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Sleep Powder']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            ['language_code' => 'en', 'text' => 'Your opponent\'s Active Pokémon is now Asleep.'],
                                        ],
                                    ],
                                    'cost' => [
                                        'status' => 'known',
                                        'value' => [['kind' => 'resource', 'symbol' => 'Colorless', 'quantity' => '1']],
                                    ],
                                    'value' => ['status' => 'known', 'value' => '30'],
                                ],
                                [
                                    'kind' => 'attack',
                                    'title' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'en', 'text' => 'Powerful Dance']],
                                    ],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => 'Flip a coin for each Energy attached to this Pokémon. This attack does 90 damage for each heads.',
                                            ],
                                        ],
                                    ],
                                    'cost' => [
                                        'status' => 'known',
                                        'value' => [['kind' => 'resource', 'symbol' => 'Grass', 'quantity' => '1']],
                                    ],
                                    'value' => ['status' => 'known', 'value' => '90×'],
                                ],
                            ],
                        ],
                    ],
                ],
                'references' => [['type' => 'source-variant', 'value' => 'endfynwn4n10gzq', 'namespace' => 'tcgdex']],
            ],
            'pokemon-international-obsidian-flames-en-tcgdex-sv03-005' => [
                'number' => '005',
                'denominator' => '197',
                'rarity' => 'Common',
                'name' => 'Shuckle',
                'artist' => 'Kurata So',
                'card' => 'pokemon-obsidian-flames-005',
                'traits' => ['finish' => 'Non-Holo'],
                'source_identity' => [
                    'provider' => 'tcgdex',
                    'identifier' => 'tcgdex:sv03-005',
                    'language_code' => 'en',
                    'release' => 'obsidian-flames',
                    'finish' => 'non_holo',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.tcgdex.net/v2/en/cards/sv03-005',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/english/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/text/english/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://assets.tcgdex.net/en/sv/sv03/005/high.webp',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_face'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/english/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'finish'],
                    ],
                ],
                'images' => ['front' => 'pokemon-international-obsidian-flames-en-tcgdex-sv03-005-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Shuckle']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'en',
                                        'text' => 'The berries stored in its vaselike shell eventually become a thick, pulpy juice.',
                                    ],
                                ],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Pokemon']]],
                            'regulation_mark' => ['status' => 'known', 'value' => 'G'],
                            'hp' => ['status' => 'known', 'value' => 80],
                            'stage' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Basic']]],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Grass']]],
                            'weakness' => ['status' => 'known', 'value' => [['type' => 'Fire', 'value' => '×2']]],
                            'retreat' => ['status' => 'known', 'value' => 1],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'attack',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Berry Scent']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => 'Search your deck for a Basic Pokémon and put it onto your Bench. Then, shuffle your deck.',
                                            ],
                                        ],
                                    ],
                                    'cost' => [
                                        'status' => 'known',
                                        'value' => [['kind' => 'resource', 'symbol' => 'Colorless', 'quantity' => '1']],
                                    ],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'attack',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Guard Press']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => 'During your opponent\'s next turn, this Pokémon takes 30 less damage from attacks (after applying Weakness and Resistance).',
                                            ],
                                        ],
                                    ],
                                    'cost' => [
                                        'status' => 'known',
                                        'value' => [
                                            ['kind' => 'resource', 'symbol' => 'Colorless', 'quantity' => '1'],
                                            ['kind' => 'resource', 'symbol' => 'Colorless', 'quantity' => '1'],
                                        ],
                                    ],
                                    'value' => ['status' => 'known', 'value' => '30'],
                                ],
                            ],
                        ],
                    ],
                ],
                'references' => [['type' => 'source-variant', 'value' => 'endfynwn4n10gzq', 'namespace' => 'tcgdex']],
            ],
            'pokemon-international-obsidian-flames-en-tcgdex-sv03-007' => [
                'number' => '007',
                'denominator' => '197',
                'rarity' => 'Uncommon',
                'name' => 'Masquerain',
                'artist' => 'Haru Akasaka',
                'card' => 'pokemon-obsidian-flames-007',
                'traits' => ['finish' => 'Non-Holo'],
                'source_identity' => [
                    'provider' => 'tcgdex',
                    'identifier' => 'tcgdex:sv03-007',
                    'language_code' => 'en',
                    'release' => 'obsidian-flames',
                    'finish' => 'non_holo',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.tcgdex.net/v2/en/cards/sv03-007',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/english/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/text/english/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://assets.tcgdex.net/en/sv/sv03/007/high.webp',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_face'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/english/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'finish'],
                    ],
                ],
                'images' => ['front' => 'pokemon-international-obsidian-flames-en-tcgdex-sv03-007-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Masquerain']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'en',
                                        'text' => 'It flaps its four wings to hover and fly freely in any direction—to and fro and sideways.',
                                    ],
                                ],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Pokemon']]],
                            'regulation_mark' => ['status' => 'known', 'value' => 'G'],
                            'stage' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Stage1']]],
                            'evolves_from' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Surskit']]],
                            'weakness' => ['status' => 'known', 'value' => [['type' => 'Fire', 'value' => '×2']]],
                            'hp' => ['status' => 'known', 'value' => 100],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Grass']]],
                            'retreat' => ['status' => 'known', 'value' => 1],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'attack',
                                    'title' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'en', 'text' => 'Panic-Prompting Pattern']],
                                    ],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => 'Flip a coin until you get tails. For each heads, discard a random card from your opponent\'s hand.',
                                            ],
                                        ],
                                    ],
                                    'cost' => [
                                        'status' => 'known',
                                        'value' => [['kind' => 'resource', 'symbol' => 'Colorless', 'quantity' => '1']],
                                    ],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'attack',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Bug Buzz']]],
                                    'text' => ['status' => 'absent'],
                                    'cost' => [
                                        'status' => 'known',
                                        'value' => [
                                            ['kind' => 'resource', 'symbol' => 'Grass', 'quantity' => '1'],
                                            ['kind' => 'resource', 'symbol' => 'Colorless', 'quantity' => '1'],
                                        ],
                                    ],
                                    'value' => ['status' => 'known', 'value' => '70'],
                                ],
                            ],
                        ],
                    ],
                ],
                'references' => [['type' => 'source-variant', 'value' => 'endfynwn4n10gzq', 'namespace' => 'tcgdex']],
            ],
            'pokemon-international-obsidian-flames-en-tcgdex-sv03-009' => [
                'number' => '009',
                'denominator' => '197',
                'rarity' => 'Common',
                'name' => 'Foongus',
                'artist' => 'You Iribi',
                'card' => 'pokemon-obsidian-flames-009',
                'traits' => ['finish' => 'Non-Holo'],
                'source_identity' => [
                    'provider' => 'tcgdex',
                    'identifier' => 'tcgdex:sv03-009',
                    'language_code' => 'en',
                    'release' => 'obsidian-flames',
                    'finish' => 'non_holo',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.tcgdex.net/v2/en/cards/sv03-009',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/english/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/text/english/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://assets.tcgdex.net/en/sv/sv03/009/high.webp',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_face'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/english/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'finish'],
                    ],
                ],
                'images' => ['front' => 'pokemon-international-obsidian-flames-en-tcgdex-sv03-009-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Foongus']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'en',
                                        'text' => 'There is a theory that the developer of the modern-day Poké Ball really liked Foongus, but this has not been confirmed.',
                                    ],
                                ],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Pokemon']]],
                            'regulation_mark' => ['status' => 'known', 'value' => 'G'],
                            'hp' => ['status' => 'known', 'value' => 50],
                            'stage' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Basic']]],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Grass']]],
                            'weakness' => ['status' => 'known', 'value' => [['type' => 'Fire', 'value' => '×2']]],
                            'retreat' => ['status' => 'known', 'value' => 1],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'attack',
                                    'title' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'en', 'text' => 'Enticing Pattern']],
                                    ],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => 'Search your deck for a Basic {G} Pokémon and put it onto your Bench. Then, shuffle your deck.',
                                            ],
                                        ],
                                    ],
                                    'cost' => [
                                        'status' => 'known',
                                        'value' => [['kind' => 'resource', 'symbol' => 'Grass', 'quantity' => '1']],
                                    ],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'attack',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Beat']]],
                                    'text' => ['status' => 'absent'],
                                    'cost' => [
                                        'status' => 'known',
                                        'value' => [
                                            ['kind' => 'resource', 'symbol' => 'Grass', 'quantity' => '1'],
                                            ['kind' => 'resource', 'symbol' => 'Colorless', 'quantity' => '1'],
                                        ],
                                    ],
                                    'value' => ['status' => 'known', 'value' => '20'],
                                ],
                            ],
                        ],
                    ],
                ],
                'references' => [['type' => 'source-variant', 'value' => 'endfynwn4n10gzq', 'namespace' => 'tcgdex']],
            ],
            'pokemon-international-obsidian-flames-en-tcgdex-sv03-012' => [
                'number' => '012',
                'denominator' => '197',
                'rarity' => 'Uncommon',
                'name' => 'Trevenant',
                'artist' => 'Anesaki Dynamic',
                'card' => 'pokemon-obsidian-flames-012',
                'traits' => ['finish' => 'Non-Holo'],
                'source_identity' => [
                    'provider' => 'tcgdex',
                    'identifier' => 'tcgdex:sv03-012',
                    'language_code' => 'en',
                    'release' => 'obsidian-flames',
                    'finish' => 'non_holo',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.tcgdex.net/v2/en/cards/sv03-012',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/english/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/text/english/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://assets.tcgdex.net/en/sv/sv03/012/high.webp',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_face'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/english/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'finish'],
                    ],
                ],
                'images' => ['front' => 'pokemon-international-obsidian-flames-en-tcgdex-sv03-012-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Trevenant']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'en',
                                        'text' => 'Small roots that extend from the tips of this Pokémon\'s feet can tie into the trees of the forest and give Trevenant control over them.',
                                    ],
                                ],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Pokemon']]],
                            'regulation_mark' => ['status' => 'known', 'value' => 'G'],
                            'stage' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Stage1']]],
                            'evolves_from' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Phantump']]],
                            'weakness' => ['status' => 'known', 'value' => [['type' => 'Fire', 'value' => '×2']]],
                            'hp' => ['status' => 'known', 'value' => 140],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Grass']]],
                            'retreat' => ['status' => 'known', 'value' => 3],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Forest Miasma']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => 'During Pokémon Checkup, if this Pokémon is in the Active Spot, put 1 damage counter on your opponent\'s Active Pokémon.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'attack',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Lock Up']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => 'During your opponent\'s next turn, the Defending Pokémon can\'t retreat.',
                                            ],
                                        ],
                                    ],
                                    'cost' => [
                                        'status' => 'known',
                                        'value' => [
                                            ['kind' => 'resource', 'symbol' => 'Colorless', 'quantity' => '1'],
                                            ['kind' => 'resource', 'symbol' => 'Colorless', 'quantity' => '1'],
                                            ['kind' => 'resource', 'symbol' => 'Colorless', 'quantity' => '1'],
                                        ],
                                    ],
                                    'value' => ['status' => 'known', 'value' => '100'],
                                ],
                            ],
                        ],
                    ],
                ],
                'references' => [['type' => 'source-variant', 'value' => 'endfynwn4n10gzq', 'namespace' => 'tcgdex']],
            ],
            'pokemon-international-obsidian-flames-en-tcgdex-sv03-015' => [
                'number' => '015',
                'denominator' => '197',
                'rarity' => 'Double rare',
                'name' => 'Decidueye ex',
                'artist' => 'PLANETA Mochizuki',
                'card' => 'pokemon-obsidian-flames-015',
                'traits' => ['finish' => 'Holo'],
                'source_identity' => [
                    'provider' => 'tcgdex',
                    'identifier' => 'tcgdex:sv03-015',
                    'language_code' => 'en',
                    'release' => 'obsidian-flames',
                    'finish' => 'holo',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.tcgdex.net/v2/en/cards/sv03-015',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/english/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/text/english/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://assets.tcgdex.net/en/sv/sv03/015/high.webp',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_face'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/english/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'finish'],
                    ],
                ],
                'images' => ['front' => 'pokemon-international-obsidian-flames-en-tcgdex-sv03-015-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Decidueye ex']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Pokemon']]],
                            'regulation_mark' => ['status' => 'known', 'value' => 'G'],
                            'stage' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Stage2']]],
                            'evolves_from' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Dartrix']]],
                            'weakness' => ['status' => 'known', 'value' => [['type' => 'Fire', 'value' => '×2']]],
                            'hp' => ['status' => 'known', 'value' => 320],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Grass']]],
                            'retreat' => ['status' => 'known', 'value' => 2],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Total Freedom']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => 'Once during your turn, you may use this Ability. If this Pokémon is on the Bench, switch it with your Active Pokémon. Or, if this Pokémon is in the Active Spot, switch it with 1 of your Benched Pokémon.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'attack',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Hunting Arrow']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => 'This attack also does 30 damage to 1 of your opponent\'s Benched Pokémon. (Don\'t apply Weakness and Resistance for Benched Pokémon.)',
                                            ],
                                        ],
                                    ],
                                    'cost' => [
                                        'status' => 'known',
                                        'value' => [
                                            ['kind' => 'resource', 'symbol' => 'Grass', 'quantity' => '1'],
                                            ['kind' => 'resource', 'symbol' => 'Colorless', 'quantity' => '1'],
                                        ],
                                    ],
                                    'value' => ['status' => 'known', 'value' => '130'],
                                ],
                                [
                                    'kind' => 'rule',
                                    'title' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'en', 'text' => 'Pokémon ex rule']],
                                    ],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => 'When your Pokémon ex is Knocked Out, your opponent takes 2 Prize cards.',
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
                'references' => [['type' => 'source-variant', 'value' => 'jr7oetx1mqug9', 'namespace' => 'tcgdex']],
            ],
            'pokemon-international-obsidian-flames-en-tcgdex-sv03-023' => [
                'number' => '023',
                'denominator' => '197',
                'rarity' => 'Common',
                'name' => 'Capsakid',
                'artist' => 'Shin Nagasawa',
                'card' => 'pokemon-obsidian-flames-023',
                'traits' => ['finish' => 'Non-Holo'],
                'source_identity' => [
                    'provider' => 'tcgdex',
                    'identifier' => 'tcgdex:sv03-023',
                    'language_code' => 'en',
                    'release' => 'obsidian-flames',
                    'finish' => 'non_holo',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.tcgdex.net/v2/en/cards/sv03-023',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/english/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/text/english/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://assets.tcgdex.net/en/sv/sv03/023/high.webp',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_face'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/english/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'finish'],
                    ],
                ],
                'images' => ['front' => 'pokemon-international-obsidian-flames-en-tcgdex-sv03-023-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Capsakid']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'en',
                                        'text' => 'The more sunlight this Pokémon bathes in, the more spicy chemicals are produced by its body, and thus the spicier its moves become.',
                                    ],
                                ],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Pokemon']]],
                            'regulation_mark' => ['status' => 'known', 'value' => 'G'],
                            'hp' => ['status' => 'known', 'value' => 50],
                            'stage' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Basic']]],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Grass']]],
                            'weakness' => ['status' => 'known', 'value' => [['type' => 'Fire', 'value' => '×2']]],
                            'retreat' => ['status' => 'known', 'value' => 1],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'attack',
                                    'title' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'en', 'text' => 'Reckless Charge']],
                                    ],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'en', 'text' => 'This Pokémon also does 10 damage to itself.']],
                                    ],
                                    'cost' => [
                                        'status' => 'known',
                                        'value' => [['kind' => 'resource', 'symbol' => 'Colorless', 'quantity' => '1']],
                                    ],
                                    'value' => ['status' => 'known', 'value' => '30'],
                                ],
                            ],
                        ],
                    ],
                ],
                'references' => [['type' => 'source-variant', 'value' => 'endfynwn4n10gzq', 'namespace' => 'tcgdex']],
            ],
            'pokemon-international-obsidian-flames-en-tcgdex-sv03-026' => [
                'number' => '026',
                'denominator' => '197',
                'rarity' => 'Common',
                'name' => 'Charmander',
                'artist' => 'DOM',
                'card' => 'pokemon-obsidian-flames-026',
                'traits' => ['finish' => 'Non-Holo'],
                'source_identity' => [
                    'provider' => 'tcgdex',
                    'identifier' => 'tcgdex:sv03-026',
                    'language_code' => 'en',
                    'release' => 'obsidian-flames',
                    'finish' => 'non_holo',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.tcgdex.net/v2/en/cards/sv03-026',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/english/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/text/english/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://assets.tcgdex.net/en/sv/sv03/026/high.webp',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_face'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/english/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'finish'],
                    ],
                ],
                'images' => ['front' => 'pokemon-international-obsidian-flames-en-tcgdex-sv03-026-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Charmander']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'en',
                                        'text' => 'From the time it is born, a flame burns at the tip of its tail. Its life would end if the flame were to go out.',
                                    ],
                                ],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Pokemon']]],
                            'regulation_mark' => ['status' => 'known', 'value' => 'G'],
                            'hp' => ['status' => 'known', 'value' => 60],
                            'stage' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Basic']]],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Fire']]],
                            'weakness' => ['status' => 'known', 'value' => [['type' => 'Water', 'value' => '×2']]],
                            'retreat' => ['status' => 'known', 'value' => 1],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'attack',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Heat Tackle']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'en', 'text' => 'This Pokémon also does 10 damage to itself.']],
                                    ],
                                    'cost' => [
                                        'status' => 'known',
                                        'value' => [['kind' => 'resource', 'symbol' => 'Fire', 'quantity' => '1']],
                                    ],
                                    'value' => ['status' => 'known', 'value' => '30'],
                                ],
                            ],
                        ],
                    ],
                ],
                'references' => [['type' => 'source-variant', 'value' => 'endfynwn4n10gzq', 'namespace' => 'tcgdex']],
            ],
            'pokemon-international-obsidian-flames-en-tcgdex-sv03-036' => [
                'number' => '036',
                'denominator' => '197',
                'rarity' => 'Common',
                'name' => 'Litwick',
                'artist' => 'Nagomi Nijo',
                'card' => 'pokemon-obsidian-flames-036',
                'traits' => ['finish' => 'Non-Holo'],
                'source_identity' => [
                    'provider' => 'tcgdex',
                    'identifier' => 'tcgdex:sv03-036',
                    'language_code' => 'en',
                    'release' => 'obsidian-flames',
                    'finish' => 'non_holo',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.tcgdex.net/v2/en/cards/sv03-036',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/english/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/text/english/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://assets.tcgdex.net/en/sv/sv03/036/high.webp',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_face'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/english/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'finish'],
                    ],
                ],
                'images' => ['front' => 'pokemon-international-obsidian-flames-en-tcgdex-sv03-036-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Litwick']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'en',
                                        'text' => 'The younger the life this Pokémon absorbs, the brighter and eerier the flame on its head burns.',
                                    ],
                                ],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Pokemon']]],
                            'regulation_mark' => ['status' => 'known', 'value' => 'G'],
                            'hp' => ['status' => 'known', 'value' => 60],
                            'stage' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Basic']]],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Fire']]],
                            'weakness' => ['status' => 'known', 'value' => [['type' => 'Water', 'value' => '×2']]],
                            'retreat' => ['status' => 'known', 'value' => 1],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'attack',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Firebreathing']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => 'Flip a coin. If heads, this attack does 10 more damage.',
                                            ],
                                        ],
                                    ],
                                    'cost' => [
                                        'status' => 'known',
                                        'value' => [['kind' => 'resource', 'symbol' => 'Fire', 'quantity' => '1']],
                                    ],
                                    'value' => ['status' => 'known', 'value' => '10+'],
                                ],
                            ],
                        ],
                    ],
                ],
                'references' => [['type' => 'source-variant', 'value' => 'endfynwn4n10gzq', 'namespace' => 'tcgdex']],
            ],
            'pokemon-international-obsidian-flames-en-tcgdex-sv03-056' => [
                'number' => '056',
                'denominator' => '197',
                'rarity' => 'Common',
                'name' => 'Froakie',
                'artist' => 'Atsuya Uki',
                'card' => 'pokemon-obsidian-flames-056',
                'traits' => ['finish' => 'Non-Holo'],
                'source_identity' => [
                    'provider' => 'tcgdex',
                    'identifier' => 'tcgdex:sv03-056',
                    'language_code' => 'en',
                    'release' => 'obsidian-flames',
                    'finish' => 'non_holo',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.tcgdex.net/v2/en/cards/sv03-056',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/english/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/text/english/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://assets.tcgdex.net/en/sv/sv03/056/high.webp',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_face'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/english/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'finish'],
                    ],
                ],
                'images' => ['front' => 'pokemon-international-obsidian-flames-en-tcgdex-sv03-056-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Froakie']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'en',
                                        'text' => 'It protects its skin by covering its body in delicate bubbles. Beneath its happy-go-lucky air, it keeps a watchful eye on its surroundings.',
                                    ],
                                ],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Pokemon']]],
                            'regulation_mark' => ['status' => 'known', 'value' => 'G'],
                            'hp' => ['status' => 'known', 'value' => 70],
                            'stage' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Basic']]],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Water']]],
                            'weakness' => ['status' => 'known', 'value' => [['type' => 'Lightning', 'value' => '×2']]],
                            'retreat' => ['status' => 'known', 'value' => 1],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'attack',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Try Bouncing']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            ['language_code' => 'en', 'text' => 'Flip a coin. If tails, this attack does nothing.'],
                                        ],
                                    ],
                                    'cost' => [
                                        'status' => 'known',
                                        'value' => [['kind' => 'resource', 'symbol' => 'Water', 'quantity' => '1']],
                                    ],
                                    'value' => ['status' => 'known', 'value' => '30'],
                                ],
                            ],
                        ],
                    ],
                ],
                'references' => [['type' => 'source-variant', 'value' => 'endfynwn4n10gzq', 'namespace' => 'tcgdex']],
            ],
            'pokemon-international-obsidian-flames-en-tcgdex-sv03-067' => [
                'number' => '067',
                'denominator' => '197',
                'rarity' => 'Common',
                'name' => 'Tynamo',
                'artist' => 'Kagemaru Himeno',
                'card' => 'pokemon-obsidian-flames-067',
                'traits' => ['finish' => 'Non-Holo'],
                'source_identity' => [
                    'provider' => 'tcgdex',
                    'identifier' => 'tcgdex:sv03-067',
                    'language_code' => 'en',
                    'release' => 'obsidian-flames',
                    'finish' => 'non_holo',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.tcgdex.net/v2/en/cards/sv03-067',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/english/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/text/english/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://assets.tcgdex.net/en/sv/sv03/067/high.webp',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_face'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/english/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'finish'],
                    ],
                ],
                'images' => ['front' => 'pokemon-international-obsidian-flames-en-tcgdex-sv03-067-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Tynamo']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'en',
                                        'text' => 'While one alone doesn\'t have much power, a chain of many Tynamo can be as powerful as lightning.',
                                    ],
                                ],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Pokemon']]],
                            'regulation_mark' => ['status' => 'known', 'value' => 'G'],
                            'hp' => ['status' => 'known', 'value' => 40],
                            'stage' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Basic']]],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Lightning']]],
                            'weakness' => ['status' => 'known', 'value' => [['type' => 'Fighting', 'value' => '×2']]],
                            'retreat' => ['status' => 'known', 'value' => 1],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'attack',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Static Shock']]],
                                    'text' => ['status' => 'absent'],
                                    'cost' => [
                                        'status' => 'known',
                                        'value' => [['kind' => 'resource', 'symbol' => 'Lightning', 'quantity' => '1']],
                                    ],
                                    'value' => ['status' => 'known', 'value' => '10'],
                                ],
                                [
                                    'kind' => 'attack',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Tiny Bolt']]],
                                    'text' => ['status' => 'absent'],
                                    'cost' => [
                                        'status' => 'known',
                                        'value' => [
                                            ['kind' => 'resource', 'symbol' => 'Lightning', 'quantity' => '1'],
                                            ['kind' => 'resource', 'symbol' => 'Colorless', 'quantity' => '1'],
                                        ],
                                    ],
                                    'value' => ['status' => 'known', 'value' => '30'],
                                ],
                            ],
                        ],
                    ],
                ],
                'references' => [['type' => 'source-variant', 'value' => 'endfynwn4n10gzq', 'namespace' => 'tcgdex']],
            ],
            'pokemon-international-obsidian-flames-en-tcgdex-sv03-080' => [
                'number' => '080',
                'denominator' => '197',
                'rarity' => 'Common',
                'name' => 'Cleffa',
                'artist' => 'kurumitsu',
                'card' => 'pokemon-obsidian-flames-080',
                'group' => 'pokemon-obf-cleffa',
                'traits' => ['finish' => 'Non-Holo'],
                'source_identity' => [
                    'provider' => 'tcgdex',
                    'identifier' => 'tcgdex:sv03-080',
                    'language_code' => 'en',
                    'release' => 'obsidian-flames',
                    'finish' => 'non_holo',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.tcgdex.net/v2/en/cards/sv03-080',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/english/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/text/english/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://assets.tcgdex.net/en/sv/sv03/080/high.webp',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_face'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/english/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'finish'],
                    ],
                ],
                'images' => ['front' => 'pokemon-international-obsidian-flames-en-tcgdex-sv03-080-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Cleffa']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'en',
                                        'text' => 'Because of its unusual, starlike silhouette, people believe that it came here on a meteor.',
                                    ],
                                ],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Pokemon']]],
                            'regulation_mark' => ['status' => 'known', 'value' => 'G'],
                            'hp' => ['status' => 'known', 'value' => 30],
                            'stage' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Basic']]],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Psychic']]],
                            'weakness' => ['status' => 'known', 'value' => [['type' => 'Metal', 'value' => '×2']]],
                            'retreat' => ['status' => 'known', 'value' => 0],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'attack',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Grasping Draw']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            ['language_code' => 'en', 'text' => 'Draw cards until you have 7 cards in your hand.'],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
                'references' => [['type' => 'source-variant', 'value' => 'endfynwn4n10gzq', 'namespace' => 'tcgdex']],
            ],
            'pokemon-international-obsidian-flames-en-tcgdex-sv03-086' => [
                'number' => '086',
                'denominator' => '197',
                'rarity' => 'Uncommon',
                'name' => 'Espeon',
                'artist' => 'Cona Nitanda',
                'card' => 'pokemon-obsidian-flames-086',
                'traits' => ['finish' => 'Non-Holo'],
                'source_identity' => [
                    'provider' => 'tcgdex',
                    'identifier' => 'tcgdex:sv03-086',
                    'language_code' => 'en',
                    'release' => 'obsidian-flames',
                    'finish' => 'non_holo',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.tcgdex.net/v2/en/cards/sv03-086',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/english/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/text/english/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://assets.tcgdex.net/en/sv/sv03/086/high.webp',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_face'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/english/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'finish'],
                    ],
                ],
                'images' => ['front' => 'pokemon-international-obsidian-flames-en-tcgdex-sv03-086-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Espeon']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'en',
                                        'text' => 'The tip of its forked tail quivers when it is predicting its opponent\'s next move.',
                                    ],
                                ],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Pokemon']]],
                            'resistance' => ['status' => 'known', 'value' => [['type' => 'Fighting', 'value' => '-30']]],
                            'regulation_mark' => ['status' => 'known', 'value' => 'G'],
                            'stage' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Stage1']]],
                            'evolves_from' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Eevee']]],
                            'weakness' => ['status' => 'known', 'value' => [['type' => 'Darkness', 'value' => '×2']]],
                            'hp' => ['status' => 'known', 'value' => 110],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Psychic']]],
                            'retreat' => ['status' => 'known', 'value' => 1],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'attack',
                                    'title' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'en', 'text' => 'Psychic Assault']],
                                    ],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => 'This attack does 10 more damage for each damage counter on your opponent\'s Active Pokémon.',
                                            ],
                                        ],
                                    ],
                                    'cost' => [
                                        'status' => 'known',
                                        'value' => [['kind' => 'resource', 'symbol' => 'Psychic', 'quantity' => '1']],
                                    ],
                                    'value' => ['status' => 'known', 'value' => '30+'],
                                ],
                                [
                                    'kind' => 'attack',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Psy Bolt']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => 'Flip a coin. If heads, your opponent\'s Active Pokémon is now Paralyzed.',
                                            ],
                                        ],
                                    ],
                                    'cost' => [
                                        'status' => 'known',
                                        'value' => [
                                            ['kind' => 'resource', 'symbol' => 'Psychic', 'quantity' => '1'],
                                            ['kind' => 'resource', 'symbol' => 'Colorless', 'quantity' => '1'],
                                        ],
                                    ],
                                    'value' => ['status' => 'known', 'value' => '60'],
                                ],
                            ],
                        ],
                    ],
                ],
                'references' => [['type' => 'source-variant', 'value' => 'endfynwn4n10gzq', 'namespace' => 'tcgdex']],
            ],
            'pokemon-international-obsidian-flames-en-tcgdex-sv03-142' => [
                'number' => '142',
                'denominator' => '197',
                'rarity' => 'Uncommon',
                'name' => 'Skarmory',
                'artist' => 'Takeshi Nakamura',
                'card' => 'pokemon-obsidian-flames-142',
                'traits' => ['finish' => 'Non-Holo'],
                'source_identity' => [
                    'provider' => 'tcgdex',
                    'identifier' => 'tcgdex:sv03-142',
                    'language_code' => 'en',
                    'release' => 'obsidian-flames',
                    'finish' => 'non_holo',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.tcgdex.net/v2/en/cards/sv03-142',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/english/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/text/english/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://assets.tcgdex.net/en/sv/sv03/142/high.webp',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_face'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/english/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'finish'],
                    ],
                ],
                'images' => ['front' => 'pokemon-international-obsidian-flames-en-tcgdex-sv03-142-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Skarmory']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'en',
                                        'text' => 'People fashion swords from Skarmory’s shed feathers, so this Pokémon is a popular element in heraldic designs.',
                                    ],
                                ],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Pokemon']]],
                            'resistance' => ['status' => 'known', 'value' => [['type' => 'Fighting', 'value' => '-30']]],
                            'regulation_mark' => ['status' => 'known', 'value' => 'G'],
                            'stage' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Basic']]],
                            'weakness' => ['status' => 'known', 'value' => [['type' => 'Lightning', 'value' => '×2']]],
                            'hp' => ['status' => 'known', 'value' => 120],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Metal']]],
                            'retreat' => ['status' => 'known', 'value' => 1],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'attack',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Peck']]],
                                    'text' => ['status' => 'absent'],
                                    'cost' => [
                                        'status' => 'known',
                                        'value' => [['kind' => 'resource', 'symbol' => 'Colorless', 'quantity' => '1']],
                                    ],
                                    'value' => ['status' => 'known', 'value' => '20'],
                                ],
                                [
                                    'kind' => 'attack',
                                    'title' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'en', 'text' => 'Slashing Steel']],
                                    ],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => 'During your next turn, this Pokémon can\'t use Slashing Steel.',
                                            ],
                                        ],
                                    ],
                                    'cost' => [
                                        'status' => 'known',
                                        'value' => [
                                            ['kind' => 'resource', 'symbol' => 'Metal', 'quantity' => '1'],
                                            ['kind' => 'resource', 'symbol' => 'Metal', 'quantity' => '1'],
                                            ['kind' => 'resource', 'symbol' => 'Colorless', 'quantity' => '1'],
                                        ],
                                    ],
                                    'value' => ['status' => 'known', 'value' => '120'],
                                ],
                            ],
                        ],
                    ],
                ],
                'references' => [['type' => 'source-variant', 'value' => 'endfynwn4n10gzq', 'namespace' => 'tcgdex']],
            ],
            'pokemon-international-obsidian-flames-en-tcgdex-sv03-186' => [
                'number' => '186',
                'denominator' => '197',
                'rarity' => 'Uncommon',
                'name' => 'Arven',
                'artist' => 'GIDORA',
                'card' => 'pokemon-obsidian-flames-186',
                'traits' => ['finish' => 'Non-Holo'],
                'source_identity' => [
                    'provider' => 'tcgdex',
                    'identifier' => 'tcgdex:sv03-186',
                    'language_code' => 'en',
                    'release' => 'obsidian-flames',
                    'finish' => 'non_holo',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.tcgdex.net/v2/en/cards/sv03-186',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/english/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/text/english/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://assets.tcgdex.net/en/sv/sv03/186/high.webp',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_face'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/english/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'finish'],
                    ],
                ],
                'images' => ['front' => 'pokemon-international-obsidian-flames-en-tcgdex-sv03-186-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Arven']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'regulation_mark' => ['status' => 'known', 'value' => 'G'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Trainer']]],
                            'retreat' => ['status' => 'known', 'value' => 0],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'effect',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => 'Search your deck for an Item card and a Pokémon Tool card, reveal them, and put them into your hand. Then, shuffle your deck.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'rule',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            ['language_code' => 'en', 'text' => 'You may play only 1 Supporter card during your turn.'],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
                'references' => [['type' => 'source-variant', 'value' => 'endfynwn4n10gzq', 'namespace' => 'tcgdex']],
            ],
            'pokemon-international-obsidian-flames-en-tcgdex-sv03-202' => [
                'number' => '202',
                'denominator' => '197',
                'rarity' => 'Illustration rare',
                'name' => 'Cleffa',
                'artist' => 'HYOGONOSUKE',
                'card' => 'pokemon-obsidian-flames-080',
                'group' => 'pokemon-obf-cleffa',
                'traits' => ['finish' => 'Illustration Rare Holo'],
                'source_identity' => [
                    'provider' => 'tcgdex',
                    'identifier' => 'tcgdex:sv03-202',
                    'language_code' => 'en',
                    'release' => 'obsidian-flames',
                    'illustration' => 'illustration-rare',
                    'finish' => 'illustration-rare-holo',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.tcgdex.net/v2/en/cards/sv03-202',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/english/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/text/english/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://assets.tcgdex.net/en/sv/sv03/202/high.webp',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_face'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/english/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'finish'],
                    ],
                ],
                'images' => ['front' => 'pokemon-international-obsidian-flames-en-tcgdex-sv03-202-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Cleffa']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'en',
                                        'text' => 'Because of its unusual, starlike silhouette, people believe that it came here on a meteor.',
                                    ],
                                ],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Pokemon']]],
                            'regulation_mark' => ['status' => 'known', 'value' => 'G'],
                            'hp' => ['status' => 'known', 'value' => 30],
                            'stage' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Basic']]],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Psychic']]],
                            'weakness' => ['status' => 'known', 'value' => [['type' => 'Metal', 'value' => '×2']]],
                            'retreat' => ['status' => 'known', 'value' => 0],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'attack',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Grasping Draw']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            ['language_code' => 'en', 'text' => 'Draw cards until you have 7 cards in your hand.'],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
                'references' => [['type' => 'source-variant', 'value' => 'jr7oetx1mqug9', 'namespace' => 'tcgdex']],
            ],
            'pokemon-international-obsidian-flames-en-tcgdex-sv03-223' => [
                'number' => '223',
                'denominator' => '197',
                'rarity' => 'Special illustration rare',
                'name' => 'Charizard ex',
                'artist' => 'AKIRA EGAWA',
                'card' => 'pokemon-obsidian-flames-223',
                'traits' => ['finish' => 'Holo'],
                'source_identity' => [
                    'provider' => 'tcgdex',
                    'identifier' => 'tcgdex:sv03-223',
                    'language_code' => 'en',
                    'release' => 'obsidian-flames',
                    'finish' => 'holo',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.tcgdex.net/v2/en/cards/sv03-223',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/english/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/text/english/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://assets.tcgdex.net/en/sv/sv03/223/high.webp',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_face'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/english/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'finish'],
                    ],
                ],
                'images' => ['front' => 'pokemon-international-obsidian-flames-en-tcgdex-sv03-223-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Charizard ex']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Pokemon']]],
                            'regulation_mark' => ['status' => 'known', 'value' => 'G'],
                            'stage' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Stage2']]],
                            'evolves_from' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Charmeleon']]],
                            'weakness' => ['status' => 'known', 'value' => [['type' => 'Grass', 'value' => '×2']]],
                            'hp' => ['status' => 'known', 'value' => 330],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Darkness']]],
                            'retreat' => ['status' => 'known', 'value' => 2],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'en', 'text' => 'Infernal Reign']],
                                    ],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => 'When you play this Pokémon from your hand to evolve 1 of your Pokémon during your turn, you may search your deck for up to 3 Basic {R} Energy cards and attach them to your Pokémon in any way you like. Then, shuffle your deck.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'attack',
                                    'title' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'en', 'text' => 'Burning Darkness']],
                                    ],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => 'This attack does 30 more damage for each Prize card your opponent has taken.',
                                            ],
                                        ],
                                    ],
                                    'cost' => [
                                        'status' => 'known',
                                        'value' => [
                                            ['kind' => 'resource', 'symbol' => 'Fire', 'quantity' => '1'],
                                            ['kind' => 'resource', 'symbol' => 'Fire', 'quantity' => '1'],
                                        ],
                                    ],
                                    'value' => ['status' => 'known', 'value' => '180+'],
                                ],
                                [
                                    'kind' => 'rule',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => 'As long as this Pokémon is on your Bench, prevent all damage done to this Pokémon by attacks (both yours and your opponent’s).',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'rule',
                                    'title' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'en', 'text' => 'Pokémon ex rule']],
                                    ],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => 'When your Pokémon ex is Knocked Out, your opponent takes 2 Prize cards.',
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
                'references' => [['type' => 'source-variant', 'value' => 'jr7oetx1mqug9', 'namespace' => 'tcgdex']],
            ],
        ],
    ],
    [
        'parent' => ['pokemon', 'international', 'obsidian-flames', 'de'],
        'definitions' => [
            'pokemon-obsidian-flames-001' => $sharedDefinitions['pokemon-obsidian-flames-001'],
        ],
        'printings' => [
            'pokemon-international-obsidian-flames-de-tcgdex-sv03-001' => [
                'number' => '001',
                'denominator' => '197',
                'rarity' => 'Häufig',
                'name' => 'Myrapla',
                'artist' => 'Midori Harada',
                'card' => 'pokemon-obsidian-flames-001',
                'traits' => ['finish' => 'Non-Holo'],
                'source_identity' => [
                    'provider' => 'tcgdex',
                    'identifier' => 'tcgdex:sv03-001',
                    'language_code' => 'de',
                    'release' => 'obsidian-flames',
                    'finish' => 'non_holo',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.tcgdex.net/v2/de/cards/sv03-001',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'de', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://assets.tcgdex.net/de/sv/sv03/001/high.webp',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'de', 'field' => 'printed_face'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/german/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'de', 'field' => 'finish'],
                    ],
                ],
                'images' => ['front' => 'pokemon-international-obsidian-flames-de-tcgdex-sv03-001-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'de', 'text' => 'Myrapla']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'de',
                                        'text' => 'Tagsüber versteckt es sich in der kalten Erde, um die Sonne zu meiden. Es wächst im Mondschein.',
                                    ],
                                ],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'de', 'text' => 'Pokémon']]],
                            'regulation_mark' => ['status' => 'known', 'value' => 'G'],
                            'hp' => ['status' => 'known', 'value' => 50],
                            'stage' => ['status' => 'known', 'value' => [['language_code' => 'de', 'text' => 'Basis']]],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'de', 'text' => 'Pflanze']]],
                            'weakness' => ['status' => 'known', 'value' => [['type' => 'Feuer', 'value' => '×2']]],
                            'retreat' => ['status' => 'known', 'value' => 1],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'attack',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'de', 'text' => 'Wohl fühlen']]],
                                    'text' => ['status' => 'known', 'value' => [['language_code' => 'de', 'text' => 'Ziehe 1 Karte.']]],
                                    'cost' => [
                                        'status' => 'known',
                                        'value' => [['kind' => 'resource', 'symbol' => 'Farblos', 'quantity' => '1']],
                                    ],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'attack',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'de', 'text' => 'Zertrampeln']]],
                                    'text' => ['status' => 'absent'],
                                    'cost' => [
                                        'status' => 'known',
                                        'value' => [['kind' => 'resource', 'symbol' => 'Pflanze', 'quantity' => '1']],
                                    ],
                                    'value' => ['status' => 'known', 'value' => '10'],
                                ],
                            ],
                        ],
                    ],
                ],
                'references' => [['type' => 'source-variant', 'value' => 'endfynwn4n10gzq', 'namespace' => 'tcgdex']],
            ],
        ],
    ],
    [
        'parent' => ['pokemon', 'international', 'obsidian-flames', 'es'],
        'definitions' => [
            'pokemon-obsidian-flames-001' => $sharedDefinitions['pokemon-obsidian-flames-001'],
        ],
        'printings' => [
            'pokemon-international-obsidian-flames-es-tcgdex-sv03-001' => [
                'number' => '001',
                'denominator' => '197',
                'rarity' => 'Común',
                'name' => 'Oddish',
                'artist' => 'Midori Harada',
                'card' => 'pokemon-obsidian-flames-001',
                'traits' => ['finish' => 'Non-Holo'],
                'source_identity' => [
                    'provider' => 'tcgdex',
                    'identifier' => 'tcgdex:sv03-001',
                    'language_code' => 'es',
                    'release' => 'obsidian-flames',
                    'finish' => 'non_holo',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.tcgdex.net/v2/es/cards/sv03-001',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'es', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://assets.tcgdex.net/es/sv/sv03/001/high.webp',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'es', 'field' => 'printed_face'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/spanish/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'es', 'field' => 'finish'],
                    ],
                ],
                'images' => ['front' => 'pokemon-international-obsidian-flames-es-tcgdex-sv03-001-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'es', 'text' => 'Oddish']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'es',
                                        'text' => 'Durante el día, se agazapa en el frío subsuelo huyendo del sol. La luz de la luna le hace crecer.',
                                    ],
                                ],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'es', 'text' => 'Pokémon']]],
                            'regulation_mark' => ['status' => 'known', 'value' => 'G'],
                            'hp' => ['status' => 'known', 'value' => 50],
                            'stage' => ['status' => 'known', 'value' => [['language_code' => 'es', 'text' => 'Básico']]],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'es', 'text' => 'Planta']]],
                            'weakness' => ['status' => 'known', 'value' => [['type' => 'Fuego', 'value' => '×2']]],
                            'retreat' => ['status' => 'known', 'value' => 1],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'attack',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'es', 'text' => 'Buen Rollito']]],
                                    'text' => ['status' => 'known', 'value' => [['language_code' => 'es', 'text' => 'Roba 1 carta.']]],
                                    'cost' => [
                                        'status' => 'known',
                                        'value' => [['kind' => 'resource', 'symbol' => 'Incolora', 'quantity' => '1']],
                                    ],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'attack',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'es', 'text' => 'Estampida']]],
                                    'text' => ['status' => 'absent'],
                                    'cost' => [
                                        'status' => 'known',
                                        'value' => [['kind' => 'resource', 'symbol' => 'Planta', 'quantity' => '1']],
                                    ],
                                    'value' => ['status' => 'known', 'value' => '10'],
                                ],
                            ],
                        ],
                    ],
                ],
                'references' => [['type' => 'source-variant', 'value' => 'endfynwn4n10gzq', 'namespace' => 'tcgdex']],
            ],
        ],
    ],
    [
        'parent' => ['pokemon', 'international', 'obsidian-flames', 'it'],
        'definitions' => [
            'pokemon-obsidian-flames-001' => $sharedDefinitions['pokemon-obsidian-flames-001'],
        ],
        'printings' => [
            'pokemon-international-obsidian-flames-it-tcgdex-sv03-001' => [
                'number' => '001',
                'denominator' => '197',
                'rarity' => 'Comune',
                'name' => 'Oddish',
                'artist' => 'Midori Harada',
                'card' => 'pokemon-obsidian-flames-001',
                'traits' => ['finish' => 'Non-Holo'],
                'source_identity' => [
                    'provider' => 'tcgdex',
                    'identifier' => 'tcgdex:sv03-001',
                    'language_code' => 'it',
                    'release' => 'obsidian-flames',
                    'finish' => 'non_holo',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.tcgdex.net/v2/it/cards/sv03-001',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'it', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://assets.tcgdex.net/it/sv/sv03/001/high.webp',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'it', 'field' => 'printed_face'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/italian/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'it', 'field' => 'finish'],
                    ],
                ],
                'images' => ['front' => 'pokemon-international-obsidian-flames-it-tcgdex-sv03-001-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'it', 'text' => 'Oddish']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'it',
                                        'text' => 'Di giorno vive nel freddo sottosuolo per evitare la luce del sole. Cresce assorbendo la luce lunare.',
                                    ],
                                ],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'it', 'text' => 'Pokémon']]],
                            'regulation_mark' => ['status' => 'known', 'value' => 'G'],
                            'hp' => ['status' => 'known', 'value' => 50],
                            'stage' => ['status' => 'known', 'value' => [['language_code' => 'it', 'text' => 'Base']]],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'it', 'text' => 'Erba']]],
                            'weakness' => ['status' => 'known', 'value' => [['type' => 'Fuoco', 'value' => '×2']]],
                            'retreat' => ['status' => 'known', 'value' => 1],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'attack',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'it', 'text' => 'Tuttobene']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'it', 'text' => 'Pesca una carta.']],
                                    ],
                                    'cost' => [
                                        'status' => 'known',
                                        'value' => [['kind' => 'resource', 'symbol' => 'Incolore', 'quantity' => '1']],
                                    ],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'attack',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'it', 'text' => 'Fuggi Fuggi']]],
                                    'text' => ['status' => 'absent'],
                                    'cost' => [
                                        'status' => 'known',
                                        'value' => [['kind' => 'resource', 'symbol' => 'Erba', 'quantity' => '1']],
                                    ],
                                    'value' => ['status' => 'known', 'value' => '10'],
                                ],
                            ],
                        ],
                    ],
                ],
                'references' => [['type' => 'source-variant', 'value' => 'endfynwn4n10gzq', 'namespace' => 'tcgdex']],
            ],
        ],
    ],
    [
        'parent' => ['pokemon', 'international', 'obsidian-flames', 'pt'],
        'definitions' => [
            'pokemon-obsidian-flames-001' => $sharedDefinitions['pokemon-obsidian-flames-001'],
        ],
        'printings' => [
            'pokemon-international-obsidian-flames-pt-tcgdex-sv03-001' => [
                'number' => '001',
                'denominator' => '197',
                'rarity' => 'Comum',
                'name' => 'Oddish',
                'artist' => 'Midori Harada',
                'card' => 'pokemon-obsidian-flames-001',
                'traits' => ['finish' => 'Non-Holo'],
                'source_identity' => [
                    'provider' => 'tcgdex',
                    'identifier' => 'tcgdex:sv03-001',
                    'language_code' => 'pt',
                    'release' => 'obsidian-flames',
                    'finish' => 'non_holo',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.tcgdex.net/v2/pt-br/cards/sv03-001',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'pt', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://assets.tcgdex.net/pt/sv/sv03/001/high.webp',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'pt', 'field' => 'printed_face'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/portuguese/obsidian-flames.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'pt', 'field' => 'finish'],
                    ],
                ],
                'images' => ['front' => 'pokemon-international-obsidian-flames-pt-tcgdex-sv03-001-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'pt', 'text' => 'Oddish']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'pt',
                                        'text' => 'Durante o dia, permanece no subsolo frio para evitar o sol. Cresce ao se expor à luz da lua.',
                                    ],
                                ],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'pt', 'text' => 'Pokémon']]],
                            'regulation_mark' => ['status' => 'known', 'value' => 'G'],
                            'hp' => ['status' => 'known', 'value' => 50],
                            'stage' => ['status' => 'known', 'value' => [['language_code' => 'pt', 'text' => 'Básico']]],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'pt', 'text' => 'Planta']]],
                            'weakness' => ['status' => 'known', 'value' => [['type' => 'Fogo', 'value' => '×2']]],
                            'retreat' => ['status' => 'known', 'value' => 1],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'attack',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'pt', 'text' => 'Sensação Boa']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'pt', 'text' => 'Compre uma carta.']],
                                    ],
                                    'cost' => [
                                        'status' => 'known',
                                        'value' => [['kind' => 'resource', 'symbol' => 'Incolor', 'quantity' => '1']],
                                    ],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'attack',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'pt', 'text' => 'Estouro']]],
                                    'text' => ['status' => 'absent'],
                                    'cost' => [
                                        'status' => 'known',
                                        'value' => [['kind' => 'resource', 'symbol' => 'Planta', 'quantity' => '1']],
                                    ],
                                    'value' => ['status' => 'known', 'value' => '10'],
                                ],
                            ],
                        ],
                    ],
                ],
                'references' => [['type' => 'source-variant', 'value' => 'endfynwn4n10gzq', 'namespace' => 'tcgdex']],
            ],
        ],
    ],
    [
        'parent' => ['pokemon', 'international', 'journey-together', 'es-419'],
        'definitions' => [
            'pokemon-journey-together-001' => [
                'name' => 'Caterpie',
                'fields' => [
                    'category' => 'Pokémon',
                    'stage' => 'Básico',
                    'hp' => 50,
                    'types' => ['Planta'],
                    'weakness' => [['type' => 'Fuego', 'value' => '×2']],
                    'retreat' => 1,
                    'regulation_mark' => 'I',
                ],
                'reference_flavor_text' => 'Sus cortas patas están recubiertas de ventosas que le permiten subir por muros y cuestas sin cansarse.',
                'abilities' => [
                    'text-1' => [
                        'kind' => 'attack',
                        'name' => 'Picadura',
                        'cost' => [['kind' => 'resource', 'symbol' => 'Grass', 'quantity' => '1']],
                        'value' => '20',
                    ],
                ],
                'reference_language' => 'es-419',
                'sources' => [
                    [
                        'url' => 'https://api.tcgdex.net/v2/es-mx/cards/sv09-001',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'es-419', 'field' => 'printed_data'],
                    ],
                ],
            ],
        ],
        'printings' => [
            'pokemon-international-journey-together-es-419-tcgdex-sv09-001' => [
                'number' => '001',
                'denominator' => '159',
                'rarity' => 'Common',
                'name' => 'Caterpie',
                'artist' => 'Shimaris Yukichi',
                'card' => 'pokemon-journey-together-001',
                'traits' => ['finish' => 'Non-Holo'],
                'source_identity' => [
                    'provider' => 'tcgdex',
                    'identifier' => 'tcgdex:sv09-001',
                    'language_code' => 'es-419',
                    'release' => 'journey-together',
                    'finish' => 'non_holo',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.tcgdex.net/v2/es-mx/cards/sv09-001',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'es-419', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://assets.tcgdex.net/es-mx/sv/sv09/001/high.webp',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'es-419', 'field' => 'printed_face'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/latin-american-spanish/journey-together.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'es-419', 'field' => 'finish'],
                    ],
                ],
                'images' => ['front' => 'pokemon-international-journey-together-es-419-tcgdex-sv09-001-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'es-419', 'text' => 'Caterpie']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'es-419',
                                        'text' => 'Sus cortas patas están recubiertas de ventosas que le permiten subir por muros y cuestas sin cansarse.',
                                    ],
                                ],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'es-419', 'text' => 'Pokémon']]],
                            'regulation_mark' => ['status' => 'known', 'value' => 'I'],
                            'hp' => ['status' => 'known', 'value' => 50],
                            'stage' => ['status' => 'known', 'value' => [['language_code' => 'es-419', 'text' => 'Básico']]],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'es-419', 'text' => 'Planta']]],
                            'weakness' => ['status' => 'known', 'value' => [['type' => 'Fuego', 'value' => '×2']]],
                            'retreat' => ['status' => 'known', 'value' => 1],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'attack',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'es-419', 'text' => 'Picadura']]],
                                    'text' => ['status' => 'absent'],
                                    'cost' => [
                                        'status' => 'known',
                                        'value' => [['kind' => 'resource', 'symbol' => 'Grass', 'quantity' => '1']],
                                    ],
                                    'value' => ['status' => 'known', 'value' => '20'],
                                ],
                            ],
                        ],
                    ],
                ],
                'references' => [['type' => 'source-variant', 'value' => 'endfynwn4n10gzq', 'namespace' => 'tcgdex']],
            ],
        ],
    ],
    [
        'parent' => ['pokemon', 'japanese', '151', 'ja'],
        'definitions' => [
            'pokemon-151-001' => $sharedDefinitions['pokemon-151-001'],
        ],
        'printings' => [
            'pokemon-japanese-151-ja-tcgdex-sv2a-001' => [
                'number' => '001',
                'denominator' => '165',
                'rarity' => 'Common',
                'name' => 'フシギダネ',
                'artist' => 'Yuu Nishida',
                'card' => 'pokemon-151-001',
                'traits' => ['finish' => 'Poké Ball Reverse Holo'],
                'source_identity' => [
                    'provider' => 'tcgdex',
                    'identifier' => 'tcgdex:SV2a-001',
                    'language_code' => 'ja',
                    'release' => '151',
                    'finish' => 'poke-ball-reverse-holo',
                ],
                'sources' => [
                    [
                        'url' => 'https://api.tcgdex.net/v2/ja/cards/SV2a-001',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'ja', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://assets.tcgdex.net/ja/SV/SV2a/001/high.webp',
                        'organization' => 'TCGdex',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'ja', 'field' => 'printed_face'],
                    ],
                ],
                'images' => ['front' => 'pokemon-japanese-151-ja-tcgdex-sv2a-001-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'ja', 'text' => 'フシギダネ']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'ja', 'text' => '生まれて しばらくの あいだ 背中の タネに つまった 栄養を とって 育つ。']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'ja', 'text' => 'Pokemon']]],
                            'regulation_mark' => ['status' => 'known', 'value' => 'G'],
                            'hp' => ['status' => 'known', 'value' => 70],
                            'stage' => ['status' => 'known', 'value' => [['language_code' => 'ja', 'text' => 'Basic']]],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'ja', 'text' => 'Grass']]],
                            'weakness' => ['status' => 'known', 'value' => [['type' => 'Fire', 'value' => '×2']]],
                            'retreat' => ['status' => 'known', 'value' => 2],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'attack',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'ja', 'text' => 'やどりぎのタネ']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'ja', 'text' => 'このポケモンのHPを「20」回復する。']],
                                    ],
                                    'cost' => [
                                        'status' => 'known',
                                        'value' => [
                                            ['kind' => 'resource', 'symbol' => 'Grass', 'quantity' => '1'],
                                            ['kind' => 'resource', 'symbol' => 'Colorless', 'quantity' => '1'],
                                        ],
                                    ],
                                    'value' => ['status' => 'known', 'value' => '20'],
                                ],
                            ],
                        ],
                    ],
                ],
                'references' => [['type' => 'source-variant', 'value' => '3739bbtj3i910y5ynn9xc6ryf', 'namespace' => 'tcgdex']],
            ],
        ],
    ],
    [
        'parent' => ['pokemon', 'korean', '151', 'ko'],
        'definitions' => [
            'pokemon-151-001' => $sharedDefinitions['pokemon-151-001'],
        ],
        'printings' => [
            'pokemon-korean-151-ko-cardcorpus-korean-pokemon-card-151-001-plain' => [
                'number' => '001',
                'denominator' => '165',
                'rarity' => 'Common (C)',
                'name' => '이상해씨',
                'artist' => 'Yuu Nishida',
                'card' => 'pokemon-151-001',
                'traits' => ['finish' => 'Non-Holo'],
                'source_identity' => [
                    'provider' => 'cardcorpus',
                    'identifier' => 'cardcorpus:korean/pokemon-card-151:001:plain',
                    'language_code' => 'ko',
                    'release' => '151',
                    'finish' => 'non_holo',
                ],
                'sources' => [
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/korean/pokemon-card-151.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'ko', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/text/korean/pokemon-card-151.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'ko', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://img.cardcorpus.com/s1/960/b5dd79ded7d4fe0c35d3224169a80b1c.avif',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'ko', 'field' => 'printed_face'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/korean/pokemon-card-151.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'ko', 'field' => 'finish'],
                    ],
                ],
                'images' => ['front' => 'pokemon-korean-151-ko-cardcorpus-korean-pokemon-card-151-001-plain-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'ko', 'text' => '이상해씨']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'ko', 'text' => '태어나서 얼마 동안 등의 씨앗에 담긴 영양을 섭취하며 자란다.']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'ko', 'text' => 'Pokémon']]],
                            'regulation_mark' => ['status' => 'known', 'value' => 'G'],
                            'hp' => ['status' => 'known', 'value' => 70],
                            'stage' => ['status' => 'known', 'value' => [['language_code' => 'ko', 'text' => 'Basic']]],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'ko', 'text' => 'Grass']]],
                            'weakness' => ['status' => 'known', 'value' => [['type' => 'Fire', 'value' => '×2']]],
                            'retreat' => ['status' => 'known', 'value' => 2],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'attack',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'ko', 'text' => '씨뿌리기']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'ko', 'text' => '이 포켓몬의 HP를 「20」회복한다.']],
                                    ],
                                    'cost' => [
                                        'status' => 'known',
                                        'value' => [
                                            ['kind' => 'resource', 'symbol' => 'Grass', 'quantity' => '1'],
                                            ['kind' => 'resource', 'symbol' => 'Colorless', 'quantity' => '1'],
                                        ],
                                    ],
                                    'value' => ['status' => 'known', 'value' => '20'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ],
    [
        'parent' => ['pokemon', 'traditional-chinese', '151', 'zh-Hant'],
        'definitions' => [
            'pokemon-151-001' => $sharedDefinitions['pokemon-151-001'],
        ],
        'printings' => [
            'pokemon-traditional-chinese-151-zh-hant-cardcorpus-zh-hant-pokemon-card-151-001-plain' => [
                'number' => '001',
                'denominator' => '165',
                'rarity' => 'Common (C)',
                'name' => '妙蛙種子',
                'artist' => 'Yuu Nishida',
                'card' => 'pokemon-151-001',
                'traits' => ['finish' => 'Non-Holo'],
                'source_identity' => [
                    'provider' => 'cardcorpus',
                    'identifier' => 'cardcorpus:zh-hant/pokemon-card-151:001:plain',
                    'language_code' => 'zh-Hant',
                    'release' => '151',
                    'finish' => 'non_holo',
                ],
                'sources' => [
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/zh-hant/pokemon-card-151.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'zh-Hant', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/text/zh-hant/pokemon-card-151.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'zh-Hant', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://img.cardcorpus.com/s1/960/7f18a60517205c00adad03c03ce7064e.avif',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'zh-Hant', 'field' => 'printed_face'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/zh-hant/pokemon-card-151.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'zh-Hant', 'field' => 'finish'],
                    ],
                ],
                'images' => ['front' => 'pokemon-traditional-chinese-151-zh-hant-cardcorpus-zh-hant-pokemon-card-151-001-plain-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'zh-Hant', 'text' => '妙蛙種子']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'zh-Hant', 'text' => '在出生後的一段時間內，牠會吸收背上種子裡儲存著的營養成長。']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'zh-Hant', 'text' => 'Pokémon']]],
                            'regulation_mark' => ['status' => 'known', 'value' => 'G'],
                            'hp' => ['status' => 'known', 'value' => 70],
                            'stage' => ['status' => 'known', 'value' => [['language_code' => 'zh-Hant', 'text' => 'Basic']]],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'zh-Hant', 'text' => 'Grass']]],
                            'weakness' => ['status' => 'known', 'value' => [['type' => 'Fire', 'value' => '×2']]],
                            'retreat' => ['status' => 'known', 'value' => 2],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'attack',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'zh-Hant', 'text' => '寄生種子']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'zh-Hant', 'text' => '將這隻寶可夢恢復「20」HP。']],
                                    ],
                                    'cost' => [
                                        'status' => 'known',
                                        'value' => [
                                            ['kind' => 'resource', 'symbol' => 'Grass', 'quantity' => '1'],
                                            ['kind' => 'resource', 'symbol' => 'Colorless', 'quantity' => '1'],
                                        ],
                                    ],
                                    'value' => ['status' => 'known', 'value' => '20'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ],
    [
        'parent' => ['pokemon', 'simplified-chinese', 'collection-151-journey', 'zh-Hans'],
        'definitions' => [
            'pokemon-151-001' => $sharedDefinitions['pokemon-151-001'],
        ],
        'printings' => [
            'pokemon-simplified-chinese-collection-151-journey-zh-hans-cardcorpus-zh-hans-collect-151-001-non-holo' => [
                'number' => '001',
                'denominator' => '151',
                'rarity' => 'Common (C)',
                'name' => '妙蛙种子',
                'artist' => 'Yuu Nishida',
                'card' => 'pokemon-151-001',
                'traits' => ['finish' => 'Non-Holo'],
                'source_identity' => [
                    'provider' => 'cardcorpus',
                    'identifier' => 'cardcorpus:zh-hans/collect-151:001:non-holo',
                    'language_code' => 'zh-Hans',
                    'release' => 'collection-151-journey',
                    'finish' => 'non_holo',
                ],
                'sources' => [
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/zh-hans/collect-151.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'zh-Hans', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/text/zh-hans/collect-151.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'zh-Hans', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://img.cardcorpus.com/s1/960/02ebe1c00d33b7ab19a402d601dadc61.avif',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'zh-Hans', 'field' => 'printed_face'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/zh-hans/collect-151.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'zh-Hans', 'field' => 'finish'],
                    ],
                ],
                'images' => [
                    'front' => 'pokemon-simplified-chinese-collection-151-journey-zh-hans-cardcorpus-zh-hans-collect-151-001-non-holo-front',
                ],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'zh-Hans', 'text' => '妙蛙种子']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'zh-Hans', 'text' => '在出生后的一段时间内，它会吸收背上种子里储存着的营养成长。']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'zh-Hans', 'text' => 'Pokémon']]],
                            'regulation_mark' => ['status' => 'known', 'value' => 'G'],
                            'hp' => ['status' => 'known', 'value' => 70],
                            'stage' => ['status' => 'known', 'value' => [['language_code' => 'zh-Hans', 'text' => 'Basic']]],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'zh-Hans', 'text' => 'Grass']]],
                            'weakness' => ['status' => 'known', 'value' => [['type' => 'Fire', 'value' => '×2']]],
                            'retreat' => ['status' => 'known', 'value' => 2],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'attack',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'zh-Hans', 'text' => '寄生种子']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'zh-Hans', 'text' => '回复这只宝可梦「20」HP。']],
                                    ],
                                    'cost' => [
                                        'status' => 'known',
                                        'value' => [
                                            ['kind' => 'resource', 'symbol' => 'Grass', 'quantity' => '1'],
                                            ['kind' => 'resource', 'symbol' => 'Colorless', 'quantity' => '1'],
                                        ],
                                    ],
                                    'value' => ['status' => 'known', 'value' => '20'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ],
    [
        'parent' => ['pokemon', 'thai', '151', 'th'],
        'definitions' => [
            'pokemon-151-153' => [
                'name' => 'สแนชอาร์ม',
                'fields' => ['category' => 'Item', 'regulation_mark' => 'G'],
                'abilities' => [
                    'text-1' => [
                        'kind' => 'effect',
                        'reference_text' => 'ดูการ์ดบนมือฝ่ายตรงข้าม เลือกการ์ดโปเกมอน 1 ใบจากในนั้น ใส่กลับไปด้านล่างของสำรับการ์ดฝ่ายตรงข้าม',
                    ],
                    'text-2' => [
                        'kind' => 'rule',
                        'name' => 'กฎไอเท็ม',
                        'reference_text' => 'การ์ดไอเท็ม ใช้กี่ใบก็ได้ในเทิร์นฝ่ายเรา',
                    ],
                ],
                'reference_language' => 'th',
                'sources' => [
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/thai/pokemon-card-151.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'th', 'field' => 'printed_data'],
                    ],
                ],
            ],
        ],
        'printings' => [
            'pokemon-thai-151-th-cardcorpus-thai-pokemon-card-151-153-plain' => [
                'number' => '153',
                'denominator' => '165',
                'rarity' => 'Uncommon (U)',
                'name' => 'สแนชอาร์ม',
                'artist' => 'inose yukie',
                'card' => 'pokemon-151-153',
                'traits' => ['finish' => 'Non-Holo'],
                'source_identity' => [
                    'provider' => 'cardcorpus',
                    'identifier' => 'cardcorpus:thai/pokemon-card-151:153:plain',
                    'language_code' => 'th',
                    'release' => '151',
                    'finish' => 'non_holo',
                ],
                'sources' => [
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/thai/pokemon-card-151.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'th', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/text/thai/pokemon-card-151.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'th', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://img.cardcorpus.com/s1/960/62e28c4f3aaf24f6afe8e1dd113a24df.avif',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'th', 'field' => 'printed_face'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/thai/pokemon-card-151.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'th', 'field' => 'finish'],
                    ],
                ],
                'images' => ['front' => 'pokemon-thai-151-th-cardcorpus-thai-pokemon-card-151-153-plain-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'th', 'text' => 'สแนชอาร์ม']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'th', 'text' => 'Item']]],
                            'regulation_mark' => ['status' => 'known', 'value' => 'G'],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'effect',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'th',
                                                'text' => 'ดูการ์ดบนมือฝ่ายตรงข้าม เลือกการ์ดโปเกมอน 1 ใบจากในนั้น ใส่กลับไปด้านล่างของสำรับการ์ดฝ่ายตรงข้าม',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'rule',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'th', 'text' => 'กฎไอเท็ม']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'th', 'text' => 'การ์ดไอเท็ม ใช้กี่ใบก็ได้ในเทิร์นฝ่ายเรา']],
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
        'parent' => ['pokemon', 'indonesian', '151', 'id'],
        'definitions' => [
            'pokemon-151-001' => $sharedDefinitions['pokemon-151-001'],
        ],
        'printings' => [
            'pokemon-indonesian-151-id-cardcorpus-indonesian-pokemon-card-151-001-plain' => [
                'number' => '001',
                'denominator' => '165',
                'rarity' => 'Common (C)',
                'name' => 'Bulbasaur',
                'artist' => 'Yuu Nishida',
                'card' => 'pokemon-151-001',
                'traits' => ['finish' => 'Non-Holo'],
                'source_identity' => [
                    'provider' => 'cardcorpus',
                    'identifier' => 'cardcorpus:indonesian/pokemon-card-151:001:plain',
                    'language_code' => 'id',
                    'release' => '151',
                    'finish' => 'non_holo',
                ],
                'sources' => [
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/indonesian/pokemon-card-151.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'id', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/text/indonesian/pokemon-card-151.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'id', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://img.cardcorpus.com/s1/960/4d8d16f49e178b3aa674714d06d4d129.avif',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'id', 'field' => 'printed_face'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/indonesian/pokemon-card-151.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'id', 'field' => 'finish'],
                    ],
                ],
                'images' => ['front' => 'pokemon-indonesian-151-id-cardcorpus-indonesian-pokemon-card-151-001-plain-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'id', 'text' => 'Bulbasaur']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'id',
                                        'text' => 'Sesaat setelah dilahirkan, Bulbasaur menggunakan nutrisi yang terkandung dalam biji di punggungnya untuk tumbuh.',
                                    ],
                                ],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'id', 'text' => 'Pokémon']]],
                            'regulation_mark' => ['status' => 'known', 'value' => 'G'],
                            'hp' => ['status' => 'known', 'value' => 70],
                            'stage' => ['status' => 'known', 'value' => [['language_code' => 'id', 'text' => 'Basic']]],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'id', 'text' => 'Grass']]],
                            'weakness' => ['status' => 'known', 'value' => [['type' => 'Fire', 'value' => '×2']]],
                            'retreat' => ['status' => 'known', 'value' => 2],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'attack',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'id', 'text' => 'Bibit Parasit']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'id', 'text' => 'Pulihkan HP Pokémon ini sejumlah 20.']],
                                    ],
                                    'cost' => [
                                        'status' => 'known',
                                        'value' => [
                                            ['kind' => 'resource', 'symbol' => 'Grass', 'quantity' => '1'],
                                            ['kind' => 'resource', 'symbol' => 'Colorless', 'quantity' => '1'],
                                        ],
                                    ],
                                    'value' => ['status' => 'known', 'value' => '20'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ],
    [
        'parent' => ['pokemon', 'international', 'base-set', 'nl'],
        'definitions' => [
            'pokemon-base-set-94' => [
                'name' => 'Drankje',
                'fields' => ['category' => 'Trainer'],
                'abilities' => [
                    'text-1' => ['kind' => 'effect', 'reference_text' => 'Verwijder ten hoogste 2 schadetellers van 1 van je Pokémon.'],
                ],
                'reference_language' => 'nl',
                'sources' => [
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/dutch/base-set.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'nl', 'field' => 'printed_data'],
                    ],
                ],
            ],
        ],
        'printings' => [
            'pokemon-international-base-set-nl-cardcorpus-dutch-base-set-94-unlimited-non-holo' => [
                'number' => '94',
                'denominator' => '102',
                'rarity' => 'Common',
                'name' => 'Drankje',
                'artist' => 'Keiji Kinebuchi',
                'card' => 'pokemon-base-set-94',
                'traits' => ['finish' => 'Non-Holo'],
                'source_identity' => [
                    'provider' => 'cardcorpus',
                    'identifier' => 'cardcorpus:dutch/base-set:94:unlimited-non-holo',
                    'language_code' => 'nl',
                    'release' => 'base-set',
                    'finish' => 'non_holo',
                ],
                'sources' => [
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/dutch/base-set.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'nl', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://img.cardcorpus.com/s1/960/ab87f1a2febcd5b32af25dc6120753ff.avif',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'nl', 'field' => 'printed_face'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/dutch/base-set.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'nl', 'field' => 'finish'],
                    ],
                ],
                'images' => ['front' => 'pokemon-international-base-set-nl-cardcorpus-dutch-base-set-94-unlimited-non-holo-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'nl', 'text' => 'Drankje']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'nl', 'text' => 'Trainer']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'effect',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'nl',
                                                'text' => 'Verwijder ten hoogste 2 schadetellers van 1 van je Pokémon.',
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
        'parent' => ['pokemon', 'international', 'mysterious-treasures', 'pl'],
        'definitions' => [
            'pokemon-mysterious-treasures-114' => [
                'name' => 'Szybka piłka',
                'fields' => ['category' => 'Trener'],
                'abilities' => [
                    'text-1' => [
                        'kind' => 'effect',
                        'reference_text' => 'Odsłaniaj karty z talii, dopóki nie trafisz na Pokémona. Pokaż tego Pokémona przeciwnikowi i dodaj do kart trzymanych w ręku. Wtasuj pozostałe odsłonięte karty z powrotem do talii. (Jeśli nie udało się odsłonić Pokémona, wtasuj wszystkie odsłonięte karty z powrotem do talii).',
                    ],
                ],
                'reference_language' => 'pl',
                'sources' => [
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/polish/mysterious-treasures.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'pl', 'field' => 'printed_data'],
                    ],
                ],
            ],
        ],
        'printings' => [
            'pokemon-international-mysterious-treasures-pl-cardcorpus-polish-mysterious-treasures-114-non-holo' => [
                'number' => '114',
                'denominator' => '123',
                'rarity' => 'Uncommon',
                'name' => 'Szybka piłka',
                'artist' => 'Ryo Ueda',
                'card' => 'pokemon-mysterious-treasures-114',
                'traits' => ['finish' => 'Non-Holo'],
                'source_identity' => [
                    'provider' => 'cardcorpus',
                    'identifier' => 'cardcorpus:polish/mysterious-treasures:114:non-holo',
                    'language_code' => 'pl',
                    'release' => 'mysterious-treasures',
                    'finish' => 'non_holo',
                ],
                'sources' => [
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/polish/mysterious-treasures.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'pl', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://img.cardcorpus.com/s1/960/d531cf2ef01750c5a30a661e86c31026.avif',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'pl', 'field' => 'printed_face'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/polish/mysterious-treasures.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'pl', 'field' => 'finish'],
                    ],
                ],
                'images' => [
                    'front' => 'pokemon-international-mysterious-treasures-pl-cardcorpus-polish-mysterious-treasures-114-non-holo-front',
                ],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'pl', 'text' => 'Szybka piłka']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'pl', 'text' => 'Trener']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'effect',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'pl',
                                                'text' => 'Odsłaniaj karty z talii, dopóki nie trafisz na Pokémona. Pokaż tego Pokémona przeciwnikowi i dodaj do kart trzymanych w ręku. Wtasuj pozostałe odsłonięte karty z powrotem do talii. (Jeśli nie udało się odsłonić Pokémona, wtasuj wszystkie odsłonięte karty z powrotem do talii).',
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
        'parent' => ['pokemon', 'international', 'ancient-origins', 'ru'],
        'definitions' => [
            'pokemon-ancient-origins-72' => [
                'name' => 'Переработка Энергии',
                'fields' => ['category' => 'Предмет'],
                'abilities' => [
                    'text-1' => [
                        'kind' => 'effect',
                        'reference_text' => 'Перемести 5 карт базовой Энергии из твоих сброшенных карт в свою колоду и перетасуй её.',
                    ],
                    'text-2' => [
                        'kind' => 'rule',
                        'reference_text' => 'В свой ход (перед своей атакой), ты можешь использовать сколько угодно карт Предмета.',
                    ],
                ],
                'reference_language' => 'ru',
                'sources' => [
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/russian/ancient-origins.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'ru', 'field' => 'printed_data'],
                    ],
                ],
            ],
        ],
        'printings' => [
            'pokemon-international-ancient-origins-ru-cardcorpus-russian-ancient-origins-72-non-holo' => [
                'number' => '72',
                'denominator' => '98',
                'rarity' => 'Uncommon',
                'name' => 'Переработка Энергии',
                'artist' => 'Toyste Beach',
                'card' => 'pokemon-ancient-origins-72',
                'traits' => ['finish' => 'Non-Holo'],
                'source_identity' => [
                    'provider' => 'cardcorpus',
                    'identifier' => 'cardcorpus:russian/ancient-origins:72:non-holo',
                    'language_code' => 'ru',
                    'release' => 'ancient-origins',
                    'finish' => 'non_holo',
                ],
                'sources' => [
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/russian/ancient-origins.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'ru', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://img.cardcorpus.com/s1/960/e7197f059d9345cb21da164e9d89d31d.avif',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'ru', 'field' => 'printed_face'],
                    ],
                    [
                        'url' => 'https://pokemon.cardcorpus.com/v1/sets/russian/ancient-origins.json',
                        'organization' => 'CardCorpus',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'ru', 'field' => 'finish'],
                    ],
                ],
                'images' => [
                    'front' => 'pokemon-international-ancient-origins-ru-cardcorpus-russian-ancient-origins-72-non-holo-front',
                ],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'ru', 'text' => 'Переработка Энергии']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'ru', 'text' => 'Предмет']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'effect',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'ru',
                                                'text' => 'Перемести 5 карт базовой Энергии из твоих сброшенных карт в свою колоду и перетасуй её.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'rule',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'ru',
                                                'text' => 'В свой ход (перед своей атакой), ты можешь использовать сколько угодно карт Предмета.',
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
