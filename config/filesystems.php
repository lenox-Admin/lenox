<?php

return [

    'disks' => [
        'local' => [
            'driver' => 'local',
            'root' => storage_path('app'),
            'throw' => false,
        ],

        'public' => [
            'driver' => 'local',
            'root' => public_path(),
            'url' => env('APP_URL').'/storage',
            'visibility' => 'public',
            'throw' => false,
        ],

        'logo_storage' => [
            'driver' => 'local',
            // 'root' => storage_path('app'),
            'root' => public_path(),
            'visibility' => 'public',
        ],
    ],

    'links' => [
        public_path('storage') => storage_path('app'),
    ],

];
