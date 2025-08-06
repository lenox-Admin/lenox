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
                    // Use the formatted mobile number (with dashes) for consistency
                    $formattedMobile = $value; // Keep the original format 1-XXX-XXX-XXXX

                    $exists = \App\User::where('mobile', $formattedMobile)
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
        $userPhoneNumber = '+' . $digits;
        $otp = rand(100000, 999999);

        // Validate phone number format
        if (!preg_match('/^\+1\d{10}$/', $userPhoneNumber)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid phone number format. Please use format: 1-XXX-XXX-XXXX'
            ], 422);
        }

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

            \Log::info('Twilio client created successfully');

            $twilio->messages->create($userPhoneNumber, [
                'messagingServiceSid' => env('TWILIO_MESSAGING_SERVICE_SID'),
                'body' => "Hi! Your OTP for Lenox Property is $otp. Valid for 5 minutes."
            ]);

            \Log::info('SMS sent successfully to: ' . $userPhoneNumber);

            Cache::put('otp_' . $formattedMobile, $otp, now()->addMinutes(5));

            // Get or create user (latest unverified)
            $user = User::where('mobile', $formattedMobile)
                ->whereNull('mobile_verified_at')
                ->latest()
                ->first();

            if (!$user) {
                // Create a new user with basic information
                $user = new User();
                $user->mobile = $formattedMobile;
                $user->first_name = $request->first_name ?? '';
                $user->last_name = $request->last_name ?? '';
                $user->email = $request->email ?? null;
                $user->password = bcrypt($request->password ?? 'temp_password');
                $user->user_type = 'user';
                $user->active_status = '0'; // Pending verification
            }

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
        \Log::info('Verify OTP Request', [
            'id' => $request->id,
            'mobile' => $request->mobile,
            'otp' => $request->otp,
        ]);

        $validator = Validator::make($request->all(), [
            'id' => 'required|exists:users,id',
            'otp' => 'required|digits:6',
            'mobile' => ['required', 'regex:/^1-\d{3}-\d{3}-\d{4}$/']
        ]);

        if ($validator->fails()) {
            \Log::error('OTP Verification validation failed', [
                'errors' => $validator->errors()->toArray()
            ]);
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
            \Log::error('OTP Verification failed - User not found or OTP invalid/expired', [
                'id' => $request->id,
                'otp' => $request->otp,
                'current_time' => now()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Invalid or expired OTP.'
            ], 422);
        }

        // Verify that the mobile number matches the user
        if ($user->mobile !== $request->mobile) {
            \Log::error('OTP Verification failed - Mobile number mismatch', [
                'user_mobile' => $user->mobile,
                'request_mobile' => $request->mobile
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Mobile number does not match the user record.'
            ], 422);
        }

        \Log::info('OTP Verification successful', [
            'user_id' => $user->id,
            'mobile' => $user->mobile
        ]);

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