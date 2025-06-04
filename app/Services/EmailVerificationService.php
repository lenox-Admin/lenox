<?php

namespace App\Services;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class EmailVerificationService
{
    public function sendVerificationEmail($user): bool
    {
        if (!$user->email_token) {
            $user->email_token = Str::random(10);
            $user->save();
        }

        $verifyLink = route('verify.email', ['email_token' => $user->email_token]);

        $data = [
            'email' => $user->email,
            'name' => $user->name ?? $user->email,
            'verify_link' => $verifyLink,
        ];

        try {
            Mail::send('emails.verification_mail', ['data' => $data], function ($message) use ($data) {
                $fromEmail = get_option('email_address') ?? 'test@mail.com';
                $fromName = get_option('site_name') ?? 'Default Site';

                $message->from($fromEmail, $fromName)
                        ->to($data['email'])
                        ->subject('Verify Your Email')
                        ->replyTo($data['email'], $data['name']);
            });

            return true;
        } catch (\Throwable $e) {
            Log::error("Verification email send failed: " . $e->getMessage());
            return false;
        }
    }
}
