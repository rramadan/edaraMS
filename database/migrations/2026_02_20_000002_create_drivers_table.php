<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('drivers', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // الاسم
            $table->string('phone_number'); // رقم الهاتف
            $table->string('license_number')->unique(); // رقم الرخصة
            $table->string('license_type')->nullable(); // نوع الرخصة
            $table->date('license_expiry_date')->nullable(); // تاريخ انتهاء الرخصة
            $table->string('license_image')->nullable(); // صورة الرخصة
            $table->decimal('salary', 10, 2)->nullable(); // الراتب الأساسي
            $table->decimal('commission_rate', 5, 2)->default(0); // نسبة السائق من النولون
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->enum('status', ['نشط', 'موقوف', 'في إجازة'])->default('نشط'); // الحالة
            $table->text('address')->nullable(); // العنوان
            $table->text('notes')->nullable(); // ملاحظات
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('drivers');
    }
};
