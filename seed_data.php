<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

// Get first user's shop
$user = \App\Models\User::first();
if ($user && $user->shop) {
    $shopId = $user->shop->id;
    echo "Using Shop ID: $shopId\n";
    
    // Create categories
    echo "\n=== Creating Categories ===\n";
    $categoryNames = ['الخضار', 'الفاكهة', 'الألبان', 'الحبوب'];
    foreach ($categoryNames as $name) {
        $cat = \App\Models\Category::where('shop_id', $shopId)->where('name', $name)->first();
        if (!$cat) {
            $cat = \App\Models\Category::create([
                'name' => $name,
                'shop_id' => $shopId,
            ]);
            echo "Created: $name (ID: {$cat->id})\n";
        } else {
            echo "Already exists: $name (ID: {$cat->id})\n";
        }
    }
    
    // Get units
    $units = \App\Models\Unit::all();
    echo "\n=== Existing Units ===\n";
    foreach ($units as $unit) {
        echo "  - {$unit->id}: {$unit->name}\n";
    }
    
    // Create inventory
    echo "\n=== Creating Inventory ===\n";
    $categories = \App\Models\Category::where('shop_id', $shopId)->get();
    
    if ($categories->count() > 0) {
        $firstCategory = $categories->first();
        $firstUnit = $units->first();
        
        $inventory = \App\Models\Inventory::where('shop_id', $shopId)->first();
        if (!$inventory) {
            $inventory = \App\Models\Inventory::create([
                'shop_id' => $shopId,
                'product_name' => 'تفاح أحمر',
                'description' => 'تفاح طازج من الدرجة الأولى',
                'category_id' => $firstCategory->id,
                'unit' => $firstUnit->name ?? 'كيلو',
                'purchase_price' => 5.00,
                'selling_price' => 8.00,
                'wholesale_price' => 7.00,
                'quantity' => 100,
                'low_stock_alert' => 10,
                'barcode' => 'APPLE123',
                'is_active' => true,
            ]);
            echo "Created inventory: {$inventory->product_name} (ID: {$inventory->id})\n";
        }
    }
    
    // Verify
    echo "\n=== Verification ===\n";
    $categories = \App\Models\Category::where('shop_id', $shopId)->get();
    echo "Final Categories count: " . $categories->count() . "\n";
    
    $inventories = \App\Models\Inventory::where('shop_id', $shopId)->get();
    echo "Final Inventories count: " . $inventories->count() . "\n";
} else {
    echo "No user or shop found\n";
}
?>
