<?php

// Définitions mécaniques réutilisées dans plusieurs éditions de ce jeu.
$sharedDefinitions = [
    'naruto-mythos-001-130-c' => [
        'name' => 'Hiruzen Sarutobi',
        'subtitle' => 'The Professor',
        'fields' => [
            'category' => 'Character',
            'chakra' => 3,
            'power' => '3',
            'affiliations' => ['Leaf Village'],
            'traits' => ['Hokage'],
        ],
        'abilities' => [
            'text-1' => [
                'kind' => 'main',
                'name' => 'MAIN',
                'reference_text' => '↯ POWERUP 2 another friendly Leaf Village character.',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://services.agenziamarketingcarpi.it/proxy/naruto/proxy.php?lang=en',
                'organization' => 'Cicaboom',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
            ],
        ],
    ],
    'naruto-mythos-tsunade-konoha-secret' => [
        'name' => 'Tsunade',
        'subtitle' => 'Fifth Hokage',
        'fields' => [
            'category' => 'Character',
            'chakra' => 7,
            'power' => '6',
            'affiliations' => ['Leaf Village'],
            'traits' => ['Sannin', 'Hokage'],
        ],
        'abilities' => [
            'text-1' => [
                'kind' => 'main',
                'name' => 'MAIN',
                'reference_text' => '↯ POWERUP 1 every friendly Leaf Village character in play.',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://services.agenziamarketingcarpi.it/proxy/naruto/proxy.php?lang=en',
                'organization' => 'Cicaboom',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
            ],
        ],
    ],
    'naruto-mythos-mission-01' => [
        'name' => 'Call for support',
        'fields' => ['category' => 'Mission'],
        'abilities' => ['text-1' => ['kind' => 'main', 'reference_text' => 'SCORE: ↯ POWERUP 2  a character in play.']],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://services.agenziamarketingcarpi.it/proxy/naruto/proxy.php?lang=en',
                'organization' => 'Cicaboom',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
            ],
        ],
    ],
    'naruto-mythos-mission-02' => [
        'name' => 'Chunin Exam',
        'fields' => ['category' => 'Mission'],
        'abilities' => [
            'text-1' => ['kind' => 'main', 'reference_text' => '⧗  All non-hidden characters in this mission have +1 Power.'],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://services.agenziamarketingcarpi.it/proxy/naruto/proxy.php?lang=en',
                'organization' => 'Cicaboom',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
            ],
        ],
    ],
    'naruto-mythos-mission-03' => [
        'name' => 'Find the traitor',
        'fields' => ['category' => 'Mission'],
        'abilities' => ['text-1' => ['kind' => 'main', 'reference_text' => 'SCORE: ↯ Opponent discards a card from hand.']],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://services.agenziamarketingcarpi.it/proxy/naruto/proxy.php?lang=en',
                'organization' => 'Cicaboom',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
            ],
        ],
    ],
    'naruto-mythos-mission-04' => [
        'name' => 'Assassination',
        'fields' => ['category' => 'Mission'],
        'abilities' => ['text-1' => ['kind' => 'main', 'reference_text' => 'SCORE: ↯ Defeat an enemy hidden character.']],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://services.agenziamarketingcarpi.it/proxy/naruto/proxy.php?lang=en',
                'organization' => 'Cicaboom',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
            ],
        ],
    ],
    'naruto-mythos-003-130-c' => [
        'name' => 'Tsunade',
        'subtitle' => 'Master Medical Ninja',
        'fields' => [
            'category' => 'Character',
            'chakra' => 3,
            'power' => '3',
            'affiliations' => ['Leaf Village'],
            'traits' => ['Sannin'],
        ],
        'abilities' => [
            'text-1' => [
                'kind' => 'main',
                'name' => 'MAIN',
                'reference_text' => '⧗ When any friendly character is defeated, gain 2 Chakra.',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://services.agenziamarketingcarpi.it/proxy/naruto/proxy.php?lang=en',
                'organization' => 'Cicaboom',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
            ],
        ],
    ],
    'naruto-mythos-005-130-c' => [
        'name' => 'Shizune',
        'subtitle' => 'Assistant to Tsunade',
        'fields' => ['category' => 'Character', 'chakra' => 2, 'power' => '1', 'affiliations' => ['Leaf Village']],
        'abilities' => ['text-1' => ['kind' => 'main', 'name' => 'MAIN', 'reference_text' => '⧗ CHAKRA +1.']],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://services.agenziamarketingcarpi.it/proxy/naruto/proxy.php?lang=en',
                'organization' => 'Cicaboom',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
            ],
        ],
    ],
    'naruto-mythos-007-130-c' => [
        'name' => 'Jiraiya',
        'subtitle' => 'Toad sage',
        'fields' => [
            'category' => 'Character',
            'chakra' => 4,
            'power' => '4',
            'affiliations' => ['Leaf Village'],
            'traits' => ['Sannin'],
        ],
        'abilities' => [
            'text-1' => ['kind' => 'main', 'name' => 'MAIN', 'reference_text' => '↯ Play a Summon character anywhere, paying 1 less.'],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://services.agenziamarketingcarpi.it/proxy/naruto/proxy.php?lang=en',
                'organization' => 'Cicaboom',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
            ],
        ],
    ],
    'naruto-mythos-010-130-c' => [
        'name' => 'Naruto Uzumaki',
        'subtitle' => 'Substitution Jutsu',
        'fields' => [
            'category' => 'Character',
            'chakra' => 3,
            'power' => '3',
            'affiliations' => ['Leaf Village'],
            'traits' => ['Team 7', 'Jutsu'],
        ],
        'abilities' => [
            'text-1' => ['kind' => 'ambush', 'name' => 'AMBUSH', 'reference_text' => '↯ Move this character from this mission.'],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://services.agenziamarketingcarpi.it/proxy/naruto/proxy.php?lang=en',
                'organization' => 'Cicaboom',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
            ],
        ],
    ],
    'naruto-mythos-011-130-c' => [
        'name' => 'Sakura Haruno',
        'subtitle' => 'Genin of Team 7',
        'fields' => [
            'category' => 'Character',
            'chakra' => 2,
            'power' => '2',
            'affiliations' => ['Leaf Village'],
            'traits' => ['Team 7'],
        ],
        'abilities' => [
            'text-1' => [
                'kind' => 'main',
                'name' => 'MAIN',
                'reference_text' => '↯ If there\'s another Team 7 character in this mission, draw a card.',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://services.agenziamarketingcarpi.it/proxy/naruto/proxy.php?lang=en',
                'organization' => 'Cicaboom',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
            ],
        ],
    ],
    'naruto-mythos-013-130-c' => [
        'name' => 'Sasuke Uchiha',
        'subtitle' => 'Last of the Uchiha Clan',
        'fields' => [
            'category' => 'Character',
            'chakra' => 2,
            'power' => '4',
            'affiliations' => ['Leaf Village'],
            'traits' => ['Team 7'],
        ],
        'abilities' => [
            'text-1' => [
                'kind' => 'main',
                'name' => 'MAIN',
                'reference_text' => '⧗ This character has -1 Power for every other non-hidden friendly character in this mission.',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://services.agenziamarketingcarpi.it/proxy/naruto/proxy.php?lang=en',
                'organization' => 'Cicaboom',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
            ],
        ],
    ],
    'naruto-mythos-015-130-c' => [
        'name' => 'Kakashi Hatake',
        'subtitle' => 'Teacher of Team 7',
        'fields' => [
            'category' => 'Character',
            'chakra' => 3,
            'power' => '3',
            'affiliations' => ['Leaf Village'],
            'traits' => ['Team 7'],
        ],
        'abilities' => [
            'text-1' => [
                'kind' => 'main',
                'name' => 'MAIN',
                'reference_text' => '⧗ Other Team 7 characters in this mission have +1 Power.',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://services.agenziamarketingcarpi.it/proxy/naruto/proxy.php?lang=en',
                'organization' => 'Cicaboom',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
            ],
        ],
    ],
    'naruto-mythos-002-130-uc' => [
        'name' => 'Hiruzen Sarutobi',
        'subtitle' => 'Third Hokage',
        'fields' => [
            'category' => 'Character',
            'chakra' => 5,
            'power' => '4',
            'affiliations' => ['Leaf Village'],
            'traits' => ['Hokage'],
        ],
        'abilities' => [
            'text-1' => [
                'kind' => 'main',
                'name' => 'MAIN',
                'reference_text' => '↯ Play a Leaf Village character anywhere paying 1 less.',
            ],
            'text-2' => [
                'kind' => 'upgrade',
                'name' => 'UPGRADE',
                'reference_text' => '↯ POWERUP 2 the character played with the MAIN effect.',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://services.agenziamarketingcarpi.it/proxy/naruto/proxy.php?lang=en',
                'organization' => 'Cicaboom',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
            ],
        ],
    ],
    'naruto-mythos-004-130-uc' => [
        'name' => 'Tsunade',
        'subtitle' => 'Mitotic Regeneration',
        'fields' => [
            'category' => 'Character',
            'chakra' => 4,
            'power' => '4',
            'affiliations' => ['Leaf Village'],
            'traits' => ['Sannin', 'Jutsu'],
        ],
        'abilities' => [
            'text-1' => [
                'kind' => 'main',
                'name' => 'MAIN',
                'reference_text' => '⧗ Defeated friendly characters go into your hand instead of your discard pile.',
            ],
            'text-2' => [
                'kind' => 'upgrade',
                'name' => 'UPGRADE',
                'reference_text' => '↯ Choose one character in your discard pile and put them into your hand.',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://services.agenziamarketingcarpi.it/proxy/naruto/proxy.php?lang=en',
                'organization' => 'Cicaboom',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
            ],
        ],
    ],
    'naruto-mythos-006-130-uc' => [
        'name' => 'Shizune',
        'subtitle' => 'Prepared Needle Shot',
        'fields' => [
            'category' => 'Character',
            'chakra' => 3,
            'power' => '2',
            'affiliations' => ['Leaf Village'],
            'traits' => ['Weapon'],
        ],
        'abilities' => [
            'text-1' => [
                'kind' => 'main',
                'name' => 'MAIN',
                'reference_text' => '↯ Move an enemy character with Power 3 or less in play.',
            ],
            'text-2' => ['kind' => 'upgrade', 'name' => 'UPGRADE', 'reference_text' => '↯ Gain 2 Chakra.'],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://services.agenziamarketingcarpi.it/proxy/naruto/proxy.php?lang=en',
                'organization' => 'Cicaboom',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
            ],
        ],
    ],
    'naruto-mythos-008-130-uc' => [
        'name' => 'Jiraiya',
        'subtitle' => 'Earth Style: Dark Swamp',
        'fields' => [
            'category' => 'Character',
            'chakra' => 5,
            'power' => '5',
            'affiliations' => ['Leaf Village'],
            'traits' => ['Sannin', 'Jutsu'],
        ],
        'abilities' => [
            'text-1' => ['kind' => 'main', 'name' => 'MAIN', 'reference_text' => '↯ Play a Summon character anywhere, paying 2 less.'],
            'text-2' => [
                'kind' => 'upgrade',
                'name' => 'UPGRADE',
                'reference_text' => '↯ Hide an enemy character with cost 3 or less in this mission.',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://services.agenziamarketingcarpi.it/proxy/naruto/proxy.php?lang=en',
                'organization' => 'Cicaboom',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
            ],
        ],
    ],
    'naruto-mythos-012-130-uc' => [
        'name' => 'Sakura Haruno',
        'subtitle' => 'Chakra Prowess',
        'fields' => [
            'category' => 'Character',
            'chakra' => 3,
            'power' => '2',
            'affiliations' => ['Leaf Village'],
            'traits' => ['Team 7'],
        ],
        'abilities' => [
            'text-1' => ['kind' => 'main', 'name' => 'MAIN', 'reference_text' => '⧗ CHAKRA +1.'],
            'text-2' => [
                'kind' => 'upgrade',
                'name' => 'UPGRADE',
                'reference_text' => '↯ Draw 1 card. If you do so, you must discard 1 card.',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://services.agenziamarketingcarpi.it/proxy/naruto/proxy.php?lang=en',
                'organization' => 'Cicaboom',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
            ],
        ],
    ],
    'naruto-mythos-014-130-uc' => [
        'name' => 'Sasuke Uchiha',
        'subtitle' => 'Sharingan',
        'fields' => [
            'category' => 'Character',
            'chakra' => 3,
            'power' => '4',
            'affiliations' => ['Leaf Village'],
            'traits' => ['Team 7', 'Kekkei Genkai'],
        ],
        'abilities' => [
            'text-1' => ['kind' => 'ambush', 'name' => 'AMBUSH', 'reference_text' => '↯ Look at the opponent\'s hand.'],
            'text-2' => [
                'kind' => 'upgrade',
                'name' => 'UPGRADE',
                'reference_text' => 'AMBUSH effect: In addition, discard 1 card. If you do so, choose 1 card in the opponent’s hand and discard it.',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://services.agenziamarketingcarpi.it/proxy/naruto/proxy.php?lang=en',
                'organization' => 'Cicaboom',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
            ],
        ],
    ],
    'naruto-mythos-104-130-r' => [
        'name' => 'Tsunade',
        'subtitle' => 'Legendary Sannin',
        'fields' => [
            'category' => 'Character',
            'chakra' => 5,
            'power' => '6',
            'affiliations' => ['Leaf Village'],
            'traits' => ['Sannin'],
        ],
        'abilities' => [
            'text-1' => [
                'kind' => 'main',
                'name' => 'MAIN',
                'reference_text' => '↯ Spend any amount of additional Chakra. POWERUP X, where X is the amount of additional Chakra spent.',
            ],
            'text-2' => ['kind' => 'upgrade', 'name' => 'UPGRADE', 'reference_text' => '↯ POWERUP X.'],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://services.agenziamarketingcarpi.it/proxy/naruto/proxy.php?lang=en',
                'organization' => 'Cicaboom',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
            ],
        ],
    ],
    'naruto-mythos-105-130-r' => [
        'name' => 'Jiraiya',
        'subtitle' => 'Summoning Jutsu',
        'fields' => [
            'category' => 'Character',
            'chakra' => 6,
            'power' => '6',
            'affiliations' => ['Leaf Village'],
            'traits' => ['Sannin', 'Jutsu'],
        ],
        'abilities' => [
            'text-1' => ['kind' => 'main', 'name' => 'MAIN', 'reference_text' => '↯ Play a Summon character anywhere, paying 3 less.'],
            'text-2' => ['kind' => 'upgrade', 'name' => 'UPGRADE', 'reference_text' => '↯ Move any enemy character from this mission.'],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://services.agenziamarketingcarpi.it/proxy/naruto/proxy.php?lang=en',
                'organization' => 'Cicaboom',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
            ],
        ],
    ],
    'naruto-mythos-106-130-r' => [
        'name' => 'Kakashi Hatake',
        'subtitle' => 'Curse Sealing',
        'fields' => [
            'category' => 'Character',
            'chakra' => 5,
            'power' => '5',
            'affiliations' => ['Leaf Village'],
            'traits' => ['Team 7', 'Jutsu'],
        ],
        'abilities' => [
            'text-1' => [
                'kind' => 'main',
                'name' => 'MAIN',
                'reference_text' => '↯ Discard the top card of an upgraded enemy character in play.',
            ],
            'text-2' => [
                'kind' => 'upgrade',
                'name' => 'UPGRADE',
                'reference_text' => 'MAIN effect: Copy any non-Upgrade instant effect (↯) from the discarded enemy character.',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://services.agenziamarketingcarpi.it/proxy/naruto/proxy.php?lang=en',
                'organization' => 'Cicaboom',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
            ],
        ],
    ],
    'naruto-mythos-107-130-r' => [
        'name' => 'Sasuke Uchiha',
        'subtitle' => 'Chidori',
        'fields' => [
            'category' => 'Character',
            'chakra' => 5,
            'power' => '6',
            'affiliations' => ['Leaf Village'],
            'traits' => ['Team 7', 'Jutsu'],
        ],
        'abilities' => [
            'text-1' => [
                'kind' => 'main',
                'name' => 'MAIN',
                'reference_text' => '↯ You must move all other non-hidden friendly characters from this mission, if able.',
            ],
            'text-2' => [
                'kind' => 'upgrade',
                'name' => 'UPGRADE',
                'reference_text' => '↯ POWERUP X where X is the number of the characters moved this way.',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://services.agenziamarketingcarpi.it/proxy/naruto/proxy.php?lang=en',
                'organization' => 'Cicaboom',
                'kind' => 'publisher',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
            ],
        ],
    ],
];

