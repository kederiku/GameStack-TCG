<?php

// Définitions mécaniques réutilisées dans plusieurs éditions de ce jeu.
$sharedDefinitions = [
    'lorcana-1' => [
        'name' => 'Ariel',
        'subtitle' => 'On Human Legs',
        'fields' => [
            'category' => 'Character',
            'inks' => ['Amber'],
            'cost' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '4']],
            'inkable' => true,
            'classifications' => ['Storyborn', 'Hero', 'Princess'],
            'strength' => 3,
            'willpower' => 4,
            'lore' => 2,
        ],
        'reference_flavor_text' => '“...”',
        'abilities' => ['text-1' => ['kind' => 'ability', 'reference_text' => 'VOICELESS This character can\'t ⟳ to sing songs.']],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://lorcanajson.org/files/current/en/allCards.json.zip',
                'organization' => 'LorcanaJSON',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
            ],
        ],
    ],
    'lorcana-38' => [
        'name' => 'Dr. Facilier',
        'subtitle' => 'Charlatan',
        'fields' => [
            'category' => 'Character',
            'inks' => ['Amethyst'],
            'cost' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '2']],
            'inkable' => true,
            'classifications' => ['Storyborn', 'Villain', 'Sorcerer'],
            'strength' => 0,
            'willpower' => 4,
            'lore' => 1,
        ],
        'reference_flavor_text' => '“Enchantée. A tip of the hat from Dr. Facilier.”',
        'abilities' => [
            'text-1' => ['kind' => 'ability', 'reference_text' => "Challenger +2 (While challenging, this character\ngets +2 ¤.)"],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://lorcanajson.org/files/current/en/allCards.json.zip',
                'organization' => 'LorcanaJSON',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
            ],
        ],
    ],
    'lorcana-43' => [
        'name' => 'Flotsam',
        'subtitle' => 'Ursula\'s Spy',
        'fields' => [
            'category' => 'Character',
            'inks' => ['Amethyst'],
            'cost' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '5']],
            'inkable' => false,
            'classifications' => ['Storyborn', 'Ally'],
            'strength' => 3,
            'willpower' => 4,
            'lore' => 2,
        ],
        'reference_flavor_text' => '“We know someone who can help you...for a price.”',
        'abilities' => [
            'text-1' => ['kind' => 'ability', 'reference_text' => "Rush (This character can challenge the turn they're\nplayed.)"],
            'text-2' => ['kind' => 'ability', 'reference_text' => "DEXTEROUS LUNGE Your characters named\nJetsam gain Rush."],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://lorcanajson.org/files/current/en/allCards.json.zip',
                'organization' => 'LorcanaJSON',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
            ],
        ],
    ],
    'lorcana-70' => [
        'name' => 'Beast',
        'subtitle' => 'Wolfsbane',
        'fields' => [
            'category' => 'Character',
            'inks' => ['Emerald'],
            'cost' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '5']],
            'inkable' => false,
            'classifications' => ['Dreamborn', 'Hero', 'Prince'],
            'strength' => 4,
            'willpower' => 4,
            'lore' => 2,
        ],
        'reference_flavor_text' => '“I\'ll take on all of you if I have to!”',
        'abilities' => [
            'text-1' => ['kind' => 'ability', 'reference_text' => "Rush (This character can challenge the turn they're\nplayed.)"],
            'text-2' => [
                'kind' => 'ability',
                'reference_text' => "ROAR When you play this character, exert all opposing\ndamaged characters.",
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://lorcanajson.org/files/current/en/allCards.json.zip',
                'organization' => 'LorcanaJSON',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
            ],
        ],
    ],
    'lorcana-75' => [
        'name' => 'Genie',
        'subtitle' => 'On the Job',
        'fields' => [
            'category' => 'Character',
            'inks' => ['Emerald'],
            'cost' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '6']],
            'inkable' => false,
            'classifications' => ['Storyborn', 'Ally'],
            'strength' => 3,
            'willpower' => 4,
            'lore' => 2,
        ],
        'reference_flavor_text' => "“Can your friends go ‘Abracadabra, let 'er rip’ and then\nmake the sucker disappear?”",
        'abilities' => [
            'text-1' => [
                'kind' => 'ability',
                'reference_text' => "Evasive (Only characters with Evasive can challenge this\ncharacter.)",
            ],
            'text-2' => [
                'kind' => 'ability',
                'reference_text' => "DISAPPEAR When you play this character, you may\nreturn chosen character to their player's hand.",
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://lorcanajson.org/files/current/en/allCards.json.zip',
                'organization' => 'LorcanaJSON',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
            ],
        ],
    ],
    'lorcana-80' => [
        'name' => 'Iago',
        'subtitle' => 'Loud-Mouthed Parrot',
        'fields' => [
            'category' => 'Character',
            'inks' => ['Emerald'],
            'cost' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '3']],
            'inkable' => true,
            'classifications' => ['Storyborn', 'Ally'],
            'strength' => 1,
            'willpower' => 4,
            'lore' => 1,
        ],
        'abilities' => [
            'text-1' => [
                'kind' => 'ability',
                'reference_text' => "YOU GOT A PROBLEM? ⟳ — Chosen character\ngains Reckless during their next turn. (They can't\nquest and must challenge if able.)",
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://lorcanajson.org/files/current/en/allCards.json.zip',
                'organization' => 'LorcanaJSON',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
            ],
        ],
    ],
    'lorcana-105' => [
        'name' => 'Aladdin',
        'subtitle' => 'Street Rat',
        'fields' => [
            'category' => 'Character',
            'inks' => ['Ruby'],
            'cost' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '3']],
            'inkable' => true,
            'classifications' => ['Storyborn', 'Hero'],
            'strength' => 2,
            'willpower' => 2,
            'lore' => 1,
        ],
        'reference_flavor_text' => "It can be hard to tell the difference between a\ndiamond in the rough and someone who's just,\nwell, rough.",
        'abilities' => [
            'text-1' => [
                'kind' => 'ability',
                'reference_text' => "IMPROVISE When you play this character, each\nopponent loses 1 lore.",
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://lorcanajson.org/files/current/en/allCards.json.zip',
                'organization' => 'LorcanaJSON',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
            ],
        ],
    ],
    'lorcana-110' => [
        'name' => 'Gaston',
        'subtitle' => 'Arrogant Hunter',
        'fields' => [
            'category' => 'Character',
            'inks' => ['Ruby'],
            'cost' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '2']],
            'inkable' => true,
            'classifications' => ['Storyborn', 'Villain'],
            'strength' => 4,
            'willpower' => 2,
            'lore' => 0,
        ],
        'reference_flavor_text' => 'It\'s not arrogance when you really are the best.',
        'abilities' => [
            'text-1' => [
                'kind' => 'ability',
                'reference_text' => "Reckless (This character can't quest and must\nchallenge each turn if able.)",
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://lorcanajson.org/files/current/en/allCards.json.zip',
                'organization' => 'LorcanaJSON',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
            ],
        ],
    ],
    'lorcana-131' => [
        'name' => 'Fan the Flames',
        'fields' => [
            'category' => 'Action',
            'inks' => ['Ruby'],
            'cost' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '1']],
            'inkable' => true,
        ],
        'reference_flavor_text' => 'Pretty words can move a crowd, but so can ugly ones.',
        'abilities' => [
            'text-1' => [
                'kind' => 'ability',
                'reference_text' => "Ready chosen character. They can't quest for the rest\nof this turn.",
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://lorcanajson.org/files/current/en/allCards.json.zip',
                'organization' => 'LorcanaJSON',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
            ],
        ],
    ],
    'lorcana-140' => [
        'name' => 'Aurora',
        'subtitle' => 'Regal Princess',
        'fields' => [
            'category' => 'Character',
            'inks' => ['Sapphire'],
            'cost' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '2']],
            'inkable' => true,
            'classifications' => ['Storyborn', 'Hero', 'Princess'],
            'strength' => 2,
            'willpower' => 2,
            'lore' => 2,
        ],
        'reference_flavor_text' => "“They say if you dream a thing more than once,\nit's sure to come true!”",
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://lorcanajson.org/files/current/en/allCards.json.zip',
                'organization' => 'LorcanaJSON',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
            ],
        ],
    ],
    'lorcana-145' => [
        'name' => 'Flounder',
        'subtitle' => 'Voice of Reason',
        'fields' => [
            'category' => 'Character',
            'inks' => ['Sapphire'],
            'cost' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '1']],
            'inkable' => true,
            'classifications' => ['Storyborn', 'Ally'],
            'strength' => 2,
            'willpower' => 2,
            'lore' => 1,
        ],
        'reference_flavor_text' => "“Excitement...adventure...danger lurking\naround every cor— AAAAAGGH!”",
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://lorcanajson.org/files/current/en/allCards.json.zip',
                'organization' => 'LorcanaJSON',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
            ],
        ],
    ],
    'lorcana-166' => [
        'name' => 'Coconut Basket',
        'fields' => [
            'category' => 'Item',
            'inks' => ['Sapphire'],
            'cost' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '2']],
            'inkable' => true,
        ],
        'reference_flavor_text' => "The coconut is a versatile gift from the gods, used to make\nnearly everything—including baskets to carry more coconuts.",
        'abilities' => [
            'text-1' => [
                'kind' => 'ability',
                'reference_text' => "CONSIDER THE COCONUT Whenever you play a character,\nyou may remove up to 2 damage from chosen character.",
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://lorcanajson.org/files/current/en/allCards.json.zip',
                'organization' => 'LorcanaJSON',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
            ],
        ],
    ],
    'lorcana-173' => [
        'name' => 'Captain Hook',
        'subtitle' => 'Captain of the Jolly Roger',
        'fields' => [
            'category' => 'Character',
            'inks' => ['Steel'],
            'cost' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '4']],
            'inkable' => false,
            'classifications' => ['Storyborn', 'Villain', 'Pirate', 'Captain'],
            'strength' => 3,
            'willpower' => 4,
            'lore' => 1,
        ],
        'reference_flavor_text' => "“A pretty sight, Mr. Smee. We'll pot 'em like sitting\nducks.”",
        'abilities' => [
            'text-1' => [
                'kind' => 'ability',
                'reference_text' => "DOUBLE THE POWDER! When you play this\ncharacter, you may return an action card named\nFire the Cannons! from your discard to your hand.",
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://lorcanajson.org/files/current/en/allCards.json.zip',
                'organization' => 'LorcanaJSON',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
            ],
        ],
    ],
    'lorcana-178' => [
        'name' => 'Gantu',
        'subtitle' => 'Galactic Federation Captain',
        'fields' => [
            'category' => 'Character',
            'inks' => ['Steel'],
            'cost' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '8']],
            'inkable' => true,
            'classifications' => ['Storyborn', 'Alien', 'Captain'],
            'strength' => 6,
            'willpower' => 6,
            'lore' => 2,
        ],
        'reference_flavor_text' => '“Relax, enjoy the trip...and don\'t get any ideas!”',
        'abilities' => [
            'text-1' => [
                'kind' => 'ability',
                'reference_text' => "UNDER ARREST Characters with cost 2 or less\ncan't challenge your characters.",
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://lorcanajson.org/files/current/en/allCards.json.zip',
                'organization' => 'LorcanaJSON',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
            ],
        ],
    ],
    'lorcana-196' => [
        'name' => 'Break',
        'fields' => [
            'category' => 'Action',
            'inks' => ['Steel'],
            'cost' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '2']],
            'inkable' => true,
        ],
        'reference_flavor_text' => 'No one throws a tantrum like a beast.',
        'abilities' => ['text-1' => ['kind' => 'ability', 'reference_text' => 'Banish chosen item.']],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://lorcanajson.org/files/current/en/allCards.json.zip',
                'organization' => 'LorcanaJSON',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
            ],
        ],
    ],
    'lorcana-214' => [
        'name' => 'Belle',
        'subtitle' => 'Strange but Special',
        'fields' => [
            'category' => 'Character',
            'inks' => ['Sapphire'],
            'cost' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '4']],
            'inkable' => true,
            'classifications' => ['Storyborn', 'Hero', 'Princess'],
            'strength' => 2,
            'willpower' => 4,
            'lore' => 1,
        ],
        'abilities' => [
            'text-1' => ['kind' => 'ability', 'reference_text' => "READ A BOOK During your turn, you may ink an additional\ncard."],
            'text-2' => [
                'kind' => 'ability',
                'reference_text' => "MY FAVORITE PART! While you have 10 or more cards in\nyour inkwell, this character gets +4 ◊.",
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://lorcanajson.org/files/current/en/allCards.json.zip',
                'organization' => 'LorcanaJSON',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
            ],
        ],
    ],
    'lorcana-28' => [
        'name' => 'Healing Glow',
        'fields' => [
            'category' => 'Action',
            'inks' => ['Amber'],
            'cost' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '1']],
            'inkable' => true,
        ],
        'reference_flavor_text' => "“Don't freak out!”\n—Rapunzel",
        'abilities' => ['text-1' => ['kind' => 'ability', 'reference_text' => 'Remove up to 2 damage from chosen character.']],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://lorcanajson.org/files/current/en/allCards.json.zip',
                'organization' => 'LorcanaJSON',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
            ],
        ],
    ],
    'lorcana-51' => [
        'name' => 'Mickey Mouse',
        'subtitle' => 'Wayward Sorcerer',
        'fields' => [
            'category' => 'Character',
            'inks' => ['Amethyst'],
            'cost' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '4']],
            'inkable' => true,
            'classifications' => ['Dreamborn', 'Sorcerer'],
            'strength' => 3,
            'willpower' => 4,
            'lore' => 2,
        ],
        'reference_flavor_text' => 'He always goes for the clean sweep.',
        'abilities' => [
            'text-1' => ['kind' => 'ability', 'reference_text' => "ANIMATE BROOM You pay 1 ⬡ less to play Broom\ncharacters."],
            'text-2' => [
                'kind' => 'ability',
                'reference_text' => "CEASELESS WORKER Whenever one of your Broom\ncharacters is banished in a challenge, you may return\nthat card to your hand.",
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://lorcanajson.org/files/current/en/allCards.json.zip',
                'organization' => 'LorcanaJSON',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
            ],
        ],
    ],
];

