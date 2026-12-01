<?php

// Définitions mécaniques réutilisées dans plusieurs éditions de ce jeu.
$sharedDefinitions = [
    'one-piece-op09-001' => [
        'name' => 'Shanks',
        'fields' => [
            'category' => 'LEADER',
            'types' => ['The Four Emperors', 'Red-Haired Pirates'],
            'colors' => ['Red'],
            'attributes' => ['Slash'],
            'life' => 5,
            'power' => '5000',
        ],
        'abilities' => [
            'text-1' => [
                'kind' => 'effect',
                'reference_text' => '[Once Per Turn] This effect can be activated when your opponent attacks. Give up to 1 of your opponent\'s Leader or Character cards −1000 power during this turn.',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://en.onepiece-cardgame.com/cardlist/?series=569109',
                'organization' => 'Bandai',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'card_gallery'],
            ],
        ],
    ],
    'one-piece-op09-002' => [
        'name' => 'Uta',
        'fields' => [
            'category' => 'CHARACTER',
            'types' => ['FILM'],
            'colors' => ['Red'],
            'attributes' => ['Special'],
            'cost' => [['kind' => 'resource', 'symbol' => 'DON!!', 'quantity' => '1']],
            'power' => '2000',
            'counter' => 1000,
        ],
        'abilities' => [
            'text-1' => [
                'kind' => 'effect',
                'reference_text' => '[On Play] Look at 5 cards from the top of your deck; reveal up to 1 {Red-Haired Pirates} type card and add it to your hand. Then, place the rest at the bottom of your deck in any order.',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://en.onepiece-cardgame.com/cardlist/?series=569109',
                'organization' => 'Bandai',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'card_gallery'],
            ],
        ],
    ],
    'one-piece-op09-004' => [
        'name' => 'Shanks',
        'fields' => [
            'category' => 'CHARACTER',
            'types' => ['The Four Emperors', 'Red-Haired Pirates'],
            'colors' => ['Red'],
            'attributes' => ['Slash'],
            'cost' => [['kind' => 'resource', 'symbol' => 'DON!!', 'quantity' => '10']],
            'power' => '12000',
        ],
        'abilities' => [
            'text-1' => [
                'kind' => 'effect',
                'reference_text' => "Give all of your opponent's Characters −1000 power.\n[Rush] (This card can attack on the turn in which it is played.)",
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://en.onepiece-cardgame.com/cardlist/?series=569109',
                'organization' => 'Bandai',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'card_gallery'],
            ],
        ],
    ],
    'one-piece-op09-009' => [
        'name' => 'Benn.Beckman',
        'fields' => [
            'category' => 'CHARACTER',
            'types' => ['Red-Haired Pirates'],
            'colors' => ['Red'],
            'attributes' => ['Ranged'],
            'cost' => [['kind' => 'resource', 'symbol' => 'DON!!', 'quantity' => '7']],
            'power' => '7000',
            'counter' => 1000,
        ],
        'abilities' => [
            'text-1' => [
                'kind' => 'effect',
                'reference_text' => '[On Play] Trash up to 1 of your opponent\'s Characters with 6000 power or less.',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://en.onepiece-cardgame.com/cardlist/?series=569109',
                'organization' => 'Bandai',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'card_gallery'],
            ],
        ],
    ],
    'one-piece-op09-014' => [
        'name' => 'Limejuice',
        'fields' => [
            'category' => 'CHARACTER',
            'types' => ['Red-Haired Pirates'],
            'colors' => ['Red'],
            'attributes' => ['Special'],
            'cost' => [['kind' => 'resource', 'symbol' => 'DON!!', 'quantity' => '3']],
            'power' => '3000',
            'counter' => 2000,
        ],
        'abilities' => [
            'text-1' => [
                'kind' => 'effect',
                'reference_text' => '[On Play] Your opponent cannot activate up to 1 [Blocker] Character that has 4000 power or less during this turn.',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://en.onepiece-cardgame.com/cardlist/?series=569109',
                'organization' => 'Bandai',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'card_gallery'],
            ],
        ],
    ],
    'one-piece-op09-018' => [
        'name' => 'Get Out of Here!',
        'fields' => [
            'category' => 'EVENT',
            'types' => ['Red-Haired Pirates'],
            'colors' => ['Red'],
            'cost' => [['kind' => 'resource', 'symbol' => 'DON!!', 'quantity' => '3']],
        ],
        'abilities' => [
            'text-1' => [
                'kind' => 'effect',
                'reference_text' => '[Main] K.O. up to 2 of your opponent\'s Characters with a total power of 4000 or less.',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://en.onepiece-cardgame.com/cardlist/?series=569109',
                'organization' => 'Bandai',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'card_gallery'],
            ],
        ],
    ],
    'one-piece-op09-019' => [
        'name' => 'Nobody Hurts a Friend of Mine!!!!',
        'fields' => [
            'category' => 'EVENT',
            'types' => ['Red-Haired Pirates'],
            'colors' => ['Red'],
            'cost' => [['kind' => 'resource', 'symbol' => 'DON!!', 'quantity' => '2']],
        ],
        'abilities' => [
            'text-1' => [
                'kind' => 'effect',
                'reference_text' => '[Main] If your Leader has the {Red-Haired Pirates} type, give up to 1 of your opponent\'s Characters −3000 power during this turn. Then, if your opponent has a Character with 5000 or more power, draw 1 card.',
            ],
            'text-2' => ['kind' => 'trigger', 'reference_text' => '[Trigger] Draw 1 card.'],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://en.onepiece-cardgame.com/cardlist/?series=569109',
                'organization' => 'Bandai',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'card_gallery'],
            ],
        ],
    ],
    'one-piece-op09-020' => [
        'name' => 'Come On!! We\'ll Fight You!!',
        'fields' => [
            'category' => 'EVENT',
            'types' => ['The Four Emperors', 'Red-Haired Pirates'],
            'colors' => ['Red'],
            'cost' => [['kind' => 'resource', 'symbol' => 'DON!!', 'quantity' => '1']],
        ],
        'abilities' => [
            'text-1' => [
                'kind' => 'effect',
                'reference_text' => '[Main] Look at 5 cards from the top of your deck; reveal up to 1 {Red-Haired Pirates} type card other than [Come On!! We\'ll Fight You!!] and add it to your hand. Then, place the rest at the bottom of your deck in any order.',
            ],
            'text-2' => ['kind' => 'trigger', 'reference_text' => '[Trigger] Draw 1 card.'],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://en.onepiece-cardgame.com/cardlist/?series=569109',
                'organization' => 'Bandai',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'card_gallery'],
            ],
        ],
    ],
    'one-piece-op09-022' => [
        'name' => 'Lim',
        'fields' => [
            'category' => 'LEADER',
            'types' => ['ODYSSEY'],
            'colors' => ['Green', 'Purple'],
            'attributes' => ['Wisdom'],
            'life' => 4,
            'power' => '5000',
        ],
        'abilities' => [
            'text-1' => [
                'kind' => 'effect',
                'reference_text' => "Your Character cards are played rested.\n[Activate: Main] [Once Per Turn] You may rest 3 of your DON!! cards: Add up to 1 DON!! card from your DON!! deck and rest it, and play up to 1 {ODYSSEY} type Character card with a cost of 5 or less from your hand.",
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://en.onepiece-cardgame.com/cardlist/?series=569109',
                'organization' => 'Bandai',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'card_gallery'],
            ],
        ],
    ],
    'one-piece-op09-023' => [
        'name' => 'Adio',
        'fields' => [
            'category' => 'CHARACTER',
            'types' => ['ODYSSEY'],
            'colors' => ['Green'],
            'attributes' => ['Special'],
            'cost' => [['kind' => 'resource', 'symbol' => 'DON!!', 'quantity' => '9']],
            'power' => '9000',
        ],
        'abilities' => [
            'text-1' => [
                'kind' => 'effect',
                'reference_text' => "[On Play] If your Leader has the {ODYSSEY} type, set up to 3 of your DON!! cards as active.\n[On Your Opponent's Attack] [Once Per Turn] You may rest 1 of your DON!! cards: Up to 1 of your Leader or Character cards gains +2000 power during this battle.",
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://en.onepiece-cardgame.com/cardlist/?series=569109',
                'organization' => 'Bandai',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'card_gallery'],
            ],
        ],
    ],
    'one-piece-op09-034' => [
        'name' => 'Perona',
        'fields' => [
            'category' => 'CHARACTER',
            'types' => ['Muggy Kingdom', 'Thriller Bark Pirates'],
            'colors' => ['Green'],
            'attributes' => ['Special'],
            'cost' => [['kind' => 'resource', 'symbol' => 'DON!!', 'quantity' => '1']],
            'power' => '2000',
            'counter' => 2000,
        ],
        'abilities' => [
            'text-1' => [
                'kind' => 'effect',
                'reference_text' => '[On Play] Look at 5 cards from the top of your deck; reveal up to 1 [Dracule Mihawk] or {Thriller Bark Pirates} type card and add it to your hand. Then, place the rest at the bottom of your deck in any order and trash 1 card from your hand.',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://en.onepiece-cardgame.com/cardlist/?series=569109',
                'organization' => 'Bandai',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'card_gallery'],
            ],
        ],
    ],
    'one-piece-op09-037' => [
        'name' => 'Lim',
        'fields' => [
            'category' => 'CHARACTER',
            'types' => ['ODYSSEY'],
            'colors' => ['Green'],
            'attributes' => ['Wisdom'],
            'cost' => [['kind' => 'resource', 'symbol' => 'DON!!', 'quantity' => '3']],
            'power' => '5000',
        ],
        'abilities' => [
            'text-1' => [
                'kind' => 'effect',
                'reference_text' => "[On Play] Look at 5 cards from the top of your deck; reveal up to 1 {ODYSSEY} type card other than [Lim] and add it to your hand. Then, place the rest at the bottom of your deck in any order.\n[End of Your Turn] If you have 3 or more rested Characters, set this Character as active.",
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://en.onepiece-cardgame.com/cardlist/?series=569109',
                'organization' => 'Bandai',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'card_gallery'],
            ],
        ],
    ],
    'one-piece-op09-051' => [
        'name' => 'Buggy',
        'fields' => [
            'category' => 'CHARACTER',
            'types' => ['The Four Emperors', 'Cross Guild'],
            'colors' => ['Blue'],
            'attributes' => ['Slash'],
            'cost' => [['kind' => 'resource', 'symbol' => 'DON!!', 'quantity' => '10']],
            'power' => '12000',
        ],
        'abilities' => [
            'text-1' => [
                'kind' => 'effect',
                'reference_text' => '[On Play] Place up to 1 of your opponent\'s Characters at the bottom of the owner\'s deck. Then, if you do not have 5 Characters with a cost of 5 or more, place this Character at the bottom of the owner\'s deck.',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://en.onepiece-cardgame.com/cardlist/?series=569109',
                'organization' => 'Bandai',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'card_gallery'],
            ],
        ],
    ],
    'one-piece-op09-061' => [
        'name' => 'Monkey.D.Luffy',
        'fields' => [
            'category' => 'LEADER',
            'types' => ['The Four Emperors', 'Straw Hat Crew'],
            'colors' => ['Purple', 'Black'],
            'attributes' => ['Strike'],
            'life' => 4,
            'power' => '5000',
        ],
        'abilities' => [
            'text-1' => [
                'kind' => 'effect',
                'reference_text' => "[DON!! x1] All of your Characters gain +1 cost.\n[Your Turn] [Once Per Turn] When 2 or more DON!! cards on your field are returned to your DON!! deck, add up to 1 DON!! card from your DON!! deck and set it as active, and add up to 1 additional DON!! card and rest it.",
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://en.onepiece-cardgame.com/cardlist/?series=569109',
                'organization' => 'Bandai',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'card_gallery'],
            ],
        ],
    ],
    'one-piece-op09-081' => [
        'name' => 'Marshall.D.Teach',
        'fields' => [
            'category' => 'LEADER',
            'types' => ['The Four Emperors', 'Blackbeard Pirates'],
            'colors' => ['Black'],
            'attributes' => ['Special'],
            'life' => 5,
            'power' => '5000',
        ],
        'abilities' => [
            'text-1' => [
                'kind' => 'effect',
                'reference_text' => "Your [On Play] effects are negated.\n[Activate: Main] You may trash 1 card from your hand: Your opponent's [On Play] effects are negated until the end of your opponent's next turn.",
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://en.onepiece-cardgame.com/cardlist/?series=569109',
                'organization' => 'Bandai',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'card_gallery'],
            ],
        ],
    ],
    'one-piece-op09-093' => [
        'name' => 'Marshall.D.Teach',
        'fields' => [
            'category' => 'CHARACTER',
            'types' => ['The Four Emperors', 'Blackbeard Pirates'],
            'colors' => ['Black'],
            'attributes' => ['Special'],
            'cost' => [['kind' => 'resource', 'symbol' => 'DON!!', 'quantity' => '10']],
            'power' => '12000',
        ],
        'abilities' => [
            'text-1' => [
                'kind' => 'effect',
                'reference_text' => "[Blocker]\n[Activate: Main] [Once Per Turn] If your Leader has the {Blackbeard Pirates} type and this Character was played on this turn, negate the effect of up to 1 of your opponent's Leader during this turn. Then, negate the effect of up to 1 of your opponent's Characters and that Character cannot attack until the end of your opponent's next turn.",
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://en.onepiece-cardgame.com/cardlist/?series=569109',
                'organization' => 'Bandai',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'card_gallery'],
            ],
        ],
    ],
    'one-piece-op09-103' => [
        'name' => 'Koala',
        'fields' => [
            'category' => 'CHARACTER',
            'types' => ['Revolutionary Army'],
            'colors' => ['Yellow'],
            'attributes' => ['Strike'],
            'cost' => [['kind' => 'resource', 'symbol' => 'DON!!', 'quantity' => '6']],
            'power' => '6000',
        ],
        'abilities' => [
            'text-1' => [
                'kind' => 'effect',
                'reference_text' => "[Blocker]\n[On Play] You may add 1 card from the top or bottom of your Life cards to your hand: Play up to 1 {Revolutionary Army} type Character card with a cost of 4 or less from your hand. If you do, draw 1 card.",
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://en.onepiece-cardgame.com/cardlist/?series=569109',
                'organization' => 'Bandai',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'card_gallery'],
            ],
        ],
    ],
    'one-piece-op09-118' => [
        'name' => 'Gol.D.Roger',
        'fields' => [
            'category' => 'CHARACTER',
            'types' => ['King of the Pirates', 'Roger Pirates'],
            'colors' => ['Red'],
            'attributes' => ['Slash'],
            'cost' => [['kind' => 'resource', 'symbol' => 'DON!!', 'quantity' => '10']],
            'power' => '13000',
        ],
        'abilities' => [
            'text-1' => [
                'kind' => 'effect',
                'reference_text' => "[Rush] (This card can attack on the turn in which it is played.)\nWhen your opponent activates [Blocker], if either you or your opponent has 0 Life cards, you win the game.",
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://en.onepiece-cardgame.com/cardlist/?series=569109',
                'organization' => 'Bandai',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'card_gallery'],
            ],
        ],
    ],
    'one-piece-op09-119' => [
        'name' => 'Monkey.D.Luffy',
        'fields' => [
            'category' => 'CHARACTER',
            'types' => ['Straw Hat Crew'],
            'colors' => ['Purple'],
            'attributes' => ['Strike'],
            'cost' => [['kind' => 'resource', 'symbol' => 'DON!!', 'quantity' => '9']],
            'power' => '10000',
        ],
        'abilities' => [
            'text-1' => [
                'kind' => 'effect',
                'reference_text' => '[On Play] You may return 1 or more DON!! cards from your field to your DON!! deck: Draw 1 card and this Character gains [Rush] during this turn.',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://en.onepiece-cardgame.com/cardlist/?series=569109',
                'organization' => 'Bandai',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'card_gallery'],
            ],
        ],
    ],
    'one-piece-op01-001' => [
        'name' => '롤로노아 조로',
        'fields' => [
            'category' => '리더',
            'types' => ['초신성', '밀짚모자 일당'],
            'colors' => ['적색'],
            'attributes' => ['참격'],
            'life' => 5,
            'power' => '5000',
        ],
        'abilities' => ['text-1' => ['kind' => 'effect', 'reference_text' => '【두웅!!×1】【자신의 턴 동안】자신의 모든 캐릭터의 파워 +1000.']],
        'reference_language' => 'ko',
        'sources' => [
            [
                'url' => 'https://www.onepiece-cardgame.kr/cardlist.do?categories=&colors=&freewords=&illustrations=&series=%5BOPK-01%5D+%EB%B6%80%EC%8A%A4%ED%84%B0+%ED%8C%A9+ROMANCE+DAWN',
                'organization' => 'Bandai Korean licensed distributor',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'ko', 'field' => 'card_gallery'],
            ],
        ],
    ],
];

