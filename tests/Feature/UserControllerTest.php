<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Employee;
use App\Models\Role;
use App\Models\Branch;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_store_fails_with_duplicate_phone()
    {
        // Create a role and branch
        $role = Role::factory()->create();
        $branch = Branch::factory()->create();

        // Create an existing employee with phone
        $existingUser = User::factory()->create();
        Employee::factory()->create([
            'user_id' => $existingUser->id,
            'phone' => '01029493005',
            'role_id' => $role->id,
            'branch_id' => $branch->id,
        ]);

        // Attempt to create another user with the same phone
        $response = $this->post('/users', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password123',
            'employee' => [
                'phone' => '01029493005', // Duplicate phone
                'role_id' => $role->id,
                'branch_id' => $branch->id,
                'is_owner' => false,
                'is_active' => true,
            ],
        ]);

        $response->assertSessionHasErrors('employee.phone');
    }

    public function test_update_fails_with_duplicate_phone()
    {
        // Create roles and branches
        $role = Role::factory()->create();
        $branch = Branch::factory()->create();

        // Create two users with employees
        $user1 = User::factory()->create();
        Employee::factory()->create([
            'user_id' => $user1->id,
            'phone' => '01029493005',
            'role_id' => $role->id,
            'branch_id' => $branch->id,
        ]);

        $user2 = User::factory()->create();
        Employee::factory()->create([
            'user_id' => $user2->id,
            'phone' => '01029493006',
            'role_id' => $role->id,
            'branch_id' => $branch->id,
        ]);

        // Attempt to update user2's phone to the same as user1
        $response = $this->put("/users/{$user2->id}", [
            'name' => $user2->name,
            'email' => $user2->email,
            'employee' => [
                'phone' => '01029493005', // Duplicate phone
                'role_id' => $role->id,
                'branch_id' => $branch->id,
                'is_owner' => false,
                'is_active' => true,
            ],
        ]);

        $response->assertSessionHasErrors('employee.phone');
    }
}
