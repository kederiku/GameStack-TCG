<?php

// Définitions mécaniques réutilisées dans plusieurs éditions de ce jeu.
$sharedDefinitions = [
    'altered-alt-core-b-ax-04-c' => [
        'name' => 'Kelon Elemental',
        'fields' => [
            'faction' => 'Axiom',
            'category' => 'Character',
            'types' => ['Elemental'],
            'forest' => 1,
            'mountain' => 3,
            'water' => 3,
            'hand_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '2']],
            'reserve_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '2']],
        ],
        'reference_flavor_text' => 'In true Axiom fashion, Kelon Elementals like to put everything to the taste.',
        'abilities' => ['text-1' => ['kind' => 'effect', 'reference_text' => '{H} Put a card from your hand in Reserve.']],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/AX/04/ALT_CORE_B_AX_04_C.json',
                'organization' => 'Altered Community',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
            ],
        ],
        'display_name' => ['en' => 'Kelon Elemental', 'fr' => 'Élémentaire de Kélon'],
    ],
    'altered-alt-core-b-yz-04-c' => [
        'name' => 'Studious Disciple',
        'fields' => [
            'faction' => 'Yzmir',
            'category' => 'Character',
            'types' => ['Apprentice', 'Mage'],
            'forest' => 0,
            'mountain' => 1,
            'water' => 1,
            'hand_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '1']],
            'reserve_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '1']],
        ],
        'reference_flavor_text' => 'So far behind, and still so much to learn!',
        'abilities' => [
            'text-1' => [
                'kind' => 'support',
                'reference_text' => '{D} : The next Spell you play this turn costs {1} less. (Discard me from Reserve to do this.)',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/YZ/04/ALT_CORE_B_YZ_04_C.json',
                'organization' => 'Altered Community',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
            ],
        ],
        'display_name' => ['en' => 'Studious Disciple', 'fr' => 'Disciple Studieux'],
    ],
    'altered-alt-core-b-yz-05-c' => [
        'name' => 'Moonlight Jellyfish',
        'fields' => [
            'faction' => 'Yzmir',
            'category' => 'Character',
            'types' => ['Spirit'],
            'forest' => 1,
            'mountain' => 0,
            'water' => 1,
            'hand_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '1']],
            'reserve_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '1']],
        ],
        'reference_flavor_text' => 'Theoretically, transdifferentiation can go on indefinitely, effectively rendering the jellyfish biologically immortal... and squishy.',
        'abilities' => [
            'text-1' => ['kind' => 'effect', 'reference_text' => 'When I\'m sacrificed, if I was not Fleeting — Put me in Reserve.'],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/YZ/05/ALT_CORE_B_YZ_05_C.json',
                'organization' => 'Altered Community',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
            ],
        ],
        'display_name' => ['en' => 'Moonlight Jellyfish', 'fr' => 'Méduse Lunaire'],
    ],
    'altered-alt-core-b-yz-06-c' => [
        'name' => 'Tooth Fairy',
        'fields' => [
            'faction' => 'Yzmir',
            'category' => 'Character',
            'types' => ['Fairy'],
            'forest' => 1,
            'mountain' => 1,
            'water' => 1,
            'hand_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '2']],
            'reserve_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '2']],
        ],
        'reference_flavor_text' => '"Show me those pearly whites."',
        'abilities' => [
            'text-1' => ['kind' => 'effect', 'reference_text' => '{H} Sabotage. (Discard up to one target card from a Reserve.)'],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/YZ/06/ALT_CORE_B_YZ_06_C.json',
                'organization' => 'Altered Community',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
            ],
        ],
        'display_name' => ['en' => 'Tooth Fairy', 'fr' => 'Fée des Dents'],
    ],
    'altered-alt-core-b-yz-07-c' => [
        'name' => 'Kadigiran Mage-Dancer',
        'fields' => [
            'faction' => 'Yzmir',
            'category' => 'Character',
            'types' => ['Mage', 'Soldier'],
            'forest' => 1,
            'mountain' => 1,
            'water' => 1,
            'hand_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '2']],
            'reserve_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '1']],
        ],
        'reference_flavor_text' => '"Don\'t just wait for magic to happen. Go out and make your own!"',
        'abilities' => [
            'text-1' => [
                'kind' => 'effect',
                'reference_text' => 'When you play a Spell — I gain 1 boost. (A boost is a +1/+1/+1 counter. Remove it when it leaves the Expedition zone.)',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/YZ/07/ALT_CORE_B_YZ_07_C.json',
                'organization' => 'Altered Community',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
            ],
        ],
        'display_name' => ['en' => 'Kadigiran Mage-Dancer', 'fr' => 'Mage-Danseur du Kadigir'],
    ],
    'altered-alt-core-b-yz-08-c' => [
        'name' => 'Yzmir Stargazer',
        'fields' => [
            'faction' => 'Yzmir',
            'category' => 'Character',
            'types' => ['Mage', 'Scholar'],
            'forest' => 1,
            'mountain' => 2,
            'water' => 1,
            'hand_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '2']],
            'reserve_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '1']],
        ],
        'reference_flavor_text' => 'She won\'t read the future in the stars, she\'ll change it herself.',
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/YZ/08/ALT_CORE_B_YZ_08_C.json',
                'organization' => 'Altered Community',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
            ],
        ],
        'display_name' => ['en' => 'Yzmir Stargazer', 'fr' => 'Augure Yzmir'],
    ],
    'altered-alt-core-b-yz-09-c' => [
        'name' => 'Lady of the Lake',
        'fields' => [
            'faction' => 'Yzmir',
            'category' => 'Character',
            'types' => ['Fairy', 'Spirit'],
            'forest' => 1,
            'mountain' => 1,
            'water' => 3,
            'hand_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '2']],
            'reserve_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '2']],
        ],
        'reference_flavor_text' => '"One day, I will show you the wonders of Avalon and the true might of the Fae realms."',
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/YZ/09/ALT_CORE_B_YZ_09_C.json',
                'organization' => 'Altered Community',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
            ],
        ],
        'display_name' => ['en' => 'Lady of the Lake', 'fr' => 'Dame du Lac'],
    ],
    'altered-alt-core-b-yz-10-c' => [
        'name' => 'Baku',
        'fields' => [
            'faction' => 'Yzmir',
            'category' => 'Character',
            'types' => ['Spirit'],
            'forest' => 2,
            'mountain' => 2,
            'water' => 2,
            'hand_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '4']],
            'reserve_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '2']],
        ],
        'reference_flavor_text' => '"I’ve seen it myself! ‘Baku! Baku!’, it says, eating up ghosts as though they were candies."',
        'abilities' => ['text-1' => ['kind' => 'effect', 'reference_text' => '{H} Target opponent discards a card from their hand.']],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/YZ/10/ALT_CORE_B_YZ_10_C.json',
                'organization' => 'Altered Community',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
            ],
        ],
        'display_name' => ['en' => 'Baku', 'fr' => 'Baku'],
    ],
    'altered-alt-core-b-yz-11-c' => [
        'name' => 'Baba Yaga',
        'fields' => [
            'faction' => 'Yzmir',
            'category' => 'Character',
            'types' => ['Mage'],
            'forest' => 2,
            'mountain' => 1,
            'water' => 2,
            'hand_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '3']],
            'reserve_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '2']],
        ],
        'reference_flavor_text' => 'Help or harm? Only the card will tell.',
        'abilities' => ['text-1' => ['kind' => 'effect', 'reference_text' => '{H} Pesca una carta.']],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/YZ/11/ALT_CORE_B_YZ_11_C.json',
                'organization' => 'Altered Community',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
            ],
        ],
        'display_name' => ['en' => 'Baba Yaga', 'fr' => 'Baba Yaga'],
    ],
    'altered-alt-core-b-yz-12-c' => [
        'name' => 'Kadigiran Alchemist',
        'fields' => [
            'faction' => 'Yzmir',
            'category' => 'Character',
            'types' => ['Scholar'],
            'forest' => 1,
            'mountain' => 1,
            'water' => 1,
            'hand_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '3']],
            'reserve_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '1']],
        ],
        'reference_flavor_text' => 'Alchemy is not just a matter of turning lead to gold. It\'s about purifying yourself of imperfections to become your true self.',
        'abilities' => [
            'text-1' => [
                'kind' => 'effect',
                'reference_text' => '{H} I gain 2 boosts. (A boost is a +1/+1/+1 counter. Remove it when it leaves the Expedition zone.)',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/YZ/12/ALT_CORE_B_YZ_12_C.json',
                'organization' => 'Altered Community',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
            ],
        ],
        'display_name' => ['en' => 'Kadigiran Alchemist', 'fr' => 'Alchimiste du Kadigir'],
    ],
    'altered-alt-core-b-yz-13-c' => [
        'name' => 'Alice',
        'fields' => [
            'faction' => 'Yzmir',
            'category' => 'Character',
            'types' => ['Citizen'],
            'forest' => 2,
            'mountain' => 2,
            'water' => 4,
            'hand_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '3']],
            'reserve_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '3']],
        ],
        'reference_flavor_text' => '"One good turn deserves another."',
        'abilities' => [
            'text-1' => [
                'kind' => 'support',
                'reference_text' => '{D} : After You. (Discard me from Reserve to end your turn as if you had played a card.)',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/YZ/13/ALT_CORE_B_YZ_13_C.json',
                'organization' => 'Altered Community',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
            ],
        ],
        'display_name' => ['en' => 'Alice', 'fr' => 'Alice'],
    ],
];

