<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('maintenance_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_id')->constrained()->onDelete('cascade');
            $table->string('maintenance_type'); // نوع الصيانة
            $table->text('description')->nullable(); // الوصف
            $table->decimal('cost', 10, 2); // التكلفة
            $table->integer('kilometer_reading')->nullable(); // قراءة العداد
            $table->dateTime('maintenance_date'); // تاريخ الصيانة
            $table->dateTime('next_maintenance_date')->nullable(); // تاريخ الصيانة القادمة
            $table->integer('next_maintenance_km')->nullable(); // كيلومتر الصيانة القادمة
            $table->string('garage_name')->nullable(); // اسم الورشة
            $table->text('notes')->nullable(); // ملاحظات
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('maintenance_records');
    }
};