return [
    [
        'parent' => ['one-piece', 'international', 'emperors-in-the-new-world', 'fr'],
        'definitions' => [
            'one-piece-op09-001' => $sharedDefinitions['one-piece-op09-001'],
            'one-piece-op09-002' => $sharedDefinitions['one-piece-op09-002'],
            'one-piece-op09-004' => $sharedDefinitions['one-piece-op09-004'],
            'one-piece-op09-009' => $sharedDefinitions['one-piece-op09-009'],
            'one-piece-op09-014' => $sharedDefinitions['one-piece-op09-014'],
            'one-piece-op09-018' => $sharedDefinitions['one-piece-op09-018'],
            'one-piece-op09-019' => $sharedDefinitions['one-piece-op09-019'],
            'one-piece-op09-020' => $sharedDefinitions['one-piece-op09-020'],
            'one-piece-op09-022' => $sharedDefinitions['one-piece-op09-022'],
            'one-piece-op09-023' => $sharedDefinitions['one-piece-op09-023'],
            'one-piece-op09-034' => $sharedDefinitions['one-piece-op09-034'],
            'one-piece-op09-037' => $sharedDefinitions['one-piece-op09-037'],
            'one-piece-op09-051' => $sharedDefinitions['one-piece-op09-051'],
            'one-piece-op09-061' => $sharedDefinitions['one-piece-op09-061'],
            'one-piece-op09-081' => $sharedDefinitions['one-piece-op09-081'],
            'one-piece-op09-093' => $sharedDefinitions['one-piece-op09-093'],
            'one-piece-op09-103' => $sharedDefinitions['one-piece-op09-103'],
            'one-piece-op09-118' => $sharedDefinitions['one-piece-op09-118'],
            'one-piece-op09-119' => $sharedDefinitions['one-piece-op09-119'],
        ],
        'printings' => [
            'one-piece-international-emperors-in-the-new-world-fr-op09-001' => [
                'number' => 'OP09-001',
                'rarity' => 'L',
                'name' => 'Shanks',
                'card' => 'one-piece-op09-001',
                'group' => 'one-piece-op09-001',
                'source_identity' => [
                    'provider' => 'bandai',
                    'identifier' => 'OP09-001',
                    'language_code' => 'fr',
                    'release' => 'emperors-in-the-new-world',
                    'illustration' => 'base',
                ],
                'sources' => [
                    [
                        'url' => 'https://fr.onepiece-cardgame.com/cardlist/?series=622109',
                        'organization' => 'Bandai',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'card_gallery'],
                    ],
                ],
                'images' => ['front' => 'one-piece-international-emperors-in-the-new-world-fr-op09-001-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Shanks']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'LEADER']]],
                            'power' => ['status' => 'known', 'value' => '5000'],
                            'attributes' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Tranche']]],
                            'life' => ['status' => 'known', 'value' => 5],
                            'types' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'Quatre Empereurs'],
                                    ['language_code' => 'fr', 'text' => 'Équipage du Roux'],
                                ],
                            ],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Rouge']]],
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
                                                'text' => '[Une fois par tour] Peut être activé quand votre adversaire attaque. Jusqu\'à 1 Leader ou Personnage adverse perd -1000 de puissance pour tout le tour.',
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
            'one-piece-international-emperors-in-the-new-world-fr-op09-001-p1' => [
                'number' => 'OP09-001',
                'rarity' => 'L',
                'name' => 'Shanks',
                'card' => 'one-piece-op09-001',
                'group' => 'one-piece-op09-001',
                'source_identity' => [
                    'provider' => 'bandai',
                    'identifier' => 'OP09-001_p1',
                    'language_code' => 'fr',
                    'release' => 'emperors-in-the-new-world',
                    'illustration' => 'parallel_art',
                ],
                'sources' => [
                    [
                        'url' => 'https://fr.onepiece-cardgame.com/cardlist/?series=622109',
                        'organization' => 'Bandai',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'card_gallery'],
                    ],
                ],
                'images' => ['front' => 'one-piece-international-emperors-in-the-new-world-fr-op09-001-p1-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Shanks']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'LEADER']]],
                            'power' => ['status' => 'known', 'value' => '5000'],
                            'attributes' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Tranche']]],
                            'life' => ['status' => 'known', 'value' => 5],
                            'types' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'Quatre Empereurs'],
                                    ['language_code' => 'fr', 'text' => 'Équipage du Roux'],
                                ],
                            ],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Rouge']]],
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
                                                'text' => '[Une fois par tour] Peut être activé quand votre adversaire attaque. Jusqu\'à 1 Leader ou Personnage adverse perd -1000 de puissance pour tout le tour.',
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
            'one-piece-international-emperors-in-the-new-world-fr-op09-002' => [
                'number' => 'OP09-002',
                'rarity' => 'R',
                'name' => 'Uta',
                'card' => 'one-piece-op09-002',
                'source_identity' => [
                    'provider' => 'bandai',
                    'identifier' => 'OP09-002',
                    'language_code' => 'fr',
                    'release' => 'emperors-in-the-new-world',
                    'illustration' => 'base',
                ],
                'sources' => [
                    [
                        'url' => 'https://fr.onepiece-cardgame.com/cardlist/?series=622109',
                        'organization' => 'Bandai',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'card_gallery'],
                    ],
                ],
                'images' => ['front' => 'one-piece-international-emperors-in-the-new-world-fr-op09-002-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Uta']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'PERSONNAGE']]],
                            'counter' => ['status' => 'known', 'value' => 1000],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'DON!!', 'quantity' => '1']],
                            ],
                            'power' => ['status' => 'known', 'value' => '2000'],
                            'attributes' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Spécial']]],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'FILM']]],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Rouge']]],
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
                                                'text' => '[Jouée] Regardez 5 cartes du dessus de votre deck, révélez jusqu\'à 1 carte de type {Équipage du Roux} et ajoutez-la à votre main. Puis, placez les cartes restantes au-dessous de votre deck dans l\'ordre de votre choix.',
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
            'one-piece-international-emperors-in-the-new-world-fr-op09-004' => [
                'number' => 'OP09-004',
                'rarity' => 'SR',
                'name' => 'Shanks',
                'card' => 'one-piece-op09-004',
                'source_identity' => [
                    'provider' => 'bandai',
                    'identifier' => 'OP09-004',
                    'language_code' => 'fr',
                    'release' => 'emperors-in-the-new-world',
                    'illustration' => 'base',
                ],
                'sources' => [
                    [
                        'url' => 'https://fr.onepiece-cardgame.com/cardlist/?series=622109',
                        'organization' => 'Bandai',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'card_gallery'],
                    ],
                ],
                'images' => ['front' => 'one-piece-international-emperors-in-the-new-world-fr-op09-004-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Shanks']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'PERSONNAGE']]],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'DON!!', 'quantity' => '10']],
                            ],
                            'power' => ['status' => 'known', 'value' => '12000'],
                            'attributes' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Tranche']]],
                            'types' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'Quatre Empereurs'],
                                    ['language_code' => 'fr', 'text' => 'Équipage du Roux'],
                                ],
                            ],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Rouge']]],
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
                                                'text' => "Tous les Personnages adverses perdent -1000 de puissance.\n[Initiative] (Cette carte peut attaquer durant le tour où elle est jouée.)",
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
            'one-piece-international-emperors-in-the-new-world-fr-op09-009' => [
                'number' => 'OP09-009',
                'rarity' => 'SR',
                'name' => 'Ben Beckmann',
                'card' => 'one-piece-op09-009',
                'source_identity' => [
                    'provider' => 'bandai',
                    'identifier' => 'OP09-009',
                    'language_code' => 'fr',
                    'release' => 'emperors-in-the-new-world',
                    'illustration' => 'base',
                ],
                'sources' => [
                    [
                        'url' => 'https://fr.onepiece-cardgame.com/cardlist/?series=622109',
                        'organization' => 'Bandai',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'card_gallery'],
                    ],
                ],
                'images' => ['front' => 'one-piece-international-emperors-in-the-new-world-fr-op09-009-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Ben Beckmann']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'PERSONNAGE']]],
                            'counter' => ['status' => 'known', 'value' => 1000],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'DON!!', 'quantity' => '7']],
                            ],
                            'power' => ['status' => 'known', 'value' => '7000'],
                            'attributes' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Distance']]],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Équipage du Roux']]],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Rouge']]],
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
                                                'text' => '[Jouée] Placez dans sa Défausse jusqu\'à 1 Personnage adverse ayant 6000 de puissance ou moins.',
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
            'one-piece-international-emperors-in-the-new-world-fr-op09-014' => [
                'number' => 'OP09-014',
                'rarity' => 'UC',
                'name' => 'Limejuice',
                'card' => 'one-piece-op09-014',
                'source_identity' => [
                    'provider' => 'bandai',
                    'identifier' => 'OP09-014',
                    'language_code' => 'fr',
                    'release' => 'emperors-in-the-new-world',
                    'illustration' => 'base',
                ],
                'sources' => [
                    [
                        'url' => 'https://fr.onepiece-cardgame.com/cardlist/?series=622109',
                        'organization' => 'Bandai',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'card_gallery'],
                    ],
                ],
                'images' => ['front' => 'one-piece-international-emperors-in-the-new-world-fr-op09-014-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Limejuice']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'PERSONNAGE']]],
                            'counter' => ['status' => 'known', 'value' => 2000],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'DON!!', 'quantity' => '3']],
                            ],
                            'power' => ['status' => 'known', 'value' => '3000'],
                            'attributes' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Spécial']]],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Équipage du Roux']]],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Rouge']]],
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
                                                'text' => '[Jouée] Jusqu\'à 1 Personnage adverse ayant 4000 de puissance ou moins ne peut pas activer [Bloqueur] pour tout le tour.',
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
            'one-piece-international-emperors-in-the-new-world-fr-op09-018' => [
                'number' => 'OP09-018',
                'rarity' => 'UC',
                'name' => 'Disparais',
                'card' => 'one-piece-op09-018',
                'source_identity' => [
                    'provider' => 'bandai',
                    'identifier' => 'OP09-018',
                    'language_code' => 'fr',
                    'release' => 'emperors-in-the-new-world',
                    'illustration' => 'base',
                ],
                'sources' => [
                    [
                        'url' => 'https://fr.onepiece-cardgame.com/cardlist/?series=622109',
                        'organization' => 'Bandai',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'card_gallery'],
                    ],
                ],
                'images' => ['front' => 'one-piece-international-emperors-in-the-new-world-fr-op09-018-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Disparais']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'DON!!', 'quantity' => '3']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'ÉVÉNEMENTS']]],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Équipage du Roux']]],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Rouge']]],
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
                                                'text' => '[Principale] Mettez KO jusqu\'à 2 Personnages adverses ayant 4000 ou moins de puissance combinée.',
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
            'one-piece-international-emperors-in-the-new-world-fr-op09-019' => [
                'number' => 'OP09-019',
                'rarity' => 'C',
                'name' => 'Sous aucun prétexte je ne pardonnerai à ceux qui s\'en prennent à mes amis !!',
                'card' => 'one-piece-op09-019',
                'source_identity' => [
                    'provider' => 'bandai',
                    'identifier' => 'OP09-019',
                    'language_code' => 'fr',
                    'release' => 'emperors-in-the-new-world',
                    'illustration' => 'base',
                ],
                'sources' => [
                    [
                        'url' => 'https://fr.onepiece-cardgame.com/cardlist/?series=622109',
                        'organization' => 'Bandai',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'card_gallery'],
                    ],
                ],
                'images' => ['front' => 'one-piece-international-emperors-in-the-new-world-fr-op09-019-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'fr',
                                        'text' => 'Sous aucun prétexte je ne pardonnerai à ceux qui s\'en prennent à mes amis !!',
                                    ],
                                ],
                            ],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'DON!!', 'quantity' => '2']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'ÉVÉNEMENTS']]],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Équipage du Roux']]],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Rouge']]],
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
                                                'text' => '[Principale] Si votre Leader est de type {Équipage du Roux}, jusqu\'à 1 Personnage adverse perd -3000 de puissance pour tout le tour. Puis, s\'il y a un Personnage adverse ayant 5000 de puissance ou plus, piochez 1 carte.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'trigger',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'fr', 'text' => '[Déclenchement] Piochez 1 carte.']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'one-piece-international-emperors-in-the-new-world-fr-op09-020' => [
                'number' => 'OP09-020',
                'rarity' => 'R',
                'name' => 'Qu\'ils viennent !! On les attend de pied ferme !!',
                'card' => 'one-piece-op09-020',
                'source_identity' => [
                    'provider' => 'bandai',
                    'identifier' => 'OP09-020',
                    'language_code' => 'fr',
                    'release' => 'emperors-in-the-new-world',
                    'illustration' => 'base',
                ],
                'sources' => [
                    [
                        'url' => 'https://fr.onepiece-cardgame.com/cardlist/?series=622109',
                        'organization' => 'Bandai',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'card_gallery'],
                    ],
                ],
                'images' => ['front' => 'one-piece-international-emperors-in-the-new-world-fr-op09-020-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Qu\'ils viennent !! On les attend de pied ferme !!']],
                            ],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'DON!!', 'quantity' => '1']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'ÉVÉNEMENTS']]],
                            'types' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'Quatre Empereurs'],
                                    ['language_code' => 'fr', 'text' => 'Équipage du Roux'],
                                ],
                            ],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Rouge']]],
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
                                                'text' => '[Principale] Regardez 5 cartes du dessus de votre deck, révélez jusqu\'à 1 carte de type {Équipage du Roux} autre que [Qu\'ils viennent !! On les attend de pied ferme !!] et ajoutez-la à votre main. Puis, placez les cartes restantes au-dessous de votre deck dans l\'ordre de votre choix.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'trigger',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'fr', 'text' => '[Déclenchement] Piochez 1 carte.']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'one-piece-international-emperors-in-the-new-world-fr-op09-022' => [
                'number' => 'OP09-022',
                'rarity' => 'L',
                'name' => 'Lim',
                'card' => 'one-piece-op09-022',
                'source_identity' => [
                    'provider' => 'bandai',
                    'identifier' => 'OP09-022',
                    'language_code' => 'fr',
                    'release' => 'emperors-in-the-new-world',
                    'illustration' => 'base',
                ],
                'sources' => [
                    [
                        'url' => 'https://fr.onepiece-cardgame.com/cardlist/?series=622109',
                        'organization' => 'Bandai',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'card_gallery'],
                    ],
                ],
                'images' => ['front' => 'one-piece-international-emperors-in-the-new-world-fr-op09-022-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Lim']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'LEADER']]],
                            'power' => ['status' => 'known', 'value' => '5000'],
                            'attributes' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Sagesse']]],
                            'life' => ['status' => 'known', 'value' => 4],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'ODYSSEY']]],
                            'colors' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Vert'], ['language_code' => 'fr', 'text' => 'Violet']],
                            ],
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
                                                'text' => "Vos cartes Personnage sont jouées épuisées.\n[Activation : Principale] [Une fois par tour] Vous pouvez épuiser 3 de vos cartes DON!! : Ajoutez jusqu'à 1 carte DON!! épuisée de votre deck DON!! et jouez jusqu'à 1 carte Personnage de type {ODYSSEY} de votre main ayant un coût de 5 ou moins.",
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
            'one-piece-international-emperors-in-the-new-world-fr-op09-023' => [
                'number' => 'OP09-023',
                'rarity' => 'SR',
                'name' => 'Adio',
                'card' => 'one-piece-op09-023',
                'source_identity' => [
                    'provider' => 'bandai',
                    'identifier' => 'OP09-023',
                    'language_code' => 'fr',
                    'release' => 'emperors-in-the-new-world',
                    'illustration' => 'base',
                ],
                'sources' => [
                    [
                        'url' => 'https://fr.onepiece-cardgame.com/cardlist/?series=622109',
                        'organization' => 'Bandai',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'card_gallery'],
                    ],
                ],
                'images' => ['front' => 'one-piece-international-emperors-in-the-new-world-fr-op09-023-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Adio']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'PERSONNAGE']]],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'DON!!', 'quantity' => '9']],
                            ],
                            'power' => ['status' => 'known', 'value' => '9000'],
                            'attributes' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Spécial']]],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'ODYSSEY']]],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Vert']]],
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
                                                'text' => "[Jouée] Si votre Leader est de type {ODYSSEY}, redressez jusqu'à 3 de vos cartes DON!!.\n[Attaque adverse] [Une fois par tour] Vous pouvez épuiser 1 de vos cartes DON!! : Jusqu'à 1 de vos Leaders ou Personnages gagne +2000 de puissance pour tout le combat.",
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
            'one-piece-international-emperors-in-the-new-world-fr-op09-034' => [
                'number' => 'OP09-034',
                'rarity' => 'R',
                'name' => 'Perona',
                'card' => 'one-piece-op09-034',
                'source_identity' => [
                    'provider' => 'bandai',
                    'identifier' => 'OP09-034',
                    'language_code' => 'fr',
                    'release' => 'emperors-in-the-new-world',
                    'illustration' => 'base',
                ],
                'sources' => [
                    [
                        'url' => 'https://fr.onepiece-cardgame.com/cardlist/?series=622109',
                        'organization' => 'Bandai',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'card_gallery'],
                    ],
                ],
                'images' => ['front' => 'one-piece-international-emperors-in-the-new-world-fr-op09-034-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Perona']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'PERSONNAGE']]],
                            'counter' => ['status' => 'known', 'value' => 2000],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'DON!!', 'quantity' => '1']],
                            ],
                            'power' => ['status' => 'known', 'value' => '2000'],
                            'attributes' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Spécial']]],
                            'types' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'Royaume de Ceglok'],
                                    ['language_code' => 'fr', 'text' => 'Équipage de Thriller Bark'],
                                ],
                            ],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Vert']]],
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
                                                'text' => '[Jouée] Regardez 5 cartes du dessus de votre deck, révélez jusqu\'à 1 carte de type {Équipage de Thriller Bark} ou [Dracule Mihawk] et ajoutez-la à votre main. Puis, placez les cartes restantes au-dessous de votre deck dans l\'ordre de votre choix et défaussez 1 carte de votre main.',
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
            'one-piece-international-emperors-in-the-new-world-fr-op09-037' => [
                'number' => 'OP09-037',
                'rarity' => 'SR',
                'name' => 'Lim',
                'card' => 'one-piece-op09-037',
                'source_identity' => [
                    'provider' => 'bandai',
                    'identifier' => 'OP09-037',
                    'language_code' => 'fr',
                    'release' => 'emperors-in-the-new-world',
                    'illustration' => 'base',
                ],
                'sources' => [
                    [
                        'url' => 'https://fr.onepiece-cardgame.com/cardlist/?series=622109',
                        'organization' => 'Bandai',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'card_gallery'],
                    ],
                ],
                'images' => ['front' => 'one-piece-international-emperors-in-the-new-world-fr-op09-037-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Lim']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'PERSONNAGE']]],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'DON!!', 'quantity' => '3']],
                            ],
                            'power' => ['status' => 'known', 'value' => '5000'],
                            'attributes' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Sagesse']]],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'ODYSSEY']]],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Vert']]],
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
                                                'text' => "[Jouée] Regardez 5 cartes du dessus de votre deck, révélez jusqu'à 1 carte de type {ODYSSEY} autre que [Lim] et ajoutez-la à votre main. Puis, placez les cartes restantes au-dessous de votre deck dans l'ordre de votre choix.\n[Fin de votre tour] Si vous avez 3 Personnages ou plus épuisés, redressez ce Personnage.",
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
            'one-piece-international-emperors-in-the-new-world-fr-op09-051' => [
                'number' => 'OP09-051',
                'rarity' => 'R',
                'name' => 'Baggy',
                'card' => 'one-piece-op09-051',
                'source_identity' => [
                    'provider' => 'bandai',
                    'identifier' => 'OP09-051',
                    'language_code' => 'fr',
                    'release' => 'emperors-in-the-new-world',
                    'illustration' => 'base',
                ],
                'sources' => [
                    [
                        'url' => 'https://fr.onepiece-cardgame.com/cardlist/?series=622109',
                        'organization' => 'Bandai',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'card_gallery'],
                    ],
                ],
                'images' => ['front' => 'one-piece-international-emperors-in-the-new-world-fr-op09-051-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Baggy']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'PERSONNAGE']]],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'DON!!', 'quantity' => '10']],
                            ],
                            'power' => ['status' => 'known', 'value' => '12000'],
                            'attributes' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Tranche']]],
                            'types' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'Quatre Empereurs'],
                                    ['language_code' => 'fr', 'text' => 'Cross Guild'],
                                ],
                            ],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Bleu']]],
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
                                                'text' => '[Jouée] Placez jusqu\'à 1 Personnage adverse au-dessous du deck de son propriétaire. Puis, si vous n\'avez pas 5 Personnages ayant un coût de 5 ou plus, placez ce Personnage au-dessous du deck de son propriétaire.',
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
            'one-piece-international-emperors-in-the-new-world-fr-op09-061' => [
                'number' => 'OP09-061',
                'rarity' => 'L',
                'name' => 'Monkey D. Luffy',
                'card' => 'one-piece-op09-061',
                'source_identity' => [
                    'provider' => 'bandai',
                    'identifier' => 'OP09-061',
                    'language_code' => 'fr',
                    'release' => 'emperors-in-the-new-world',
                    'illustration' => 'base',
                ],
                'sources' => [
                    [
                        'url' => 'https://fr.onepiece-cardgame.com/cardlist/?series=622109',
                        'organization' => 'Bandai',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'card_gallery'],
                    ],
                ],
                'images' => ['front' => 'one-piece-international-emperors-in-the-new-world-fr-op09-061-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Monkey D. Luffy']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'LEADER']]],
                            'power' => ['status' => 'known', 'value' => '5000'],
                            'attributes' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Frappe']]],
                            'life' => ['status' => 'known', 'value' => 4],
                            'types' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'Quatre Empereurs'],
                                    ['language_code' => 'fr', 'text' => 'Équipage de Chapeau de paille'],
                                ],
                            ],
                            'colors' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Violet'], ['language_code' => 'fr', 'text' => 'Noir']],
                            ],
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
                                                'text' => "[DON!! x1] Augmentez de +1 le coût de tous vos Personnages.\n[Votre tour] [Une fois par tour] Quand 2 cartes DON!! ou plus de votre terrain sont renvoyées à votre deck DON!!, ajoutez jusqu'à 1 carte DON!! redressée de votre deck DON!! et ajoutez jusqu'à 1 carte épuisée en plus.",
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
            'one-piece-international-emperors-in-the-new-world-fr-op09-081' => [
                'number' => 'OP09-081',
                'rarity' => 'L',
                'name' => 'Marshall D. Teach',
                'card' => 'one-piece-op09-081',
                'source_identity' => [
                    'provider' => 'bandai',
                    'identifier' => 'OP09-081',
                    'language_code' => 'fr',
                    'release' => 'emperors-in-the-new-world',
                    'illustration' => 'base',
                ],
                'sources' => [
                    [
                        'url' => 'https://fr.onepiece-cardgame.com/cardlist/?series=622109',
                        'organization' => 'Bandai',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'card_gallery'],
                    ],
                ],
                'images' => ['front' => 'one-piece-international-emperors-in-the-new-world-fr-op09-081-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Marshall D. Teach']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'LEADER']]],
                            'power' => ['status' => 'known', 'value' => '5000'],
                            'attributes' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Spécial']]],
                            'life' => ['status' => 'known', 'value' => 5],
                            'types' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'Quatre Empereurs'],
                                    ['language_code' => 'fr', 'text' => 'Équipage de Barbe Noire'],
                                ],
                            ],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Noir']]],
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
                                                'text' => "Vos effets [Jouée] sont annulés.\n[Activation : Principale] Vous pouvez défausser 1 carte de votre main : Les effets [Jouée] de votre adversaire sont annulés jusqu'à la fin du prochain tour adverse.",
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
            'one-piece-international-emperors-in-the-new-world-fr-op09-093' => [
                'number' => 'OP09-093',
                'rarity' => 'SR',
                'name' => 'Marshall D. Teach',
                'card' => 'one-piece-op09-093',
                'source_identity' => [
                    'provider' => 'bandai',
                    'identifier' => 'OP09-093',
                    'language_code' => 'fr',
                    'release' => 'emperors-in-the-new-world',
                    'illustration' => 'base',
                ],
                'sources' => [
                    [
                        'url' => 'https://fr.onepiece-cardgame.com/cardlist/?series=622109',
                        'organization' => 'Bandai',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'card_gallery'],
                    ],
                ],
                'images' => ['front' => 'one-piece-international-emperors-in-the-new-world-fr-op09-093-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Marshall D. Teach']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'PERSONNAGE']]],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'DON!!', 'quantity' => '10']],
                            ],
                            'power' => ['status' => 'known', 'value' => '12000'],
                            'attributes' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Spécial']]],
                            'types' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'Quatre Empereurs'],
                                    ['language_code' => 'fr', 'text' => 'Équipage de Barbe Noire'],
                                ],
                            ],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Noir']]],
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
                                                'text' => "[Bloqueur]\n[Activation : Principale] [Une fois par tour] Si votre Leader est de type {Équipage de Barbe Noire} et que ce Personnage a été joué ce tour, annulez les effets de jusqu'à 1 Leader adverse pour tout le tour. Puis, annulez les effets de jusqu'à 1 Personnage adverse et empêchez-le d'attaquer jusqu'à la fin du prochain tour adverse.",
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
            'one-piece-international-emperors-in-the-new-world-fr-op09-103' => [
                'number' => 'OP09-103',
                'rarity' => 'SR',
                'name' => 'Koala',
                'card' => 'one-piece-op09-103',
                'source_identity' => [
                    'provider' => 'bandai',
                    'identifier' => 'OP09-103',
                    'language_code' => 'fr',
                    'release' => 'emperors-in-the-new-world',
                    'illustration' => 'base',
                ],
                'sources' => [
                    [
                        'url' => 'https://fr.onepiece-cardgame.com/cardlist/?series=622109',
                        'organization' => 'Bandai',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'card_gallery'],
                    ],
                ],
                'images' => ['front' => 'one-piece-international-emperors-in-the-new-world-fr-op09-103-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Koala']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'PERSONNAGE']]],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'DON!!', 'quantity' => '6']],
                            ],
                            'power' => ['status' => 'known', 'value' => '6000'],
                            'attributes' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Frappe']]],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Armée révolutionnaire']]],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Jaune']]],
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
                                                'text' => "[Bloqueur]\n[Jouée] Vous pouvez ajouter à votre main 1 carte du dessus ou du dessous de votre Vie : Jouez jusqu'à 1 carte Personnage de type {Armée révolutionnaire} de votre main ayant un coût de 4 ou moins. Si vous l'avez jouée, piochez 1 carte.",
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
            'one-piece-international-emperors-in-the-new-world-fr-op09-118' => [
                'number' => 'OP09-118',
                'rarity' => 'SEC',
                'name' => 'Gol D. Roger',
                'card' => 'one-piece-op09-118',
                'source_identity' => [
                    'provider' => 'bandai',
                    'identifier' => 'OP09-118',
                    'language_code' => 'fr',
                    'release' => 'emperors-in-the-new-world',
                    'illustration' => 'base',
                ],
                'sources' => [
                    [
                        'url' => 'https://fr.onepiece-cardgame.com/cardlist/?series=622109',
                        'organization' => 'Bandai',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'card_gallery'],
                    ],
                ],
                'images' => ['front' => 'one-piece-international-emperors-in-the-new-world-fr-op09-118-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Gol D. Roger']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'PERSONNAGE']]],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'DON!!', 'quantity' => '10']],
                            ],
                            'power' => ['status' => 'known', 'value' => '13000'],
                            'attributes' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Tranche']]],
                            'types' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'Roi des pirates'],
                                    ['language_code' => 'fr', 'text' => 'Équipage de Roger'],
                                ],
                            ],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Rouge']]],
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
                                                'text' => "[Initiative] (Cette carte peut attaquer durant le tour où elle est jouée.)\nQuand votre adversaire active [Bloqueur], si vous ou votre adversaire n'avez plus de cartes dans votre Vie, vous remportez la partie.",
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
            'one-piece-international-emperors-in-the-new-world-fr-op09-119' => [
                'number' => 'OP09-119',
                'rarity' => 'SEC',
                'name' => 'Monkey D. Luffy',
                'card' => 'one-piece-op09-119',
                'source_identity' => [
                    'provider' => 'bandai',
                    'identifier' => 'OP09-119',
                    'language_code' => 'fr',
                    'release' => 'emperors-in-the-new-world',
                    'illustration' => 'base',
                ],
                'sources' => [
                    [
                        'url' => 'https://fr.onepiece-cardgame.com/cardlist/?series=622109',
                        'organization' => 'Bandai',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'card_gallery'],
                    ],
                ],
                'images' => ['front' => 'one-piece-international-emperors-in-the-new-world-fr-op09-119-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Monkey D. Luffy']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'PERSONNAGE']]],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'DON!!', 'quantity' => '9']],
                            ],
                            'power' => ['status' => 'known', 'value' => '10000'],
                            'attributes' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Frappe']]],
                            'types' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Équipage de Chapeau de paille']],
                            ],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Violet']]],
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
                                                'text' => '[Jouée] Vous pouvez renvoyer à votre deck DON!! 1 carte DON!! ou plus de votre terrain : Piochez 1 carte ; ce Personnage gagne [Initiative] pour tout le tour.',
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
        'parent' => ['one-piece', 'international', 'emperors-in-the-new-world', 'en'],
        'definitions' => [
            'one-piece-op09-001' => $sharedDefinitions['one-piece-op09-001'],
            'one-piece-op09-002' => $sharedDefinitions['one-piece-op09-002'],
            'one-piece-op09-004' => $sharedDefinitions['one-piece-op09-004'],
            'one-piece-op09-009' => $sharedDefinitions['one-piece-op09-009'],
            'one-piece-op09-014' => $sharedDefinitions['one-piece-op09-014'],
            'one-piece-op09-018' => $sharedDefinitions['one-piece-op09-018'],
            'one-piece-op09-019' => $sharedDefinitions['one-piece-op09-019'],
            'one-piece-op09-020' => $sharedDefinitions['one-piece-op09-020'],
            'one-piece-op09-022' => $sharedDefinitions['one-piece-op09-022'],
            'one-piece-op09-023' => $sharedDefinitions['one-piece-op09-023'],
            'one-piece-op09-034' => $sharedDefinitions['one-piece-op09-034'],
            'one-piece-op09-037' => $sharedDefinitions['one-piece-op09-037'],
            'one-piece-op09-051' => $sharedDefinitions['one-piece-op09-051'],
            'one-piece-op09-061' => $sharedDefinitions['one-piece-op09-061'],
            'one-piece-op09-081' => $sharedDefinitions['one-piece-op09-081'],
            'one-piece-op09-093' => $sharedDefinitions['one-piece-op09-093'],
            'one-piece-op09-103' => $sharedDefinitions['one-piece-op09-103'],
            'one-piece-op09-118' => $sharedDefinitions['one-piece-op09-118'],
            'one-piece-op09-119' => $sharedDefinitions['one-piece-op09-119'],
        ],
        'printings' => [
            'one-piece-international-emperors-in-the-new-world-en-op09-001' => [
                'number' => 'OP09-001',
                'rarity' => 'L',
                'name' => 'Shanks',
                'card' => 'one-piece-op09-001',
                'group' => 'one-piece-op09-001',
                'source_identity' => [
                    'provider' => 'bandai',
                    'identifier' => 'OP09-001',
                    'language_code' => 'en',
                    'release' => 'emperors-in-the-new-world',
                    'illustration' => 'base',
                ],
                'sources' => [
                    [
                        'url' => 'https://en.onepiece-cardgame.com/cardlist/?series=569109',
                        'organization' => 'Bandai',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'card_gallery'],
                    ],
                ],
                'images' => ['front' => 'one-piece-international-emperors-in-the-new-world-en-op09-001-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Shanks']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'LEADER']]],
                            'power' => ['status' => 'known', 'value' => '5000'],
                            'attributes' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Slash']]],
                            'life' => ['status' => 'known', 'value' => 5],
                            'types' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'The Four Emperors'],
                                    ['language_code' => 'en', 'text' => 'Red-Haired Pirates'],
                                ],
                            ],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Red']]],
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
                                                'text' => '[Once Per Turn] This effect can be activated when your opponent attacks. Give up to 1 of your opponent\'s Leader or Character cards −1000 power during this turn.',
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
            'one-piece-international-emperors-in-the-new-world-en-op09-001-p1' => [
                'number' => 'OP09-001',
                'rarity' => 'L',
                'name' => 'Shanks',
                'card' => 'one-piece-op09-001',
                'group' => 'one-piece-op09-001',
                'source_identity' => [
                    'provider' => 'bandai',
                    'identifier' => 'OP09-001_p1',
                    'language_code' => 'en',
                    'release' => 'emperors-in-the-new-world',
                    'illustration' => 'parallel_art',
                ],
                'sources' => [
                    [
                        'url' => 'https://en.onepiece-cardgame.com/cardlist/?series=569109',
                        'organization' => 'Bandai',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'card_gallery'],
                    ],
                ],
                'images' => ['front' => 'one-piece-international-emperors-in-the-new-world-en-op09-001-p1-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Shanks']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'LEADER']]],
                            'power' => ['status' => 'known', 'value' => '5000'],
                            'attributes' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Slash']]],
                            'life' => ['status' => 'known', 'value' => 5],
                            'types' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'The Four Emperors'],
                                    ['language_code' => 'en', 'text' => 'Red-Haired Pirates'],
                                ],
                            ],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Red']]],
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
                                                'text' => '[Once Per Turn] This effect can be activated when your opponent attacks. Give up to 1 of your opponent\'s Leader or Character cards −1000 power during this turn.',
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
            'one-piece-international-emperors-in-the-new-world-en-op09-002' => [
                'number' => 'OP09-002',
                'rarity' => 'R',
                'name' => 'Uta',
                'card' => 'one-piece-op09-002',
                'source_identity' => [
                    'provider' => 'bandai',
                    'identifier' => 'OP09-002',
                    'language_code' => 'en',
                    'release' => 'emperors-in-the-new-world',
                    'illustration' => 'base',
                ],
                'sources' => [
                    [
                        'url' => 'https://en.onepiece-cardgame.com/cardlist/?series=569109',
                        'organization' => 'Bandai',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'card_gallery'],
                    ],
                ],
                'images' => ['front' => 'one-piece-international-emperors-in-the-new-world-en-op09-002-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Uta']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'CHARACTER']]],
                            'counter' => ['status' => 'known', 'value' => 1000],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'DON!!', 'quantity' => '1']],
                            ],
                            'power' => ['status' => 'known', 'value' => '2000'],
                            'attributes' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Special']]],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'FILM']]],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Red']]],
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
                                                'text' => '[On Play] Look at 5 cards from the top of your deck; reveal up to 1 {Red-Haired Pirates} type card and add it to your hand. Then, place the rest at the bottom of your deck in any order.',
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
            'one-piece-international-emperors-in-the-new-world-en-op09-004' => [
                'number' => 'OP09-004',
                'rarity' => 'SR',
                'name' => 'Shanks',
                'card' => 'one-piece-op09-004',
                'source_identity' => [
                    'provider' => 'bandai',
                    'identifier' => 'OP09-004',
                    'language_code' => 'en',
                    'release' => 'emperors-in-the-new-world',
                    'illustration' => 'base',
                ],
                'sources' => [
                    [
                        'url' => 'https://en.onepiece-cardgame.com/cardlist/?series=569109',
                        'organization' => 'Bandai',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'card_gallery'],
                    ],
                ],
                'images' => ['front' => 'one-piece-international-emperors-in-the-new-world-en-op09-004-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Shanks']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'CHARACTER']]],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'DON!!', 'quantity' => '10']],
                            ],
                            'power' => ['status' => 'known', 'value' => '12000'],
                            'attributes' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Slash']]],
                            'types' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'The Four Emperors'],
                                    ['language_code' => 'en', 'text' => 'Red-Haired Pirates'],
                                ],
                            ],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Red']]],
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
                                                'text' => "Give all of your opponent's Characters −1000 power.\n[Rush] (This card can attack on the turn in which it is played.)",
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
            'one-piece-international-emperors-in-the-new-world-en-op09-009' => [
                'number' => 'OP09-009',
                'rarity' => 'SR',
                'name' => 'Benn.Beckman',
                'card' => 'one-piece-op09-009',
                'source_identity' => [
                    'provider' => 'bandai',
                    'identifier' => 'OP09-009',
                    'language_code' => 'en',
                    'release' => 'emperors-in-the-new-world',
                    'illustration' => 'base',
                ],
                'sources' => [
                    [
                        'url' => 'https://en.onepiece-cardgame.com/cardlist/?series=569109',
                        'organization' => 'Bandai',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'card_gallery'],
                    ],
                ],
                'images' => ['front' => 'one-piece-international-emperors-in-the-new-world-en-op09-009-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Benn.Beckman']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'CHARACTER']]],
                            'counter' => ['status' => 'known', 'value' => 1000],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'DON!!', 'quantity' => '7']],
                            ],
                            'power' => ['status' => 'known', 'value' => '7000'],
                            'attributes' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Ranged']]],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Red-Haired Pirates']]],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Red']]],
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
                                                'text' => '[On Play] Trash up to 1 of your opponent\'s Characters with 6000 power or less.',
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
            'one-piece-international-emperors-in-the-new-world-en-op09-014' => [
                'number' => 'OP09-014',
                'rarity' => 'UC',
                'name' => 'Limejuice',
                'card' => 'one-piece-op09-014',
                'source_identity' => [
                    'provider' => 'bandai',
                    'identifier' => 'OP09-014',
                    'language_code' => 'en',
                    'release' => 'emperors-in-the-new-world',
                    'illustration' => 'base',
                ],
                'sources' => [
                    [
                        'url' => 'https://en.onepiece-cardgame.com/cardlist/?series=569109',
                        'organization' => 'Bandai',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'card_gallery'],
                    ],
                ],
                'images' => ['front' => 'one-piece-international-emperors-in-the-new-world-en-op09-014-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Limejuice']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'CHARACTER']]],
                            'counter' => ['status' => 'known', 'value' => 2000],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'DON!!', 'quantity' => '3']],
                            ],
                            'power' => ['status' => 'known', 'value' => '3000'],
                            'attributes' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Special']]],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Red-Haired Pirates']]],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Red']]],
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
                                                'text' => '[On Play] Your opponent cannot activate up to 1 [Blocker] Character that has 4000 power or less during this turn.',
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
            'one-piece-international-emperors-in-the-new-world-en-op09-018' => [
                'number' => 'OP09-018',
                'rarity' => 'UC',
                'name' => 'Get Out of Here!',
                'card' => 'one-piece-op09-018',
                'source_identity' => [
                    'provider' => 'bandai',
                    'identifier' => 'OP09-018',
                    'language_code' => 'en',
                    'release' => 'emperors-in-the-new-world',
                    'illustration' => 'base',
                ],
                'sources' => [
                    [
                        'url' => 'https://en.onepiece-cardgame.com/cardlist/?series=569109',
                        'organization' => 'Bandai',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'card_gallery'],
                    ],
                ],
                'images' => ['front' => 'one-piece-international-emperors-in-the-new-world-en-op09-018-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Get Out of Here!']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'DON!!', 'quantity' => '3']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'EVENT']]],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Red-Haired Pirates']]],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Red']]],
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
                                                'text' => '[Main] K.O. up to 2 of your opponent\'s Characters with a total power of 4000 or less.',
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
            'one-piece-international-emperors-in-the-new-world-en-op09-019' => [
                'number' => 'OP09-019',
                'rarity' => 'C',
                'name' => 'Nobody Hurts a Friend of Mine!!!!',
                'card' => 'one-piece-op09-019',
                'source_identity' => [
                    'provider' => 'bandai',
                    'identifier' => 'OP09-019',
                    'language_code' => 'en',
                    'release' => 'emperors-in-the-new-world',
                    'illustration' => 'base',
                ],
                'sources' => [
                    [
                        'url' => 'https://en.onepiece-cardgame.com/cardlist/?series=569109',
                        'organization' => 'Bandai',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'card_gallery'],
                    ],
                ],
                'images' => ['front' => 'one-piece-international-emperors-in-the-new-world-en-op09-019-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => 'Nobody Hurts a Friend of Mine!!!!']],
                            ],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'DON!!', 'quantity' => '2']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'EVENT']]],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Red-Haired Pirates']]],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Red']]],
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
                                                'text' => '[Main] If your Leader has the {Red-Haired Pirates} type, give up to 1 of your opponent\'s Characters −3000 power during this turn. Then, if your opponent has a Character with 5000 or more power, draw 1 card.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'trigger',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'en', 'text' => '[Trigger] Draw 1 card.']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'one-piece-international-emperors-in-the-new-world-en-op09-020' => [
                'number' => 'OP09-020',
                'rarity' => 'R',
                'name' => 'Come On!! We\'ll Fight You!!',
                'card' => 'one-piece-op09-020',
                'source_identity' => [
                    'provider' => 'bandai',
                    'identifier' => 'OP09-020',
                    'language_code' => 'en',
                    'release' => 'emperors-in-the-new-world',
                    'illustration' => 'base',
                ],
                'sources' => [
                    [
                        'url' => 'https://en.onepiece-cardgame.com/cardlist/?series=569109',
                        'organization' => 'Bandai',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'card_gallery'],
                    ],
                ],
                'images' => ['front' => 'one-piece-international-emperors-in-the-new-world-en-op09-020-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => 'Come On!! We\'ll Fight You!!']],
                            ],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'DON!!', 'quantity' => '1']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'EVENT']]],
                            'types' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'The Four Emperors'],
                                    ['language_code' => 'en', 'text' => 'Red-Haired Pirates'],
                                ],
                            ],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Red']]],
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
                                                'text' => '[Main] Look at 5 cards from the top of your deck; reveal up to 1 {Red-Haired Pirates} type card other than [Come On!! We\'ll Fight You!!] and add it to your hand. Then, place the rest at the bottom of your deck in any order.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'trigger',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'en', 'text' => '[Trigger] Draw 1 card.']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'one-piece-international-emperors-in-the-new-world-en-op09-022' => [
                'number' => 'OP09-022',
                'rarity' => 'L',
                'name' => 'Lim',
                'card' => 'one-piece-op09-022',
                'source_identity' => [
                    'provider' => 'bandai',
                    'identifier' => 'OP09-022',
                    'language_code' => 'en',
                    'release' => 'emperors-in-the-new-world',
                    'illustration' => 'base',
                ],
                'sources' => [
                    [
                        'url' => 'https://en.onepiece-cardgame.com/cardlist/?series=569109',
                        'organization' => 'Bandai',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'card_gallery'],
                    ],
                ],
                'images' => ['front' => 'one-piece-international-emperors-in-the-new-world-en-op09-022-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Lim']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'LEADER']]],
                            'power' => ['status' => 'known', 'value' => '5000'],
                            'attributes' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Wisdom']]],
                            'life' => ['status' => 'known', 'value' => 4],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'ODYSSEY']]],
                            'colors' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'Green'],
                                    ['language_code' => 'en', 'text' => 'Purple'],
                                ],
                            ],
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
                                                'text' => "Your Character cards are played rested.\n[Activate: Main] [Once Per Turn] You may rest 3 of your DON!! cards: Add up to 1 DON!! card from your DON!! deck and rest it, and play up to 1 {ODYSSEY} type Character card with a cost of 5 or less from your hand.",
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
            'one-piece-international-emperors-in-the-new-world-en-op09-023' => [
                'number' => 'OP09-023',
                'rarity' => 'SR',
                'name' => 'Adio',
                'card' => 'one-piece-op09-023',
                'source_identity' => [
                    'provider' => 'bandai',
                    'identifier' => 'OP09-023',
                    'language_code' => 'en',
                    'release' => 'emperors-in-the-new-world',
                    'illustration' => 'base',
                ],
                'sources' => [
                    [
                        'url' => 'https://en.onepiece-cardgame.com/cardlist/?series=569109',
                        'organization' => 'Bandai',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'card_gallery'],
                    ],
                ],
                'images' => ['front' => 'one-piece-international-emperors-in-the-new-world-en-op09-023-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Adio']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'CHARACTER']]],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'DON!!', 'quantity' => '9']],
                            ],
                            'power' => ['status' => 'known', 'value' => '9000'],
                            'attributes' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Special']]],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'ODYSSEY']]],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Green']]],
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
                                                'text' => "[On Play] If your Leader has the {ODYSSEY} type, set up to 3 of your DON!! cards as active.\n[On Your Opponent's Attack] [Once Per Turn] You may rest 1 of your DON!! cards: Up to 1 of your Leader or Character cards gains +2000 power during this battle.",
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
            'one-piece-international-emperors-in-the-new-world-en-op09-034' => [
                'number' => 'OP09-034',
                'rarity' => 'R',
                'name' => 'Perona',
                'card' => 'one-piece-op09-034',
                'source_identity' => [
                    'provider' => 'bandai',
                    'identifier' => 'OP09-034',
                    'language_code' => 'en',
                    'release' => 'emperors-in-the-new-world',
                    'illustration' => 'base',
                ],
                'sources' => [
                    [
                        'url' => 'https://en.onepiece-cardgame.com/cardlist/?series=569109',
                        'organization' => 'Bandai',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'card_gallery'],
                    ],
                ],
                'images' => ['front' => 'one-piece-international-emperors-in-the-new-world-en-op09-034-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Perona']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'CHARACTER']]],
                            'counter' => ['status' => 'known', 'value' => 2000],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'DON!!', 'quantity' => '1']],
                            ],
                            'power' => ['status' => 'known', 'value' => '2000'],
                            'attributes' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Special']]],
                            'types' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'Muggy Kingdom'],
                                    ['language_code' => 'en', 'text' => 'Thriller Bark Pirates'],
                                ],
                            ],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Green']]],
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
                                                'text' => '[On Play] Look at 5 cards from the top of your deck; reveal up to 1 [Dracule Mihawk] or {Thriller Bark Pirates} type card and add it to your hand. Then, place the rest at the bottom of your deck in any order and trash 1 card from your hand.',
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
            'one-piece-international-emperors-in-the-new-world-en-op09-037' => [
                'number' => 'OP09-037',
                'rarity' => 'SR',
                'name' => 'Lim',
                'card' => 'one-piece-op09-037',
                'source_identity' => [
                    'provider' => 'bandai',
                    'identifier' => 'OP09-037',
                    'language_code' => 'en',
                    'release' => 'emperors-in-the-new-world',
                    'illustration' => 'base',
                ],
                'sources' => [
                    [
                        'url' => 'https://en.onepiece-cardgame.com/cardlist/?series=569109',
                        'organization' => 'Bandai',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'card_gallery'],
                    ],
                ],
                'images' => ['front' => 'one-piece-international-emperors-in-the-new-world-en-op09-037-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Lim']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'CHARACTER']]],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'DON!!', 'quantity' => '3']],
                            ],
                            'power' => ['status' => 'known', 'value' => '5000'],
                            'attributes' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Wisdom']]],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'ODYSSEY']]],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Green']]],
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
                                                'text' => "[On Play] Look at 5 cards from the top of your deck; reveal up to 1 {ODYSSEY} type card other than [Lim] and add it to your hand. Then, place the rest at the bottom of your deck in any order.\n[End of Your Turn] If you have 3 or more rested Characters, set this Character as active.",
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
            'one-piece-international-emperors-in-the-new-world-en-op09-051' => [
                'number' => 'OP09-051',
                'rarity' => 'R',
                'name' => 'Buggy',
                'card' => 'one-piece-op09-051',
                'source_identity' => [
                    'provider' => 'bandai',
                    'identifier' => 'OP09-051',
                    'language_code' => 'en',
                    'release' => 'emperors-in-the-new-world',
                    'illustration' => 'base',
                ],
                'sources' => [
                    [
                        'url' => 'https://en.onepiece-cardgame.com/cardlist/?series=569109',
                        'organization' => 'Bandai',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'card_gallery'],
                    ],
                ],
                'images' => ['front' => 'one-piece-international-emperors-in-the-new-world-en-op09-051-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Buggy']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'CHARACTER']]],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'DON!!', 'quantity' => '10']],
                            ],
                            'power' => ['status' => 'known', 'value' => '12000'],
                            'attributes' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Slash']]],
                            'types' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'The Four Emperors'],
                                    ['language_code' => 'en', 'text' => 'Cross Guild'],
                                ],
                            ],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Blue']]],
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
                                                'text' => '[On Play] Place up to 1 of your opponent\'s Characters at the bottom of the owner\'s deck. Then, if you do not have 5 Characters with a cost of 5 or more, place this Character at the bottom of the owner\'s deck.',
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
            'one-piece-international-emperors-in-the-new-world-en-op09-061' => [
                'number' => 'OP09-061',
                'rarity' => 'L',
                'name' => 'Monkey.D.Luffy',
                'card' => 'one-piece-op09-061',
                'source_identity' => [
                    'provider' => 'bandai',
                    'identifier' => 'OP09-061',
                    'language_code' => 'en',
                    'release' => 'emperors-in-the-new-world',
                    'illustration' => 'base',
                ],
                'sources' => [
                    [
                        'url' => 'https://en.onepiece-cardgame.com/cardlist/?series=569109',
                        'organization' => 'Bandai',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'card_gallery'],
                    ],
                ],
                'images' => ['front' => 'one-piece-international-emperors-in-the-new-world-en-op09-061-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Monkey.D.Luffy']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'LEADER']]],
                            'power' => ['status' => 'known', 'value' => '5000'],
                            'attributes' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Strike']]],
                            'life' => ['status' => 'known', 'value' => 4],
                            'types' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'The Four Emperors'],
                                    ['language_code' => 'en', 'text' => 'Straw Hat Crew'],
                                ],
                            ],
                            'colors' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'Purple'],
                                    ['language_code' => 'en', 'text' => 'Black'],
                                ],
                            ],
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
                                                'text' => "[DON!! x1] All of your Characters gain +1 cost.\n[Your Turn] [Once Per Turn] When 2 or more DON!! cards on your field are returned to your DON!! deck, add up to 1 DON!! card from your DON!! deck and set it as active, and add up to 1 additional DON!! card and rest it.",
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
            'one-piece-international-emperors-in-the-new-world-en-op09-081' => [
                'number' => 'OP09-081',
                'rarity' => 'L',
                'name' => 'Marshall.D.Teach',
                'card' => 'one-piece-op09-081',
                'source_identity' => [
                    'provider' => 'bandai',
                    'identifier' => 'OP09-081',
                    'language_code' => 'en',
                    'release' => 'emperors-in-the-new-world',
                    'illustration' => 'base',
                ],
                'sources' => [
                    [
                        'url' => 'https://en.onepiece-cardgame.com/cardlist/?series=569109',
                        'organization' => 'Bandai',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'card_gallery'],
                    ],
                ],
                'images' => ['front' => 'one-piece-international-emperors-in-the-new-world-en-op09-081-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Marshall.D.Teach']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'LEADER']]],
                            'power' => ['status' => 'known', 'value' => '5000'],
                            'attributes' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Special']]],
                            'life' => ['status' => 'known', 'value' => 5],
                            'types' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'The Four Emperors'],
                                    ['language_code' => 'en', 'text' => 'Blackbeard Pirates'],
                                ],
                            ],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Black']]],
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
                                                'text' => "Your [On Play] effects are negated.\n[Activate: Main] You may trash 1 card from your hand: Your opponent's [On Play] effects are negated until the end of your opponent's next turn.",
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
            'one-piece-international-emperors-in-the-new-world-en-op09-093' => [
                'number' => 'OP09-093',
                'rarity' => 'SR',
                'name' => 'Marshall.D.Teach',
                'card' => 'one-piece-op09-093',
                'source_identity' => [
                    'provider' => 'bandai',
                    'identifier' => 'OP09-093',
                    'language_code' => 'en',
                    'release' => 'emperors-in-the-new-world',
                    'illustration' => 'base',
                ],
                'sources' => [
                    [
                        'url' => 'https://en.onepiece-cardgame.com/cardlist/?series=569109',
                        'organization' => 'Bandai',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'card_gallery'],
                    ],
                ],
                'images' => ['front' => 'one-piece-international-emperors-in-the-new-world-en-op09-093-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Marshall.D.Teach']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'CHARACTER']]],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'DON!!', 'quantity' => '10']],
                            ],
                            'power' => ['status' => 'known', 'value' => '12000'],
                            'attributes' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Special']]],
                            'types' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'The Four Emperors'],
                                    ['language_code' => 'en', 'text' => 'Blackbeard Pirates'],
                                ],
                            ],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Black']]],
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
                                                'text' => "[Blocker]\n[Activate: Main] [Once Per Turn] If your Leader has the {Blackbeard Pirates} type and this Character was played on this turn, negate the effect of up to 1 of your opponent's Leader during this turn. Then, negate the effect of up to 1 of your opponent's Characters and that Character cannot attack until the end of your opponent's next turn.",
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
            'one-piece-international-emperors-in-the-new-world-en-op09-103' => [
                'number' => 'OP09-103',
                'rarity' => 'SR',
                'name' => 'Koala',
                'card' => 'one-piece-op09-103',
                'source_identity' => [
                    'provider' => 'bandai',
                    'identifier' => 'OP09-103',
                    'language_code' => 'en',
                    'release' => 'emperors-in-the-new-world',
                    'illustration' => 'base',
                ],
                'sources' => [
                    [
                        'url' => 'https://en.onepiece-cardgame.com/cardlist/?series=569109',
                        'organization' => 'Bandai',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'card_gallery'],
                    ],
                ],
                'images' => ['front' => 'one-piece-international-emperors-in-the-new-world-en-op09-103-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Koala']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'CHARACTER']]],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'DON!!', 'quantity' => '6']],
                            ],
                            'power' => ['status' => 'known', 'value' => '6000'],
                            'attributes' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Strike']]],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Revolutionary Army']]],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Yellow']]],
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
                                                'text' => "[Blocker]\n[On Play] You may add 1 card from the top or bottom of your Life cards to your hand: Play up to 1 {Revolutionary Army} type Character card with a cost of 4 or less from your hand. If you do, draw 1 card.",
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
            'one-piece-international-emperors-in-the-new-world-en-op09-118' => [
                'number' => 'OP09-118',
                'rarity' => 'SEC',
                'name' => 'Gol.D.Roger',
                'card' => 'one-piece-op09-118',
                'source_identity' => [
                    'provider' => 'bandai',
                    'identifier' => 'OP09-118',
                    'language_code' => 'en',
                    'release' => 'emperors-in-the-new-world',
                    'illustration' => 'base',
                ],
                'sources' => [
                    [
                        'url' => 'https://en.onepiece-cardgame.com/cardlist/?series=569109',
                        'organization' => 'Bandai',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'card_gallery'],
                    ],
                ],
                'images' => ['front' => 'one-piece-international-emperors-in-the-new-world-en-op09-118-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Gol.D.Roger']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'CHARACTER']]],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'DON!!', 'quantity' => '10']],
                            ],
                            'power' => ['status' => 'known', 'value' => '13000'],
                            'attributes' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Slash']]],
                            'types' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'King of the Pirates'],
                                    ['language_code' => 'en', 'text' => 'Roger Pirates'],
                                ],
                            ],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Red']]],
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
                                                'text' => "[Rush] (This card can attack on the turn in which it is played.)\nWhen your opponent activates [Blocker], if either you or your opponent has 0 Life cards, you win the game.",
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
            'one-piece-international-emperors-in-the-new-world-en-op09-119' => [
                'number' => 'OP09-119',
                'rarity' => 'SEC',
                'name' => 'Monkey.D.Luffy',
                'card' => 'one-piece-op09-119',
                'source_identity' => [
                    'provider' => 'bandai',
                    'identifier' => 'OP09-119',
                    'language_code' => 'en',
                    'release' => 'emperors-in-the-new-world',
                    'illustration' => 'base',
                ],
                'sources' => [
                    [
                        'url' => 'https://en.onepiece-cardgame.com/cardlist/?series=569109',
                        'organization' => 'Bandai',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'card_gallery'],
                    ],
                ],
                'images' => ['front' => 'one-piece-international-emperors-in-the-new-world-en-op09-119-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Monkey.D.Luffy']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'CHARACTER']]],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'DON!!', 'quantity' => '9']],
                            ],
                            'power' => ['status' => 'known', 'value' => '10000'],
                            'attributes' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Strike']]],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Straw Hat Crew']]],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Purple']]],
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
                                                'text' => '[On Play] You may return 1 or more DON!! cards from your field to your DON!! deck: Draw 1 card and this Character gains [Rush] during this turn.',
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
        'parent' => ['one-piece', 'japanese', 'emperors-in-the-new-world', 'ja'],
        'definitions' => [
            'one-piece-op09-001' => $sharedDefinitions['one-piece-op09-001'],
            'one-piece-op09-004' => $sharedDefinitions['one-piece-op09-004'],
            'one-piece-op09-019' => $sharedDefinitions['one-piece-op09-019'],
            'one-piece-op09-118' => $sharedDefinitions['one-piece-op09-118'],
        ],
        'printings' => [
            'one-piece-japanese-emperors-in-the-new-world-ja-op09-001' => [
                'number' => 'OP09-001',
                'rarity' => 'L',
                'name' => 'シャンクス',
                'card' => 'one-piece-op09-001',
                'group' => 'one-piece-op09-001',
                'source_identity' => [
                    'provider' => 'bandai',
                    'identifier' => 'OP09-001',
                    'language_code' => 'ja',
                    'release' => 'emperors-in-the-new-world',
                    'illustration' => 'base',
                ],
                'sources' => [
                    [
                        'url' => 'https://www.onepiece-cardgame.com/cardlist/?series=550109',
                        'organization' => 'Bandai',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'ja', 'field' => 'card_gallery'],
                    ],
                ],
                'images' => ['front' => 'one-piece-japanese-emperors-in-the-new-world-ja-op09-001-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'ja', 'text' => 'シャンクス']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'ja', 'text' => 'LEADER']]],
                            'power' => ['status' => 'known', 'value' => '5000'],
                            'attributes' => ['status' => 'known', 'value' => [['language_code' => 'ja', 'text' => '斬']]],
                            'life' => ['status' => 'known', 'value' => 5],
                            'types' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'ja', 'text' => '四皇'], ['language_code' => 'ja', 'text' => '赤髪海賊団']],
                            ],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'ja', 'text' => '赤']]],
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
                                                'language_code' => 'ja',
                                                'text' => '【ターン1回】相手がアタックした時、発動できる。相手のリーダーかキャラ1枚までを、このターン中、パワー-1000。',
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
            'one-piece-japanese-emperors-in-the-new-world-ja-op09-004' => [
                'number' => 'OP09-004',
                'rarity' => 'SR',
                'name' => 'シャンクス',
                'card' => 'one-piece-op09-004',
                'source_identity' => [
                    'provider' => 'bandai',
                    'identifier' => 'OP09-004',
                    'language_code' => 'ja',
                    'release' => 'emperors-in-the-new-world',
                    'illustration' => 'base',
                ],
                'sources' => [
                    [
                        'url' => 'https://www.onepiece-cardgame.com/cardlist/?series=550109',
                        'organization' => 'Bandai',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'ja', 'field' => 'card_gallery'],
                    ],
                ],
                'images' => ['front' => 'one-piece-japanese-emperors-in-the-new-world-ja-op09-004-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'ja', 'text' => 'シャンクス']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'ja', 'text' => 'CHARACTER']]],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'DON!!', 'quantity' => '10']],
                            ],
                            'power' => ['status' => 'known', 'value' => '12000'],
                            'attributes' => ['status' => 'known', 'value' => [['language_code' => 'ja', 'text' => '斬']]],
                            'types' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'ja', 'text' => '四皇'], ['language_code' => 'ja', 'text' => '赤髪海賊団']],
                            ],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'ja', 'text' => '赤']]],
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
                                            ['language_code' => 'ja', 'text' => "相手のキャラすべてを、パワー-1000。\n【速攻】(このカードは登場したターンにアタックできる)"],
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
            'one-piece-japanese-emperors-in-the-new-world-ja-op09-019' => [
                'number' => 'OP09-019',
                'rarity' => 'C',
                'name' => 'おれは友達を傷つける奴は許さない!!!!',
                'card' => 'one-piece-op09-019',
                'source_identity' => [
                    'provider' => 'bandai',
                    'identifier' => 'OP09-019',
                    'language_code' => 'ja',
                    'release' => 'emperors-in-the-new-world',
                    'illustration' => 'base',
                ],
                'sources' => [
                    [
                        'url' => 'https://www.onepiece-cardgame.com/cardlist/?series=550109',
                        'organization' => 'Bandai',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'ja', 'field' => 'card_gallery'],
                    ],
                ],
                'images' => ['front' => 'one-piece-japanese-emperors-in-the-new-world-ja-op09-019-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'ja', 'text' => 'おれは友達を傷つける奴は許さない!!!!']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'DON!!', 'quantity' => '2']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'ja', 'text' => 'EVENT']]],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'ja', 'text' => '赤髪海賊団']]],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'ja', 'text' => '赤']]],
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
                                                'language_code' => 'ja',
                                                'text' => '【メイン】自分のリーダーが特徴《赤髪海賊団》を持つ場合、相手のキャラ1枚までを、このターン中、パワー-3000。その後、相手のパワー5000以上のキャラがいる場合、カード1枚を引く。',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'trigger',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'ja', 'text' => '【トリガー】カード1枚を引く。']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'one-piece-japanese-emperors-in-the-new-world-ja-op09-118' => [
                'number' => 'OP09-118',
                'rarity' => 'SEC',
                'name' => 'ゴール・D・ロジャー',
                'card' => 'one-piece-op09-118',
                'source_identity' => [
                    'provider' => 'bandai',
                    'identifier' => 'OP09-118',
                    'language_code' => 'ja',
                    'release' => 'emperors-in-the-new-world',
                    'illustration' => 'base',
                ],
                'sources' => [
                    [
                        'url' => 'https://www.onepiece-cardgame.com/cardlist/?series=550109',
                        'organization' => 'Bandai',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'ja', 'field' => 'card_gallery'],
                    ],
                ],
                'images' => ['front' => 'one-piece-japanese-emperors-in-the-new-world-ja-op09-118-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'ja', 'text' => 'ゴール・D・ロジャー']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'ja', 'text' => 'CHARACTER']]],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'DON!!', 'quantity' => '10']],
                            ],
                            'power' => ['status' => 'known', 'value' => '13000'],
                            'attributes' => ['status' => 'known', 'value' => [['language_code' => 'ja', 'text' => '斬']]],
                            'types' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'ja', 'text' => '海賊王'], ['language_code' => 'ja', 'text' => 'ロジャー海賊団']],
                            ],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'ja', 'text' => '赤']]],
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
                                                'language_code' => 'ja',
                                                'text' => "【速攻】(このカードは登場したターンにアタックできる)\n相手が【ブロッカー】を発動した時、自分か相手のライフが0枚の場合、自分はゲームに勝利する。",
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
        'parent' => ['one-piece', 'korean', 'romance-dawn', 'ko'],
        'definitions' => [
            'one-piece-op01-001' => $sharedDefinitions['one-piece-op01-001'],
            'one-piece-op01-014' => [
                'name' => '징베',
                'fields' => [
                    'category' => '캐릭터',
                    'types' => ['어인족', '밀짚모자 일당'],
                    'colors' => ['적색'],
                    'attributes' => ['타격'],
                    'cost' => [['kind' => 'resource', 'symbol' => 'DON!!', 'quantity' => '4']],
                    'power' => '5000',
                ],
                'abilities' => [
                    'text-1' => [
                        'kind' => 'effect',
                        'reference_text' => "【블로커】(상대의 어택 선언 후, 이 카드를 레스트로 하고 어택의 대상을 이 카드로 할 수 있다)\n【두웅!!×1】 【블록 시】 자신의 패에서 코스트 2 이하인 적색 캐릭터 카드를 1장까지 등장시킨다.",
                    ],
                ],
                'reference_language' => 'ko',
                'sources' => [
                    [
                        'url' => 'https://www.onepiece-cardgame.kr/cardlist.do?categories=&colors=&freewords=&illustrations=&series=%5BOPK-01%5D+%EB%B6%80%EC%8A%A4%ED%84%B0+%ED%8C%A9+ROMANCE+DAWN',
                        'organization' => 'Bandai Korean licensed distributor',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'ko', 'field' => 'card_gallery'],
                    ],
                ],
            ],
        ],
        'printings' => [
            'one-piece-korean-romance-dawn-ko-op01-001' => [
                'number' => 'OP01-001',
                'rarity' => 'L',
                'name' => '롤로노아 조로',
                'card' => 'one-piece-op01-001',
                'group' => 'one-piece-op01-001',
                'source_identity' => [
                    'provider' => 'bandai-korean-licensed-distributor',
                    'identifier' => 'OP01-001',
                    'language_code' => 'ko',
                    'release' => 'romance-dawn',
                    'illustration' => 'base',
                ],
                'sources' => [
                    [
                        'url' => 'https://www.onepiece-cardgame.kr/cardlist.do?categories=&colors=&freewords=&illustrations=&series=%5BOPK-01%5D+%EB%B6%80%EC%8A%A4%ED%84%B0+%ED%8C%A9+ROMANCE+DAWN',
                        'organization' => 'Bandai Korean licensed distributor',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'ko', 'field' => 'card_gallery'],
                    ],
                ],
                'images' => ['front' => 'one-piece-korean-romance-dawn-ko-op01-001-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'ko', 'text' => '롤로노아 조로']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'ko', 'text' => '리더']]],
                            'power' => ['status' => 'known', 'value' => '5000'],
                            'attributes' => ['status' => 'known', 'value' => [['language_code' => 'ko', 'text' => '참격']]],
                            'life' => ['status' => 'known', 'value' => 5],
                            'types' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'ko', 'text' => '초신성'], ['language_code' => 'ko', 'text' => '밀짚모자 일당']],
                            ],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'ko', 'text' => '적색']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'effect',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'ko', 'text' => '【두웅!!×1】【자신의 턴 동안】자신의 모든 캐릭터의 파워 +1000.']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'one-piece-korean-romance-dawn-ko-op01-001-p1' => [
                'number' => 'OP01-001',
                'rarity' => 'L',
                'name' => '롤로노아 조로',
                'card' => 'one-piece-op01-001',
                'group' => 'one-piece-op01-001',
                'source_identity' => [
                    'provider' => 'bandai-korean-licensed-distributor',
                    'identifier' => 'OP01-001_p1',
                    'language_code' => 'ko',
                    'release' => 'romance-dawn',
                    'illustration' => 'parallel_art',
                ],
                'sources' => [
                    [
                        'url' => 'https://www.onepiece-cardgame.kr/cardlist.do?categories=&colors=&freewords=&illustrations=&series=%5BOPK-01%5D+%EB%B6%80%EC%8A%A4%ED%84%B0+%ED%8C%A9+ROMANCE+DAWN',
                        'organization' => 'Bandai Korean licensed distributor',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'ko', 'field' => 'card_gallery'],
                    ],
                ],
                'images' => ['front' => 'one-piece-korean-romance-dawn-ko-op01-001-p1-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'ko', 'text' => '롤로노아 조로']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'ko', 'text' => '리더']]],
                            'power' => ['status' => 'known', 'value' => '5000'],
                            'attributes' => ['status' => 'known', 'value' => [['language_code' => 'ko', 'text' => '참격']]],
                            'life' => ['status' => 'known', 'value' => 5],
                            'types' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'ko', 'text' => '초신성'], ['language_code' => 'ko', 'text' => '밀짚모자 일당']],
                            ],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'ko', 'text' => '적색']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'effect',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'ko', 'text' => '【두웅!!×1】【자신의 턴 동안】자신의 모든 캐릭터의 파워 +1000.']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'one-piece-korean-romance-dawn-ko-op01-014' => [
                'number' => 'OP01-014',
                'rarity' => 'UC',
                'name' => '징베',
                'card' => 'one-piece-op01-014',
                'source_identity' => [
                    'provider' => 'bandai-korean-licensed-distributor',
                    'identifier' => 'OP01-014',
                    'language_code' => 'ko',
                    'release' => 'romance-dawn',
                    'illustration' => 'base',
                ],
                'sources' => [
                    [
                        'url' => 'https://www.onepiece-cardgame.kr/cardlist.do?categories=&colors=&freewords=&illustrations=&series=%5BOPK-01%5D+%EB%B6%80%EC%8A%A4%ED%84%B0+%ED%8C%A9+ROMANCE+DAWN',
                        'organization' => 'Bandai Korean licensed distributor',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'ko', 'field' => 'card_gallery'],
                    ],
                ],
                'images' => ['front' => 'one-piece-korean-romance-dawn-ko-op01-014-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'ko', 'text' => '징베']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'ko', 'text' => '캐릭터']]],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'DON!!', 'quantity' => '4']],
                            ],
                            'power' => ['status' => 'known', 'value' => '5000'],
                            'attributes' => ['status' => 'known', 'value' => [['language_code' => 'ko', 'text' => '타격']]],
                            'types' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'ko', 'text' => '어인족'], ['language_code' => 'ko', 'text' => '밀짚모자 일당']],
                            ],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'ko', 'text' => '적색']]],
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
                                                'language_code' => 'ko',
                                                'text' => "【블로커】(상대의 어택 선언 후, 이 카드를 레스트로 하고 어택의 대상을 이 카드로 할 수 있다)\n【두웅!!×1】 【블록 시】 자신의 패에서 코스트 2 이하인 적색 캐릭터 카드를 1장까지 등장시킨다.",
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
        'parent' => ['one-piece', 'chinese', 'romance-dawn', 'zh-Hans'],
        'definitions' => [
            'one-piece-op01-001' => $sharedDefinitions['one-piece-op01-001'],
            'one-piece-op01-023' => [
                'name' => '马尔高',
                'fields' => [
                    'category' => '角色',
                    'types' => ['原白胡子海盗团'],
                    'colors' => ['红色'],
                    'attributes' => ['特'],
                    'cost' => [['kind' => 'resource', 'symbol' => 'DON!!', 'quantity' => '3']],
                    'power' => '5000',
                    'counter' => 1000,
                ],
                'reference_language' => 'zh-Hans',
                'sources' => [
                    [
                        'url' => 'https://github.com/hotavocado/koala-kollect-data',
                        'organization' => 'Koala Kollect Labs (Bandai China observation)',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'zh-Hans', 'field' => 'card_gallery'],
                    ],
                    [
                        'url' => 'https://www.onepiece-cardgame.cn/products/detail?id=17&type=1',
                        'organization' => 'Bandai China',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'zh-Hans', 'field' => 'release'],
                    ],
                ],
            ],
            'one-piece-op01-055' => [
                'name' => '成为我的『武士』吧！！！',
                'fields' => [
                    'category' => '事件',
                    'types' => ['和之国', '光月家'],
                    'colors' => ['绿色'],
                    'cost' => [['kind' => 'resource', 'symbol' => 'DON!!', 'quantity' => '1']],
                ],
                'abilities' => ['text-1' => ['kind' => 'effect', 'reference_text' => '【主要】可以将我方2张角色转为休息状态：抽取2张卡牌。']],
                'reference_language' => 'zh-Hans',
                'sources' => [
                    [
                        'url' => 'https://github.com/hotavocado/koala-kollect-data',
                        'organization' => 'Koala Kollect Labs (Bandai China observation)',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'zh-Hans', 'field' => 'card_gallery'],
                    ],
                    [
                        'url' => 'https://www.onepiece-cardgame.cn/products/detail?id=17&type=1',
                        'organization' => 'Bandai China',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'zh-Hans', 'field' => 'release'],
                    ],
                ],
            ],
        ],
        'printings' => [
            'one-piece-chinese-romance-dawn-zh-hans-prt-8okmw8d4o0mn' => [
                'number' => 'OP01-001',
                'rarity' => 'L',
                'name' => '罗罗诺亚·佐罗',
                'card' => 'one-piece-op01-001',
                'group' => 'one-piece-op01-001',
                'source_identity' => [
                    'provider' => 'koala-kollect-labs-bandai-china-observation',
                    'identifier' => 'prt_8okmw8d4o0mn',
                    'language_code' => 'zh-Hans',
                    'release' => 'romance-dawn',
                    'illustration' => 'base',
                ],
                'sources' => [
                    [
                        'url' => 'https://github.com/hotavocado/koala-kollect-data',
                        'organization' => 'Koala Kollect Labs (Bandai China observation)',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'zh-Hans', 'field' => 'card_gallery'],
                    ],
                    [
                        'url' => 'https://www.onepiece-cardgame.cn/products/detail?id=17&type=1',
                        'organization' => 'Bandai China',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'zh-Hans', 'field' => 'release'],
                    ],
                ],
                'images' => ['front' => 'one-piece-chinese-romance-dawn-zh-hans-prt-8okmw8d4o0mn-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'zh-Hans', 'text' => '罗罗诺亚·佐罗']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'zh-Hans', 'text' => '领袖']]],
                            'power' => ['status' => 'known', 'value' => '5000'],
                            'attributes' => ['status' => 'known', 'value' => [['language_code' => 'zh-Hans', 'text' => '斩']]],
                            'life' => ['status' => 'known', 'value' => 5],
                            'types' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'zh-Hans', 'text' => '超新星'],
                                    ['language_code' => 'zh-Hans', 'text' => '草帽一伙'],
                                ],
                            ],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'zh-Hans', 'text' => '红色']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'effect',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'zh-Hans', 'text' => '【咚!!×1】【我方的回合中】我方的所有角色力量+1000。']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'one-piece-chinese-romance-dawn-zh-hans-prt-htoauz6hq39x' => [
                'number' => 'OP01-023',
                'rarity' => 'C',
                'name' => '马尔高',
                'card' => 'one-piece-op01-023',
                'source_identity' => [
                    'provider' => 'koala-kollect-labs-bandai-china-observation',
                    'identifier' => 'prt_htoauz6hq39x',
                    'language_code' => 'zh-Hans',
                    'release' => 'romance-dawn',
                    'illustration' => 'base',
                ],
                'sources' => [
                    [
                        'url' => 'https://github.com/hotavocado/koala-kollect-data',
                        'organization' => 'Koala Kollect Labs (Bandai China observation)',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'zh-Hans', 'field' => 'card_gallery'],
                    ],
                    [
                        'url' => 'https://www.onepiece-cardgame.cn/products/detail?id=17&type=1',
                        'organization' => 'Bandai China',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'zh-Hans', 'field' => 'release'],
                    ],
                ],
                'images' => ['front' => 'one-piece-chinese-romance-dawn-zh-hans-prt-htoauz6hq39x-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'zh-Hans', 'text' => '马尔高']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'zh-Hans', 'text' => '角色']]],
                            'counter' => ['status' => 'known', 'value' => 1000],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'DON!!', 'quantity' => '3']],
                            ],
                            'power' => ['status' => 'known', 'value' => '5000'],
                            'attributes' => ['status' => 'known', 'value' => [['language_code' => 'zh-Hans', 'text' => '特']]],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'zh-Hans', 'text' => '原白胡子海盗团']]],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'zh-Hans', 'text' => '红色']]],
                        ],
                        'blocks' => ['status' => 'absent'],
                    ],
                ],
            ],
            'one-piece-chinese-romance-dawn-zh-hans-prt-64kr6blrk0me' => [
                'number' => 'OP01-055',
                'rarity' => 'C',
                'name' => '成为我的『武士』吧！！！',
                'card' => 'one-piece-op01-055',
                'source_identity' => [
                    'provider' => 'koala-kollect-labs-bandai-china-observation',
                    'identifier' => 'prt_64kr6blrk0me',
                    'language_code' => 'zh-Hans',
                    'release' => 'romance-dawn',
                    'illustration' => 'base',
                ],
                'sources' => [
                    [
                        'url' => 'https://github.com/hotavocado/koala-kollect-data',
                        'organization' => 'Koala Kollect Labs (Bandai China observation)',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'zh-Hans', 'field' => 'card_gallery'],
                    ],
                    [
                        'url' => 'https://www.onepiece-cardgame.cn/products/detail?id=17&type=1',
                        'organization' => 'Bandai China',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'zh-Hans', 'field' => 'release'],
                    ],
                ],
                'images' => ['front' => 'one-piece-chinese-romance-dawn-zh-hans-prt-64kr6blrk0me-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'zh-Hans', 'text' => '成为我的『武士』吧！！！']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'DON!!', 'quantity' => '1']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'zh-Hans', 'text' => '事件']]],
                            'types' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'zh-Hans', 'text' => '和之国'],
                                    ['language_code' => 'zh-Hans', 'text' => '光月家'],
                                ],
                            ],
                            'colors' => ['status' => 'known', 'value' => [['language_code' => 'zh-Hans', 'text' => '绿色']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'effect',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'zh-Hans', 'text' => '【主要】可以将我方2张角色转为休息状态：抽取2张卡牌。']],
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
