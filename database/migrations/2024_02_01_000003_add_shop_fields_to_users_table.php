<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone')->unique()->after('email'); // رقم الهاتف للتسجيل
            $table->foreignId('shop_id')->nullable()->after('id')->constrained()->cascadeOnDelete();
            $table->foreignId('branch_id')->nullable()->after('shop_id')->constrained()->nullOnDelete();
            $table->boolean('is_owner')->default(false)->after('password'); // لتمييز صاحب المحل
            $table->boolean('is_active')->default(true)->after('is_owner');
            
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['shop_id']);
            $table->dropForeign(['branch_id']);
            $table->dropColumn(['phone', 'shop_id', 'branch_id', 'is_owner', 'is_active']);
        });
    }
};