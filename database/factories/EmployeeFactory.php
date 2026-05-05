<?php

namespace Database\Factories;

use App\Models\Employee;
use App\Models\User;
use App\Models\Role;
use App\Models\Branch;
use Illuminate\Database\Eloquent\Factories\Factory;

class EmployeeFactory extends Factory
{
    protected $model = Employee::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'phone' => $this->faker->phoneNumber,
            'shop_id' => null,
            'branch_id' => Branch::factory(),
            'role_id' => Role::factory(),
            'is_owner' => false,
            'is_active' => true,
        ];
    }
}
