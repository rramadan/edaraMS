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
        Schema::table('shops', function (Blueprint $table) {
            //$table->string('slug')->unique()->nullable()->after('name');
            $table->json('online_store_settings')->nullable()->after('commercial_record');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('shops', function (Blueprint $table) {
            //$table->dropColumn(['slug', 'online_store_settings']);
            $table->dropColumn(['online_store_settings']);
        });
    }
};