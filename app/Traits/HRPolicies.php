<?php

namespace App\Traits;

use Illuminate\Auth\Access\AuthorizationException;

trait HRPolicies
{
    /**
     * Check if user can view HR data
     */
    public function canViewHR()
    {
        $user = auth()->user();

        if ($user->is_owner) {
            return true;
        }

        $role = $user->employee?->role;

        return in_array($role?->name, [
            'Owner',
            'Manager',
            'Accountant',
            'HR Manager',
            'HR Supervisor'
        ]);
    }

    /**
     * Check if user can manage HR (edit/create/delete)
     */
    public function canManageHR()
    {
        $user = auth()->user();

        if ($user->is_owner) {
            return true;
        }

        $role = $user->employee?->role;

        return in_array($role?->name, [
            'Owner',
            'Manager',
            'HR Manager',
            'HR Supervisor'
        ]);
    }

    /**
     * Check if user can view salary data
     */
    public function canViewSalary()
    {
        $user = auth()->user();

        if ($user->is_owner) {
            return true;
        }

        $role = $user->employee?->role;

        return in_array($role?->name, [
            'Owner',
            'Manager',
            'Accountant',
            'HR Manager'
        ]);
    }

    /**
     * Check if user can manage salary
     */
    public function canManageSalary()
    {
        $user = auth()->user();

        if ($user->is_owner) {
            return true;
        }

        $role = $user->employee?->role;

        return in_array($role?->name, [
            'Owner',
            'Manager',
            'Accountant',
            'HR Manager'
        ]);
    }

    /**
     * Check if user can view their own data only
     */
    public function canViewOwnOnly()
    {
        $role = auth()->user()->employee?->role;
        
        return in_array($role?->name, [
            'Cashier',
            'Sales Person',
            'Delivery Person'
        ]);
    }
}
