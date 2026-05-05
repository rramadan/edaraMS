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
        Schema::table('cash_collections', function (Blueprint $table) {
            $table->enum('payment_method', ['cash', 'electronic'])->default('cash')->after('collection_date');
            $table->text('notes')->nullable()->after('payment_method');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cash_collections', function (Blueprint $table) {
            $table->dropColumn(['payment_method', 'notes']);
        });
    }
};

