<?php

return [

    'deprecations' => env('LOG_DEPRECATIONS_CHANNEL', 'null'),

    'channels' => [
        'expiry-emails' => [
            'driver' => 'single',
            'path' => storage_path('logs/expiry-emails.log'),
            'level' => 'info',
        ],

        'saveSearchEmails' => [
            'driver' => 'daily',
            'path' => storage_path('logs/saveSearchEmails.log'),
            'level' => 'info',
            'permission' => 0664,
            'days' => 14
        ],
        'daily' => [
        'driver' => 'daily',
        'path' => storage_path('logs/laravel.log'),
        'level' => env('LOG_LEVEL', 'debug'),
        'days' => 14,
        'permission' => 0664,
    ],

    ],

];
