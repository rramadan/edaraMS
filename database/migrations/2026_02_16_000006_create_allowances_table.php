<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('allowances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('users')->onDelete('cascade');
            $table->enum('item_type', ['cash', 'device', 'inventory', 'other']);
            $table->string('description');
            $table->decimal('amount', 12, 2)->nullable();
            $table->date('issued_date');
            $table->foreignId('issued_by')->constrained('users')->onDelete('restrict');
            $table->enum('status', ['active', 'returned', 'missing'])->default('active');
            $table->date('return_date')->nullable();
            $table->foreignId('received_by')->nullable()->constrained('users')->onDelete('restrict');
            $table->text('notes')->nullable();
            $table->timestamps();
            
            $table->index(['employee_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('allowances');
    }
};
