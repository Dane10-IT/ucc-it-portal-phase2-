<?php

return [
    'name' => 'UCC IT Portal',
    'short_name' => 'UCC Portal',
    'start_url' => '/',
    'background_color' => '#ffffff',
    'theme_color' => '#003366',
    'display' => 'standalone',
    'orientation' => 'any',
    'status_bar' => 'black',
    'icons' => [
        '192x192' => [
            'path' => '/images/icons/icon-192.png',
            'purpose' => 'any'
        ],
        '512x512' => [
            'path' => '/images/icons/icon-512.png',
            'purpose' => 'any'
        ],
    ],
    'shortcuts' => [
        [
            'name' => 'View Courses',
            'description' => 'View all courses',
            'url' => '/courses',
            'icons' => [
                'src' => '/images/icons/icon-192.png',
                'purpose' => 'any'
            ]
        ],
    ],
    'custom' => []
];