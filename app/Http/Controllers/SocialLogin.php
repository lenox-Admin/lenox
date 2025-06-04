<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use App\SocialAccountService;
use Laravel\Socialite\Facades\Socialite;

class SocialLogin extends Controller
{
    public function redirectFacebook()
    {
        // dd(url('login/facebook-callback'));
        return Socialite::driver('facebook')->redirect();
    }

    public function callbackFacebook(SocialAccountService $service): RedirectResponse
    {
        try {
            $fb_user = Socialite::driver('facebook')->user();
            // dd($fb_user);

            $user = $service->createOrGetFBUser($fb_user);

            auth()->login($user);

            return redirect()->intended(route('dashboard'));
        } catch (\Exception $e) {
            return redirect(route('login'))->with('error', trans('app.error_msg'));
        }
    }

    public function redirectGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function callbackGoogle(SocialAccountService $service): RedirectResponse
    {
        try {
            $fb_user = Socialite::driver('google')->user();
            // dd($fb_user);

            $user = $service->createOrGetGoogleUser($fb_user);
            auth()->login($user);

            return redirect()->intended(route('dashboard'));
        } catch (\Exception $e) {
            return redirect(route('login'))->with('error', trans('app.error_msg'));
        }
    }
}
