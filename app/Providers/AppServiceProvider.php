<?php
 
namespace App\Providers;
 
use App\Constants;
use App\Option;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
 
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
 
    // public function boot(): void
    // {
 
    //          \URL::forceScheme('https');
 
    // // If using AWS ALB:
    //          $this->app['request']->server->set('HTTPS', true);
 
    //      if (app()->environment(['demo', 'production'])) {
    //           \URL::forceScheme('https');
    //           request()->setTrustedProxies(
    //           ['10.1.0.0/16'], // AWS VPC range
    //           Request::HEADER_X_FORWARDED_AWS_ELB );
    //         }
 
    //     try {
    //         if (request()->isSecure() || request()->server('HTTP_X_FORWARDED_PROTO') === 'https') {
    //             \Illuminate\Support\Facades\URL::forceScheme('https');
    //         }
    //         Paginator::useBootstrap();
 
    //         DB::connection()->getPdo();
 
    //         $options = Option::all()->pluck('option_value', 'option_key')->toArray();
 
    //         $allOptions = [];
    //         $allOptions['options'] = $options;
    //         config($allOptions);
 
    //         /**
    //          * Set dynamic configuration for third party services
    //          */
    //         $amazonS3Config = [
    //             'filesystems.disks.s3' => [
    //                 'driver' => 's3',
    //                 'key' => get_option('amazon_key'),
    //                 'secret' => get_option('amazon_secret'),
    //                 'region' => get_option('amazon_region'),
    //                 'bucket' => get_option('bucket'),
    //             ],
    //         ];
    //         $facebookConfig = [
    //             'services.facebook' => [
    //                 'client_id' => get_option('fb_app_id'),
    //                 'client_secret' => get_option('fb_app_secret'),
    //                 'redirect' => url('login/facebook-callback'),
    //             ],
    //         ];
    //         $googleConfig = [
    //             'services.google' => [
    //                 'client_id' => get_option('google_client_id'),
    //                 'client_secret' => get_option('google_client_secret'),
    //                 'redirect' => url('login/google-callback'),
    //             ],
    //         ];
 
    //         $generalConfig = [
    //             'app.name' => get_option('site_name'),
    //         ];
 
    //         config($amazonS3Config);
    //         config($facebookConfig);
    //         config($googleConfig);
    //         config($generalConfig);
 
    //         // dd(config('app.name'));
 
    //         view()->composer('*', function ($view) {
    //             $header_menu_pages = config('header_menu_pages');
    //             $show_in_footer_menu = config('show_in_footer_menu');
 
    //             $enable_monetize = get_option('enable_monetize');
    //             $loggedUser = null;
    //             if (Auth::check()) {
    //                 $loggedUser = Auth::user();
    //             }
    //             $view->with(['lUser' => $loggedUser, 'enable_monetize' => $enable_monetize]);
    //         });
    //     } catch (\Exception $exception) {
    //         //
    //     }
 
    // }
 
    public function boot(): void
{
    // Force HTTPS only in 'demo' or 'production' environments
    if (app()->environment(['demo', 'production'])) {
        \URL::forceScheme('https');
 
        // If using AWS ALB
        $this->app['request']->server->set('HTTPS', true);
        request()->setTrustedProxies(
            ['10.1.0.0/16'], // AWS VPC range
            Request::HEADER_X_FORWARDED_AWS_ELB
        );
    }
 
    // Use Bootstrap pagination styling
    Paginator::useBootstrap();
 
    try {
        DB::connection()->getPdo();
 
        $options = Option::all()->pluck('option_value', 'option_key')->toArray();
        config(['options' => $options]);
 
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
 
        view()->composer('*', function ($view) {
            $loggedUser = Auth::check() ? Auth::user() : null;
            $enable_monetize = get_option('enable_monetize');
            $view->with([
                'lUser' => $loggedUser,
                'enable_monetize' => $enable_monetize,
            ]);
        });
    } catch (\Exception $exception) {
        // Log or silently fail
    }
}
 
 
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton('constants', function () {
            return new Constants;
        });
    }
}