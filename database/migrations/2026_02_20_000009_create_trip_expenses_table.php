<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trip_expenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('trip_id')->constrained()->onDelete('cascade'); // الرحلة
            $table->enum('expense_type', ['وقود', 'كارتة', 'غرامة', 'صيانة', 'مصروفات أخرى']); // نوع المصروف
            $table->decimal('amount', 10, 2); // المبلغ
            $table->text('description')->nullable(); // الوصف
            $table->dateTime('expense_date'); // تاريخ المصروف
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete(); // المسجل
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trip_expenses');
    }
};
