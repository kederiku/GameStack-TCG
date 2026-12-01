<?php

return [
    'payload' => [
        'max_size' => 1024 * 1024,
        // A printed block's text or cost field in the surface editor is 15 path segments deep.
        'max_nesting_depth' => 15,
        'max_calls' => 50,
        'max_components' => 200,
    ],
];
