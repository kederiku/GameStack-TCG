<?php

return [
    'repeater' => [
        'reordering' => [
            'item' => 'Élément',
            'position' => ':label, position :position sur :count',
            'moved' => ':label a été déplacé à la position :position sur :count',
        ],
    ],
    'select' => [
        'actions' => [
            'clear' => ['label' => 'Effacer la sélection'],
            'remove_option' => ['label' => 'Retirer :label'],
        ],
        'required_description' => 'Sélectionnez une option.',
        'search_label' => 'Rechercher',
        'error_message' => 'Impossible de charger les options. Réessayez.',
    ],
];
