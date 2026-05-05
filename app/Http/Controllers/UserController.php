<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Employee;
use App\Models\Role;
use App\Models\Shop;
use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $usersQuery = User::with(['employee.role', 'employee.branch', 'employee.shop']);

        $accessibleShopIds = collect();
        if ($user->is_owner) {
            $accessibleShopIds = Shop::where('user_id', $user->id)->pluck('id');
        } elseif ($user->employee->shop_id ?? null) {
            $accessibleShopIds = collect([$user->employee->shop_id]);
        }

        $shops = Shop::whereIn('id', $accessibleShopIds)->get();

        $shopIdToFilter = $request->input('shop_id');
        if ($shopIdToFilter && $accessibleShopIds->contains($shopIdToFilter)) {
            $usersQuery->whereHas('employee', function ($q) use ($shopIdToFilter) {
                $q->where('shop_id', $shopIdToFilter);
            });
        } else {
            if ($accessibleShopIds->isNotEmpty()) {
                $usersQuery->whereHas('employee', function ($q) use ($accessibleShopIds) {
                    $q->whereIn('shop_id', $accessibleShopIds);
                });
            } else {
                // No accessible shops, no users.
                $usersQuery->whereRaw('1 = 0');
            }
        }

        $users = $usersQuery->get();

        return view('users.index', compact('users', 'shops'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user = Auth::user();
        $roles = Role::all();
        $branches = Branch::all();
        $shops = collect();

        if ($user->is_owner) {
            // An owner can create employees for any of their shops.
            $shops = Shop::where('user_id', $user->id)->get();
        } elseif ($user->employee->shop_id ?? null) {
            // An employee can create other employees for their own shop.
            $shops = Shop::where('id', $user->employee->shop_id)->get();
        }

        return view('users.create', compact('roles', 'branches', 'shops'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'employee.phone' => 'required|string|max:20|unique:employees,phone|unique:users,phone',
            'employee.shop_id' => 'required|exists:shops,id',
            'employee.role_id' => 'required|exists:roles,id',
            'employee.branch_id' => 'required|exists:branches,id',
            'employee.is_owner' => 'nullable|boolean',
        ]);

        // Authorization check
        $loggedInUser = Auth::user();
        $selectedShopId = $request->input('employee.shop_id');

        $accessibleShopIds = collect();
        if ($loggedInUser->is_owner) {
            $accessibleShopIds = Shop::where('user_id', $loggedInUser->id)->pluck('id');
        } elseif ($loggedInUser->employee->shop_id ?? null) {
            $accessibleShopIds = collect([$loggedInUser->employee->shop_id]);
        }

        if (!$accessibleShopIds->contains($selectedShopId)) {
            return back()->withErrors(['employee.shop_id' => 'ليس لديك صلاحية للإضافة في هذا المحل.'])->withInput();
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->input('employee.phone'),
            'is_active' => true,
            'password' => Hash::make($request->password),
        ]);

        Employee::create([
            'user_id' => $user->id,
            'phone' => $request->input('employee.phone'),
            'role_id' => $request->input('employee.role_id'),
            'branch_id' => $request->input('employee.branch_id'),
            'shop_id' => $request->input('employee.shop_id'),
            'is_owner' => $request->has('employee.is_owner'),
            'is_active' => true,
        ]);

        return redirect()->route('users.index')->with('success', 'تم إضافة الموظف بنجاح');
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        return view('users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        $loggedInUser = Auth::user();
        $roles = Role::all();
        $shops = collect();
        $branches = collect();

        $accessibleShopIds = collect();
        if ($loggedInUser->is_owner) {
            $accessibleShopIds = Shop::where('user_id', $loggedInUser->id)->pluck('id');
            $shops = Shop::whereIn('id', $accessibleShopIds)->get();
        } elseif ($loggedInUser->employee->shop_id ?? null) {
            $accessibleShopIds = collect([$loggedInUser->employee->shop_id]);
            $shops = Shop::where('id', $loggedInUser->employee->shop_id)->get();
        }

        if ($accessibleShopIds->isNotEmpty()) {
            $branches = Branch::whereIn('shop_id', $accessibleShopIds)->get();
        }

        return view('users.edit', compact('user', 'roles', 'branches', 'shops'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8',
            'employee.phone' => 'required|string|max:20|unique:employees,phone,' . ($user->employee?->id ?? 'NULL') . '|unique:users,phone,' . $user->id,
            'employee.shop_id' => 'required|exists:shops,id',
            'employee.role_id' => 'required|exists:roles,id',
            'employee.branch_id' => 'required|exists:branches,id',
            'employee.is_owner' => 'nullable|boolean',
            'employee.is_active' => 'nullable|boolean',
        ]);

        // Authorization check
        $loggedInUser = Auth::user();
        $selectedShopId = $request->input('employee.shop_id');

        $accessibleShopIds = collect();
        if ($loggedInUser->is_owner) {
            $accessibleShopIds = Shop::where('user_id', $loggedInUser->id)->pluck('id');
        } elseif ($loggedInUser->employee->shop_id ?? null) {
            $accessibleShopIds = collect([$loggedInUser->employee->shop_id]);
        }

        if (!$accessibleShopIds->contains($selectedShopId)) {
            return back()->withErrors(['employee.shop_id' => 'ليس لديك صلاحية للتعديل في هذا المحل.'])->withInput();
        }

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->input('employee.phone'),
        ]);

        if ($request->filled('password')) {
            $user->update(['password' => Hash::make($request->password)]);
        }

        $user->employee()->updateOrCreate(['user_id' => $user->id], [
            'phone' => $request->input('employee.phone'),
            'role_id' => $request->input('employee.role_id'),
            'shop_id' => $request->input('employee.shop_id'),
            'branch_id' => $request->input('employee.branch_id'),
            'is_owner' => $request->has('employee.is_owner'),
            'is_active' => $request->has('employee.is_active'),
        ]);

        return redirect()->route('users.index')->with('success', 'تم تحديث الموظف بنجاح');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('users.index')->with('success', 'تم حذف الموظف بنجاح');
    }
}