return [
    [
        'parent' => ['naruto-mythos', 'international', 'konoha-shido', 'fr'],
        'definitions' => [
            'naruto-mythos-001-130-c' => $sharedDefinitions['naruto-mythos-001-130-c'],
            'naruto-mythos-tsunade-konoha-secret' => $sharedDefinitions['naruto-mythos-tsunade-konoha-secret'],
            'naruto-mythos-mission-01' => $sharedDefinitions['naruto-mythos-mission-01'],
            'naruto-mythos-mission-02' => $sharedDefinitions['naruto-mythos-mission-02'],
            'naruto-mythos-mission-03' => $sharedDefinitions['naruto-mythos-mission-03'],
            'naruto-mythos-mission-04' => $sharedDefinitions['naruto-mythos-mission-04'],
            'naruto-mythos-003-130-c' => $sharedDefinitions['naruto-mythos-003-130-c'],
            'naruto-mythos-005-130-c' => $sharedDefinitions['naruto-mythos-005-130-c'],
            'naruto-mythos-007-130-c' => $sharedDefinitions['naruto-mythos-007-130-c'],
            'naruto-mythos-010-130-c' => $sharedDefinitions['naruto-mythos-010-130-c'],
            'naruto-mythos-011-130-c' => $sharedDefinitions['naruto-mythos-011-130-c'],
            'naruto-mythos-013-130-c' => $sharedDefinitions['naruto-mythos-013-130-c'],
            'naruto-mythos-015-130-c' => $sharedDefinitions['naruto-mythos-015-130-c'],
            'naruto-mythos-002-130-uc' => $sharedDefinitions['naruto-mythos-002-130-uc'],
            'naruto-mythos-004-130-uc' => $sharedDefinitions['naruto-mythos-004-130-uc'],
            'naruto-mythos-006-130-uc' => $sharedDefinitions['naruto-mythos-006-130-uc'],
            'naruto-mythos-008-130-uc' => $sharedDefinitions['naruto-mythos-008-130-uc'],
            'naruto-mythos-012-130-uc' => $sharedDefinitions['naruto-mythos-012-130-uc'],
            'naruto-mythos-014-130-uc' => $sharedDefinitions['naruto-mythos-014-130-uc'],
            'naruto-mythos-104-130-r' => $sharedDefinitions['naruto-mythos-104-130-r'],
            'naruto-mythos-105-130-r' => $sharedDefinitions['naruto-mythos-105-130-r'],
            'naruto-mythos-106-130-r' => $sharedDefinitions['naruto-mythos-106-130-r'],
            'naruto-mythos-107-130-r' => $sharedDefinitions['naruto-mythos-107-130-r'],
        ],
        'printings' => [
            'naruto-mythos-international-konoha-shido-fr-nm-s1e1-c001fav1' => [
                'number' => '1',
                'denominator' => '130',
                'rarity' => 'C',
                'name' => 'Hiruzen Sarutobi',
                'card' => 'naruto-mythos-001-130-c',
                'source_identity' => [
                    'provider' => 'cicaboom',
                    'identifier' => 'NM-S1E1-C001FAV1',
                    'language_code' => 'fr',
                    'release' => '1st edition',
                    'illustration' => 'Full Art',
                ],
                'sources' => [
                    [
                        'url' => 'https://services.agenziamarketingcarpi.it/proxy/naruto/proxy.php?lang=fr',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://narutomythos.com/fr/galerie',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'catalogue'],
                    ],
                ],
                'images' => ['front' => 'naruto-mythos-international-konoha-shido-fr-nm-s1e1-c001fav1-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Hiruzen Sarutobi']]],
                            'subtitle' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Le Professeur']]],
                            'flavor_text' => ['status' => 'absent'],
                            'traits' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Hokage']]],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Personnage']]],
                            'chakra' => ['status' => 'known', 'value' => 3],
                            'affiliations' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Konoha']]],
                            'power' => ['status' => 'known', 'value' => '3'],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'main',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'MAIN']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            ['language_code' => 'fr', 'text' => '↯ POWERUP 2 un autre personnage allié de Konoha.'],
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
            'naruto-mythos-international-konoha-shido-fr-nm-s1e1-s131v1' => [
                'number' => '131',
                'denominator' => '130',
                'rarity' => 'S',
                'name' => 'Tsunade',
                'card' => 'naruto-mythos-tsunade-konoha-secret',
                'group' => 'naruto-tsunade-konoha-secret',
                'source_identity' => [
                    'provider' => 'cicaboom',
                    'identifier' => 'NM-S1E1-S131V1',
                    'language_code' => 'fr',
                    'release' => '1st edition',
                    'illustration' => 'V1',
                ],
                'sources' => [
                    [
                        'url' => 'https://services.agenziamarketingcarpi.it/proxy/naruto/proxy.php?lang=fr',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://narutomythos.com/fr/galerie',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'catalogue'],
                    ],
                ],
                'images' => ['front' => 'naruto-mythos-international-konoha-shido-fr-nm-s1e1-s131v1-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Tsunade']]],
                            'subtitle' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Cinquième Hokage']]],
                            'flavor_text' => ['status' => 'absent'],
                            'traits' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'Le Trio Légendaire'],
                                    ['language_code' => 'fr', 'text' => 'Hokage'],
                                ],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Personnage']]],
                            'chakra' => ['status' => 'known', 'value' => 7],
                            'affiliations' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Konoha']]],
                            'power' => ['status' => 'known', 'value' => '6'],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'main',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'MAIN']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => '↯ POWERUP 1 chaque personnage allié de Konoha en jeu.',
                                            ],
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
            'naruto-mythos-international-konoha-shido-fr-nm-s1e1-sv131v1' => [
                'number' => '131/130 V',
                'rarity' => 'SV',
                'name' => 'Tsunade',
                'card' => 'naruto-mythos-tsunade-konoha-secret',
                'group' => 'naruto-tsunade-konoha-secret',
                'source_identity' => [
                    'provider' => 'cicaboom',
                    'identifier' => 'NM-S1E1-SV131V1',
                    'language_code' => 'fr',
                    'release' => '1st edition',
                    'illustration' => 'V1',
                ],
                'sources' => [
                    [
                        'url' => 'https://services.agenziamarketingcarpi.it/proxy/naruto/proxy.php?lang=fr',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://narutomythos.com/fr/galerie',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'catalogue'],
                    ],
                ],
                'images' => ['front' => 'naruto-mythos-international-konoha-shido-fr-nm-s1e1-sv131v1-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Tsunade']]],
                            'subtitle' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Cinquième Hokage']]],
                            'flavor_text' => ['status' => 'absent'],
                            'traits' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'Le Trio Légendaire'],
                                    ['language_code' => 'fr', 'text' => 'Hokage'],
                                ],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Personnage']]],
                            'chakra' => ['status' => 'known', 'value' => 7],
                            'affiliations' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Konoha']]],
                            'power' => ['status' => 'known', 'value' => '6'],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'main',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'MAIN']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => '↯ POWERUP 1 chaque personnage allié de Konoha en jeu.',
                                            ],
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
            'naruto-mythos-international-konoha-shido-fr-nm-s1e1-mss001v1' => [
                'number' => '1',
                'name' => 'Appel De Soutien',
                'card' => 'naruto-mythos-mission-01',
                'source_identity' => [
                    'provider' => 'cicaboom',
                    'identifier' => 'NM-S1E1-MSS001V1',
                    'language_code' => 'fr',
                    'release' => '1st edition',
                ],
                'sources' => [
                    [
                        'url' => 'https://services.agenziamarketingcarpi.it/proxy/naruto/proxy.php?lang=fr',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://narutomythos.com/fr/galerie',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'catalogue'],
                    ],
                ],
                'images' => ['front' => 'naruto-mythos-international-konoha-shido-fr-nm-s1e1-mss001v1-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Appel De Soutien']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Mission']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'main',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'SCORE']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'fr', 'text' => '↯ POWERUP 2 un personnage en jeu.']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'known', 'value' => '1'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'naruto-mythos-international-konoha-shido-fr-nm-s1e1-mss002v1' => [
                'number' => '2',
                'name' => 'Examen Chûnin',
                'card' => 'naruto-mythos-mission-02',
                'source_identity' => [
                    'provider' => 'cicaboom',
                    'identifier' => 'NM-S1E1-MSS002V1',
                    'language_code' => 'fr',
                    'release' => '1st edition',
                ],
                'sources' => [
                    [
                        'url' => 'https://services.agenziamarketingcarpi.it/proxy/naruto/proxy.php?lang=fr',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://narutomythos.com/fr/galerie',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'catalogue'],
                    ],
                ],
                'images' => ['front' => 'naruto-mythos-international-konoha-shido-fr-nm-s1e1-mss002v1-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Examen Chûnin']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Mission']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'main',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => '⧗ Tous les personnages non cachés dans cette mission ont +1 Power.',
                                            ],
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
            'naruto-mythos-international-konoha-shido-fr-nm-s1e1-mss003v1' => [
                'number' => '3',
                'name' => 'Trouver Le Traître',
                'card' => 'naruto-mythos-mission-03',
                'source_identity' => [
                    'provider' => 'cicaboom',
                    'identifier' => 'NM-S1E1-MSS003V1',
                    'language_code' => 'fr',
                    'release' => '1st edition',
                ],
                'sources' => [
                    [
                        'url' => 'https://services.agenziamarketingcarpi.it/proxy/naruto/proxy.php?lang=fr',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://narutomythos.com/fr/galerie',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'catalogue'],
                    ],
                ],
                'images' => ['front' => 'naruto-mythos-international-konoha-shido-fr-nm-s1e1-mss003v1-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Trouver Le Traître']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Mission']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'main',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'SCORE']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            ['language_code' => 'fr', 'text' => '↯ L\'adversaire défausse une carte de sa main.'],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'known', 'value' => '1'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'naruto-mythos-international-konoha-shido-fr-nm-s1e1-mss004v1' => [
                'number' => '4',
                'name' => 'Assassinat',
                'card' => 'naruto-mythos-mission-04',
                'source_identity' => [
                    'provider' => 'cicaboom',
                    'identifier' => 'NM-S1E1-MSS004V1',
                    'language_code' => 'fr',
                    'release' => '1st edition',
                ],
                'sources' => [
                    [
                        'url' => 'https://services.agenziamarketingcarpi.it/proxy/naruto/proxy.php?lang=fr',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://narutomythos.com/fr/galerie',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'catalogue'],
                    ],
                ],
                'images' => ['front' => 'naruto-mythos-international-konoha-shido-fr-nm-s1e1-mss004v1-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Assassinat']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Mission']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'main',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'SCORE']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => '↯ Envoyez dans la défausse un personnage ennemi caché en jeu.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'known', 'value' => '1'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'naruto-mythos-international-konoha-shido-fr-nm-s1e1-c003fav1' => [
                'number' => '3',
                'denominator' => '130',
                'rarity' => 'C',
                'name' => 'Tsunade',
                'card' => 'naruto-mythos-003-130-c',
                'source_identity' => [
                    'provider' => 'cicaboom',
                    'identifier' => 'NM-S1E1-C003FAV1',
                    'language_code' => 'fr',
                    'release' => '1st edition',
                    'illustration' => 'Full Art',
                ],
                'sources' => [
                    [
                        'url' => 'https://services.agenziamarketingcarpi.it/proxy/naruto/proxy.php?lang=fr',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://narutomythos.com/fr/galerie',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'catalogue'],
                    ],
                ],
                'images' => ['front' => 'naruto-mythos-international-konoha-shido-fr-nm-s1e1-c003fav1-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Tsunade']]],
                            'subtitle' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Maître Ninja Médical']],
                            ],
                            'flavor_text' => ['status' => 'absent'],
                            'traits' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Le Trio Légendaire']]],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Personnage']]],
                            'chakra' => ['status' => 'known', 'value' => 3],
                            'affiliations' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Konoha']]],
                            'power' => ['status' => 'known', 'value' => '3'],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'main',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'MAIN']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => '⧗ Quand un personnage allié est vaincu, gagnez 2 Chakra.',
                                            ],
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
            'naruto-mythos-international-konoha-shido-fr-nm-s1e1-c005fav1' => [
                'number' => '5',
                'denominator' => '130',
                'rarity' => 'C',
                'name' => 'Shizune',
                'card' => 'naruto-mythos-005-130-c',
                'source_identity' => [
                    'provider' => 'cicaboom',
                    'identifier' => 'NM-S1E1-C005FAV1',
                    'language_code' => 'fr',
                    'release' => '1st edition',
                    'illustration' => 'Full Art',
                ],
                'sources' => [
                    [
                        'url' => 'https://services.agenziamarketingcarpi.it/proxy/naruto/proxy.php?lang=fr',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://narutomythos.com/fr/galerie',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'catalogue'],
                    ],
                ],
                'images' => ['front' => 'naruto-mythos-international-konoha-shido-fr-nm-s1e1-c005fav1-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Shizune']]],
                            'subtitle' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Assistante de Tsunade']],
                            ],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Personnage']]],
                            'chakra' => ['status' => 'known', 'value' => 2],
                            'affiliations' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Konoha']]],
                            'power' => ['status' => 'known', 'value' => '1'],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'main',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'MAIN']]],
                                    'text' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => '⧗ CHAKRA +1.']]],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'naruto-mythos-international-konoha-shido-fr-nm-s1e1-c007fav1' => [
                'number' => '7',
                'denominator' => '130',
                'rarity' => 'C',
                'name' => 'Jiraya',
                'card' => 'naruto-mythos-007-130-c',
                'source_identity' => [
                    'provider' => 'cicaboom',
                    'identifier' => 'NM-S1E1-C007FAV1',
                    'language_code' => 'fr',
                    'release' => '1st edition',
                    'illustration' => 'Full Art',
                ],
                'sources' => [
                    [
                        'url' => 'https://services.agenziamarketingcarpi.it/proxy/naruto/proxy.php?lang=fr',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://narutomythos.com/fr/galerie',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'catalogue'],
                    ],
                ],
                'images' => ['front' => 'naruto-mythos-international-konoha-shido-fr-nm-s1e1-c007fav1-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Jiraya']]],
                            'subtitle' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Ermite des Crapauds']],
                            ],
                            'flavor_text' => ['status' => 'absent'],
                            'traits' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Le Trio Légendaire']]],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Personnage']]],
                            'chakra' => ['status' => 'known', 'value' => 4],
                            'affiliations' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Konoha']]],
                            'power' => ['status' => 'known', 'value' => '4'],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'main',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'MAIN']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => '↯ Jouez un personnage Invocation n\'importe où en payant 1 de moins.',
                                            ],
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
            'naruto-mythos-international-konoha-shido-fr-nm-s1e1-c010fav1' => [
                'number' => '10',
                'denominator' => '130',
                'rarity' => 'C',
                'name' => 'Naruto Uzumaki',
                'card' => 'naruto-mythos-010-130-c',
                'source_identity' => [
                    'provider' => 'cicaboom',
                    'identifier' => 'NM-S1E1-C010FAV1',
                    'language_code' => 'fr',
                    'release' => '1st edition',
                    'illustration' => 'Full Art',
                ],
                'sources' => [
                    [
                        'url' => 'https://services.agenziamarketingcarpi.it/proxy/naruto/proxy.php?lang=fr',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://narutomythos.com/fr/galerie',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'catalogue'],
                    ],
                ],
                'images' => ['front' => 'naruto-mythos-international-konoha-shido-fr-nm-s1e1-c010fav1-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Naruto Uzumaki']]],
                            'subtitle' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Permutation']]],
                            'flavor_text' => ['status' => 'absent'],
                            'traits' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'Équipe 7'],
                                    ['language_code' => 'fr', 'text' => 'Jutsu'],
                                ],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Personnage']]],
                            'chakra' => ['status' => 'known', 'value' => 3],
                            'affiliations' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Konoha']]],
                            'power' => ['status' => 'known', 'value' => '3'],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ambush',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'AMBUSH']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'fr', 'text' => '↯ Déplacez ce personnage de cette mission.']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'naruto-mythos-international-konoha-shido-fr-nm-s1e1-c011fav1' => [
                'number' => '11',
                'denominator' => '130',
                'rarity' => 'C',
                'name' => 'Sakura Haruno',
                'card' => 'naruto-mythos-011-130-c',
                'source_identity' => [
                    'provider' => 'cicaboom',
                    'identifier' => 'NM-S1E1-C011FAV1',
                    'language_code' => 'fr',
                    'release' => '1st edition',
                    'illustration' => 'Full Art',
                ],
                'sources' => [
                    [
                        'url' => 'https://services.agenziamarketingcarpi.it/proxy/naruto/proxy.php?lang=fr',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://narutomythos.com/fr/galerie',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'catalogue'],
                    ],
                ],
                'images' => ['front' => 'naruto-mythos-international-konoha-shido-fr-nm-s1e1-c011fav1-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Sakura Haruno']]],
                            'subtitle' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Genin de l\'Équipe 7']],
                            ],
                            'flavor_text' => ['status' => 'absent'],
                            'traits' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Équipe 7']]],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Personnage']]],
                            'chakra' => ['status' => 'known', 'value' => 2],
                            'affiliations' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Konoha']]],
                            'power' => ['status' => 'known', 'value' => '2'],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'main',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'MAIN']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => '↯ S\'il y a un autre personnage Équipe 7 dans cette mission, piochez une carte.',
                                            ],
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
            'naruto-mythos-international-konoha-shido-fr-nm-s1e1-c013fav1' => [
                'number' => '13',
                'denominator' => '130',
                'rarity' => 'C',
                'name' => 'Sasuke Uchiwa',
                'card' => 'naruto-mythos-013-130-c',
                'source_identity' => [
                    'provider' => 'cicaboom',
                    'identifier' => 'NM-S1E1-C013FAV1',
                    'language_code' => 'fr',
                    'release' => '1st edition',
                    'illustration' => 'Full Art',
                ],
                'sources' => [
                    [
                        'url' => 'https://services.agenziamarketingcarpi.it/proxy/naruto/proxy.php?lang=fr',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://narutomythos.com/fr/galerie',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'catalogue'],
                    ],
                ],
                'images' => ['front' => 'naruto-mythos-international-konoha-shido-fr-nm-s1e1-c013fav1-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Sasuke Uchiwa']]],
                            'subtitle' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Dernier du Clan Uchiwa']],
                            ],
                            'flavor_text' => ['status' => 'absent'],
                            'traits' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Équipe 7']]],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Personnage']]],
                            'chakra' => ['status' => 'known', 'value' => 2],
                            'affiliations' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Konoha']]],
                            'power' => ['status' => 'known', 'value' => '4'],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'main',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'MAIN']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => '⧗ Ce personnage a -1 Power pour chaque autre personnage allié non caché dans cette mission.',
                                            ],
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
            'naruto-mythos-international-konoha-shido-fr-nm-s1e1-c015fav1' => [
                'number' => '15',
                'denominator' => '130',
                'rarity' => 'C',
                'name' => 'Kakashi Hatake',
                'card' => 'naruto-mythos-015-130-c',
                'source_identity' => [
                    'provider' => 'cicaboom',
                    'identifier' => 'NM-S1E1-C015FAV1',
                    'language_code' => 'fr',
                    'release' => '1st edition',
                    'illustration' => 'Full Art',
                ],
                'sources' => [
                    [
                        'url' => 'https://services.agenziamarketingcarpi.it/proxy/naruto/proxy.php?lang=fr',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://narutomythos.com/fr/galerie',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'catalogue'],
                    ],
                ],
                'images' => ['front' => 'naruto-mythos-international-konoha-shido-fr-nm-s1e1-c015fav1-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Kakashi Hatake']]],
                            'subtitle' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Sensei de l\'Équipe 7']],
                            ],
                            'flavor_text' => ['status' => 'absent'],
                            'traits' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Équipe 7']]],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Personnage']]],
                            'chakra' => ['status' => 'known', 'value' => 3],
                            'affiliations' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Konoha']]],
                            'power' => ['status' => 'known', 'value' => '3'],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'main',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'MAIN']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => '⧗ Les autres personnages Équipe 7 dans cette mission ont +1 Power.',
                                            ],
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
            'naruto-mythos-international-konoha-shido-fr-nm-s1e1-uc002fav1' => [
                'number' => '2',
                'denominator' => '130',
                'rarity' => 'UC',
                'name' => 'Hiruzen Sarutobi',
                'card' => 'naruto-mythos-002-130-uc',
                'source_identity' => [
                    'provider' => 'cicaboom',
                    'identifier' => 'NM-S1E1-UC002FAV1',
                    'language_code' => 'fr',
                    'release' => '1st edition',
                    'illustration' => 'Full Art',
                ],
                'sources' => [
                    [
                        'url' => 'https://services.agenziamarketingcarpi.it/proxy/naruto/proxy.php?lang=fr',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://narutomythos.com/fr/galerie',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'catalogue'],
                    ],
                ],
                'images' => ['front' => 'naruto-mythos-international-konoha-shido-fr-nm-s1e1-uc002fav1-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Hiruzen Sarutobi']]],
                            'subtitle' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Troisième Hokage']]],
                            'flavor_text' => ['status' => 'absent'],
                            'traits' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Hokage']]],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Personnage']]],
                            'chakra' => ['status' => 'known', 'value' => 5],
                            'affiliations' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Konoha']]],
                            'power' => ['status' => 'known', 'value' => '4'],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'main',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'MAIN']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => '↯ Jouez un personnage de Konoha n\'importe où en payant 1 de moins.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'upgrade',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'UPGRADE']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            ['language_code' => 'fr', 'text' => '↯ POWERUP 2 le personnage joué avec l\'effet MAIN.'],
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
            'naruto-mythos-international-konoha-shido-fr-nm-s1e1-uc004fav1' => [
                'number' => '4',
                'denominator' => '130',
                'rarity' => 'UC',
                'name' => 'Tsunade',
                'card' => 'naruto-mythos-004-130-uc',
                'source_identity' => [
                    'provider' => 'cicaboom',
                    'identifier' => 'NM-S1E1-UC004FAV1',
                    'language_code' => 'fr',
                    'release' => '1st edition',
                    'illustration' => 'Full Art',
                ],
                'sources' => [
                    [
                        'url' => 'https://services.agenziamarketingcarpi.it/proxy/naruto/proxy.php?lang=fr',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://narutomythos.com/fr/galerie',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'catalogue'],
                    ],
                ],
                'images' => ['front' => 'naruto-mythos-international-konoha-shido-fr-nm-s1e1-uc004fav1-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Tsunade']]],
                            'subtitle' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'La Création et le Renouveau']],
                            ],
                            'flavor_text' => ['status' => 'absent'],
                            'traits' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'Le Trio Légendaire'],
                                    ['language_code' => 'fr', 'text' => 'Jutsu'],
                                ],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Personnage']]],
                            'chakra' => ['status' => 'known', 'value' => 4],
                            'affiliations' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Konoha']]],
                            'power' => ['status' => 'known', 'value' => '4'],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'main',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'MAIN']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => '⧗ Les personnages alliés vaincus vont dans votre main au lieu de votre pile de défausse.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'upgrade',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'UPGRADE']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => '↯ Choisissez un personnage dans votre pile de défausse et placez-le dans votre main.',
                                            ],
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
            'naruto-mythos-international-konoha-shido-fr-nm-s1e1-uc006fav1' => [
                'number' => '6',
                'denominator' => '130',
                'rarity' => 'UC',
                'name' => 'Shizune',
                'card' => 'naruto-mythos-006-130-uc',
                'source_identity' => [
                    'provider' => 'cicaboom',
                    'identifier' => 'NM-S1E1-UC006FAV1',
                    'language_code' => 'fr',
                    'release' => '1st edition',
                    'illustration' => 'Full Art',
                ],
                'sources' => [
                    [
                        'url' => 'https://services.agenziamarketingcarpi.it/proxy/naruto/proxy.php?lang=fr',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://narutomythos.com/fr/galerie',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'catalogue'],
                    ],
                ],
                'images' => ['front' => 'naruto-mythos-international-konoha-shido-fr-nm-s1e1-uc006fav1-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Shizune']]],
                            'subtitle' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Tir d\'Aiguilles préparé']],
                            ],
                            'flavor_text' => ['status' => 'absent'],
                            'traits' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Buki']]],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Personnage']]],
                            'chakra' => ['status' => 'known', 'value' => 3],
                            'affiliations' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Konoha']]],
                            'power' => ['status' => 'known', 'value' => '2'],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'main',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'MAIN']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => '↯ Déplacez un personnage ennemi en jeu avec une Power de 3 ou moins.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'upgrade',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'UPGRADE']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'fr', 'text' => '↯ Gagnez 2 Chakra.']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'naruto-mythos-international-konoha-shido-fr-nm-s1e1-uc008fav1' => [
                'number' => '8',
                'denominator' => '130',
                'rarity' => 'UC',
                'name' => 'Jiraya',
                'card' => 'naruto-mythos-008-130-uc',
                'source_identity' => [
                    'provider' => 'cicaboom',
                    'identifier' => 'NM-S1E1-UC008FAV1',
                    'language_code' => 'fr',
                    'release' => '1st edition',
                    'illustration' => 'Full Art',
                ],
                'sources' => [
                    [
                        'url' => 'https://services.agenziamarketingcarpi.it/proxy/naruto/proxy.php?lang=fr',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://narutomythos.com/fr/galerie',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'catalogue'],
                    ],
                ],
                'images' => ['front' => 'naruto-mythos-international-konoha-shido-fr-nm-s1e1-uc008fav1-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Jiraya']]],
                            'subtitle' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Doton, Les Marécages des Limbes']],
                            ],
                            'flavor_text' => ['status' => 'absent'],
                            'traits' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'Le Trio Légendaire'],
                                    ['language_code' => 'fr', 'text' => 'Jutsu'],
                                ],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Personnage']]],
                            'chakra' => ['status' => 'known', 'value' => 5],
                            'affiliations' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Konoha']]],
                            'power' => ['status' => 'known', 'value' => '5'],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'main',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'MAIN']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => '↯ Jouez un personnage Invocation n\'importe où en payant 2 de moins.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'upgrade',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'UPGRADE']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => '↯ Cachez un personnage ennemi dont le coût est de 3 ou moins dans cette mission.',
                                            ],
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
            'naruto-mythos-international-konoha-shido-fr-nm-s1e1-uc012fav1' => [
                'number' => '12',
                'denominator' => '130',
                'rarity' => 'UC',
                'name' => 'Sakura Haruno',
                'card' => 'naruto-mythos-012-130-uc',
                'source_identity' => [
                    'provider' => 'cicaboom',
                    'identifier' => 'NM-S1E1-UC012FAV1',
                    'language_code' => 'fr',
                    'release' => '1st edition',
                    'illustration' => 'Full Art',
                ],
                'sources' => [
                    [
                        'url' => 'https://services.agenziamarketingcarpi.it/proxy/naruto/proxy.php?lang=fr',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://narutomythos.com/fr/galerie',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'catalogue'],
                    ],
                ],
                'images' => ['front' => 'naruto-mythos-international-konoha-shido-fr-nm-s1e1-uc012fav1-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Sakura Haruno']]],
                            'subtitle' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Maîtrise du Chakra']]],
                            'flavor_text' => ['status' => 'absent'],
                            'traits' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Équipe 7']]],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Personnage']]],
                            'chakra' => ['status' => 'known', 'value' => 3],
                            'affiliations' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Konoha']]],
                            'power' => ['status' => 'known', 'value' => '2'],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'main',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'MAIN']]],
                                    'text' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => '⧗ CHAKRA +1.']]],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'upgrade',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'UPGRADE']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => '↯ Piochez jusqu\'à 1 carte. Si vous le faites, vous devez défausser 1 carte.',
                                            ],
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
            'naruto-mythos-international-konoha-shido-fr-nm-s1e1-uc014fav1' => [
                'number' => '14',
                'denominator' => '130',
                'rarity' => 'UC',
                'name' => 'Sasuke Uchiwa',
                'card' => 'naruto-mythos-014-130-uc',
                'source_identity' => [
                    'provider' => 'cicaboom',
                    'identifier' => 'NM-S1E1-UC014FAV1',
                    'language_code' => 'fr',
                    'release' => '1st edition',
                    'illustration' => 'Full Art',
                ],
                'sources' => [
                    [
                        'url' => 'https://services.agenziamarketingcarpi.it/proxy/naruto/proxy.php?lang=fr',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://narutomythos.com/fr/galerie',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'catalogue'],
                    ],
                ],
                'images' => ['front' => 'naruto-mythos-international-konoha-shido-fr-nm-s1e1-uc014fav1-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Sasuke Uchiwa']]],
                            'subtitle' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Sharingan']]],
                            'flavor_text' => ['status' => 'absent'],
                            'traits' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'Équipe 7'],
                                    ['language_code' => 'fr', 'text' => 'Attribut Génétique'],
                                ],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Personnage']]],
                            'chakra' => ['status' => 'known', 'value' => 3],
                            'affiliations' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Konoha']]],
                            'power' => ['status' => 'known', 'value' => '4'],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ambush',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'AMBUSH']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'fr', 'text' => '↯ Regardez la main de l\'adversaire.']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'upgrade',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'UPGRADE']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => 'Effet AMBUSH : De plus, défaussez 1 carte. Si vous le faites, choisissez 1 carte dans la main de l\'adversaire et défaussez-la.',
                                            ],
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
            'naruto-mythos-international-konoha-shido-fr-nm-s1e1-r104v1' => [
                'number' => '104',
                'denominator' => '130',
                'rarity' => 'R',
                'name' => 'Tsunade',
                'card' => 'naruto-mythos-104-130-r',
                'source_identity' => [
                    'provider' => 'cicaboom',
                    'identifier' => 'NM-S1E1-R104V1',
                    'language_code' => 'fr',
                    'release' => '1st edition',
                ],
                'sources' => [
                    [
                        'url' => 'https://services.agenziamarketingcarpi.it/proxy/naruto/proxy.php?lang=fr',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://narutomythos.com/fr/galerie',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'catalogue'],
                    ],
                ],
                'images' => ['front' => 'naruto-mythos-international-konoha-shido-fr-nm-s1e1-r104v1-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Tsunade']]],
                            'subtitle' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Le Trio Légendaire']]],
                            'flavor_text' => ['status' => 'absent'],
                            'traits' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Le Trio Légendaire']]],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Personnage']]],
                            'chakra' => ['status' => 'known', 'value' => 5],
                            'affiliations' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Konoha']]],
                            'power' => ['status' => 'known', 'value' => '6'],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'main',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'MAIN']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => '↯ Dépensez n\'importe quelle quantité de Chakra supplémentaire. POWERUP X, où X est la quantité de Chakra supplémentaire dépensée.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'upgrade',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'UPGRADE']]],
                                    'text' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => '↯ POWERUP X.']]],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'naruto-mythos-international-konoha-shido-fr-nm-s1e1-r105v1' => [
                'number' => '105',
                'denominator' => '130',
                'rarity' => 'R',
                'name' => 'Jiraya',
                'card' => 'naruto-mythos-105-130-r',
                'source_identity' => [
                    'provider' => 'cicaboom',
                    'identifier' => 'NM-S1E1-R105V1',
                    'language_code' => 'fr',
                    'release' => '1st edition',
                ],
                'sources' => [
                    [
                        'url' => 'https://services.agenziamarketingcarpi.it/proxy/naruto/proxy.php?lang=fr',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://narutomythos.com/fr/galerie',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'catalogue'],
                    ],
                ],
                'images' => ['front' => 'naruto-mythos-international-konoha-shido-fr-nm-s1e1-r105v1-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Jiraya']]],
                            'subtitle' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Technique d\'Invocation']],
                            ],
                            'flavor_text' => ['status' => 'absent'],
                            'traits' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'Le Trio Légendaire'],
                                    ['language_code' => 'fr', 'text' => 'Jutsu'],
                                ],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Personnage']]],
                            'chakra' => ['status' => 'known', 'value' => 6],
                            'affiliations' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Konoha']]],
                            'power' => ['status' => 'known', 'value' => '6'],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'main',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'MAIN']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => '↯ Jouez un personnage Invocation n\'importe où en payant 3 de moins.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'upgrade',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'UPGRADE']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => '↯ Déplacez n\'importe quel personnage ennemi de cette mission.',
                                            ],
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
            'naruto-mythos-international-konoha-shido-fr-nm-s1e1-r106v1' => [
                'number' => '106',
                'denominator' => '130',
                'rarity' => 'R',
                'name' => 'Kakashi Hatake',
                'card' => 'naruto-mythos-106-130-r',
                'source_identity' => [
                    'provider' => 'cicaboom',
                    'identifier' => 'NM-S1E1-R106V1',
                    'language_code' => 'fr',
                    'release' => '1st edition',
                ],
                'sources' => [
                    [
                        'url' => 'https://services.agenziamarketingcarpi.it/proxy/naruto/proxy.php?lang=fr',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://narutomythos.com/fr/galerie',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'catalogue'],
                    ],
                ],
                'images' => ['front' => 'naruto-mythos-international-konoha-shido-fr-nm-s1e1-r106v1-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Kakashi Hatake']]],
                            'subtitle' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Libération du Sceau Maléfique']],
                            ],
                            'flavor_text' => ['status' => 'absent'],
                            'traits' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'Équipe 7'],
                                    ['language_code' => 'fr', 'text' => 'Jutsu'],
                                ],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Personnage']]],
                            'chakra' => ['status' => 'known', 'value' => 5],
                            'affiliations' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Konoha']]],
                            'power' => ['status' => 'known', 'value' => '5'],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'main',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'MAIN']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => '↯ Défaussez la carte du dessus d\'un personnage ennemi amélioré en jeu.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'upgrade',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'UPGRADE']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => 'effet MAIN : Copiez n\'importe quel effet instantané (↯) non-Upgrade du personnage ennemi défaussé.',
                                            ],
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
            'naruto-mythos-international-konoha-shido-fr-nm-s1e1-r107v1' => [
                'number' => '107',
                'denominator' => '130',
                'rarity' => 'R',
                'name' => 'Sasuke Uchiwa',
                'card' => 'naruto-mythos-107-130-r',
                'source_identity' => [
                    'provider' => 'cicaboom',
                    'identifier' => 'NM-S1E1-R107V1',
                    'language_code' => 'fr',
                    'release' => '1st edition',
                ],
                'sources' => [
                    [
                        'url' => 'https://services.agenziamarketingcarpi.it/proxy/naruto/proxy.php?lang=fr',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://narutomythos.com/fr/galerie',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'catalogue'],
                    ],
                ],
                'images' => ['front' => 'naruto-mythos-international-konoha-shido-fr-nm-s1e1-r107v1-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Sasuke Uchiwa']]],
                            'subtitle' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Les Mille Oiseaux']]],
                            'flavor_text' => ['status' => 'absent'],
                            'traits' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'Équipe 7'],
                                    ['language_code' => 'fr', 'text' => 'Jutsu'],
                                ],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Personnage']]],
                            'chakra' => ['status' => 'known', 'value' => 5],
                            'affiliations' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Konoha']]],
                            'power' => ['status' => 'known', 'value' => '6'],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'main',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'MAIN']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => '↯ Vous devez déplacer tous les autres personnages alliés non cachés de cette mission, si possible.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'upgrade',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'UPGRADE']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => '↯ POWERUP X où X est le nombre de personnages déplacés de cette façon.',
                                            ],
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
        'parent' => ['naruto-mythos', 'international', 'konoha-shido', 'en'],
        'definitions' => [
            'naruto-mythos-001-130-c' => $sharedDefinitions['naruto-mythos-001-130-c'],
            'naruto-mythos-tsunade-konoha-secret' => $sharedDefinitions['naruto-mythos-tsunade-konoha-secret'],
            'naruto-mythos-mission-01' => $sharedDefinitions['naruto-mythos-mission-01'],
            'naruto-mythos-mission-02' => $sharedDefinitions['naruto-mythos-mission-02'],
            'naruto-mythos-mission-03' => $sharedDefinitions['naruto-mythos-mission-03'],
            'naruto-mythos-mission-04' => $sharedDefinitions['naruto-mythos-mission-04'],
            'naruto-mythos-003-130-c' => $sharedDefinitions['naruto-mythos-003-130-c'],
            'naruto-mythos-005-130-c' => $sharedDefinitions['naruto-mythos-005-130-c'],
            'naruto-mythos-007-130-c' => $sharedDefinitions['naruto-mythos-007-130-c'],
            'naruto-mythos-010-130-c' => $sharedDefinitions['naruto-mythos-010-130-c'],
            'naruto-mythos-011-130-c' => $sharedDefinitions['naruto-mythos-011-130-c'],
            'naruto-mythos-013-130-c' => $sharedDefinitions['naruto-mythos-013-130-c'],
            'naruto-mythos-015-130-c' => $sharedDefinitions['naruto-mythos-015-130-c'],
            'naruto-mythos-002-130-uc' => $sharedDefinitions['naruto-mythos-002-130-uc'],
            'naruto-mythos-004-130-uc' => $sharedDefinitions['naruto-mythos-004-130-uc'],
            'naruto-mythos-006-130-uc' => $sharedDefinitions['naruto-mythos-006-130-uc'],
            'naruto-mythos-008-130-uc' => $sharedDefinitions['naruto-mythos-008-130-uc'],
            'naruto-mythos-012-130-uc' => $sharedDefinitions['naruto-mythos-012-130-uc'],
            'naruto-mythos-014-130-uc' => $sharedDefinitions['naruto-mythos-014-130-uc'],
            'naruto-mythos-104-130-r' => $sharedDefinitions['naruto-mythos-104-130-r'],
            'naruto-mythos-105-130-r' => $sharedDefinitions['naruto-mythos-105-130-r'],
            'naruto-mythos-106-130-r' => $sharedDefinitions['naruto-mythos-106-130-r'],
            'naruto-mythos-107-130-r' => $sharedDefinitions['naruto-mythos-107-130-r'],
            'naruto-mythos-108-130-r' => [
                'name' => 'Naruto Uzumaki',
                'subtitle' => 'Fury of the Rasengan',
                'fields' => [
                    'category' => 'Character',
                    'chakra' => 5,
                    'power' => '5',
                    'affiliations' => ['Leaf Village'],
                    'traits' => ['Team 7', 'Jutsu'],
                ],
                'abilities' => [
                    'text-1' => [
                        'kind' => 'main',
                        'name' => 'MAIN',
                        'reference_text' => '↯ Hide an enemy character with Power 3 or less in this mission.',
                    ],
                    'text-2' => [
                        'kind' => 'upgrade',
                        'name' => 'UPGRADE',
                        'reference_text' => 'Powerup X where X is the Power of the enemy character that is being hidden.',
                    ],
                ],
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://services.agenziamarketingcarpi.it/proxy/naruto/proxy.php?lang=en',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
                    ],
                ],
            ],
        ],
        'printings' => [
            'naruto-mythos-international-konoha-shido-en-nm-s1e1-c001fav1' => [
                'number' => '1',
                'denominator' => '130',
                'rarity' => 'C',
                'name' => 'Hiruzen Sarutobi',
                'card' => 'naruto-mythos-001-130-c',
                'source_identity' => [
                    'provider' => 'cicaboom',
                    'identifier' => 'NM-S1E1-C001FAV1',
                    'language_code' => 'en',
                    'release' => '1st edition',
                    'illustration' => 'Full Art',
                ],
                'sources' => [
                    [
                        'url' => 'https://services.agenziamarketingcarpi.it/proxy/naruto/proxy.php?lang=en',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://narutomythos.com/fr/galerie',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'catalogue'],
                    ],
                ],
                'images' => ['front' => 'naruto-mythos-international-konoha-shido-en-nm-s1e1-c001fav1-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Hiruzen Sarutobi']]],
                            'subtitle' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'The Professor']]],
                            'flavor_text' => ['status' => 'absent'],
                            'traits' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Hokage']]],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Character']]],
                            'chakra' => ['status' => 'known', 'value' => 3],
                            'affiliations' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Leaf Village']]],
                            'power' => ['status' => 'known', 'value' => '3'],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'main',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'MAIN']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            ['language_code' => 'en', 'text' => '↯ POWERUP 2 another friendly Leaf Village character.'],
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
            'naruto-mythos-international-konoha-shido-en-nm-s1e1-s131v1' => [
                'number' => '131',
                'denominator' => '130',
                'rarity' => 'S',
                'name' => 'Tsunade',
                'card' => 'naruto-mythos-tsunade-konoha-secret',
                'group' => 'naruto-tsunade-konoha-secret',
                'source_identity' => [
                    'provider' => 'cicaboom',
                    'identifier' => 'NM-S1E1-S131V1',
                    'language_code' => 'en',
                    'release' => '1st edition',
                    'illustration' => 'V1',
                ],
                'sources' => [
                    [
                        'url' => 'https://services.agenziamarketingcarpi.it/proxy/naruto/proxy.php?lang=en',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://narutomythos.com/fr/galerie',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'catalogue'],
                    ],
                ],
                'images' => ['front' => 'naruto-mythos-international-konoha-shido-en-nm-s1e1-s131v1-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Tsunade']]],
                            'subtitle' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Fifth Hokage']]],
                            'flavor_text' => ['status' => 'absent'],
                            'traits' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'Sannin'],
                                    ['language_code' => 'en', 'text' => 'Hokage'],
                                ],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Character']]],
                            'chakra' => ['status' => 'known', 'value' => 7],
                            'affiliations' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Leaf Village']]],
                            'power' => ['status' => 'known', 'value' => '6'],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'main',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'MAIN']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => '↯ POWERUP 1 every friendly Leaf Village character in play.',
                                            ],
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
            'naruto-mythos-international-konoha-shido-en-nm-s1e1-mss001v1' => [
                'number' => '1',
                'name' => 'Call for support',
                'card' => 'naruto-mythos-mission-01',
                'source_identity' => [
                    'provider' => 'cicaboom',
                    'identifier' => 'NM-S1E1-MSS001V1',
                    'language_code' => 'en',
                    'release' => '1st edition',
                ],
                'sources' => [
                    [
                        'url' => 'https://services.agenziamarketingcarpi.it/proxy/naruto/proxy.php?lang=en',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://narutomythos.com/fr/galerie',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'catalogue'],
                    ],
                ],
                'images' => ['front' => 'naruto-mythos-international-konoha-shido-en-nm-s1e1-mss001v1-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Call for support']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Mission']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'main',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'en', 'text' => 'SCORE: ↯ POWERUP 2  a character in play.']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'naruto-mythos-international-konoha-shido-en-nm-s1e1-mss002v1' => [
                'number' => '2',
                'name' => 'Chunin Exam',
                'card' => 'naruto-mythos-mission-02',
                'source_identity' => [
                    'provider' => 'cicaboom',
                    'identifier' => 'NM-S1E1-MSS002V1',
                    'language_code' => 'en',
                    'release' => '1st edition',
                ],
                'sources' => [
                    [
                        'url' => 'https://services.agenziamarketingcarpi.it/proxy/naruto/proxy.php?lang=en',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://narutomythos.com/fr/galerie',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'catalogue'],
                    ],
                ],
                'images' => ['front' => 'naruto-mythos-international-konoha-shido-en-nm-s1e1-mss002v1-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Chunin Exam']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Mission']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'main',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => '⧗  All non-hidden characters in this mission have +1 Power.',
                                            ],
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
            'naruto-mythos-international-konoha-shido-en-nm-s1e1-mss003v1' => [
                'number' => '3',
                'name' => 'Find the traitor',
                'card' => 'naruto-mythos-mission-03',
                'source_identity' => [
                    'provider' => 'cicaboom',
                    'identifier' => 'NM-S1E1-MSS003V1',
                    'language_code' => 'en',
                    'release' => '1st edition',
                ],
                'sources' => [
                    [
                        'url' => 'https://services.agenziamarketingcarpi.it/proxy/naruto/proxy.php?lang=en',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://narutomythos.com/fr/galerie',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'catalogue'],
                    ],
                ],
                'images' => ['front' => 'naruto-mythos-international-konoha-shido-en-nm-s1e1-mss003v1-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Find the traitor']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Mission']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'main',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            ['language_code' => 'en', 'text' => 'SCORE: ↯ Opponent discards a card from hand.'],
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
            'naruto-mythos-international-konoha-shido-en-nm-s1e1-mss004v1' => [
                'number' => '4',
                'name' => 'Assassination',
                'card' => 'naruto-mythos-mission-04',
                'source_identity' => [
                    'provider' => 'cicaboom',
                    'identifier' => 'NM-S1E1-MSS004V1',
                    'language_code' => 'en',
                    'release' => '1st edition',
                ],
                'sources' => [
                    [
                        'url' => 'https://services.agenziamarketingcarpi.it/proxy/naruto/proxy.php?lang=en',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://narutomythos.com/fr/galerie',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'catalogue'],
                    ],
                ],
                'images' => ['front' => 'naruto-mythos-international-konoha-shido-en-nm-s1e1-mss004v1-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Assassination']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Mission']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'main',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'en', 'text' => 'SCORE: ↯ Defeat an enemy hidden character.']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'naruto-mythos-international-konoha-shido-en-nm-s1e1-c003fav1' => [
                'number' => '3',
                'denominator' => '130',
                'rarity' => 'C',
                'name' => 'Tsunade',
                'card' => 'naruto-mythos-003-130-c',
                'source_identity' => [
                    'provider' => 'cicaboom',
                    'identifier' => 'NM-S1E1-C003FAV1',
                    'language_code' => 'en',
                    'release' => '1st edition',
                    'illustration' => 'Full Art',
                ],
                'sources' => [
                    [
                        'url' => 'https://services.agenziamarketingcarpi.it/proxy/naruto/proxy.php?lang=en',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://narutomythos.com/fr/galerie',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'catalogue'],
                    ],
                ],
                'images' => ['front' => 'naruto-mythos-international-konoha-shido-en-nm-s1e1-c003fav1-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Tsunade']]],
                            'subtitle' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => 'Master Medical Ninja']],
                            ],
                            'flavor_text' => ['status' => 'absent'],
                            'traits' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Sannin']]],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Character']]],
                            'chakra' => ['status' => 'known', 'value' => 3],
                            'affiliations' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Leaf Village']]],
                            'power' => ['status' => 'known', 'value' => '3'],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'main',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'MAIN']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => '⧗ When any friendly character is defeated, gain 2 Chakra.',
                                            ],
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
            'naruto-mythos-international-konoha-shido-en-nm-s1e1-c005fav1' => [
                'number' => '5',
                'denominator' => '130',
                'rarity' => 'C',
                'name' => 'Shizune',
                'card' => 'naruto-mythos-005-130-c',
                'source_identity' => [
                    'provider' => 'cicaboom',
                    'identifier' => 'NM-S1E1-C005FAV1',
                    'language_code' => 'en',
                    'release' => '1st edition',
                    'illustration' => 'Full Art',
                ],
                'sources' => [
                    [
                        'url' => 'https://services.agenziamarketingcarpi.it/proxy/naruto/proxy.php?lang=en',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://narutomythos.com/fr/galerie',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'catalogue'],
                    ],
                ],
                'images' => ['front' => 'naruto-mythos-international-konoha-shido-en-nm-s1e1-c005fav1-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Shizune']]],
                            'subtitle' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => 'Assistant to Tsunade']],
                            ],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Character']]],
                            'chakra' => ['status' => 'known', 'value' => 2],
                            'affiliations' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Leaf Village']]],
                            'power' => ['status' => 'known', 'value' => '1'],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'main',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'MAIN']]],
                                    'text' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => '⧗ CHAKRA +1.']]],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'naruto-mythos-international-konoha-shido-en-nm-s1e1-c007fav1' => [
                'number' => '7',
                'denominator' => '130',
                'rarity' => 'C',
                'name' => 'Jiraiya',
                'card' => 'naruto-mythos-007-130-c',
                'source_identity' => [
                    'provider' => 'cicaboom',
                    'identifier' => 'NM-S1E1-C007FAV1',
                    'language_code' => 'en',
                    'release' => '1st edition',
                    'illustration' => 'Full Art',
                ],
                'sources' => [
                    [
                        'url' => 'https://services.agenziamarketingcarpi.it/proxy/naruto/proxy.php?lang=en',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://narutomythos.com/fr/galerie',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'catalogue'],
                    ],
                ],
                'images' => ['front' => 'naruto-mythos-international-konoha-shido-en-nm-s1e1-c007fav1-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Jiraiya']]],
                            'subtitle' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Toad sage']]],
                            'flavor_text' => ['status' => 'absent'],
                            'traits' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Sannin']]],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Character']]],
                            'chakra' => ['status' => 'known', 'value' => 4],
                            'affiliations' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Leaf Village']]],
                            'power' => ['status' => 'known', 'value' => '4'],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'main',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'MAIN']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            ['language_code' => 'en', 'text' => '↯ Play a Summon character anywhere, paying 1 less.'],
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
            'naruto-mythos-international-konoha-shido-en-nm-s1e1-c010fav1' => [
                'number' => '10',
                'denominator' => '130',
                'rarity' => 'C',
                'name' => 'Naruto Uzumaki',
                'card' => 'naruto-mythos-010-130-c',
                'source_identity' => [
                    'provider' => 'cicaboom',
                    'identifier' => 'NM-S1E1-C010FAV1',
                    'language_code' => 'en',
                    'release' => '1st edition',
                    'illustration' => 'Full Art',
                ],
                'sources' => [
                    [
                        'url' => 'https://services.agenziamarketingcarpi.it/proxy/naruto/proxy.php?lang=en',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://narutomythos.com/fr/galerie',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'catalogue'],
                    ],
                ],
                'images' => ['front' => 'naruto-mythos-international-konoha-shido-en-nm-s1e1-c010fav1-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Naruto Uzumaki']]],
                            'subtitle' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Substitution Jutsu']]],
                            'flavor_text' => ['status' => 'absent'],
                            'traits' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'Team 7'],
                                    ['language_code' => 'en', 'text' => 'Jutsu'],
                                ],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Character']]],
                            'chakra' => ['status' => 'known', 'value' => 3],
                            'affiliations' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Leaf Village']]],
                            'power' => ['status' => 'known', 'value' => '3'],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ambush',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'AMBUSH']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'en', 'text' => '↯ Move this character from this mission.']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'naruto-mythos-international-konoha-shido-en-nm-s1e1-c011fav1' => [
                'number' => '11',
                'denominator' => '130',
                'rarity' => 'C',
                'name' => 'Sakura Haruno',
                'card' => 'naruto-mythos-011-130-c',
                'source_identity' => [
                    'provider' => 'cicaboom',
                    'identifier' => 'NM-S1E1-C011FAV1',
                    'language_code' => 'en',
                    'release' => '1st edition',
                    'illustration' => 'Full Art',
                ],
                'sources' => [
                    [
                        'url' => 'https://services.agenziamarketingcarpi.it/proxy/naruto/proxy.php?lang=en',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://narutomythos.com/fr/galerie',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'catalogue'],
                    ],
                ],
                'images' => ['front' => 'naruto-mythos-international-konoha-shido-en-nm-s1e1-c011fav1-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Sakura Haruno']]],
                            'subtitle' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Genin of Team 7']]],
                            'flavor_text' => ['status' => 'absent'],
                            'traits' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Team 7']]],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Character']]],
                            'chakra' => ['status' => 'known', 'value' => 2],
                            'affiliations' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Leaf Village']]],
                            'power' => ['status' => 'known', 'value' => '2'],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'main',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'MAIN']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => '↯ If there\'s another Team 7 character in this mission, draw a card.',
                                            ],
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
            'naruto-mythos-international-konoha-shido-en-nm-s1e1-c013fav1' => [
                'number' => '13',
                'denominator' => '130',
                'rarity' => 'C',
                'name' => 'Sasuke Uchiha',
                'card' => 'naruto-mythos-013-130-c',
                'source_identity' => [
                    'provider' => 'cicaboom',
                    'identifier' => 'NM-S1E1-C013FAV1',
                    'language_code' => 'en',
                    'release' => '1st edition',
                    'illustration' => 'Full Art',
                ],
                'sources' => [
                    [
                        'url' => 'https://services.agenziamarketingcarpi.it/proxy/naruto/proxy.php?lang=en',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://narutomythos.com/fr/galerie',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'catalogue'],
                    ],
                ],
                'images' => ['front' => 'naruto-mythos-international-konoha-shido-en-nm-s1e1-c013fav1-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Sasuke Uchiha']]],
                            'subtitle' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => 'Last of the Uchiha Clan']],
                            ],
                            'flavor_text' => ['status' => 'absent'],
                            'traits' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Team 7']]],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Character']]],
                            'chakra' => ['status' => 'known', 'value' => 2],
                            'affiliations' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Leaf Village']]],
                            'power' => ['status' => 'known', 'value' => '4'],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'main',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'MAIN']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => '⧗ This character has -1 Power for every other non-hidden friendly character in this mission.',
                                            ],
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
            'naruto-mythos-international-konoha-shido-en-nm-s1e1-c015fav1' => [
                'number' => '15',
                'denominator' => '130',
                'rarity' => 'C',
                'name' => 'Kakashi Hatake',
                'card' => 'naruto-mythos-015-130-c',
                'source_identity' => [
                    'provider' => 'cicaboom',
                    'identifier' => 'NM-S1E1-C015FAV1',
                    'language_code' => 'en',
                    'release' => '1st edition',
                    'illustration' => 'Full Art',
                ],
                'sources' => [
                    [
                        'url' => 'https://services.agenziamarketingcarpi.it/proxy/naruto/proxy.php?lang=en',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://narutomythos.com/fr/galerie',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'catalogue'],
                    ],
                ],
                'images' => ['front' => 'naruto-mythos-international-konoha-shido-en-nm-s1e1-c015fav1-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Kakashi Hatake']]],
                            'subtitle' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Teacher of Team 7']]],
                            'flavor_text' => ['status' => 'absent'],
                            'traits' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Team 7']]],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Character']]],
                            'chakra' => ['status' => 'known', 'value' => 3],
                            'affiliations' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Leaf Village']]],
                            'power' => ['status' => 'known', 'value' => '3'],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'main',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'MAIN']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => '⧗ Other Team 7 characters in this mission have +1 Power.',
                                            ],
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
            'naruto-mythos-international-konoha-shido-en-nm-s1e1-uc002fav1' => [
                'number' => '2',
                'denominator' => '130',
                'rarity' => 'UC',
                'name' => 'Hiruzen Sarutobi',
                'card' => 'naruto-mythos-002-130-uc',
                'source_identity' => [
                    'provider' => 'cicaboom',
                    'identifier' => 'NM-S1E1-UC002FAV1',
                    'language_code' => 'en',
                    'release' => '1st edition',
                    'illustration' => 'Full Art',
                ],
                'sources' => [
                    [
                        'url' => 'https://services.agenziamarketingcarpi.it/proxy/naruto/proxy.php?lang=en',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://narutomythos.com/fr/galerie',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'catalogue'],
                    ],
                ],
                'images' => ['front' => 'naruto-mythos-international-konoha-shido-en-nm-s1e1-uc002fav1-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Hiruzen Sarutobi']]],
                            'subtitle' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Third Hokage']]],
                            'flavor_text' => ['status' => 'absent'],
                            'traits' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Hokage']]],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Character']]],
                            'chakra' => ['status' => 'known', 'value' => 5],
                            'affiliations' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Leaf Village']]],
                            'power' => ['status' => 'known', 'value' => '4'],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'main',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'MAIN']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => '↯ Play a Leaf Village character anywhere paying 1 less.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'upgrade',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'UPGRADE']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => '↯ POWERUP 2 the character played with the MAIN effect.',
                                            ],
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
            'naruto-mythos-international-konoha-shido-en-nm-s1e1-uc004fav1' => [
                'number' => '4',
                'denominator' => '130',
                'rarity' => 'UC',
                'name' => 'Tsunade',
                'card' => 'naruto-mythos-004-130-uc',
                'source_identity' => [
                    'provider' => 'cicaboom',
                    'identifier' => 'NM-S1E1-UC004FAV1',
                    'language_code' => 'en',
                    'release' => '1st edition',
                    'illustration' => 'Full Art',
                ],
                'sources' => [
                    [
                        'url' => 'https://services.agenziamarketingcarpi.it/proxy/naruto/proxy.php?lang=en',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://narutomythos.com/fr/galerie',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'catalogue'],
                    ],
                ],
                'images' => ['front' => 'naruto-mythos-international-konoha-shido-en-nm-s1e1-uc004fav1-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Tsunade']]],
                            'subtitle' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => 'Mitotic Regeneration']],
                            ],
                            'flavor_text' => ['status' => 'absent'],
                            'traits' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'Sannin'],
                                    ['language_code' => 'en', 'text' => 'Jutsu'],
                                ],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Character']]],
                            'chakra' => ['status' => 'known', 'value' => 4],
                            'affiliations' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Leaf Village']]],
                            'power' => ['status' => 'known', 'value' => '4'],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'main',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'MAIN']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => '⧗ Defeated friendly characters go into your hand instead of your discard pile.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'upgrade',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'UPGRADE']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => '↯ Choose one character in your discard pile and put them into your hand.',
                                            ],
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
            'naruto-mythos-international-konoha-shido-en-nm-s1e1-uc006fav1' => [
                'number' => '6',
                'denominator' => '130',
                'rarity' => 'UC',
                'name' => 'Shizune',
                'card' => 'naruto-mythos-006-130-uc',
                'source_identity' => [
                    'provider' => 'cicaboom',
                    'identifier' => 'NM-S1E1-UC006FAV1',
                    'language_code' => 'en',
                    'release' => '1st edition',
                    'illustration' => 'Full Art',
                ],
                'sources' => [
                    [
                        'url' => 'https://services.agenziamarketingcarpi.it/proxy/naruto/proxy.php?lang=en',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://narutomythos.com/fr/galerie',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'catalogue'],
                    ],
                ],
                'images' => ['front' => 'naruto-mythos-international-konoha-shido-en-nm-s1e1-uc006fav1-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Shizune']]],
                            'subtitle' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => 'Prepared Needle Shot']],
                            ],
                            'flavor_text' => ['status' => 'absent'],
                            'traits' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Weapon']]],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Character']]],
                            'chakra' => ['status' => 'known', 'value' => 3],
                            'affiliations' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Leaf Village']]],
                            'power' => ['status' => 'known', 'value' => '2'],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'main',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'MAIN']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => '↯ Move an enemy character with Power 3 or less in play.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'upgrade',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'UPGRADE']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'en', 'text' => '↯ Gain 2 Chakra.']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'naruto-mythos-international-konoha-shido-en-nm-s1e1-uc008fav1' => [
                'number' => '8',
                'denominator' => '130',
                'rarity' => 'UC',
                'name' => 'Jiraiya',
                'card' => 'naruto-mythos-008-130-uc',
                'source_identity' => [
                    'provider' => 'cicaboom',
                    'identifier' => 'NM-S1E1-UC008FAV1',
                    'language_code' => 'en',
                    'release' => '1st edition',
                    'illustration' => 'Full Art',
                ],
                'sources' => [
                    [
                        'url' => 'https://services.agenziamarketingcarpi.it/proxy/naruto/proxy.php?lang=en',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://narutomythos.com/fr/galerie',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'catalogue'],
                    ],
                ],
                'images' => ['front' => 'naruto-mythos-international-konoha-shido-en-nm-s1e1-uc008fav1-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Jiraiya']]],
                            'subtitle' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => 'Earth Style: Dark Swamp']],
                            ],
                            'flavor_text' => ['status' => 'absent'],
                            'traits' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'Sannin'],
                                    ['language_code' => 'en', 'text' => 'Jutsu'],
                                ],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Character']]],
                            'chakra' => ['status' => 'known', 'value' => 5],
                            'affiliations' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Leaf Village']]],
                            'power' => ['status' => 'known', 'value' => '5'],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'main',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'MAIN']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            ['language_code' => 'en', 'text' => '↯ Play a Summon character anywhere, paying 2 less.'],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'upgrade',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'UPGRADE']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => '↯ Hide an enemy character with cost 3 or less in this mission.',
                                            ],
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
            'naruto-mythos-international-konoha-shido-en-nm-s1e1-uc012fav1' => [
                'number' => '12',
                'denominator' => '130',
                'rarity' => 'UC',
                'name' => 'Sakura Haruno',
                'card' => 'naruto-mythos-012-130-uc',
                'source_identity' => [
                    'provider' => 'cicaboom',
                    'identifier' => 'NM-S1E1-UC012FAV1',
                    'language_code' => 'en',
                    'release' => '1st edition',
                    'illustration' => 'Full Art',
                ],
                'sources' => [
                    [
                        'url' => 'https://services.agenziamarketingcarpi.it/proxy/naruto/proxy.php?lang=en',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://narutomythos.com/fr/galerie',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'catalogue'],
                    ],
                ],
                'images' => ['front' => 'naruto-mythos-international-konoha-shido-en-nm-s1e1-uc012fav1-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Sakura Haruno']]],
                            'subtitle' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Chakra Prowess']]],
                            'flavor_text' => ['status' => 'absent'],
                            'traits' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Team 7']]],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Character']]],
                            'chakra' => ['status' => 'known', 'value' => 3],
                            'affiliations' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Leaf Village']]],
                            'power' => ['status' => 'known', 'value' => '2'],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'main',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'MAIN']]],
                                    'text' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => '⧗ CHAKRA +1.']]],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'upgrade',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'UPGRADE']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => '↯ Draw 1 card. If you do so, you must discard 1 card.',
                                            ],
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
            'naruto-mythos-international-konoha-shido-en-nm-s1e1-uc014fav1' => [
                'number' => '14',
                'denominator' => '130',
                'rarity' => 'UC',
                'name' => 'Sasuke Uchiha',
                'card' => 'naruto-mythos-014-130-uc',
                'source_identity' => [
                    'provider' => 'cicaboom',
                    'identifier' => 'NM-S1E1-UC014FAV1',
                    'language_code' => 'en',
                    'release' => '1st edition',
                    'illustration' => 'Full Art',
                ],
                'sources' => [
                    [
                        'url' => 'https://services.agenziamarketingcarpi.it/proxy/naruto/proxy.php?lang=en',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://narutomythos.com/fr/galerie',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'catalogue'],
                    ],
                ],
                'images' => ['front' => 'naruto-mythos-international-konoha-shido-en-nm-s1e1-uc014fav1-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Sasuke Uchiha']]],
                            'subtitle' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Sharingan']]],
                            'flavor_text' => ['status' => 'absent'],
                            'traits' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'Team 7'],
                                    ['language_code' => 'en', 'text' => 'Kekkei Genkai'],
                                ],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Character']]],
                            'chakra' => ['status' => 'known', 'value' => 3],
                            'affiliations' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Leaf Village']]],
                            'power' => ['status' => 'known', 'value' => '4'],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ambush',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'AMBUSH']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'en', 'text' => '↯ Look at the opponent\'s hand.']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'upgrade',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'UPGRADE']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => 'AMBUSH effect: In addition, discard 1 card. If you do so, choose 1 card in the opponent’s hand and discard it.',
                                            ],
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
            'naruto-mythos-international-konoha-shido-en-nm-s1e1-r104v1' => [
                'number' => '104',
                'denominator' => '130',
                'rarity' => 'R',
                'name' => 'Tsunade',
                'card' => 'naruto-mythos-104-130-r',
                'source_identity' => [
                    'provider' => 'cicaboom',
                    'identifier' => 'NM-S1E1-R104V1',
                    'language_code' => 'en',
                    'release' => '1st edition',
                ],
                'sources' => [
                    [
                        'url' => 'https://services.agenziamarketingcarpi.it/proxy/naruto/proxy.php?lang=en',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://narutomythos.com/fr/galerie',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'catalogue'],
                    ],
                ],
                'images' => ['front' => 'naruto-mythos-international-konoha-shido-en-nm-s1e1-r104v1-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Tsunade']]],
                            'subtitle' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Legendary Sannin']]],
                            'flavor_text' => ['status' => 'absent'],
                            'traits' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Sannin']]],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Character']]],
                            'chakra' => ['status' => 'known', 'value' => 5],
                            'affiliations' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Leaf Village']]],
                            'power' => ['status' => 'known', 'value' => '6'],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'main',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'MAIN']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => '↯ Spend any amount of additional Chakra. POWERUP X, where X is the amount of additional Chakra spent.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'upgrade',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'UPGRADE']]],
                                    'text' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => '↯ POWERUP X.']]],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'naruto-mythos-international-konoha-shido-en-nm-s1e1-r105v1' => [
                'number' => '105',
                'denominator' => '130',
                'rarity' => 'R',
                'name' => 'Jiraiya',
                'card' => 'naruto-mythos-105-130-r',
                'source_identity' => [
                    'provider' => 'cicaboom',
                    'identifier' => 'NM-S1E1-R105V1',
                    'language_code' => 'en',
                    'release' => '1st edition',
                ],
                'sources' => [
                    [
                        'url' => 'https://services.agenziamarketingcarpi.it/proxy/naruto/proxy.php?lang=en',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://narutomythos.com/fr/galerie',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'catalogue'],
                    ],
                ],
                'images' => ['front' => 'naruto-mythos-international-konoha-shido-en-nm-s1e1-r105v1-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Jiraiya']]],
                            'subtitle' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Summoning Jutsu']]],
                            'flavor_text' => ['status' => 'absent'],
                            'traits' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'Sannin'],
                                    ['language_code' => 'en', 'text' => 'Jutsu'],
                                ],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Character']]],
                            'chakra' => ['status' => 'known', 'value' => 6],
                            'affiliations' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Leaf Village']]],
                            'power' => ['status' => 'known', 'value' => '6'],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'main',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'MAIN']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            ['language_code' => 'en', 'text' => '↯ Play a Summon character anywhere, paying 3 less.'],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'upgrade',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'UPGRADE']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            ['language_code' => 'en', 'text' => '↯ Move any enemy character from this mission.'],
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
            'naruto-mythos-international-konoha-shido-en-nm-s1e1-r106v1' => [
                'number' => '106',
                'denominator' => '130',
                'rarity' => 'R',
                'name' => 'Kakashi Hatake',
                'card' => 'naruto-mythos-106-130-r',
                'source_identity' => [
                    'provider' => 'cicaboom',
                    'identifier' => 'NM-S1E1-R106V1',
                    'language_code' => 'en',
                    'release' => '1st edition',
                ],
                'sources' => [
                    [
                        'url' => 'https://services.agenziamarketingcarpi.it/proxy/naruto/proxy.php?lang=en',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://narutomythos.com/fr/galerie',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'catalogue'],
                    ],
                ],
                'images' => ['front' => 'naruto-mythos-international-konoha-shido-en-nm-s1e1-r106v1-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Kakashi Hatake']]],
                            'subtitle' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Curse Sealing']]],
                            'flavor_text' => ['status' => 'absent'],
                            'traits' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'Team 7'],
                                    ['language_code' => 'en', 'text' => 'Jutsu'],
                                ],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Character']]],
                            'chakra' => ['status' => 'known', 'value' => 5],
                            'affiliations' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Leaf Village']]],
                            'power' => ['status' => 'known', 'value' => '5'],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'main',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'MAIN']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => '↯ Discard the top card of an upgraded enemy character in play.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'upgrade',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'UPGRADE']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => 'MAIN effect: Copy any non-Upgrade instant effect (↯) from the discarded enemy character.',
                                            ],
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
            'naruto-mythos-international-konoha-shido-en-nm-s1e1-r107v1' => [
                'number' => '107',
                'denominator' => '130',
                'rarity' => 'R',
                'name' => 'Sasuke Uchiha',
                'card' => 'naruto-mythos-107-130-r',
                'source_identity' => [
                    'provider' => 'cicaboom',
                    'identifier' => 'NM-S1E1-R107V1',
                    'language_code' => 'en',
                    'release' => '1st edition',
                ],
                'sources' => [
                    [
                        'url' => 'https://services.agenziamarketingcarpi.it/proxy/naruto/proxy.php?lang=en',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://narutomythos.com/fr/galerie',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'catalogue'],
                    ],
                ],
                'images' => ['front' => 'naruto-mythos-international-konoha-shido-en-nm-s1e1-r107v1-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Sasuke Uchiha']]],
                            'subtitle' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Chidori']]],
                            'flavor_text' => ['status' => 'absent'],
                            'traits' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'Team 7'],
                                    ['language_code' => 'en', 'text' => 'Jutsu'],
                                ],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Character']]],
                            'chakra' => ['status' => 'known', 'value' => 5],
                            'affiliations' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Leaf Village']]],
                            'power' => ['status' => 'known', 'value' => '6'],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'main',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'MAIN']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => '↯ You must move all other non-hidden friendly characters from this mission, if able.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'upgrade',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'UPGRADE']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => '↯ POWERUP X where X is the number of the characters moved this way.',
                                            ],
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
            'naruto-mythos-international-konoha-shido-en-nm-s1e1-r108v1' => [
                'number' => '108',
                'denominator' => '130',
                'rarity' => 'R',
                'name' => 'Naruto Uzumaki',
                'card' => 'naruto-mythos-108-130-r',
                'source_identity' => [
                    'provider' => 'cicaboom',
                    'identifier' => 'NM-S1E1-R108V1',
                    'language_code' => 'en',
                    'release' => '1st edition',
                ],
                'sources' => [
                    [
                        'url' => 'https://services.agenziamarketingcarpi.it/proxy/naruto/proxy.php?lang=en',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://narutomythos.com/fr/galerie',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'catalogue'],
                    ],
                ],
                'images' => ['front' => 'naruto-mythos-international-konoha-shido-en-nm-s1e1-r108v1-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Naruto Uzumaki']]],
                            'subtitle' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => 'Fury of the Rasengan']],
                            ],
                            'flavor_text' => ['status' => 'absent'],
                            'traits' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'Team 7'],
                                    ['language_code' => 'en', 'text' => 'Jutsu'],
                                ],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Character']]],
                            'chakra' => ['status' => 'known', 'value' => 5],
                            'affiliations' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Leaf Village']]],
                            'power' => ['status' => 'known', 'value' => '5'],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'main',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'MAIN']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => '↯ Hide an enemy character with Power 3 or less in this mission.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'upgrade',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'UPGRADE']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => 'Powerup X where X is the Power of the enemy character that is being hidden.',
                                            ],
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
        'parent' => ['naruto-mythos', 'international', 'konoha-shido-promos', 'es'],
        'definitions' => [
            'naruto-mythos-naruto-konoha-promo-133' => [
                'name' => 'Naruto Uzumaki',
                'subtitle' => 'Ready or not, Ramen, here I come!',
                'fields' => [
                    'category' => 'Character',
                    'chakra' => 6,
                    'power' => '6',
                    'affiliations' => ['Leaf Village'],
                    'traits' => ['Team 7', 'Jutsu'],
                ],
                'abilities' => [
                    'text-1' => [
                        'kind' => 'main',
                        'name' => 'MAIN',
                        'reference_text' => '↯ Hide an enemy character with Power 5 or less in this mission and another enemy character with Power 2 or less in play.',
                    ],
                    'text-2' => [
                        'kind' => 'upgrade',
                        'name' => 'UPGRADE',
                        'reference_text' => 'MAIN effect: Instead, defeat both of them.',
                    ],
                ],
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://services.agenziamarketingcarpi.it/proxy/naruto/proxy.php?lang=en',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
                    ],
                ],
            ],
        ],
        'printings' => [
            'naruto-mythos-international-konoha-shido-promos-es-nm-s1e0-m133v1' => [
                'number' => '133/130 V',
                'rarity' => 'M',
                'name' => 'Naruto Uzumaki',
                'card' => 'naruto-mythos-naruto-konoha-promo-133',
                'group' => 'naruto-naruto-konoha-promo-133',
                'source_identity' => [
                    'provider' => 'cicaboom',
                    'identifier' => 'NM-S1E0-M133V1',
                    'language_code' => 'es',
                    'release' => 'INTEROCIO 2026',
                    'illustration' => 'V1',
                ],
                'sources' => [
                    [
                        'url' => 'https://services.agenziamarketingcarpi.it/proxy/naruto/proxy.php?lang=es',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'es', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://narutomythos.com/fr/galerie',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'es', 'field' => 'catalogue'],
                    ],
                ],
                'images' => ['front' => 'naruto-mythos-international-konoha-shido-promos-es-nm-s1e0-m133v1-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'es', 'text' => 'Naruto Uzumaki']]],
                            'subtitle' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'es', 'text' => '¡Esperadme, queridos fideos!']],
                            ],
                            'flavor_text' => ['status' => 'absent'],
                            'traits' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'es', 'text' => 'Equipo 7'],
                                    ['language_code' => 'es', 'text' => 'Jutsu'],
                                ],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'es', 'text' => 'Character']]],
                            'chakra' => ['status' => 'known', 'value' => 6],
                            'affiliations' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'es', 'text' => 'Aldea Oculta de la Hoja']],
                            ],
                            'power' => ['status' => 'known', 'value' => '6'],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'main',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'es', 'text' => 'MAIN']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'es',
                                                'text' => '↯ Esconde a un personaje enemigo con Power 5 o menos en esta misión y a otro personaje enemigo con Power 2 o menos en juego.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'upgrade',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'es', 'text' => 'UPGRADE']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'es', 'text' => 'Efecto MAIN: En su lugar, derrota a ambos.']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'naruto-mythos-international-konoha-shido-promos-es-nm-s1e0-m133v2' => [
                'number' => '133/130 V',
                'rarity' => 'M',
                'name' => 'Naruto Uzumaki',
                'card' => 'naruto-mythos-naruto-konoha-promo-133',
                'group' => 'naruto-naruto-konoha-promo-133',
                'source_identity' => [
                    'provider' => 'cicaboom',
                    'identifier' => 'NM-S1E0-M133V2',
                    'language_code' => 'es',
                    'release' => 'Planeta collaboration',
                    'illustration' => 'V2',
                ],
                'sources' => [
                    [
                        'url' => 'https://services.agenziamarketingcarpi.it/proxy/naruto/proxy.php?lang=es',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'es', 'field' => 'printed_data'],
                    ],
                    [
                        'url' => 'https://narutomythos.com/fr/galerie',
                        'organization' => 'Cicaboom',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'es', 'field' => 'catalogue'],
                    ],
                ],
                'images' => ['front' => 'naruto-mythos-international-konoha-shido-promos-es-nm-s1e0-m133v2-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'es', 'text' => 'Naruto Uzumaki']]],
                            'subtitle' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'es', 'text' => '¡La Técnica de Invocación!']],
                            ],
                            'flavor_text' => ['status' => 'absent'],
                            'traits' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'es', 'text' => 'Equipo 7'],
                                    ['language_code' => 'es', 'text' => 'Jutsu'],
                                ],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'es', 'text' => 'Character']]],
                            'chakra' => ['status' => 'known', 'value' => 6],
                            'affiliations' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'es', 'text' => 'Aldea Oculta de la Hoja']],
                            ],
                            'power' => ['status' => 'known', 'value' => '6'],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'main',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'es', 'text' => 'MAIN']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'es',
                                                'text' => '↯ Coloca a un personaje enemigo con Power 5 o menos en esta misión y a otro personaje enemigo con Power 2 o menos en juego.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'upgrade',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'es', 'text' => 'UPGRADE']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'es', 'text' => 'Efecto MAIN: En su lugar, derrota a ambos.']],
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
