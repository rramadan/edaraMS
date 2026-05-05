<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ]);

        $loginField = filter_var($request->login, FILTER_VALIDATE_EMAIL) ? 'email' : 'phone';

        if (Auth::attempt([$loginField => $request->login, 'password' => $request->password, 'is_active' => true])) {
            $request->session()->regenerate();
            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors([
            'login' => 'Invalid credentials or account inactive.',
        ])->onlyInput('login');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

    public function showForgotPasswordForm()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate(['phone' => 'required|string|exists:users,phone']);

        // Generate OTP for password reset
        $otpService = app(\App\Services\OtpService::class);
        $otp = $otpService->generateOtp($request->phone);

        session(['reset_phone' => $request->phone]);

        return redirect()->route('password.reset')->with('success', 'OTP sent to your phone.');
    }

    public function showResetForm()
    {
        return view('auth.reset-password');
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'otp' => 'required|string|size:6',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $email = session('reset_email');
        $otpService = app(\App\Services\OtpService::class);

        if (!$email || !$otpService->verifyOtp($email, $request->otp)) {
            return back()->withErrors(['otp' => 'Invalid OTP']);
        }

        $user = \App\Models\User::where('email', $email)->first();
        $user->password = Hash::make($request->password);
        $user->save();

        session()->forget('reset_email');

        return redirect()->route('login')->with('success', 'Password reset successfully.');
    }
}
