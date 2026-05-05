<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->string('plate_number')->unique(); // رقم اللوحة
            $table->string('type'); // نوع السيارة
            $table->string('model')->nullable(); // الموديل
            $table->integer('year')->nullable(); // السنة
            $table->string('chassis_number')->nullable(); // رقم الشاسيه
            $table->decimal('load_capacity', 10, 2)->nullable(); // سعة الحمولة
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->enum('status', ['نشطة', 'صيانة', 'موقوفة'])->default('نشطة'); // الحالة
            $table->integer('current_km')->default(0); // قراءة العداد الحالية
            $table->text('notes')->nullable(); // ملاحظات
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
