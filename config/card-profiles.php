<?php

return [
    'generic' => [
        'fields' => ['category' => 'text', 'types' => 'terms', 'cost' => 'cost', 'properties' => 'properties'],
        'blocks' => ['ability', 'effect', 'keyword'],
    ],
    'pokemon' => [
        'fields' => [
            'category' => 'text', 'stage' => 'text', 'hp' => 'integer', 'types' => 'terms',
            'evolves_from' => 'text', 'weakness' => 'measures', 'resistance' => 'measures',
            'retreat' => 'integer', 'regulation_mark' => 'symbol',
        ],
        'blocks' => ['attack', 'ability', 'effect', 'rule'],
    ],
    'magic' => [
        'fields' => [
            'mana_cost' => 'cost', 'mana_value' => 'decimal', 'colors' => 'terms', 'color_identity' => 'terms',
            'supertypes' => 'terms', 'types' => 'terms', 'subtypes' => 'terms', 'power' => 'symbol',
            'toughness' => 'symbol', 'loyalty' => 'symbol', 'defense' => 'symbol',
        ],
        'blocks' => ['ability', 'keyword', 'static', 'triggered', 'activated', 'loyalty', 'effect'],
    ],
    'yu-gi-oh' => [
        'fields' => [
            'category' => 'text', 'attribute' => 'text', 'types' => 'terms', 'level' => 'integer',
            'rank' => 'integer', 'link' => 'integer', 'atk' => 'symbol', 'def' => 'symbol', 'link_arrows' => 'terms',
            'pendulum_scale_left' => 'integer', 'pendulum_scale_right' => 'integer',
        ],
        'blocks' => ['effect', 'pendulum', 'summoning', 'rule'],
    ],
    'one-piece' => [
        'fields' => [
            'category' => 'text', 'colors' => 'terms', 'cost' => 'cost', 'power' => 'symbol',
            'life' => 'integer', 'counter' => 'integer', 'attributes' => 'terms', 'types' => 'terms',
        ],
        'blocks' => ['effect', 'trigger', 'keyword'],
    ],
    'lorcana' => [
        'fields' => [
            'category' => 'text', 'inks' => 'terms', 'cost' => 'cost', 'inkable' => 'boolean',
            'classifications' => 'terms', 'strength' => 'integer', 'willpower' => 'integer',
            'lore' => 'integer', 'alternate_cost' => 'cost',
        ],
        'blocks' => ['ability', 'effect', 'keyword', 'alternate_cost'],
    ],
    'flesh-and-blood' => [
        'fields' => [
            'classes' => 'terms', 'talents' => 'terms', 'category' => 'text', 'types' => 'terms',
            'pitch' => 'integer', 'cost' => 'cost', 'power' => 'symbol', 'defense' => 'symbol',
            'life' => 'integer', 'intelligence' => 'integer',
        ],
        'blocks' => ['ability', 'attack', 'effect', 'keyword'],
    ],
    'final-fantasy-tcg' => [
        'fields' => [
            'elements' => 'terms', 'cp_cost' => 'cost', 'category' => 'text', 'job' => 'terms',
            'universe_categories' => 'terms', 'power' => 'symbol', 'counters' => 'measures',
            'types' => 'terms', 'limit_break_cost' => 'cost',
        ],
        'blocks' => ['ability', 'effect', 'keyword', 'limit_break'],
    ],
    'star-wars-unlimited' => [
        'fields' => [
            'category' => 'text', 'aspects' => 'terms', 'arena' => 'text', 'cost' => 'cost', 'power' => 'symbol',
            'hp' => 'integer', 'traits' => 'terms',
        ],
        'blocks' => ['ability', 'effect', 'keyword', 'leader', 'deploy'],
    ],
    'altered' => [
        'fields' => [
            'faction' => 'text', 'category' => 'text', 'types' => 'terms', 'hand_cost' => 'cost',
            'reserve_cost' => 'cost', 'forest' => 'integer', 'mountain' => 'integer',
            'water' => 'integer', 'unique_definition' => 'text',
        ],
        'blocks' => ['effect', 'ability', 'keyword', 'hand', 'reserve', 'support'],
    ],
    'riftbound' => [
        'fields' => [
            'category' => 'text', 'domains' => 'terms', 'energy' => 'integer', 'power_cost' => 'cost',
            'might' => 'integer', 'tags' => 'terms', 'block' => 'text',
        ],
        'blocks' => ['ability', 'effect', 'keyword', 'reaction'],
    ],
    'naruto-mythos' => [
        'fields' => [
            'category' => 'text', 'chakra' => 'integer', 'cost' => 'cost',
            'power' => 'symbol', 'affiliations' => 'terms', 'traits' => 'terms',
        ],
        'blocks' => ['main', 'upgrade', 'ambush'],
    ],
    'cyberpunk' => [
        'fields' => [
            'category' => 'text', 'factions' => 'terms', 'tags' => 'terms', 'cost' => 'cost',
            'colors' => 'terms', 'sell_tag' => 'boolean',
            'ram' => 'integer', 'attack' => 'symbol', 'power' => 'symbol', 'defense' => 'symbol',
            'hp' => 'integer', 'combat_stats' => 'measures',
        ],
        'blocks' => ['ability', 'effect', 'keyword'],
    ],
];
