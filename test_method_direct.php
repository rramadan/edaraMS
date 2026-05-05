<?php
/**
 * Direct test of the getCategoryProducts method
 */
require_once __DIR__ . '/bootstrap/app.php';

use App\Http\Controllers\OnlineStoreController;
use Illuminate\Http\Request;

try {
    $controller = new OnlineStoreController();
    $request = Request::create('/store/ass555/categories/8/products', 'GET');
    
    // Try calling the method directly
    $result = $controller->getCategoryProducts('ass555', 8, $request);
    
    echo "✓ Method executed successfully\n";
    echo "Result type: " . get_class($result) . "\n";
    
    if (method_exists($result, 'render')) {
        echo "View rendering...\n";
        echo substr($result->render(), 0, 200) . "...\n";
    } else {
        echo "Result: " . substr((string)$result, 0, 500) . "\n";
    }
} catch (\Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . ":" . $e->getLine() . "\n";
}
