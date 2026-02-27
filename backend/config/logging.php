<?php

return [
    'default' => 'stack',
    'channels' => [
        'stack' => [
            'driver' => 'stack',
            'channels' => ['single'],
        ],
        'single' => [
            'driver' => 'single',
            'path' => __DIR__.'/../storage/logs/laravel.log',
            'level' => 'debug',
        ],
    ],
];
