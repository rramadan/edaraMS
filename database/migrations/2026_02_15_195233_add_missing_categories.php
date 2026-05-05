<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Category;
use App\Models\Shop;
use App\Models\Inventory;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Get distinct product categories from inventory
        $productCategories = Inventory::whereNotNull('category')
            ->distinct()
            ->pluck('category')
            ->toArray();
        
        // Get the first shop
        $shop = Shop::first();
        
        if ($shop && count($productCategories) > 0) {
            foreach ($productCategories as $categoryName) {
                // Check if category already exists
                $exists = Category::where('name', $categoryName)
                    ->where('shop_id', $shop->id)
                    ->exists();
                    
                if (!$exists) {
                    Category::create([
                        'shop_id' => $shop->id,
                        'name' => $categoryName,
                        'description' => ucfirst(str_replace(['-', '_'], ' ', $categoryName)),
                        'sort_order' => 0,
                        'is_active' => true
                    ]);
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // This migration only adds categories, so nothing to rollback
    }
};
