<?php

use Illuminate\Support\Facades\Facade;
use Illuminate\Support\ServiceProvider;

return [

    'log' => env('APP_LOG', 'single'),

    'log_level' => env('APP_LOG_LEVEL', 'debug'),

    'providers' => ServiceProvider::defaultProviders()->merge([
        /*
         * Package Service Providers...
         */

        //

        /*
         * Application Service Providers...
         */
        App\Providers\AppServiceProvider::class,
        App\Providers\AuthServiceProvider::class,
        // App\Providers\BroadcastServiceProvider::class,
        App\Providers\EventServiceProvider::class,
        App\Providers\MetaTagsServiceProvider::class,
        App\Providers\RouteServiceProvider::class,

        // Debugbar
        Barryvdh\Debugbar\ServiceProvider::class,
        // Image Processor
        Intervention\Image\ImageServiceProvider::class,
        Laravel\Socialite\SocialiteServiceProvider::class,
        Yajra\Datatables\DataTablesServiceProvider::class,
        Maatwebsite\Excel\ExcelServiceProvider::class,
        Mews\Captcha\CaptchaServiceProvider::class,
        Sichikawa\LaravelSendgridDriver\SendgridTransportServiceProvider::class,
    ])->toArray(),

    'aliases' => Facade::defaultAliases()->merge([
        'Captcha' => Mews\Captcha\Facades\Captcha::class,
        'Constants' => App\Facades\ConstantsFacade::class,
        'Datatables' => Yajra\Datatables\Facades\DataTables::class,
        'Debugbar' => Barryvdh\Debugbar\Facade::class,
        'Excel' => Maatwebsite\Excel\Facades\Excel::class,
        'Image' => Intervention\Image\Facades\Image::class,
        'Redis' => Illuminate\Support\Facades\Redis::class,
        'Socialite' => Laravel\Socialite\Facades\Socialite::class,
    ])->toArray(),

    'twilio' => [
        'TWILIO_AUTH_TOKEN' => env('TWILIO_AUTH_TOKEN'),
        'TWILIO_ACCOUNT_SID' => env('TWILIO_ACCOUNT_SID'),
    ],

];
