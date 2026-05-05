<?php
// Debug script to test category update
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';

// Get container
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

// Test data
$inventoryId = 1;
$inventory = \App\Models\Inventory::find($inventoryId);

if ($inventory) {
    echo "Found Inventory: " . $inventory->product_name . "\n";
    echo "Current Category ID: " . ($inventory->category_id ?? 'null') . "\n";
    echo "Shop ID: " . $inventory->shop_id . "\n";
    
    // Check categories
    $categories = \App\Models\Category::where('shop_id', $inventory->shop_id)->get();
    echo "Available Categories:\n";
    foreach ($categories as $cat) {
        echo "  - {$cat->id}: {$cat->name}\n";
    }
    
    // Test update
    if ($categories->count() > 0) {
        $firstCat = $categories->first();
        echo "\nTesting update to category: {$firstCat->name} (ID: {$firstCat->id})\n";
        
        $inventory->category_id = $firstCat->id;
        $inventory->save();
        
        $updated = \App\Models\Inventory::find($inventoryId);
        echo "Category updated to: " . ($updated->category_id ?? 'null') . "\n";
    }
} else {
    echo "No inventory found with ID: $inventoryId\n";
}
?>
