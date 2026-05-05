<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

// Get first user's shop
$user = \App\Models\User::first();
if ($user && $user->shop) {
    echo "Shop ID: " . $user->shop->id . "\n";
    
    // Get categories
    $categories = \App\Models\Category::where('shop_id', $user->shop->id)->get();
    echo "Categories count: " . $categories->count() . "\n";
    
    foreach ($categories as $cat) {
        echo "  - {$cat->id}: {$cat->name}\n";
    }
    
    // Get units
    $units = \App\Models\Unit::all();
    echo "Units count: " . $units->count() . "\n";
    
    foreach ($units as $unit) {
        echo "  - {$unit->id}: {$unit->name}\n";
    }
    
    // Get inventories
    $inventories = \App\Models\Inventory::where('shop_id', $user->shop->id)->limit(3)->get();
    echo "Inventories count: " . $inventories->count() . "\n";
    
    foreach ($inventories as $inv) {
        echo "  - {$inv->id}: {$inv->product_name} (category_id: {$inv->category_id})\n";
    }
} else {
    echo "No user or shop found\n";
}
?>
