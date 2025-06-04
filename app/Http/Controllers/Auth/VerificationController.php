<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\RedirectResponse;
use App\Http\Controllers\Controller;
use App\Models\User; // If you're using Laravel 8 default namespace structure
use Illuminate\Support\Facades\Auth;

class VerificationController extends Controller
{
    /**
     * Where to redirect users after verification.
     *
     * @var string
     */
    protected $redirectTo = '/home';

    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        // Optional: enable these if needed
        // $this->middleware('auth');
        // $this->middleware('signed')->only('verify');
        // $this->middleware('throttle:6,1')->only('verify', 'resend');
    }

    public function verifyEmail($email_token): RedirectResponse
    {
        $user = User::where('email_token', $email_token)->first();

        if (! $user) {
            return redirect()->route('login')->with('error', 'Invalid or expired verification link.');
        }

        $user->is_email_verified = 1;
        $user->email_token = null;
        $user->save();

        return redirect()->route('login')->with('success', 'Your email has been successfully verified!');
    }
}
