<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * الأدوار الأساسية لنظام الموارد البشرية
     */
    public function run(): void
    {
        $roles = [
            [
                'name' => 'Owner',
                'description' => 'مالك النظام - صلاحيات كاملة',
                'is_basic' => true,
                'permissions' => [
                    'view_hr',
                    'manage_hr',
                    'view_all_data',
                    'manage_all_data',
                    'view_reports',
                    'manage_system',
                    'manage_users',
                    'sales',
                    'purchases',
                    'edit_products',
                ],
            ],
            [
                'name' => 'HR Manager',
                'description' => 'مدير الموارد البشرية',
                'is_basic' => true,
                'permissions' => [
                    'view_hr',
                    'manage_hr',
                    'view_attendance',
                    'manage_attendance',
                    'view_salary',
                    'manage_salary',
                    'view_performance',
                    'manage_performance',
                    'view_documents',
                    'manage_documents',
                    'view_allowances',
                    'manage_allowances',
                    'view_advances',
                    'manage_advances',
                ],
            ],
            [
                'name' => 'Accountant',
                'description' => 'محاسب - إدارة الرواتب والعمولات',
                'is_basic' => true,
                'permissions' => [
                    'view_hr',
                    'view_salary',
                    'manage_salary',
                    'view_commissions',
                    'manage_commissions',
                    'view_payslips',
                    'manage_payslips',
                    'view_advances',
                    'manage_advances',
                ],
            ],
            [
                'name' => 'Employee',
                'description' => 'موظف عادي - عرض بيانات شخصية فقط',
                'is_basic' => true,
                'permissions' => [
                    'view_own_data',
                    'view_my_attendance',
                    'view_my_salary',
                    'view_my_commissions',
                    'request_advance',
                    'view_my_allowances',
                    'view_my_documents',
                ],
            ],
            [
                'name' => 'Sales Representative',
                'description' => 'ممثل مبيعات',
                'is_basic' => true,
                'permissions' => [
                    'view_own_data',
                    'view_my_attendance',
                    'view_my_salary',
                    'view_my_commissions',
                    'request_advance',
                    'view_my_allowances',
                    'sales',
                ],
            ],
            [
                'name' => 'Cashier',
                'description' => 'كاشير - عمليات البيع',
                'is_basic' => true,
                'permissions' => [
                    'sales',
                    'view_sales',
                ],
            ],
            [
                'name' => 'Manager',
                'description' => 'مدير عام',
                'is_basic' => false,
                'permissions' => [
                    'sales',
                    'purchases',
                    'edit_products',
                    'reports',
                    'view_hr',
                    'manage_hr',
                ],
            ],
            [
                'name' => 'Store Keeper',
                'description' => 'أمين مستودع',
                'is_basic' => false,
                'permissions' => [
                    'purchases',
                    'edit_products',
                ],
            ],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(
                ['name' => $role['name']],
                $role
            );
        }

        $this->command->info('✅ تم إنشاء الأدوار الأساسية لنظام الموارد البشرية بنجاح!');
    }
}
