<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('inventories', function (Blueprint $table) {
            $table->enum('category', ['food', 'herbs', 'feed'])->after('description'); // غذائي / عطارة / علافة
            $table->string('unit')->after('category'); // وحدة القياس
            $table->decimal('purchase_price', 10, 2)->default(0)->after('unit'); // سعر الشراء
            $table->decimal('selling_price', 10, 2)->default(0)->after('purchase_price'); // سعر البيع
            $table->integer('quantity')->default(0)->after('selling_price'); // كمية المخزون
            $table->integer('low_stock_alert')->default(0)->after('quantity'); // تنبيه نفاد الكمية
            $table->string('barcode')->nullable()->after('low_stock_alert'); // باركود (اختياري)
            $table->string('image')->nullable()->after('barcode'); // صورة المنتج
            $table->boolean('is_shared')->default(false)->after('image'); // Shared across branches or per branch
            $table->boolean('is_active')->default(true)->after('is_shared');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('inventories', function (Blueprint $table) {
            $table->dropColumn(['category', 'unit', 'purchase_price', 'selling_price', 'quantity', 'low_stock_alert', 'barcode', 'image', 'is_shared', 'is_active']);
        });
    }
};
