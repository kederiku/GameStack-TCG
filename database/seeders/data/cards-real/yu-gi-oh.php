<?php

// Définitions mécaniques réutilisées dans plusieurs éditions de ce jeu.
$sharedDefinitions = [
    'yu-gi-oh-001' => [
        'name' => 'Blackwing - Vata the Emblem of Wandering',
        'fields' => [
            'category' => 'Monster',
            'attribute' => 'DARK',
            'types' => ['Winged Beast', 'Tuner', 'Effect'],
            'level' => 2,
            'atk' => '800',
            'def' => '0',
        ],
        'abilities' => [
            'text-1' => [
                'kind' => 'effect',
                'reference_text' => 'If you control a "Blackwing" monster other than "Blackwing - Vata the Emblem of Wandering", you can Special Summon this card (from your hand). You can only Special Summon "Blackwing - Vata the Emblem of Wandering" once per turn this way. During your Main Phase: You can send this card on the field to the GY along with 1 or more non-Tuner "Blackwing" monsters from your Deck, so that the total Levels sent equal exactly 8, and if you do, Special Summon 1 "Black-Winged Dragon" from your Extra Deck, also you cannot Special Summon monsters from the Extra Deck for the rest of this turn, except DARK monsters. You can only use this effect of "Blackwing - Vata the Emblem of Wandering" once per turn.',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://ygoprodeck.com/card/blackwing-vata-the-emblem-of-wandering-13281',
                'organization' => 'YGOPRODeck',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
            ],
        ],
    ],
    'yu-gi-oh-053' => [
        'name' => 'Branded Regained',
        'fields' => ['category' => 'Continuous Spell'],
        'abilities' => [
            'text-1' => [
                'kind' => 'effect',
                'reference_text' => 'If a LIGHT or DARK monster(s) is banished (except during the Damage Step): You can target 1 of those monsters; place that monster on the bottom of the Deck, and if you do, draw 1 card. You can only use this effect of "Branded Regained" once per turn. Once per turn, if your opponent Normal or Special Summons a monster (except during the Damage Step): You can target 1 "Bystial" monster in your GY; Special Summon it. You can only activate this effect of "Branded Regained" once per Chain.',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://ygoprodeck.com/card/branded-regained-13372',
                'organization' => 'YGOPRODeck',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
            ],
        ],
    ],
    'yu-gi-oh-006' => [
        'name' => 'Bystial Magnamhut',
        'fields' => [
            'category' => 'Monster',
            'attribute' => 'DARK',
            'types' => ['Dragon', 'Effect'],
            'level' => 6,
            'atk' => '2500',
            'def' => '2000',
        ],
        'abilities' => [
            'text-1' => [
                'kind' => 'effect',
                'reference_text' => 'You can target 1 LIGHT or DARK monster in either GY; banish it, and if you do, Special Summon this card from your hand. This is a Quick Effect if your opponent controls a monster. If this card is Special Summoned: You can activate this effect; during the End Phase of this turn, add 1 Dragon monster from your Deck or GY to your hand, except "Bystial Magnamhut". You can only use each effect of "Bystial Magnamhut" once per turn.',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://ygoprodeck.com/card/bystial-magnamhut-13361',
                'organization' => 'YGOPRODeck',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
            ],
        ],
    ],
    'yu-gi-oh-010' => [
        'name' => 'The Bystial Alba Los',
        'fields' => [
            'category' => 'Monster',
            'attribute' => 'LIGHT',
            'types' => ['Dragon', 'Effect'],
            'level' => 12,
            'atk' => '3500',
            'def' => '3500',
        ],
        'abilities' => [
            'text-1' => [
                'kind' => 'effect',
                'reference_text' => 'Cannot be Normal Summoned/Set. Must be Special Summoned (from your hand or GY) by Tributing 2 "Bystial" monsters. While this card, Summoned this way, is in the Monster Zone, negate the effects of all face-up Ritual, Fusion, Synchro, Xyz, and Link Monsters on the field. If this face-up card in its owner\'s control leaves the field because of an opponent\'s card effect: You can banish all face-down cards in the Extra Decks, face-up, until your opponent\'s End Phase.',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://ygoprodeck.com/card/the-bystial-alba-los-13376',
                'organization' => 'YGOPRODeck',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
            ],
        ],
    ],
    'yu-gi-oh-011' => [
        'name' => 'Blazing Cartesia, the Virtuous',
        'fields' => [
            'category' => 'Monster',
            'attribute' => 'LIGHT',
            'types' => ['Spellcaster', 'Tuner', 'Effect'],
            'level' => 4,
            'atk' => '1500',
            'def' => '1500',
        ],
        'abilities' => [
            'text-1' => [
                'kind' => 'effect',
                'reference_text' => 'If you control "Fallen of Albaz" or it is in your GY: You can Special Summon this card from your hand. During the Main Phase (Quick Effect): You can Fusion Summon 1 Level 8 or higher Fusion Monster from your Extra Deck, using monsters from your hand or field as material. During the End Phase, if a Fusion Monster(s) was sent to your GY this turn: You can add this card from the GY to your hand. You can only use each effect of "Blazing Cartesia, the Virtuous" once per turn.',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://ygoprodeck.com/card/blazing-cartesia-the-virtuous-13373',
                'organization' => 'YGOPRODeck',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
            ],
        ],
    ],
    'yu-gi-oh-022' => [
        'name' => 'Ignis Phoenix, the Dracoslayer',
        'fields' => [
            'category' => 'Monster',
            'attribute' => 'FIRE',
            'types' => ['Warrior', 'Pendulum', 'Effect'],
            'level' => 4,
            'atk' => '1700',
            'pendulum_scale_left' => 7,
            'pendulum_scale_right' => 7,
            'def' => '1900',
        ],
        'abilities' => [
            'text-1' => [
                'kind' => 'effect',
                'reference_text' => "[ Pendulum Effect ] \nDuring your Main Phase: You can shuffle 1 face-up Pendulum Monster from your Extra Deck into the Deck, then add 1 non-Pendulum \"Dracoslayer\" or \"Igknight\" monster from your Deck to your hand. You can only use this effect of \"Ignis Phoenix, the Dracoslayer\" once per turn.\n\n[ Monster Effect ] \n(This card is always treated as an \"Igknight\" card.)\r\nIf this card on the field is destroyed by battle or card effect: You can Special Summon 1 \"Dracoslayer\" or \"Igknight\" monster from your Deck, except \"Ignis Phoenix, the Dracoslayer\", and if you do, it is treated as a Tuner. You can only use this effect of \"Ignis Phoenix, the Dracoslayer\" once per turn.",
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://ygoprodeck.com/card/ignis-phoenix-the-dracoslayer-13341',
                'organization' => 'YGOPRODeck',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
            ],
        ],
    ],
    'yu-gi-oh-030' => [
        'name' => 'Lady Labrynth of the Silver Castle',
        'fields' => [
            'category' => 'Monster',
            'attribute' => 'DARK',
            'types' => ['Fiend', 'Effect'],
            'level' => 8,
            'atk' => '3000',
            'def' => '2900',
        ],
        'abilities' => [
            'text-1' => [
                'kind' => 'effect',
                'reference_text' => 'While you control a Set card, your opponent cannot target this card with card effects, also it cannot be destroyed by your opponent\'s card effects. You can only use each of the following effects of "Lady Labrynth of the Silver Castle" once per turn. If a "Labrynth" card or effect or a Normal Trap Card was activated this turn, except "Lady Labrynth of the Silver Castle" (Quick Effect): You can Special Summon this card from your hand in Defense Position. When a Normal Trap Card is activated (Quick Effect): You can Set 1 Normal Trap with a different name directly from your Deck.',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://ygoprodeck.com/card/lady-labrynth-of-the-silver-castle-13386',
                'organization' => 'YGOPRODeck',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
            ],
        ],
    ],
    'yu-gi-oh-038' => [
        'name' => 'Prediction Princess Tarotreith',
        'fields' => [
            'category' => 'Monster',
            'attribute' => 'DARK',
            'types' => ['Fairy', 'Ritual', 'Flip', 'Effect'],
            'level' => 9,
            'atk' => '1200',
            'def' => '2700',
        ],
        'abilities' => [
            'text-1' => [
                'kind' => 'effect',
                'reference_text' => "You can Ritual Summon this card with \"Underworld Ritual of Prediction\". Must be Ritual Summoned, or Special Summoned with \"Prediction Princess Tarotrei\". You can only use each effect of \"Prediction Princess Tarotreith\" once per turn. (Quick Effect): You can activate 1 of these effects;\r\n● Flip any number of face-down monsters you control to face-up Defense Position.\r\n● Flip any number of face-up monsters you control to face-down Defense Position.\r\nFLIP: You can Special Summon 1 Flip monster from your Deck in face-down Defense Position.",
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://ygoprodeck.com/card/prediction-princess-tarotreith-13366',
                'organization' => 'YGOPRODeck',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
            ],
        ],
    ],
    'yu-gi-oh-039' => [
        'name' => 'Tearlaments Rulkallos',
        'fields' => [
            'category' => 'Monster',
            'attribute' => 'WATER',
            'types' => ['Aqua', 'Fusion', 'Effect'],
            'level' => 8,
            'atk' => '3000',
            'def' => '2500',
        ],
        'abilities' => [
            'text-1' => [
                'kind' => 'effect',
                'reference_text' => "\"Tearlaments Kitkallos\" + 1 \"Tearlaments\" monster\r\nOther Aqua monsters you control cannot be destroyed by battle. You can only use each of the following effects of \"Tearlaments Rulkallos\" once per turn. When your opponent activates a card or effect that includes an effect that Special Summons a monster(s) (Quick Effect): You can negate the activation, and if you do, destroy it, then, send 1 \"Tearlaments\" card from your hand or face-up field to the GY. If this Fusion Summoned card is sent to the GY by a card effect: You can Special Summon this card.",
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://ygoprodeck.com/card/tearlaments-rulkallos-13300',
                'organization' => 'YGOPRODeck',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
            ],
        ],
    ],
    'yu-gi-oh-042' => [
        'name' => 'Black-Winged Assault Dragon',
        'fields' => [
            'category' => 'Monster',
            'attribute' => 'DARK',
            'types' => ['Dragon', 'Synchro', 'Effect'],
            'level' => 10,
            'atk' => '3200',
            'def' => '2800',
        ],
        'abilities' => [
            'text-1' => [
                'kind' => 'effect',
                'reference_text' => "1 Tuner Synchro Monster + 1+ non-Tuner monsters\r\nMust be either Synchro Summoned, or Special Summoned from your Extra Deck by banishing 1 Tuner Synchro Monster and 1 \"Black-Winged Dragon\" from your face-up field and/or GY. Each time your opponent activates a monster effect, place 1 Black Feather Counter on this card when that effect resolves, and if you do, inflict 700 damage to your opponent. During your opponent's turn (Quick Effect): You can Tribute this card with 4 or more Black Feather Counters on it; destroy all cards on the field.",
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://ygoprodeck.com/card/black-winged-assault-dragon-13275',
                'organization' => 'YGOPRODeck',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
            ],
        ],
    ],
    'yu-gi-oh-045' => [
        'name' => 'Kashtira Shangri-Ira',
        'fields' => [
            'category' => 'Monster',
            'attribute' => 'FIRE',
            'types' => ['Psychic', 'Xyz', 'Effect'],
            'rank' => 7,
            'atk' => '0',
            'def' => '3000',
        ],
        'abilities' => [
            'text-1' => [
                'kind' => 'effect',
                'reference_text' => "2+ Level 7 monsters\r\nDuring each Standby Phase: You can Special Summon 1 \"Kashtira\" monster from your Deck. You can only use the previous effect of \"Kashtira Shangri-Ira\" once per turn. Each time a card(s) your opponent owns and possesses is banished face-down (except during the Damage Step): You can choose 1 unused Main Monster Zone or Spell & Trap Zone; it cannot be used while this monster is face-up on the field. If this card on the field would be destroyed by battle or card effect, you can detach 1 material from this card instead.",
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://ygoprodeck.com/card/kashtira-shangri-ira-13291',
                'organization' => 'YGOPRODeck',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
            ],
        ],
    ],
    'yu-gi-oh-048' => [
        'name' => 'Spright Sprind',
        'fields' => [
            'category' => 'Monster',
            'attribute' => 'FIRE',
            'types' => ['Thunder', 'Link', 'Effect'],
            'link' => 2,
            'atk' => '1400',
            'link_arrows' => ['Top-Right', 'Bottom-Left'],
        ],
        'abilities' => [
            'text-1' => [
                'kind' => 'effect',
                'reference_text' => "2 monsters, including a Level/Rank/Link 2 monster\r\nCannot be used as Link Material the turn it is Link Summoned. You can only use 1 of the following effects of \"Spright Sprind\" per turn, and only once that turn. If this card is Link Summoned: You can send 1 Level 2 monster from your Deck to the GY. If another monster is Special Summoned while this card is on the field (except during the Damage Step): You can detach 1 material from an Xyz Monster you control, then target 1 monster on the field; return it to the hand.",
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://ygoprodeck.com/card/spright-sprind-13397',
                'organization' => 'YGOPRODeck',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
            ],
        ],
    ],
    'yu-gi-oh-050' => [
        'name' => 'Worldsea Dragon Zealantis',
        'fields' => [
            'category' => 'Monster',
            'attribute' => 'WATER',
            'types' => ['Sea Serpent', 'Link', 'Effect'],
            'link' => 4,
            'atk' => '2500',
            'link_arrows' => ['Top', 'Left', 'Right', 'Bottom'],
        ],
        'abilities' => [
            'text-1' => [
                'kind' => 'effect',
                'reference_text' => "1+ Effect Monsters\r\nYou can only control 1 \"Worldsea Dragon Zealantis\". You can only use each of the following effects of \"Worldsea Dragon Zealantis\" once per turn. During your Main Phase: You can banish all monsters on the field, then Special Summon as many monsters as possible that were banished by this effect, to their owners' fields, face-up, or in face-down Defense Position. During the Battle Phase (Quick Effect): You can destroy cards on the field up to the number of co-linked monsters on the field.",
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://ygoprodeck.com/card/worldsea-dragon-zealantis-13379',
                'organization' => 'YGOPRODeck',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
            ],
        ],
    ],
    'yu-gi-oh-054' => [
        'name' => 'Decisive Battle of Golgonda',
        'fields' => ['category' => 'Continuous Spell'],
        'abilities' => [
            'text-1' => [
                'kind' => 'effect',
                'reference_text' => 'This card\'s name becomes "Great Sand Sea - Gold Golgonda" while on the field or in the GY. Once per turn, if a card(s) you control would be destroyed by battle or card effect, you can send 1 Fusion Monster that mentions "Fallen of Albaz" as material from your Extra Deck to the GY, instead. During the End Phase, if you have "Fallen of Albaz" on your field or in your GY: You can Special Summon 1 "Springans" monster from your hand or Deck. You can only use this effect of "Decisive Battle of Golgonda" once per turn.',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://ygoprodeck.com/card/decisive-battle-of-golgonda-13384',
                'organization' => 'YGOPRODeck',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
            ],
        ],
    ],
    'yu-gi-oh-057' => [
        'name' => 'Tearlaments Heartbeat',
        'fields' => ['category' => 'Quick-Play Spell'],
        'abilities' => [
            'text-1' => [
                'kind' => 'effect',
                'reference_text' => 'Target 1 Spell/Trap on the field, or you can target 2 if you control "Visas Starfrost"; shuffle them into the Deck, then send 1 card from your hand to the GY. If this card is sent to the GY by card effect: You can target 1 "Tearlaments" Trap in your GY; add it to your hand. You can only use 1 "Tearlaments Heartbeat" effect per turn, and only once that turn.',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://ygoprodeck.com/card/tearlaments-heartbeat-13299',
                'organization' => 'YGOPRODeck',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
            ],
        ],
    ],
    'yu-gi-oh-061' => [
        'name' => 'Ninjitsu Art Notebook of Mystery',
        'fields' => ['category' => 'Quick-Play Spell'],
        'abilities' => [
            'text-1' => [
                'kind' => 'effect',
                'reference_text' => 'If your opponent controls a card: You can Set up to 1 "Ninja" monster, and up to 1 "Ninjitsu Art" Spell/Trap, except "Ninjitsu Art Notebook of Mystery". These cards come from your Deck and/or GY, but only 1 can come from each. If this Set card on the field is sent to the GY: You can target 1 face-up monster on the field; change it to face-down Defense Position. You can only use each effect of "Ninjitsu Art Notebook of Mystery" once per turn.',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://ygoprodeck.com/card/ninjitsu-art-notebook-of-mystery-13370',
                'organization' => 'YGOPRODeck',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
            ],
        ],
    ],
    'yu-gi-oh-065' => [
        'name' => 'Dragonic Pendulum',
        'fields' => ['category' => 'Field Spell'],
        'abilities' => [
            'text-1' => [
                'kind' => 'effect',
                'reference_text' => 'All "Dracoslayer" monsters on the field gain 300 ATK/DEF. You can only use each of the following effects of "Dragonic Pendulum" once per turn. If a Dragon "Dracoslayer" monster you control activates its effect (except during the Damage Step): You can target 1 card on the field; destroy it. If this card on the field is destroyed: You can either add to your hand or Special Summon 1 "Dracoslayer" or "Dracoverlord" monster from your Deck.',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://ygoprodeck.com/card/dragonic-pendulum-13325',
                'organization' => 'YGOPRODeck',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
            ],
        ],
    ],
    'yu-gi-oh-071' => [
        'name' => 'Blackwing - Twin Shadow',
        'fields' => ['category' => 'Normal Trap'],
        'abilities' => [
            'text-1' => [
                'kind' => 'effect',
                'reference_text' => 'Shuffle 2 of your "Blackwing" monsters (1 Tuner and 1 non-Tuner) that are banished and/or in your GY into the Deck/Extra Deck; Special Summon 1 "Blackwing" Synchro Monster or "Black-Winged Dragon" from your Extra Deck whose Level equals the total Levels of those 2 monsters. (This is treated as a Synchro Summon.) If you control 2 or more "Blackwing" monsters, you can activate this card from your hand. You can only activate 1 "Blackwing - Twin Shadow" per turn.',
            ],
        ],
        'reference_language' => 'en',
        'sources' => [
            [
                'url' => 'https://ygoprodeck.com/card/blackwing-twin-shadow-13280',
                'organization' => 'YGOPRODeck',
                'kind' => 'observation',
                'accessed_on' => '2026-12-01',
                'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
            ],
        ],
    ],
];

