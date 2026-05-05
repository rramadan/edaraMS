<?php

namespace App\Http\Controllers;

use App\Models\Shop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ShopController extends Controller
{
    public function index()
    {
        $shops = Auth::user()->is_owner ? Shop::all() : Shop::where('id', Auth::user()->shop_id)->get();
        return view('shops.index', compact('shops'));
    }

    public function create()
    {
        return view('shops.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'owner_name' => 'required|string|max:255',
            'activity_type' => 'required|string|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'tax_number' => 'nullable|string|max:255',
            'commercial_record' => 'nullable|string|max:255',
        ]);

        $data = $request->all();
        $data['user_id'] = Auth::id();
        $data['slug'] = Str::slug($request->name);
        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('logos', 'public');
        }

        $shop = Shop::create($data);

        return redirect()->route('shops.index')->with('success', 'Shop created successfully.');
    }

    public function show(Shop $shop)
    {
        return view('shops.show', compact('shop'));
    }

    public function edit(Shop $shop)
    {
        // Basic check: only owner of the shop or users in the shop can edit
        if (Auth::user()->is_owner) {
            if ($shop->user_id !== Auth::id()) {
                abort(403);
            }
        } else {
            if ($shop->id !== Auth::user()->shop_id) {
                abort(403);
            }
        }
        return view('shops.edit', compact('shop'));
    }

    public function update(Request $request, Shop $shop)
    {
        // Basic check: only owner of the shop or users in the shop can update
        if (Auth::user()->is_owner) {
            if ($shop->user_id !== Auth::id()) {
                abort(403);
            }
        } else {
            if ($shop->id !== Auth::user()->shop_id) {
                abort(403);
            }
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'owner_name' => 'required|string|max:255',
            'activity_type' => 'required|string|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'tax_number' => 'nullable|string|max:255',
            'commercial_record' => 'nullable|string|max:255',
            'is_active' => 'boolean',
        ]);

        $shop->name = $request->name;
        $shop->slug = Str::slug($request->name);
        $shop->owner_name = $request->owner_name;
        $shop->activity_type = $request->activity_type;
        $shop->tax_number = $request->tax_number;
        $shop->commercial_record = $request->commercial_record;
        $shop->is_active = $request->boolean('is_active');

        if ($request->hasFile('logo')) {
            $shop->logo = $request->file('logo')->store('logos', 'public');
        }

        $shop->save();

        return redirect()->route('shops.index')->with('success', 'Shop updated successfully.');
    }

    public function destroy(Shop $shop)
    {
        // Basic check: only owner can delete
        if (!Auth::user()->is_owner || $shop->user_id !== Auth::id()) {
            abort(403, 'Only the shop owner can perform this action.');
        }
        $shop->delete();
        return redirect()->route('shops.index')->with('success', 'Shop deleted successfully.');
    }
}