return [
    [
        'parent' => ['lorcana', 'international', 'first-chapter', 'en'],
        'definitions' => [
            'lorcana-1' => $sharedDefinitions['lorcana-1'],
            'lorcana-3' => [
                'name' => 'Cinderella',
                'subtitle' => 'Gentle and Kind',
                'fields' => [
                    'category' => 'Character',
                    'inks' => ['Amber'],
                    'cost' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '4']],
                    'inkable' => true,
                    'classifications' => ['Storyborn', 'Hero', 'Princess'],
                    'strength' => 2,
                    'willpower' => 5,
                    'lore' => 2,
                ],
                'abilities' => [
                    'text-1' => ['kind' => 'ability', 'reference_text' => "Singer 5 (This character counts as cost 5 to sing\nsongs.)"],
                    'text-2' => [
                        'kind' => 'ability',
                        'reference_text' => "A WONDERFUL DREAM ⟳ — Remove up to 3\ndamage from chosen Princess character.",
                    ],
                ],
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://lorcanajson.org/files/current/en/allCards.json.zip',
                        'organization' => 'LorcanaJSON',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
            ],
            'lorcana-7' => [
                'name' => 'HeiHei',
                'subtitle' => 'Boat Snack',
                'fields' => [
                    'category' => 'Character',
                    'inks' => ['Amber'],
                    'cost' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '1']],
                    'inkable' => true,
                    'classifications' => ['Storyborn', 'Ally'],
                    'strength' => 1,
                    'willpower' => 2,
                    'lore' => 1,
                ],
                'reference_flavor_text' => "“Sometimes, our strengths lie beneath the surface.\nFar beneath, in some cases....”\n—Moana",
                'abilities' => [
                    'text-1' => [
                        'kind' => 'ability',
                        'reference_text' => "Support (Whenever this character quests, you\nmay add their ¤ to another chosen character's\n¤ this turn.)",
                    ],
                ],
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://lorcanajson.org/files/current/en/allCards.json.zip',
                        'organization' => 'LorcanaJSON',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
            ],
            'lorcana-32' => [
                'name' => 'Dinglehopper',
                'fields' => [
                    'category' => 'Item',
                    'inks' => ['Amber'],
                    'cost' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '1']],
                    'inkable' => true,
                ],
                'reference_flavor_text' => 'Enjoy the finest of human hairstyles!',
                'abilities' => [
                    'text-1' => [
                        'kind' => 'ability',
                        'reference_text' => "STRAIGHTEN HAIR ⟳ — Remove up to 1 damage\nfrom chosen character.",
                    ],
                ],
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://lorcanajson.org/files/current/en/allCards.json.zip',
                        'organization' => 'LorcanaJSON',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
            ],
            'lorcana-38' => $sharedDefinitions['lorcana-38'],
            'lorcana-43' => $sharedDefinitions['lorcana-43'],
            'lorcana-70' => $sharedDefinitions['lorcana-70'],
            'lorcana-75' => $sharedDefinitions['lorcana-75'],
            'lorcana-80' => $sharedDefinitions['lorcana-80'],
            'lorcana-105' => $sharedDefinitions['lorcana-105'],
            'lorcana-110' => $sharedDefinitions['lorcana-110'],
            'lorcana-131' => $sharedDefinitions['lorcana-131'],
            'lorcana-140' => $sharedDefinitions['lorcana-140'],
            'lorcana-145' => $sharedDefinitions['lorcana-145'],
            'lorcana-166' => $sharedDefinitions['lorcana-166'],
            'lorcana-173' => $sharedDefinitions['lorcana-173'],
            'lorcana-178' => $sharedDefinitions['lorcana-178'],
            'lorcana-196' => $sharedDefinitions['lorcana-196'],
            'lorcana-205' => [
                'name' => 'Hades',
                'subtitle' => 'King of Olympus',
                'fields' => [
                    'category' => 'Character',
                    'inks' => ['Amber'],
                    'cost' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '8']],
                    'inkable' => false,
                    'classifications' => ['Floodborn', 'Villain', 'King', 'Deity'],
                    'strength' => 6,
                    'willpower' => 7,
                    'lore' => 1,
                ],
                'abilities' => [
                    'text-1' => [
                        'kind' => 'ability',
                        'reference_text' => "Shift 6 (You may pay 6 ⬡ to play this on top of one\nof your characters named Hades.)",
                    ],
                    'text-2' => [
                        'kind' => 'ability',
                        'reference_text' => "SINISTER PLOT This character gets +1 ◊ for each\nother Villain character you have in play.",
                    ],
                ],
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://lorcanajson.org/files/current/en/allCards.json.zip',
                        'organization' => 'LorcanaJSON',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
            ],
            'lorcana-214' => $sharedDefinitions['lorcana-214'],
        ],
        'printings' => [
            'lorcana-first-chapter-en-1' => [
                'number' => '1',
                'denominator' => '204',
                'rarity' => 'Uncommon',
                'name' => 'Ariel',
                'artist' => 'Matthew Robert Davies',
                'card' => 'lorcana-1',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'lorcanajson',
                    'identifier' => '1',
                    'language_code' => 'en',
                    'release' => 'first-chapter',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://lorcanajson.org/files/current/en/allCards.json.zip',
                        'organization' => 'LorcanaJSON',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://web.tcg.online/lorcana/cards?set=TFC',
                        'organization' => 'TCG Online',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'lorcana-first-chapter-en-1-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Ariel']]],
                            'subtitle' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'On Human Legs']]],
                            'flavor_text' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => '“...”']]],
                            'classifications' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'Storyborn'],
                                    ['language_code' => 'en', 'text' => 'Hero'],
                                    ['language_code' => 'en', 'text' => 'Princess'],
                                ],
                            ],
                            'lore' => ['status' => 'known', 'value' => 2],
                            'inks' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Amber']]],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '4']]],
                            'willpower' => ['status' => 'known', 'value' => 4],
                            'strength' => ['status' => 'known', 'value' => 3],
                            'inkable' => ['status' => 'known', 'value' => true],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Character']]],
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
                                            ['language_code' => 'en', 'text' => 'VOICELESS This character can\'t ⟳ to sing songs.'],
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
            'lorcana-first-chapter-en-3' => [
                'number' => '3',
                'denominator' => '204',
                'rarity' => 'Uncommon',
                'name' => 'Cinderella',
                'artist' => 'Javier Salas',
                'card' => 'lorcana-3',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'lorcanajson',
                    'identifier' => '3',
                    'language_code' => 'en',
                    'release' => 'first-chapter',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://lorcanajson.org/files/current/en/allCards.json.zip',
                        'organization' => 'LorcanaJSON',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://web.tcg.online/lorcana/cards?set=TFC',
                        'organization' => 'TCG Online',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'lorcana-first-chapter-en-3-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Cinderella']]],
                            'subtitle' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Gentle and Kind']]],
                            'flavor_text' => ['status' => 'absent'],
                            'classifications' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'Storyborn'],
                                    ['language_code' => 'en', 'text' => 'Hero'],
                                    ['language_code' => 'en', 'text' => 'Princess'],
                                ],
                            ],
                            'lore' => ['status' => 'known', 'value' => 2],
                            'inks' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Amber']]],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '4']]],
                            'willpower' => ['status' => 'known', 'value' => 5],
                            'strength' => ['status' => 'known', 'value' => 2],
                            'inkable' => ['status' => 'known', 'value' => true],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Character']]],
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
                                                'text' => "Singer 5 (This character counts as cost 5 to sing\nsongs.)",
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
                                                'text' => "A WONDERFUL DREAM ⟳ — Remove up to 3\ndamage from chosen Princess character.",
                                            ],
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
            'lorcana-first-chapter-en-7' => [
                'number' => '7',
                'denominator' => '204',
                'rarity' => 'Common',
                'name' => 'HeiHei',
                'artist' => 'Jenna Gray',
                'card' => 'lorcana-7',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'lorcanajson',
                    'identifier' => '7',
                    'language_code' => 'en',
                    'release' => 'first-chapter',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://lorcanajson.org/files/current/en/allCards.json.zip',
                        'organization' => 'LorcanaJSON',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://web.tcg.online/lorcana/cards?set=TFC',
                        'organization' => 'TCG Online',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'lorcana-first-chapter-en-7-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'HeiHei']]],
                            'subtitle' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Boat Snack']]],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'en',
                                        'text' => "“Sometimes, our strengths lie beneath the surface.\nFar beneath, in some cases....”\n—Moana",
                                    ],
                                ],
                            ],
                            'classifications' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'Storyborn'],
                                    ['language_code' => 'en', 'text' => 'Ally'],
                                ],
                            ],
                            'lore' => ['status' => 'known', 'value' => 1],
                            'inks' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Amber']]],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '1']]],
                            'willpower' => ['status' => 'known', 'value' => 2],
                            'strength' => ['status' => 'known', 'value' => 1],
                            'inkable' => ['status' => 'known', 'value' => true],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Character']]],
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
                                                'text' => "Support (Whenever this character quests, you\nmay add their ¤ to another chosen character's\n¤ this turn.)",
                                            ],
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
            'lorcana-first-chapter-en-32' => [
                'number' => '32',
                'denominator' => '204',
                'rarity' => 'Common',
                'name' => 'Dinglehopper',
                'artist' => 'Eri Welli',
                'card' => 'lorcana-32',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'lorcanajson',
                    'identifier' => '32',
                    'language_code' => 'en',
                    'release' => 'first-chapter',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://lorcanajson.org/files/current/en/allCards.json.zip',
                        'organization' => 'LorcanaJSON',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://web.tcg.online/lorcana/cards?set=TFC',
                        'organization' => 'TCG Online',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'lorcana-first-chapter-en-32-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Dinglehopper']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => 'Enjoy the finest of human hairstyles!']],
                            ],
                            'inkable' => ['status' => 'known', 'value' => true],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '1']]],
                            'inks' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Amber']]],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Item']]],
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
                                                'text' => "STRAIGHTEN HAIR ⟳ — Remove up to 1 damage\nfrom chosen character.",
                                            ],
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
            'lorcana-first-chapter-en-38' => [
                'number' => '38',
                'denominator' => '204',
                'rarity' => 'Common',
                'name' => 'Dr. Facilier',
                'artist' => 'Grace Tran',
                'card' => 'lorcana-38',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'lorcanajson',
                    'identifier' => '38',
                    'language_code' => 'en',
                    'release' => 'first-chapter',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://lorcanajson.org/files/current/en/allCards.json.zip',
                        'organization' => 'LorcanaJSON',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://web.tcg.online/lorcana/cards?set=TFC',
                        'organization' => 'TCG Online',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'lorcana-first-chapter-en-38-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Dr. Facilier']]],
                            'subtitle' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Charlatan']]],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => '“Enchantée. A tip of the hat from Dr. Facilier.”']],
                            ],
                            'classifications' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'Storyborn'],
                                    ['language_code' => 'en', 'text' => 'Villain'],
                                    ['language_code' => 'en', 'text' => 'Sorcerer'],
                                ],
                            ],
                            'lore' => ['status' => 'known', 'value' => 1],
                            'inks' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Amethyst']]],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '2']]],
                            'willpower' => ['status' => 'known', 'value' => 4],
                            'strength' => ['status' => 'known', 'value' => 0],
                            'inkable' => ['status' => 'known', 'value' => true],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Character']]],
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
                                                'text' => "Challenger +2 (While challenging, this character\ngets +2 ¤.)",
                                            ],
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
            'lorcana-first-chapter-en-43' => [
                'number' => '43',
                'denominator' => '204',
                'rarity' => 'Rare',
                'name' => 'Flotsam',
                'artist' => 'Luis Huerta',
                'card' => 'lorcana-43',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'lorcanajson',
                    'identifier' => '43',
                    'language_code' => 'en',
                    'release' => 'first-chapter',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://lorcanajson.org/files/current/en/allCards.json.zip',
                        'organization' => 'LorcanaJSON',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://web.tcg.online/lorcana/cards?set=TFC',
                        'organization' => 'TCG Online',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'lorcana-first-chapter-en-43-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Flotsam']]],
                            'subtitle' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Ursula\'s Spy']]],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => '“We know someone who can help you...for a price.”']],
                            ],
                            'classifications' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'Storyborn'],
                                    ['language_code' => 'en', 'text' => 'Ally'],
                                ],
                            ],
                            'lore' => ['status' => 'known', 'value' => 2],
                            'inks' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Amethyst']]],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '5']]],
                            'willpower' => ['status' => 'known', 'value' => 4],
                            'strength' => ['status' => 'known', 'value' => 3],
                            'inkable' => ['status' => 'known', 'value' => false],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Character']]],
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
                                                'text' => "Rush (This character can challenge the turn they're\nplayed.)",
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
                                                'text' => "DEXTEROUS LUNGE Your characters named\nJetsam gain Rush.",
                                            ],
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
            'lorcana-first-chapter-en-70' => [
                'number' => '70',
                'denominator' => '204',
                'rarity' => 'Legendary',
                'name' => 'Beast',
                'artist' => 'Jeff Murchie',
                'card' => 'lorcana-70',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'lorcanajson',
                    'identifier' => '70',
                    'language_code' => 'en',
                    'release' => 'first-chapter',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://lorcanajson.org/files/current/en/allCards.json.zip',
                        'organization' => 'LorcanaJSON',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://web.tcg.online/lorcana/cards?set=TFC',
                        'organization' => 'TCG Online',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'lorcana-first-chapter-en-70-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Beast']]],
                            'subtitle' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Wolfsbane']]],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => '“I\'ll take on all of you if I have to!”']],
                            ],
                            'classifications' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'Dreamborn'],
                                    ['language_code' => 'en', 'text' => 'Hero'],
                                    ['language_code' => 'en', 'text' => 'Prince'],
                                ],
                            ],
                            'lore' => ['status' => 'known', 'value' => 2],
                            'inks' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Emerald']]],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '5']]],
                            'willpower' => ['status' => 'known', 'value' => 4],
                            'strength' => ['status' => 'known', 'value' => 4],
                            'inkable' => ['status' => 'known', 'value' => false],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Character']]],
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
                                                'text' => "Rush (This character can challenge the turn they're\nplayed.)",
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
                                                'text' => "ROAR When you play this character, exert all opposing\ndamaged characters.",
                                            ],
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
            'lorcana-first-chapter-en-75' => [
                'number' => '75',
                'denominator' => '204',
                'rarity' => 'Super Rare',
                'name' => 'Genie',
                'artist' => 'Giulia Riva',
                'card' => 'lorcana-75',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'lorcanajson',
                    'identifier' => '75',
                    'language_code' => 'en',
                    'release' => 'first-chapter',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://lorcanajson.org/files/current/en/allCards.json.zip',
                        'organization' => 'LorcanaJSON',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://web.tcg.online/lorcana/cards?set=TFC',
                        'organization' => 'TCG Online',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'lorcana-first-chapter-en-75-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Genie']]],
                            'subtitle' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'On the Job']]],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'en',
                                        'text' => "“Can your friends go ‘Abracadabra, let 'er rip’ and then\nmake the sucker disappear?”",
                                    ],
                                ],
                            ],
                            'classifications' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'Storyborn'],
                                    ['language_code' => 'en', 'text' => 'Ally'],
                                ],
                            ],
                            'lore' => ['status' => 'known', 'value' => 2],
                            'inks' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Emerald']]],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '6']]],
                            'willpower' => ['status' => 'known', 'value' => 4],
                            'strength' => ['status' => 'known', 'value' => 3],
                            'inkable' => ['status' => 'known', 'value' => false],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Character']]],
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
                                                'text' => "Evasive (Only characters with Evasive can challenge this\ncharacter.)",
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
                                                'text' => "DISAPPEAR When you play this character, you may\nreturn chosen character to their player's hand.",
                                            ],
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
            'lorcana-first-chapter-en-80' => [
                'number' => '80',
                'denominator' => '204',
                'rarity' => 'Rare',
                'name' => 'Iago',
                'artist' => 'Brian Weisz',
                'card' => 'lorcana-80',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'lorcanajson',
                    'identifier' => '80',
                    'language_code' => 'en',
                    'release' => 'first-chapter',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://lorcanajson.org/files/current/en/allCards.json.zip',
                        'organization' => 'LorcanaJSON',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://web.tcg.online/lorcana/cards?set=TFC',
                        'organization' => 'TCG Online',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'lorcana-first-chapter-en-80-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Iago']]],
                            'subtitle' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => 'Loud-Mouthed Parrot']],
                            ],
                            'flavor_text' => ['status' => 'absent'],
                            'classifications' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'Storyborn'],
                                    ['language_code' => 'en', 'text' => 'Ally'],
                                ],
                            ],
                            'lore' => ['status' => 'known', 'value' => 1],
                            'inks' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Emerald']]],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '3']]],
                            'willpower' => ['status' => 'known', 'value' => 4],
                            'strength' => ['status' => 'known', 'value' => 1],
                            'inkable' => ['status' => 'known', 'value' => true],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Character']]],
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
                                                'text' => "YOU GOT A PROBLEM? ⟳ — Chosen character\ngains Reckless during their next turn. (They can't\nquest and must challenge if able.)",
                                            ],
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
            'lorcana-first-chapter-en-105' => [
                'number' => '105',
                'denominator' => '204',
                'rarity' => 'Common',
                'name' => 'Aladdin',
                'artist' => 'Peter Brockhammer',
                'card' => 'lorcana-105',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'lorcanajson',
                    'identifier' => '105',
                    'language_code' => 'en',
                    'release' => 'first-chapter',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://lorcanajson.org/files/current/en/allCards.json.zip',
                        'organization' => 'LorcanaJSON',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://web.tcg.online/lorcana/cards?set=TFC',
                        'organization' => 'TCG Online',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'lorcana-first-chapter-en-105-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Aladdin']]],
                            'subtitle' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Street Rat']]],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'en',
                                        'text' => "It can be hard to tell the difference between a\ndiamond in the rough and someone who's just,\nwell, rough.",
                                    ],
                                ],
                            ],
                            'classifications' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'Storyborn'],
                                    ['language_code' => 'en', 'text' => 'Hero'],
                                ],
                            ],
                            'lore' => ['status' => 'known', 'value' => 1],
                            'inks' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Ruby']]],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '3']]],
                            'willpower' => ['status' => 'known', 'value' => 2],
                            'strength' => ['status' => 'known', 'value' => 2],
                            'inkable' => ['status' => 'known', 'value' => true],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Character']]],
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
                                                'text' => "IMPROVISE When you play this character, each\nopponent loses 1 lore.",
                                            ],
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
            'lorcana-first-chapter-en-110' => [
                'number' => '110',
                'denominator' => '204',
                'rarity' => 'Common',
                'name' => 'Gaston',
                'artist' => 'Matthew Robert Davies',
                'card' => 'lorcana-110',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'lorcanajson',
                    'identifier' => '110',
                    'language_code' => 'en',
                    'release' => 'first-chapter',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://lorcanajson.org/files/current/en/allCards.json.zip',
                        'organization' => 'LorcanaJSON',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://web.tcg.online/lorcana/cards?set=TFC',
                        'organization' => 'TCG Online',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'lorcana-first-chapter-en-110-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Gaston']]],
                            'subtitle' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Arrogant Hunter']]],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => 'It\'s not arrogance when you really are the best.']],
                            ],
                            'classifications' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'Storyborn'],
                                    ['language_code' => 'en', 'text' => 'Villain'],
                                ],
                            ],
                            'lore' => ['status' => 'known', 'value' => 0],
                            'inks' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Ruby']]],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '2']]],
                            'willpower' => ['status' => 'known', 'value' => 2],
                            'strength' => ['status' => 'known', 'value' => 4],
                            'inkable' => ['status' => 'known', 'value' => true],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Character']]],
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
                                                'text' => "Reckless (This character can't quest and must\nchallenge each turn if able.)",
                                            ],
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
            'lorcana-first-chapter-en-131' => [
                'number' => '131',
                'denominator' => '204',
                'rarity' => 'Uncommon',
                'name' => 'Fan the Flames',
                'artist' => 'Jenna Gray',
                'card' => 'lorcana-131',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'lorcanajson',
                    'identifier' => '131',
                    'language_code' => 'en',
                    'release' => 'first-chapter',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://lorcanajson.org/files/current/en/allCards.json.zip',
                        'organization' => 'LorcanaJSON',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://web.tcg.online/lorcana/cards?set=TFC',
                        'organization' => 'TCG Online',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'lorcana-first-chapter-en-131-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Fan the Flames']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'Pretty words can move a crowd, but so can ugly ones.'],
                                ],
                            ],
                            'inkable' => ['status' => 'known', 'value' => true],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '1']]],
                            'inks' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Ruby']]],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Action']]],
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
                                                'text' => "Ready chosen character. They can't quest for the rest\nof this turn.",
                                            ],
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
            'lorcana-first-chapter-en-140' => [
                'number' => '140',
                'denominator' => '204',
                'rarity' => 'Uncommon',
                'name' => 'Aurora',
                'artist' => 'Samanta Erdini',
                'card' => 'lorcana-140',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'lorcanajson',
                    'identifier' => '140',
                    'language_code' => 'en',
                    'release' => 'first-chapter',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://lorcanajson.org/files/current/en/allCards.json.zip',
                        'organization' => 'LorcanaJSON',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://web.tcg.online/lorcana/cards?set=TFC',
                        'organization' => 'TCG Online',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'lorcana-first-chapter-en-140-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Aurora']]],
                            'subtitle' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Regal Princess']]],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'en',
                                        'text' => "“They say if you dream a thing more than once,\nit's sure to come true!”",
                                    ],
                                ],
                            ],
                            'classifications' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'Storyborn'],
                                    ['language_code' => 'en', 'text' => 'Hero'],
                                    ['language_code' => 'en', 'text' => 'Princess'],
                                ],
                            ],
                            'lore' => ['status' => 'known', 'value' => 2],
                            'inks' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Sapphire']]],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '2']]],
                            'willpower' => ['status' => 'known', 'value' => 2],
                            'strength' => ['status' => 'known', 'value' => 2],
                            'inkable' => ['status' => 'known', 'value' => true],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Character']]],
                        ],
                        'blocks' => ['status' => 'absent'],
                    ],
                ],
            ],
            'lorcana-first-chapter-en-145' => [
                'number' => '145',
                'denominator' => '204',
                'rarity' => 'Common',
                'name' => 'Flounder',
                'artist' => 'Brian Weisz',
                'card' => 'lorcana-145',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'lorcanajson',
                    'identifier' => '145',
                    'language_code' => 'en',
                    'release' => 'first-chapter',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://lorcanajson.org/files/current/en/allCards.json.zip',
                        'organization' => 'LorcanaJSON',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://web.tcg.online/lorcana/cards?set=TFC',
                        'organization' => 'TCG Online',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'lorcana-first-chapter-en-145-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Flounder']]],
                            'subtitle' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Voice of Reason']]],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'en',
                                        'text' => "“Excitement...adventure...danger lurking\naround every cor— AAAAAGGH!”",
                                    ],
                                ],
                            ],
                            'classifications' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'Storyborn'],
                                    ['language_code' => 'en', 'text' => 'Ally'],
                                ],
                            ],
                            'lore' => ['status' => 'known', 'value' => 1],
                            'inks' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Sapphire']]],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '1']]],
                            'willpower' => ['status' => 'known', 'value' => 2],
                            'strength' => ['status' => 'known', 'value' => 2],
                            'inkable' => ['status' => 'known', 'value' => true],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Character']]],
                        ],
                        'blocks' => ['status' => 'absent'],
                    ],
                ],
            ],
            'lorcana-first-chapter-en-166' => [
                'number' => '166',
                'denominator' => '204',
                'rarity' => 'Uncommon',
                'name' => 'Coconut Basket',
                'artist' => 'Milica Celikovic',
                'card' => 'lorcana-166',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'lorcanajson',
                    'identifier' => '166',
                    'language_code' => 'en',
                    'release' => 'first-chapter',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://lorcanajson.org/files/current/en/allCards.json.zip',
                        'organization' => 'LorcanaJSON',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://web.tcg.online/lorcana/cards?set=TFC',
                        'organization' => 'TCG Online',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'lorcana-first-chapter-en-166-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Coconut Basket']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'en',
                                        'text' => "The coconut is a versatile gift from the gods, used to make\nnearly everything—including baskets to carry more coconuts.",
                                    ],
                                ],
                            ],
                            'inkable' => ['status' => 'known', 'value' => true],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '2']]],
                            'inks' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Sapphire']]],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Item']]],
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
                                                'text' => "CONSIDER THE COCONUT Whenever you play a character,\nyou may remove up to 2 damage from chosen character.",
                                            ],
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
            'lorcana-first-chapter-en-173' => [
                'number' => '173',
                'denominator' => '204',
                'rarity' => 'Rare',
                'name' => 'Captain Hook',
                'artist' => 'Adrianne Gumaya',
                'card' => 'lorcana-173',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'lorcanajson',
                    'identifier' => '173',
                    'language_code' => 'en',
                    'release' => 'first-chapter',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://lorcanajson.org/files/current/en/allCards.json.zip',
                        'organization' => 'LorcanaJSON',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://web.tcg.online/lorcana/cards?set=TFC',
                        'organization' => 'TCG Online',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'lorcana-first-chapter-en-173-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Captain Hook']]],
                            'subtitle' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => 'Captain of the Jolly Roger']],
                            ],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'en',
                                        'text' => "“A pretty sight, Mr. Smee. We'll pot 'em like sitting\nducks.”",
                                    ],
                                ],
                            ],
                            'classifications' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'Storyborn'],
                                    ['language_code' => 'en', 'text' => 'Villain'],
                                    ['language_code' => 'en', 'text' => 'Pirate'],
                                    ['language_code' => 'en', 'text' => 'Captain'],
                                ],
                            ],
                            'lore' => ['status' => 'known', 'value' => 1],
                            'inks' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Steel']]],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '4']]],
                            'willpower' => ['status' => 'known', 'value' => 4],
                            'strength' => ['status' => 'known', 'value' => 3],
                            'inkable' => ['status' => 'known', 'value' => false],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Character']]],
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
                                                'text' => "DOUBLE THE POWDER! When you play this\ncharacter, you may return an action card named\nFire the Cannons! from your discard to your hand.",
                                            ],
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
            'lorcana-first-chapter-en-178' => [
                'number' => '178',
                'denominator' => '204',
                'rarity' => 'Legendary',
                'name' => 'Gantu',
                'artist' => 'Luis Huerta',
                'card' => 'lorcana-178',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'lorcanajson',
                    'identifier' => '178',
                    'language_code' => 'en',
                    'release' => 'first-chapter',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://lorcanajson.org/files/current/en/allCards.json.zip',
                        'organization' => 'LorcanaJSON',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://web.tcg.online/lorcana/cards?set=TFC',
                        'organization' => 'TCG Online',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'lorcana-first-chapter-en-178-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Gantu']]],
                            'subtitle' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => 'Galactic Federation Captain']],
                            ],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => '“Relax, enjoy the trip...and don\'t get any ideas!”']],
                            ],
                            'classifications' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'Storyborn'],
                                    ['language_code' => 'en', 'text' => 'Alien'],
                                    ['language_code' => 'en', 'text' => 'Captain'],
                                ],
                            ],
                            'lore' => ['status' => 'known', 'value' => 2],
                            'inks' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Steel']]],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '8']]],
                            'willpower' => ['status' => 'known', 'value' => 6],
                            'strength' => ['status' => 'known', 'value' => 6],
                            'inkable' => ['status' => 'known', 'value' => true],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Character']]],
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
                                                'text' => "UNDER ARREST Characters with cost 2 or less\ncan't challenge your characters.",
                                            ],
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
            'lorcana-first-chapter-en-196' => [
                'number' => '196',
                'denominator' => '204',
                'rarity' => 'Common',
                'name' => 'Break',
                'artist' => 'Grace Tran',
                'card' => 'lorcana-196',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'lorcanajson',
                    'identifier' => '196',
                    'language_code' => 'en',
                    'release' => 'first-chapter',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://lorcanajson.org/files/current/en/allCards.json.zip',
                        'organization' => 'LorcanaJSON',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://web.tcg.online/lorcana/cards?set=TFC',
                        'organization' => 'TCG Online',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'lorcana-first-chapter-en-196-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Break']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => 'No one throws a tantrum like a beast.']],
                            ],
                            'inkable' => ['status' => 'known', 'value' => true],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '2']]],
                            'inks' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Steel']]],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Action']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'en', 'text' => 'Banish chosen item.']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'lorcana-first-chapter-en-205' => [
                'number' => '205',
                'denominator' => '204',
                'rarity' => 'Enchanted',
                'name' => 'Hades',
                'artist' => 'Juan Diego Leon',
                'card' => 'lorcana-205',
                'traits' => ['finish' => 'Inkwash Foil'],
                'source_identity' => [
                    'provider' => 'lorcanajson',
                    'identifier' => '205',
                    'language_code' => 'en',
                    'release' => 'first-chapter',
                    'finish' => 'foil',
                ],
                'sources' => [
                    [
                        'url' => 'https://lorcanajson.org/files/current/en/allCards.json.zip',
                        'organization' => 'LorcanaJSON',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://web.tcg.online/lorcana/cards?set=TFC',
                        'organization' => 'TCG Online',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'lorcana-first-chapter-en-205-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Hades']]],
                            'subtitle' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'King of Olympus']]],
                            'flavor_text' => ['status' => 'absent'],
                            'classifications' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'Floodborn'],
                                    ['language_code' => 'en', 'text' => 'Villain'],
                                    ['language_code' => 'en', 'text' => 'King'],
                                    ['language_code' => 'en', 'text' => 'Deity'],
                                ],
                            ],
                            'lore' => ['status' => 'known', 'value' => 1],
                            'inks' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Amber']]],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '8']]],
                            'willpower' => ['status' => 'known', 'value' => 7],
                            'strength' => ['status' => 'known', 'value' => 6],
                            'inkable' => ['status' => 'known', 'value' => false],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Character']]],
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
                                                'text' => "Shift 6 (You may pay 6 ⬡ to play this on top of one\nof your characters named Hades.)",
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
                                                'text' => "SINISTER PLOT This character gets +1 ◊ for each\nother Villain character you have in play.",
                                            ],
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
            'lorcana-first-chapter-en-214' => [
                'number' => '214',
                'denominator' => '204',
                'rarity' => 'Enchanted',
                'name' => 'Belle',
                'artist' => 'Valerio Buonfantino',
                'card' => 'lorcana-214',
                'traits' => ['finish' => 'Inkwash Foil'],
                'source_identity' => [
                    'provider' => 'lorcanajson',
                    'identifier' => '214',
                    'language_code' => 'en',
                    'release' => 'first-chapter',
                    'finish' => 'foil',
                ],
                'sources' => [
                    [
                        'url' => 'https://lorcanajson.org/files/current/en/allCards.json.zip',
                        'organization' => 'LorcanaJSON',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://web.tcg.online/lorcana/cards?set=TFC',
                        'organization' => 'TCG Online',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'lorcana-first-chapter-en-214-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Belle']]],
                            'subtitle' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => 'Strange but Special']],
                            ],
                            'flavor_text' => ['status' => 'absent'],
                            'classifications' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'Storyborn'],
                                    ['language_code' => 'en', 'text' => 'Hero'],
                                    ['language_code' => 'en', 'text' => 'Princess'],
                                ],
                            ],
                            'lore' => ['status' => 'known', 'value' => 1],
                            'inks' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Sapphire']]],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '4']]],
                            'willpower' => ['status' => 'known', 'value' => 4],
                            'strength' => ['status' => 'known', 'value' => 2],
                            'inkable' => ['status' => 'known', 'value' => true],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Character']]],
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
                                                'text' => "READ A BOOK During your turn, you may ink an additional\ncard.",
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
                                                'text' => "MY FAVORITE PART! While you have 10 or more cards in\nyour inkwell, this character gets +4 ◊.",
                                            ],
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
        'parent' => ['lorcana', 'international', 'first-chapter', 'fr'],
        'definitions' => [
            'lorcana-1' => $sharedDefinitions['lorcana-1'],
            'lorcana-6' => [
                'name' => 'Hades',
                'subtitle' => 'Lord of the Underworld',
                'fields' => [
                    'category' => 'Character',
                    'inks' => ['Amber'],
                    'cost' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '4']],
                    'inkable' => false,
                    'classifications' => ['Storyborn', 'Villain', 'Deity'],
                    'strength' => 3,
                    'willpower' => 2,
                    'lore' => 1,
                ],
                'reference_flavor_text' => "“Production is up, costs are down, the rivers are\nfull. Time to talk expansion.”",
                'abilities' => [
                    'text-1' => [
                        'kind' => 'ability',
                        'reference_text' => "WELL OF SOULS When you play this character,\nreturn a character card from your discard to your\nhand.",
                    ],
                ],
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://lorcanajson.org/files/current/en/allCards.json.zip',
                        'organization' => 'LorcanaJSON',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
            ],
            'lorcana-28' => $sharedDefinitions['lorcana-28'],
            'lorcana-38' => $sharedDefinitions['lorcana-38'],
            'lorcana-43' => $sharedDefinitions['lorcana-43'],
            'lorcana-70' => $sharedDefinitions['lorcana-70'],
            'lorcana-75' => $sharedDefinitions['lorcana-75'],
            'lorcana-80' => $sharedDefinitions['lorcana-80'],
            'lorcana-105' => $sharedDefinitions['lorcana-105'],
            'lorcana-110' => $sharedDefinitions['lorcana-110'],
            'lorcana-131' => $sharedDefinitions['lorcana-131'],
            'lorcana-140' => $sharedDefinitions['lorcana-140'],
            'lorcana-145' => $sharedDefinitions['lorcana-145'],
            'lorcana-166' => $sharedDefinitions['lorcana-166'],
            'lorcana-173' => $sharedDefinitions['lorcana-173'],
            'lorcana-178' => $sharedDefinitions['lorcana-178'],
            'lorcana-196' => $sharedDefinitions['lorcana-196'],
            'lorcana-214' => $sharedDefinitions['lorcana-214'],
            'lorcana-51' => $sharedDefinitions['lorcana-51'],
        ],
        'printings' => [
            'lorcana-first-chapter-fr-1' => [
                'number' => '1',
                'denominator' => '204',
                'rarity' => 'Inhabituelle',
                'name' => 'Ariel',
                'artist' => 'Matthew Robert Davies',
                'card' => 'lorcana-1',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'lorcanajson',
                    'identifier' => '1',
                    'language_code' => 'fr',
                    'release' => 'first-chapter',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://lorcanajson.org/files/current/fr/allCards.json.zip',
                        'organization' => 'LorcanaJSON',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://web.tcg.online/fr/lorcana/cards?set=TFC',
                        'organization' => 'TCG Online',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'lorcana-first-chapter-fr-1-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Ariel']]],
                            'subtitle' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Sur des jambes humaines']],
                            ],
                            'flavor_text' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => '“…”']]],
                            'classifications' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'Storyborn'],
                                    ['language_code' => 'fr', 'text' => 'Héros'],
                                    ['language_code' => 'fr', 'text' => 'Princesse'],
                                ],
                            ],
                            'lore' => ['status' => 'known', 'value' => 2],
                            'inks' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Ambre']]],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '4']]],
                            'willpower' => ['status' => 'known', 'value' => 4],
                            'strength' => ['status' => 'known', 'value' => 3],
                            'inkable' => ['status' => 'known', 'value' => true],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Personnage']]],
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
                                                'text' => "SANS VOIX Ce personnage ne peut pas être ⟳\npour chanter des chansons.",
                                            ],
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
            'lorcana-first-chapter-fr-6' => [
                'number' => '6',
                'denominator' => '204',
                'rarity' => 'Rare',
                'name' => 'Hadès',
                'artist' => 'Randy Bishop',
                'card' => 'lorcana-6',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'lorcanajson',
                    'identifier' => '6',
                    'language_code' => 'fr',
                    'release' => 'first-chapter',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://lorcanajson.org/files/current/fr/allCards.json.zip',
                        'organization' => 'LorcanaJSON',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://web.tcg.online/fr/lorcana/cards?set=TFC',
                        'organization' => 'TCG Online',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'lorcana-first-chapter-fr-6-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Hadès']]],
                            'subtitle' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Seigneur des Enfers']],
                            ],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'fr',
                                        'text' => "“La production augmente, les coûts baissent,\nles rivières sont pleines. Il va falloir songer à\ns'agrandir.”",
                                    ],
                                ],
                            ],
                            'classifications' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'Storyborn'],
                                    ['language_code' => 'fr', 'text' => 'Méchant'],
                                    ['language_code' => 'fr', 'text' => 'Dieu'],
                                ],
                            ],
                            'lore' => ['status' => 'known', 'value' => 1],
                            'inks' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Ambre']]],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '4']]],
                            'willpower' => ['status' => 'known', 'value' => 2],
                            'strength' => ['status' => 'known', 'value' => 3],
                            'inkable' => ['status' => 'known', 'value' => false],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Personnage']]],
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
                                                'text' => "PUITS DES ÂMES Lorsque vous jouez ce\npersonnage, reprenez en main une carte\npersonnage de votre défausse.",
                                            ],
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
            'lorcana-first-chapter-fr-28' => [
                'number' => '28',
                'denominator' => '204',
                'rarity' => 'Commune',
                'name' => 'Lueur réparatrice',
                'artist' => 'Philipp Kruse',
                'card' => 'lorcana-28',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'lorcanajson',
                    'identifier' => '28',
                    'language_code' => 'fr',
                    'release' => 'first-chapter',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://lorcanajson.org/files/current/fr/allCards.json.zip',
                        'organization' => 'LorcanaJSON',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://web.tcg.online/fr/lorcana/cards?set=TFC',
                        'organization' => 'TCG Online',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'lorcana-first-chapter-fr-28-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Lueur réparatrice']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => '“Ne vous affolez pas !” — Raiponce.']],
                            ],
                            'inkable' => ['status' => 'known', 'value' => true],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '1']]],
                            'inks' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Ambre']]],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Action']]],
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
                                                'text' => "Choisissez un personnage et retirez-lui jusqu'à 2 jetons\nDommage.",
                                            ],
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
            'lorcana-first-chapter-fr-38' => [
                'number' => '38',
                'denominator' => '204',
                'rarity' => 'Commune',
                'name' => 'Dr. Facilier',
                'artist' => 'Grace Tran',
                'card' => 'lorcana-38',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'lorcanajson',
                    'identifier' => '38',
                    'language_code' => 'fr',
                    'release' => 'first-chapter',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://lorcanajson.org/files/current/fr/allCards.json.zip',
                        'organization' => 'LorcanaJSON',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://web.tcg.online/fr/lorcana/cards?set=TFC',
                        'organization' => 'TCG Online',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'lorcana-first-chapter-fr-38-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Dr. Facilier']]],
                            'subtitle' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Charlatan']]],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => "“Enchanté. Et chapeau bas de la part du\nDr. Facilier.”"],
                                ],
                            ],
                            'classifications' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'Storyborn'],
                                    ['language_code' => 'fr', 'text' => 'Méchant'],
                                    ['language_code' => 'fr', 'text' => 'Mage'],
                                ],
                            ],
                            'lore' => ['status' => 'known', 'value' => 1],
                            'inks' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Améthyste']]],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '2']]],
                            'willpower' => ['status' => 'known', 'value' => 4],
                            'strength' => ['status' => 'known', 'value' => 0],
                            'inkable' => ['status' => 'known', 'value' => true],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Personnage']]],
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
                                                'text' => "Offensif +2 (Lorsqu'il défie, ce personnage gagne\n+2 ¤.)",
                                            ],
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
            'lorcana-first-chapter-fr-43' => [
                'number' => '43',
                'denominator' => '204',
                'rarity' => 'Rare',
                'name' => 'Flotsam',
                'artist' => 'Luis Huerta',
                'card' => 'lorcana-43',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'lorcanajson',
                    'identifier' => '43',
                    'language_code' => 'fr',
                    'release' => 'first-chapter',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://lorcanajson.org/files/current/fr/allCards.json.zip',
                        'organization' => 'LorcanaJSON',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://web.tcg.online/fr/lorcana/cards?set=TFC',
                        'organization' => 'TCG Online',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'lorcana-first-chapter-fr-43-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Flotsam']]],
                            'subtitle' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Espion d\'Ursula']]],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'fr',
                                        'text' => "“Nous connaissons quelqu'un qui peut t'aider… à\ncertaines conditions.”",
                                    ],
                                ],
                            ],
                            'classifications' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'Storyborn'],
                                    ['language_code' => 'fr', 'text' => 'Allié'],
                                ],
                            ],
                            'lore' => ['status' => 'known', 'value' => 2],
                            'inks' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Améthyste']]],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '5']]],
                            'willpower' => ['status' => 'known', 'value' => 4],
                            'strength' => ['status' => 'known', 'value' => 3],
                            'inkable' => ['status' => 'known', 'value' => false],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Personnage']]],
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
                                                'text' => 'Charge (Ce personnage peut défier le tour où il est joué.)',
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
                                            ['language_code' => 'fr', 'text' => 'COUP BAS Vos personnages Jetsam gagnent Charge.'],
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
            'lorcana-first-chapter-fr-70' => [
                'number' => '70',
                'denominator' => '204',
                'rarity' => 'Légendaire',
                'name' => 'La Bête',
                'artist' => 'Jeff Murchie',
                'card' => 'lorcana-70',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'lorcanajson',
                    'identifier' => '70',
                    'language_code' => 'fr',
                    'release' => 'first-chapter',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://lorcanajson.org/files/current/fr/allCards.json.zip',
                        'organization' => 'LorcanaJSON',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://web.tcg.online/fr/lorcana/cards?set=TFC',
                        'organization' => 'TCG Online',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'lorcana-first-chapter-fr-70-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'La Bête']]],
                            'subtitle' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Fléau des loups']]],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => '“Je vous affronterai tous s\'il le faut.”']],
                            ],
                            'classifications' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'Dreamborn'],
                                    ['language_code' => 'fr', 'text' => 'Héros'],
                                    ['language_code' => 'fr', 'text' => 'Prince'],
                                ],
                            ],
                            'lore' => ['status' => 'known', 'value' => 2],
                            'inks' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Émeraude']]],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '5']]],
                            'willpower' => ['status' => 'known', 'value' => 4],
                            'strength' => ['status' => 'known', 'value' => 4],
                            'inkable' => ['status' => 'known', 'value' => false],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Personnage']]],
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
                                                'text' => 'Charge (Ce personnage peut défier le tour où il est joué.)',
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
                                                'text' => "RUGISSEMENT Lorsque vous jouez ce personnage,\népuisez tous les personnages adverses ayant des jetons\nDommage.",
                                            ],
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
            'lorcana-first-chapter-fr-75' => [
                'number' => '75',
                'denominator' => '204',
                'rarity' => 'Très Rare',
                'name' => 'Génie',
                'artist' => 'Giulia Riva',
                'card' => 'lorcana-75',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'lorcanajson',
                    'identifier' => '75',
                    'language_code' => 'fr',
                    'release' => 'first-chapter',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://lorcanajson.org/files/current/fr/allCards.json.zip',
                        'organization' => 'LorcanaJSON',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://web.tcg.online/fr/lorcana/cards?set=TFC',
                        'organization' => 'TCG Online',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'lorcana-first-chapter-fr-75-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Génie']]],
                            'subtitle' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Fait le show']]],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'fr',
                                        'text' => "“Et quand je dis “abracadabra”, on s'éclate et tu disparaîtras\npar magie.”",
                                    ],
                                ],
                            ],
                            'classifications' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'Storyborn'],
                                    ['language_code' => 'fr', 'text' => 'Allié'],
                                ],
                            ],
                            'lore' => ['status' => 'known', 'value' => 2],
                            'inks' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Émeraude']]],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '6']]],
                            'willpower' => ['status' => 'known', 'value' => 4],
                            'strength' => ['status' => 'known', 'value' => 3],
                            'inkable' => ['status' => 'known', 'value' => false],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Personnage']]],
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
                                                'text' => "Insaisissable (Seuls les personnages avec Insaisissable\npeuvent défier ce personnage.)",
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
                                                'text' => "TU DISPARAIS Lorsque vous jouez ce personnage,\nchoisissez un personnage et renvoyez-le dans la main de\nson propriétaire.",
                                            ],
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
            'lorcana-first-chapter-fr-80' => [
                'number' => '80',
                'denominator' => '204',
                'rarity' => 'Rare',
                'name' => 'Iago',
                'artist' => 'Brian Weisz',
                'card' => 'lorcana-80',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'lorcanajson',
                    'identifier' => '80',
                    'language_code' => 'fr',
                    'release' => 'first-chapter',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://lorcanajson.org/files/current/fr/allCards.json.zip',
                        'organization' => 'LorcanaJSON',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://web.tcg.online/fr/lorcana/cards?set=TFC',
                        'organization' => 'TCG Online',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'lorcana-first-chapter-fr-80-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Iago']]],
                            'subtitle' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Perroquet braillard']],
                            ],
                            'flavor_text' => ['status' => 'absent'],
                            'classifications' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'Storyborn'],
                                    ['language_code' => 'fr', 'text' => 'Allié'],
                                ],
                            ],
                            'lore' => ['status' => 'known', 'value' => 1],
                            'inks' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Émeraude']]],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '3']]],
                            'willpower' => ['status' => 'known', 'value' => 4],
                            'strength' => ['status' => 'known', 'value' => 1],
                            'inkable' => ['status' => 'known', 'value' => true],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Personnage']]],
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
                                                'text' => "T'AS UN PROBLÈME ? ⟳ – Choisissez un\npersonnage, il gagne Combattant durant son\nprochain tour. (Il ne peut pas être envoyé à\nl'aventure et doit défier à chaque tour s'il le peut.)",
                                            ],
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
            'lorcana-first-chapter-fr-105' => [
                'number' => '105',
                'denominator' => '204',
                'rarity' => 'Commune',
                'name' => 'Aladdin',
                'artist' => 'Peter Brockhammer',
                'card' => 'lorcana-105',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'lorcanajson',
                    'identifier' => '105',
                    'language_code' => 'fr',
                    'release' => 'first-chapter',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://lorcanajson.org/files/current/fr/allCards.json.zip',
                        'organization' => 'LorcanaJSON',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://web.tcg.online/fr/lorcana/cards?set=TFC',
                        'organization' => 'TCG Online',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'lorcana-first-chapter-fr-105-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Aladdin']]],
                            'subtitle' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Vaurien']]],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'fr',
                                        'text' => "Il est parfois difficile de distinguer un diamant\nà l'état brut d'une personne qui… euh… est une\nbrute.",
                                    ],
                                ],
                            ],
                            'classifications' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'Storyborn'],
                                    ['language_code' => 'fr', 'text' => 'Héros'],
                                ],
                            ],
                            'lore' => ['status' => 'known', 'value' => 1],
                            'inks' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Rubis']]],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '3']]],
                            'willpower' => ['status' => 'known', 'value' => 2],
                            'strength' => ['status' => 'known', 'value' => 2],
                            'inkable' => ['status' => 'known', 'value' => true],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Personnage']]],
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
                                                'text' => "IMPROVISE Lorsque vous jouez ce personnage,\nchaque adversaire perd 1 éclat de Lore.",
                                            ],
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
            'lorcana-first-chapter-fr-110' => [
                'number' => '110',
                'denominator' => '204',
                'rarity' => 'Commune',
                'name' => 'Gaston',
                'artist' => 'Matthew Robert Davies',
                'card' => 'lorcana-110',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'lorcanajson',
                    'identifier' => '110',
                    'language_code' => 'fr',
                    'release' => 'first-chapter',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://lorcanajson.org/files/current/fr/allCards.json.zip',
                        'organization' => 'LorcanaJSON',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://web.tcg.online/fr/lorcana/cards?set=TFC',
                        'organization' => 'TCG Online',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'lorcana-first-chapter-fr-110-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Gaston']]],
                            'subtitle' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Chasseur arrogant']]],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'fr',
                                        'text' => "Quand on est vraiment le meilleur, ça n'est plus de\nl'arrogance.",
                                    ],
                                ],
                            ],
                            'classifications' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'Storyborn'],
                                    ['language_code' => 'fr', 'text' => 'Méchant'],
                                ],
                            ],
                            'lore' => ['status' => 'known', 'value' => 0],
                            'inks' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Rubis']]],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '2']]],
                            'willpower' => ['status' => 'known', 'value' => 2],
                            'strength' => ['status' => 'known', 'value' => 4],
                            'inkable' => ['status' => 'known', 'value' => true],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Personnage']]],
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
                                                'text' => "Combattant (Ce personnage ne peut pas être\nenvoyé à l'aventure et doit défier à chaque tour\ns'il le peut.)",
                                            ],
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
            'lorcana-first-chapter-fr-131' => [
                'number' => '131',
                'denominator' => '204',
                'rarity' => 'Inhabituelle',
                'name' => 'Attiser les flammes',
                'artist' => 'Jenna Gray',
                'card' => 'lorcana-131',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'lorcanajson',
                    'identifier' => '131',
                    'language_code' => 'fr',
                    'release' => 'first-chapter',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://lorcanajson.org/files/current/fr/allCards.json.zip',
                        'organization' => 'LorcanaJSON',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://web.tcg.online/fr/lorcana/cards?set=TFC',
                        'organization' => 'TCG Online',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'lorcana-first-chapter-fr-131-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Attiser les flammes']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'fr',
                                        'text' => "De belles paroles peuvent embraser les foules… tout\ncomme les plus sournoises…",
                                    ],
                                ],
                            ],
                            'inkable' => ['status' => 'known', 'value' => true],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '1']]],
                            'inks' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Rubis']]],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Action']]],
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
                                                'text' => "Choisissez un personnage et redressez-le. Il ne peut\npas être envoyé à l'aventure pour le reste de ce tour.",
                                            ],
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
            'lorcana-first-chapter-fr-140' => [
                'number' => '140',
                'denominator' => '204',
                'rarity' => 'Inhabituelle',
                'name' => 'Aurore',
                'artist' => 'Samanta Erdini',
                'card' => 'lorcana-140',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'lorcanajson',
                    'identifier' => '140',
                    'language_code' => 'fr',
                    'release' => 'first-chapter',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://lorcanajson.org/files/current/fr/allCards.json.zip',
                        'organization' => 'LorcanaJSON',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://web.tcg.online/fr/lorcana/cards?set=TFC',
                        'organization' => 'TCG Online',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'lorcana-first-chapter-fr-140-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Aurore']]],
                            'subtitle' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Princesse Royale']]],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'fr',
                                        'text' => "“Mais si on fait le même rêve plusieurs fois, on dit\nqu'il se réalise un jour.”",
                                    ],
                                ],
                            ],
                            'classifications' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'Storyborn'],
                                    ['language_code' => 'fr', 'text' => 'Héros'],
                                    ['language_code' => 'fr', 'text' => 'Princesse'],
                                ],
                            ],
                            'lore' => ['status' => 'known', 'value' => 2],
                            'inks' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Saphir']]],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '2']]],
                            'willpower' => ['status' => 'known', 'value' => 2],
                            'strength' => ['status' => 'known', 'value' => 2],
                            'inkable' => ['status' => 'known', 'value' => true],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Personnage']]],
                        ],
                        'blocks' => ['status' => 'absent'],
                    ],
                ],
            ],
            'lorcana-first-chapter-fr-145' => [
                'number' => '145',
                'denominator' => '204',
                'rarity' => 'Commune',
                'name' => 'Polochon',
                'artist' => 'Brian Weisz',
                'card' => 'lorcana-145',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'lorcanajson',
                    'identifier' => '145',
                    'language_code' => 'fr',
                    'release' => 'first-chapter',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://lorcanajson.org/files/current/fr/allCards.json.zip',
                        'organization' => 'LorcanaJSON',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://web.tcg.online/fr/lorcana/cards?set=TFC',
                        'organization' => 'TCG Online',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'lorcana-first-chapter-fr-145-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Polochon']]],
                            'subtitle' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'La voix de la raison']],
                            ],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'fr',
                                        'text' => "“Le risque… l'aventure… le danger qui vous frôle\nles nageoires. Aaaah !”",
                                    ],
                                ],
                            ],
                            'classifications' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'Storyborn'],
                                    ['language_code' => 'fr', 'text' => 'Allié'],
                                ],
                            ],
                            'lore' => ['status' => 'known', 'value' => 1],
                            'inks' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Saphir']]],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '1']]],
                            'willpower' => ['status' => 'known', 'value' => 2],
                            'strength' => ['status' => 'known', 'value' => 2],
                            'inkable' => ['status' => 'known', 'value' => true],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Personnage']]],
                        ],
                        'blocks' => ['status' => 'absent'],
                    ],
                ],
            ],
            'lorcana-first-chapter-fr-166' => [
                'number' => '166',
                'denominator' => '204',
                'rarity' => 'Inhabituelle',
                'name' => 'Panier de noix de coco',
                'artist' => 'Milica Celikovic',
                'card' => 'lorcana-166',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'lorcanajson',
                    'identifier' => '166',
                    'language_code' => 'fr',
                    'release' => 'first-chapter',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://lorcanajson.org/files/current/fr/allCards.json.zip',
                        'organization' => 'LorcanaJSON',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://web.tcg.online/fr/lorcana/cards?set=TFC',
                        'organization' => 'TCG Online',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'lorcana-first-chapter-fr-166-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Panier de noix de coco']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'fr',
                                        'text' => "La noix de coco est un don des dieux dont on peut tirer\npratiquement tout ce dont on a besoin… y compris des paniers\npour transporter encore plus de noix de coco.",
                                    ],
                                ],
                            ],
                            'inkable' => ['status' => 'known', 'value' => true],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '2']]],
                            'inks' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Saphir']]],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Objet']]],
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
                                                'text' => "NOUS AVONS LA NOIX DE COCO Lorsque vous jouez un\npersonnage, vous pouvez choisir un personnage et lui retirer\njusqu'à 2 jetons Dommage.",
                                            ],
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
            'lorcana-first-chapter-fr-173' => [
                'number' => '173',
                'denominator' => '204',
                'rarity' => 'Rare',
                'name' => 'Capitaine Crochet',
                'artist' => 'Adrianne Gumaya',
                'card' => 'lorcana-173',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'lorcanajson',
                    'identifier' => '173',
                    'language_code' => 'fr',
                    'release' => 'first-chapter',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://lorcanajson.org/files/current/fr/allCards.json.zip',
                        'organization' => 'LorcanaJSON',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://web.tcg.online/fr/lorcana/cards?set=TFC',
                        'organization' => 'TCG Online',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'lorcana-first-chapter-fr-173-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Capitaine Crochet']]],
                            'subtitle' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Capitaine du Jolly Roger']],
                            ],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'fr',
                                        'text' => "“C'est magnifique Monsieur Mouche, on va faire\nd'une pierre quatre coups.”",
                                    ],
                                ],
                            ],
                            'classifications' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'Storyborn'],
                                    ['language_code' => 'fr', 'text' => 'Méchant'],
                                    ['language_code' => 'fr', 'text' => 'Pirate'],
                                    ['language_code' => 'fr', 'text' => 'Capitaine'],
                                ],
                            ],
                            'lore' => ['status' => 'known', 'value' => 1],
                            'inks' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Acier']]],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '4']]],
                            'willpower' => ['status' => 'known', 'value' => 4],
                            'strength' => ['status' => 'known', 'value' => 3],
                            'inkable' => ['status' => 'known', 'value' => false],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Personnage']]],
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
                                                'text' => "DOUBLEZ LES CHARGES ! Lorsque vous jouez ce\npersonnage, vous pouvez reprendre en main une\ncarte action ALLUMEZ LES MÊCHES ! de votre\ndéfausse.",
                                            ],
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
            'lorcana-first-chapter-fr-178' => [
                'number' => '178',
                'denominator' => '204',
                'rarity' => 'Légendaire',
                'name' => 'Gantu',
                'artist' => 'Luis Huerta',
                'card' => 'lorcana-178',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'lorcanajson',
                    'identifier' => '178',
                    'language_code' => 'fr',
                    'release' => 'first-chapter',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://lorcanajson.org/files/current/fr/allCards.json.zip',
                        'organization' => 'LorcanaJSON',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://web.tcg.online/fr/lorcana/cards?set=TFC',
                        'organization' => 'TCG Online',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'lorcana-first-chapter-fr-178-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Gantu']]],
                            'subtitle' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Capitaine de la Fédération Galactique']],
                            ],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'fr',
                                        'text' => "“Alors, détends-toi, profite du voyage… et au cas\noù il te viendrait des idées…”",
                                    ],
                                ],
                            ],
                            'classifications' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'Storyborn'],
                                    ['language_code' => 'fr', 'text' => 'Alien'],
                                    ['language_code' => 'fr', 'text' => 'Capitaine'],
                                ],
                            ],
                            'lore' => ['status' => 'known', 'value' => 2],
                            'inks' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Acier']]],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '8']]],
                            'willpower' => ['status' => 'known', 'value' => 6],
                            'strength' => ['status' => 'known', 'value' => 6],
                            'inkable' => ['status' => 'known', 'value' => true],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Personnage']]],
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
                                                'text' => "EN ÉTAT D'ARRESTATION Les personnages\ncoûtant 2 ou moins ne peuvent pas défier vos\npersonnages.",
                                            ],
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
            'lorcana-first-chapter-fr-196' => [
                'number' => '196',
                'denominator' => '204',
                'rarity' => 'Commune',
                'name' => 'Déchiqueté',
                'artist' => 'Grace Tran',
                'card' => 'lorcana-196',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'lorcanajson',
                    'identifier' => '196',
                    'language_code' => 'fr',
                    'release' => 'first-chapter',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://lorcanajson.org/files/current/fr/allCards.json.zip',
                        'organization' => 'LorcanaJSON',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://web.tcg.online/fr/lorcana/cards?set=TFC',
                        'organization' => 'TCG Online',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'lorcana-first-chapter-fr-196-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Déchiqueté']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Personne ne pique une colère comme la Bête.']],
                            ],
                            'inkable' => ['status' => 'known', 'value' => true],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '2']]],
                            'inks' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Acier']]],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Action']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'fr', 'text' => 'Choisissez un objet et bannissez-le.']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'lorcana-first-chapter-fr-214' => [
                'number' => '214',
                'denominator' => '204',
                'rarity' => 'Enchantée',
                'name' => 'Belle',
                'artist' => 'Valerio Buonfantino',
                'card' => 'lorcana-214',
                'traits' => ['finish' => 'Inkwash Foil'],
                'source_identity' => [
                    'provider' => 'lorcanajson',
                    'identifier' => '214',
                    'language_code' => 'fr',
                    'release' => 'first-chapter',
                    'finish' => 'foil',
                ],
                'sources' => [
                    [
                        'url' => 'https://lorcanajson.org/files/current/fr/allCards.json.zip',
                        'organization' => 'LorcanaJSON',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://web.tcg.online/fr/lorcana/cards?set=TFC',
                        'organization' => 'TCG Online',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://disneylorcana.com/en/news/2023/08/enchanted-reveal/',
                        'organization' => 'Ravensburger',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['field' => 'finish'],
                    ],
                ],
                'images' => ['front' => 'lorcana-first-chapter-fr-214-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Belle']]],
                            'subtitle' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Étrange demoiselle']]],
                            'flavor_text' => ['status' => 'absent'],
                            'classifications' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'Storyborn'],
                                    ['language_code' => 'fr', 'text' => 'Héros'],
                                    ['language_code' => 'fr', 'text' => 'Princesse'],
                                ],
                            ],
                            'lore' => ['status' => 'known', 'value' => 1],
                            'inks' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Saphir']]],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '4']]],
                            'willpower' => ['status' => 'known', 'value' => 4],
                            'strength' => ['status' => 'known', 'value' => 2],
                            'inkable' => ['status' => 'known', 'value' => true],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Personnage']]],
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
                                                'text' => "LIRE UN LIVRE Durant votre tour, vous pouvez encrer une\ncarte supplémentaire.",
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
                                                'text' => "MON PASSAGE PRÉFÉRÉ ! Tant que vous avez 10 cartes ou\nplus dans votre réserve d'encre, ce personnage gagne +4 ◊.",
                                            ],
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
            'lorcana-first-chapter-fr-51' => [
                'number' => '51',
                'denominator' => '204',
                'rarity' => 'Très Rare',
                'name' => 'Mickey Mouse',
                'artist' => 'Nicholas Kole',
                'card' => 'lorcana-51',
                'group' => 'tfc-mickey-wayward-sorcerer',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'lorcanajson',
                    'identifier' => '51',
                    'language_code' => 'fr',
                    'release' => 'first-chapter',
                    'illustration' => 'standard',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://lorcanajson.org/files/current/fr/allCards.json.zip',
                        'organization' => 'LorcanaJSON',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://cardaround.fr/encyclopedie/lorcana/impressions/lc-0051',
                        'organization' => 'CardAround',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'lorcana-first-chapter-fr-51-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Mickey Mouse']]],
                            'subtitle' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Sorcier renégat']]],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Les problèmes ? Il les balaie !']],
                            ],
                            'classifications' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'Dreamborn'],
                                    ['language_code' => 'fr', 'text' => 'Mage'],
                                ],
                            ],
                            'lore' => ['status' => 'known', 'value' => 2],
                            'inks' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Améthyste']]],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '4']]],
                            'willpower' => ['status' => 'known', 'value' => 4],
                            'strength' => ['status' => 'known', 'value' => 3],
                            'inkable' => ['status' => 'known', 'value' => true],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Personnage']]],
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
                                                'text' => "ANIMER LES BALAIS Les personnages Balai vous coûtent\n1 ⬡ de moins à jouer.",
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
                                                'text' => "TRAVAILLEUR INFATIGABLE Si l'un de vos personnages\nBalai est banni via un défi, vous pouvez le reprendre en\nmain.",
                                            ],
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
            'lorcana-first-chapter-fr-208' => [
                'number' => '208',
                'denominator' => '204',
                'rarity' => 'Enchantée',
                'name' => 'Mickey Mouse',
                'artist' => 'Cam Kendell',
                'card' => 'lorcana-51',
                'group' => 'tfc-mickey-wayward-sorcerer',
                'traits' => ['finish' => 'Inkwash Foil'],
                'source_identity' => [
                    'provider' => 'lorcanajson',
                    'identifier' => '208',
                    'language_code' => 'fr',
                    'release' => 'first-chapter',
                    'illustration' => 'enchanted',
                    'finish' => 'foil',
                ],
                'sources' => [
                    [
                        'url' => 'https://lorcanajson.org/files/current/fr/allCards.json.zip',
                        'organization' => 'LorcanaJSON',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://cardaround.fr/encyclopedie/lorcana/impressions/lc-0208',
                        'organization' => 'CardAround',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://disneylorcana.com/en/news/2023/08/enchanted-reveal/',
                        'organization' => 'Ravensburger',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['field' => 'finish'],
                    ],
                ],
                'images' => ['front' => 'lorcana-first-chapter-fr-208-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Mickey Mouse']]],
                            'subtitle' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Sorcier renégat']]],
                            'flavor_text' => ['status' => 'absent'],
                            'classifications' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'Dreamborn'],
                                    ['language_code' => 'fr', 'text' => 'Mage'],
                                ],
                            ],
                            'lore' => ['status' => 'known', 'value' => 2],
                            'inks' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Améthyste']]],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '4']]],
                            'willpower' => ['status' => 'known', 'value' => 4],
                            'strength' => ['status' => 'known', 'value' => 3],
                            'inkable' => ['status' => 'known', 'value' => true],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Personnage']]],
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
                                                'text' => "ANIMER LES BALAIS Les personnages Balai vous coûtent\n1 ⬡ de moins à jouer.",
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
                                                'text' => "TRAVAILLEUR INFATIGABLE Si l'un de vos personnages\nBalai est banni via un défi, vous pouvez le reprendre\nen main.",
                                            ],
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
        'parent' => ['lorcana', 'international', 'first-chapter', 'de'],
        'definitions' => [
            'lorcana-1' => $sharedDefinitions['lorcana-1'],
            'lorcana-28' => $sharedDefinitions['lorcana-28'],
            'lorcana-166' => $sharedDefinitions['lorcana-166'],
        ],
        'printings' => [
            'lorcana-first-chapter-de-1' => [
                'number' => '1',
                'denominator' => '204',
                'rarity' => 'Ungewöhnlich',
                'name' => 'Arielle',
                'artist' => 'Matthew Robert Davies',
                'card' => 'lorcana-1',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'lorcanajson',
                    'identifier' => '1',
                    'language_code' => 'de',
                    'release' => 'first-chapter',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://lorcanajson.org/files/current/de/allCards.json.zip',
                        'organization' => 'LorcanaJSON',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://web.tcg.online/de/lorcana/cards?set=TFC',
                        'organization' => 'TCG Online',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'lorcana-first-chapter-de-1-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'de', 'text' => 'Arielle']]],
                            'subtitle' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'de', 'text' => 'Auf menschlichen Beinen']],
                            ],
                            'flavor_text' => ['status' => 'known', 'value' => [['language_code' => 'de', 'text' => '„…“']]],
                            'classifications' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'de', 'text' => 'Sagengestalt'],
                                    ['language_code' => 'de', 'text' => 'Heldin'],
                                    ['language_code' => 'de', 'text' => 'Prinzessin'],
                                ],
                            ],
                            'lore' => ['status' => 'known', 'value' => 2],
                            'inks' => ['status' => 'known', 'value' => [['language_code' => 'de', 'text' => 'Bernstein']]],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '4']]],
                            'willpower' => ['status' => 'known', 'value' => 4],
                            'strength' => ['status' => 'known', 'value' => 3],
                            'inkable' => ['status' => 'known', 'value' => true],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'de', 'text' => 'Charakter']]],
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
                                                'text' => "VERSTUMMT Dieser Charakter kann nicht ⟳,\num Lieder zu singen.",
                                            ],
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
            'lorcana-first-chapter-de-28' => [
                'number' => '28',
                'denominator' => '204',
                'rarity' => 'Gewöhnlich',
                'name' => 'Heilendes Leuchten',
                'artist' => 'Philipp Kruse',
                'card' => 'lorcana-28',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'lorcanajson',
                    'identifier' => '28',
                    'language_code' => 'de',
                    'release' => 'first-chapter',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://lorcanajson.org/files/current/de/allCards.json.zip',
                        'organization' => 'LorcanaJSON',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://web.tcg.online/de/lorcana/cards?set=TFC',
                        'organization' => 'TCG Online',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'lorcana-first-chapter-de-28-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'de', 'text' => 'Heilendes Leuchten']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'de', 'text' => '„Dreh jetzt nur nicht durch!“ — Rapunzel']],
                            ],
                            'inkable' => ['status' => 'known', 'value' => true],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '1']]],
                            'inks' => ['status' => 'known', 'value' => [['language_code' => 'de', 'text' => 'Bernstein']]],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'de', 'text' => 'Aktion']]],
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
                                                'text' => "Entferne bis zu 2 Schaden von einem Charakter deiner\nWahl.",
                                            ],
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
            'lorcana-first-chapter-de-166' => [
                'number' => '166',
                'denominator' => '204',
                'rarity' => 'Ungewöhnlich',
                'name' => 'Kokosnusskorb',
                'artist' => 'Milica Celikovic',
                'card' => 'lorcana-166',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'lorcanajson',
                    'identifier' => '166',
                    'language_code' => 'de',
                    'release' => 'first-chapter',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://lorcanajson.org/files/current/de/allCards.json.zip',
                        'organization' => 'LorcanaJSON',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://web.tcg.online/de/lorcana/cards?set=TFC',
                        'organization' => 'TCG Online',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'lorcana-first-chapter-de-166-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'de', 'text' => 'Kokosnusskorb']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'de',
                                        'text' => "Die Kokosnuss ist ein vielseitiges Geschenk der Götter, aus\ndem man fast alles herstellen kann — auch Körbe, um mehr\nKokosnüsse zu transportieren.",
                                    ],
                                ],
                            ],
                            'inkable' => ['status' => 'known', 'value' => true],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '2']]],
                            'inks' => ['status' => 'known', 'value' => [['language_code' => 'de', 'text' => 'Saphir']]],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'de', 'text' => 'Gegenstand']]],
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
                                                'text' => "DENK NUR AN DIE KOKOSNUSS Jedes Mal, wenn du einen\nCharakter ausspielst, darfst du bis zu 2 Schaden von einem\nCharakter deiner Wahl entfernen.",
                                            ],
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
        'parent' => ['lorcana', 'international', 'into-the-inklands', 'it'],
        'definitions' => [
            'lorcana-433' => [
                'name' => 'Baloo',
                'subtitle' => 'von Bruinwald XIII',
                'fields' => [
                    'category' => 'Character',
                    'inks' => ['Amber'],
                    'cost' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '3']],
                    'inkable' => false,
                    'classifications' => ['Dreamborn', 'Hero'],
                    'strength' => 0,
                    'willpower' => 3,
                    'lore' => 1,
                ],
                'abilities' => [
                    'text-1' => [
                        'kind' => 'ability',
                        'reference_text' => "Bodyguard (This character may enter play exerted.\nAn opposing character who challenges one of your\ncharacters must choose one with Bodyguard if able.)",
                    ],
                    'text-2' => [
                        'kind' => 'ability',
                        'reference_text' => "LET'S MAKE LIKE A TREE When this character is\nbanished, gain 2 lore.",
                    ],
                ],
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://lorcanajson.org/files/current/en/allCards.json.zip',
                        'organization' => 'LorcanaJSON',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
            ],
            'lorcana-461' => [
                'name' => 'Boss\'s Orders',
                'fields' => [
                    'category' => 'Action',
                    'inks' => ['Amber'],
                    'cost' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '1']],
                    'inkable' => true,
                ],
                'reference_flavor_text' => "“Snoops! I know you can look harder! Find me that lore!”\n—Madame Medusa",
                'abilities' => [
                    'text-1' => [
                        'kind' => 'ability',
                        'reference_text' => "Chosen character gains Support this turn. (Whenever they\nquest, you may add their ¤ to another chosen character's\n¤ this turn.)",
                    ],
                ],
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://lorcanajson.org/files/current/en/allCards.json.zip',
                        'organization' => 'LorcanaJSON',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
            ],
            'lorcana-502' => [
                'name' => 'Forbidden Mountain',
                'subtitle' => 'Maleficent\'s Castle',
                'fields' => [
                    'category' => 'Location',
                    'inks' => ['Amethyst'],
                    'cost' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '2']],
                    'inkable' => true,
                    'willpower' => 6,
                    'lore' => 1,
                ],
                'reference_flavor_text' => "An eerie quiet surrounds the castle—but beware of the dangerous\noccupant within.",
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://lorcanajson.org/files/current/en/allCards.json.zip',
                        'organization' => 'LorcanaJSON',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
            ],
        ],
        'printings' => [
            'lorcana-into-the-inklands-it-433' => [
                'number' => '1',
                'denominator' => '204',
                'rarity' => 'Rara',
                'name' => 'Baloo',
                'artist' => 'Cam Kendell',
                'card' => 'lorcana-433',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'lorcanajson',
                    'identifier' => '433',
                    'language_code' => 'it',
                    'release' => 'into-the-inklands',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://lorcanajson.org/files/current/it/allCards.json.zip',
                        'organization' => 'LorcanaJSON',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://web.tcg.online/it/lorcana/cards?set=ITI',
                        'organization' => 'TCG Online',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'lorcana-into-the-inklands-it-433-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'it', 'text' => 'Baloo']]],
                            'subtitle' => ['status' => 'known', 'value' => [['language_code' => 'it', 'text' => 'Von Bruinwald XIII']]],
                            'flavor_text' => ['status' => 'absent'],
                            'classifications' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'it', 'text' => 'Immaginato'],
                                    ['language_code' => 'it', 'text' => 'Eroe'],
                                ],
                            ],
                            'lore' => ['status' => 'known', 'value' => 1],
                            'inks' => ['status' => 'known', 'value' => [['language_code' => 'it', 'text' => 'Ambra']]],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '3']]],
                            'willpower' => ['status' => 'known', 'value' => 3],
                            'strength' => ['status' => 'known', 'value' => 0],
                            'inkable' => ['status' => 'known', 'value' => false],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'it', 'text' => 'Personaggio']]],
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
                                                'text' => "Guardiano (Questo personaggio può entrare in gioco\nimpegnato. Un personaggio avversario che sfida\nuno dei tuoi personaggi deve sceglierne uno con\nGuardiano, se possibile.)",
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
                                                'text' => "ALLONTANIAMOCI, SVELTI! Quando questo\npersonaggio viene esiliato, ottieni 2 leggenda.",
                                            ],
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
            'lorcana-into-the-inklands-it-461' => [
                'number' => '25',
                'denominator' => '204',
                'rarity' => 'Comune',
                'name' => 'Ordini del Boss',
                'artist' => 'Zuzana Sokolova / Livio Cacciatore',
                'card' => 'lorcana-461',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'lorcanajson',
                    'identifier' => '461',
                    'language_code' => 'it',
                    'release' => 'into-the-inklands',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://lorcanajson.org/files/current/it/allCards.json.zip',
                        'organization' => 'LorcanaJSON',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://web.tcg.online/it/lorcana/cards?set=ITI',
                        'organization' => 'TCG Online',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'lorcana-into-the-inklands-it-461-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'it', 'text' => 'Ordini del Boss']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'it',
                                        'text' => "“Snoops! So che puoi cercare meglio! Trovami quella leggenda!”\n—Madame Medusa",
                                    ],
                                ],
                            ],
                            'inkable' => ['status' => 'known', 'value' => true],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '1']]],
                            'inks' => ['status' => 'known', 'value' => [['language_code' => 'it', 'text' => 'Ambra']]],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'it', 'text' => 'Azione']]],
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
                                                'text' => "Un personaggio a tua scelta ottiene Aiutante per questo turno.\n(Ogni volta che va all'avventura, puoi aggiungere la sua ¤ alla\n¤ di un altro personaggio a tua scelta per questo turno.)",
                                            ],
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
            'lorcana-into-the-inklands-it-502' => [
                'number' => '66',
                'denominator' => '204',
                'rarity' => 'Comune',
                'name' => 'Montagna Proibita',
                'artist' => 'Jimmy Lo',
                'card' => 'lorcana-502',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'lorcanajson',
                    'identifier' => '502',
                    'language_code' => 'it',
                    'release' => 'into-the-inklands',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://lorcanajson.org/files/current/it/allCards.json.zip',
                        'organization' => 'LorcanaJSON',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://web.tcg.online/it/lorcana/cards?set=ITI',
                        'organization' => 'TCG Online',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'lorcana-into-the-inklands-it-502-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'it', 'text' => 'Montagna Proibita']]],
                            'subtitle' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'it', 'text' => 'Castello di Malefica']],
                            ],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [
                                    [
                                        'language_code' => 'it',
                                        'text' => "Una calma inquietante circonda il castello, ma fate attenzione alla\npericolosa inquilina al suo interno.",
                                    ],
                                ],
                            ],
                            'lore' => ['status' => 'known', 'value' => 1],
                            'inks' => ['status' => 'known', 'value' => [['language_code' => 'it', 'text' => 'Ametista']]],
                            'willpower' => ['status' => 'known', 'value' => 6],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '2']]],
                            'inkable' => ['status' => 'known', 'value' => true],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'it', 'text' => 'Luogo']]],
                        ],
                        'blocks' => ['status' => 'absent'],
                    ],
                ],
            ],
        ],
    ],
    [
        'parent' => ['lorcana', 'international', 'rise-of-the-floodborn', 'ja'],
        'definitions' => [
            'lorcana-301' => [
                'name' => 'Lucifer',
                'subtitle' => 'Cunning Cat',
                'fields' => [
                    'category' => 'Character',
                    'inks' => ['Emerald'],
                    'cost' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '5']],
                    'inkable' => false,
                    'classifications' => ['Storyborn', 'Ally'],
                    'strength' => 2,
                    'willpower' => 2,
                    'lore' => 2,
                ],
                'reference_flavor_text' => "“There must be something good about him.”\n—Cinderella",
                'abilities' => [
                    'text-1' => [
                        'kind' => 'ability',
                        'reference_text' => "MOUSE CATCHER When you play this character,\neach opponent chooses and discards either 2\ncards or 1 action card.",
                    ],
                ],
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://lorcanajson.org/files/current/en/allCards.json.zip',
                        'organization' => 'LorcanaJSON',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
            ],
        ],
        'printings' => [
            'lorcana-rise-of-the-floodborn-ja-2-85' => [
                'number' => '85',
                'denominator' => '204',
                'rarity' => 'Rare',
                'name' => 'ルシファー',
                'artist' => 'Isabella Ceravolo',
                'card' => 'lorcana-301',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'takara-tomy',
                    'identifier' => '2-85',
                    'language_code' => 'ja',
                    'release' => 'rise-of-the-floodborn',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://www.takaratomy.co.jp/products/disneylorcana/news/products/77194/',
                        'organization' => 'Takara Tomy',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'lorcana-rise-of-the-floodborn-ja-2-85-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'ja', 'text' => 'ルシファー']]],
                            'subtitle' => ['status' => 'known', 'value' => [['language_code' => 'ja', 'text' => 'ずるがしこい猫']]],
                            'flavor_text' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'ja', 'text' => "「悪者にも一つくらいいいところはあるわ」\n― シンデレラ"]],
                            ],
                            'classifications' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'ja', 'text' => 'ストーリーボーン'], ['language_code' => 'ja', 'text' => '仲間']],
                            ],
                            'lore' => ['status' => 'known', 'value' => 2],
                            'inks' => ['status' => 'known', 'value' => [['language_code' => 'ja', 'text' => 'Emerald']]],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '5']]],
                            'willpower' => ['status' => 'known', 'value' => 2],
                            'strength' => ['status' => 'known', 'value' => 2],
                            'inkable' => ['status' => 'known', 'value' => false],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'ja', 'text' => 'キャラクター']]],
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
                                                'text' => 'ネズミ狩り このキャラクターをプレイしたとき、各対戦相手はアクション・カードを1枚選んで捨てないかぎり、カードを2枚選んで捨てる。',
                                            ],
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
        'parent' => ['lorcana', 'international', 'into-the-inklands', 'ja'],
        'definitions' => [
            'lorcana-556' => [
                'name' => 'Peter Pan',
                'subtitle' => 'Pirate\'s Bane',
                'fields' => [
                    'category' => 'Character',
                    'inks' => ['Ruby'],
                    'cost' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '6']],
                    'inkable' => true,
                    'classifications' => ['Floodborn', 'Hero'],
                    'strength' => 4,
                    'willpower' => 5,
                    'lore' => 2,
                ],
                'abilities' => [
                    'text-1' => [
                        'kind' => 'ability',
                        'reference_text' => "Shift 4 (You may pay 4 ⬡ to play this on top of one of your\ncharacters named Peter Pan.)",
                    ],
                    'text-2' => [
                        'kind' => 'ability',
                        'reference_text' => "Evasive (Only characters with Evasive can challenge this\ncharacter.)",
                    ],
                    'text-3' => [
                        'kind' => 'ability',
                        'reference_text' => "YOU'RE NEXT! Whenever he challenges a Pirate character,\nthis character takes no damage from the challenge.",
                    ],
                ],
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://lorcanajson.org/files/current/en/allCards.json.zip',
                        'organization' => 'LorcanaJSON',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
            ],
        ],
        'printings' => [
            'lorcana-into-the-inklands-ja-3-120' => [
                'number' => '120',
                'denominator' => '204',
                'rarity' => 'Rare',
                'name' => 'ピーター・パン',
                'artist' => 'Simone Buonfantino',
                'card' => 'lorcana-556',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'takara-tomy',
                    'identifier' => '3-120',
                    'language_code' => 'ja',
                    'release' => 'into-the-inklands',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://www.takaratomy.co.jp/products/disneylorcana/news/products/77194/',
                        'organization' => 'Takara Tomy',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'lorcana-into-the-inklands-ja-3-120-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'ja', 'text' => 'ピーター・パン']]],
                            'subtitle' => ['status' => 'known', 'value' => [['language_code' => 'ja', 'text' => '海賊たちの天敵']]],
                            'flavor_text' => ['status' => 'absent'],
                            'classifications' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'ja', 'text' => 'フラッドボーン'],
                                    ['language_code' => 'ja', 'text' => 'ヒーロー'],
                                ],
                            ],
                            'lore' => ['status' => 'known', 'value' => 2],
                            'inks' => ['status' => 'known', 'value' => [['language_code' => 'ja', 'text' => 'Ruby']]],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '6']]],
                            'willpower' => ['status' => 'known', 'value' => 5],
                            'strength' => ['status' => 'known', 'value' => 4],
                            'inkable' => ['status' => 'known', 'value' => true],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'ja', 'text' => 'キャラクター']]],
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
                                            ['language_code' => 'ja', 'text' => '変身4（4⬡を支払うことであなたの《ピーター・パン》の上にこのカードをプレイしてもよい。）'],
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
                                        'value' => [['language_code' => 'ja', 'text' => '回避（このキャラクターには回避を持つキャラクターだけがチャレンジできる。）']],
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
                                                'language_code' => 'ja',
                                                'text' => '次はお前だ！ このキャラクターが海賊・キャラクター1体にチャレンジするたび、これはそのチャレンジによってダメージを受けない。',
                                            ],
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
        'parent' => ['lorcana', 'international', 'reign-of-jafar', 'ja'],
        'definitions' => [
            'lorcana-1542' => [
                'name' => 'John Silver',
                'subtitle' => 'Vengeful Pirate',
                'fields' => [
                    'category' => 'Character',
                    'inks' => ['Emerald', 'Steel'],
                    'cost' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '8']],
                    'inkable' => true,
                    'classifications' => ['Storyborn', 'Villain', 'Alien', 'Pirate', 'Captain'],
                    'strength' => 6,
                    'willpower' => 4,
                    'lore' => 2,
                ],
                'abilities' => [
                    'text-1' => [
                        'kind' => 'ability',
                        'reference_text' => "DRAWN TO A FIGHT If an opposing character took damage\nthis turn, you pay 2 ⬡ less to play this character.",
                    ],
                    'text-2' => [
                        'kind' => 'ability',
                        'reference_text' => 'Resist +1 (Damage dealt to this character is reduced by 1.)',
                    ],
                    'text-3' => [
                        'kind' => 'ability',
                        'reference_text' => "I AIN'T GONE SOFT! Whenever you play an action that isn't a\nsong, you may deal 1 damage to chosen character.",
                    ],
                ],
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://lorcanajson.org/files/current/en/allCards.json.zip',
                        'organization' => 'LorcanaJSON',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
            ],
        ],
        'printings' => [
            'lorcana-reign-of-jafar-ja-7-109' => [
                'number' => '109',
                'denominator' => '204',
                'rarity' => 'Rare',
                'name' => 'ジョン・シルバー',
                'artist' => 'Nicholas Kole',
                'card' => 'lorcana-1542',
                'traits' => ['finish' => 'Standard'],
                'source_identity' => [
                    'provider' => 'takara-tomy',
                    'identifier' => '7-109',
                    'language_code' => 'ja',
                    'release' => 'reign-of-jafar',
                    'finish' => 'regular',
                ],
                'sources' => [
                    [
                        'url' => 'https://www.takaratomy.co.jp/products/disneylorcana/news/products/77194/',
                        'organization' => 'Takara Tomy',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'lorcana-reign-of-jafar-ja-7-109-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'ja', 'text' => 'ジョン・シルバー']]],
                            'subtitle' => ['status' => 'known', 'value' => [['language_code' => 'ja', 'text' => '執念深い海賊']]],
                            'flavor_text' => ['status' => 'absent'],
                            'classifications' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'ja', 'text' => 'ストーリーボーン'],
                                    ['language_code' => 'ja', 'text' => 'ヴィランズ'],
                                    ['language_code' => 'ja', 'text' => 'エイリアン'],
                                    ['language_code' => 'ja', 'text' => '海賊'],
                                    ['language_code' => 'ja', 'text' => 'キャプテン'],
                                ],
                            ],
                            'lore' => ['status' => 'known', 'value' => 2],
                            'inks' => ['status' => 'known', 'value' => [['language_code' => 'ja', 'text' => 'Emerald-Steel']]],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '8']]],
                            'willpower' => ['status' => 'known', 'value' => 4],
                            'strength' => ['status' => 'known', 'value' => 6],
                            'inkable' => ['status' => 'known', 'value' => true],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'ja', 'text' => 'キャラクター']]],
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
                                                'text' => '荒事のお誘い このターンに対戦相手のキャラクターがダメージを受けていたなら、このキャラクターをプレイするコストの支払いは2⬡減る。',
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
                                        'value' => [['language_code' => 'ja', 'text' => '耐久+1（このキャラクターに与えられるダメージは1減る。）']],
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
                                                'language_code' => 'ja',
                                                'text' => '俺ァ甘くなったわけじゃねェ！ あなたが歌ではないアクションをプレイするたび、キャラクター1体を選び、1ダメージを与えてもよい。',
                                            ],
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
        'parent' => ['lorcana', 'international', 'first-chapter', 'zh-Hans'],
        'definitions' => [
            'lorcana-51' => $sharedDefinitions['lorcana-51'],
        ],
        'printings' => [
            'lorcana-first-chapter-zh-hans-1-208-zh' => [
                'number' => '208',
                'denominator' => '204',
                'rarity' => 'Enchanted',
                'name' => '米奇',
                'artist' => 'Cam Kendell',
                'card' => 'lorcana-51',
                'group' => 'tfc-mickey-wayward-sorcerer',
                'traits' => ['finish' => 'Foil'],
                'source_identity' => [
                    'provider' => 'panda-online',
                    'identifier' => '1-208-ZH',
                    'language_code' => 'zh-Hans',
                    'release' => 'first-chapter',
                    'illustration' => 'enchanted',
                    'finish' => 'foil',
                ],
                'sources' => [
                    [
                        'url' => 'https://www.disneylorcana.com/zh-CN/product/the-first-chapter',
                        'organization' => 'Ravensburger',
                        'kind' => 'publisher',
                        'accessed_on' => '2026-12-01',
                    ],
                    [
                        'url' => 'https://www.pokemoncard.com.cn/products/disney-lorcana-tcg-s-chinese-1st-chapter-enchanted-mickey-wayward-sorcerer-208-204',
                        'organization' => 'Panda Online',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                    ],
                ],
                'images' => ['front' => 'lorcana-first-chapter-zh-hans-1-208-zh-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'zh-Hans', 'text' => '米奇']]],
                            'subtitle' => ['status' => 'known', 'value' => [['language_code' => 'zh-Hans', 'text' => '任性的巫师']]],
                            'flavor_text' => ['status' => 'absent'],
                            'classifications' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'zh-Hans', 'text' => '幻梦源形'],
                                    ['language_code' => 'zh-Hans', 'text' => '巫师'],
                                ],
                            ],
                            'lore' => ['status' => 'known', 'value' => 2],
                            'inks' => ['status' => 'known', 'value' => [['language_code' => 'zh-Hans', 'text' => '紫晶']]],
                            'willpower' => ['status' => 'known', 'value' => 4],
                            'strength' => ['status' => 'known', 'value' => 3],
                            'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => 'Ink', 'quantity' => '4']]],
                            'inkable' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'zh-Hans', 'text' => '角色']]],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'ability',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'zh-Hans', 'text' => '你少支付1⬡来打出扫帚角色。']],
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
                                            ['language_code' => 'zh-Hans', 'text' => '每当你的一个扫帚角色在挑战中(包括发起和受到挑战)被驱逐时，你可以将那张卡移回你手上。'],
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
