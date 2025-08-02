<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddOtpVerificationToUsersTable extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('otp', 6)->nullable()->comment('6-digit verification code');
            $table->timestamp('otp_expires_at')->nullable()->comment('OTP expiration time');
            $table->timestamp('mobile_verified_at')->nullable()->comment('When mobile was verified');
                    });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['otp', 'otp_expires_at', 'mobile_verified_at']);
        });
    }
}