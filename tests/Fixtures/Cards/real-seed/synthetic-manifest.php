<?php

// Invented contract fixture. This is never loaded by the real card seeder.
$dataSource = [
    'url' => 'https://example.test/fixture/card',
    'organization' => 'Synthetic fixture',
    'kind' => 'observation',
    'accessed_on' => '2026-12-01',
];

$asset = [
    'url' => 'https://example.test/fixture/scan.png',
    'sha256' => str_repeat('a', 64),
    'bytes' => 1024,
    'mime' => 'image/png',
    'width' => 320,
    'height' => 450,
    'kind' => 'scan',
    'role' => 'card-face',
    'credit' => 'Synthetic fixture',
    'alt_text' => ['en' => 'Synthetic card'],
    'sources' => [$dataSource],
];

return [
    'version' => 1,
    'captured_on' => '2026-12-01',
    'batches' => [[
        'parent' => ['lorcana', 'synthetic-catalog', 'synthetic-expansion', 'ja'],
        'definitions' => [
            'synthetic-card' => [
                'name' => 'Synthetic card',
                'reference_language' => 'en',
                'sources' => [$dataSource],
                'fields' => ['strength' => 0],
            ],
        ],
        'printings' => [
            'synthetic-card-ja' => [
                'number' => '007a',
                'card' => 'synthetic-card',
                'source_identity' => [
                    'provider' => 'synthetic-provider',
                    'identifier' => '007a',
                    'language_code' => 'ja',
                ],
                'sources' => [$dataSource],
                'images' => ['front' => 'synthetic-front'],
                'observation' => ['snapshot' => [
                    'version' => 1,
                    'fields' => [
                        'name' => ['status' => 'known', 'value' => [['language_code' => 'ja', 'text' => '架空のカード']]],
                        'strength' => ['status' => 'known', 'value' => 0],
                        'cost' => ['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => 'インク', 'quantity' => '0']]],
                        'flavor_text' => ['status' => 'absent'],
                    ],
                    'blocks' => ['status' => 'absent'],
                ]],
            ],
        ],
    ]],
    'media' => ['synthetic-front' => $asset],
    'coverage' => [
        'lorcana' => [
            'ja' => ['status' => 'included', 'count' => 1, 'reason' => 'Synthetic test case', 'sources' => [$dataSource]],
            'fr' => ['status' => 'unattested', 'count' => 0, 'reason' => 'Synthetic exclusion', 'sources' => [$dataSource]],
        ],
    ],
];
