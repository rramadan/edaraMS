<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Role;

class RolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create base roles
        $roles = [
            [
                'name' => 'Owner',
                'description' => 'مالك النظام - صلاحيات كاملة',
                'permissions' => json_encode([
                    'view_hr',
                    'manage_hr',
                    'view_all_data',
                    'manage_all_data',
                    'view_reports',
                    'manage_system',
                    'manage_users'
                ])
            ],
            [
                'name' => 'Manager',
                'description' => 'مدير عام - إدارة كاملة للموارد البشرية',
                'permissions' => json_encode([
                    'view_hr',
                    'manage_hr',
                    'view_attendance',
                    'manage_attendance',
                    'view_salary',
                    'manage_salary',
                    'view_commissions',
                    'manage_commissions',
                    'view_performance',
                    'manage_performance',
                    'view_allowances',
                    'manage_allowances',
                    'view_documents',
                    'manage_documents',
                    'view_advances',
                    'manage_advances'
                ])
            ],
            [
                'name' => 'HR Manager',
                'description' => 'مدير الموارد البشرية',
                'permissions' => json_encode([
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
                    'manage_allowances'
                ])
            ],
            [
                'name' => 'Accountant',
                'description' => 'محاسب - إدارة الرواتب والعمولات',
                'permissions' => json_encode([
                    'view_hr',
                    'manage_hr',
                    'view_salary',
                    'manage_salary',
                    'view_commissions',
                    'manage_commissions',
                    'view_payslips',
                    'manage_payslips',
                    'view_advances',
                    'manage_advances'
                ])
            ],
            [
                'name' => 'Employee',
                'description' => 'موظف عادي - عرض بيانات شخصية فقط',
                'permissions' => json_encode([
                    'view_own_data',
                    'view_my_attendance',
                    'view_my_salary',
                    'view_my_commissions',
                    'request_advance',
                    'view_my_allowances',
                    'view_my_documents'
                ])
            ],
            [
                'name' => 'Sales Representative',
                'description' => 'ممثل مبيعات',
                'permissions' => json_encode([
                    'view_own_data',
                    'view_my_attendance',
                    'view_my_salary',
                    'view_my_commissions',
                    'request_advance',
                    'view_my_allowances'
                ])
            ],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(
                ['name' => $role['name']],
                [
                    'description' => $role['description'],
                    'permissions' => $role['permissions']
                ]
            );
        }

        $this->command->info('✅ تم إنشاء الأدوار بنجاح!');
    }
}
