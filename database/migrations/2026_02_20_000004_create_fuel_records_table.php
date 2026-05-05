<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fuel_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_id')->constrained()->onDelete('cascade');
            $table->foreignId('trip_id')->nullable()->constrained()->nullOnDelete();
            $table->decimal('fuel_quantity', 10, 2); // количество литров
            $table->decimal('fuel_price_per_liter', 8, 2); // цена за литр
            $table->decimal('total_fuel_cost', 12, 2); // общая стоимость
            $table->integer('odometer_reading')->nullable(); // показания одометра
            $table->string('fuel_station')->nullable(); // название заправки
            $table->dateTime('fuel_date'); // дата заправки
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fuel_records');
    }
};
