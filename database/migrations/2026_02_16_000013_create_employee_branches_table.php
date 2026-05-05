<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employee_branches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('branch_id')->constrained()->onDelete('cascade');
            $table->date('assigned_from');
            $table->date('assigned_to')->nullable();
            $table->boolean('is_primary')->default(false);
            $table->text('notes')->nullable();
            $table->timestamps();
            
            $table->unique(['employee_id', 'branch_id', 'assigned_from']);
            $table->index(['employee_id', 'is_primary']);
            $table->index(['branch_id', 'assigned_from']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_branches');
    }
};
