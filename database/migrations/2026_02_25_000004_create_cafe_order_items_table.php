<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cafe_order_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('cafe_order_id');
            $table->unsignedBigInteger('product_id');
            $table->integer('quantity')->default(1);
            $table->decimal('unit_price', 12, 2)->default(0);
            $table->decimal('total_price', 12, 2)->default(0);
            $table->text('notes')->nullable();
            $table->enum('status', ['pending', 'preparing', 'ready', 'served'])->default('pending');
            $table->enum('print_status', ['not_printed', 'printed'])->default('not_printed');
            $table->enum('print_type', ['kitchen', 'bar', 'both'])->default('kitchen');
            $table->timestamps();

            $table->index(['cafe_order_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cafe_order_items');
    }
};
