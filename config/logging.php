<?php

use Monolog\Handler\NullHandler;
use Monolog\Handler\StreamHandler;
use Monolog\Handler\SyslogUdpHandler;
use Monolog\Processor\PsrLogMessageProcessor;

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
        ],
    ],

];
