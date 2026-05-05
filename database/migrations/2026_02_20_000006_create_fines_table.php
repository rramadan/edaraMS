<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('driver_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('trip_id')->nullable()->constrained()->nullOnDelete();
            $table->string('fine_number')->nullable(); // رقم المخالفة
            $table->string('fine_type'); // نوع المخالفة
            $table->dateTime('fine_date'); // تاريخ المخالفة
            $table->decimal('amount', 10, 2); // المبلغ
            $table->boolean('is_paid')->default(false); // حالة السداد
            $table->string('image')->nullable(); // صورة المخالفة
            $table->text('notes')->nullable(); // ملاحظات
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fines');
    }
};
