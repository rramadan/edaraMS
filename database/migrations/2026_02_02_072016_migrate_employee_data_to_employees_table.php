<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Migrate existing employee data from users to employees table
        DB::table('users')->get()->each(function ($user) {
            DB::table('employees')->insert([
                'user_id' => $user->id,
                'phone' => $user->phone,
                'shop_id' => $user->shop_id,
                'branch_id' => $user->branch_id,
                'role_id' => $user->role_id,
                'is_owner' => $user->is_owner,
                'is_active' => $user->is_active,
                'created_at' => $user->created_at,
                'updated_at' => $user->updated_at,
            ]);
        });

        // Remove employee-specific columns from users table
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['shop_id']);
            $table->dropForeign(['branch_id']);
            $table->dropForeign(['role_id']);
            $table->dropUnique(['phone']); // Drop the unique index on phone
            $table->dropColumn(['phone', 'shop_id', 'branch_id', 'role_id', 'is_owner', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Add back the columns to users table
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone')->unique()->after('email');
            $table->foreignId('shop_id')->nullable()->after('id')->constrained()->cascadeOnDelete();
            $table->foreignId('branch_id')->nullable()->after('shop_id')->constrained()->nullOnDelete();
            $table->foreignId('role_id')->nullable()->after('branch_id')->constrained()->nullOnDelete();
            $table->boolean('is_owner')->default(false)->after('password');
            $table->boolean('is_active')->default(true)->after('is_owner');
        });

        // Migrate data back from employees to users
        DB::table('employees')->get()->each(function ($employee) {
            DB::table('users')
                ->where('id', $employee->user_id)
                ->update([
                    'phone' => $employee->phone,
                    'shop_id' => $employee->shop_id,
                    'branch_id' => $employee->branch_id,
                    'role_id' => $employee->role_id,
                    'is_owner' => $employee->is_owner,
                    'is_active' => $employee->is_active,
                ]);
        });

        // Truncate employees table
        DB::table('employees')->truncate();
    }
};
