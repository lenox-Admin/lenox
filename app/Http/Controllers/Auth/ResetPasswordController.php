<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\ResetsPasswords;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ResetPasswordController extends Controller
{
    use ResetsPasswords;

    public function showResetForm(Request $request, $token = null): View
    {
        return view('auth.passwords.reset')->with(
            ['token' => $token, 'email' => $request->email]
        );
    }

    protected function redirectTo()
    {
        $user = Auth::user();

        // If the user is not authenticated, redirect to login
        if (! $user) {
            return '/login';
        }

        // If user_temp is null, go to dashboard
        if (is_null($user->user_temp)) {
            // Otherwise, go to profile setup
            return '/dashboard/profile/setup';
        }

        return '/login';
    }

    protected function rules()
    {
        return [
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|confirmed',
        ];
    }
}
