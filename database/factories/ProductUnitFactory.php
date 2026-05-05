<?php

namespace Database\Factories;

use App\Models\ProductUnit;
use App\Models\Inventory;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Unit;

class ProductUnitFactory extends Factory
{
    protected $model = ProductUnit::class;

    public function definition(): array
    {
        return [
            'inventory_id' => Inventory::factory(),
            'unit_name' => $this->faker->randomElement(['kg', 'g', 'piece', 'box']),
            'conversion_factor' => $this->faker->randomFloat(2, 0.1, 10),
            'selling_price' => null,
            'wholesale_price' => null,
            'barcode' => null,
            'is_base' => false,
            'is_active' => true,
        ];
    }

    public function baseUnit()
    {
        return $this->state(fn (array $attributes) => [
            'is_base' => true,
            'conversion_factor' => 1.0,
        ]);
    }
}

