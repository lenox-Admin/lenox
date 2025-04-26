<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;



use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class ForgotPasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Password Reset Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling password reset emails and
    | includes a trait which assists in sending these notifications from
    | your application to your users. Feel free to explore this trait.
    |
    */

    use SendsPasswordResetEmails;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    // public function sendResetLinkEmail(Request $request)
    // {
    //     \Log::info('Inside sendResetLinkEmail', ['email' => $request->email]);

    //     $request->validate(['email' => 'required|email']);

    //     $status = Password::sendResetLink(
    //         $request->only('email')
    //     );

    //     return $status === Password::RESET_LINK_SENT
    //         ? back()->with(['status' => __($status)])
    //         : back()->withErrors(['email' => __($status)]);
    // }

    public function sendResetLinkEmail(Request $request)
    {
        \Log::info('Inside sendResetLinkEmail', ['email' => $request->email]);

        $request->validate(['email' => 'required|email']);

        $user = \App\User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => trans('passwords.user')]);
        }

        $token = Password::createToken($user);

        $resetLink = url(route('password.reset', [
            'token' => $token,
            'email' => $request->email,
        ], false));

        $data = [
            'email' => $request->email,
            'name' => $user->name ?? $user->email,
            'reset_link' => $resetLink,
        ];

        $emailTo = $request->email;
        $subject = 'Reset Your Password';

        try {
          
            \Mail::send('emails.auth.forgot_password', ['data' => $data], function ($m) use ($data, $emailTo, $subject) {
                $m->from(get_option('email_address'), get_option('site_name'));
                $m->to($emailTo)->subject($subject);
                $m->replyTo($data['email'], $data['name']);
            });

            return back()->with(['status' => trans('passwords.sent')]);
        } catch (\Exception $e) {
            \Log::error($e);
            return back()->withErrors(['email' => 'Failed to send reset link. Please try again.']);
        }
    }



}
