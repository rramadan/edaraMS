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
        Schema::table('supplier_bank_accounts', function (Blueprint $table) {
            $table->string('bank_name')->nullable()->change();
            $table->string('branch_name')->nullable()->change();
            $table->string('account_number')->nullable()->change();
            $table->string('iban')->nullable()->change();
            $table->string('account_holder_name')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('supplier_bank_accounts', function (Blueprint $table) {
            $table->string('bank_name')->nullable(false)->change();
            $table->string('branch_name')->nullable(false)->change();
            $table->string('account_number')->nullable(false)->change();
            $table->string('iban')->nullable(false)->change();
            $table->string('account_holder_name')->nullable(false)->change();
        });
    }
};
