<?php

// Observation values below are limited to short fields read on the physical
// examples or explicitly documented by their publisher. Abilities are summaries.
$source = static fn (string $url, string $organization, string $field, string $date = '2026-11-30'): array => [
    'url' => $url, 'organization' => $organization, 'kind' => 'publisher', 'accessed_on' => $date, 'scope' => ['field' => $field],
];
$cost = static fn (string $symbol, string $quantity = '1'): array => [
    ['kind' => 'resource', 'symbol' => $symbol, 'quantity' => $quantity, 'condition' => null],
];
$ability = static fn (string $kind, string $name, string $text, array $cost = []): array => [
    'kind' => $kind, 'name' => $name, 'reference_text' => $text, 'cost' => $cost,
];

$mewtwo = [
    $source('https://www.pokemon.com/uk/play-pokemon/regionals/2023/orlando/tcg-junior', 'The Pokémon Company International', 'references'),
    $source('https://assets.pokemon.com/assets/cms2/pdf/trading-card-game/rulebook/mew_rulebook_en.pdf', 'The Pokémon Company International', 'assembly'),
];
$meld = $source('https://magic.wizards.com/en/news/feature/the-brothers-war-mechanics', 'Wizards of the Coast', 'assembly');
$bro = $source('https://magic.wizards.com/en/news/feature/the-brothers-war-release-notes', 'Wizards of the Coast', 'reference_rules');
$somnophage = $source('https://media.wizards.com/2023/images/daily/en_600336507b.png', 'Wizards of the Coast', 'printed_snapshot');
$snow = $source('https://fftcg.square-enix-games.com/na/news/dreamlike-oceans-card-of-the-week-snow-28-031l', 'Square Enix', 'reference_rules_and_artwork_variants');
$nami = $source('https://en.onepiece-cardgame.com/cardlist/?freewords=OP01-016&search=true', 'Bandai', 'references_and_artwork_variants');
$namiErratum = $source('https://en.onepiece-cardgame.com/rules/errata_card/', 'Bandai', 'reference_rules');
$hyouzou = $source('https://en.onepiece-cardgame.com/cardlist/?series=569106', 'Bandai', 'printed_snapshot', '2026-12-01');
$hyouzouErratum = $source('https://en.onepiece-cardgame.com/rules/errata_card/', 'Bandai', 'types', '2026-12-01');