return [
    [
        'parent' => ['yu-gi-oh', 'tcg', 'darkwing-blast', 'en'],
        'definitions' => [
            'yu-gi-oh-000' => [
                'name' => 'Spellbound',
                'fields' => ['category' => 'Quick-Play Spell'],
                'abilities' => [
                    'text-1' => [
                        'kind' => 'effect',
                        'reference_text' => 'All face-up monsters your opponent currently controls cannot be Tributed, or used as material for a Fusion, Synchro, Xyz, or Link Summon, until the end of this turn.',
                    ],
                ],
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://ygoprodeck.com/card/spellbound-13577',
                        'organization' => 'YGOPRODeck',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
                    ],
                ],
            ],
            'yu-gi-oh-001' => $sharedDefinitions['yu-gi-oh-001'],
            'yu-gi-oh-053' => $sharedDefinitions['yu-gi-oh-053'],
            'yu-gi-oh-006' => $sharedDefinitions['yu-gi-oh-006'],
            'yu-gi-oh-010' => $sharedDefinitions['yu-gi-oh-010'],
            'yu-gi-oh-011' => $sharedDefinitions['yu-gi-oh-011'],
            'yu-gi-oh-022' => $sharedDefinitions['yu-gi-oh-022'],
            'yu-gi-oh-030' => $sharedDefinitions['yu-gi-oh-030'],
            'yu-gi-oh-038' => $sharedDefinitions['yu-gi-oh-038'],
            'yu-gi-oh-039' => $sharedDefinitions['yu-gi-oh-039'],
            'yu-gi-oh-042' => $sharedDefinitions['yu-gi-oh-042'],
            'yu-gi-oh-045' => $sharedDefinitions['yu-gi-oh-045'],
            'yu-gi-oh-048' => $sharedDefinitions['yu-gi-oh-048'],
            'yu-gi-oh-050' => $sharedDefinitions['yu-gi-oh-050'],
            'yu-gi-oh-054' => $sharedDefinitions['yu-gi-oh-054'],
            'yu-gi-oh-057' => $sharedDefinitions['yu-gi-oh-057'],
            'yu-gi-oh-061' => $sharedDefinitions['yu-gi-oh-061'],
            'yu-gi-oh-062' => [
                'name' => 'Ninjitsu Art Tool - Iron Digger',
                'fields' => ['category' => 'Equip Spell'],
                'abilities' => [
                    'text-1' => [
                        'kind' => 'effect',
                        'reference_text' => 'The equipped monster gains 500 ATK, also it is treated as a "Ninja" monster. You can only use each of the following effects of "Ninjitsu Art Tool - Iron Digger" once per turn. You can banish 1 "Ninja" monster from your GY, then target 1 card on the field; destroy it. If this card is sent from the field to the GY: You can target 1 of your banished "Ninja" monsters; add it to your hand or Special Summon it in face-down Defense Position.',
                    ],
                ],
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://ygoprodeck.com/card/ninjitsu-art-tool-iron-digger-13368',
                        'organization' => 'YGOPRODeck',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
                    ],
                ],
            ],
            'yu-gi-oh-063' => [
                'name' => 'Underworld Ritual of Prediction',
                'fields' => ['category' => 'Ritual Spell'],
                'abilities' => [
                    'text-1' => [
                        'kind' => 'effect',
                        'reference_text' => 'This card is used to Ritual Summon any "Prediction Princess" Ritual Monster from your hand or GY in face-up Attack Position or face-down Defense Position. You must also Tribute monsters from your hand or field, whose total Levels equal or exceed the Level of the Ritual Monster you Ritual Summon. During the Standby Phase, if you control a "Prediction Princess" Ritual Monster: You can banish this card from your GY; Special Summon 1 non-Ritual "Prediction Princess" monster from your Deck in face-down Defense Position.',
                    ],
                ],
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://ygoprodeck.com/card/underworld-ritual-of-prediction-13367',
                        'organization' => 'YGOPRODeck',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
                    ],
                ],
            ],
            'yu-gi-oh-065' => $sharedDefinitions['yu-gi-oh-065'],
            'yu-gi-oh-071' => $sharedDefinitions['yu-gi-oh-071'],
            'yu-gi-oh-072' => [
                'name' => 'Black Shadow Squall',
                'fields' => ['category' => 'Counter Trap'],
                'abilities' => [
                    'text-1' => [
                        'kind' => 'effect',
                        'reference_text' => 'When a Spell/Trap Card is activated: Remove 1 Black Feather Counter from your field; negate the activation, and if you do, destroy that card. If you control "Black-Winged Dragon": You can Set this card from your GY, but banish it when it leaves the field. You can only use 1 "Black Shadow Squall" effect per turn, and only once that turn.',
                    ],
                ],
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://ygoprodeck.com/card/black-shadow-squall-13273',
                        'organization' => 'YGOPRODeck',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
                    ],
                ],
            ],
            'yu-gi-oh-097' => [
                'name' => 'Amazoness Augusta',
                'fields' => [
                    'category' => 'Monster',
                    'attribute' => 'EARTH',
                    'types' => ['Warrior', 'Fusion', 'Effect'],
                    'level' => 10,
                    'atk' => '3200',
                    'def' => '2800',
                ],
                'abilities' => [
                    'text-1' => [
                        'kind' => 'effect',
                        'reference_text' => "1 \"Amazoness\" Fusion Monster + 1 \"Amazoness\" monster\r\nYour opponent cannot target other \"Amazoness\" cards you control with card effects, also those cards cannot be destroyed by your opponent's card effects. If this card was Fusion Summoned using \"Amazoness Empress\" or \"Amazoness Queen\" as material, it can make a second attack during each Battle Phase. If this card is Fusion Summoned: You can Special Summon 1 \"Amazoness\" monster from your Deck. You can only use this effect of \"Amazoness Augusta\" once per turn.",
                    ],
                ],
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://ygoprodeck.com/card/amazoness-augusta-13123',
                        'organization' => 'YGOPRODeck',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
                    ],
                ],
            ],
        ],
        'printings' => [
            'yu-gi-oh-tcg-darkwing-blast-en-450141' => [
                'number' => 'DABL-EN000',
                'rarity' => 'Secret Rare',
                'name' => 'Spellbound',
                'card' => 'yu-gi-oh-000',
                'source_identity' => [
                    'provider' => 'tcgplayer',
                    'identifier' => '450141',
                    'language_code' => 'en',
                    'release' => 'First Edition',
                ],
                'sources' => [
                    [
                        'url' => 'https://tcgcsv.com/tcgplayer/2/3111/products',
                        'organization' => 'TCGCSV',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'physical_print'],
                    ],
                    [
                        'url' => 'https://www.tcgplayer.com/product/450141/yugioh-darkwing-blast-spellbound',
                        'organization' => 'TCGplayer',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_face'],
                    ],
                ],
                'images' => ['front' => 'yu-gi-oh-tcg-darkwing-blast-en-450141-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Spellbound']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Quick-Play Spell']]],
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
                                                'text' => 'All face-up monsters your opponent currently controls cannot be Tributed, or used as material for a Fusion, Synchro, Xyz, or Link Summon, until the end of this turn.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'yu-gi-oh-tcg-darkwing-blast-en-450143' => [
                'number' => 'DABL-EN001',
                'rarity' => 'Super Rare',
                'name' => 'Blackwing - Vata the Emblem of Wandering',
                'card' => 'yu-gi-oh-001',
                'source_identity' => [
                    'provider' => 'tcgplayer',
                    'identifier' => '450143',
                    'language_code' => 'en',
                    'release' => 'First Edition',
                ],
                'sources' => [
                    [
                        'url' => 'https://tcgcsv.com/tcgplayer/2/3111/products',
                        'organization' => 'TCGCSV',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'physical_print'],
                    ],
                    [
                        'url' => 'https://www.tcgplayer.com/product/450143/yugioh-darkwing-blast-blackwing-vata-the-emblem-of-wandering',
                        'organization' => 'TCGplayer',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_face'],
                    ],
                ],
                'images' => ['front' => 'yu-gi-oh-tcg-darkwing-blast-en-450143-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => 'Blackwing - Vata the Emblem of Wandering']],
                            ],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Monster']]],
                            'attribute' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'DARK']]],
                            'atk' => ['status' => 'known', 'value' => '800'],
                            'def' => ['status' => 'known', 'value' => '0'],
                            'types' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'Winged Beast'],
                                    ['language_code' => 'en', 'text' => 'Tuner'],
                                    ['language_code' => 'en', 'text' => 'Effect'],
                                ],
                            ],
                            'level' => ['status' => 'known', 'value' => 2],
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
                                                'text' => 'If you control a "Blackwing" monster other than "Blackwing - Vata the Emblem of Wandering", you can Special Summon this card (from your hand). You can only Special Summon "Blackwing - Vata the Emblem of Wandering" once per turn this way. During your Main Phase: You can send this card on the field to the GY along with 1 or more non-Tuner "Blackwing" monsters from your Deck, so that the total Levels sent equal exactly 8, and if you do, Special Summon 1 "Black-Winged Dragon" from your Extra Deck, also you cannot Special Summon monsters from the Extra Deck for the rest of this turn, except DARK monsters. You can only use this effect of "Blackwing - Vata the Emblem of Wandering" once per turn.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'yu-gi-oh-tcg-darkwing-blast-en-450146' => [
                'number' => 'DABL-EN053',
                'rarity' => 'Super Rare',
                'name' => 'Branded Regained',
                'card' => 'yu-gi-oh-053',
                'source_identity' => [
                    'provider' => 'tcgplayer',
                    'identifier' => '450146',
                    'language_code' => 'en',
                    'release' => 'First Edition',
                ],
                'sources' => [
                    [
                        'url' => 'https://tcgcsv.com/tcgplayer/2/3111/products',
                        'organization' => 'TCGCSV',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'physical_print'],
                    ],
                    [
                        'url' => 'https://www.tcgplayer.com/product/450146/yugioh-darkwing-blast-branded-regained',
                        'organization' => 'TCGplayer',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_face'],
                    ],
                ],
                'images' => ['front' => 'yu-gi-oh-tcg-darkwing-blast-en-450146-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Branded Regained']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Continuous Spell']]],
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
                                                'text' => 'If a LIGHT or DARK monster(s) is banished (except during the Damage Step): You can target 1 of those monsters; place that monster on the bottom of the Deck, and if you do, draw 1 card. You can only use this effect of "Branded Regained" once per turn. Once per turn, if your opponent Normal or Special Summons a monster (except during the Damage Step): You can target 1 "Bystial" monster in your GY; Special Summon it. You can only activate this effect of "Branded Regained" once per Chain.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'yu-gi-oh-tcg-darkwing-blast-en-450156' => [
                'number' => 'DABL-EN006',
                'rarity' => 'Super Rare',
                'name' => 'Bystial Magnamhut',
                'card' => 'yu-gi-oh-006',
                'source_identity' => [
                    'provider' => 'tcgplayer',
                    'identifier' => '450156',
                    'language_code' => 'en',
                    'release' => 'First Edition',
                ],
                'sources' => [
                    [
                        'url' => 'https://tcgcsv.com/tcgplayer/2/3111/products',
                        'organization' => 'TCGCSV',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'physical_print'],
                    ],
                    [
                        'url' => 'https://www.tcgplayer.com/product/450156/yugioh-darkwing-blast-bystial-magnamhut',
                        'organization' => 'TCGplayer',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_face'],
                    ],
                ],
                'images' => ['front' => 'yu-gi-oh-tcg-darkwing-blast-en-450156-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Bystial Magnamhut']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Monster']]],
                            'attribute' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'DARK']]],
                            'atk' => ['status' => 'known', 'value' => '2500'],
                            'def' => ['status' => 'known', 'value' => '2000'],
                            'types' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'Dragon'],
                                    ['language_code' => 'en', 'text' => 'Effect'],
                                ],
                            ],
                            'level' => ['status' => 'known', 'value' => 6],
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
                                                'text' => 'You can target 1 LIGHT or DARK monster in either GY; banish it, and if you do, Special Summon this card from your hand. This is a Quick Effect if your opponent controls a monster. If this card is Special Summoned: You can activate this effect; during the End Phase of this turn, add 1 Dragon monster from your Deck or GY to your hand, except "Bystial Magnamhut". You can only use each effect of "Bystial Magnamhut" once per turn.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'yu-gi-oh-tcg-darkwing-blast-en-450165' => [
                'number' => 'DABL-EN010',
                'rarity' => 'Ultra Rare',
                'name' => 'The Bystial Alba Los',
                'card' => 'yu-gi-oh-010',
                'source_identity' => [
                    'provider' => 'tcgplayer',
                    'identifier' => '450165',
                    'language_code' => 'en',
                    'release' => 'First Edition',
                ],
                'sources' => [
                    [
                        'url' => 'https://tcgcsv.com/tcgplayer/2/3111/products',
                        'organization' => 'TCGCSV',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'physical_print'],
                    ],
                    [
                        'url' => 'https://www.tcgplayer.com/product/450165/yugioh-darkwing-blast-the-bystial-alba-los',
                        'organization' => 'TCGplayer',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_face'],
                    ],
                ],
                'images' => ['front' => 'yu-gi-oh-tcg-darkwing-blast-en-450165-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'The Bystial Alba Los']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Monster']]],
                            'attribute' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'LIGHT']]],
                            'atk' => ['status' => 'known', 'value' => '3500'],
                            'def' => ['status' => 'known', 'value' => '3500'],
                            'types' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'Dragon'],
                                    ['language_code' => 'en', 'text' => 'Effect'],
                                ],
                            ],
                            'level' => ['status' => 'known', 'value' => 12],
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
                                                'text' => 'Cannot be Normal Summoned/Set. Must be Special Summoned (from your hand or GY) by Tributing 2 "Bystial" monsters. While this card, Summoned this way, is in the Monster Zone, negate the effects of all face-up Ritual, Fusion, Synchro, Xyz, and Link Monsters on the field. If this face-up card in its owner\'s control leaves the field because of an opponent\'s card effect: You can banish all face-down cards in the Extra Decks, face-up, until your opponent\'s End Phase.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'yu-gi-oh-tcg-darkwing-blast-en-450170' => [
                'number' => 'DABL-EN011',
                'rarity' => 'Secret Rare',
                'name' => 'Blazing Cartesia, the Virtuous',
                'card' => 'yu-gi-oh-011',
                'source_identity' => [
                    'provider' => 'tcgplayer',
                    'identifier' => '450170',
                    'language_code' => 'en',
                    'release' => 'First Edition',
                ],
                'sources' => [
                    [
                        'url' => 'https://tcgcsv.com/tcgplayer/2/3111/products',
                        'organization' => 'TCGCSV',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'physical_print'],
                    ],
                    [
                        'url' => 'https://www.tcgplayer.com/product/450170/yugioh-darkwing-blast-blazing-cartesia-the-virtuous',
                        'organization' => 'TCGplayer',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_face'],
                    ],
                ],
                'images' => ['front' => 'yu-gi-oh-tcg-darkwing-blast-en-450170-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => 'Blazing Cartesia, the Virtuous']],
                            ],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Monster']]],
                            'attribute' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'LIGHT']]],
                            'atk' => ['status' => 'known', 'value' => '1500'],
                            'def' => ['status' => 'known', 'value' => '1500'],
                            'types' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'Spellcaster'],
                                    ['language_code' => 'en', 'text' => 'Tuner'],
                                    ['language_code' => 'en', 'text' => 'Effect'],
                                ],
                            ],
                            'level' => ['status' => 'known', 'value' => 4],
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
                                                'text' => 'If you control "Fallen of Albaz" or it is in your GY: You can Special Summon this card from your hand. During the Main Phase (Quick Effect): You can Fusion Summon 1 Level 8 or higher Fusion Monster from your Extra Deck, using monsters from your hand or field as material. During the End Phase, if a Fusion Monster(s) was sent to your GY this turn: You can add this card from the GY to your hand. You can only use each effect of "Blazing Cartesia, the Virtuous" once per turn.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'yu-gi-oh-tcg-darkwing-blast-en-450211' => [
                'number' => 'DABL-EN022',
                'rarity' => 'Secret Rare',
                'name' => 'Ignis Phoenix, the Dracoslayer',
                'card' => 'yu-gi-oh-022',
                'source_identity' => [
                    'provider' => 'tcgplayer',
                    'identifier' => '450211',
                    'language_code' => 'en',
                    'release' => 'First Edition',
                ],
                'sources' => [
                    [
                        'url' => 'https://tcgcsv.com/tcgplayer/2/3111/products',
                        'organization' => 'TCGCSV',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'physical_print'],
                    ],
                    [
                        'url' => 'https://www.tcgplayer.com/product/450211/yugioh-darkwing-blast-ignis-phoenix-the-dracoslayer',
                        'organization' => 'TCGplayer',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_face'],
                    ],
                ],
                'images' => ['front' => 'yu-gi-oh-tcg-darkwing-blast-en-450211-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => 'Ignis Phoenix, the Dracoslayer']],
                            ],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Monster']]],
                            'attribute' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'FIRE']]],
                            'pendulum_scale_left' => ['status' => 'known', 'value' => 7],
                            'atk' => ['status' => 'known', 'value' => '1700'],
                            'def' => ['status' => 'known', 'value' => '1900'],
                            'pendulum_scale_right' => ['status' => 'known', 'value' => 7],
                            'types' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'Warrior'],
                                    ['language_code' => 'en', 'text' => 'Pendulum'],
                                    ['language_code' => 'en', 'text' => 'Effect'],
                                ],
                            ],
                            'level' => ['status' => 'known', 'value' => 4],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'pendulum',
                                    'title' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'en', 'text' => 'Pendulum Effect']],
                                    ],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => 'During your Main Phase: You can shuffle 1 face-up Pendulum Monster from your Extra Deck into the Deck, then add 1 non-Pendulum "Dracoslayer" or "Igknight" monster from your Deck to your hand. You can only use this effect of "Ignis Phoenix, the Dracoslayer" once per turn.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'effect',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'en',
                                                'text' => "(This card is always treated as an \"Igknight\" card.)\r\nIf this card on the field is destroyed by battle or card effect: You can Special Summon 1 \"Dracoslayer\" or \"Igknight\" monster from your Deck, except \"Ignis Phoenix, the Dracoslayer\", and if you do, it is treated as a Tuner. You can only use this effect of \"Ignis Phoenix, the Dracoslayer\" once per turn.",
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'yu-gi-oh-tcg-darkwing-blast-en-450219' => [
                'number' => 'DABL-EN030',
                'rarity' => 'Secret Rare',
                'name' => 'Lady Labrynth of the Silver Castle',
                'card' => 'yu-gi-oh-030',
                'group' => 'yu-gi-oh-dabl-lady-labrynth',
                'source_identity' => [
                    'provider' => 'tcgplayer',
                    'identifier' => '450219',
                    'language_code' => 'en',
                    'release' => 'First Edition',
                ],
                'sources' => [
                    [
                        'url' => 'https://tcgcsv.com/tcgplayer/2/3111/products',
                        'organization' => 'TCGCSV',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'physical_print'],
                    ],
                    [
                        'url' => 'https://www.tcgplayer.com/product/450219/yugioh-darkwing-blast-lady-labrynth-of-the-silver-castle',
                        'organization' => 'TCGplayer',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_face'],
                    ],
                ],
                'images' => ['front' => 'yu-gi-oh-tcg-darkwing-blast-en-450219-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => 'Lady Labrynth of the Silver Castle']],
                            ],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Monster']]],
                            'attribute' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'DARK']]],
                            'atk' => ['status' => 'known', 'value' => '3000'],
                            'def' => ['status' => 'known', 'value' => '2900'],
                            'types' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'Fiend'],
                                    ['language_code' => 'en', 'text' => 'Effect'],
                                ],
                            ],
                            'level' => ['status' => 'known', 'value' => 8],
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
                                                'text' => 'While you control a Set card, your opponent cannot target this card with card effects, also it cannot be destroyed by your opponent\'s card effects. You can only use each of the following effects of "Lady Labrynth of the Silver Castle" once per turn. If a "Labrynth" card or effect or a Normal Trap Card was activated this turn, except "Lady Labrynth of the Silver Castle" (Quick Effect): You can Special Summon this card from your hand in Defense Position. When a Normal Trap Card is activated (Quick Effect): You can Set 1 Normal Trap with a different name directly from your Deck.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'yu-gi-oh-tcg-darkwing-blast-en-450220' => [
                'number' => 'DABL-EN030',
                'rarity' => 'Starlight Rare',
                'name' => 'Lady Labrynth of the Silver Castle',
                'card' => 'yu-gi-oh-030',
                'group' => 'yu-gi-oh-dabl-lady-labrynth',
                'traits' => ['finish' => 'Starlight Foil'],
                'source_identity' => [
                    'provider' => 'tcgplayer',
                    'identifier' => '450220',
                    'language_code' => 'en',
                    'release' => 'First Edition',
                    'finish' => 'starlight-foil',
                ],
                'sources' => [
                    [
                        'url' => 'https://tcgcsv.com/tcgplayer/2/3111/products',
                        'organization' => 'TCGCSV',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'physical_print'],
                    ],
                    [
                        'url' => 'https://www.tcgplayer.com/product/450220/yugioh-darkwing-blast-lady-labrynth-of-the-silver-castle-starlight-rare',
                        'organization' => 'TCGplayer',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_face'],
                    ],
                ],
                'images' => ['front' => 'yu-gi-oh-tcg-darkwing-blast-en-450220-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => 'Lady Labrynth of the Silver Castle']],
                            ],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Monster']]],
                            'attribute' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'DARK']]],
                            'atk' => ['status' => 'known', 'value' => '3000'],
                            'def' => ['status' => 'known', 'value' => '2900'],
                            'types' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'Fiend'],
                                    ['language_code' => 'en', 'text' => 'Effect'],
                                ],
                            ],
                            'level' => ['status' => 'known', 'value' => 8],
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
                                                'text' => 'While you control a Set card, your opponent cannot target this card with card effects, also it cannot be destroyed by your opponent\'s card effects. You can only use each of the following effects of "Lady Labrynth of the Silver Castle" once per turn. If a "Labrynth" card or effect or a Normal Trap Card was activated this turn, except "Lady Labrynth of the Silver Castle" (Quick Effect): You can Special Summon this card from your hand in Defense Position. When a Normal Trap Card is activated (Quick Effect): You can Set 1 Normal Trap with a different name directly from your Deck.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'yu-gi-oh-tcg-darkwing-blast-en-450228' => [
                'number' => 'DABL-EN038',
                'rarity' => 'Super Rare',
                'name' => 'Prediction Princess Tarotreith',
                'card' => 'yu-gi-oh-038',
                'source_identity' => [
                    'provider' => 'tcgplayer',
                    'identifier' => '450228',
                    'language_code' => 'en',
                    'release' => 'First Edition',
                ],
                'sources' => [
                    [
                        'url' => 'https://tcgcsv.com/tcgplayer/2/3111/products',
                        'organization' => 'TCGCSV',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'physical_print'],
                    ],
                    [
                        'url' => 'https://www.tcgplayer.com/product/450228/yugioh-darkwing-blast-prediction-princess-tarotreith',
                        'organization' => 'TCGplayer',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_face'],
                    ],
                ],
                'images' => ['front' => 'yu-gi-oh-tcg-darkwing-blast-en-450228-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => 'Prediction Princess Tarotreith']],
                            ],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Monster']]],
                            'attribute' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'DARK']]],
                            'atk' => ['status' => 'known', 'value' => '1200'],
                            'def' => ['status' => 'known', 'value' => '2700'],
                            'types' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'Fairy'],
                                    ['language_code' => 'en', 'text' => 'Ritual'],
                                    ['language_code' => 'en', 'text' => 'Flip'],
                                    ['language_code' => 'en', 'text' => 'Effect'],
                                ],
                            ],
                            'level' => ['status' => 'known', 'value' => 9],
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
                                                'text' => "You can Ritual Summon this card with \"Underworld Ritual of Prediction\". Must be Ritual Summoned, or Special Summoned with \"Prediction Princess Tarotrei\". You can only use each effect of \"Prediction Princess Tarotreith\" once per turn. (Quick Effect): You can activate 1 of these effects;\r\n● Flip any number of face-down monsters you control to face-up Defense Position.\r\n● Flip any number of face-up monsters you control to face-down Defense Position.\r\nFLIP: You can Special Summon 1 Flip monster from your Deck in face-down Defense Position.",
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'yu-gi-oh-tcg-darkwing-blast-en-450229' => [
                'number' => 'DABL-EN039',
                'rarity' => 'Secret Rare',
                'name' => 'Tearlaments Rulkallos',
                'card' => 'yu-gi-oh-039',
                'source_identity' => [
                    'provider' => 'tcgplayer',
                    'identifier' => '450229',
                    'language_code' => 'en',
                    'release' => 'First Edition',
                ],
                'sources' => [
                    [
                        'url' => 'https://tcgcsv.com/tcgplayer/2/3111/products',
                        'organization' => 'TCGCSV',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'physical_print'],
                    ],
                    [
                        'url' => 'https://www.tcgplayer.com/product/450229/yugioh-darkwing-blast-tearlaments-rulkallos',
                        'organization' => 'TCGplayer',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_face'],
                    ],
                ],
                'images' => ['front' => 'yu-gi-oh-tcg-darkwing-blast-en-450229-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Tearlaments Rulkallos']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Monster']]],
                            'attribute' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'WATER']]],
                            'atk' => ['status' => 'known', 'value' => '3000'],
                            'def' => ['status' => 'known', 'value' => '2500'],
                            'types' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'Aqua'],
                                    ['language_code' => 'en', 'text' => 'Fusion'],
                                    ['language_code' => 'en', 'text' => 'Effect'],
                                ],
                            ],
                            'level' => ['status' => 'known', 'value' => 8],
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
                                                'text' => "\"Tearlaments Kitkallos\" + 1 \"Tearlaments\" monster\r\n\n\r\nOther Aqua monsters you control cannot be destroyed by battle. You can only use each of the following effects of \"Tearlaments Rulkallos\" once per turn. When your opponent activates a card or effect that includes an effect that Special Summons a monster(s) (Quick Effect): You can negate the activation, and if you do, destroy it, then, send 1 \"Tearlaments\" card from your hand or face-up field to the GY. If this Fusion Summoned card is sent to the GY by a card effect: You can Special Summon this card.",
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'yu-gi-oh-tcg-darkwing-blast-en-450233' => [
                'number' => 'DABL-EN042',
                'rarity' => 'Ultra Rare',
                'name' => 'Black-Winged Assault Dragon',
                'card' => 'yu-gi-oh-042',
                'source_identity' => [
                    'provider' => 'tcgplayer',
                    'identifier' => '450233',
                    'language_code' => 'en',
                    'release' => 'First Edition',
                ],
                'sources' => [
                    [
                        'url' => 'https://tcgcsv.com/tcgplayer/2/3111/products',
                        'organization' => 'TCGCSV',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'physical_print'],
                    ],
                    [
                        'url' => 'https://www.tcgplayer.com/product/450233/yugioh-darkwing-blast-black-winged-assault-dragon',
                        'organization' => 'TCGplayer',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_face'],
                    ],
                ],
                'images' => ['front' => 'yu-gi-oh-tcg-darkwing-blast-en-450233-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => 'Black-Winged Assault Dragon']],
                            ],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Monster']]],
                            'attribute' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'DARK']]],
                            'atk' => ['status' => 'known', 'value' => '3200'],
                            'def' => ['status' => 'known', 'value' => '2800'],
                            'types' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'Dragon'],
                                    ['language_code' => 'en', 'text' => 'Synchro'],
                                    ['language_code' => 'en', 'text' => 'Effect'],
                                ],
                            ],
                            'level' => ['status' => 'known', 'value' => 10],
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
                                                'text' => "1 Tuner Synchro Monster + 1+ non-Tuner monsters\r\n\n\r\nMust be either Synchro Summoned, or Special Summoned from your Extra Deck by banishing 1 Tuner Synchro Monster and 1 \"Black-Winged Dragon\" from your face-up field and/or GY. Each time your opponent activates a monster effect, place 1 Black Feather Counter on this card when that effect resolves, and if you do, inflict 700 damage to your opponent. During your opponent's turn (Quick Effect): You can Tribute this card with 4 or more Black Feather Counters on it; destroy all cards on the field.",
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'yu-gi-oh-tcg-darkwing-blast-en-450236' => [
                'number' => 'DABL-EN045',
                'rarity' => 'Super Rare',
                'name' => 'Kashtira Shangri-Ira',
                'card' => 'yu-gi-oh-045',
                'source_identity' => [
                    'provider' => 'tcgplayer',
                    'identifier' => '450236',
                    'language_code' => 'en',
                    'release' => 'First Edition',
                ],
                'sources' => [
                    [
                        'url' => 'https://tcgcsv.com/tcgplayer/2/3111/products',
                        'organization' => 'TCGCSV',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'physical_print'],
                    ],
                    [
                        'url' => 'https://www.tcgplayer.com/product/450236/yugioh-darkwing-blast-kashtira-shangri-ira',
                        'organization' => 'TCGplayer',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_face'],
                    ],
                ],
                'images' => ['front' => 'yu-gi-oh-tcg-darkwing-blast-en-450236-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Kashtira Shangri-Ira']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Monster']]],
                            'attribute' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'FIRE']]],
                            'rank' => ['status' => 'known', 'value' => 7],
                            'atk' => ['status' => 'known', 'value' => '0'],
                            'def' => ['status' => 'known', 'value' => '3000'],
                            'types' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'Psychic'],
                                    ['language_code' => 'en', 'text' => 'Xyz'],
                                    ['language_code' => 'en', 'text' => 'Effect'],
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
                                                'text' => "2+ Level 7 monsters\r\n\n\r\nDuring each Standby Phase: You can Special Summon 1 \"Kashtira\" monster from your Deck. You can only use the previous effect of \"Kashtira Shangri-Ira\" once per turn. Each time a card(s) your opponent owns and possesses is banished face-down (except during the Damage Step): You can choose 1 unused Main Monster Zone or Spell & Trap Zone; it cannot be used while this monster is face-up on the field. If this card on the field would be destroyed by battle or card effect, you can detach 1 material from this card instead.",
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'yu-gi-oh-tcg-darkwing-blast-en-450239' => [
                'number' => 'DABL-EN048',
                'rarity' => 'Secret Rare',
                'name' => 'Spright Sprind',
                'card' => 'yu-gi-oh-048',
                'source_identity' => [
                    'provider' => 'tcgplayer',
                    'identifier' => '450239',
                    'language_code' => 'en',
                    'release' => 'First Edition',
                ],
                'sources' => [
                    [
                        'url' => 'https://tcgcsv.com/tcgplayer/2/3111/products',
                        'organization' => 'TCGCSV',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'physical_print'],
                    ],
                    [
                        'url' => 'https://www.tcgplayer.com/product/450239/yugioh-darkwing-blast-spright-sprind',
                        'organization' => 'TCGplayer',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_face'],
                    ],
                ],
                'images' => ['front' => 'yu-gi-oh-tcg-darkwing-blast-en-450239-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Spright Sprind']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Monster']]],
                            'attribute' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'FIRE']]],
                            'link' => ['status' => 'known', 'value' => 2],
                            'atk' => ['status' => 'known', 'value' => '1400'],
                            'types' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'Thunder'],
                                    ['language_code' => 'en', 'text' => 'Link'],
                                    ['language_code' => 'en', 'text' => 'Effect'],
                                ],
                            ],
                            'link_arrows' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'Top-Right'],
                                    ['language_code' => 'en', 'text' => 'Bottom-Left'],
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
                                                'text' => "2 monsters, including a Level/Rank/Link 2 monster\r\nCannot be used as Link Material the turn it is Link Summoned. You can only use 1 of the following effects of \"Spright Sprind\" per turn, and only once that turn. If this card is Link Summoned: You can send 1 Level 2 monster from your Deck to the GY. If another monster is Special Summoned while this card is on the field (except during the Damage Step): You can detach 1 material from an Xyz Monster you control, then target 1 monster on the field; return it to the hand.",
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'yu-gi-oh-tcg-darkwing-blast-en-450140' => [
                'number' => 'DABL-EN050',
                'rarity' => 'Secret Rare',
                'name' => 'Worldsea Dragon Zealantis',
                'card' => 'yu-gi-oh-050',
                'source_identity' => [
                    'provider' => 'tcgplayer',
                    'identifier' => '450140',
                    'language_code' => 'en',
                    'release' => 'First Edition',
                ],
                'sources' => [
                    [
                        'url' => 'https://tcgcsv.com/tcgplayer/2/3111/products',
                        'organization' => 'TCGCSV',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'physical_print'],
                    ],
                    [
                        'url' => 'https://www.tcgplayer.com/product/450140/yugioh-darkwing-blast-worldsea-dragon-zealantis',
                        'organization' => 'TCGplayer',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_face'],
                    ],
                ],
                'images' => ['front' => 'yu-gi-oh-tcg-darkwing-blast-en-450140-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => 'Worldsea Dragon Zealantis']],
                            ],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Monster']]],
                            'attribute' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'WATER']]],
                            'link' => ['status' => 'known', 'value' => 4],
                            'atk' => ['status' => 'known', 'value' => '2500'],
                            'types' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'Sea Serpent'],
                                    ['language_code' => 'en', 'text' => 'Link'],
                                    ['language_code' => 'en', 'text' => 'Effect'],
                                ],
                            ],
                            'link_arrows' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'Top'],
                                    ['language_code' => 'en', 'text' => 'Left'],
                                    ['language_code' => 'en', 'text' => 'Right'],
                                    ['language_code' => 'en', 'text' => 'Bottom'],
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
                                                'text' => "1+ Effect Monsters\r\n\n\r\nYou can only control 1 \"Worldsea Dragon Zealantis\". You can only use each of the following effects of \"Worldsea Dragon Zealantis\" once per turn. During your Main Phase: You can banish all monsters on the field, then Special Summon as many monsters as possible that were banished by this effect, to their owners' fields, face-up, or in face-down Defense Position. During the Battle Phase (Quick Effect): You can destroy cards on the field up to the number of co-linked monsters on the field.",
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'yu-gi-oh-tcg-darkwing-blast-en-450148' => [
                'number' => 'DABL-EN054',
                'rarity' => 'Common',
                'name' => 'Decisive Battle of Golgonda',
                'card' => 'yu-gi-oh-054',
                'source_identity' => [
                    'provider' => 'tcgplayer',
                    'identifier' => '450148',
                    'language_code' => 'en',
                    'release' => 'First Edition',
                ],
                'sources' => [
                    [
                        'url' => 'https://tcgcsv.com/tcgplayer/2/3111/products',
                        'organization' => 'TCGCSV',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'physical_print'],
                    ],
                    [
                        'url' => 'https://www.tcgplayer.com/product/450148/yugioh-darkwing-blast-decisive-battle-of-golgonda',
                        'organization' => 'TCGplayer',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_face'],
                    ],
                ],
                'images' => ['front' => 'yu-gi-oh-tcg-darkwing-blast-en-450148-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => 'Decisive Battle of Golgonda']],
                            ],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Continuous Spell']]],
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
                                                'text' => 'This card\'s name becomes "Great Sand Sea - Gold Golgonda" while on the field or in the GY. Once per turn, if a card(s) you control would be destroyed by battle or card effect, you can send 1 Fusion Monster that mentions "Fallen of Albaz" as material from your Extra Deck to the GY, instead. During the End Phase, if you have "Fallen of Albaz" on your field or in your GY: You can Special Summon 1 "Springans" monster from your hand or Deck. You can only use this effect of "Decisive Battle of Golgonda" once per turn.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'yu-gi-oh-tcg-darkwing-blast-en-450152' => [
                'number' => 'DABL-EN057',
                'rarity' => 'Common',
                'name' => 'Tearlaments Heartbeat',
                'card' => 'yu-gi-oh-057',
                'source_identity' => [
                    'provider' => 'tcgplayer',
                    'identifier' => '450152',
                    'language_code' => 'en',
                    'release' => 'First Edition',
                ],
                'sources' => [
                    [
                        'url' => 'https://tcgcsv.com/tcgplayer/2/3111/products',
                        'organization' => 'TCGCSV',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'physical_print'],
                    ],
                    [
                        'url' => 'https://www.tcgplayer.com/product/450152/yugioh-darkwing-blast-tearlaments-heartbeat',
                        'organization' => 'TCGplayer',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_face'],
                    ],
                ],
                'images' => ['front' => 'yu-gi-oh-tcg-darkwing-blast-en-450152-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Tearlaments Heartbeat']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Quick-Play Spell']]],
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
                                                'text' => 'Target 1 Spell/Trap on the field, or you can target 2 if you control "Visas Starfrost"; shuffle them into the Deck, then send 1 card from your hand to the GY. If this card is sent to the GY by card effect: You can target 1 "Tearlaments" Trap in your GY; add it to your hand. You can only use 1 "Tearlaments Heartbeat" effect per turn, and only once that turn.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'yu-gi-oh-tcg-darkwing-blast-en-450159' => [
                'number' => 'DABL-EN061',
                'rarity' => 'Ultra Rare',
                'name' => 'Ninjitsu Art Notebook of Mystery',
                'card' => 'yu-gi-oh-061',
                'source_identity' => [
                    'provider' => 'tcgplayer',
                    'identifier' => '450159',
                    'language_code' => 'en',
                    'release' => 'First Edition',
                ],
                'sources' => [
                    [
                        'url' => 'https://tcgcsv.com/tcgplayer/2/3111/products',
                        'organization' => 'TCGCSV',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'physical_print'],
                    ],
                    [
                        'url' => 'https://www.tcgplayer.com/product/450159/yugioh-darkwing-blast-ninjitsu-art-notebook-of-mystery',
                        'organization' => 'TCGplayer',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_face'],
                    ],
                ],
                'images' => ['front' => 'yu-gi-oh-tcg-darkwing-blast-en-450159-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => 'Ninjitsu Art Notebook of Mystery']],
                            ],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Quick-Play Spell']]],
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
                                                'text' => 'If your opponent controls a card: You can Set up to 1 "Ninja" monster, and up to 1 "Ninjitsu Art" Spell/Trap, except "Ninjitsu Art Notebook of Mystery". These cards come from your Deck and/or GY, but only 1 can come from each. If this Set card on the field is sent to the GY: You can target 1 face-up monster on the field; change it to face-down Defense Position. You can only use each effect of "Ninjitsu Art Notebook of Mystery" once per turn.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'yu-gi-oh-tcg-darkwing-blast-en-450161' => [
                'number' => 'DABL-EN062',
                'rarity' => 'Common',
                'name' => 'Ninjitsu Art Tool - Iron Digger',
                'card' => 'yu-gi-oh-062',
                'source_identity' => [
                    'provider' => 'tcgplayer',
                    'identifier' => '450161',
                    'language_code' => 'en',
                    'release' => 'First Edition',
                ],
                'sources' => [
                    [
                        'url' => 'https://tcgcsv.com/tcgplayer/2/3111/products',
                        'organization' => 'TCGCSV',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'physical_print'],
                    ],
                    [
                        'url' => 'https://www.tcgplayer.com/product/450161/yugioh-darkwing-blast-ninjitsu-art-tool-iron-digger',
                        'organization' => 'TCGplayer',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_face'],
                    ],
                ],
                'images' => ['front' => 'yu-gi-oh-tcg-darkwing-blast-en-450161-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => 'Ninjitsu Art Tool - Iron Digger']],
                            ],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Equip Spell']]],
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
                                                'text' => 'The equipped monster gains 500 ATK, also it is treated as a "Ninja" monster. You can only use each of the following effects of "Ninjitsu Art Tool - Iron Digger" once per turn. You can banish 1 "Ninja" monster from your GY, then target 1 card on the field; destroy it. If this card is sent from the field to the GY: You can target 1 of your banished "Ninja" monsters; add it to your hand or Special Summon it in face-down Defense Position.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'yu-gi-oh-tcg-darkwing-blast-en-450162' => [
                'number' => 'DABL-EN063',
                'rarity' => 'Common',
                'name' => 'Underworld Ritual of Prediction',
                'card' => 'yu-gi-oh-063',
                'source_identity' => [
                    'provider' => 'tcgplayer',
                    'identifier' => '450162',
                    'language_code' => 'en',
                    'release' => 'First Edition',
                ],
                'sources' => [
                    [
                        'url' => 'https://tcgcsv.com/tcgplayer/2/3111/products',
                        'organization' => 'TCGCSV',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'physical_print'],
                    ],
                    [
                        'url' => 'https://www.tcgplayer.com/product/450162/yugioh-darkwing-blast-underworld-ritual-of-prediction',
                        'organization' => 'TCGplayer',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_face'],
                    ],
                ],
                'images' => ['front' => 'yu-gi-oh-tcg-darkwing-blast-en-450162-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => 'Underworld Ritual of Prediction']],
                            ],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Ritual Spell']]],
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
                                                'text' => 'This card is used to Ritual Summon any "Prediction Princess" Ritual Monster from your hand or GY in face-up Attack Position or face-down Defense Position. You must also Tribute monsters from your hand or field, whose total Levels equal or exceed the Level of the Ritual Monster you Ritual Summon. During the Standby Phase, if you control a "Prediction Princess" Ritual Monster: You can banish this card from your GY; Special Summon 1 non-Ritual "Prediction Princess" monster from your Deck in face-down Defense Position.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'yu-gi-oh-tcg-darkwing-blast-en-450166' => [
                'number' => 'DABL-EN065',
                'rarity' => 'Common',
                'name' => 'Dragonic Pendulum',
                'card' => 'yu-gi-oh-065',
                'source_identity' => [
                    'provider' => 'tcgplayer',
                    'identifier' => '450166',
                    'language_code' => 'en',
                    'release' => 'First Edition',
                ],
                'sources' => [
                    [
                        'url' => 'https://tcgcsv.com/tcgplayer/2/3111/products',
                        'organization' => 'TCGCSV',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'physical_print'],
                    ],
                    [
                        'url' => 'https://www.tcgplayer.com/product/450166/yugioh-darkwing-blast-dragonic-pendulum',
                        'organization' => 'TCGplayer',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_face'],
                    ],
                ],
                'images' => ['front' => 'yu-gi-oh-tcg-darkwing-blast-en-450166-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Dragonic Pendulum']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Field Spell']]],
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
                                                'text' => 'All "Dracoslayer" monsters on the field gain 300 ATK/DEF. You can only use each of the following effects of "Dragonic Pendulum" once per turn. If a Dragon "Dracoslayer" monster you control activates its effect (except during the Damage Step): You can target 1 card on the field; destroy it. If this card on the field is destroyed: You can either add to your hand or Special Summon 1 "Dracoslayer" or "Dracoverlord" monster from your Deck.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'yu-gi-oh-tcg-darkwing-blast-en-450174' => [
                'number' => 'DABL-EN071',
                'rarity' => 'Common',
                'name' => 'Blackwing - Twin Shadow',
                'card' => 'yu-gi-oh-071',
                'source_identity' => [
                    'provider' => 'tcgplayer',
                    'identifier' => '450174',
                    'language_code' => 'en',
                    'release' => 'First Edition',
                ],
                'sources' => [
                    [
                        'url' => 'https://tcgcsv.com/tcgplayer/2/3111/products',
                        'organization' => 'TCGCSV',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'physical_print'],
                    ],
                    [
                        'url' => 'https://www.tcgplayer.com/product/450174/yugioh-darkwing-blast-blackwing-twin-shadow',
                        'organization' => 'TCGplayer',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_face'],
                    ],
                ],
                'images' => ['front' => 'yu-gi-oh-tcg-darkwing-blast-en-450174-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'en', 'text' => 'Blackwing - Twin Shadow']],
                            ],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Normal Trap']]],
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
                                                'text' => 'Shuffle 2 of your "Blackwing" monsters (1 Tuner and 1 non-Tuner) that are banished and/or in your GY into the Deck/Extra Deck; Special Summon 1 "Blackwing" Synchro Monster or "Black-Winged Dragon" from your Extra Deck whose Level equals the total Levels of those 2 monsters. (This is treated as a Synchro Summon.) If you control 2 or more "Blackwing" monsters, you can activate this card from your hand. You can only activate 1 "Blackwing - Twin Shadow" per turn.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'yu-gi-oh-tcg-darkwing-blast-en-450175' => [
                'number' => 'DABL-EN072',
                'rarity' => 'Common',
                'name' => 'Black Shadow Squall',
                'card' => 'yu-gi-oh-072',
                'source_identity' => [
                    'provider' => 'tcgplayer',
                    'identifier' => '450175',
                    'language_code' => 'en',
                    'release' => 'First Edition',
                ],
                'sources' => [
                    [
                        'url' => 'https://tcgcsv.com/tcgplayer/2/3111/products',
                        'organization' => 'TCGCSV',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'physical_print'],
                    ],
                    [
                        'url' => 'https://www.tcgplayer.com/product/450175/yugioh-darkwing-blast-black-shadow-squall',
                        'organization' => 'TCGplayer',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_face'],
                    ],
                ],
                'images' => ['front' => 'yu-gi-oh-tcg-darkwing-blast-en-450175-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Black Shadow Squall']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Counter Trap']]],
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
                                                'text' => 'When a Spell/Trap Card is activated: Remove 1 Black Feather Counter from your field; negate the activation, and if you do, destroy that card. If you control "Black-Winged Dragon": You can Set this card from your GY, but banish it when it leaves the field. You can only use 1 "Black Shadow Squall" effect per turn, and only once that turn.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'yu-gi-oh-tcg-darkwing-blast-en-450252' => [
                'number' => 'DABL-EN097',
                'rarity' => 'Common',
                'name' => 'Amazoness Augusta',
                'card' => 'yu-gi-oh-097',
                'source_identity' => [
                    'provider' => 'tcgplayer',
                    'identifier' => '450252',
                    'language_code' => 'en',
                    'release' => 'First Edition',
                ],
                'sources' => [
                    [
                        'url' => 'https://tcgcsv.com/tcgplayer/2/3111/products',
                        'organization' => 'TCGCSV',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'physical_print'],
                    ],
                    [
                        'url' => 'https://www.tcgplayer.com/product/450252/yugioh-darkwing-blast-amazoness-augusta',
                        'organization' => 'TCGplayer',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'printed_face'],
                    ],
                ],
                'images' => ['front' => 'yu-gi-oh-tcg-darkwing-blast-en-450252-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Amazoness Augusta']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'Monster']]],
                            'attribute' => ['status' => 'known', 'value' => [['language_code' => 'en', 'text' => 'EARTH']]],
                            'atk' => ['status' => 'known', 'value' => '3200'],
                            'def' => ['status' => 'known', 'value' => '2800'],
                            'types' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'en', 'text' => 'Warrior'],
                                    ['language_code' => 'en', 'text' => 'Fusion'],
                                    ['language_code' => 'en', 'text' => 'Effect'],
                                ],
                            ],
                            'level' => ['status' => 'known', 'value' => 10],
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
                                                'text' => "1 \"Amazoness\" Fusion Monster + 1 \"Amazoness\" monster\r\nYour opponent cannot target other \"Amazoness\" cards you control with card effects, also those cards cannot be destroyed by your opponent's card effects. If this card was Fusion Summoned using \"Amazoness Empress\" or \"Amazoness Queen\" as material, it can make a second attack during each Battle Phase. If this card is Fusion Summoned: You can Special Summon 1 \"Amazoness\" monster from your Deck. You can only use this effect of \"Amazoness Augusta\" once per turn.",
                                            ],
                                        ],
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
        'parent' => ['yu-gi-oh', 'tcg', 'darkwing-blast', 'fr'],
        'definitions' => [
            'yu-gi-oh-046' => [
                'name' => 'Mereologic Aggregator',
                'fields' => [
                    'category' => 'Monster',
                    'attribute' => 'DARK',
                    'types' => ['Cyberse', 'Xyz', 'Effect'],
                    'rank' => 9,
                    'atk' => '2600',
                    'def' => '3000',
                ],
                'abilities' => [
                    'text-1' => ['kind' => 'summoning', 'reference_text' => '2+ Level 9 monsters'],
                    'text-2' => [
                        'kind' => 'effect',
                        'reference_text' => 'If this card is Xyz Summoned: You can send 1 monster from your Extra Deck to the GY. You can target monsters in your GY, up to the number of materials this card has; detach materials from this card equal to the number of those targets in the GY, and if you do, attach those targets to this card. If this card is sent to the GY: You can target 1 face-up card on the field; negate its effects until the end of this turn. You can only use each effect of "Mereologic Aggregator" once per turn.',
                    ],
                ],
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://codexygo.fr/api/card/v1/search/?search=Agr%C3%A9gateur+M%C3%A9r%C3%A9ologique&search_type=name&languages=fr%2Cen&page_size=10',
                        'organization' => 'CodexYGO',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
                    ],
                ],
            ],
            'yu-gi-oh-001' => $sharedDefinitions['yu-gi-oh-001'],
            'yu-gi-oh-006' => $sharedDefinitions['yu-gi-oh-006'],
            'yu-gi-oh-009' => [
                'name' => 'The Bystial Lubellion',
                'fields' => [
                    'category' => 'Monster',
                    'attribute' => 'LIGHT',
                    'types' => ['Dragon', 'Effect'],
                    'level' => 8,
                    'atk' => '2500',
                    'def' => '3000',
                ],
                'abilities' => [
                    'text-1' => [
                        'kind' => 'effect',
                        'reference_text' => 'Cannot be Normal Summoned/Set. Must be Special Summoned (from your hand or GY) by Tributing 1 Level 6 or higher DARK Dragon monster. You can only Special Summon "The Bystial Lubellion" once per turn this way. You can send this card from your hand to the GY; add 1 "Bystial" monster from your Deck to your hand, except "The Bystial Lubellion". During your Main Phase: You can place 1 "Branded" Continuous Spell/Trap from your Deck face-up on your field. You can only use each effect of "The Bystial Lubellion" once per turn.',
                    ],
                ],
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://codexygo.fr/api/card/v1/search/?search=Le+Bystial+Lubellion&search_type=name&languages=fr%2Cen&page_size=10',
                        'organization' => 'CodexYGO',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
                    ],
                ],
            ],
            'yu-gi-oh-010' => $sharedDefinitions['yu-gi-oh-010'],
            'yu-gi-oh-011' => $sharedDefinitions['yu-gi-oh-011'],
            'yu-gi-oh-013' => [
                'name' => 'Kashtira Unicorn',
                'fields' => [
                    'category' => 'Monster',
                    'attribute' => 'WIND',
                    'types' => ['Psychic', 'Effect'],
                    'level' => 7,
                    'atk' => '2500',
                    'def' => '2100',
                ],
                'abilities' => [
                    'text-1' => [
                        'kind' => 'effect',
                        'reference_text' => 'If you control no monsters, you can Special Summon this card (from your hand). You can only use each of the following effects of "Kashtira Unicorn" once per turn. During your Main Phase: You can add 1 "Kashtira" Spell from your Deck to your hand. When this card declares an attack, or if your opponent activates a monster effect (except during the Damage Step): You can look at your opponent\'s Extra Deck, and if you do, banish 1 monster from it, face-down.',
                    ],
                ],
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://codexygo.fr/api/card/v1/search/?search=Licorne+Kashtira&search_type=name&languages=fr%2Cen&page_size=10',
                        'organization' => 'CodexYGO',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
                    ],
                ],
            ],
            'yu-gi-oh-016' => [
                'name' => 'Mitsu the Insect Ninja',
                'fields' => [
                    'category' => 'Monster',
                    'attribute' => 'WATER',
                    'types' => ['Insect', 'Effect'],
                    'level' => 2,
                    'atk' => '200',
                    'def' => '2100',
                ],
                'abilities' => [
                    'text-1' => [
                        'kind' => 'effect',
                        'reference_text' => 'If you control a "Ninja" card or a face-down Defense Position monster: You can Special Summon this card from your hand. When your opponent activates a monster effect (Quick Effect): You can target 1 face-down Defense Position monster you control; change it to face-up Defense Position, and if you do, change this card to face-down Defense Position, then, if the targeted monster was a "Ninja" monster, except "Mitsu the Insect Ninja", negate that opponent\'s activated effect. You can only use each effect of "Mitsu the Insect Ninja" once per turn.',
                    ],
                ],
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://codexygo.fr/api/card/v1/search/?search=Mitsu+le+Ninja+des+Insectes&search_type=name&languages=fr%2Cen&page_size=10',
                        'organization' => 'CodexYGO',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
                    ],
                ],
            ],
            'yu-gi-oh-022' => $sharedDefinitions['yu-gi-oh-022'],
            'yu-gi-oh-030' => $sharedDefinitions['yu-gi-oh-030'],
            'yu-gi-oh-038' => $sharedDefinitions['yu-gi-oh-038'],
            'yu-gi-oh-039' => $sharedDefinitions['yu-gi-oh-039'],
            'yu-gi-oh-042' => $sharedDefinitions['yu-gi-oh-042'],
            'yu-gi-oh-045' => $sharedDefinitions['yu-gi-oh-045'],
            'yu-gi-oh-048' => $sharedDefinitions['yu-gi-oh-048'],
            'yu-gi-oh-050' => $sharedDefinitions['yu-gi-oh-050'],
            'yu-gi-oh-052' => [
                'name' => 'Black Feather Whirlwind',
                'fields' => ['category' => 'Continuous Spell'],
                'abilities' => [
                    'text-1' => [
                        'kind' => 'effect',
                        'reference_text' => 'Once per turn, if you Special Summon a DARK Synchro Monster from the Extra Deck (except during the Damage Step): You can target 1 of your "Blackwing" monsters, or "Black-Winged Dragon", that is banished or in your GY, with less ATK than that Special Summoned monster; Special Summon it. Once per turn, if a DARK monster you control would be destroyed by battle or card effect, you can remove 1 Black Feather Counter from your field instead.',
                    ],
                ],
                'reference_language' => 'en',
                'sources' => [
                    [
                        'url' => 'https://codexygo.fr/api/card/v1/search/?search=Tourbillon+Plume+Noire&search_type=name&languages=fr%2Cen&page_size=10',
                        'organization' => 'CodexYGO',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'en', 'field' => 'reference_rules'],
                    ],
                ],
            ],
            'yu-gi-oh-053' => $sharedDefinitions['yu-gi-oh-053'],
            'yu-gi-oh-054' => $sharedDefinitions['yu-gi-oh-054'],
            'yu-gi-oh-057' => $sharedDefinitions['yu-gi-oh-057'],
            'yu-gi-oh-061' => $sharedDefinitions['yu-gi-oh-061'],
            'yu-gi-oh-065' => $sharedDefinitions['yu-gi-oh-065'],
            'yu-gi-oh-071' => $sharedDefinitions['yu-gi-oh-071'],
        ],
        'printings' => [
            'yu-gi-oh-tcg-darkwing-blast-fr-otk-dabl-46' => [
                'number' => 'DABL-FR046',
                'rarity' => 'Super Rare',
                'name' => 'Agrégateur Méréologique',
                'card' => 'yu-gi-oh-046',
                'source_identity' => [
                    'provider' => 'otk-expert',
                    'identifier' => 'otk:DABL-46',
                    'language_code' => 'fr',
                    'release' => 'First Edition',
                ],
                'sources' => [
                    [
                        'url' => 'https://www.otk-expert.fr/yugioh/editions/Explosion-de-l-Aile-des-Tenebres/',
                        'organization' => 'OTK-Expert',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'edition'],
                    ],
                    [
                        'url' => 'https://www.otk-expert.fr/cartes/yugioh_ext/DABL/DABL-46.jpg',
                        'organization' => 'OTK-Expert',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_face'],
                    ],
                    [
                        'url' => 'https://codexygo.fr/api/card/v1/search/?search=Agr%C3%A9gateur+M%C3%A9r%C3%A9ologique&search_type=name&languages=fr%2Cen&page_size=10',
                        'organization' => 'CodexYGO',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'localized_rules'],
                    ],
                ],
                'images' => ['front' => 'yu-gi-oh-tcg-darkwing-blast-fr-otk-dabl-46-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Agrégateur Méréologique']],
                            ],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Monstre']]],
                            'attribute' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'TÉNÈBRES']]],
                            'rank' => ['status' => 'known', 'value' => 9],
                            'atk' => ['status' => 'known', 'value' => '2600'],
                            'def' => ['status' => 'known', 'value' => '3000'],
                            'types' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'Cyberse'],
                                    ['language_code' => 'fr', 'text' => 'Xyz'],
                                    ['language_code' => 'fr', 'text' => 'Effet'],
                                ],
                            ],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'summoning',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'fr', 'text' => '2+ monstres de Niveau 9']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'effect',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => 'Si cette carte est Invoquée par Xyz : vous pouvez envoyer 1 monstre depuis votre Extra Deck au Cimetière. Vous pouvez cibler un nombre de monstres dans votre Cimetière, inférieur ou égal au nombre de Matériels que cette carte a ; détachez un nombre de Matériels de cette carte égal au nombre des cibles dans le Cimetière, et si vous le faites, attachez les cibles à cette carte. Si cette carte est envoyée au Cimetière : vous pouvez cibler 1 carte face recto sur le Terrain ; jusqu\'à la fin de ce tour, annulez ses effets. Vous ne pouvez utiliser chaque effet de "Agrégateur Méréologique" qu\'une fois par tour.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'yu-gi-oh-tcg-darkwing-blast-fr-otk-dabl-1' => [
                'number' => 'DABL-FR001',
                'rarity' => 'Super Rare',
                'name' => 'Aile Noire - Vâta l\'Emblème du Vagabondage',
                'card' => 'yu-gi-oh-001',
                'source_identity' => [
                    'provider' => 'otk-expert',
                    'identifier' => 'otk:DABL-1',
                    'language_code' => 'fr',
                    'release' => 'First Edition',
                ],
                'sources' => [
                    [
                        'url' => 'https://www.otk-expert.fr/yugioh/editions/Explosion-de-l-Aile-des-Tenebres/',
                        'organization' => 'OTK-Expert',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'edition'],
                    ],
                    [
                        'url' => 'https://www.otk-expert.fr/cartes/yugioh_ext/DABL/DABL-1.jpg',
                        'organization' => 'OTK-Expert',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_face'],
                    ],
                    [
                        'url' => 'https://codexygo.fr/api/card/v1/search/?search=Aile+Noire+-+V%C3%A2ta+l%27Embl%C3%A8me+du+Vagabondage&search_type=name&languages=fr%2Cen&page_size=10',
                        'organization' => 'CodexYGO',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'localized_rules'],
                    ],
                ],
                'images' => ['front' => 'yu-gi-oh-tcg-darkwing-blast-fr-otk-dabl-1-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Aile Noire - Vâta l\'Emblème du Vagabondage']],
                            ],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Monstre']]],
                            'attribute' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'TÉNÈBRES']]],
                            'atk' => ['status' => 'known', 'value' => '800'],
                            'def' => ['status' => 'known', 'value' => '0'],
                            'types' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'Bête Ailée'],
                                    ['language_code' => 'fr', 'text' => 'Syntoniseur'],
                                    ['language_code' => 'fr', 'text' => 'Effet'],
                                ],
                            ],
                            'level' => ['status' => 'known', 'value' => 2],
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
                                                'text' => 'Si vous contrôlez un monstre "Aile Noire" ("Aile Noire - Vâta l\'Emblème du Vagabondage" exclu), vous pouvez Invoquer Spécialement cette carte (depuis votre main). Vous ne pouvez Invoquer Spécialement "Aile Noire - Vâta l\'Emblème du Vagabondage" qu\'une fois par tour de cette façon. Durant votre Main Phase : vous pouvez envoyer cette carte sur le Terrain au Cimetière ainsi que min. 1 monstre non-Syntoniseur "Aile Noire" depuis votre Deck, de façon à ce que la somme des Niveaux envoyés soit égale à exactement 8, et si vous le faites, Invoquez Spécialement 1 "Dragon Ailes Sombres" depuis votre Extra Deck, et aussi, vous ne pouvez pas Invoquer Spécialement (monstres TÉNÈBRES exclus) depuis l\'Extra Deck le reste de ce tour. Vous ne pouvez utiliser cet effet de "Aile Noire - Vâta l\'Emblème du Vagabondage" qu\'une fois par tour.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'yu-gi-oh-tcg-darkwing-blast-fr-otk-dabl-6' => [
                'number' => 'DABL-FR006',
                'rarity' => 'Super Rare',
                'name' => 'Bystial Magnamhut',
                'card' => 'yu-gi-oh-006',
                'source_identity' => [
                    'provider' => 'otk-expert',
                    'identifier' => 'otk:DABL-6',
                    'language_code' => 'fr',
                    'release' => 'First Edition',
                ],
                'sources' => [
                    [
                        'url' => 'https://www.otk-expert.fr/yugioh/editions/Explosion-de-l-Aile-des-Tenebres/',
                        'organization' => 'OTK-Expert',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'edition'],
                    ],
                    [
                        'url' => 'https://www.otk-expert.fr/cartes/yugioh_ext/DABL/DABL-6.jpg',
                        'organization' => 'OTK-Expert',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_face'],
                    ],
                    [
                        'url' => 'https://codexygo.fr/api/card/v1/search/?search=Bystial+Magnamhut&search_type=name&languages=fr%2Cen&page_size=10',
                        'organization' => 'CodexYGO',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'localized_rules'],
                    ],
                ],
                'images' => ['front' => 'yu-gi-oh-tcg-darkwing-blast-fr-otk-dabl-6-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Bystial Magnamhut']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Monstre']]],
                            'attribute' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'TÉNÈBRES']]],
                            'atk' => ['status' => 'known', 'value' => '2500'],
                            'def' => ['status' => 'known', 'value' => '2000'],
                            'types' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'Dragon'],
                                    ['language_code' => 'fr', 'text' => 'Effet'],
                                ],
                            ],
                            'level' => ['status' => 'known', 'value' => 6],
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
                                                'text' => 'Vous pouvez cibler 1 monstre LUMIÈRE ou TÉNÈBRES dans l\'un des Cimetières ; bannissez-le, et si vous le faites, Invoquez Spécialement cette carte depuis votre main. Ceci est un Effet Rapide si votre adversaire contrôle un monstre. Si cette carte est Invoquée Spécialement : vous pouvez activer cet effet ; durant la End Phase de ce tour, ajoutez 1 monstre Dragon ("Bystial Magnamhut" exclu) depuis votre Deck ou Cimetière à votre main. Vous ne pouvez utiliser chaque effet de "Bystial Magnamhut" qu\'une fois par tour.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'yu-gi-oh-tcg-darkwing-blast-fr-otk-dabl-9' => [
                'number' => 'DABL-FR009',
                'rarity' => 'Secret Rare',
                'name' => 'Le Bystial Lubellion',
                'card' => 'yu-gi-oh-009',
                'source_identity' => [
                    'provider' => 'otk-expert',
                    'identifier' => 'otk:DABL-9',
                    'language_code' => 'fr',
                    'release' => 'First Edition',
                ],
                'sources' => [
                    [
                        'url' => 'https://www.otk-expert.fr/yugioh/editions/Explosion-de-l-Aile-des-Tenebres/',
                        'organization' => 'OTK-Expert',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'edition'],
                    ],
                    [
                        'url' => 'https://www.otk-expert.fr/cartes/yugioh_ext/DABL/DABL-9.jpg',
                        'organization' => 'OTK-Expert',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_face'],
                    ],
                    [
                        'url' => 'https://codexygo.fr/api/card/v1/search/?search=Le+Bystial+Lubellion&search_type=name&languages=fr%2Cen&page_size=10',
                        'organization' => 'CodexYGO',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'localized_rules'],
                    ],
                ],
                'images' => ['front' => 'yu-gi-oh-tcg-darkwing-blast-fr-otk-dabl-9-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Le Bystial Lubellion']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Monstre']]],
                            'attribute' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'LUMIÈRE']]],
                            'atk' => ['status' => 'known', 'value' => '2500'],
                            'def' => ['status' => 'known', 'value' => '3000'],
                            'types' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'Dragon'],
                                    ['language_code' => 'fr', 'text' => 'Effet'],
                                ],
                            ],
                            'level' => ['status' => 'known', 'value' => 8],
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
                                                'text' => 'Ni Invocable Normalement ni Posable Normalement. Uniquement Invocable Spécialement (depuis votre main ou Cimetière) en Sacrifiant 1 monstre TÉNÈBRES Dragon de min. Niveau 6. Vous ne pouvez Invoquer Spécialement "Le Bystial Lubellion" qu\'une fois par tour de cette façon. Vous pouvez envoyer cette carte depuis votre main au Cimetière ; ajoutez 1 monstre "Bystial" ("Le Bystial Lubellion" exclu) depuis votre Deck à votre main. Durant votre Main Phase : vous pouvez placer face recto 1 Magie Continue/Piège Continu "Marqué" depuis votre Deck sur votre Terrain. Vous ne pouvez utiliser chaque effet de "Le Bystial Lubellion" qu\'une fois par tour.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'yu-gi-oh-tcg-darkwing-blast-fr-otk-dabl-10' => [
                'number' => 'DABL-FR010',
                'rarity' => 'Ultra Rare',
                'name' => 'Le Bystial Alba Los',
                'card' => 'yu-gi-oh-010',
                'source_identity' => [
                    'provider' => 'otk-expert',
                    'identifier' => 'otk:DABL-10',
                    'language_code' => 'fr',
                    'release' => 'First Edition',
                ],
                'sources' => [
                    [
                        'url' => 'https://www.otk-expert.fr/yugioh/editions/Explosion-de-l-Aile-des-Tenebres/',
                        'organization' => 'OTK-Expert',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'edition'],
                    ],
                    [
                        'url' => 'https://www.otk-expert.fr/cartes/yugioh_ext/DABL/DABL-10.jpg',
                        'organization' => 'OTK-Expert',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_face'],
                    ],
                    [
                        'url' => 'https://codexygo.fr/api/card/v1/search/?search=Le+Bystial+Alba+Los&search_type=name&languages=fr%2Cen&page_size=10',
                        'organization' => 'CodexYGO',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'localized_rules'],
                    ],
                ],
                'images' => ['front' => 'yu-gi-oh-tcg-darkwing-blast-fr-otk-dabl-10-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Le Bystial Alba Los']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Monstre']]],
                            'attribute' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'LUMIÈRE']]],
                            'atk' => ['status' => 'known', 'value' => '3500'],
                            'def' => ['status' => 'known', 'value' => '3500'],
                            'types' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'Dragon'],
                                    ['language_code' => 'fr', 'text' => 'Effet'],
                                ],
                            ],
                            'level' => ['status' => 'known', 'value' => 12],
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
                                                'text' => 'Ni Invocable Normalement ni Posable Normalement. Uniquement Invocable Spécialement (depuis votre main ou Cimetière) en Sacrifiant 2 monstres "Bystial". Tant que cette carte, Invoquée de cette façon, est dans la Zone Monstre, annulez les effets de tous les Monstres Rituels, Fusion, Synchro, Xyz et Lien face recto sur le Terrain. Si cette carte face recto contrôlée par son propriétaire quitte le Terrain à cause d\'un effet de carte de l\'adversaire : jusqu\'à la End Phase de votre adversaire, vous pouvez bannir face recto toutes les cartes face verso dans les Extra Decks.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'yu-gi-oh-tcg-darkwing-blast-fr-otk-dabl-11' => [
                'number' => 'DABL-FR011',
                'rarity' => 'Secret Rare',
                'name' => 'Éclatante Cartésia, la Vertueuse',
                'card' => 'yu-gi-oh-011',
                'source_identity' => [
                    'provider' => 'otk-expert',
                    'identifier' => 'otk:DABL-11',
                    'language_code' => 'fr',
                    'release' => 'First Edition',
                ],
                'sources' => [
                    [
                        'url' => 'https://www.otk-expert.fr/yugioh/editions/Explosion-de-l-Aile-des-Tenebres/',
                        'organization' => 'OTK-Expert',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'edition'],
                    ],
                    [
                        'url' => 'https://www.otk-expert.fr/cartes/yugioh_ext/DABL/DABL-11.jpg',
                        'organization' => 'OTK-Expert',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_face'],
                    ],
                    [
                        'url' => 'https://codexygo.fr/api/card/v1/search/?search=%C3%89clatante+Cart%C3%A9sia%2C+la+Vertueuse&search_type=name&languages=fr%2Cen&page_size=10',
                        'organization' => 'CodexYGO',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'localized_rules'],
                    ],
                ],
                'images' => ['front' => 'yu-gi-oh-tcg-darkwing-blast-fr-otk-dabl-11-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Éclatante Cartésia, la Vertueuse']],
                            ],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Monstre']]],
                            'attribute' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'LUMIÈRE']]],
                            'atk' => ['status' => 'known', 'value' => '1500'],
                            'def' => ['status' => 'known', 'value' => '1500'],
                            'types' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'Magicien'],
                                    ['language_code' => 'fr', 'text' => 'Syntoniseur'],
                                    ['language_code' => 'fr', 'text' => 'Effet'],
                                ],
                            ],
                            'level' => ['status' => 'known', 'value' => 4],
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
                                                'text' => 'Si vous avez "Albaz le Déchu" dans votre Terrain ou Cimetière : vous pouvez Invoquer Spécialement cette carte depuis votre main. Durant la Main Phase (Effet Rapide) : vous pouvez Invoquer par Fusion 1 Monstre Fusion de min. Niveau 8 depuis votre Extra Deck, en utilisant des monstres depuis votre main ou Terrain. Durant la End Phase, si un ou plusieurs Monstres Fusion ont été envoyés à votre Cimetière ce tour : vous pouvez ajouter cette carte depuis le Cimetière à votre main. Vous ne pouvez utiliser chaque effet de "Éclatante Cartésia, la Vertueuse" qu\'une fois par tour.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'yu-gi-oh-tcg-darkwing-blast-fr-otk-dabl-13' => [
                'number' => 'DABL-FR013',
                'rarity' => 'Ultra Rare',
                'name' => 'Licorne Kashtira',
                'card' => 'yu-gi-oh-013',
                'source_identity' => [
                    'provider' => 'otk-expert',
                    'identifier' => 'otk:DABL-13',
                    'language_code' => 'fr',
                    'release' => 'First Edition',
                ],
                'sources' => [
                    [
                        'url' => 'https://www.otk-expert.fr/yugioh/editions/Explosion-de-l-Aile-des-Tenebres/',
                        'organization' => 'OTK-Expert',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'edition'],
                    ],
                    [
                        'url' => 'https://www.otk-expert.fr/cartes/yugioh_ext/DABL/DABL-13.jpg',
                        'organization' => 'OTK-Expert',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_face'],
                    ],
                    [
                        'url' => 'https://codexygo.fr/api/card/v1/search/?search=Licorne+Kashtira&search_type=name&languages=fr%2Cen&page_size=10',
                        'organization' => 'CodexYGO',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'localized_rules'],
                    ],
                ],
                'images' => ['front' => 'yu-gi-oh-tcg-darkwing-blast-fr-otk-dabl-13-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Licorne Kashtira']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Monstre']]],
                            'attribute' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'VENT']]],
                            'atk' => ['status' => 'known', 'value' => '2500'],
                            'def' => ['status' => 'known', 'value' => '2100'],
                            'types' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'Psychique'],
                                    ['language_code' => 'fr', 'text' => 'Effet'],
                                ],
                            ],
                            'level' => ['status' => 'known', 'value' => 7],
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
                                                'text' => 'Si vous ne contrôlez aucun monstre, vous pouvez Invoquer Spécialement cette carte (depuis votre main). Vous ne pouvez utiliser chacun des effets suivants de "Licorne Kashtira" qu\'une fois par tour. Durant votre Main Phase : vous pouvez ajouter 1 Magie "Kashtira" depuis votre Deck à votre main. Lorsque cette carte déclare une attaque, ou si votre adversaire active un effet de monstre (sauf durant la Damage Step) : vous pouvez regarder l\'Extra Deck de votre adversaire, et si vous le faites, bannissez-en face verso 1 monstre.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'yu-gi-oh-tcg-darkwing-blast-fr-otk-dabl-16' => [
                'number' => 'DABL-FR016',
                'rarity' => 'Ultra Rare',
                'name' => 'Mitsu le Ninja des Insectes',
                'card' => 'yu-gi-oh-016',
                'source_identity' => [
                    'provider' => 'otk-expert',
                    'identifier' => 'otk:DABL-16',
                    'language_code' => 'fr',
                    'release' => 'First Edition',
                ],
                'sources' => [
                    [
                        'url' => 'https://www.otk-expert.fr/yugioh/editions/Explosion-de-l-Aile-des-Tenebres/',
                        'organization' => 'OTK-Expert',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'edition'],
                    ],
                    [
                        'url' => 'https://www.otk-expert.fr/cartes/yugioh_ext/DABL/DABL-16.jpg',
                        'organization' => 'OTK-Expert',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_face'],
                    ],
                    [
                        'url' => 'https://codexygo.fr/api/card/v1/search/?search=Mitsu+le+Ninja+des+Insectes&search_type=name&languages=fr%2Cen&page_size=10',
                        'organization' => 'CodexYGO',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'localized_rules'],
                    ],
                ],
                'images' => ['front' => 'yu-gi-oh-tcg-darkwing-blast-fr-otk-dabl-16-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Mitsu le Ninja des Insectes']],
                            ],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Monstre']]],
                            'attribute' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'EAU']]],
                            'atk' => ['status' => 'known', 'value' => '200'],
                            'def' => ['status' => 'known', 'value' => '2100'],
                            'types' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'Insecte'],
                                    ['language_code' => 'fr', 'text' => 'Effet'],
                                ],
                            ],
                            'level' => ['status' => 'known', 'value' => 2],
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
                                                'text' => 'Si vous contrôlez une carte "Ninja" ou un monstre en Position de Défense face verso : vous pouvez Invoquer Spécialement cette carte depuis votre main. Lorsque votre adversaire active un effet de monstre (Effet Rapide) : vous pouvez cibler 1 monstre en Position de Défense face verso que vous contrôlez ; changez-le en Position de Défense face recto, et si vous le faites, changez cette carte en Position de Défense face verso, puis, si le monstre ciblé était un monstre "Ninja" ("Mitsu le Ninja des Insectes" exclu), annulez l\'effet activé de l\'adversaire. Vous ne pouvez utiliser chaque effet de "Mitsu le Ninja des Insectes" qu\'une fois par tour.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'yu-gi-oh-tcg-darkwing-blast-fr-otk-dabl-22' => [
                'number' => 'DABL-FR022',
                'rarity' => 'Secret Rare',
                'name' => 'Enflamment Phénix, le Dracossassin',
                'card' => 'yu-gi-oh-022',
                'source_identity' => [
                    'provider' => 'otk-expert',
                    'identifier' => 'otk:DABL-22',
                    'language_code' => 'fr',
                    'release' => 'First Edition',
                ],
                'sources' => [
                    [
                        'url' => 'https://www.otk-expert.fr/yugioh/editions/Explosion-de-l-Aile-des-Tenebres/',
                        'organization' => 'OTK-Expert',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'edition'],
                    ],
                    [
                        'url' => 'https://www.otk-expert.fr/cartes/yugioh_ext/DABL/DABL-22.jpg',
                        'organization' => 'OTK-Expert',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_face'],
                    ],
                    [
                        'url' => 'https://codexygo.fr/api/card/v1/search/?search=Enflamment+Ph%C3%A9nix%2C+le+Dracossassin&search_type=name&languages=fr%2Cen&page_size=10',
                        'organization' => 'CodexYGO',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'localized_rules'],
                    ],
                ],
                'images' => ['front' => 'yu-gi-oh-tcg-darkwing-blast-fr-otk-dabl-22-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Enflamment Phénix, le Dracossassin']],
                            ],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Monstre']]],
                            'attribute' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'FEU']]],
                            'pendulum_scale_left' => ['status' => 'known', 'value' => 7],
                            'atk' => ['status' => 'known', 'value' => '1700'],
                            'def' => ['status' => 'known', 'value' => '1900'],
                            'pendulum_scale_right' => ['status' => 'known', 'value' => 7],
                            'types' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'Guerrier'],
                                    ['language_code' => 'fr', 'text' => 'Pendule'],
                                    ['language_code' => 'fr', 'text' => 'Effet'],
                                ],
                            ],
                            'level' => ['status' => 'known', 'value' => 4],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'pendulum',
                                    'title' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Effet Pendule']]],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => 'Durant votre Main Phase : vous pouvez mélanger 1 Monstre Pendule face recto depuis votre Extra Deck dans le Deck, puis ajoutez 1 monstre non-Pendule "Dracossassin" ou "Chevaliardent" depuis votre Deck à votre main. Vous ne pouvez utiliser cet effet de "Enflamment Phénix, le Dracossassin" qu\'une fois par tour.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'effect',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => "(Cette carte est toujours traitée comme une carte \"Chevaliardent\".)\nSi cette carte sur le Terrain est détruite au combat ou par un effet de carte : vous pouvez Invoquer Spécialement 1 monstre \"Dracossassin\" ou \"Chevaliardent\" (\"Enflamment Phénix, le Dracossassin\" exclu) depuis votre Deck, et si vous le faites, il est traité comme un Syntoniseur. Vous ne pouvez utiliser cet effet de \"Enflamment Phénix, le Dracossassin\" qu'une fois par tour.",
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'yu-gi-oh-tcg-darkwing-blast-fr-otk-dabl-30' => [
                'number' => 'DABL-FR030',
                'rarity' => 'Secret Rare',
                'name' => 'Mademoiselle Labrynth du Château d\'Argent',
                'card' => 'yu-gi-oh-030',
                'group' => 'yu-gi-oh-dabl-lady-labrynth',
                'source_identity' => [
                    'provider' => 'otk-expert',
                    'identifier' => 'otk:DABL-30',
                    'language_code' => 'fr',
                    'release' => 'First Edition',
                ],
                'sources' => [
                    [
                        'url' => 'https://www.otk-expert.fr/yugioh/editions/Explosion-de-l-Aile-des-Tenebres/',
                        'organization' => 'OTK-Expert',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'edition'],
                    ],
                    [
                        'url' => 'https://www.otk-expert.fr/cartes/yugioh_ext/DABL/DABL-30.jpg',
                        'organization' => 'OTK-Expert',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_face'],
                    ],
                    [
                        'url' => 'https://codexygo.fr/api/card/v1/search/?search=Mademoiselle+Labrynth+du+Ch%C3%A2teau+d%27Argent&search_type=name&languages=fr%2Cen&page_size=10',
                        'organization' => 'CodexYGO',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'localized_rules'],
                    ],
                ],
                'images' => ['front' => 'yu-gi-oh-tcg-darkwing-blast-fr-otk-dabl-30-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Mademoiselle Labrynth du Château d\'Argent']],
                            ],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Monstre']]],
                            'attribute' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'TÉNÈBRES']]],
                            'atk' => ['status' => 'known', 'value' => '3000'],
                            'def' => ['status' => 'known', 'value' => '2900'],
                            'types' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Démon'], ['language_code' => 'fr', 'text' => 'Effet']],
                            ],
                            'level' => ['status' => 'known', 'value' => 8],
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
                                                'text' => 'Tant que vous contrôlez une carte Posée, votre adversaire ne peut pas cibler cette carte avec des effets de carte, et aussi, elle ne peut pas être détruite par des effets de carte de votre adversaire. Vous ne pouvez utiliser chacun des effets suivants de "Mademoiselle Labrynth du Château d\'Argent" qu\'une fois par tour. Si une carte ou effet "Labrynth" ("Mademoiselle Labrynth du Château d\'Argent" exclu) ou une Carte Piège Normal a été activé ce tour (Effet Rapide) : vous pouvez Invoquer Spécialement cette carte depuis votre main en Position de Défense. Lorsqu\'une Carte Piège Normal est activée (Effet Rapide) : vous pouvez Poser 1 Piège Normal de nom différent directement depuis votre Deck.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'yu-gi-oh-tcg-darkwing-blast-fr-otk-dabl-38' => [
                'number' => 'DABL-FR038',
                'rarity' => 'Super Rare',
                'name' => 'Tarotrayonition, Princesse de la Prédiction',
                'card' => 'yu-gi-oh-038',
                'source_identity' => [
                    'provider' => 'otk-expert',
                    'identifier' => 'otk:DABL-38',
                    'language_code' => 'fr',
                    'release' => 'First Edition',
                ],
                'sources' => [
                    [
                        'url' => 'https://www.otk-expert.fr/yugioh/editions/Explosion-de-l-Aile-des-Tenebres/',
                        'organization' => 'OTK-Expert',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'edition'],
                    ],
                    [
                        'url' => 'https://www.otk-expert.fr/cartes/yugioh_ext/DABL/DABL-38.jpg',
                        'organization' => 'OTK-Expert',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_face'],
                    ],
                    [
                        'url' => 'https://codexygo.fr/api/card/v1/search/?search=Tarotrayonition%2C+Princesse+de+la+Pr%C3%A9diction&search_type=name&languages=fr%2Cen&page_size=10',
                        'organization' => 'CodexYGO',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'localized_rules'],
                    ],
                ],
                'images' => ['front' => 'yu-gi-oh-tcg-darkwing-blast-fr-otk-dabl-38-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Tarotrayonition, Princesse de la Prédiction']],
                            ],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Monstre']]],
                            'attribute' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'TÉNÈBRES']]],
                            'atk' => ['status' => 'known', 'value' => '1200'],
                            'def' => ['status' => 'known', 'value' => '2700'],
                            'types' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'Elfe'],
                                    ['language_code' => 'fr', 'text' => 'Rituel'],
                                    ['language_code' => 'fr', 'text' => 'Flip'],
                                    ['language_code' => 'fr', 'text' => 'Effet'],
                                ],
                            ],
                            'level' => ['status' => 'known', 'value' => 9],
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
                                                'text' => "Vous pouvez Invoquer Rituellement cette carte avec \"Rituel des Enfers de la Prédiction\". Uniquement Invocable Rituellement, ou Invocable Spécialement avec \"Tarotrayon, Princesse de la Prédiction\". Vous ne pouvez utiliser chaque effet de \"Tarotrayonition, Princesse de la Prédiction\" qu'une fois par tour. (Effet Rapide) : vous pouvez activer 1 de ces effets ;\n● Retournez un nombre de votre choix de monstres face verso que vous contrôlez en Position de Défense face recto.\n● Retournez un nombre de votre choix de monstres face recto que vous contrôlez en Position de Défense face verso.\nFLIP : Vous pouvez Invoquer Spécialement 1 monstre Flip depuis votre Deck en Position de Défense face verso.",
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'yu-gi-oh-tcg-darkwing-blast-fr-otk-dabl-39' => [
                'number' => 'DABL-FR039',
                'rarity' => 'Secret Rare',
                'name' => 'Rulkallos des Tiarmentations',
                'card' => 'yu-gi-oh-039',
                'source_identity' => [
                    'provider' => 'otk-expert',
                    'identifier' => 'otk:DABL-39',
                    'language_code' => 'fr',
                    'release' => 'First Edition',
                ],
                'sources' => [
                    [
                        'url' => 'https://www.otk-expert.fr/yugioh/editions/Explosion-de-l-Aile-des-Tenebres/',
                        'organization' => 'OTK-Expert',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'edition'],
                    ],
                    [
                        'url' => 'https://www.otk-expert.fr/cartes/yugioh_ext/DABL/DABL-39.jpg',
                        'organization' => 'OTK-Expert',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_face'],
                    ],
                    [
                        'url' => 'https://codexygo.fr/api/card/v1/search/?search=Rulkallos+des+Tiarmentations&search_type=name&languages=fr%2Cen&page_size=10',
                        'organization' => 'CodexYGO',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'localized_rules'],
                    ],
                ],
                'images' => ['front' => 'yu-gi-oh-tcg-darkwing-blast-fr-otk-dabl-39-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Rulkallos des Tiarmentations']],
                            ],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Monstre']]],
                            'attribute' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'EAU']]],
                            'atk' => ['status' => 'known', 'value' => '3000'],
                            'def' => ['status' => 'known', 'value' => '2500'],
                            'types' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'Aqua'],
                                    ['language_code' => 'fr', 'text' => 'Fusion'],
                                    ['language_code' => 'fr', 'text' => 'Effet'],
                                ],
                            ],
                            'level' => ['status' => 'known', 'value' => 8],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'summoning',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => '"Kitkallos des Tiarmentations" + 1 monstre "Tiarmentations"',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'effect',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => 'Les autres monstres Aqua que vous contrôlez ne peuvent pas être détruits au combat. Vous ne pouvez utiliser chacun des effets suivants de "Rulkallos des Tiarmentations" qu\'une fois par tour. Lorsque votre adversaire active une carte ou un effet qui inclut un effet qui Invoque Spécialement un ou plusieurs monstres (Effet Rapide) : vous pouvez annuler l\'activation, et si vous le faites, détruisez-la, puis, envoyez 1 carte "Tiarmentations" depuis votre main ou Terrain face recto au Cimetière. Si cette carte Invoquée par Fusion est envoyée au Cimetière par un effet de carte : vous pouvez Invoquer Spécialement cette carte.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'yu-gi-oh-tcg-darkwing-blast-fr-otk-dabl-42' => [
                'number' => 'DABL-FR042',
                'rarity' => 'Ultra Rare',
                'name' => 'Dragon d\'Assaut Ailes Sombres',
                'card' => 'yu-gi-oh-042',
                'source_identity' => [
                    'provider' => 'otk-expert',
                    'identifier' => 'otk:DABL-42',
                    'language_code' => 'fr',
                    'release' => 'First Edition',
                ],
                'sources' => [
                    [
                        'url' => 'https://www.otk-expert.fr/yugioh/editions/Explosion-de-l-Aile-des-Tenebres/',
                        'organization' => 'OTK-Expert',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'edition'],
                    ],
                    [
                        'url' => 'https://www.otk-expert.fr/cartes/yugioh_ext/DABL/DABL-42.jpg',
                        'organization' => 'OTK-Expert',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_face'],
                    ],
                    [
                        'url' => 'https://codexygo.fr/api/card/v1/search/?search=Dragon+d%27Assaut+Ailes+Sombres&search_type=name&languages=fr%2Cen&page_size=10',
                        'organization' => 'CodexYGO',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'localized_rules'],
                    ],
                ],
                'images' => ['front' => 'yu-gi-oh-tcg-darkwing-blast-fr-otk-dabl-42-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Dragon d\'Assaut Ailes Sombres']],
                            ],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Monstre']]],
                            'attribute' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'TÉNÈBRES']]],
                            'atk' => ['status' => 'known', 'value' => '3200'],
                            'def' => ['status' => 'known', 'value' => '2800'],
                            'types' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'Dragon'],
                                    ['language_code' => 'fr', 'text' => 'Synchro'],
                                    ['language_code' => 'fr', 'text' => 'Effet'],
                                ],
                            ],
                            'level' => ['status' => 'known', 'value' => 10],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'summoning',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => '1 Monstre Synchro Syntoniseur + 1+ monstre non-Syntoniseur',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'effect',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => 'Uniquement soit Invocable par Synchronisation soit Invocable Spécialement depuis votre Extra Deck en bannissant 1 Monstre Synchro Syntoniseur et 1 "Dragon Ailes Sombres" depuis votre Terrain face recto et/ou Cimetière. Chaque fois que votre adversaire active un effet de monstre, placez 1 Compteur Plumes Noires sur cette carte lorsque l\'effet est résolu, et si vous le faites, infligez 700 points de dommages à votre adversaire. Durant le tour de votre adversaire (Effet Rapide) : vous pouvez Sacrifier cette carte avec min. 4 Compteurs Plumes Noires sur elle ; détruisez toutes les cartes sur le Terrain.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'yu-gi-oh-tcg-darkwing-blast-fr-otk-dabl-45' => [
                'number' => 'DABL-FR045',
                'rarity' => 'Super Rare',
                'name' => 'Shangri-Ira Kashtira',
                'card' => 'yu-gi-oh-045',
                'source_identity' => [
                    'provider' => 'otk-expert',
                    'identifier' => 'otk:DABL-45',
                    'language_code' => 'fr',
                    'release' => 'First Edition',
                ],
                'sources' => [
                    [
                        'url' => 'https://www.otk-expert.fr/yugioh/editions/Explosion-de-l-Aile-des-Tenebres/',
                        'organization' => 'OTK-Expert',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'edition'],
                    ],
                    [
                        'url' => 'https://www.otk-expert.fr/cartes/yugioh_ext/DABL/DABL-45.jpg',
                        'organization' => 'OTK-Expert',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_face'],
                    ],
                    [
                        'url' => 'https://codexygo.fr/api/card/v1/search/?search=Shangri-Ira+Kashtira&search_type=name&languages=fr%2Cen&page_size=10',
                        'organization' => 'CodexYGO',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'localized_rules'],
                    ],
                ],
                'images' => ['front' => 'yu-gi-oh-tcg-darkwing-blast-fr-otk-dabl-45-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Shangri-Ira Kashtira']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Monstre']]],
                            'attribute' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'FEU']]],
                            'rank' => ['status' => 'known', 'value' => 7],
                            'atk' => ['status' => 'known', 'value' => '0'],
                            'def' => ['status' => 'known', 'value' => '3000'],
                            'types' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'Psychique'],
                                    ['language_code' => 'fr', 'text' => 'Xyz'],
                                    ['language_code' => 'fr', 'text' => 'Effet'],
                                ],
                            ],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'summoning',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'fr', 'text' => '2+ monstres de Niveau 7']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'effect',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => 'Durant chaque Standby Phase : vous pouvez Invoquer Spécialement 1 monstre "Kashtira" depuis votre Deck. Vous ne pouvez utiliser l\'effet précédent de "Shangri-Ira Kashtira" qu\'une fois par tour. Chaque fois qu\'une ou plusieurs cartes détenues et possédées par votre adversaire sont bannies face verso (sauf durant la Damage Step) : vous pouvez choisir 1 Zone Monstre Main ou Zone Magie & Piège inutilisée ; elle ne peut pas être utilisée tant que ce monstre est face recto sur le Terrain. Si cette carte sur le Terrain va être détruite au combat ou par un effet de carte, vous pouvez détacher 1 Matériel de cette carte à la place.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'yu-gi-oh-tcg-darkwing-blast-fr-otk-dabl-48' => [
                'number' => 'DABL-FR048',
                'rarity' => 'Secret Rare',
                'name' => 'Spright de Sprind',
                'card' => 'yu-gi-oh-048',
                'source_identity' => [
                    'provider' => 'otk-expert',
                    'identifier' => 'otk:DABL-48',
                    'language_code' => 'fr',
                    'release' => 'First Edition',
                ],
                'sources' => [
                    [
                        'url' => 'https://www.otk-expert.fr/yugioh/editions/Explosion-de-l-Aile-des-Tenebres/',
                        'organization' => 'OTK-Expert',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'edition'],
                    ],
                    [
                        'url' => 'https://www.otk-expert.fr/cartes/yugioh_ext/DABL/DABL-48.jpg',
                        'organization' => 'OTK-Expert',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_face'],
                    ],
                    [
                        'url' => 'https://codexygo.fr/api/card/v1/search/?search=Spright+de+Sprind&search_type=name&languages=fr%2Cen&page_size=10',
                        'organization' => 'CodexYGO',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'localized_rules'],
                    ],
                ],
                'images' => ['front' => 'yu-gi-oh-tcg-darkwing-blast-fr-otk-dabl-48-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Spright de Sprind']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Monstre']]],
                            'attribute' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'FEU']]],
                            'link' => ['status' => 'known', 'value' => 2],
                            'atk' => ['status' => 'known', 'value' => '1400'],
                            'types' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'Tonnerre'],
                                    ['language_code' => 'fr', 'text' => 'Lien'],
                                    ['language_code' => 'fr', 'text' => 'Effet'],
                                ],
                            ],
                            'link_arrows' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => '↗'], ['language_code' => 'fr', 'text' => '↙']],
                            ],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'summoning',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            ['language_code' => 'fr', 'text' => '2 monstres (un monstre de Niveau/Rang/Link 2 inclus)'],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'effect',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => 'Non utilisable comme Matériel Lien le tour où elle est Invoquée par Lien. Vous ne pouvez utiliser qu\'1 des effets suivants de "Spright de Sprind" par tour, et uniquement une fois le tour. Si cette carte est Invoquée par Lien : vous pouvez envoyer 1 monstre de Niveau 2 depuis votre Deck au Cimetière. Si un autre monstre est Invoqué Spécialement tant que cette carte est sur le Terrain (sauf durant la Damage Step) : vous pouvez détacher 1 Matériel d\'un Monstre Xyz que vous contrôlez, puis ciblez 1 monstre sur le Terrain ; renvoyez-le à la main.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'yu-gi-oh-tcg-darkwing-blast-fr-otk-dabl-50' => [
                'number' => 'DABL-FR050',
                'rarity' => 'Secret Rare',
                'name' => 'Dragon du Monde des Mers Zélantis',
                'card' => 'yu-gi-oh-050',
                'source_identity' => [
                    'provider' => 'otk-expert',
                    'identifier' => 'otk:DABL-50',
                    'language_code' => 'fr',
                    'release' => 'First Edition',
                ],
                'sources' => [
                    [
                        'url' => 'https://www.otk-expert.fr/yugioh/editions/Explosion-de-l-Aile-des-Tenebres/',
                        'organization' => 'OTK-Expert',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'edition'],
                    ],
                    [
                        'url' => 'https://www.otk-expert.fr/cartes/yugioh_ext/DABL/DABL-50.jpg',
                        'organization' => 'OTK-Expert',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_face'],
                    ],
                    [
                        'url' => 'https://codexygo.fr/api/card/v1/search/?search=Dragon+du+Monde+des+Mers+Z%C3%A9lantis&search_type=name&languages=fr%2Cen&page_size=10',
                        'organization' => 'CodexYGO',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'localized_rules'],
                    ],
                ],
                'images' => ['front' => 'yu-gi-oh-tcg-darkwing-blast-fr-otk-dabl-50-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Dragon du Monde des Mers Zélantis']],
                            ],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Monstre']]],
                            'attribute' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'EAU']]],
                            'link' => ['status' => 'known', 'value' => 4],
                            'atk' => ['status' => 'known', 'value' => '2500'],
                            'types' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => 'Serpent de Mer'],
                                    ['language_code' => 'fr', 'text' => 'Lien'],
                                    ['language_code' => 'fr', 'text' => 'Effet'],
                                ],
                            ],
                            'link_arrows' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'fr', 'text' => '↑'],
                                    ['language_code' => 'fr', 'text' => '←'],
                                    ['language_code' => 'fr', 'text' => '→'],
                                    ['language_code' => 'fr', 'text' => '↓'],
                                ],
                            ],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'summoning',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'fr', 'text' => '1+ Monstre à Effet']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'effect',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'fr',
                                                'text' => 'Vous ne pouvez contrôler qu\'1 "Dragon du Monde des Mers Zélantis". Vous ne pouvez utiliser chacun des effets suivants de "Dragon du Monde des Mers Zélantis" qu\'une fois par tour. Durant votre Main Phase : vous pouvez bannir tous les monstres sur le Terrain, puis Invoquez Spécialement autant de monstres que possible qui ont été bannis par cet effet, face recto ou en Position de Défense face verso sur le Terrain de leur propriétaire. Durant la Battle Phase (Effet Rapide) : vous pouvez détruire un nombre de cartes sur le Terrain, inférieur ou égal au nombre de monstres co-liés sur le Terrain.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'yu-gi-oh-tcg-darkwing-blast-fr-otk-dabl-52' => [
                'number' => 'DABL-FR052',
                'rarity' => 'Super Rare',
                'name' => 'Tourbillon Plume Noire',
                'card' => 'yu-gi-oh-052',
                'source_identity' => [
                    'provider' => 'otk-expert',
                    'identifier' => 'otk:DABL-52',
                    'language_code' => 'fr',
                    'release' => 'First Edition',
                ],
                'sources' => [
                    [
                        'url' => 'https://www.otk-expert.fr/yugioh/editions/Explosion-de-l-Aile-des-Tenebres/',
                        'organization' => 'OTK-Expert',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'edition'],
                    ],
                    [
                        'url' => 'https://www.otk-expert.fr/cartes/yugioh_ext/DABL/DABL-52.jpg',
                        'organization' => 'OTK-Expert',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_face'],
                    ],
                    [
                        'url' => 'https://codexygo.fr/api/card/v1/search/?search=Tourbillon+Plume+Noire&search_type=name&languages=fr%2Cen&page_size=10',
                        'organization' => 'CodexYGO',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'localized_rules'],
                    ],
                ],
                'images' => ['front' => 'yu-gi-oh-tcg-darkwing-blast-fr-otk-dabl-52-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Tourbillon Plume Noire']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Magie Continue']]],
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
                                                'text' => 'Une fois par tour, si vous Invoquez Spécialement un Monstre Synchro TÉNÈBRES depuis l\'Extra Deck (sauf durant la Damage Step) : vous pouvez cibler 1 de vos "Dragon Ailes Sombres" ou monstres "Aile Noire" qui est banni ou dans votre Cimetière avec une ATK inférieure au monstre Invoqué Spécialement ; Invoquez-le Spécialement. Une fois par tour, si un monstre TÉNÈBRES que vous contrôlez va être détruit au combat ou par un effet de carte, vous pouvez retirer 1 Compteur Plumes Noires depuis votre Terrain à la place.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'yu-gi-oh-tcg-darkwing-blast-fr-otk-dabl-53' => [
                'number' => 'DABL-FR053',
                'rarity' => 'Super Rare',
                'name' => 'Regain du Marqué',
                'card' => 'yu-gi-oh-053',
                'source_identity' => [
                    'provider' => 'otk-expert',
                    'identifier' => 'otk:DABL-53',
                    'language_code' => 'fr',
                    'release' => 'First Edition',
                ],
                'sources' => [
                    [
                        'url' => 'https://www.otk-expert.fr/yugioh/editions/Explosion-de-l-Aile-des-Tenebres/',
                        'organization' => 'OTK-Expert',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'edition'],
                    ],
                    [
                        'url' => 'https://www.otk-expert.fr/cartes/yugioh_ext/DABL/DABL-53.jpg',
                        'organization' => 'OTK-Expert',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_face'],
                    ],
                    [
                        'url' => 'https://codexygo.fr/api/card/v1/search/?search=Regain+du+Marqu%C3%A9&search_type=name&languages=fr%2Cen&page_size=10',
                        'organization' => 'CodexYGO',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'localized_rules'],
                    ],
                ],
                'images' => ['front' => 'yu-gi-oh-tcg-darkwing-blast-fr-otk-dabl-53-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Regain du Marqué']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Magie Continue']]],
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
                                                'text' => 'Si un ou plusieurs monstres LUMIÈRE ou TÉNÈBRES sont bannis (sauf durant la Damage Step) : vous pouvez cibler 1 de ces monstres ; placez le monstre au-dessous du Deck, et si vous le faites, piochez 1 carte. Vous ne pouvez utiliser cet effet de "Regain du Marqué" qu\'une fois par tour. Une fois par tour, si votre adversaire Invoque Normalement ou Spécialement un monstre (sauf durant la Damage Step) : vous pouvez cibler 1 monstre "Bystial" dans votre Cimetière ; Invoquez-le Spécialement. Vous ne pouvez activer cet effet de "Regain du Marqué" qu\'une fois par Chaîne.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'yu-gi-oh-tcg-darkwing-blast-fr-otk-dabl-54' => [
                'number' => 'DABL-FR054',
                'rarity' => 'Commune',
                'name' => 'Bataille Décisive de Golgonda',
                'card' => 'yu-gi-oh-054',
                'source_identity' => [
                    'provider' => 'otk-expert',
                    'identifier' => 'otk:DABL-54',
                    'language_code' => 'fr',
                    'release' => 'First Edition',
                ],
                'sources' => [
                    [
                        'url' => 'https://www.otk-expert.fr/yugioh/editions/Explosion-de-l-Aile-des-Tenebres/',
                        'organization' => 'OTK-Expert',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'edition'],
                    ],
                    [
                        'url' => 'https://www.otk-expert.fr/cartes/yugioh_ext/DABL/DABL-54.jpg',
                        'organization' => 'OTK-Expert',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_face'],
                    ],
                    [
                        'url' => 'https://codexygo.fr/api/card/v1/search/?search=Bataille+D%C3%A9cisive+de+Golgonda&search_type=name&languages=fr%2Cen&page_size=10',
                        'organization' => 'CodexYGO',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'localized_rules'],
                    ],
                ],
                'images' => ['front' => 'yu-gi-oh-tcg-darkwing-blast-fr-otk-dabl-54-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Bataille Décisive de Golgonda']],
                            ],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Magie Continue']]],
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
                                                'text' => 'Le nom de cette carte devient "Grande Mer de Sable - Gold Golgonda" tant qu\'elle est sur le Terrain ou dans le Cimetière. Une fois par tour, si une ou plusieurs cartes que vous contrôlez vont être détruites au combat ou par un effet de carte, vous pouvez envoyer 1 Monstre Fusion qui mentionne "Albaz le Déchu" comme Matériel depuis votre Extra Deck au Cimetière à la place. Durant la End Phase, si vous avez "Albaz le Déchu" sur votre Terrain ou dans votre Cimetière : vous pouvez Invoquer Spécialement 1 monstre "Springans" depuis votre main ou Deck. Vous ne pouvez utiliser cet effet de "Bataille Décisive de Golgonda" qu\'une fois par tour.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'yu-gi-oh-tcg-darkwing-blast-fr-otk-dabl-57' => [
                'number' => 'DABL-FR057',
                'rarity' => 'Commune',
                'name' => 'Battement de Cœur des Tiarmentations',
                'card' => 'yu-gi-oh-057',
                'source_identity' => [
                    'provider' => 'otk-expert',
                    'identifier' => 'otk:DABL-57',
                    'language_code' => 'fr',
                    'release' => 'First Edition',
                ],
                'sources' => [
                    [
                        'url' => 'https://www.otk-expert.fr/yugioh/editions/Explosion-de-l-Aile-des-Tenebres/',
                        'organization' => 'OTK-Expert',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'edition'],
                    ],
                    [
                        'url' => 'https://www.otk-expert.fr/cartes/yugioh_ext/DABL/DABL-57.jpg',
                        'organization' => 'OTK-Expert',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_face'],
                    ],
                    [
                        'url' => 'https://codexygo.fr/api/card/v1/search/?search=Battement+de+Coeur+des+Tiarmentations&search_type=name&languages=fr%2Cen&page_size=10',
                        'organization' => 'CodexYGO',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'localized_rules'],
                    ],
                ],
                'images' => ['front' => 'yu-gi-oh-tcg-darkwing-blast-fr-otk-dabl-57-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Battement de Cœur des Tiarmentations']],
                            ],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Magie Jeu-Rapide']]],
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
                                                'text' => 'Ciblez 1 Magie/Piège sur le Terrain, ou vous pouvez en cibler 2 si vous contrôlez "Visas Starfrost" ; mélangez-les dans le Deck, puis envoyez 1 carte depuis votre main au Cimetière. Si cette carte est envoyée au Cimetière par un effet de carte : vous pouvez cibler 1 Piège "Tiarmentations" dans votre Cimetière ; ajoutez-le à votre main. Vous ne pouvez utiliser qu\'1 effet de "Battement de Cœur des Tiarmentations" par tour, et uniquement une fois le tour.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'yu-gi-oh-tcg-darkwing-blast-fr-otk-dabl-61' => [
                'number' => 'DABL-FR061',
                'rarity' => 'Ultra Rare',
                'name' => 'Cahier Art Ninjitsu du Mystère',
                'card' => 'yu-gi-oh-061',
                'source_identity' => [
                    'provider' => 'otk-expert',
                    'identifier' => 'otk:DABL-61',
                    'language_code' => 'fr',
                    'release' => 'First Edition',
                ],
                'sources' => [
                    [
                        'url' => 'https://www.otk-expert.fr/yugioh/editions/Explosion-de-l-Aile-des-Tenebres/',
                        'organization' => 'OTK-Expert',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'edition'],
                    ],
                    [
                        'url' => 'https://www.otk-expert.fr/cartes/yugioh_ext/DABL/DABL-61.jpg',
                        'organization' => 'OTK-Expert',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_face'],
                    ],
                    [
                        'url' => 'https://codexygo.fr/api/card/v1/search/?search=Cahier+Art+Ninjitsu+du+Myst%C3%A8re&search_type=name&languages=fr%2Cen&page_size=10',
                        'organization' => 'CodexYGO',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'localized_rules'],
                    ],
                ],
                'images' => ['front' => 'yu-gi-oh-tcg-darkwing-blast-fr-otk-dabl-61-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Cahier Art Ninjitsu du Mystère']],
                            ],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Magie Jeu-Rapide']]],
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
                                                'text' => 'Si votre adversaire contrôle une carte : vous pouvez Poser max. 1 monstre "Ninja" et max. 1 Magie/Piège "Ninjitsu" ou "Nin-Jitsu" ("Cahier Art Ninjitsu du Mystère" exclu). Ces cartes viennent depuis votre Deck et/ou Cimetière, mais uniquement 1 peut venir de chaque. Si cette carte Posée sur le Terrain est envoyée au Cimetière : vous pouvez cibler 1 monstre face recto sur le Terrain ; changez-le en Position de Défense face verso. Vous ne pouvez utiliser chaque effet de "Cahier Art Ninjitsu du Mystère" qu\'une fois par tour.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'yu-gi-oh-tcg-darkwing-blast-fr-otk-dabl-65' => [
                'number' => 'DABL-FR065',
                'rarity' => 'Commune',
                'name' => 'Pendule Dragonique',
                'card' => 'yu-gi-oh-065',
                'source_identity' => [
                    'provider' => 'otk-expert',
                    'identifier' => 'otk:DABL-65',
                    'language_code' => 'fr',
                    'release' => 'First Edition',
                ],
                'sources' => [
                    [
                        'url' => 'https://www.otk-expert.fr/yugioh/editions/Explosion-de-l-Aile-des-Tenebres/',
                        'organization' => 'OTK-Expert',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'edition'],
                    ],
                    [
                        'url' => 'https://www.otk-expert.fr/cartes/yugioh_ext/DABL/DABL-65.jpg',
                        'organization' => 'OTK-Expert',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_face'],
                    ],
                    [
                        'url' => 'https://codexygo.fr/api/card/v1/search/?search=Pendule+Dragonique&search_type=name&languages=fr%2Cen&page_size=10',
                        'organization' => 'CodexYGO',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'localized_rules'],
                    ],
                ],
                'images' => ['front' => 'yu-gi-oh-tcg-darkwing-blast-fr-otk-dabl-65-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Pendule Dragonique']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Magie de Terrain']]],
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
                                                'text' => 'Tous les monstres "Dracossassin" sur le Terrain gagnent 300 ATK/DEF. Vous ne pouvez utiliser chacun des effets suivants de "Pendule Dragonique" qu\'une fois par tour. Si un monstre "Dracossassin" Dragon que vous contrôlez active son effet (sauf durant la Damage Step) : vous pouvez cibler 1 carte sur le Terrain ; détruisez-la. Si cette carte sur le Terrain est détruite : vous pouvez soit ajouter à votre main soit Invoquer Spécialement 1 monstre "Dracossassin" ou "Dracosseigneur" depuis votre Deck.',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'yu-gi-oh-tcg-darkwing-blast-fr-otk-dabl-71' => [
                'number' => 'DABL-FR071',
                'rarity' => 'Commune',
                'name' => 'Aile Noire - Ombre Jumelle',
                'card' => 'yu-gi-oh-071',
                'source_identity' => [
                    'provider' => 'otk-expert',
                    'identifier' => 'otk:DABL-71',
                    'language_code' => 'fr',
                    'release' => 'First Edition',
                ],
                'sources' => [
                    [
                        'url' => 'https://www.otk-expert.fr/yugioh/editions/Explosion-de-l-Aile-des-Tenebres/',
                        'organization' => 'OTK-Expert',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'edition'],
                    ],
                    [
                        'url' => 'https://www.otk-expert.fr/cartes/yugioh_ext/DABL/DABL-71.jpg',
                        'organization' => 'OTK-Expert',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'printed_face'],
                    ],
                    [
                        'url' => 'https://codexygo.fr/api/card/v1/search/?search=Aile+Noire+-+Ombre+Jumelle&search_type=name&languages=fr%2Cen&page_size=10',
                        'organization' => 'CodexYGO',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'fr', 'field' => 'localized_rules'],
                    ],
                ],
                'images' => ['front' => 'yu-gi-oh-tcg-darkwing-blast-fr-otk-dabl-71-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'fr', 'text' => 'Aile Noire - Ombre Jumelle']],
                            ],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Carte Piège']]],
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
                                                'text' => 'Mélangez 2 de vos monstres "Aile Noire" (1 Syntoniseur et 1 non-Syntoniseur) qui sont bannis et/ou dans votre Cimetière dans le Deck/Extra Deck ; Invoquez Spécialement 1 "Dragon Ailes Sombres" ou Monstre Synchro "Aile Noire" depuis votre Extra Deck dont le Niveau est égal à la somme des Niveaux de ces 2 monstres. (Ceci est traité comme Invocation Synchro.) Si vous contrôlez min. 2 monstres "Aile Noire", vous pouvez activer cette carte depuis votre main. Vous ne pouvez activer qu\'1 "Aile Noire - Ombre Jumelle" par tour.',
                                            ],
                                        ],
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
        'parent' => ['yu-gi-oh', 'ocg', 'darkwing-blast', 'ja'],
        'definitions' => [
            'yu-gi-oh-042' => $sharedDefinitions['yu-gi-oh-042'],
        ],
        'printings' => [
            'yu-gi-oh-ocg-darkwing-blast-ja-dabl-jp042-secret-rare' => [
                'number' => 'DABL-JP042',
                'rarity' => 'Secret Rare',
                'name' => 'ブラックフェザー・アサルト・ドラゴン',
                'card' => 'yu-gi-oh-042',
                'source_identity' => [
                    'provider' => 'fukufuku-toreka',
                    'identifier' => 'DABL-JP042:Secret Rare',
                    'language_code' => 'ja',
                    'release' => 'Darkwing Blast OCG',
                ],
                'sources' => [
                    [
                        'url' => 'https://yugioh.fukufukutoreka.com/products/detail/48782',
                        'organization' => '福福トレカ',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'ja', 'field' => 'exact_product'],
                    ],
                    [
                        'url' => 'https://db.ygoresources.com/data/card/17797',
                        'organization' => 'YGOResources',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'ja', 'field' => 'reference_rules'],
                    ],
                ],
                'images' => ['front' => 'yu-gi-oh-ocg-darkwing-blast-ja-dabl-jp042-secret-rare-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'ja', 'text' => 'ブラックフェザー・アサルト・ドラゴン']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'ja', 'text' => 'モンスター']]],
                            'attribute' => ['status' => 'known', 'value' => [['language_code' => 'ja', 'text' => '闇']]],
                            'atk' => ['status' => 'known', 'value' => '3200'],
                            'def' => ['status' => 'known', 'value' => '2800'],
                            'types' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'ja', 'text' => 'ドラゴン族'],
                                    ['language_code' => 'ja', 'text' => 'シンクロ'],
                                    ['language_code' => 'ja', 'text' => '効果'],
                                ],
                            ],
                            'level' => ['status' => 'known', 'value' => 10],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'summoning',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'ja', 'text' => 'Ｓモンスターのチューナー＋チューナー以外のモンスター１体以上']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'effect',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'ja',
                                                'text' => "このカードはＳ召喚及び以下の方法でのみ特殊召喚できる。\n●自分のフィールド・墓地から、Ｓモンスターのチューナー１体と「ブラックフェザー・ドラゴン」１体を除外した場合にＥＸデッキから特殊召喚できる。\n①：相手がモンスターの効果を発動する度に、このカードに黒羽カウンターを１つ置き、相手に７００ダメージを与える。\n②：相手ターンに、黒羽カウンターが４つ以上置かれているこのカードをリリースして発動できる。フィールドのカードを全て破壊する。",
                                            ],
                                        ],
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
        'parent' => ['yu-gi-oh', 'ocg-korean', 'darkwing-blast', 'ko'],
        'definitions' => [
            'yu-gi-oh-042' => $sharedDefinitions['yu-gi-oh-042'],
        ],
        'printings' => [
            'yu-gi-oh-ocg-korean-darkwing-blast-ko-dabl-kr042-ultra-rare' => [
                'number' => 'DABL-KR042',
                'rarity' => 'Ultra Rare',
                'name' => '블랙 페더 어썰트 드래곤',
                'card' => 'yu-gi-oh-042',
                'source_identity' => [
                    'provider' => 'uutoy',
                    'identifier' => 'DABL-KR042:Ultra Rare',
                    'language_code' => 'ko',
                    'release' => 'Darkwing Blast OCG',
                ],
                'sources' => [
                    [
                        'url' => 'https://uutoy.kr/product/detail.html?product_no=18950',
                        'organization' => 'UUToy',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'ko', 'field' => 'exact_product'],
                    ],
                    [
                        'url' => 'https://db.ygoresources.com/data/card/17797',
                        'organization' => 'YGOResources',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'ko', 'field' => 'reference_rules'],
                    ],
                ],
                'images' => ['front' => 'yu-gi-oh-ocg-korean-darkwing-blast-ko-dabl-kr042-ultra-rare-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => 'ko', 'text' => '블랙 페더 어썰트 드래곤']]],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'ko', 'text' => '몬스터']]],
                            'attribute' => ['status' => 'known', 'value' => [['language_code' => 'ko', 'text' => '어둠']]],
                            'atk' => ['status' => 'known', 'value' => '3200'],
                            'def' => ['status' => 'known', 'value' => '2800'],
                            'types' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'ko', 'text' => '드래곤족'],
                                    ['language_code' => 'ko', 'text' => '싱크로'],
                                    ['language_code' => 'ko', 'text' => '효과'],
                                ],
                            ],
                            'level' => ['status' => 'known', 'value' => 10],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'summoning',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [['language_code' => 'ko', 'text' => '싱크로 몬스터의 튜너 ＋ 튜너 이외의 몬스터 1장 이상']],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'effect',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'ko',
                                                'text' => '이 카드는 싱크로 소환 및 이하의 방법으로만 특수 소환할 수 있다. ●자신의 필드(앞면 표시) / 묘지에서, 싱크로 몬스터의 튜너 1장과 "블랙 페더 드래곤" 1장을 제외했을 경우에 엑스트라 덱에서 특수 소환할 수 있다. ①: 상대가 몬스터의 효과를 발동할 때마다, 이 카드에 검은 날개 카운터를 1개 놓고, 상대에게 700 데미지를 준다. ②: 상대 턴에, 검은 날개 카운터가 4개 이상 놓여 있는 이 카드를 릴리스하고 발동할 수 있다. 필드의 카드를 전부 파괴한다.',
                                            ],
                                        ],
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
        'parent' => ['yu-gi-oh', 'tcg', 'darkwing-blast', 'de'],
        'definitions' => [
            'yu-gi-oh-042' => $sharedDefinitions['yu-gi-oh-042'],
        ],
        'printings' => [
            'yu-gi-oh-tcg-darkwing-blast-de-dabl-de042-ultra-rare' => [
                'number' => 'DABL-DE042',
                'rarity' => 'Ultra Rare',
                'name' => 'Schwarz geflügelter Sturmangriffs-Drache',
                'card' => 'yu-gi-oh-042',
                'source_identity' => [
                    'provider' => 'trader-online',
                    'identifier' => 'DABL-DE042:Ultra Rare',
                    'language_code' => 'de',
                    'release' => 'First Edition',
                ],
                'sources' => [
                    [
                        'url' => 'https://trader-online.de/yu-gi-oh/einzelkarten/deutsch-komplett/schwarz-gefluegelter-sturmangriffs-drache.html',
                        'organization' => 'Trader-Online',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'de', 'field' => 'exact_product'],
                    ],
                    [
                        'url' => 'https://db.ygoresources.com/data/card/17797',
                        'organization' => 'YGOResources',
                        'kind' => 'observation',
                        'accessed_on' => '2026-12-01',
                        'scope' => ['language_code' => 'de', 'field' => 'reference_rules'],
                    ],
                ],
                'images' => ['front' => 'yu-gi-oh-tcg-darkwing-blast-de-dabl-de042-ultra-rare-front'],
                'observation' => [
                    'snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => [
                                'status' => 'known',
                                'value' => [['language_code' => 'de', 'text' => 'Schwarz geflügelter Sturmangriffs-Drache']],
                            ],
                            'subtitle' => ['status' => 'absent'],
                            'flavor_text' => ['status' => 'absent'],
                            'category' => ['status' => 'known', 'value' => [['language_code' => 'de', 'text' => 'Monster']]],
                            'attribute' => ['status' => 'known', 'value' => [['language_code' => 'de', 'text' => 'FINSTERNIS']]],
                            'atk' => ['status' => 'known', 'value' => '3200'],
                            'def' => ['status' => 'known', 'value' => '2800'],
                            'types' => [
                                'status' => 'known',
                                'value' => [
                                    ['language_code' => 'de', 'text' => 'Drache'],
                                    ['language_code' => 'de', 'text' => 'Synchro'],
                                    ['language_code' => 'de', 'text' => 'Effekt'],
                                ],
                            ],
                            'level' => ['status' => 'known', 'value' => 10],
                        ],
                        'blocks' => [
                            'status' => 'known',
                            'value' => [
                                [
                                    'kind' => 'summoning',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'de',
                                                'text' => '1 Empfänger-Synchromonster + 1+ Nicht-Empfänger-Monster',
                                            ],
                                        ],
                                    ],
                                    'cost' => ['status' => 'absent'],
                                    'value' => ['status' => 'absent'],
                                ],
                                [
                                    'kind' => 'effect',
                                    'title' => ['status' => 'absent'],
                                    'text' => [
                                        'status' => 'known',
                                        'value' => [
                                            [
                                                'language_code' => 'de',
                                                'text' => 'Muss entweder als Synchrobeschwörung beschworen werden oder als Spezialbeschwörung von deinem Extra Deck beschworen werden, indem du 1 Empfänger-Synchromonster und 1 „Schwarz geflügelter Drache“ offen von deiner Spielfeldseite und/oder deinem Friedhof verbannst. Jedes Mal, wenn dein Gegner einen Monstereffekt aktiviert, lege 1 Schwarzfeder-Zählmarke auf diese Karte, wenn jener Effekt aufgelöst wird, und falls du dies tust, füge deinem Gegner 700 Schaden zu. Während des Spielzugs deines Gegners (Schnelleffekt): Du kannst diese Karte mit 4 oder mehr Schwarzfeder-Zählmarken als Tribut anbieten; zerstöre alle Karten auf dem Spielfeld.',
                                            ],
                                        ],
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
