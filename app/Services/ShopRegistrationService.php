<?php

namespace App\Services;

use App\Models\Shop;
use App\Models\Branch;
use App\Models\User;
use App\Models\Employee;
use App\Models\Role;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ShopRegistrationService
{
    public function register(array $data): User
    {
        return DB::transaction(function () use ($data) {
            // 1. Create the Owner User (without shop_id/branch_id)
            $user = User::create([
                'name' => $data['owner_name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'phone' => $data['phone'],
                'is_owner' => true,
            ]);

            // 2. Create the Shop with user_id
            $shop = Shop::create([
                'name' => $data['business_name'],
                'owner_name' => $data['owner_name'],
                'activity_type' => $data['activity_type'],
                'user_id' => $user->id,
            ]);

            // 3. Create the Main Branch
            $mainBranch = Branch::create([
                'shop_id' => $shop->id,
                'name' => $data['main_store_name'] ?? 'الفرع الرئيسي',
                'is_main' => true,
                'phone' => $data['phone'],
                'address' => null,
                'city' => $data['city'],
                'governorate' => $data['governorate'],
            ]);

            // 4. Create additional branches if provided
            if (isset($data['branches']) && is_array($data['branches'])) {
                foreach ($data['branches'] as $branchData) {
                    Branch::create([
                        'shop_id' => $shop->id,
                        'name' => $branchData['name'],
                        'is_main' => false,
                        'phone' => $branchData['phone'] ?? null,
                        'address' => $branchData['address'] ?? null,
                        'city' => $branchData['city'] ?? null,
                        'governorate' => $branchData['governorate'] ?? null,
                    ]);
                }
            }

            // 5. Update user with shop_id and branch_id
            $user->shop_id = $shop->id;
            $user->branch_id = $mainBranch->id;
            $user->save();

            // 6. Create Employee record for the owner
            $ownerRole = Role::where('name', 'Owner')->first();
            Employee::create([
                'user_id' => $user->id,
                'phone' => $data['phone'],
                'shop_id' => $shop->id,
                'branch_id' => $mainBranch->id,
                'role_id' => $ownerRole ? $ownerRole->id : null,
                'is_owner' => true,
            ]);

            return $user;
        });
    }
}