$data = [
    'mewtwo-v-union' => [
        'parent' => ['pokemon', 'international', 'swsh-black-star-promos', 'en'],
        'definitions' => [
            'mewtwo-v-union' => [
                'name' => 'Mewtwo V-UNION', 'sources' => $mewtwo,
                'parts' => [
                    'combined' => ['fields' => ['category' => 'Pokémon V-UNION', 'types' => ['Psychic'], 'hp' => 310],
                        'abilities' => ['assembly' => $ability('rule', 'V-UNION', 'Once per game per name, combine the four pieces from the discard pile to play Mewtwo V-UNION.')]],
                ],
            ],
        ],
        'printings' => [],
        'assembly' => ['key' => 'mewtwo-v-union', 'name' => 'Mewtwo V-UNION', 'profile' => 'v_union', 'result' => 'mewtwo-v-union',
            'members' => [], 'sources' => $mewtwo],
    ],
    [
        'parent' => ['magic', 'international', 'the-brothers-war', 'en'],
        'definitions' => [
            'urza-lord-protector' => [
                'name' => 'Urza, Lord Protector', 'sources' => [$bro, $meld],
                'fields' => ['mana_cost' => [...$cost('Generic'), ...$cost('W'), ...$cost('U')], 'mana_value' => '3', 'types' => ['Creature'],
                    'supertypes' => ['Legendary'], 'subtypes' => ['Human', 'Artificer'], 'power' => '2', 'toughness' => '4'],
                'abilities' => [
                    'discount' => $ability('static', 'Cost reduction', 'Your artifact, instant and sorcery spells each cost one less generic mana.'),
                    'meld' => $ability('activated', 'Meld', 'As a sorcery, meld Urza with The Mightstone and Weakstone if you own and control both.', $cost('Generic', '7')),
                ],
            ],
            'mightstone-and-weakstone' => [
                'name' => 'The Mightstone and Weakstone', 'sources' => [$bro, $meld],
                'fields' => ['mana_cost' => $cost('Generic', '5'), 'mana_value' => '5', 'types' => ['Artifact'], 'supertypes' => ['Legendary'], 'subtypes' => ['Powerstone']],
                'abilities' => [
                    'entry-choice' => $ability('triggered', 'On entry', 'Choose to draw two cards or give a target creature −5/−5 this turn.'),
                    'mana' => $ability('activated', 'Mana', 'Tap to add two colorless mana restricted from casting nonartifact spells.'),
                ],
            ],
            'urza-planeswalker' => [
                'name' => 'Urza, Planeswalker', 'sources' => [$bro, $meld],
                'parts' => [
                    'combined' => ['fields' => ['colors' => ['White', 'Blue'], 'types' => ['Planeswalker'], 'supertypes' => ['Legendary'], 'subtypes' => ['Urza'], 'loyalty' => '7'],
                        'abilities' => [
                            'loyalty' => $ability('static', 'Loyalty abilities', 'Urza can activate two loyalty abilities each turn.'),
                            'loyalty-discount' => $ability('loyalty', 'Spell discount', 'This turn, pay two less generic mana for each artifact, instant or sorcery spell you cast. You also gain 2 life.') + ['value' => '+2'],
                            'loyalty-draw' => $ability('loyalty', 'Draw and discard', 'Draw two cards from your library, then discard one card.') + ['value' => '+1'],
                            'loyalty-soldiers' => $ability('loyalty', 'Create Soldiers', 'Make a pair of colorless 1/1 Soldier tokens, each an artifact creature.') + ['value' => '0'],
                            'loyalty-exile' => $ability('loyalty', 'Exile a permanent', 'Exile the targeted permanent, which must be a nonland.') + ['value' => '−3'],
                            'loyalty-destruction' => $ability('loyalty', 'Protect and destroy', 'Your artifacts and planeswalkers become indestructible for the rest of the turn. Then destroy every nonland permanent.') + ['value' => '−10'],
                        ]],
                ],
            ],
        ],
        'printings' => [
            'urza-lord-protector' => ['number' => '225', 'denominator' => '287', 'namespace' => 'BRO', 'rarity' => 'Mythic Rare',
                'sources' => [$source('https://media.wizards.com/2022/bro/en_cQkJkCI9e3.png', 'Wizards of the Coast', 'printed_snapshot'), $meld],
                'faces' => [
                    'front' => ['urza-lord-protector/main' => ['fields' => ['name' => 'Urza, Lord Protector', 'power' => '2', 'toughness' => '4']]],
                    'back' => ['urza-planeswalker/combined' => ['fragment' => 'top']],
                ]],
            'mightstone-and-weakstone' => ['number' => '238', 'denominator' => '287', 'namespace' => 'BRO', 'rarity' => 'Rare',
                'sources' => [$source('https://media.wizards.com/2022/bro/en_eF75wA3XoR.png', 'Wizards of the Coast', 'printed_snapshot'), $meld],
                'faces' => [
                    'front' => ['mightstone-and-weakstone/main' => ['fields' => ['name' => 'The Mightstone and Weakstone']]],
                    'back' => ['urza-planeswalker/combined' => ['fragment' => 'bottom']],
                ]],
        ],
        'assembly' => ['key' => 'urza-meld', 'name' => 'Urza, Planeswalker', 'profile' => 'custom', 'result' => 'urza-planeswalker',
            'members' => ['top' => ['urza-lord-protector', 'back', 'urza-planeswalker/combined'], 'bottom' => ['mightstone-and-weakstone', 'back', 'urza-planeswalker/combined']],
            'sources' => [$meld, $bro]],
    ],
    [
        'parent' => ['magic', 'international', 'wilds-of-eldraine', 'en'],
        'definitions' => [
            'cruel-somnophage' => ['name' => 'Cruel Somnophage', 'sources' => [$somnophage,
                $source('https://magic.wizards.com/en/news/announcements/a-first-look-at-wilds-of-eldraine', 'Wizards of the Coast', 'reference_rules')],
                'parts' => [
                    'main' => ['fields' => ['mana_cost' => [...$cost('Generic'), ...$cost('B')], 'mana_value' => '2', 'types' => ['Creature'],
                        'subtypes' => ['Nightmare'], 'power' => '*', 'toughness' => '*'],
                        'abilities' => ['size' => $ability('static', 'Power and toughness', 'Its power and toughness each equal the number of creature cards across all graveyards.')]],
                    'adventure' => ['name' => "Can't Wake Up", 'role' => 'adventure',
                        'fields' => ['mana_cost' => [...$cost('Generic'), ...$cost('U')], 'mana_value' => '2', 'types' => ['Sorcery'], 'subtypes' => ['Adventure']],
                        'abilities' => ['mill' => $ability('effect', 'Mill', 'The target player mills four cards. Normal Adventure exile and casting rules apply.')]],
                ]],
        ],
        'printings' => ['cruel-somnophage' => ['number' => '0222', 'namespace' => 'WOE', 'rarity' => 'Rare', 'artist' => 'Jason A. Engle',
            'faces' => ['front' => [
                'cruel-somnophage/main' => ['fields' => ['name' => 'Cruel Somnophage', 'types' => 'Creature — Nightmare', 'power' => '*', 'toughness' => '*']],
                'cruel-somnophage/adventure' => ['fields' => ['name' => "Can't Wake Up", 'types' => 'Sorcery — Adventure']],
            ]]]],
    ],
    'raging-onslaught' => [
        'parent' => ['flesh-and-blood', 'international', 'welcome-to-rathe', 'en'],
        'definitions' => [], 'printings' => [],
        'families' => [['raging-onslaught-red', 'raging-onslaught-yellow'], ['raging-onslaught-red', 'raging-onslaught-blue']],
    ],
    'ada-lovelace' => [
        'parent' => ['altered', 'international', 'beyond-the-gates', 'fr'],
        'definitions' => [], 'printings' => [],
        'families' => [['ada-lovelace-common', 'ada-lovelace-rare']],
    ],
    [
        'parent' => ['lorcana', 'international', 'first-chapter', 'en'],
        'definitions' => [
            'elsa-spirit-of-winter' => ['name' => 'Elsa', 'subtitle' => 'Spirit of Winter',
                'sources' => [$source('https://cards.disneylorcana.com/en-US/?cardId=207', 'Ravensburger', 'printed_snapshot_and_reference_rules')],
                'fields' => ['category' => 'Character', 'inks' => ['Amethyst'], 'cost' => $cost('Ink', '8'), 'inkable' => false,
                    'classifications' => ['Floodborn', 'Hero', 'Queen', 'Sorcerer'], 'strength' => 4, 'willpower' => 6, 'lore' => 3, 'alternate_cost' => $cost('Ink', '6')],
                'abilities' => [
                    'shift' => $ability('alternate_cost', 'Shift', 'Pay six ink to play Elsa on top of a character named Elsa.', $cost('Ink', '6')),
                    'freeze' => $ability('effect', 'On entry', 'Exert up to two chosen characters. They stay exerted at the start of their next turn.'),
                ]],
        ],
        'printings' => ['elsa-enchanted' => ['card' => 'elsa-spirit-of-winter', 'name' => 'Elsa — Spirit of Winter (Enchanted)',
            'number' => '207', 'denominator' => '204', 'rarity' => 'Enchanted', 'artist' => 'Matthew Robert Davies',
            'observation' => ['fields' => ['name' => 'Elsa', 'subtitle' => 'Spirit of Winter', 'inkable' => false, 'strength' => 4, 'willpower' => 6, 'lore' => 3], 'absent' => ['flavor_text']]]],
    ],
    [
        'parent' => ['final-fantasy-tcg', 'opus', 'dreamlike-oceans', 'en'],
        'definitions' => [
            'snow' => ['name' => 'Snow', 'sources' => [$snow],
                'fields' => ['elements' => ['Ice'], 'cp_cost' => $cost('CP', '5'), 'category' => 'Forward', 'universe_categories' => ['XIII'], 'power' => '8000'],
                'abilities' => ['choice' => $ability('ability', 'On entry or attack', 'Choose up to two options: dull and freeze a character, look at two cards and keep a XIII card while discarding the rest, or reduce the next XIII card’s cost by two this turn.')]],
        ],
        'printings' => [
            'snow-standard' => ['card' => 'snow', 'name' => 'Snow (Standard)', 'number' => '28-031L', 'rarity' => 'Legend', 'artist' => 'Toshitaka Matsuda'],
            'snow-full-art' => ['card' => 'snow', 'name' => 'Snow (Full Art)', 'number' => '28-031L', 'rarity' => 'Legend', 'artist' => 'Toshitaka Matsuda'],
        ],
    ],
    [
        'parent' => ['naruto-mythos', 'international', 'konoha-shido', 'en'],
        'definitions' => [
            'naruto-uzumaki-believe-it' => ['name' => 'Naruto Uzumaki', 'subtitle' => 'Believe it!',
                'sources' => [
                    $source('https://irp.cdn-website.com/99e556bf/dms3rep/multi/opt/108_R_ART_Naruto_Shadow_Clone-483h.webp', 'Cicaboom', 'printed_snapshot'),
                    $source('https://irp.cdn-website.com/99e556bf/files/uploaded/Naruto_TCG_Collection_Guide_EN.pdf', 'Cicaboom', 'printing_traits'),
                ],
                'fields' => ['chakra' => 5, 'power' => '5', 'affiliations' => ['Leaf Village'], 'traits' => ['Team 7', 'Jutsu']],
                'abilities' => [
                    'main' => $ability('main', 'Main', 'Turn an enemy character in the mission face down if its Power is 3 or less.'),
                    'upgrade' => $ability('upgrade', 'Upgrade Main', 'Turn such a character face down and gain Powerup equal to its Power.'),
                ]],
        ],
        'printings' => ['naruto-uzumaki-believe-it' => ['name' => 'Naruto Uzumaki — Believe it!', 'number' => '108/130 A', 'rarity' => 'Rare ART',
            'traits' => ['finish' => 'Holographic', 'texture' => 'Micro-engraving', 'stamp' => '1st Edition'],
            'observation' => ['fields' => ['name' => 'Naruto Uzumaki', 'subtitle' => 'Believe it!', 'chakra' => 5, 'power' => '5']]]],
    ],
    [
        'parent' => ['riftbound', 'international', 'radiance', 'en'],
        'definitions' => [
            'ahri-confident' => ['name' => 'Ahri, Confident',
                'sources' => [$source('https://playriftbound.com/en-us/card-gallery/', 'Riot Games', 'printed_snapshot_and_reference_rules')],
                'fields' => ['category' => 'Unit / Champion', 'domains' => ['Calm'], 'energy' => 4, 'power_cost' => $cost('Calm'), 'might' => 4, 'tags' => ['Ahri', 'Ionia']],
                'abilities' => [
                    'disarm' => $ability('keyword', 'Disarm', 'On attack, reduce an enemy unit’s Might by one.'),
                    'might' => $ability('effect', 'Might gain', 'Reducing an enemy unit’s Might here gives Ahri one Might for this turn.'),
                ]],
        ],
        'printings' => ['ahri-confident' => ['number' => 'RAD-038', 'denominator' => '167', 'rarity' => 'Rare', 'artist' => 'Naifan Zhang',
            'observation' => ['fields' => ['name' => 'Ahri, Confident', 'energy' => 4, 'might' => 4]]]],
    ],
    [
        'parent' => ['yu-gi-oh', 'tcg', 'darkwing-blast', 'en'],
        'definitions' => [
            'kashtira-fenrir' => ['name' => 'Kashtira Fenrir',
                'sources' => [$source('https://www.db.yugioh-card.com/yugiohdb/card_search.action?cid=17768&ope=2&request_locale=en', 'Konami', 'printed_snapshot_and_reference_rules')],
                'fields' => ['category' => 'Monster', 'attribute' => 'EARTH', 'types' => ['Psychic', 'Effect'], 'level' => 7, 'atk' => '2400', 'def' => '2400'],
                'abilities' => [
                    'summon' => $ability('summoning', 'Special Summon', 'Special Summon it from your hand when you control no monsters.'),
                    'search' => $ability('effect', 'Search', 'Once per turn, search your Deck for a Kashtira monster.'),
                    'banish' => $ability('effect', 'Banish', 'Once per turn outside the Damage Step, when it declares an attack or an opposing monster activates its effect, banish a face-up opposing card face down.'),
                ]],
        ],
        'printings' => ['kashtira-fenrir' => ['number' => 'DABL-EN012', 'rarity' => 'Ultra Rare',
            'observation' => ['fields' => ['name' => 'Kashtira Fenrir', 'attribute' => 'EARTH', 'types' => 'Psychic / Effect', 'level' => 7, 'atk' => '2400', 'def' => '2400']]]],
    ],
    [
        'parent' => ['star-wars-unlimited', 'international', 'spark-of-rebellion', 'en'],
        'definitions' => [
            'luke-skywalker' => ['name' => 'Luke Skywalker', 'subtitle' => 'Faithful Friend',
                'sources' => [$source('https://starwarsunlimited.com/cards?searchTerm=Luke+Skywalker&cid=2579145458', 'Fantasy Flight Games', 'printed_snapshot_and_reference_rules')],
                'parts' => [
                    'leader' => ['role' => 'leader', 'fields' => ['category' => 'Leader', 'aspects' => ['Vigilance', 'Heroism'], 'traits' => ['Force', 'Rebel']],
                        'abilities' => [
                            'action' => $ability('leader', 'Action', 'Pay one resource and exhaust Luke to shield a Heroism unit played this phase.', $cost('Resource')),
                            'deploy' => $ability('deploy', 'Epic Action', 'Deploy Luke once you control at least six resources.'),
                        ]],
                    'deployed' => ['role' => 'deployed', 'fields' => ['category' => 'Leader Unit', 'aspects' => ['Vigilance', 'Heroism'], 'traits' => ['Force', 'Rebel'],
                        'arena' => 'Ground', 'cost' => $cost('Resource', '6'), 'power' => '4', 'hp' => 7],
                        'abilities' => ['shield' => $ability('ability', 'On Attack', 'You may give another unit a Shield token.')]],
                ]],
        ],
        'printings' => ['luke-skywalker' => ['name' => 'Luke Skywalker — Faithful Friend', 'number' => '005', 'denominator' => '252',
            'rarity' => 'Special', 'artist' => 'Borja Pindado', 'faces' => [
                'front' => ['luke-skywalker/leader' => ['fields' => ['name' => 'Luke Skywalker', 'subtitle' => 'Faithful Friend']]],
                'back' => ['luke-skywalker/deployed' => ['fields' => ['name' => 'Luke Skywalker', 'power' => '4', 'hp' => 7]]],
            ]]],
    ],
    [
        'parent' => ['one-piece', 'international', 'romance-dawn', 'en'],
        'definitions' => [
            'nami' => ['name' => 'Nami', 'sources' => [$nami, $namiErratum],
                'fields' => ['category' => 'Character', 'colors' => ['Red'], 'cost' => $cost('DON!!'), 'power' => '2000', 'counter' => 1000,
                    'attributes' => ['Special'], 'types' => ['Straw Hat Crew']],
                'abilities' => ['search' => $ability('effect', 'On Play', 'Look at the top five cards. You may keep a Straw Hat Crew card other than Nami. Put the rest on the bottom in any order.')]],
        ],
        'printings' => [
            'nami-standard' => ['card' => 'nami', 'name' => 'Nami (Standard)', 'number' => 'OP01-016', 'rarity' => 'Rare', 'sources' => [$nami]],
            'nami-parallel' => ['card' => 'nami', 'name' => 'Nami (Parallel)', 'number' => 'OP01-016', 'rarity' => 'Rare', 'sources' => [$nami]],
        ],
    ],
    [
        'parent' => ['one-piece', 'international', 'wings-of-the-captain', 'en'],
        'definitions' => [
            'hyouzou' => ['name' => 'Hyouzou', 'sources' => [$hyouzou, $hyouzouErratum],
                'fields' => ['category' => 'Character', 'colors' => ['Green'], 'cost' => $cost('DON!!', '4'), 'power' => '6000',
                    'attributes' => ['Slash'], 'types' => ['Merfolk']],
                'abilities' => ['main' => $ability('effect', 'Activate: Main', 'Once per turn, rest up to one opposing character of cost four or less, give Hyouzou +1000 power this turn, then take your top Life card into hand.')]],
        ],
        'printings' => ['hyouzou' => ['number' => 'OP06-034', 'rarity' => 'Uncommon', 'sources' => [$hyouzou, $hyouzouErratum],
            'observation' => ['fields' => ['name' => 'Hyouzou', 'types' => 'Fish-Man', 'power' => '6000'], 'absent' => ['counter']]]],
    ],
    [
        'parent' => ['cyberpunk', 'international', 'welcome-to-night-city', 'en'],
        'definitions' => [
            'floor-it' => ['name' => 'Floor It', 'sources' => [$source('https://cyberpunktcg.com/cards/floor-it', 'WeirdCo', 'retail_printing_and_reference_rules')],
                'fields' => ['category' => 'Program', 'tags' => ['Merc', 'Quickhack'], 'cost' => $cost('Resource'), 'ram' => 1],
                'abilities' => ['quick' => $ability('effect', 'Quick', 'An opposing unit loses one power this turn, then you draw a card.')]],
        ],
        'printings' => ['floor-it' => ['number' => '132', 'rarity' => 'Common', 'artist' => 'DOFRESH',
            'observation' => ['fields' => ['name' => 'Floor It', 'ram' => 1]]]],
    ],
];

