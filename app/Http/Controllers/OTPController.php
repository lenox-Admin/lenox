<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Twilio\Rest\Client;
use Illuminate\Support\Facades\Cache;
use App\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class OtpController extends Controller
{
    public function sendOtp(Request $request)
    {
        \Log::info('Send OTP Request', [
            'mobile' => $request->mobile,
            'email' => $request->email ?? null,
        ]);

        $validator = Validator::make($request->all(), [
            'mobile' => [
                'required',
                function ($attribute, $value, $fail) {
                    $normalized = preg_replace('/\D+/', '', $value);

                    $exists = \App\User::where('mobile', $normalized)
                        ->whereNotNull('mobile_verified_at')
                        ->exists();

                    if ($exists) {
                        $fail('This mobile number is already verified.');
                    }
                }
            ],
            'email' => [
                'nullable',
                'email',
                Rule::unique('users', 'email')->whereNotNull('email_verified_at'),
            ]
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first()
            ], 422);
        }

        $formattedMobile = $request->mobile;
        $digits = str_replace('-', '', $formattedMobile);
        $twilioNumber = '+' . $digits;
        $otp = rand(100000, 999999);

        \Log::info("Generated OTP: $otp for $formattedMobile");

        // Check if user already exists and is verified
        $existingVerified = User::where('mobile', $formattedMobile)
            ->whereNotNull('mobile_verified_at')
            ->first();

        if ($existingVerified) {
            return response()->json([
                'success' => false,
                'message' => 'This mobile number is already verified.'
            ], 422);
        }

        try {
            $twilio = new Client(
                env('TWILIO_ACCOUNT_SID'),
                env('TWILIO_AUTH_TOKEN')
            );

            $twilio->messages->create($twilioNumber, [
                'messagingServiceSid' => env('TWILIO_MESSAGING_SERVICE_SID'),
                'body' => "Hi! Your OTP for Lenox Property is $otp. Valid for 5 minutes."
            ]);

            Cache::put('otp_' . $formattedMobile, $otp, now()->addMinutes(5));

            // Get or create user (latest unverified)
            
            $user = new User();
            $user->otp = $otp;
            $user->otp_expires_at = now()->addMinutes(5);
            $user->mobile_verified_at = null;
            $user->save();

            return response()->json([
                'success' => true,
                'message' => 'OTP sent successfully',
                'user_id' => $user->id
            ]);


        } catch (\Exception $e) {
            \Log::error('OTP Send Failed: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to send OTP. Please try again.',
                'debug' => $e->getMessage()
            ], 500);
        }
    }

    public function verifyOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required|exists:users,id',
            'otp' => 'required|digits:6',
            'mobile' => ['required', 'regex:/^1-\d{3}-\d{3}-\d{4}$/', 'unique:users,mobile']
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first()
            ], 422);
        }

        $user = User::where('id', $request->id)
            ->where('otp', $request->otp)
            ->where('otp_expires_at', '>', now())
            ->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid or expired OTP.'
            ], 422);
        }

        $user->update([
            'mobile_verified_at' => now(),
            'otp' => null,
            'otp_expires_at' => null
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Mobile number verified and saved successfully!',
            'user' => $user
        ]);
    }

}