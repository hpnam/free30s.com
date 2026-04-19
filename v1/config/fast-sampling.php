<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Fast Sampling Services
    |--------------------------------------------------------------------------
    |
    | Define the service codes that should appear on the fast sampling page
    | together with their default configuration. Each value can be a simple
    | number (interpreted as opacity if between 0 and 1, otherwise quantity),
    | or an array with explicit keys for clarity:
    |
    | 'services' => [
    |     'SERVICE_CODE' => [
    |         'opacity' => 0.8,
    |         'quantity' => 100,
    |     ],
    | ];
    |
    | Only the services listed here will be shown to the user.
    |
    */
    'services' => [
        'TIKTOK-SAVE-01' => [
            'quantity' => 100,
        ],
        'TIKTOK-VIEW-01' => [
            'quantity' => 200,
        ],
    ],
];
