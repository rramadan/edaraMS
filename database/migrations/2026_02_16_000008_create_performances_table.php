<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('performances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('users')->onDelete('cascade');
            $table->integer('month');
            $table->integer('year');
            $table->decimal('total_sales', 14, 2)->default(0);
            $table->integer('number_of_invoices')->default(0);
            $table->decimal('returns_percentage', 5, 2)->default(0);
            $table->decimal('attendance_score', 3, 1)->default(0);
            $table->decimal('manager_rating', 3, 1)->default(0);
            $table->decimal('overall_score', 5, 2)->default(0);
            $table->text('feedback')->nullable();
            $table->foreignId('reviewed_by')->constrained('users')->onDelete('restrict');
            $table->date('review_date');
            $table->timestamps();
            
            $table->index(['employee_id', 'month', 'year']);
            $table->unique(['employee_id', 'month', 'year']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('performances');
    }
};
