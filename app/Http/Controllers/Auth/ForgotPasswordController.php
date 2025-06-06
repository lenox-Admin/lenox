<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use App\Http\Controllers\Controller;
use App\User;
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password; // or App\User depending on Laravel version

class ForgotPasswordController extends Controller implements HasMiddleware
{
    use SendsPasswordResetEmails;

    public static function middleware(): array
    {
        return [
            'guest',
        ];
    }

    public function sendResetLinkEmail(Request $request): JsonResponse
    {
        Log::info('Inside sendResetLinkEmail', ['email' => $request->email]);

        $request->validate([
            'email' => 'required|email',
        ]);

        $user = User::where('email', $request->email)->first();

        if (! $user) {
            return response()->json([
                'errors' => [
                    'email' => [trans('passwords.user')],
                ],
            ], 422);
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
            Mail::send('emails.auth.forgot_password', ['data' => $data], function ($m) use ($data, $emailTo, $subject) {
                $m->from(get_option('email_address'), get_option('site_name'));
                $m->to($emailTo)->subject($subject);
                $m->replyTo($data['email'], $data['name']);
            });

            return response()->json([
                'message' => trans('passwords.sent'),
            ], 200);

        } catch (\Exception $e) {
            print_r($e->getMessage());
            print_r($e->getFile());
            print_r($e->getLine());
            exit;
            Log::error($e);

            return response()->json([
                'errors' => [
                    'email' => ['Failed to send reset link. Please try again.'],
                ],
            ], 500);
        }
    }
}
