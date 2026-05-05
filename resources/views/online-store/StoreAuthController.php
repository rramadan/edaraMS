<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Shop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class StoreAuthController extends Controller
{
    public function showLogin($shopSlug) {
        $shop = Shop::where('slug', $shopSlug)->firstOrFail();
        return view('online-store.auth.login', compact('shop'));
    }

    public function login(Request $request, $shopSlug) {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('online-store.home', $shopSlug)
                           ->with('success', 'تم تسجيل الدخول بنجاح');
        }

        return back()->withErrors(['email' => 'البيانات المدخلة غير صحيحة']);
    }

    public function showRegister($shopSlug) {
        $shop = Shop::where('slug', $shopSlug)->firstOrFail();
        return view('online-store.auth.register', compact('shop'));
    }

    public function register(Request $request, $shopSlug) {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'customer', // تحديد الرتبة كعميل
        ]);

        Auth::login($user);

        return redirect()->route('online-store.home', $shopSlug)
                       ->with('success', 'تم إنشاء حسابك بنجاح');
    }

    public function logout(Request $request, $shopSlug) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('online-store.home', $shopSlug);
    }
}