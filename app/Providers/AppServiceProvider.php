<?php

namespace App\Providers;

use App\Constants;
use App\Option;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * The path to your application's "home" route.
     *
     * Typically, users are redirected here after authentication.
     *
     * @var string
     */
    public const HOME = '/home';

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // ✅ Enforce HTTPS if behind a proxy or SSL termination
        if (
            request()->isSecure() ||
            request()->server('HTTP_X_FORWARDED_PROTO') === 'https'
        ) {
            URL::forceScheme('https');
        }

        try {
            // ✅ Check database connection
            DB::connection()->getPdo();

            // ✅ Load options from DB
            $options = Option::pluck('option_value', 'option_key')->toArray();
            config(['options' => $options]);

            // ✅ Dynamically configure services using DB options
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

            // ✅ Share global variables with all views
            view()->composer('*', function ($view) {
                $view->with([
                    'lUser' => Auth::user(),
                    'enable_monetize' => get_option('enable_monetize'),
                ]);
            });

        } catch (\Throwable $e) {
            // ⚠️ Log the error if needed
            // logger()->error('Boot error in AppServiceProvider: ' . $e->getMessage());
        }
    }

    /**
     * Register any application services.
     */
    public function register(): void
    {
        // ✅ Bind constants globally
        $this->app->singleton(Constants::class, fn () => new Constants());
    }
}