foreach (['top-left' => 'SWSH159', 'top-right' => 'SWSH160', 'bottom-left' => 'SWSH161', 'bottom-right' => 'SWSH162'] as $slot => $number) {
    $key = 'mewtwo-v-union-'.$slot;
    $part = 'mewtwo-v-union/combined';
    $data['mewtwo-v-union']['printings'][$key] = ['card' => 'mewtwo-v-union', 'group' => $key, 'name' => 'Mewtwo V-UNION — '.$number,
        'object_type' => 'fragment', 'number' => $number, 'faces' => ['front' => [$part => ['fragment' => $slot]]]];
    $data['mewtwo-v-union']['assembly']['members'][$slot] = [$key, 'front', $part];
}

foreach ([
    'red' => [1, '7', 'WTR188-C', '301', 'd0cdf615ca27620389957d42'],
    'yellow' => [2, '6', 'WTR189-C', '302', '24b5975f14ddbfc8f8dadf43'],
    'blue' => [3, '5', 'WTR190-C', '303', 'e8b335d3a9dbe48b657ddc76'],
] as $color => [$pitch, $power, $number, $id, $scan]) {
    $key = 'raging-onslaught-'.$color;
    $data['raging-onslaught']['definitions'][$key] = [
        'name' => 'Raging Onslaught', 'sources' => [
            $source("https://judge.fabtcg.com/cards/detail/$id/", 'Legend Story Studios', 'reference_rules'),
            $source("https://judge.fabtcg.com/media/cards/cardvault-$scan.webp", 'Legend Story Studios', 'printed_snapshot'),
        ],
        'fields' => ['classes' => ['Generic'], 'category' => 'Action', 'types' => ['Attack'], 'pitch' => $pitch,
            'cost' => $cost('Resource', '3'), 'power' => $power, 'defense' => '3'],
    ];
    $data['raging-onslaught']['printings'][$key] = ['name' => 'Raging Onslaught ('.ucfirst($color).')', 'number' => $number,
        'rarity' => 'Common', 'artist' => 'Nathaniel Himawan',
        'observation' => ['fields' => ['name' => 'Raging Onslaught', 'pitch' => $pitch, 'power' => $power, 'defense' => '3'], 'blocks' => 'absent']];
}

