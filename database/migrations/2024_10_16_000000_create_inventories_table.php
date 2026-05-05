<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventories', function (Blueprint $table) {
            $table->id();

            // Foreign Keys
            $table->foreignId('shop_id')
                ->nullable()
                ->constrained('shops')
                ->nullOnDelete();

            $table->foreignId('branch_id')
                ->nullable()
                ->constrained('branches')
                ->nullOnDelete();

            $table->foreignId('category_id')
                ->nullable()
                ->constrained('categories')
                ->nullOnDelete();

            $table->string('product_name');
            $table->text('description')->nullable();

            $table->enum('category', ['food', 'herbs', 'feed']);

            $table->string('unit');

            $table->decimal('purchase_price', 10, 2)->default(0.00);
            $table->decimal('selling_price', 10, 2)->default(0.00);
            $table->decimal('wholesale_price', 10, 2)->default(0.00);

            $table->integer('quantity')->default(0);
            $table->integer('low_stock_alert')->default(0);

            $table->string('barcode')->nullable();
            $table->string('image')->nullable();

            $table->decimal('price', 10, 2)->default(0.00);

            $table->boolean('is_shared')->default(false);
            $table->boolean('is_active')->default(true);
            $table->boolean('is_online')->default(false);

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventories');
    }
};
