<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Inventory;
use App\Models\Category;
use App\Models\Shop;

class InventoryTest extends TestCase
{
    /** @test */
    public function create_inventory_success()
    {
        $this->actingAsShopOwner();

        $category = Category::factory()->create();
        $shop = Shop::first(); // From actingAs

        $response = $this->post('/inventories', [
            'product_name' => 'Test Product',
            'category_id' => $category->id,
            'unit' => 'kg',
            'purchase_price' => 50.00,
            'selling_price' => 100.00,
            'wholesale_price' => 80.00,
            'quantity' => 100,
            'low_stock_alert' => 10,
        ]);

        $response->assertRedirect(route('inventories.index'));
        $this->assertDatabaseHas('inventories', [
            'product_name' => 'Test Product',
            'shop_id' => $shop->id,
        ]);
    }

    /** @test */
    public function create_inventory_validation_fails()
    {
        $this->actingAsShopOwner();

        $response = $this->post('/inventories', [
            'product_name' => '', // Missing
            'category_id' => null,
            'quantity' => -1,
        ]);

        $response->assertSessionHasErrors(['product_name', 'category_id', 'quantity']);
    }

    /** @test */
    public function list_inventories()
    {
        $this->actingAsShopOwner();
        Inventory::factory()->count(3)->create();

        $response = $this->get('/inventories');
        $response->assertStatus(200)->assertViewIs('inventories.index');
    }
}

