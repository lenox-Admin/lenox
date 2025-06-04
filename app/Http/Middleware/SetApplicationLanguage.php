<?php

namespace App\Http\Middleware;

use Symfony\Component\HttpFoundation\Response;
use Illuminate\Http\Request;
use Closure;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;

class SetApplicationLanguage
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return mixed
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Set Language
        App::setLocale(session('lang') ? session('lang') : Config::get('app.locale'));

        // Share Logged In User
        if (Auth::check()) {
            view()->share('logged_user', Auth::user());
        }

        return $next($request);
    }
}
