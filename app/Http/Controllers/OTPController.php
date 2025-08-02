<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Twilio\Rest\Client;
use Illuminate\Support\Facades\Cache;
use App\User;
use Illuminate\Support\Facades\Validator;

class OtpController extends Controller
{
    public function sendOtp(Request $request)
    {
        \Log::info('Send OTP Request', [
            'mobile' => $request->mobile,
            'email' => $request->email ?? null,
        ]);

        // $validator = Validator::make($request->all(), [
        //     'mobile' => ['unique:users,mobile'],
        //     'email' => ['email', 'unique:users,email'],
        // ]);

        // if ($validator->fails()) {
        //     return response()->json([
        //         'success' => false,
        //         'message' => $validator->errors()->first()
        //     ], 422);
        // }

        $formattedMobile = $request->mobile;
        $digits = str_replace('-', '', $formattedMobile);
        $twilioNumber = '+' . $digits;
        $otp = rand(100000, 999999);

        \Log::info("Generated OTP: $otp for $formattedMobile");

        // Check if user already exists and is verified
        $existingVerified = User::where('mobile', $formattedMobile)
            ->whereNotNull('mobile_verified_at')
            ->first();

        // if ($existingVerified) {
        //     return response()->json([
        //         'success' => false,
        //         'message' => 'This mobile number is already verified.'
        //     ], 422);
        // }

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
            $user = User::where('mobile', $formattedMobile)
                ->orderBy('id', 'desc')
                ->first();

            if (!$user) {
                $user = new User();
                $user->mobile = $formattedMobile;
                if ($request->email) $user->email = $request->email;
            }

            $user->otp = $otp;
            $user->otp_expires_at = now()->addMinutes(5);
            $user->mobile_verified_at = null;
            $user->save();

            return response()->json([
                'success' => true,
                'message' => 'OTP sent successfully'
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
            'mobile' => ['required', 'regex:/^1-\d{3}-\d{3}-\d{4}$/'],
            'otp' => 'required|digits:6'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first()
            ], 422);
        }

        $formattedMobile = $request->mobile;
        $otp = $request->otp;

        $cachedOtp = Cache::get('otp_' . $formattedMobile);
        if ($cachedOtp && $cachedOtp == $otp) {
            Cache::forget('otp_' . $formattedMobile);
            return $this->markMobileVerified($formattedMobile);
        }

        $user = User::where('mobile', $formattedMobile)
            ->where('otp_expires_at', '>', now())
            ->orderBy('id', 'desc')
            ->first();

        if ($user && $user->otp == $otp) {
            $user->update([
                'otp' => null,
                'otp_expires_at' => null
            ]);
            return $this->markMobileVerified($formattedMobile);
        }

        return response()->json([
            'success' => false,
            'message' => 'The OTP is invalid or has expired.'
        ], 422);
    }


    protected function markMobileVerified($mobile)
    {
        $user = User::where('mobile', $mobile)
            ->orderBy('id', 'desc')
            ->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found.'
            ], 404);
        }

        $user->update([
            'mobile_verified_at' => now(),
            'otp' => null,
            'otp_expires_at' => null
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Mobile number verified successfully!'
        ]);
    }

}