<?php

$directory = __DIR__.'/cards-real';

return [
    'version' => 1,
    'captured_on' => '2026-12-01',
    'batches' => [
        ...require $directory.'/altered.php',
        ...require $directory.'/cyberpunk.php',
        ...require $directory.'/final-fantasy-tcg.php',
        ...require $directory.'/flesh-and-blood.php',
        ...require $directory.'/lorcana.php',
        ...require $directory.'/magic.php',
        ...require $directory.'/naruto-mythos.php',
        ...require $directory.'/one-piece.php',
        ...require $directory.'/pokemon.php',
        ...require $directory.'/riftbound.php',
        ...require $directory.'/star-wars-unlimited.php',
        ...require $directory.'/yu-gi-oh.php',
    ],
    'media' => require $directory.'/media.php',
    'coverage' => require $directory.'/coverage.php',
];
