<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;

class VerificationController extends Controller
{
    protected $redirectTo = '/home';

    public function verifyEmail($email_token)
    {
        $user = User::where('email_token', $email_token)->first();

        if (! $user || $user->is_email_verified) {
            return redirect()->route('login')
                ->with('error', 'Invalid or expired verification link.');
        }

        $user->is_email_verified = 1;
        $user->email_token = null;
        $user->save();

        return redirect()->route('login')->with('success', 'Your email has been successfully verified!');
    }
}
