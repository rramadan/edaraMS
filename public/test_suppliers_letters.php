<?php
/**
 * Test file for suppliers/letters 404 debug
 * Direct controller logic - bypass route/middleware
 * Visit http://localhost/edaraMS/public/test_suppliers_letters.php
 */

require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

// Use tinker-like
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Supplier;
use App\Models\User;

echo "<h1>Suppliers Letters Debug Test</h1>";
echo "<pre>";

// Test 1: User auth
$user = Auth::user();
echo "User: ";
var_dump($user);
if ($user) {
    echo "User ID: " . $user->id . "\n";
    echo "User shop_id: " . $user->shop_id . "\n";
    echo "User is_owner: " . ($user->is_owner ? 'true' : 'false') . "\n";
    echo "User employee exists: " . ($user->employee ? 'yes' : 'no') . "\n";
}

// Test 2: Suppliers query
try {
    if ($user) {
        if ($user->is_owner) {
            $suppliers = Supplier::whereHas("shop", function($q) use ($user) {
                $q->where("user_id", $user->id);
            })->with("bankAccounts")->get();
        } else {
            $suppliers = Supplier::where("shop_id", $user->shop_id)->with("bankAccounts")->get();
        }
        echo "Suppliers count: " . $suppliers->count() . "\n";
        echo "Suppliers: ";
        print_r($suppliers->toArray());
    } else {
        echo "No user logged in\n";
    }
} catch (Exception $e) {
    echo "Query error: " . $e->getMessage() . "\n";
    echo "Line: " . $e->getLine() . "\n";
}

echo "</pre>";

echo "<p><a href='/suppliers'>Test /suppliers</a> | <a href='/login'>Login</a> | <a href='/dashboard'>Dashboard</a></p>";
?>

