<?php

use App\Providers\AppServiceProvider;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withProviders([
        \Barryvdh\Debugbar\ServiceProvider::class,
        \Intervention\Image\ImageServiceProvider::class,
        \Laravel\Socialite\SocialiteServiceProvider::class,
        \Yajra\Datatables\DataTablesServiceProvider::class,
        \Maatwebsite\Excel\ExcelServiceProvider::class,
        \Mews\Captcha\CaptchaServiceProvider::class,
        \Sichikawa\LaravelSendgridDriver\SendgridTransportServiceProvider::class,
    ])
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        // channels: __DIR__.'/../routes/channels.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Redirect guests to login
        $middleware->redirectGuestsTo(fn () => route('login'));

        // Redirect authenticated users to AppServiceProvider::HOME
        $middleware->redirectUsersTo(fn () => AppServiceProvider::HOME);

        // CSRF Exceptions
        $middleware->validateCsrfTokens(except: [
            'dashboard/u/posts/checkout/*/payment-success',
        ]);

        // Custom middleware
        $middleware->web(\App\Http\Middleware\SetApplicationLanguage::class);

        $middleware->throttleApi();

        $middleware->alias([
            'dashboard' => \App\Http\Middleware\DashboardArea::class,
            'only_admin_access' => \App\Http\Middleware\OnlyAdminAccess::class,
            'only_seller_access' => \App\Http\Middleware\OnlySellerAccess::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // Define global exception handling if needed
    })
    ->create();
