<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('letter_suppliers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('letter_id')->constrained('supplier_letters')->onDelete('cascade');
            $table->foreignId('supplier_id')->constrained('suppliers')->onDelete('cascade');
            $table->decimal('deposit_amount', 15, 2);
            $table->string('reason')->nullable(); // سبب الإيداع
            $table->timestamps();
            
            // Prevent duplicate supplier in same letter
            $table->unique(['letter_id', 'supplier_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('letter_suppliers');
    }
};
