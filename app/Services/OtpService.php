<?php

namespace App\Services;

use App\Models\Otp;
use Illuminate\Support\Facades\Mail;

class OtpService
{
    public function generateOtp(string $email): string
    {
        $otp = rand(100000, 999999);

        // Delete any existing unused OTPs for this email
        Otp::where('email', $email)->where('used', false)->delete();

        // Create new OTP record
        Otp::create([
            'email' => $email,
            'otp' => $otp,
            'expires_at' => now()->addMinutes(5),
        ]);

        // Send OTP via email
        Mail::raw("Your OTP code is: {$otp}. This code will expire in 5 minutes.", function ($message) use ($email) {
            $message->to($email)->subject('Your OTP Code');
        });

        return $otp;
    }

    public function verifyOtp(string $email, string $otp): bool
    {
        $otpRecord = Otp::where('email', $email)
            ->where('otp', $otp)
            ->where('used', false)
            ->where('expires_at', '>', now())
            ->first();

        if ($otpRecord) {
            $otpRecord->update(['used' => true]);
            return true;
        }

        return false;
    }
}
