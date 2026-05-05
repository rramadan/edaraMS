<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_units', function (Blueprint $table) {
            $table->id();

            $table->foreignId('inventory_id')
                ->constrained('inventories')
                ->cascadeOnDelete();

            $table->string('unit_name');

            $table->decimal('conversion_factor', 10, 2)->default(1.00);

            $table->boolean('is_base')->default(false);

            $table->decimal('selling_price', 10, 2)->nullable();
            $table->decimal('wholesale_price', 10, 2)->nullable();

            $table->string('barcode')->nullable();

            $table->boolean('is_active')->default(true);

            $table->timestamps();

            // Indexes
            $table->index(['inventory_id', 'is_base']);
            $table->index('barcode');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_units');
    }
};