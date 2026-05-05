<?php

namespace App\Http\Controllers;

use Illuminate\Auth\Access\AuthorizationException;

class HRBaseController extends Controller
{
    /**
     * Authorize user to view HR data
     */
    protected function authorizeViewHR()
    {
        if (!auth()->user()->canViewHR()) {
            throw new AuthorizationException('غير مصرح لك بعرض بيانات الموارد البشرية');
        }
    }

    /**
     * Authorize user to manage HR data
     */
    protected function authorizeManageHR()
    {
        if (!auth()->user()->canManageHR()) {
            throw new AuthorizationException('غير مصرح لك بإدارة بيانات الموارد البشرية');
        }
    }

    /**
     * Authorize user to view salary data
     */
    protected function authorizeViewSalary()
    {
        if (!auth()->user()->canViewSalary()) {
            throw new AuthorizationException('غير مصرح لك بعرض بيانات الرواتب');
        }
    }

    /**
     * Authorize user to manage salary
     */
    protected function authorizeManageSalary()
    {
        if (!auth()->user()->canManageSalary()) {
            throw new AuthorizationException('غير مصرح لك بإدارة الرواتب');
        }
    }

    /**
     * Check if user is owner or admin
     */
    protected function authorizeSuperAdmin()
    {
        if (!auth()->user()->is_owner && !in_array(auth()->user()->employee?->role?->name, ['Owner', 'Manager'])) {
            throw new AuthorizationException('هذه العملية تحتاج صلاحيات إدارية');
        }
    }
}
