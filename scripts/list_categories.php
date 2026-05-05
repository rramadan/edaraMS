<?php
$projectRoot = dirname(__DIR__);
require $projectRoot . '/vendor/autoload.php';
$app = require_once $projectRoot . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Shop;
use App\Models\Inventory;

$shop = Shop::where('slug', 'ass555')->first();
if (!$shop) {
    echo "shop not found\n";
    exit;
}
$cats = Inventory::where('shop_id', $shop->id)
    ->whereNotNull('category')
    ->distinct()
    ->pluck('category')
    ->toArray();

print_r($cats);
