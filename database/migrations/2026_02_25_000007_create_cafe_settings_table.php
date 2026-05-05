<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cafe_settings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('branch_id');
            $table->decimal('tax_percentage', 5, 2)->default(15);
            $table->decimal('service_charge_percentage', 5, 2)->default(0);
            $table->decimal('auto_discount', 5, 2)->default(0);
            $table->string('kitchen_printer')->nullable();
            $table->string('bar_printer')->nullable();
            $table->time('happy_hour_start')->nullable();
            $table->time('happy_hour_end')->nullable();
            $table->decimal('happy_hour_discount', 5, 2)->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['branch_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cafe_settings');
    }
};
