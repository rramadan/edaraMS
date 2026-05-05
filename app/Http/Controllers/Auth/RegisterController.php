<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\OtpService;
use App\Services\ShopRegistrationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    protected $otpService;
    protected $shopRegistrationService;

    public function __construct(OtpService $otpService, ShopRegistrationService $shopRegistrationService)
    {
        $this->otpService = $otpService;
        $this->shopRegistrationService = $shopRegistrationService;
    }

    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'business_name' => 'required|string|max:255',
            'activity_type' => 'required|in:food,spices,feed,other',
            'owner_name' => 'required|string|max:255',
            'phone' => 'required|string|unique:users,phone',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'governorate' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'main_store_name' => 'required|string|max:255',
            'has_branches' => 'required|boolean',
            'branches' => 'nullable|array',
            'branches.*.name' => 'required|string|max:255',
            'branches.*.phone' => 'nullable|string|max:255',
            'branches.*.address' => 'nullable|string|max:255',
            'branches.*.city' => 'nullable|string|max:255',
            'branches.*.governorate' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Generate OTP
        $otp = $this->otpService->generateOtp($request->email);

        // Store registration data in session
        session([
            'registration_data' => $request->all(),
            'otp_email' => $request->email,
        ]);

        return redirect()->route('verify-otp')->with('success', 'OTP sent to your email. Please verify.');
    }

    public function showOtpForm()
    {
        return view('auth.verify-otp');
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|string|size:6',
        ]);

        $email = session('otp_email');
        if (!$email || !$this->otpService->verifyOtp($email, $request->otp)) {
            return back()->withErrors(['otp' => 'Invalid OTP']);
        }

        $data = session('registration_data');
        $user = $this->shopRegistrationService->register($data);

        // Clear session
        session()->forget(['registration_data', 'otp_email']);

        // Log the user in
        auth()->login($user);

        return redirect()->route('dashboard')->with('success', 'Registration successful!');
    }
}
