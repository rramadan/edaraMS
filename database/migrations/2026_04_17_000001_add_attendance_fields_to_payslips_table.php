<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payslips', function (Blueprint $table) {
            $table->integer('absent_days')->default(0)->after('year');
            $table->decimal('daily_salary', 12, 2)->default(0)->after('absent_days');
            $table->decimal('attendance_deduction', 12, 2)->default(0)->after('daily_salary');
        });
    }

    public function down(): void
    {
        Schema::table('payslips', function (Blueprint $table) {
            $table->dropColumn(['absent_days', 'daily_salary', 'attendance_deduction']);
        });
    }
};
