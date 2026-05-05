<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('driver_custodies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('driver_id')->constrained()->onDelete('cascade');
            $table->foreignId('trip_id')->nullable()->constrained()->nullOnDelete();
            $table->decimal('amount', 10, 2); // المبلغ
            $table->enum('type', ['استلام', 'مصروف', 'تسوية']); // نوع الحركة
            $table->text('description')->nullable(); // الوصف
            $table->dateTime('custody_date'); // التاريخ
            $table->decimal('remaining_amount', 10, 2)->default(0); // المبلغ المتبقي
            $table->enum('status', ['مفتوح', 'مغلق'])->default('مفتوح'); // الحالة
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('driver_custodies');
    }
};
