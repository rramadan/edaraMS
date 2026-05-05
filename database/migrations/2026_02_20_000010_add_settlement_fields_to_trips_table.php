<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('trips', function (Blueprint $table) {
            // مبلغ العهدة المسلّم للسائق عند بدء الرحلة
            $table->decimal('advance_amount', 12, 2)->default(0)->after('trip_cost');
            
            // المبلغ المتبقي الذي أعاده السائق عند العودة
            $table->decimal('returned_amount', 12, 2)->default(0)->after('advance_amount');
            
            // مصروفات الجاز (الوقود)
            $table->decimal('fuel_expense', 12, 2)->default(0)->after('returned_amount');
            
            // مصروفات الكارتات
            $table->decimal('toll_expense', 12, 2)->default(0)->after('fuel_expense');
            
            // مصروفات الغرامات
            $table->decimal('fine_expense', 12, 2)->default(0)->after('toll_expense');
            
            // مصروفات الصيانة
            $table->decimal('maintenance_expense', 12, 2)->default(0)->after('fine_expense');
            
            // نتيجة التسوية (الإجمالي النهائي بعد جميع الحسابات)
            $table->decimal('settlement_result', 12, 2)->default(0)->after('maintenance_expense');
            
            // مديونية السائق (إذا كانت نتيجة التسوية موجبة)
            $table->decimal('driver_debt', 12, 2)->default(0)->after('settlement_result');
            
            // صافي مستحق السائق بعد خصم المديونية
            $table->decimal('net_driver_share', 12, 2)->default(0)->after('driver_debt');
            
            // تاريخ التسوية
            $table->dateTime('settled_at')->nullable()->after('net_driver_share');
            
            // حالة التسوية
            $table->enum('settlement_status', ['مفتوح', 'مُسوى'])->default('مفتوح')->after('settled_at');
        });
    }

    public function down(): void
    {
        Schema::table('trips', function (Blueprint $table) {
            $table->dropColumn([
                'advance_amount',
                'returned_amount',
                'fuel_expense',
                'toll_expense',
                'fine_expense',
                'maintenance_expense',
                'settlement_result',
                'driver_debt',
                'net_driver_share',
                'settled_at',
                'settlement_status',
            ]);
        });
    }
};
