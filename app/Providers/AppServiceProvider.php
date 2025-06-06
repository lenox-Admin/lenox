<?php

namespace App\Providers;

use App\Constants;
use App\Option;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * The path to your application's "home" route.
     *
     * @var string
     */
    public const HOME = '/home';

    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(Constants::class, fn () => new Constants);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Force HTTPS in all URLs
        if (request()->isSecure() || request()->server('HTTP_X_FORWARDED_PROTO') === 'https') {
            URL::forceScheme('https');
        }

        try {
            // Ensure DB connection
            DB::connection()->getPdo();

            // Load and set config options from DB
            $options = Option::all()->pluck('option_value', 'option_key')->toArray();
            config(['options' => $options]);

            // Third-party service configs
            config([
                'filesystems.disks.s3' => [
                    'driver' => 's3',
                    'key' => get_option('amazon_key'),
                    'secret' => get_option('amazon_secret'),
                    'region' => get_option('amazon_region'),
                    'bucket' => get_option('bucket'),
                ],
                'services.facebook' => [
                    'client_id' => get_option('fb_app_id'),
                    'client_secret' => get_option('fb_app_secret'),
                    'redirect' => url('login/facebook-callback'),
                ],
                'services.google' => [
                    'client_id' => get_option('google_client_id'),
                    'client_secret' => get_option('google_client_secret'),
                    'redirect' => url('login/google-callback'),
                ],
                'app.name' => get_option('site_name'),
            ]);

            // Share data to all views
            View::composer('*', function ($view) {
                $view->with([
                    'lUser' => Auth::check() ? Auth::user() : null,
                    'enable_monetize' => get_option('enable_monetize'),
                    'header_menu_pages' => config('header_menu_pages'),
                    'show_in_footer_menu' => config('show_in_footer_menu'),
                ]);
            });
        } catch (\Throwable $e) {
            // Log or silently handle the exception
            logger()->error('AppServiceProvider boot error: ' . $e->getMessage());
        }
    }
}