foreach ([
    'common' => ['Commune', 'C', 3, 'ALT_CORE_B_AX_13_C', 'Vous pouvez placer une carte de votre main en Réserve. Si c’était un Permanent, piochez une carte.'],
    'rare' => ['Rare', 'R', 2, 'ALT_CORE_B_AX_13_R1', 'Vous pouvez placer une carte de votre main en Réserve pour piocher une carte.'],
] as $variant => [$rarity, $mark, $mountain, $identifier, $effect]) {
    $key = 'ada-lovelace-'.$variant;
    $data['ada-lovelace']['definitions'][$key] = [
        'name' => 'Ada Lovelace', 'sources' => [$source("https://www.altered.gg/fr-fr/cards/$identifier", 'Equinox', 'printed_snapshot_and_reference_rules')],
        'external_references' => [['kind' => 'publisher-database', 'identifier' => $identifier]],
        'fields' => ['faction' => 'Axiom', 'category' => 'Personnage', 'types' => ['Ingénieur'], 'hand_cost' => $cost('Mana', '2'),
            'reserve_cost' => $cost('Mana', '2'), 'forest' => 1, 'mountain' => $mountain, 'water' => 1],
        'abilities' => ['reserve' => $ability('reserve', 'Jouée depuis la Réserve', $effect)],
    ];
    $data['ada-lovelace']['printings'][$key] = ['name' => "Ada Lovelace ($rarity)", 'number' => '006', 'namespace' => 'BTG', 'rarity' => "$rarity ($mark)",
        'observation' => ['fields' => ['name' => 'Ada Lovelace', 'forest' => 1, 'mountain' => $mountain, 'water' => 1]]];
}

return array_values($data);
