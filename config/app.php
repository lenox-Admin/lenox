<?php
 
use Illuminate\Support\Facades\Facade;
 
//  'url' => env('APP_URL', 'https://demo.lenoxproperty.com'),
//     'asset_url' => env('ASSET_URL', 'https://demo.lenoxproperty.com'),
 
return [
 
        // Add these at the top level of the array
    'url' => env('APP_URL', 'http://localhost:8000'),
    'asset_url' => env('ASSET_URL', 'http://localhost:8000/'),
 
    // Add this if using trusted proxies (recommended for load balancers)
    'trusted_proxies' => env('TRUSTED_PROXIES', '*') === '*' ? '*' : explode(',', env('TRUSTED_PROXIES', '')),
 
    'log' => env('APP_LOG', 'single'),
 
    'log_level' => env('APP_LOG_LEVEL', 'debug'),
 
    'aliases' => Facade::defaultAliases()->merge([
        'Captcha' => Mews\Captcha\Facades\Captcha::class,
        'Constants' => App\Facades\ConstantsFacade::class,
        'Datatables' => Yajra\Datatables\Facades\DataTables::class,
        'Debugbar' => Barryvdh\Debugbar\Facade::class,
        'Excel' => Maatwebsite\Excel\Facades\Excel::class,
        'Redis' => Illuminate\Support\Facades\Redis::class,
        'Socialite' => Laravel\Socialite\Facades\Socialite::class,
        'Image' => Intervention\Image\Facades\Image::class,
    ])->toArray(),
 
    'twilio' => [
        'TWILIO_AUTH_TOKEN' => env('TWILIO_AUTH_TOKEN'),
        'TWILIO_ACCOUNT_SID' => env('TWILIO_ACCOUNT_SID'),
    ],
 
];