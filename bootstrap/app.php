<?php

use App\Providers\AppServiceProvider;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withProviders()
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        // api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        // channels: __DIR__.'/../routes/channels.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->redirectGuestsTo(fn () => route('login'));
        $middleware->redirectUsersTo(AppServiceProvider::HOME);

        $middleware->validateCsrfTokens(except: [
            'dashboard/u/posts/checkout/*/payment-success',
        ]);

        $middleware->web(\App\Http\Middleware\SetApplicationLanguage::class);

        $middleware->throttleApi();

        $middleware->alias([
            'dashboard' => \App\Http\Middleware\DashboardArea::class,
            'only_admin_access' => \App\Http\Middleware\OnlyAdminAccess::class,
            'only_seller_access' => \App\Http\Middleware\OnlySellerAccess::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
