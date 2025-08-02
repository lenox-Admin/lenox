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
        \Log::info('Current Environment:', [
            'APP_ENV' => env('APP_ENV'),
            'TWILIO_ACCOUNT_SID' => env('TWILIO_ACCOUNT_SID'),
            'TWILIO_AUTH_TOKEN' => env('TWILIO_AUTH_TOKEN'),
            'TWILIO_MESSAGING_SERVICE_SID' => env('TWILIO_MESSAGING_SERVICE_SID')
        ]);

        $validator = Validator::make($request->all(), [
            'mobile' => ['required', 'regex:/^1-\d{3}-\d{3}-\d{4}$/']
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid phone number format. Must be 1-XXX-XXX-XXXX'
            ], 422);
        }

        $formattedMobile = $request->mobile; // e.g., 1-775-986-5200
        $digits = str_replace('-', '', $formattedMobile); // e.g., 17759865200

        // Convert to E.164 format for Twilio
        $twilioNumber = '+'.$digits;
        $otp = rand(100000, 999999);
        \Log::info("Attempting to send OTP to: ".$twilioNumber);

        try {
            $accountSid = env('TWILIO_ACCOUNT_SID');
            $authToken = env('TWILIO_AUTH_TOKEN');
            $serviceSid = env('TWILIO_MESSAGING_SERVICE_SID');

            if (empty($accountSid) || empty($authToken)) {
                throw new \Exception("Twilio credentials not configured");
            }

            // Only proceed if we have either service SID or phone number
            if (empty($serviceSid) ) {
                throw new \Exception("No messaging service or phone number configured");
            }

            if (env('TWILIO_ACCOUNT_SID') && env('TWILIO_AUTH_TOKEN')) {
                $twilio = new Client(
                    env('TWILIO_ACCOUNT_SID'),
                    env('TWILIO_AUTH_TOKEN')
                );

                $twilio->messages->create($twilioNumber, [
                    'messagingServiceSid' => env('TWILIO_MESSAGING_SERVICE_SID'),
                    'body' => "Hi! Your OTP for  Lenox Property is $otp. Valid for 5 minutes."
                ]);
            }

            // Cache key can use the original formatted number
            Cache::put('otp_'.$formattedMobile, $otp, now()->addMinutes(5));

            // Store in DB with same format (1-XXX-XXX-XXXX)
            $user = User::updateOrCreate(
                ['mobile' => $formattedMobile],
                [
                    'otp' => $otp,
                    'otp_expires_at' => now()->addMinutes(5),
                    'mobile_verified_at' => null
                ]
            );
                        
            return response()->json([
                'success' => true,
                'message' => 'OTP sent successfully'
            ]);
            
        } catch (\Exception $e) {
            \Log::error('OTP Send Error: '.$e->getMessage());
            
            $errorMessage = 'Failed to send OTP';
            if (str_contains($e->getMessage(), 'not a valid phone number')) {
                $errorMessage = 'Invalid phone number format';
            } elseif (str_contains($e->getMessage(), 'not owned by your account')) {
                $errorMessage = 'Phone number not verified with Twilio';
            }

            return response()->json([
                'success' => false,
                'message' => $errorMessage,
                'debug' => $e->getMessage() // Remove this in production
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

        // Check cache first
        $cachedOtp = Cache::get('otp_' . $formattedMobile);
        
        if ($cachedOtp && $cachedOtp == $otp) {
            Cache::forget('otp_' . $formattedMobile);
            return $this->markMobileVerified($formattedMobile);
        }

        // Check database if cache expired
        $user = User::where('mobile', $formattedMobile)
            ->where('otp_expires_at', '>', now())
            ->first();

        if ($user && $user->otp == $otp) {
            $user->update(['otp' => null, 'otp_expires_at' => null]);
            return $this->markMobileVerified($formattedMobile);
        }

        return response()->json([
            'success' => false,
            'message' => 'The OTP you entered is invalid or has expired. Please try again.'
        ], 422);
    }

    protected function markMobileVerified($mobile)
    {
        $user = User::where('mobile', $mobile)->first();
        
        if ($user) {
            $user->update([
                'mobile_verified_at' => now(),
                'otp' => null,
                'otp_expires_at' => null
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Mobile number verified successfully!',
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'User not found. Please register first.'
        ], 404);
    }
}