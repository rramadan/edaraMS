<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Shop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BranchController extends Controller
{
    public function index()
    {
        if (Auth::user()->is_owner) {
            $ownedShopIds = Shop::where('user_id', Auth::id())->pluck('id');
            $branches = Branch::whereIn('shop_id', $ownedShopIds)->with('shop')->get();
        } else {
            $branches = Branch::where('shop_id', Auth::user()->shop_id)->with('shop')->get();
        }
        return view('branches.index', compact('branches'));
    }

    public function create()
    {
        // Owners can create branches for any shop they own.
        $shops = Auth::user()->is_owner ? Shop::where('user_id', Auth::id())->get() : Shop::where('id', Auth::user()->shop_id)->get();
        return view('branches.create', compact('shops'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'shop_id' => 'required|exists:shops,id',
            'name' => 'required|string|max:255',
            'is_main' => 'boolean',
            'phone' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:255',
            'governorate' => 'nullable|string|max:255',
        ]);

        // Ensure only the owner of the shop can create a branch for it.
        if (Auth::user()->is_owner) {
            $isOwnerOfShop = Shop::where('id', $request->shop_id)->where('user_id', Auth::id())->exists();
            if (!$isOwnerOfShop) {
                abort(403, 'You can only create branches for shops you own.');
            }
        } else {
            // Assuming non-owners cannot create branches.
            abort(403);
        }

        Branch::create($request->all());

        return redirect()->route('branches.index')->with('success', 'تم إنشاء الفرع بنجاح.');
    }

    public function show(Branch $branch)
    {
        // An owner can see any branch in a shop they own.
        // A regular user can only see branches in their assigned shop.
        if (Auth::user()->is_owner) {
            if ($branch->shop->user_id !== Auth::id()) {
                abort(403);
            }
        } else {
            if (Auth::user()->shop_id !== $branch->shop_id) {
                abort(403);
            }
        }
        return view('branches.show', compact('branch'));
    }

    public function edit(Branch $branch)
    {
        // Only the owner of the shop can edit its branches.
        if (!Auth::user()->is_owner || $branch->shop->user_id !== Auth::id()) {
            abort(403);
        }
        // The owner should be able to choose from the shops they own.
        $shops = Shop::where('user_id', Auth::id())->get();
        return view('branches.edit', compact('branch', 'shops'));
    }

    public function update(Request $request, Branch $branch)
    {
        // Only the owner of the shop can update its branches.
        if (!Auth::user()->is_owner || $branch->shop->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'shop_id' => 'required|exists:shops,id',
            'name' => 'required|string|max:255',
            'is_main' => 'boolean',
            'phone' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:255',
            'governorate' => 'nullable|string|max:255',
            'is_active' => 'boolean',
        ]);

        // If the shop is being changed, verify the owner owns the new shop too.
        if ($request->shop_id != $branch->shop_id) {
            $isOwnerOfNewShop = Shop::where('id', $request->shop_id)->where('user_id', Auth::id())->exists();
            if (!$isOwnerOfNewShop) {
                abort(403, 'You can only assign branches to shops you own.');
            }
        }

        $branch->update($request->all());

        return redirect()->route('branches.index')->with('success', 'تم تحديث الفرع بنجاح.');
    }

    public function destroy(Branch $branch)
    {
        // Only the owner of the shop can delete its branches.
        if (!Auth::user()->is_owner || $branch->shop->user_id !== Auth::id()) {
            abort(403);
        }
        $branch->delete();
        return redirect()->route('branches.index')->with('success', 'تم حذف الفرع بنجاح.');
    }
}
