<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trips', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_id')->constrained()->onDelete('cascade');
            $table->foreignId('driver_id')->constrained()->onDelete('cascade');
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->foreignId('customer_id')->nullable()->constrained('customers')->nullOnDelete();
            $table->dateTime('start_date'); // تاريخ الخروج
            $table->dateTime('end_date')->nullable(); // تاريخ العودة
            $table->string('start_point')->nullable(); // نقطة البداية
            $table->string('destination')->nullable(); // الوجهة
            $table->decimal('distance_km', 10, 2)->nullable(); // المسافة
            $table->decimal('payload', 10, 2)->nullable(); // الحمولة
            $table->decimal('trip_cost', 12, 2)->default(0); // قيمة النولون
            $table->enum('cost_type', ['ثابت', 'كيلومتر', 'حمولة', 'اتفاق'])->default('ثابت'); // طريقة الحساب
            $table->enum('status', ['قيد التنفيذ', 'مكتملة', 'ملغاة'])->default('قيد التنفيذ'); // الحالة
            $table->text('notes')->nullable(); // ملاحظات
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trips');
    }
};
