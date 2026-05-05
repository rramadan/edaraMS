<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\Shop;
use Illuminate\Database\Eloquent\Factories\Factory;

class CustomerFactory extends Factory
{
    protected $model = Customer::class;

    public function definition(): array
    {
        return [
            'shop_id' => Shop::factory(),
            'name' => $this->faker->name(),
            'phone' => $this->faker->phoneNumber(),
            'address' => $this->faker->address(),
            'customer_type' => $this->faker->randomElement(['retail', 'wholesale']),
            'debt' => 0,
            'credit_limit' => $this->faker->randomFloat(2, 1000, 50000),
            'is_active' => true,
        ];
    }
}