return [
    [
        'parent' => ['altered', 'international', 'beyond-the-gates', 'fr'],
        'definitions' => [
            'altered-alt-core-b-ax-04-c' => $sharedDefinitions['altered-alt-core-b-ax-04-c'],
            'altered-alt-core-b-ax-05-c' => [
                'name' => 'Foundry Engineer',
                'fields' => [
                    'faction' => 'Axiom',
                    'category' => 'Character',
                    'types' => ['Engineer'],
                    'forest' => 2,
                    'mountain' => 2,
                    'water' => 1,
                    'hand_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '2']],
                    'reserve_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '2']],
                ],
                'reference_flavor_text' => 'Behind every Axiom masterwork, there are Foundry Engineers.',
                'abilities' => [
                    'text-1' => [
                        'kind' => 'effect',
                        'reference_text' => '{R} The next Permanent you play this Afternoon costs {1} less.',
                    ],
                ],
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/AX/05/ALT_CORE_B_AX_05_C.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
                    ],
                ],
                'display_name' => ['en' => 'Foundry Engineer', 'fr' => 'Ingénieure de la Fonderie'],
            ],
            'altered-alt-core-b-ax-06-c' => [
                'name' => 'Ogun',
                'fields' => [
                    'faction' => 'Axiom',
                    'category' => 'Character',
                    'types' => ['Engineer', 'Deity'],
                    'forest' => 2,
                    'mountain' => 1,
                    'water' => 1,
                    'hand_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '2']],
                    'reserve_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '2']],
                ],
                'reference_flavor_text' => 'With every blow of his hammer, Ogun forges the Axiom\'s destiny.',
                'abilities' => [
                    'text-1' => [
                        'kind' => 'effect',
                        'reference_text' => '{J} Robots you control gain 1 boost. (A boost is a +1/+1/+1 counter. Remove it when it leaves the Expedition zone.)',
                    ],
                ],
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/AX/06/ALT_CORE_B_AX_06_C.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
                    ],
                ],
                'display_name' => ['en' => 'Ogun', 'fr' => 'Ogun'],
            ],
            'altered-alt-core-b-ax-07-c' => [
                'name' => 'Foundry Mechanic',
                'fields' => [
                    'faction' => 'Axiom',
                    'category' => 'Character',
                    'types' => ['Engineer'],
                    'forest' => 0,
                    'mountain' => 1,
                    'water' => 1,
                    'hand_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '1']],
                    'reserve_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '1']],
                ],
                'reference_flavor_text' => 'You can\'t choose when and where a quick fix will be needed.',
                'abilities' => [
                    'text-1' => [
                        'kind' => 'support',
                        'reference_text' => '{D} : The next Permanent you play this turn costs {1} less. (Discard me from Reserve to do this.)',
                    ],
                ],
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/AX/07/ALT_CORE_B_AX_07_C.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
                    ],
                ],
                'display_name' => ['en' => 'Foundry Mechanic', 'fr' => 'Mécanicienne de la Fonderie'],
            ],
            'altered-alt-core-b-ax-08-c' => [
                'name' => 'Axiom Salvager',
                'fields' => [
                    'faction' => 'Axiom',
                    'category' => 'Character',
                    'types' => ['Engineer'],
                    'forest' => 1,
                    'mountain' => 1,
                    'water' => 1,
                    'hand_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '1']],
                    'reserve_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '2']],
                ],
                'reference_flavor_text' => 'The Axiom\'s limited resources pushed them to reuse whatever they could.',
                'abilities' => [
                    'text-1' => ['kind' => 'effect', 'reference_text' => '{R} Resupply. (Put the top card of your deck in Reserve.)'],
                ],
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/AX/08/ALT_CORE_B_AX_08_C.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
                    ],
                ],
                'display_name' => ['en' => 'Axiom Salvager', 'fr' => 'Récupérateur Axiom'],
            ],
            'altered-alt-core-b-ax-09-c' => [
                'name' => 'Tinker Bell',
                'fields' => [
                    'faction' => 'Axiom',
                    'category' => 'Character',
                    'types' => ['Fairy'],
                    'forest' => 1,
                    'mountain' => 3,
                    'water' => 3,
                    'hand_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '3']],
                    'reserve_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '3']],
                ],
                'reference_flavor_text' => 'Ting! Ting-a-ling! There\'s something magical in mischievous tinkering...',
                'abilities' => [
                    'text-1' => [
                        'kind' => 'effect',
                        'reference_text' => '{R} Sabotage. (Discard up to one target card from a Reserve.)',
                    ],
                ],
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/AX/09/ALT_CORE_B_AX_09_C.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
                    ],
                ],
                'display_name' => ['en' => 'Tinker Bell', 'fr' => 'Fée Clochette'],
            ],
            'altered-alt-core-b-ax-10-c' => [
                'name' => 'Jian, Assembly Overseer',
                'fields' => [
                    'faction' => 'Axiom',
                    'category' => 'Character',
                    'types' => ['Engineer'],
                    'forest' => 3,
                    'mountain' => 2,
                    'water' => 0,
                    'hand_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '2']],
                    'reserve_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '2']],
                ],
                'reference_flavor_text' => '"This material does not seem to be affected by gravity. By harnessing the properties of this Aerolith, we could create flying ships and cities, and fly close to the clouds..."',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/AX/10/ALT_CORE_B_AX_10_C.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
                    ],
                ],
                'display_name' => ['en' => 'Jian, Assembly Overseer', 'fr' => 'Jian, Superviseur d\'Assemblage'],
            ],
            'altered-alt-core-b-ax-11-c' => [
                'name' => 'Amelia Earhart',
                'fields' => [
                    'faction' => 'Axiom',
                    'category' => 'Character',
                    'types' => ['Adventurer'],
                    'forest' => 2,
                    'mountain' => 2,
                    'water' => 2,
                    'hand_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '3']],
                    'reserve_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '1']],
                ],
                'reference_flavor_text' => '"The most effective way to do it, is to do it."',
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/AX/11/ALT_CORE_B_AX_11_C.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
                    ],
                ],
                'display_name' => ['en' => 'Amelia Earhart', 'fr' => 'Amelia Earhart'],
            ],
            'altered-alt-core-b-ax-12-c' => [
                'name' => 'Three Little Pigs',
                'fields' => [
                    'faction' => 'Axiom',
                    'category' => 'Character',
                    'types' => ['Engineer'],
                    'forest' => 3,
                    'mountain' => 3,
                    'water' => 3,
                    'hand_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '3']],
                    'reserve_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '3']],
                ],
                'reference_flavor_text' => 'Together they can build more than just a stone house.',
                'abilities' => [
                    'text-1' => [
                        'kind' => 'effect',
                        'reference_text' => '{J} If you control two or more Landmarks, I gain 1 boost. (Cards in Reserve are not controlled. A boost is a +1/+1/+1 counter. Remove it when it leaves the Expedition zone.)',
                    ],
                ],
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/AX/12/ALT_CORE_B_AX_12_C.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
                    ],
                ],
                'display_name' => ['en' => 'Three Little Pigs', 'fr' => 'Trois Petits Cochons'],
            ],
            'altered-alt-core-b-ax-14-c' => [
                'name' => 'Coppélia',
                'fields' => [
                    'faction' => 'Axiom',
                    'category' => 'Character',
                    'types' => ['Robot'],
                    'forest' => 2,
                    'mountain' => 2,
                    'water' => 0,
                    'hand_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '2']],
                    'reserve_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '2']],
                ],
                'reference_flavor_text' => 'Because of her artificial nature, she served as a model for the Faction\'s first Automata prototypes.',
                'abilities' => [
                    'text-1' => [
                        'kind' => 'effect',
                        'reference_text' => 'When I go to Reserve from your hand — You may play me for free and I gain Asleep. (During Dusk, ignore my statistics. During Rest, I don\'t go to Reserve and I lose Asleep.)',
                    ],
                ],
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/AX/14/ALT_CORE_B_AX_14_C.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
                    ],
                ],
                'display_name' => ['en' => 'Coppélia', 'fr' => 'Coppélia'],
            ],
            'altered-alt-core-b-ax-15-c' => [
                'name' => 'Axiom Scrambler',
                'fields' => [
                    'faction' => 'Axiom',
                    'category' => 'Character',
                    'types' => ['Engineer'],
                    'forest' => 2,
                    'mountain' => 4,
                    'water' => 2,
                    'hand_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '4']],
                    'reserve_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '3']],
                ],
                'reference_flavor_text' => 'Pushing back the Tumult sometimes prevents other Alterers from materializing their Eidolons. Regrettable, but necessary.',
                'abilities' => [
                    'text-1' => [
                        'kind' => 'effect',
                        'reference_text' => '{H} Sabotage. (Discard up to one target card from a Reserve.)',
                    ],
                ],
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/AX/15/ALT_CORE_B_AX_15_C.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
                    ],
                ],
                'display_name' => ['en' => 'Axiom Scrambler', 'fr' => 'Brouilleur Axiom'],
            ],
            'altered-alt-core-b-ax-16-c' => [
                'name' => 'Foundry Armorer',
                'fields' => [
                    'faction' => 'Axiom',
                    'category' => 'Character',
                    'types' => ['Engineer'],
                    'forest' => 2,
                    'mountain' => 2,
                    'water' => 2,
                    'hand_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '3']],
                    'reserve_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '3']],
                ],
                'reference_flavor_text' => 'No Brassbug would survive in the Tumult without armor.',
                'abilities' => [
                    'text-1' => [
                        'kind' => 'effect',
                        'reference_text' => '{R} Create a Brassbug 2/2/2 Robot token in target Expedition.',
                    ],
                ],
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/AX/16/ALT_CORE_B_AX_16_C.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
                    ],
                ],
                'display_name' => ['en' => 'Foundry Armorer', 'fr' => 'Armurière de la Fonderie'],
            ],
            'altered-alt-core-b-ax-17-c' => [
                'name' => 'Dr. Frankenstein',
                'fields' => [
                    'faction' => 'Axiom',
                    'category' => 'Character',
                    'types' => ['Engineer'],
                    'forest' => 3,
                    'mountain' => 3,
                    'water' => 3,
                    'hand_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '4']],
                    'reserve_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '3']],
                ],
                'reference_flavor_text' => 'We sometimes seek companionship in the strangest of life forms.',
                'abilities' => [
                    'text-1' => [
                        'kind' => 'effect',
                        'reference_text' => '{R} You may activate the {j} abilities of target Permanent you control.',
                    ],
                ],
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/AX/17/ALT_CORE_B_AX_17_C.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
                    ],
                ],
                'display_name' => ['en' => 'Dr. Frankenstein', 'fr' => 'Dr Frankenstein'],
            ],
            'altered-alt-core-b-ax-18-c' => [
                'name' => 'Athena',
                'fields' => [
                    'faction' => 'Axiom',
                    'category' => 'Character',
                    'types' => ['Deity'],
                    'forest' => 3,
                    'mountain' => 4,
                    'water' => 4,
                    'hand_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '5']],
                    'reserve_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '3']],
                ],
                'reference_flavor_text' => '"I’ve lifted the mist from off your eyes that’s blurred them up to now."',
                'abilities' => [
                    'text-1' => ['kind' => 'effect', 'reference_text' => '{R} If you control two or more Landmarks, I lose Fleeting.'],
                ],
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/AX/18/ALT_CORE_B_AX_18_C.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
                    ],
                ],
                'display_name' => ['en' => 'Athena', 'fr' => 'Athéna'],
            ],
            'altered-alt-core-b-ax-19-c' => [
                'name' => 'Ganesha',
                'fields' => [
                    'faction' => 'Axiom',
                    'category' => 'Character',
                    'types' => ['Deity'],
                    'forest' => 5,
                    'mountain' => 5,
                    'water' => 5,
                    'hand_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '7']],
                    'reserve_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '7']],
                ],
                'reference_flavor_text' => 'Knowledge and wisdom must walk side by side.',
                'abilities' => [
                    'text-1' => [
                        'kind' => 'effect',
                        'reference_text' => '{J} For each Permanent you control, you may activate its {j} abilities.',
                    ],
                ],
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/AX/19/ALT_CORE_B_AX_19_C.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
                    ],
                ],
                'display_name' => ['en' => 'Ganesha', 'fr' => 'Ganesh'],
            ],
            'altered-alt-core-b-ax-20-c' => [
                'name' => 'Hooked',
                'fields' => [
                    'faction' => 'Axiom',
                    'category' => 'Spell',
                    'types' => ['Maneuver'],
                    'hand_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '1']],
                    'reserve_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '2']],
                ],
                'reference_flavor_text' => 'Get over here!',
                'abilities' => ['text-1' => ['kind' => 'effect', 'reference_text' => 'Target Character switches Expeditions.']],
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/AX/20/ALT_CORE_B_AX_20_C.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
                    ],
                ],
                'display_name' => ['en' => 'Hooked', 'fr' => 'Happé'],
            ],
            'altered-alt-core-b-ax-21-c' => [
                'name' => 'Boom!',
                'fields' => [
                    'faction' => 'Axiom',
                    'category' => 'Spell',
                    'types' => ['Disruption'],
                    'hand_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '3']],
                    'reserve_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '3']],
                ],
                'reference_flavor_text' => '"Catastrophic failure? I prefer the term \'learning opportunity\'."',
                'abilities' => [
                    'text-1' => [
                        'kind' => 'effect',
                        'reference_text' => 'Fleeting. (Send me to Discard instead of Reserve after my effect resolves.)  Sacrifice a Character. If you do, discard target Character or Permanent.',
                    ],
                ],
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/AX/21/ALT_CORE_B_AX_21_C.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
                    ],
                ],
                'display_name' => ['en' => 'Boom!', 'fr' => 'Boum !'],
            ],
            'altered-alt-core-b-ax-22-c' => [
                'name' => 'Mechanical Training',
                'fields' => [
                    'faction' => 'Axiom',
                    'category' => 'Spell',
                    'types' => ['Boon'],
                    'hand_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '1']],
                    'reserve_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '2']],
                ],
                'reference_flavor_text' => 'To learn to create, first learn to fix.',
                'abilities' => [
                    'text-1' => ['kind' => 'effect', 'reference_text' => 'Activate the {j} abilities of target Permanent you control.'],
                ],
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/AX/22/ALT_CORE_B_AX_22_C.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
                    ],
                ],
                'display_name' => ['en' => 'Mechanical Training', 'fr' => 'Entraînement Mécanique'],
            ],
            'altered-alt-core-b-ax-23-c' => [
                'name' => 'Kelon Burst',
                'fields' => [
                    'faction' => 'Axiom',
                    'category' => 'Spell',
                    'types' => ['Disruption'],
                    'hand_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '3']],
                    'reserve_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '3']],
                ],
                'reference_flavor_text' => 'There\'s an enduring legend in the Suspira quarries: the existence of another type of Kelon.',
                'abilities' => [
                    'text-1' => [
                        'kind' => 'effect',
                        'reference_text' => 'Fleeting. (Send me to Discard instead of Reserve after my effect resolves.)  Choose one:  • Send to Reserve target Character with Hand Cost {4} or less.  • Discard target Permanent with Hand Cost {4} or less.',
                    ],
                ],
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/AX/23/ALT_CORE_B_AX_23_C.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
                    ],
                ],
                'display_name' => ['en' => 'Kelon Burst', 'fr' => 'Décharge de Kélon'],
            ],
            'altered-alt-core-b-ax-04-r1' => [
                'name' => 'Kelon Elemental',
                'fields' => [
                    'faction' => 'Axiom',
                    'category' => 'Character',
                    'types' => ['Elemental'],
                    'forest' => 1,
                    'mountain' => 3,
                    'water' => 3,
                    'hand_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '2']],
                    'reserve_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '2']],
                ],
                'reference_flavor_text' => 'In true Axiom fashion, Kelon Elementals like to put everything to the taste.',
                'abilities' => [
                    'text-1' => ['kind' => 'effect', 'reference_text' => '{H} You may put a card from your hand in Reserve.'],
                ],
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/AX/04/ALT_CORE_B_AX_04_R1.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
                    ],
                ],
                'display_name' => ['en' => 'Kelon Elemental', 'fr' => 'Élémentaire de Kélon'],
            ],
        ],
        'printings' => [
            'altered-alt-core-b-ax-04-c-fr' => [
                'number' => 'BTG-010-C-FR',
                'namespace' => 'BTG',
                'name' => 'Élémentaire de Kélon',
                'card' => 'altered-alt-core-b-ax-04-c',
                'rarity' => 'Commun',
                'artist' => 'Zero Wen',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'altered',
                    'identifier' => 'ALT_CORE_B_AX_04_C',
                    'language_code' => 'fr',
                    'release' => 'CORE',
                    'finish' => 'regular',
                ],
                'images' => ['front' => 'altered-alt-core-b-ax-04-c-fr-front'],
                'sources' => [
                    [
                        'url' => 'https://www.altered.gg/cards/CORE/fr-fr/ALT_CORE_B_AX_04_C.jpg',
                        'organization' => 'Equinox / Altered Archive',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_snapshot'],
                    ],
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/AX/04/ALT_CORE_B_AX_04_C.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'localized_card_data'],
                    ],
                ],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Élémentaire de Kélon']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'fr',
                                        'text' => 'Tout comme les ingénieurs Axiom, les Élémentaires de Kélon ont le goût de la découverte.',
                                    ],
                                ],
                            ],
                            'water' => ['status' => 'known', 'value' => 3],
                            'mountain' => ['status' => 'known', 'value' => 3],
                            'faction' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Axiom']]],
                            'forest' => ['status' => 'known', 'value' => 1],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Élémentaire']]],
                            'hand_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '2']],
                            ],
                            'reserve_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '2']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Personnage']]],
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
                                            ['language_code' => 'fr', 'text' => '{H} Mettez une carte de votre main en Réserve.'],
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
            'altered-alt-core-b-ax-05-c-fr' => [
                'number' => 'BTG-008-C-FR',
                'namespace' => 'BTG',
                'name' => 'Ingénieure de la Fonderie',
                'card' => 'altered-alt-core-b-ax-05-c',
                'rarity' => 'Commun',
                'artist' => 'Damian Audino',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'altered',
                    'identifier' => 'ALT_CORE_B_AX_05_C',
                    'language_code' => 'fr',
                    'release' => 'CORE',
                    'finish' => 'regular',
                ],
                'images' => ['front' => 'altered-alt-core-b-ax-05-c-fr-front'],
                'sources' => [
                    [
                        'url' => 'https://www.altered.gg/cards/CORE/fr-fr/ALT_CORE_B_AX_05_C.jpg',
                        'organization' => 'Equinox / Altered Archive',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_snapshot'],
                    ],
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/AX/05/ALT_CORE_B_AX_05_C.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'localized_card_data'],
                    ],
                ],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Ingénieure de la Fonderie']],
                            ],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'fr',
                                        'text' => 'Derrière chaque chef-d\'œuvre Axiom, il y a des ingénieurs de la Fonderie.',
                                    ],
                                ],
                            ],
                            'water' => ['status' => 'known', 'value' => 1],
                            'mountain' => ['status' => 'known', 'value' => 2],
                            'faction' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Axiom']]],
                            'forest' => ['status' => 'known', 'value' => 2],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Ingénieur']]],
                            'hand_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '2']],
                            ],
                            'reserve_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '2']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Personnage']]],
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
                                                'text' => '{R} Le prochain Permanent que vous jouez cet Après-midi coûte {1} de moins.',
                                            ],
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
            'altered-alt-core-b-ax-06-c-fr' => [
                'number' => 'BTG-011-C-FR',
                'namespace' => 'BTG',
                'name' => 'Ogun',
                'card' => 'altered-alt-core-b-ax-06-c',
                'rarity' => 'Commun',
                'artist' => 'Edward Cheekokseang',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'altered',
                    'identifier' => 'ALT_CORE_B_AX_06_C',
                    'language_code' => 'fr',
                    'release' => 'CORE',
                    'finish' => 'regular',
                ],
                'images' => ['front' => 'altered-alt-core-b-ax-06-c-fr-front'],
                'sources' => [
                    [
                        'url' => 'https://www.altered.gg/cards/CORE/fr-fr/ALT_CORE_B_AX_06_C.jpg',
                        'organization' => 'Equinox / Altered Archive',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_snapshot'],
                    ],
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/AX/06/ALT_CORE_B_AX_06_C.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'localized_card_data'],
                    ],
                ],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Ogun']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'À chaque coup de marteau, Ogun forge le destin des Axiom.'],
                                ],
                            ],
                            'water' => ['status' => 'known', 'value' => 1],
                            'mountain' => ['status' => 'known', 'value' => 1],
                            'faction' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Axiom']]],
                            'forest' => ['status' => 'known', 'value' => 2],
                            'types' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'Ingénieur'],
                                    ['language_code' => 'fr', 'text' => 'Divinité'],
                                ],
                            ],
                            'hand_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '2']],
                            ],
                            'reserve_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '2']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Personnage']]],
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
                                                'text' => '{J} Les Robots que vous contrôlez gagnent 1 boost. (Un boost est un compteur +1/+1/+1. Retirez-le lorsqu\'il quitte la zone d\'Expédition.)',
                                            ],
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
            'altered-alt-core-b-ax-07-c-fr' => [
                'number' => 'BTG-004-C-FR',
                'namespace' => 'BTG',
                'name' => 'Mécanicienne de la Fonderie',
                'card' => 'altered-alt-core-b-ax-07-c',
                'rarity' => 'Commun',
                'artist' => 'Fahmi Fauzi',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'altered',
                    'identifier' => 'ALT_CORE_B_AX_07_C',
                    'language_code' => 'fr',
                    'release' => 'CORE',
                    'finish' => 'regular',
                ],
                'images' => ['front' => 'altered-alt-core-b-ax-07-c-fr-front'],
                'sources' => [
                    [
                        'url' => 'https://www.altered.gg/cards/CORE/fr-fr/ALT_CORE_B_AX_07_C.jpg',
                        'organization' => 'Equinox / Altered Archive',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_snapshot'],
                    ],
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/AX/07/ALT_CORE_B_AX_07_C.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'localized_card_data'],
                    ],
                ],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Mécanicienne de la Fonderie']],
                            ],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'fr',
                                        'text' => 'On ne choisit jamais où et quand un petit correctif est nécessaire.',
                                    ],
                                ],
                            ],
                            'water' => ['status' => 'known', 'value' => 1],
                            'mountain' => ['status' => 'known', 'value' => 1],
                            'faction' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Axiom']]],
                            'forest' => ['status' => 'known', 'value' => 0],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Ingénieur']]],
                            'hand_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '1']],
                            ],
                            'reserve_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '1']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Personnage']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'support',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => '{D} : Le prochain Permanent que vous jouez ce tour coûte {1} de moins. (Défaussez-moi de la Réserve pour ça.)',
                                            ],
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
            'altered-alt-core-b-ax-08-c-fr' => [
                'number' => 'BTG-005-C-FR',
                'namespace' => 'BTG',
                'name' => 'Récupérateur Axiom',
                'card' => 'altered-alt-core-b-ax-08-c',
                'rarity' => 'Commun',
                'artist' => 'Anh Tung',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'altered',
                    'identifier' => 'ALT_CORE_B_AX_08_C',
                    'language_code' => 'fr',
                    'release' => 'CORE',
                    'finish' => 'regular',
                ],
                'images' => ['front' => 'altered-alt-core-b-ax-08-c-fr-front'],
                'sources' => [
                    [
                        'url' => 'https://www.altered.gg/cards/CORE/fr-fr/ALT_CORE_B_AX_08_C.jpg',
                        'organization' => 'Equinox / Altered Archive',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_snapshot'],
                    ],
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/AX/08/ALT_CORE_B_AX_08_C.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'localized_card_data'],
                    ],
                ],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Récupérateur Axiom']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'fr',
                                        'text' => 'Les ressources limitées ont toujours poussé les Axiom à recycler ce qui pouvait l\'être.',
                                    ],
                                ],
                            ],
                            'water' => ['status' => 'known', 'value' => 1],
                            'mountain' => ['status' => 'known', 'value' => 1],
                            'faction' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Axiom']]],
                            'forest' => ['status' => 'known', 'value' => 1],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Ingénieur']]],
                            'hand_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '1']],
                            ],
                            'reserve_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '2']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Personnage']]],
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
                                                'text' => '{R} Ravitaillez. (Mettez la première carte de votre deck en Réserve.)',
                                            ],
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
            'altered-alt-core-b-ax-09-c-fr' => [
                'number' => 'BTG-015-C-FR',
                'namespace' => 'BTG',
                'name' => 'Fée Clochette',
                'card' => 'altered-alt-core-b-ax-09-c',
                'rarity' => 'Commun',
                'artist' => 'Anh Tung',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'altered',
                    'identifier' => 'ALT_CORE_B_AX_09_C',
                    'language_code' => 'fr',
                    'release' => 'CORE',
                    'finish' => 'regular',
                ],
                'images' => ['front' => 'altered-alt-core-b-ax-09-c-fr-front'],
                'sources' => [
                    [
                        'url' => 'https://www.altered.gg/cards/CORE/fr-fr/ALT_CORE_B_AX_09_C.jpg',
                        'organization' => 'Equinox / Altered Archive',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_snapshot'],
                    ],
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/AX/09/ALT_CORE_B_AX_09_C.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'localized_card_data'],
                    ],
                ],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Fée Clochette']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'fr',
                                        'text' => 'Ding ding ! Quand quelque chose cloche, autant passer par la case rafistolage.',
                                    ],
                                ],
                            ],
                            'water' => ['status' => 'known', 'value' => 3],
                            'mountain' => ['status' => 'known', 'value' => 3],
                            'faction' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Axiom']]],
                            'forest' => ['status' => 'known', 'value' => 1],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Fée']]],
                            'hand_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '3']],
                            ],
                            'reserve_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '3']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Personnage']]],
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
                                                'text' => '{R} Sabotez. (Défaussez jusqu\'à une carte ciblée d\'une Réserve.)',
                                            ],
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
            'altered-alt-core-b-ax-10-c-fr' => [
                'number' => 'BTG-009-C-FR',
                'namespace' => 'BTG',
                'name' => 'Jian, Superviseur d\'Assemblage',
                'card' => 'altered-alt-core-b-ax-10-c',
                'rarity' => 'Commun',
                'artist' => 'Khoa Viet',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'altered',
                    'identifier' => 'ALT_CORE_B_AX_10_C',
                    'language_code' => 'fr',
                    'release' => 'CORE',
                    'finish' => 'regular',
                ],
                'images' => ['front' => 'altered-alt-core-b-ax-10-c-fr-front'],
                'sources' => [
                    [
                        'url' => 'https://www.altered.gg/cards/CORE/fr-fr/ALT_CORE_B_AX_10_C.jpg',
                        'organization' => 'Equinox / Altered Archive',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_snapshot'],
                    ],
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/AX/10/ALT_CORE_B_AX_10_C.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'localized_card_data'],
                    ],
                ],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Jian, Superviseur d\'Assemblage']],
                            ],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'fr',
                                        'text' => '« L\'Aérolithe ne semble pas affectée par la gravité. En domestiquant ses propriétés, nous pourrions créer des vaisseaux et des villes volantes, tutoyer les nuages... »',
                                    ],
                                ],
                            ],
                            'water' => ['status' => 'known', 'value' => 0],
                            'mountain' => ['status' => 'known', 'value' => 2],
                            'faction' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Axiom']]],
                            'forest' => ['status' => 'known', 'value' => 3],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Ingénieur']]],
                            'hand_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '2']],
                            ],
                            'reserve_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '2']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Personnage']]],
                        ],
                        'blocks' => ['status' => 'absent'],
                    ],
                ],
            ],
            'altered-alt-core-b-ax-11-c-fr' => [
                'number' => 'BTG-012-C-FR',
                'namespace' => 'BTG',
                'name' => 'Amelia Earhart',
                'card' => 'altered-alt-core-b-ax-11-c',
                'rarity' => 'Commun',
                'artist' => 'Taras Susak',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'altered',
                    'identifier' => 'ALT_CORE_B_AX_11_C',
                    'language_code' => 'fr',
                    'release' => 'CORE',
                    'finish' => 'regular',
                ],
                'images' => ['front' => 'altered-alt-core-b-ax-11-c-fr-front'],
                'sources' => [
                    [
                        'url' => 'https://www.altered.gg/cards/CORE/fr-fr/ALT_CORE_B_AX_11_C.jpg',
                        'organization' => 'Equinox / Altered Archive',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_snapshot'],
                    ],
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/AX/11/ALT_CORE_B_AX_11_C.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'localized_card_data'],
                    ],
                ],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Amelia Earhart']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'fr',
                                        'text' => '« La façon la plus efficace de le faire, c\'est de le faire. »',
                                    ],
                                ],
                            ],
                            'water' => ['status' => 'known', 'value' => 2],
                            'mountain' => ['status' => 'known', 'value' => 2],
                            'faction' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Axiom']]],
                            'forest' => ['status' => 'known', 'value' => 2],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Aventurier']]],
                            'hand_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '3']],
                            ],
                            'reserve_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '1']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Personnage']]],
                        ],
                        'blocks' => ['status' => 'absent'],
                    ],
                ],
            ],
            'altered-alt-core-b-ax-12-c-fr' => [
                'number' => 'BTG-014-C-FR',
                'namespace' => 'BTG',
                'name' => 'Trois Petits Cochons',
                'card' => 'altered-alt-core-b-ax-12-c',
                'rarity' => 'Commun',
                'artist' => 'Anh Tung',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'altered',
                    'identifier' => 'ALT_CORE_B_AX_12_C',
                    'language_code' => 'fr',
                    'release' => 'CORE',
                    'finish' => 'regular',
                ],
                'images' => ['front' => 'altered-alt-core-b-ax-12-c-fr-front'],
                'sources' => [
                    [
                        'url' => 'https://www.altered.gg/cards/CORE/fr-fr/ALT_CORE_B_AX_12_C.jpg',
                        'organization' => 'Equinox / Altered Archive',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_snapshot'],
                    ],
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/AX/12/ALT_CORE_B_AX_12_C.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'localized_card_data'],
                    ],
                ],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Trois Petits Cochons']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'water' => ['status' => 'known', 'value' => 3],
                            'mountain' => ['status' => 'known', 'value' => 3],
                            'faction' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Axiom']]],
                            'forest' => ['status' => 'known', 'value' => 3],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Ingénieur']]],
                            'hand_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '3']],
                            ],
                            'reserve_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '3']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Personnage']]],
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
                                                'text' => '{J} Si vous contrôlez au moins deux Repères, je gagne 1 boost. (Les cartes en Réserve ne sont pas contrôlées. Un boost est un compteur +1/+1/+1. Retirez-le lorsqu\'il quitte la zone d\'Expédition.)',
                                            ],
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
            'altered-alt-core-b-ax-14-c-fr' => [
                'number' => 'BTG-007-C-FR',
                'namespace' => 'BTG',
                'name' => 'Coppélia',
                'card' => 'altered-alt-core-b-ax-14-c',
                'rarity' => 'Commun',
                'artist' => 'Taras Susak',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'altered',
                    'identifier' => 'ALT_CORE_B_AX_14_C',
                    'language_code' => 'fr',
                    'release' => 'CORE',
                    'finish' => 'regular',
                ],
                'images' => ['front' => 'altered-alt-core-b-ax-14-c-fr-front'],
                'sources' => [
                    [
                        'url' => 'https://www.altered.gg/cards/CORE/fr-fr/ALT_CORE_B_AX_14_C.jpg',
                        'organization' => 'Equinox / Altered Archive',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_snapshot'],
                    ],
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/AX/14/ALT_CORE_B_AX_14_C.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'localized_card_data'],
                    ],
                ],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Coppélia']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'water' => ['status' => 'known', 'value' => 0],
                            'mountain' => ['status' => 'known', 'value' => 2],
                            'faction' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Axiom']]],
                            'forest' => ['status' => 'known', 'value' => 2],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Robot']]],
                            'hand_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '2']],
                            ],
                            'reserve_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '2']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Personnage']]],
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
                                                'text' => 'Lorsque je vais en Réserve depuis votre main — Vous pouvez me jouer gratuitement et je gagne Endormi. (Ignorez mes statistiques pendant le Crépuscule. Au Repos, je ne vais pas en Réserve et je perds Endormi.)',
                                            ],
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
            'altered-alt-core-b-ax-15-c-fr' => [
                'number' => 'BTG-016-C-FR',
                'namespace' => 'BTG',
                'name' => 'Brouilleur Axiom',
                'card' => 'altered-alt-core-b-ax-15-c',
                'rarity' => 'Commun',
                'artist' => 'HuoMiao Studio',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'altered',
                    'identifier' => 'ALT_CORE_B_AX_15_C',
                    'language_code' => 'fr',
                    'release' => 'CORE',
                    'finish' => 'regular',
                ],
                'images' => ['front' => 'altered-alt-core-b-ax-15-c-fr-front'],
                'sources' => [
                    [
                        'url' => 'https://www.altered.gg/cards/CORE/fr-fr/ALT_CORE_B_AX_15_C.jpg',
                        'organization' => 'Equinox / Altered Archive',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_snapshot'],
                    ],
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/AX/15/ALT_CORE_B_AX_15_C.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'localized_card_data'],
                    ],
                ],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Brouilleur Axiom']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'fr',
                                        'text' => 'Repousser le Tumulte empêche parfois d\'autres Altérateurs de matérialiser leurs Eidolons. Un mal nécessaire.',
                                    ],
                                ],
                            ],
                            'water' => ['status' => 'known', 'value' => 2],
                            'mountain' => ['status' => 'known', 'value' => 4],
                            'faction' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Axiom']]],
                            'forest' => ['status' => 'known', 'value' => 2],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Ingénieur']]],
                            'hand_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '4']],
                            ],
                            'reserve_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '3']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Personnage']]],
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
                                                'text' => '{H} Sabotez. (Défaussez jusqu\'à une carte ciblée d\'une Réserve.)',
                                            ],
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
            'altered-alt-core-b-ax-16-c-fr' => [
                'number' => 'BTG-013-C-FR',
                'namespace' => 'BTG',
                'name' => 'Armurière de la Fonderie',
                'card' => 'altered-alt-core-b-ax-16-c',
                'rarity' => 'Commun',
                'artist' => 'Anh Tung',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'altered',
                    'identifier' => 'ALT_CORE_B_AX_16_C',
                    'language_code' => 'fr',
                    'release' => 'CORE',
                    'finish' => 'regular',
                ],
                'images' => ['front' => 'altered-alt-core-b-ax-16-c-fr-front'],
                'sources' => [
                    [
                        'url' => 'https://www.altered.gg/cards/CORE/fr-fr/ALT_CORE_B_AX_16_C.jpg',
                        'organization' => 'Equinox / Altered Archive',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_snapshot'],
                    ],
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/AX/16/ALT_CORE_B_AX_16_C.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'localized_card_data'],
                    ],
                ],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Armurière de la Fonderie']],
                            ],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'Aucun Scarabot ne survivrait dans le Tumulte sans blindage.'],
                                ],
                            ],
                            'water' => ['status' => 'known', 'value' => 2],
                            'mountain' => ['status' => 'known', 'value' => 2],
                            'faction' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Axiom']]],
                            'forest' => ['status' => 'known', 'value' => 2],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Ingénieur']]],
                            'hand_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '3']],
                            ],
                            'reserve_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '3']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Personnage']]],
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
                                                'text' => '{R} Créez un jeton Robot 2/2/2 Scarabot dans une Expédition ciblée.',
                                            ],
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
            'altered-alt-core-b-ax-17-c-fr' => [
                'number' => 'BTG-017-C-FR',
                'namespace' => 'BTG',
                'name' => 'Dr Frankenstein',
                'card' => 'altered-alt-core-b-ax-17-c',
                'rarity' => 'Commun',
                'artist' => 'Taras Susak',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'altered',
                    'identifier' => 'ALT_CORE_B_AX_17_C',
                    'language_code' => 'fr',
                    'release' => 'CORE',
                    'finish' => 'regular',
                ],
                'images' => ['front' => 'altered-alt-core-b-ax-17-c-fr-front'],
                'sources' => [
                    [
                        'url' => 'https://www.altered.gg/cards/CORE/fr-fr/ALT_CORE_B_AX_17_C.jpg',
                        'organization' => 'Equinox / Altered Archive',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_snapshot'],
                    ],
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/AX/17/ALT_CORE_B_AX_17_C.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'localized_card_data'],
                    ],
                ],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Dr Frankenstein']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'fr',
                                        'text' => 'Nous cherchons parfois un remède à la solitude dans les formes de vie les plus étranges.',
                                    ],
                                ],
                            ],
                            'water' => ['status' => 'known', 'value' => 3],
                            'mountain' => ['status' => 'known', 'value' => 3],
                            'faction' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Axiom']]],
                            'forest' => ['status' => 'known', 'value' => 3],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Ingénieur']]],
                            'hand_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '4']],
                            ],
                            'reserve_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '3']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Personnage']]],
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
                                                'text' => '{R} Vous pouvez activer les capacités {j} d\'un Permanent ciblé que vous contrôlez.',
                                            ],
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
            'altered-alt-core-b-ax-18-c-fr' => [
                'number' => 'BTG-018-C-FR',
                'namespace' => 'BTG',
                'name' => 'Athéna',
                'card' => 'altered-alt-core-b-ax-18-c',
                'rarity' => 'Commun',
                'artist' => 'Zero Wen',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'altered',
                    'identifier' => 'ALT_CORE_B_AX_18_C',
                    'language_code' => 'fr',
                    'release' => 'CORE',
                    'finish' => 'regular',
                ],
                'images' => ['front' => 'altered-alt-core-b-ax-18-c-fr-front'],
                'sources' => [
                    [
                        'url' => 'https://www.altered.gg/cards/CORE/fr-fr/ALT_CORE_B_AX_18_C.jpg',
                        'organization' => 'Equinox / Altered Archive',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_snapshot'],
                    ],
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/AX/18/ALT_CORE_B_AX_18_C.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'localized_card_data'],
                    ],
                ],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Athéna']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => '« J\'ai dissipé le nuage qui couvrait tes yeux. »']],
                            ],
                            'water' => ['status' => 'known', 'value' => 4],
                            'mountain' => ['status' => 'known', 'value' => 4],
                            'faction' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Axiom']]],
                            'forest' => ['status' => 'known', 'value' => 3],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Divinité']]],
                            'hand_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '5']],
                            ],
                            'reserve_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '3']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Personnage']]],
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
                                                'text' => '{R} Si vous contrôlez au moins deux Repères, je perds Fugace.',
                                            ],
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
            'altered-alt-core-b-ax-19-c-fr' => [
                'number' => 'BTG-019-C-FR',
                'namespace' => 'BTG',
                'name' => 'Ganesh',
                'card' => 'altered-alt-core-b-ax-19-c',
                'rarity' => 'Commun',
                'artist' => 'Taras Susak',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'altered',
                    'identifier' => 'ALT_CORE_B_AX_19_C',
                    'language_code' => 'fr',
                    'release' => 'CORE',
                    'finish' => 'regular',
                ],
                'images' => ['front' => 'altered-alt-core-b-ax-19-c-fr-front'],
                'sources' => [
                    [
                        'url' => 'https://www.altered.gg/cards/CORE/fr-fr/ALT_CORE_B_AX_19_C.jpg',
                        'organization' => 'Equinox / Altered Archive',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_snapshot'],
                    ],
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/AX/19/ALT_CORE_B_AX_19_C.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'localized_card_data'],
                    ],
                ],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Ganesh']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Savoir et sagesse doivent avancer de concert.']],
                            ],
                            'water' => ['status' => 'known', 'value' => 5],
                            'mountain' => ['status' => 'known', 'value' => 5],
                            'faction' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Axiom']]],
                            'forest' => ['status' => 'known', 'value' => 5],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Divinité']]],
                            'hand_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '7']],
                            ],
                            'reserve_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '7']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Personnage']]],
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
                                                'text' => '{J} Pour chaque Permanent que vous contrôlez, vous pouvez activer ses capacités {j}.',
                                            ],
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
            'altered-alt-core-b-ax-20-c-fr' => [
                'number' => 'BTG-020-C-FR',
                'namespace' => 'BTG',
                'name' => 'Happé',
                'card' => 'altered-alt-core-b-ax-20-c',
                'rarity' => 'Commun',
                'artist' => 'HuoMiao Studio',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'altered',
                    'identifier' => 'ALT_CORE_B_AX_20_C',
                    'language_code' => 'fr',
                    'release' => 'CORE',
                    'finish' => 'regular',
                ],
                'images' => ['front' => 'altered-alt-core-b-ax-20-c-fr-front'],
                'sources' => [
                    [
                        'url' => 'https://www.altered.gg/cards/CORE/fr-fr/ALT_CORE_B_AX_20_C.jpg',
                        'organization' => 'Equinox / Altered Archive',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_snapshot'],
                    ],
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/AX/20/ALT_CORE_B_AX_20_C.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'localized_card_data'],
                    ],
                ],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Happé']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'C\'est ce qu\'on appelle se faire mettre le grappin dessus.'],
                                ],
                            ],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Manœuvre']]],
                            'reserve_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '2']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Sort']]],
                            'hand_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '1']],
                            ],
                            'faction' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Axiom']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'effect',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'fr', 'text' => 'Un Personnage ciblé change d\'Expédition.']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'altered-alt-core-b-ax-21-c-fr' => [
                'number' => 'BTG-022-C-FR',
                'namespace' => 'BTG',
                'name' => 'Boum !',
                'card' => 'altered-alt-core-b-ax-21-c',
                'rarity' => 'Commun',
                'artist' => 'HuoMiao Studio',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'altered',
                    'identifier' => 'ALT_CORE_B_AX_21_C',
                    'language_code' => 'fr',
                    'release' => 'CORE',
                    'finish' => 'regular',
                ],
                'images' => ['front' => 'altered-alt-core-b-ax-21-c-fr-front'],
                'sources' => [
                    [
                        'url' => 'https://www.altered.gg/cards/CORE/fr-fr/ALT_CORE_B_AX_21_C.jpg',
                        'organization' => 'Equinox / Altered Archive',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_snapshot'],
                    ],
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/AX/21/ALT_CORE_B_AX_21_C.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'localized_card_data'],
                    ],
                ],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Boum !']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Interférence']]],
                            'reserve_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '3']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Sort']]],
                            'hand_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '3']],
                            ],
                            'faction' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Axiom']]],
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
                                                'text' => 'Fugace. (Envoyez-moi à la Défausse plutôt qu\'en Réserve après résolution de mon effet.)  Sacrifiez un Personnage. Si vous le faites, défaussez un Personnage ou un Permanent ciblé.',
                                            ],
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
            'altered-alt-core-b-ax-22-c-fr' => [
                'number' => 'BTG-021-C-FR',
                'namespace' => 'BTG',
                'name' => 'Entraînement Mécanique',
                'card' => 'altered-alt-core-b-ax-22-c',
                'rarity' => 'Commun',
                'artist' => 'Damian Audino',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'altered',
                    'identifier' => 'ALT_CORE_B_AX_22_C',
                    'language_code' => 'fr',
                    'release' => 'CORE',
                    'finish' => 'regular',
                ],
                'images' => ['front' => 'altered-alt-core-b-ax-22-c-fr-front'],
                'sources' => [
                    [
                        'url' => 'https://www.altered.gg/cards/CORE/fr-fr/ALT_CORE_B_AX_22_C.jpg',
                        'organization' => 'Equinox / Altered Archive',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_snapshot'],
                    ],
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/AX/22/ALT_CORE_B_AX_22_C.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'localized_card_data'],
                    ],
                ],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Entraînement Mécanique']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'fr',
                                        'text' => 'Pour apprendre à créer, il faut d\'abord apprendre à réparer.',
                                    ],
                                ],
                            ],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Bénédiction']]],
                            'reserve_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '2']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Sort']]],
                            'hand_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '1']],
                            ],
                            'faction' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Axiom']]],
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
                                                'text' => 'Activez les capacités {j} d\'un Permanent ciblé que vous contrôlez.',
                                            ],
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
            'altered-alt-core-b-ax-23-c-fr' => [
                'number' => 'BTG-023-C-FR',
                'namespace' => 'BTG',
                'name' => 'Décharge de Kélon',
                'card' => 'altered-alt-core-b-ax-23-c',
                'rarity' => 'Commun',
                'artist' => 'HuoMiao Studio',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'altered',
                    'identifier' => 'ALT_CORE_B_AX_23_C',
                    'language_code' => 'fr',
                    'release' => 'CORE',
                    'finish' => 'regular',
                ],
                'images' => ['front' => 'altered-alt-core-b-ax-23-c-fr-front'],
                'sources' => [
                    [
                        'url' => 'https://www.altered.gg/cards/CORE/fr-fr/ALT_CORE_B_AX_23_C.jpg',
                        'organization' => 'Equinox / Altered Archive',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_snapshot'],
                    ],
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/AX/23/ALT_CORE_B_AX_23_C.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'localized_card_data'],
                    ],
                ],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Décharge de Kélon']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Interférence']]],
                            'reserve_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '3']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Sort']]],
                            'hand_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '3']],
                            ],
                            'faction' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Axiom']]],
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
                                                'text' => 'Fugace. (Envoyez-moi à la Défausse plutôt qu\'en Réserve après résolution de mon effet.)  Choisissez l\'un:  • Envoyez en Réserve un Personnage ciblé avec un Coût de Main {4} ou moins.  • Défaussez un Permanent ciblé avec un Coût de Main {4} ou moins.',
                                            ],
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
            'altered-alt-core-b-ax-04-r1-fr' => [
                'number' => 'BTG-010-R-FR',
                'namespace' => 'BTG',
                'name' => 'Élémentaire de Kélon',
                'card' => 'altered-alt-core-b-ax-04-r1',
                'rarity' => 'Rare',
                'artist' => 'Zero Wen',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'altered',
                    'identifier' => 'ALT_CORE_B_AX_04_R1',
                    'language_code' => 'fr',
                    'release' => 'CORE',
                    'finish' => 'regular',
                ],
                'images' => ['front' => 'altered-alt-core-b-ax-04-r1-fr-front'],
                'sources' => [
                    [
                        'url' => 'https://www.altered.gg/cards/CORE/fr-fr/ALT_CORE_B_AX_04_R1.jpg',
                        'organization' => 'Equinox / Altered Archive',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_snapshot'],
                    ],
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/AX/04/ALT_CORE_B_AX_04_R1.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'localized_card_data'],
                    ],
                ],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Élémentaire de Kélon']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'fr',
                                        'text' => 'Tout comme les ingénieurs Axiom, les Élémentaires de Kélon ont le goût de la découverte.',
                                    ],
                                ],
                            ],
                            'water' => ['status' => 'known', 'value' => 3],
                            'mountain' => ['status' => 'known', 'value' => 3],
                            'faction' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Axiom']]],
                            'forest' => ['status' => 'known', 'value' => 1],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Élémentaire']]],
                            'hand_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '2']],
                            ],
                            'reserve_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '2']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Personnage']]],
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
                                                'text' => '{H} Vous pouvez mettre une carte de votre main en Réserve.',
                                            ],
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
        'families' => [['altered-alt-core-b-ax-04-c', 'altered-alt-core-b-ax-04-r1']],
    ],
    [
        'parent' => ['altered', 'international', 'beyond-the-gates', 'en'],
        'definitions' => [
            'altered-alt-core-b-yz-04-c' => $sharedDefinitions['altered-alt-core-b-yz-04-c'],
            'altered-alt-core-b-yz-05-c' => $sharedDefinitions['altered-alt-core-b-yz-05-c'],
            'altered-alt-core-b-yz-06-c' => $sharedDefinitions['altered-alt-core-b-yz-06-c'],
            'altered-alt-core-b-yz-07-c' => $sharedDefinitions['altered-alt-core-b-yz-07-c'],
            'altered-alt-core-b-yz-08-c' => $sharedDefinitions['altered-alt-core-b-yz-08-c'],
            'altered-alt-core-b-yz-09-c' => $sharedDefinitions['altered-alt-core-b-yz-09-c'],
            'altered-alt-core-b-yz-10-c' => $sharedDefinitions['altered-alt-core-b-yz-10-c'],
            'altered-alt-core-b-yz-11-c' => $sharedDefinitions['altered-alt-core-b-yz-11-c'],
            'altered-alt-core-b-yz-12-c' => $sharedDefinitions['altered-alt-core-b-yz-12-c'],
            'altered-alt-core-b-yz-13-c' => $sharedDefinitions['altered-alt-core-b-yz-13-c'],
            'altered-alt-core-b-yz-14-c' => [
                'name' => 'Flamel',
                'fields' => [
                    'faction' => 'Yzmir',
                    'category' => 'Character',
                    'types' => ['Scholar'],
                    'forest' => 4,
                    'mountain' => 3,
                    'water' => 3,
                    'hand_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '4']],
                    'reserve_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '3']],
                ],
                'reference_flavor_text' => 'Rubedo is the final stage of alchemy, where one\'s substance is reborn like a phoenix before returning to the world.',
                'abilities' => [
                    'text-1' => ['kind' => 'effect', 'reference_text' => '{H} You may return a Spell from your Reserve to your hand.'],
                    'text-2' => [
                        'kind' => 'support',
                        'reference_text' => '{D} : The next Spell you play this turn costs {1} less. (Discard me from Reserve to do this.)',
                    ],
                ],
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/YZ/14/ALT_CORE_B_YZ_14_C.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
                    ],
                ],
                'display_name' => ['en' => 'Flamel', 'fr' => 'Flamel'],
            ],
            'altered-alt-core-b-yz-15-c' => [
                'name' => 'Kuwat, the Dissenter',
                'fields' => [
                    'faction' => 'Yzmir',
                    'category' => 'Character',
                    'types' => ['Mage'],
                    'forest' => 5,
                    'mountain' => 5,
                    'water' => 5,
                    'hand_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '4']],
                    'reserve_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '4']],
                ],
                'reference_flavor_text' => '"There are gates one should not open, there are seals one should not breach. And yet I will."',
                'abilities' => ['text-1' => ['kind' => 'effect', 'reference_text' => '{J} Sacrifice a Character in my Expedition.']],
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/YZ/15/ALT_CORE_B_YZ_15_C.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
                    ],
                ],
                'display_name' => ['en' => 'Kuwat, the Dissenter', 'fr' => 'Kuwat, le Dissident'],
            ],
            'altered-alt-core-b-yz-16-c' => [
                'name' => 'Dorothy Gale',
                'fields' => [
                    'faction' => 'Yzmir',
                    'category' => 'Character',
                    'types' => ['Citizen'],
                    'forest' => 3,
                    'mountain' => 2,
                    'water' => 2,
                    'hand_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '5']],
                    'reserve_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '3']],
                ],
                'reference_flavor_text' => '"I’ve a feeling we’re not in Kansas anymore."',
                'abilities' => ['text-1' => ['kind' => 'effect', 'reference_text' => '{H} You may send target Character to Reserve.']],
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/YZ/16/ALT_CORE_B_YZ_16_C.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
                    ],
                ],
                'display_name' => ['en' => 'Dorothy Gale', 'fr' => 'Dorothy Gale'],
            ],
            'altered-alt-core-b-yz-17-c' => [
                'name' => 'The Kraken',
                'fields' => [
                    'faction' => 'Yzmir',
                    'category' => 'Character',
                    'types' => ['Leviathan'],
                    'forest' => 0,
                    'mountain' => 0,
                    'water' => 8,
                    'hand_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '7']],
                    'reserve_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '7']],
                ],
                'reference_flavor_text' => 'The Kraken tears open the surface, sending plumes of water crashing down on the troops in an apocalyptic deluge.',
                'abilities' => [
                    'text-1' => [
                        'kind' => 'effect',
                        'reference_text' => 'Gigantic. (I am considered present in each of your Expeditions.)  {J} Sacrifice two Characters.  All regions are {O} and lose their other terrains.',
                    ],
                ],
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/YZ/17/ALT_CORE_B_YZ_17_C.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
                    ],
                ],
                'display_name' => ['en' => 'The Kraken', 'fr' => 'Le Kraken'],
            ],
            'altered-alt-core-b-yz-18-c' => [
                'name' => 'Sakarabru',
                'fields' => [
                    'faction' => 'Yzmir',
                    'category' => 'Character',
                    'types' => ['Deity'],
                    'forest' => 4,
                    'mountain' => 4,
                    'water' => 4,
                    'hand_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '7']],
                    'reserve_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '4']],
                ],
                'reference_flavor_text' => 'When such a terrifying being appears in your path, taking a step back is only natural.',
                'abilities' => [
                    'text-1' => [
                        'kind' => 'effect',
                        'reference_text' => '{H} Your opponent\'s Expedition facing me moves backwards one region.',
                    ],
                ],
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/YZ/18/ALT_CORE_B_YZ_18_C.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
                    ],
                ],
                'display_name' => ['en' => 'Sakarabru', 'fr' => 'Sakarabru'],
            ],
            'altered-alt-core-b-yz-19-c' => [
                'name' => 'Magical Training',
                'fields' => [
                    'faction' => 'Yzmir',
                    'category' => 'Spell',
                    'types' => ['Conjuration'],
                    'hand_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '1']],
                    'reserve_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '3']],
                ],
                'reference_flavor_text' => 'Without practice, the gift of Alteration will come to nothing.',
                'abilities' => ['text-1' => ['kind' => 'effect', 'reference_text' => 'Draw a card.']],
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/YZ/19/ALT_CORE_B_YZ_19_C.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
                    ],
                ],
                'display_name' => ['en' => 'Magical Training', 'fr' => 'Entraînement Magique'],
            ],
            'altered-alt-core-b-yz-20-c' => [
                'name' => 'Gift of Self',
                'fields' => [
                    'faction' => 'Yzmir',
                    'category' => 'Spell',
                    'types' => ['Conjuration'],
                    'hand_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '2']],
                    'reserve_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '2']],
                ],
                'reference_flavor_text' => 'Her being begins to disintegrate as she breaks all the Mana bridges linking the idea of who she is to physical matter.',
                'abilities' => [
                    'text-1' => [
                        'kind' => 'effect',
                        'reference_text' => 'Fleeting. (Send me to Discard instead of Reserve after my effect resolves.)  Sacrifice a Character. If you do, draw two cards.',
                    ],
                ],
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/YZ/20/ALT_CORE_B_YZ_20_C.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
                    ],
                ],
                'display_name' => ['en' => 'Gift of Self', 'fr' => 'Don de Soi'],
            ],
            'altered-alt-core-b-yz-21-c' => [
                'name' => 'Off You Go!',
                'fields' => [
                    'faction' => 'Yzmir',
                    'category' => 'Spell',
                    'types' => ['Disruption'],
                    'hand_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '2']],
                    'reserve_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '4']],
                ],
                'reference_flavor_text' => 'Time to kiss Kansas goodbye.',
                'abilities' => [
                    'text-1' => [
                        'kind' => 'effect',
                        'reference_text' => 'Send to Reserve target Character with Hand Cost {3} or less.',
                    ],
                ],
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/YZ/21/ALT_CORE_B_YZ_21_C.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
                    ],
                ],
                'display_name' => ['en' => 'Off You Go!', 'fr' => 'Zou !'],
            ],
            'altered-alt-core-b-yz-22-c' => [
                'name' => 'Spy Craft',
                'fields' => [
                    'faction' => 'Yzmir',
                    'category' => 'Spell',
                    'types' => ['Disruption'],
                    'hand_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '2']],
                    'reserve_cost' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '2']],
                ],
                'reference_flavor_text' => 'This message will self-destruct in five seconds.',
                'abilities' => [
                    'text-1' => [
                        'kind' => 'effect',
                        'reference_text' => 'Fleeting. (Send me to Discard instead of Reserve after my effect resolves.)  Sabotage, then Resupply. (Discard up to one target card from a Reserve. Put the top card of your deck in Reserve.)',
                    ],
                ],
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/YZ/22/ALT_CORE_B_YZ_22_C.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
                    ],
                ],
                'display_name' => ['en' => 'Spy Craft', 'fr' => 'Espionnage'],
            ],
            'altered-alt-core-b-ax-04-c' => $sharedDefinitions['altered-alt-core-b-ax-04-c'],
        ],
        'printings' => [
            'altered-alt-core-b-yz-04-c-en' => [
                'number' => 'BTG-155-C-EN',
                'namespace' => 'BTG',
                'name' => 'Studious Disciple',
                'card' => 'altered-alt-core-b-yz-04-c',
                'rarity' => 'Common',
                'artist' => 'Zael',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'altered',
                    'identifier' => 'ALT_CORE_B_YZ_04_C',
                    'language_code' => 'en',
                    'release' => 'CORE',
                    'finish' => 'regular',
                ],
                'images' => ['front' => 'altered-alt-core-b-yz-04-c-en-front'],
                'sources' => [
                    [
                        'url' => 'https://www.altered.gg/cards/CORE/en-us/ALT_CORE_B_YZ_04_C.jpg',
                        'organization' => 'Equinox / Altered Archive',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_snapshot'],
                    ],
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/YZ/04/ALT_CORE_B_YZ_04_C.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'localized_card_data'],
                    ],
                ],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Studious Disciple']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => 'So far behind, and still so much to learn!']],
                            ],
                            'water' => ['status' => 'known', 'value' => 1],
                            'mountain' => ['status' => 'known', 'value' => 1],
                            'faction' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Yzmir']]],
                            'forest' => ['status' => 'known', 'value' => 0],
                            'types' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'Apprentice'],
                                    ['language_code' => 'en', 'text' => 'Mage'],
                                ],
                            ],
                            'hand_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '1']],
                            ],
                            'reserve_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '1']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Character']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'support',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => '{D} : The next Spell you play this turn costs {1} less. (Discard me from Reserve to do this.)',
                                            ],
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
            'altered-alt-core-b-yz-05-c-en' => [
                'number' => 'BTG-154-C-EN',
                'namespace' => 'BTG',
                'name' => 'Moonlight Jellyfish',
                'card' => 'altered-alt-core-b-yz-05-c',
                'rarity' => 'Common',
                'artist' => 'HuoMiao Studio',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'altered',
                    'identifier' => 'ALT_CORE_B_YZ_05_C',
                    'language_code' => 'en',
                    'release' => 'CORE',
                    'finish' => 'regular',
                ],
                'images' => ['front' => 'altered-alt-core-b-yz-05-c-en-front'],
                'sources' => [
                    [
                        'url' => 'https://www.altered.gg/cards/CORE/en-us/ALT_CORE_B_YZ_05_C.jpg',
                        'organization' => 'Equinox / Altered Archive',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_snapshot'],
                    ],
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/YZ/05/ALT_CORE_B_YZ_05_C.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'localized_card_data'],
                    ],
                ],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Moonlight Jellyfish']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'en',
                                        'text' => 'Theoretically, transdifferentiation can go on indefinitely, effectively rendering the jellyfish biologically immortal... and squishy.',
                                    ],
                                ],
                            ],
                            'water' => ['status' => 'known', 'value' => 1],
                            'mountain' => ['status' => 'known', 'value' => 0],
                            'faction' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Yzmir']]],
                            'forest' => ['status' => 'known', 'value' => 1],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Spirit']]],
                            'hand_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '1']],
                            ],
                            'reserve_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '1']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Character']]],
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
                                                'text' => 'When I\'m sacrificed, if I was not Fleeting — Put me in Reserve.',
                                            ],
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
            'altered-alt-core-b-yz-06-c-en' => [
                'number' => 'BTG-159-C-EN',
                'namespace' => 'BTG',
                'name' => 'Tooth Fairy',
                'card' => 'altered-alt-core-b-yz-06-c',
                'rarity' => 'Common',
                'artist' => 'Anh Tung',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'altered',
                    'identifier' => 'ALT_CORE_B_YZ_06_C',
                    'language_code' => 'en',
                    'release' => 'CORE',
                    'finish' => 'regular',
                ],
                'images' => ['front' => 'altered-alt-core-b-yz-06-c-en-front'],
                'sources' => [
                    [
                        'url' => 'https://www.altered.gg/cards/CORE/en-us/ALT_CORE_B_YZ_06_C.jpg',
                        'organization' => 'Equinox / Altered Archive',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_snapshot'],
                    ],
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/YZ/06/ALT_CORE_B_YZ_06_C.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'localized_card_data'],
                    ],
                ],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Tooth Fairy']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => '"Show me those pearly whites."']],
                            ],
                            'water' => ['status' => 'known', 'value' => 1],
                            'mountain' => ['status' => 'known', 'value' => 1],
                            'faction' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Yzmir']]],
                            'forest' => ['status' => 'known', 'value' => 1],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Fairy']]],
                            'hand_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '2']],
                            ],
                            'reserve_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '2']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Character']]],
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
                                                'text' => '{H} Sabotage. (Discard up to one target card from a Reserve.)',
                                            ],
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
            'altered-alt-core-b-yz-07-c-en' => [
                'number' => 'BTG-156-C-EN',
                'namespace' => 'BTG',
                'name' => 'Kadigiran Mage-Dancer',
                'card' => 'altered-alt-core-b-yz-07-c',
                'rarity' => 'Common',
                'artist' => 'Nestor Papatriantafyllou',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'altered',
                    'identifier' => 'ALT_CORE_B_YZ_07_C',
                    'language_code' => 'en',
                    'release' => 'CORE',
                    'finish' => 'regular',
                ],
                'images' => ['front' => 'altered-alt-core-b-yz-07-c-en-front'],
                'sources' => [
                    [
                        'url' => 'https://www.altered.gg/cards/CORE/en-us/ALT_CORE_B_YZ_07_C.jpg',
                        'organization' => 'Equinox / Altered Archive',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_snapshot'],
                    ],
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/YZ/07/ALT_CORE_B_YZ_07_C.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'localized_card_data'],
                    ],
                ],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Kadigiran Mage-Dancer']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'en',
                                        'text' => '"Don\'t just wait for magic to happen. Go out and make your own!"',
                                    ],
                                ],
                            ],
                            'water' => ['status' => 'known', 'value' => 1],
                            'mountain' => ['status' => 'known', 'value' => 1],
                            'faction' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Yzmir']]],
                            'forest' => ['status' => 'known', 'value' => 1],
                            'types' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'Mage'],
                                    ['language_code' => 'en', 'text' => 'Soldier'],
                                ],
                            ],
                            'hand_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '2']],
                            ],
                            'reserve_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '1']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Character']]],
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
                                                'text' => 'When you play a Spell — I gain 1 boost. (A boost is a +1/+1/+1 counter. Remove it when it leaves the Expedition zone.)',
                                            ],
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
            'altered-alt-core-b-yz-08-c-en' => [
                'number' => 'BTG-157-C-EN',
                'namespace' => 'BTG',
                'name' => 'Yzmir Stargazer',
                'card' => 'altered-alt-core-b-yz-08-c',
                'rarity' => 'Common',
                'artist' => 'HuoMiao Studio',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'altered',
                    'identifier' => 'ALT_CORE_B_YZ_08_C',
                    'language_code' => 'en',
                    'release' => 'CORE',
                    'finish' => 'regular',
                ],
                'images' => ['front' => 'altered-alt-core-b-yz-08-c-en-front'],
                'sources' => [
                    [
                        'url' => 'https://www.altered.gg/cards/CORE/en-us/ALT_CORE_B_YZ_08_C.jpg',
                        'organization' => 'Equinox / Altered Archive',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_snapshot'],
                    ],
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/YZ/08/ALT_CORE_B_YZ_08_C.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'localized_card_data'],
                    ],
                ],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Yzmir Stargazer']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'en',
                                        'text' => 'She won\'t read the future in the stars, she\'ll change it herself.',
                                    ],
                                ],
                            ],
                            'water' => ['status' => 'known', 'value' => 1],
                            'mountain' => ['status' => 'known', 'value' => 2],
                            'faction' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Yzmir']]],
                            'forest' => ['status' => 'known', 'value' => 1],
                            'types' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'Mage'],
                                    ['language_code' => 'en', 'text' => 'Scholar'],
                                ],
                            ],
                            'hand_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '2']],
                            ],
                            'reserve_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '1']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Character']]],
                        ],
                        'blocks' => ['status' => 'absent'],
                    ],
                ],
            ],
            'altered-alt-core-b-yz-09-c-en' => [
                'number' => 'BTG-158-C-EN',
                'namespace' => 'BTG',
                'name' => 'Lady of the Lake',
                'card' => 'altered-alt-core-b-yz-09-c',
                'rarity' => 'Common',
                'artist' => 'Nestor Papatriantafyllou',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'altered',
                    'identifier' => 'ALT_CORE_B_YZ_09_C',
                    'language_code' => 'en',
                    'release' => 'CORE',
                    'finish' => 'regular',
                ],
                'images' => ['front' => 'altered-alt-core-b-yz-09-c-en-front'],
                'sources' => [
                    [
                        'url' => 'https://www.altered.gg/cards/CORE/en-us/ALT_CORE_B_YZ_09_C.jpg',
                        'organization' => 'Equinox / Altered Archive',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_snapshot'],
                    ],
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/YZ/09/ALT_CORE_B_YZ_09_C.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'localized_card_data'],
                    ],
                ],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Lady of the Lake']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'en',
                                        'text' => '"One day, I will show you the wonders of Avalon and the true might of the Fae realms."',
                                    ],
                                ],
                            ],
                            'water' => ['status' => 'known', 'value' => 3],
                            'mountain' => ['status' => 'known', 'value' => 1],
                            'faction' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Yzmir']]],
                            'forest' => ['status' => 'known', 'value' => 1],
                            'types' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'Fairy'],
                                    ['language_code' => 'en', 'text' => 'Spirit'],
                                ],
                            ],
                            'hand_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '2']],
                            ],
                            'reserve_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '2']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Character']]],
                        ],
                        'blocks' => ['status' => 'absent'],
                    ],
                ],
            ],
            'altered-alt-core-b-yz-10-c-en' => [
                'number' => 'BTG-163-C-EN',
                'namespace' => 'BTG',
                'name' => 'Baku',
                'card' => 'altered-alt-core-b-yz-10-c',
                'rarity' => 'Common',
                'artist' => 'Zero Wen',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'altered',
                    'identifier' => 'ALT_CORE_B_YZ_10_C',
                    'language_code' => 'en',
                    'release' => 'CORE',
                    'finish' => 'regular',
                ],
                'images' => ['front' => 'altered-alt-core-b-yz-10-c-en-front'],
                'sources' => [
                    [
                        'url' => 'https://www.altered.gg/cards/CORE/en-us/ALT_CORE_B_YZ_10_C.jpg',
                        'organization' => 'Equinox / Altered Archive',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_snapshot'],
                    ],
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/YZ/10/ALT_CORE_B_YZ_10_C.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'localized_card_data'],
                    ],
                ],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Baku']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'en',
                                        'text' => '"I’ve seen it myself! ‘Baku! Baku!’, it says, eating up ghosts as though they were candies."',
                                    ],
                                ],
                            ],
                            'water' => ['status' => 'known', 'value' => 2],
                            'mountain' => ['status' => 'known', 'value' => 2],
                            'faction' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Yzmir']]],
                            'forest' => ['status' => 'known', 'value' => 2],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Spirit']]],
                            'hand_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '4']],
                            ],
                            'reserve_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '2']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Character']]],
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
                                            ['language_code' => 'en', 'text' => '{H} Target opponent discards a card from their hand.'],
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
            'altered-alt-core-b-yz-11-c-en' => [
                'number' => 'BTG-161-C-EN',
                'namespace' => 'BTG',
                'name' => 'Baba Yaga',
                'card' => 'altered-alt-core-b-yz-11-c',
                'rarity' => 'Common',
                'artist' => 'Atanas Lozanski',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'altered',
                    'identifier' => 'ALT_CORE_B_YZ_11_C',
                    'language_code' => 'en',
                    'release' => 'CORE',
                    'finish' => 'regular',
                ],
                'images' => ['front' => 'altered-alt-core-b-yz-11-c-en-front'],
                'sources' => [
                    [
                        'url' => 'https://www.altered.gg/cards/CORE/en-us/ALT_CORE_B_YZ_11_C.jpg',
                        'organization' => 'Equinox / Altered Archive',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_snapshot'],
                    ],
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/YZ/11/ALT_CORE_B_YZ_11_C.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'localized_card_data'],
                    ],
                ],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Baba Yaga']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => 'Help or harm? Only the card will tell.']],
                            ],
                            'water' => ['status' => 'known', 'value' => 2],
                            'mountain' => ['status' => 'known', 'value' => 1],
                            'faction' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Yzmir']]],
                            'forest' => ['status' => 'known', 'value' => 2],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Mage']]],
                            'hand_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '3']],
                            ],
                            'reserve_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '2']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Character']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'effect',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'en', 'text' => '{H} Pesca una carta.']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'altered-alt-core-b-yz-12-c-en' => [
                'number' => 'BTG-160-C-EN',
                'namespace' => 'BTG',
                'name' => 'Kadigiran Alchemist',
                'card' => 'altered-alt-core-b-yz-12-c',
                'rarity' => 'Common',
                'artist' => 'Edward Cheekokseang',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'altered',
                    'identifier' => 'ALT_CORE_B_YZ_12_C',
                    'language_code' => 'en',
                    'release' => 'CORE',
                    'finish' => 'regular',
                ],
                'images' => ['front' => 'altered-alt-core-b-yz-12-c-en-front'],
                'sources' => [
                    [
                        'url' => 'https://www.altered.gg/cards/CORE/en-us/ALT_CORE_B_YZ_12_C.jpg',
                        'organization' => 'Equinox / Altered Archive',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_snapshot'],
                    ],
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/YZ/12/ALT_CORE_B_YZ_12_C.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'localized_card_data'],
                    ],
                ],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Kadigiran Alchemist']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'en',
                                        'text' => 'Alchemy is not just a matter of turning lead to gold. It\'s about purifying yourself of imperfections to become your true self.',
                                    ],
                                ],
                            ],
                            'water' => ['status' => 'known', 'value' => 1],
                            'mountain' => ['status' => 'known', 'value' => 1],
                            'faction' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Yzmir']]],
                            'forest' => ['status' => 'known', 'value' => 1],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Scholar']]],
                            'hand_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '3']],
                            ],
                            'reserve_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '1']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Character']]],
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
                                                'text' => '{H} I gain 2 boosts. (A boost is a +1/+1/+1 counter. Remove it when it leaves the Expedition zone.)',
                                            ],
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
            'altered-alt-core-b-yz-13-c-en' => [
                'number' => 'BTG-162-C-EN',
                'namespace' => 'BTG',
                'name' => 'Alice',
                'card' => 'altered-alt-core-b-yz-13-c',
                'rarity' => 'Common',
                'artist' => 'Taras Susak',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'altered',
                    'identifier' => 'ALT_CORE_B_YZ_13_C',
                    'language_code' => 'en',
                    'release' => 'CORE',
                    'finish' => 'regular',
                ],
                'images' => ['front' => 'altered-alt-core-b-yz-13-c-en-front'],
                'sources' => [
                    [
                        'url' => 'https://www.altered.gg/cards/CORE/en-us/ALT_CORE_B_YZ_13_C.jpg',
                        'organization' => 'Equinox / Altered Archive',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_snapshot'],
                    ],
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/YZ/13/ALT_CORE_B_YZ_13_C.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'localized_card_data'],
                    ],
                ],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Alice']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => '"One good turn deserves another."']],
                            ],
                            'water' => ['status' => 'known', 'value' => 4],
                            'mountain' => ['status' => 'known', 'value' => 2],
                            'faction' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Yzmir']]],
                            'forest' => ['status' => 'known', 'value' => 2],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Citizen']]],
                            'hand_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '3']],
                            ],
                            'reserve_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '3']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Character']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'support',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => '{D} : After You. (Discard me from Reserve to end your turn as if you had played a card.)',
                                            ],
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
            'altered-alt-core-b-yz-14-c-en' => [
                'number' => 'BTG-164-C-EN',
                'namespace' => 'BTG',
                'name' => 'Flamel',
                'card' => 'altered-alt-core-b-yz-14-c',
                'rarity' => 'Common',
                'artist' => 'Nestor Papatriantafyllou',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'altered',
                    'identifier' => 'ALT_CORE_B_YZ_14_C',
                    'language_code' => 'en',
                    'release' => 'CORE',
                    'finish' => 'regular',
                ],
                'images' => ['front' => 'altered-alt-core-b-yz-14-c-en-front'],
                'sources' => [
                    [
                        'url' => 'https://www.altered.gg/cards/CORE/en-us/ALT_CORE_B_YZ_14_C.jpg',
                        'organization' => 'Equinox / Altered Archive',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_snapshot'],
                    ],
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/YZ/14/ALT_CORE_B_YZ_14_C.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'localized_card_data'],
                    ],
                ],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Flamel']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'en',
                                        'text' => 'Rubedo is the final stage of alchemy, where one\'s substance is reborn like a phoenix before returning to the world.',
                                    ],
                                ],
                            ],
                            'water' => ['status' => 'known', 'value' => 3],
                            'mountain' => ['status' => 'known', 'value' => 3],
                            'faction' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Yzmir']]],
                            'forest' => ['status' => 'known', 'value' => 4],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Scholar']]],
                            'hand_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '4']],
                            ],
                            'reserve_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '3']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Character']]],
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
                                                'text' => '{H} You may return a Spell from your Reserve to your hand.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'support',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => '{D} : The next Spell you play this turn costs {1} less. (Discard me from Reserve to do this.)',
                                            ],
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
            'altered-alt-core-b-yz-15-c-en' => [
                'number' => 'BTG-165-C-EN',
                'namespace' => 'BTG',
                'name' => 'Kuwat, the Dissenter',
                'card' => 'altered-alt-core-b-yz-15-c',
                'rarity' => 'Common',
                'artist' => 'Ba Vo',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'altered',
                    'identifier' => 'ALT_CORE_B_YZ_15_C',
                    'language_code' => 'en',
                    'release' => 'CORE',
                    'finish' => 'regular',
                ],
                'images' => ['front' => 'altered-alt-core-b-yz-15-c-en-front'],
                'sources' => [
                    [
                        'url' => 'https://www.altered.gg/cards/CORE/en-us/ALT_CORE_B_YZ_15_C.jpg',
                        'organization' => 'Equinox / Altered Archive',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_snapshot'],
                    ],
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/YZ/15/ALT_CORE_B_YZ_15_C.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'localized_card_data'],
                    ],
                ],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Kuwat, the Dissenter']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'en',
                                        'text' => '"There are gates one should not open, there are seals one should not breach. And yet I will."',
                                    ],
                                ],
                            ],
                            'water' => ['status' => 'known', 'value' => 5],
                            'mountain' => ['status' => 'known', 'value' => 5],
                            'faction' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Yzmir']]],
                            'forest' => ['status' => 'known', 'value' => 5],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Mage']]],
                            'hand_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '4']],
                            ],
                            'reserve_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '4']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Character']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'effect',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'en', 'text' => '{J} Sacrifice a Character in my Expedition.']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'altered-alt-core-b-yz-16-c-en' => [
                'number' => 'BTG-166-C-EN',
                'namespace' => 'BTG',
                'name' => 'Dorothy Gale',
                'card' => 'altered-alt-core-b-yz-16-c',
                'rarity' => 'Common',
                'artist' => 'Taras Susak',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'altered',
                    'identifier' => 'ALT_CORE_B_YZ_16_C',
                    'language_code' => 'en',
                    'release' => 'CORE',
                    'finish' => 'regular',
                ],
                'images' => ['front' => 'altered-alt-core-b-yz-16-c-en-front'],
                'sources' => [
                    [
                        'url' => 'https://www.altered.gg/cards/CORE/en-us/ALT_CORE_B_YZ_16_C.jpg',
                        'organization' => 'Equinox / Altered Archive',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_snapshot'],
                    ],
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/YZ/16/ALT_CORE_B_YZ_16_C.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'localized_card_data'],
                    ],
                ],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Dorothy Gale']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => '"I’ve a feeling we’re not in Kansas anymore."']],
                            ],
                            'water' => ['status' => 'known', 'value' => 2],
                            'mountain' => ['status' => 'known', 'value' => 2],
                            'faction' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Yzmir']]],
                            'forest' => ['status' => 'known', 'value' => 3],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Citizen']]],
                            'hand_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '5']],
                            ],
                            'reserve_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '3']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Character']]],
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
                                            ['language_code' => 'en', 'text' => '{H} You may send target Character to Reserve.'],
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
            'altered-alt-core-b-yz-17-c-en' => [
                'number' => 'BTG-168-C-EN',
                'namespace' => 'BTG',
                'name' => 'The Kraken',
                'card' => 'altered-alt-core-b-yz-17-c',
                'rarity' => 'Common',
                'artist' => 'Fahmi Fauzi',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'altered',
                    'identifier' => 'ALT_CORE_B_YZ_17_C',
                    'language_code' => 'en',
                    'release' => 'CORE',
                    'finish' => 'regular',
                ],
                'images' => ['front' => 'altered-alt-core-b-yz-17-c-en-front'],
                'sources' => [
                    [
                        'url' => 'https://www.altered.gg/cards/CORE/en-us/ALT_CORE_B_YZ_17_C.jpg',
                        'organization' => 'Equinox / Altered Archive',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_snapshot'],
                    ],
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/YZ/17/ALT_CORE_B_YZ_17_C.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'localized_card_data'],
                    ],
                ],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'The Kraken']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'water' => ['status' => 'known', 'value' => 8],
                            'mountain' => ['status' => 'known', 'value' => 0],
                            'faction' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Yzmir']]],
                            'forest' => ['status' => 'known', 'value' => 0],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Leviathan']]],
                            'hand_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '7']],
                            ],
                            'reserve_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '7']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Character']]],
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
                                                'text' => 'Gigantic. (I am considered present in each of your Expeditions.)  {J} Sacrifice two Characters.  All regions are {O} and lose their other terrains.',
                                            ],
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
            'altered-alt-core-b-yz-18-c-en' => [
                'number' => 'BTG-167-C-EN',
                'namespace' => 'BTG',
                'name' => 'Sakarabru',
                'card' => 'altered-alt-core-b-yz-18-c',
                'rarity' => 'Common',
                'artist' => 'Gael Giudicelli',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'altered',
                    'identifier' => 'ALT_CORE_B_YZ_18_C',
                    'language_code' => 'en',
                    'release' => 'CORE',
                    'finish' => 'regular',
                ],
                'images' => ['front' => 'altered-alt-core-b-yz-18-c-en-front'],
                'sources' => [
                    [
                        'url' => 'https://www.altered.gg/cards/CORE/en-us/ALT_CORE_B_YZ_18_C.jpg',
                        'organization' => 'Equinox / Altered Archive',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_snapshot'],
                    ],
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/YZ/18/ALT_CORE_B_YZ_18_C.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'localized_card_data'],
                    ],
                ],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Sakarabru']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'en',
                                        'text' => 'When such a terrifying being appears in your path, taking a step back is only natural.',
                                    ],
                                ],
                            ],
                            'water' => ['status' => 'known', 'value' => 4],
                            'mountain' => ['status' => 'known', 'value' => 4],
                            'faction' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Yzmir']]],
                            'forest' => ['status' => 'known', 'value' => 4],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Deity']]],
                            'hand_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '7']],
                            ],
                            'reserve_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '4']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Character']]],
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
                                                'text' => '{H} Your opponent\'s Expedition facing me moves backwards one region.',
                                            ],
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
            'altered-alt-core-b-yz-19-c-en' => [
                'number' => 'BTG-169-C-EN',
                'namespace' => 'BTG',
                'name' => 'Magical Training',
                'card' => 'altered-alt-core-b-yz-19-c',
                'rarity' => 'Common',
                'artist' => 'Zero Wen',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'altered',
                    'identifier' => 'ALT_CORE_B_YZ_19_C',
                    'language_code' => 'en',
                    'release' => 'CORE',
                    'finish' => 'regular',
                ],
                'images' => ['front' => 'altered-alt-core-b-yz-19-c-en-front'],
                'sources' => [
                    [
                        'url' => 'https://www.altered.gg/cards/CORE/en-us/ALT_CORE_B_YZ_19_C.jpg',
                        'organization' => 'Equinox / Altered Archive',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_snapshot'],
                    ],
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/YZ/19/ALT_CORE_B_YZ_19_C.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'localized_card_data'],
                    ],
                ],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Magical Training']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'en',
                                        'text' => 'Without practice, the gift of Alteration will come to nothing.',
                                    ],
                                ],
                            ],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Conjuration']]],
                            'reserve_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '3']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Spell']]],
                            'hand_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '1']],
                            ],
                            'faction' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Yzmir']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'effect',
                                    'title' => ['status' => 'absent'],
                                    'text' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Draw a card.']]],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'altered-alt-core-b-yz-20-c-en' => [
                'number' => 'BTG-170-C-EN',
                'namespace' => 'BTG',
                'name' => 'Gift of Self',
                'card' => 'altered-alt-core-b-yz-20-c',
                'rarity' => 'Common',
                'artist' => 'Fahmi Fauzi',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'altered',
                    'identifier' => 'ALT_CORE_B_YZ_20_C',
                    'language_code' => 'en',
                    'release' => 'CORE',
                    'finish' => 'regular',
                ],
                'images' => ['front' => 'altered-alt-core-b-yz-20-c-en-front'],
                'sources' => [
                    [
                        'url' => 'https://www.altered.gg/cards/CORE/en-us/ALT_CORE_B_YZ_20_C.jpg',
                        'organization' => 'Equinox / Altered Archive',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_snapshot'],
                    ],
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/YZ/20/ALT_CORE_B_YZ_20_C.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'localized_card_data'],
                    ],
                ],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Gift of Self']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'en',
                                        'text' => 'Her being begins to disintegrate as she breaks all the Mana bridges linking the idea of who she is to physical matter.',
                                    ],
                                ],
                            ],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Conjuration']]],
                            'reserve_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '2']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Spell']]],
                            'hand_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '2']],
                            ],
                            'faction' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Yzmir']]],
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
                                                'text' => 'Fleeting. (Send me to Discard instead of Reserve after my effect resolves.)  Sacrifice a Character. If you do, draw two cards.',
                                            ],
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
            'altered-alt-core-b-yz-21-c-en' => [
                'number' => 'BTG-172-C-EN',
                'namespace' => 'BTG',
                'name' => 'Off You Go!',
                'card' => 'altered-alt-core-b-yz-21-c',
                'rarity' => 'Common',
                'artist' => 'HuoMiao Studio',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'altered',
                    'identifier' => 'ALT_CORE_B_YZ_21_C',
                    'language_code' => 'en',
                    'release' => 'CORE',
                    'finish' => 'regular',
                ],
                'images' => ['front' => 'altered-alt-core-b-yz-21-c-en-front'],
                'sources' => [
                    [
                        'url' => 'https://www.altered.gg/cards/CORE/en-us/ALT_CORE_B_YZ_21_C.jpg',
                        'organization' => 'Equinox / Altered Archive',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_snapshot'],
                    ],
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/YZ/21/ALT_CORE_B_YZ_21_C.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'localized_card_data'],
                    ],
                ],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Off You Go!']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => 'Time to kiss Kansas goodbye.']],
                            ],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Disruption']]],
                            'reserve_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '4']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Spell']]],
                            'hand_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '2']],
                            ],
                            'faction' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Yzmir']]],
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
                                                'text' => 'Send to Reserve target Character with Hand Cost {3} or less.',
                                            ],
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
            'altered-alt-core-b-yz-22-c-en' => [
                'number' => 'BTG-171-C-EN',
                'namespace' => 'BTG',
                'name' => 'Spy Craft',
                'card' => 'altered-alt-core-b-yz-22-c',
                'rarity' => 'Common',
                'artist' => 'Nestor Papatriantafyllou',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'altered',
                    'identifier' => 'ALT_CORE_B_YZ_22_C',
                    'language_code' => 'en',
                    'release' => 'CORE',
                    'finish' => 'regular',
                ],
                'images' => ['front' => 'altered-alt-core-b-yz-22-c-en-front'],
                'sources' => [
                    [
                        'url' => 'https://www.altered.gg/cards/CORE/en-us/ALT_CORE_B_YZ_22_C.jpg',
                        'organization' => 'Equinox / Altered Archive',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_snapshot'],
                    ],
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/YZ/22/ALT_CORE_B_YZ_22_C.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'localized_card_data'],
                    ],
                ],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Spy Craft']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => 'This message will self-destruct in five seconds.']],
                            ],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Disruption']]],
                            'reserve_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '2']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Spell']]],
                            'hand_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '2']],
                            ],
                            'faction' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Yzmir']]],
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
                                                'text' => 'Fleeting. (Send me to Discard instead of Reserve after my effect resolves.)  Sabotage, then Resupply. (Discard up to one target card from a Reserve. Put the top card of your deck in Reserve.)',
                                            ],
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
            'altered-alt-core-b-ax-04-c-en' => [
                'number' => 'BTG-010-C-EN',
                'namespace' => 'BTG',
                'name' => 'Kelon Elemental',
                'card' => 'altered-alt-core-b-ax-04-c',
                'rarity' => 'Common',
                'artist' => 'Zero Wen',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'altered',
                    'identifier' => 'ALT_CORE_B_AX_04_C',
                    'language_code' => 'en',
                    'release' => 'CORE',
                    'finish' => 'regular',
                ],
                'images' => ['front' => 'altered-alt-core-b-ax-04-c-en-front'],
                'sources' => [
                    [
                        'url' => 'https://www.altered.gg/cards/CORE/en-us/ALT_CORE_B_AX_04_C.jpg',
                        'organization' => 'Equinox / Altered Archive',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_snapshot'],
                    ],
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/AX/04/ALT_CORE_B_AX_04_C.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'localized_card_data'],
                    ],
                ],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Kelon Elemental']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'en',
                                        'text' => 'In true Axiom fashion, Kelon Elementals like to put everything to the taste.',
                                    ],
                                ],
                            ],
                            'water' => ['status' => 'known', 'value' => 3],
                            'mountain' => ['status' => 'known', 'value' => 3],
                            'faction' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Axiom']]],
                            'forest' => ['status' => 'known', 'value' => 1],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Elemental']]],
                            'hand_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '2']],
                            ],
                            'reserve_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '2']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Character']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'effect',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'en', 'text' => '{H} Put a card from your hand in Reserve.']],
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
        'parent' => ['altered', 'international', 'beyond-the-gates', 'de'],
        'definitions' => [
            'altered-alt-core-b-yz-04-c' => $sharedDefinitions['altered-alt-core-b-yz-04-c'],
            'altered-alt-core-b-yz-05-c' => $sharedDefinitions['altered-alt-core-b-yz-05-c'],
            'altered-alt-core-b-yz-06-c' => $sharedDefinitions['altered-alt-core-b-yz-06-c'],
            'altered-alt-core-b-yz-07-c' => $sharedDefinitions['altered-alt-core-b-yz-07-c'],
        ],
        'printings' => [
            'altered-alt-core-b-yz-04-c-de' => [
                'number' => 'BTG-155-C-DE',
                'namespace' => 'BTG',
                'name' => 'Eifriger Schüler',
                'card' => 'altered-alt-core-b-yz-04-c',
                'rarity' => 'Common',
                'artist' => 'Zael',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'altered',
                    'identifier' => 'ALT_CORE_B_YZ_04_C',
                    'language_code' => 'de',
                    'release' => 'CORE',
                    'finish' => 'regular',
                ],
                'images' => ['front' => 'altered-alt-core-b-yz-04-c-de-front'],
                'sources' => [
                    [
                        'url' => 'https://cdn.alteredcore.org/cards/de/CORE/ALT_CORE_B_YZ_04_C.webp',
                        'organization' => 'Altered Re:Union / Altered Core',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'de', 'field' => 'printed_snapshot'],
                    ],
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/YZ/04/ALT_CORE_B_YZ_04_C.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'de', 'field' => 'localized_card_data'],
                    ],
                ],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'de', 'text' => 'Eifriger Schüler']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'de', 'text' => 'So weit zurück, und noch so viel zu lernen!']],
                            ],
                            'water' => ['status' => 'known', 'value' => 1],
                            'mountain' => ['status' => 'known', 'value' => 1],
                            'faction' => ['status' => 'known', 'value' => [['language_code' => 'de', 'text' => 'Yzmir']]],
                            'forest' => ['status' => 'known', 'value' => 0],
                            'types' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'de', 'text' => 'Lehrling'],
                                    ['language_code' => 'de', 'text' => 'Magier'],
                                ],
                            ],
                            'hand_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '1']],
                            ],
                            'reserve_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '1']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'de', 'text' => 'Charakter']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'support',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'de',
                                                'text' => '{D} : Der nächste Zauber, den du in dieser Runde spielst, kostet {1} weniger. (Lege mich aus der Reserve ab, um diese Aktion auszuführen.)',
                                            ],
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
            'altered-alt-core-b-yz-05-c-de' => [
                'number' => 'BTG-154-C-DE',
                'namespace' => 'BTG',
                'name' => 'Mondlicht-Qualle',
                'card' => 'altered-alt-core-b-yz-05-c',
                'rarity' => 'Common',
                'artist' => 'HuoMiao Studio',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'altered',
                    'identifier' => 'ALT_CORE_B_YZ_05_C',
                    'language_code' => 'de',
                    'release' => 'CORE',
                    'finish' => 'regular',
                ],
                'images' => ['front' => 'altered-alt-core-b-yz-05-c-de-front'],
                'sources' => [
                    [
                        'url' => 'https://cdn.alteredcore.org/cards/de/CORE/ALT_CORE_B_YZ_05_C.webp',
                        'organization' => 'Altered Re:Union / Altered Core',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'de', 'field' => 'printed_snapshot'],
                    ],
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/YZ/05/ALT_CORE_B_YZ_05_C.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'de', 'field' => 'localized_card_data'],
                    ],
                ],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'de', 'text' => 'Mondlicht-Qualle']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'de',
                                        'text' => 'Theoretisch kann die Transdifferenzierung unbegrenzt fortgesetzt werden, sodass die Qualle biologisch unsterblich wird ... und matschig.',
                                    ],
                                ],
                            ],
                            'water' => ['status' => 'known', 'value' => 1],
                            'mountain' => ['status' => 'known', 'value' => 0],
                            'faction' => ['status' => 'known', 'value' => [['language_code' => 'de', 'text' => 'Yzmir']]],
                            'forest' => ['status' => 'known', 'value' => 1],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'de', 'text' => 'Geist']]],
                            'hand_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '1']],
                            ],
                            'reserve_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '1']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'de', 'text' => 'Charakter']]],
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
                                                'language_code' => 'de',
                                                'text' => 'Wenn ich geopfert werde und falls ich dabei nicht Vergänglich war — Lege mich in die Reserve.',
                                            ],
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
            'altered-alt-core-b-yz-06-c-de' => [
                'number' => 'BTG-159-C-DE',
                'namespace' => 'BTG',
                'name' => 'Zahnfee',
                'card' => 'altered-alt-core-b-yz-06-c',
                'rarity' => 'Common',
                'artist' => 'Anh Tung',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'altered',
                    'identifier' => 'ALT_CORE_B_YZ_06_C',
                    'language_code' => 'de',
                    'release' => 'CORE',
                    'finish' => 'regular',
                ],
                'images' => ['front' => 'altered-alt-core-b-yz-06-c-de-front'],
                'sources' => [
                    [
                        'url' => 'https://cdn.alteredcore.org/cards/de/CORE/ALT_CORE_B_YZ_06_C.webp',
                        'organization' => 'Altered Re:Union / Altered Core',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'de', 'field' => 'printed_snapshot'],
                    ],
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/YZ/06/ALT_CORE_B_YZ_06_C.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'de', 'field' => 'localized_card_data'],
                    ],
                ],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'de', 'text' => 'Zahnfee']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'de', 'text' => '„Zeig mir deine Beißerchen.“']],
                            ],
                            'water' => ['status' => 'known', 'value' => 1],
                            'mountain' => ['status' => 'known', 'value' => 1],
                            'faction' => ['status' => 'known', 'value' => [['language_code' => 'de', 'text' => 'Yzmir']]],
                            'forest' => ['status' => 'known', 'value' => 1],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'de', 'text' => 'Fee']]],
                            'hand_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '2']],
                            ],
                            'reserve_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '2']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'de', 'text' => 'Charakter']]],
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
                                                'language_code' => 'de',
                                                'text' => '{H} Sabotage. (Lege bis zu eine Karte deiner Wahl aus einer Reserve ab.)',
                                            ],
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
            'altered-alt-core-b-yz-07-c-de' => [
                'number' => 'BTG-156-C-DE',
                'namespace' => 'BTG',
                'name' => 'Kadigir-Zaubertänzer',
                'card' => 'altered-alt-core-b-yz-07-c',
                'rarity' => 'Common',
                'artist' => 'Nestor Papatriantafyllou',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'altered',
                    'identifier' => 'ALT_CORE_B_YZ_07_C',
                    'language_code' => 'de',
                    'release' => 'CORE',
                    'finish' => 'regular',
                ],
                'images' => ['front' => 'altered-alt-core-b-yz-07-c-de-front'],
                'sources' => [
                    [
                        'url' => 'https://cdn.alteredcore.org/cards/de/CORE/ALT_CORE_B_YZ_07_C.webp',
                        'organization' => 'Altered Re:Union / Altered Core',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'de', 'field' => 'printed_snapshot'],
                    ],
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/YZ/07/ALT_CORE_B_YZ_07_C.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'de', 'field' => 'localized_card_data'],
                    ],
                ],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'de', 'text' => 'Kadigir-Zaubertänzer']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'water' => ['status' => 'known', 'value' => 1],
                            'mountain' => ['status' => 'known', 'value' => 1],
                            'faction' => ['status' => 'known', 'value' => [['language_code' => 'de', 'text' => 'Yzmir']]],
                            'forest' => ['status' => 'known', 'value' => 1],
                            'types' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'de', 'text' => 'Magier'],
                                    ['language_code' => 'de', 'text' => 'Soldat'],
                                ],
                            ],
                            'hand_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '2']],
                            ],
                            'reserve_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '1']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'de', 'text' => 'Charakter']]],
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
                                                'language_code' => 'de',
                                                'text' => 'Wenn du einen Zauber spielst — Ich erhalte 1 Verstärkung. (Eine Verstärkung ist ein +1/+1/+1-Zähler. Entferne sie, wenn sie die Expeditionszone verlässt.)',
                                            ],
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
        'parent' => ['altered', 'international', 'beyond-the-gates', 'es'],
        'definitions' => [
            'altered-alt-core-b-yz-08-c' => $sharedDefinitions['altered-alt-core-b-yz-08-c'],
            'altered-alt-core-b-yz-09-c' => $sharedDefinitions['altered-alt-core-b-yz-09-c'],
            'altered-alt-core-b-yz-10-c' => $sharedDefinitions['altered-alt-core-b-yz-10-c'],
        ],
        'printings' => [
            'altered-alt-core-b-yz-08-c-es' => [
                'number' => 'BTG-157-C-ES',
                'namespace' => 'BTG',
                'name' => 'Contemplaestrellas de Yzmir',
                'card' => 'altered-alt-core-b-yz-08-c',
                'rarity' => 'Common',
                'artist' => 'HuoMiao Studio',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'altered',
                    'identifier' => 'ALT_CORE_B_YZ_08_C',
                    'language_code' => 'es',
                    'release' => 'CORE',
                    'finish' => 'regular',
                ],
                'images' => ['front' => 'altered-alt-core-b-yz-08-c-es-front'],
                'sources' => [
                    [
                        'url' => 'https://cdn.alteredcore.org/cards/es/CORE/ALT_CORE_B_YZ_08_C.webp',
                        'organization' => 'Altered Re:Union / Altered Core',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'es', 'field' => 'printed_snapshot'],
                    ],
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/YZ/08/ALT_CORE_B_YZ_08_C.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'es', 'field' => 'localized_card_data'],
                    ],
                ],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'es', 'text' => 'Contemplaestrellas de Yzmir']],
                            ],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'es', 'text' => 'No lee el futuro en las estrellas: elige cuál será.']],
                            ],
                            'water' => ['status' => 'known', 'value' => 1],
                            'mountain' => ['status' => 'known', 'value' => 2],
                            'faction' => ['status' => 'known', 'value' => [['language_code' => 'es', 'text' => 'Yzmir']]],
                            'forest' => ['status' => 'known', 'value' => 1],
                            'types' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'es', 'text' => 'Mago'],
                                    ['language_code' => 'es', 'text' => 'Erudito'],
                                ],
                            ],
                            'hand_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '2']],
                            ],
                            'reserve_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '1']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'es', 'text' => 'Personaje']]],
                        ],
                        'blocks' => ['status' => 'absent'],
                    ],
                ],
            ],
            'altered-alt-core-b-yz-09-c-es' => [
                'number' => 'BTG-158-C-ES',
                'namespace' => 'BTG',
                'name' => 'La Dama del Lago',
                'card' => 'altered-alt-core-b-yz-09-c',
                'rarity' => 'Common',
                'artist' => 'Nestor Papatriantafyllou',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'altered',
                    'identifier' => 'ALT_CORE_B_YZ_09_C',
                    'language_code' => 'es',
                    'release' => 'CORE',
                    'finish' => 'regular',
                ],
                'images' => ['front' => 'altered-alt-core-b-yz-09-c-es-front'],
                'sources' => [
                    [
                        'url' => 'https://cdn.alteredcore.org/cards/es/CORE/ALT_CORE_B_YZ_09_C.webp',
                        'organization' => 'Altered Re:Union / Altered Core',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'es', 'field' => 'printed_snapshot'],
                    ],
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/YZ/09/ALT_CORE_B_YZ_09_C.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'es', 'field' => 'localized_card_data'],
                    ],
                ],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'es', 'text' => 'La Dama del Lago']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'es',
                                        'text' => '«Un día te mostraré las maravillas de Avalon y el verdadero poder de los reinos feéricos».',
                                    ],
                                ],
                            ],
                            'water' => ['status' => 'known', 'value' => 3],
                            'mountain' => ['status' => 'known', 'value' => 1],
                            'faction' => ['status' => 'known', 'value' => [['language_code' => 'es', 'text' => 'Yzmir']]],
                            'forest' => ['status' => 'known', 'value' => 1],
                            'types' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'es', 'text' => 'Hada'],
                                    ['language_code' => 'es', 'text' => 'Espíritu'],
                                ],
                            ],
                            'hand_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '2']],
                            ],
                            'reserve_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '2']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'es', 'text' => 'Personaje']]],
                        ],
                        'blocks' => ['status' => 'absent'],
                    ],
                ],
            ],
            'altered-alt-core-b-yz-10-c-es' => [
                'number' => 'BTG-163-C-ES',
                'namespace' => 'BTG',
                'name' => 'Baku',
                'card' => 'altered-alt-core-b-yz-10-c',
                'rarity' => 'Common',
                'artist' => 'Zero Wen',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'altered',
                    'identifier' => 'ALT_CORE_B_YZ_10_C',
                    'language_code' => 'es',
                    'release' => 'CORE',
                    'finish' => 'regular',
                ],
                'images' => ['front' => 'altered-alt-core-b-yz-10-c-es-front'],
                'sources' => [
                    [
                        'url' => 'https://cdn.alteredcore.org/cards/es/CORE/ALT_CORE_B_YZ_10_C.webp',
                        'organization' => 'Altered Re:Union / Altered Core',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'es', 'field' => 'printed_snapshot'],
                    ],
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/YZ/10/ALT_CORE_B_YZ_10_C.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'es', 'field' => 'localized_card_data'],
                    ],
                ],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'es', 'text' => 'Baku']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'es',
                                        'text' => '«¡En serio! Dice "baku, baku" y se traga los fantasmas como si fueran caramelos».',
                                    ],
                                ],
                            ],
                            'water' => ['status' => 'known', 'value' => 2],
                            'mountain' => ['status' => 'known', 'value' => 2],
                            'faction' => ['status' => 'known', 'value' => [['language_code' => 'es', 'text' => 'Yzmir']]],
                            'forest' => ['status' => 'known', 'value' => 2],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'es', 'text' => 'Espíritu']]],
                            'hand_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '4']],
                            ],
                            'reserve_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '2']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'es', 'text' => 'Personaje']]],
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
                                                'language_code' => 'es',
                                                'text' => '{H} Un oponente objetivo descarta una carta de su mano.',
                                            ],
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
        'parent' => ['altered', 'international', 'beyond-the-gates', 'it'],
        'definitions' => [
            'altered-alt-core-b-yz-11-c' => $sharedDefinitions['altered-alt-core-b-yz-11-c'],
            'altered-alt-core-b-yz-12-c' => $sharedDefinitions['altered-alt-core-b-yz-12-c'],
            'altered-alt-core-b-yz-13-c' => $sharedDefinitions['altered-alt-core-b-yz-13-c'],
        ],
        'printings' => [
            'altered-alt-core-b-yz-11-c-it' => [
                'number' => 'BTG-161-C-IT',
                'namespace' => 'BTG',
                'name' => 'Baba Yaga',
                'card' => 'altered-alt-core-b-yz-11-c',
                'rarity' => 'Common',
                'artist' => 'Atanas Lozanski',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'altered',
                    'identifier' => 'ALT_CORE_B_YZ_11_C',
                    'language_code' => 'it',
                    'release' => 'CORE',
                    'finish' => 'regular',
                ],
                'images' => ['front' => 'altered-alt-core-b-yz-11-c-it-front'],
                'sources' => [
                    [
                        'url' => 'https://cdn.alteredcore.org/cards/it/CORE/ALT_CORE_B_YZ_11_C.webp',
                        'organization' => 'Altered Re:Union / Altered Core',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'it', 'field' => 'printed_snapshot'],
                    ],
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/YZ/11/ALT_CORE_B_YZ_11_C.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'it', 'field' => 'localized_card_data'],
                    ],
                ],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'it', 'text' => 'Baba Yaga']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'it', 'text' => 'Aiuto o danno? Solo la carta potrà dirlo.']],
                            ],
                            'water' => ['status' => 'known', 'value' => 2],
                            'mountain' => ['status' => 'known', 'value' => 1],
                            'faction' => ['status' => 'known', 'value' => [['language_code' => 'it', 'text' => 'Yzmir']]],
                            'forest' => ['status' => 'known', 'value' => 2],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'it', 'text' => 'Mago']]],
                            'hand_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '3']],
                            ],
                            'reserve_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '2']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'it', 'text' => 'Personaggio']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'effect',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'it', 'text' => '{H} Pesca una carta.']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'altered-alt-core-b-yz-12-c-it' => [
                'number' => 'BTG-160-C-IT',
                'namespace' => 'BTG',
                'name' => 'Alchimista del Kadigir',
                'card' => 'altered-alt-core-b-yz-12-c',
                'rarity' => 'Common',
                'artist' => 'Edward Cheekokseang',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'altered',
                    'identifier' => 'ALT_CORE_B_YZ_12_C',
                    'language_code' => 'it',
                    'release' => 'CORE',
                    'finish' => 'regular',
                ],
                'images' => ['front' => 'altered-alt-core-b-yz-12-c-it-front'],
                'sources' => [
                    [
                        'url' => 'https://cdn.alteredcore.org/cards/it/CORE/ALT_CORE_B_YZ_12_C.webp',
                        'organization' => 'Altered Re:Union / Altered Core',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'it', 'field' => 'printed_snapshot'],
                    ],
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/YZ/12/ALT_CORE_B_YZ_12_C.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'it', 'field' => 'localized_card_data'],
                    ],
                ],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'it', 'text' => 'Alchimista del Kadigir']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'it',
                                        'text' => 'L\'alchimia non è soltanto trasformare il piombo in oro. È purificarsi dalle imperfezioni per trovare il tuo vero io.',
                                    ],
                                ],
                            ],
                            'water' => ['status' => 'known', 'value' => 1],
                            'mountain' => ['status' => 'known', 'value' => 1],
                            'faction' => ['status' => 'known', 'value' => [['language_code' => 'it', 'text' => 'Yzmir']]],
                            'forest' => ['status' => 'known', 'value' => 1],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'it', 'text' => 'Studioso']]],
                            'hand_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '3']],
                            ],
                            'reserve_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '1']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'it', 'text' => 'Personaggio']]],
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
                                                'language_code' => 'it',
                                                'text' => '{H} Ottengo 2 rinforzi. (Un rinforzo è un segnalino +1/+1/+1. Rimuovilo quando lascia l\'area delle spedizioni.)',
                                            ],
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
            'altered-alt-core-b-yz-13-c-it' => [
                'number' => 'BTG-162-C-IT',
                'namespace' => 'BTG',
                'name' => 'Alice',
                'card' => 'altered-alt-core-b-yz-13-c',
                'rarity' => 'Common',
                'artist' => 'Taras Susak',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'altered',
                    'identifier' => 'ALT_CORE_B_YZ_13_C',
                    'language_code' => 'it',
                    'release' => 'CORE',
                    'finish' => 'regular',
                ],
                'images' => ['front' => 'altered-alt-core-b-yz-13-c-it-front'],
                'sources' => [
                    [
                        'url' => 'https://cdn.alteredcore.org/cards/it/CORE/ALT_CORE_B_YZ_13_C.webp',
                        'organization' => 'Altered Re:Union / Altered Core',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'it', 'field' => 'printed_snapshot'],
                    ],
                    [
                        'url' => 'https://github.com/Altered-Community/databases/blob/main/CORE/YZ/13/ALT_CORE_B_YZ_13_C.json',
                        'organization' => 'Altered Community',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'it', 'field' => 'localized_card_data'],
                    ],
                ],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'it', 'text' => 'Alice']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'it',
                                        'text' => '"Se tu conoscessi il tempo come lo conosco io, non diresti che lo perdiamo."',
                                    ],
                                ],
                            ],
                            'water' => ['status' => 'known', 'value' => 4],
                            'mountain' => ['status' => 'known', 'value' => 2],
                            'faction' => ['status' => 'known', 'value' => [['language_code' => 'it', 'text' => 'Yzmir']]],
                            'forest' => ['status' => 'known', 'value' => 2],
                            'types' => ['status' => 'known', 'value' => [['language_code' => 'it', 'text' => 'Cittadino']]],
                            'hand_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '3']],
                            ],
                            'reserve_cost' => [
                                'status' => 'known',
                                'value' => [['kind' => 'resource', 'symbol' => 'Mana', 'quantity' => '3']],
                            ],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'it', 'text' => 'Personaggio']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'support',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'it',
                                                'text' => '{D}: Dopo di te. (Scartami dalla Riserva per terminare il tuo turno come se avessi giocato una carta.)',
                                            ],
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
