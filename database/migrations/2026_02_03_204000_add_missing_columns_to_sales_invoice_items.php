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
        Schema::table('sales_invoice_items', function (Blueprint $table) {
            if (!Schema::hasColumn('sales_invoice_items', 'sales_invoice_id')) {
                $table->foreignId('sales_invoice_id')->constrained('sales_invoices')->onDelete('cascade');
            }
            if (!Schema::hasColumn('sales_invoice_items', 'inventory_id')) {
                $table->foreignId('inventory_id')->constrained('inventories')->onDelete('cascade');
            }
            if (!Schema::hasColumn('sales_invoice_items', 'quantity')) {
                $table->decimal('quantity', 10, 2);
            }
            if (!Schema::hasColumn('sales_invoice_items', 'price')) {
                $table->decimal('price', 10, 2);
            }
            if (!Schema::hasColumn('sales_invoice_items', 'total')) {
                $table->decimal('total', 10, 2);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
