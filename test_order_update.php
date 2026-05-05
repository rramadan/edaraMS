<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Order;

echo "Testing order update\n";

$order = Order::first();

if ($order) {
    $order->update(['status' => 'confirmed']);
    echo "Order updated successfully\n";
} else {
    echo "No orders found\n";
}
