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
        Schema::table('sales_invoices', function (Blueprint $table) {
            $table->decimal('prior_debt', 10, 2)->default(0)->after('payment_amount');
            $table->decimal('prior_debt_payment', 10, 2)->default(0)->after('prior_debt');
        });
    }

    /**
     * Reverse the migrations.
     */
public function down(): void
    {
        Schema::table('sales_invoices', function (Blueprint $table) {
            $table->dropColumn(['prior_debt', 'prior_debt_payment']);
        });
    }
};
