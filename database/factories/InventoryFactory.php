<?php

namespace Database\Factories;

use App\Models\Inventory;
use App\Models\Shop;
use App\Models\Branch;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class InventoryFactory extends Factory
{
    protected $model = Inventory::class;

    public function definition(): array
    {
        return [
            'shop_id' => Shop::factory(),
            'branch_id' => Branch::factory(),
            'product_name' => $this->faker->words(2, true),
            'description' => $this->faker->sentence(),
            'category_id' => Category::factory(),
            'unit' => $this->faker->randomElement(['kg', 'piece', 'liter']),
            'purchase_price' => $this->faker->randomFloat(2, 10, 100),
            'selling_price' => $this->faker->randomFloat(2, 20, 200),
            'wholesale_price' => $this->faker->randomFloat(2, 15, 150),
            'quantity' => $this->faker->numberBetween(50, 500),
            'low_stock_alert' => 10,
            'barcode' => $this->faker->ean13(),
            'is_shared' => false,
            'is_active' => true,
            'is_online' => false,
            'has_expiry' => $this->faker->boolean(30), // 30% expiry products
        ];
    }

    public function withBatches()
    {
        return $this->afterCreating(function (Inventory $inventory) {
            // Create sample batches for expiry testing
            \App\Models\ProductBatch::factory(3)->create([
                'inventory_id' => $inventory->id,
                'quantity' => $this->faker->numberBetween(20, 100),
                'expiry_date' => $this->faker->dateTimeBetween('now', '+1 year'),
            ]);
        });
    }
}

