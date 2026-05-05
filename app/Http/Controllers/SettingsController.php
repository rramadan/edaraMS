<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Shop;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class SettingsController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $shop = $user->shop ?? Shop::first(); // Get user's shop or first shop
        
        $systemSettings = $shop ? $shop->settings : [];
        $userSettings = $user->settings ?? [];
        
        return view('settings.index', compact('systemSettings', 'userSettings', 'shop'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'system_settings.company_name' => 'nullable|string|max:255',
            'system_settings.currency' => 'nullable|string|in:EGP,USD,EUR,SAR',
            'system_settings.tax_rate' => 'nullable|numeric|min:0|max:100',
            'system_settings.language' => 'nullable|string|in:ar,en',
            'system_settings.email' => 'nullable|email|max:255',
            'system_settings.phone' => 'nullable|string|max:20',
            'system_settings.address' => 'nullable|string|max:500',
            'system_settings.working_hours' => 'nullable|string|max:255',
            'user_settings.theme' => 'nullable|string|in:light,dark',
            'user_settings.dashboard_layout' => 'nullable|string|in:grid,list',
            'user_settings.items_per_page' => 'nullable|integer|in:10,25,50,100',
        ]);

        $user = Auth::user();
        $shop = $user->shop ?? Shop::first();
        
        // Update system settings
        if ($shop && $request->has('system_settings')) {
            $systemSettings = $request->input('system_settings', []);
            $shop->setSetting('company_name', $systemSettings['company_name'] ?? '');
            $shop->setSetting('currency', $systemSettings['currency'] ?? 'EGP');
            $shop->setSetting('tax_rate', $systemSettings['tax_rate'] ?? 0);
            $shop->setSetting('language', $systemSettings['language'] ?? 'ar');
            $shop->setSetting('email', $systemSettings['email'] ?? '');
            $shop->setSetting('phone', $systemSettings['phone'] ?? '');
            $shop->setSetting('address', $systemSettings['address'] ?? '');
            $shop->setSetting('working_hours', $systemSettings['working_hours'] ?? '');
            $shop->save();
        }
        
        // Update user settings
        if ($request->has('user_settings')) {
            $userSettings = $request->input('user_settings', []);
            
            // Handle checkboxes - they are not sent when unchecked
            $userSettings['email_notifications'] = isset($userSettings['email_notifications']);
            $userSettings['sms_notifications'] = isset($userSettings['sms_notifications']);
            
            $user->settings = $userSettings;
            $user->save();
        }
        
        return redirect()->back()->with('success', 'تم حفظ الإعدادات بنجاح');
    }
}
