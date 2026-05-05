<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cafe_settings', function (Blueprint $table) {
            $table->integer('order_start_number')->default(1)->after('is_active');
            $table->boolean('auto_print_kitchen')->default(false)->after('order_start_number');
            $table->boolean('auto_print_bar')->default(false)->after('auto_print_kitchen');
        });
    }

    public function down(): void
    {
        Schema::table('cafe_settings', function (Blueprint $table) {
            $table->dropColumn(['order_start_number', 'auto_print_kitchen', 'auto_print_bar']);
        });
    }
};
