<?php
// Check if category 8 exists
$dbFile = 'c:/xampp/htdocs/edaraMS/database.sqlite';
$mysqlUser = 'root';
$mysqlPass = '';
$mysqlHost = 'localhost';
$mysqlDb = 'edara_cms';

try {
    $mysqlDb = 'edarams_db'; // Use correct database name
    $pdo = new PDO(
        "mysql:host=$mysqlHost;dbname=$mysqlDb;charset=utf8mb4",
        $mysqlUser,
        $mysqlPass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    
    // Check category 8
    $stmt = $pdo->prepare("SELECT id, name, shop_id FROM categories WHERE id = ?");
    $stmt->execute([8]);
    $category = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($category) {
        echo "✓ Category 8 exists:\n";
        echo "  ID: " . $category['id'] . "\n";
        echo "  Name: " . $category['name'] . "\n";
        echo "  Shop ID: " . $category['shop_id'] . "\n";
    } else {
        echo "❌ Category 8 not found\n";
    }
    
    // Check shop 'ass555'
    $stmt = $pdo->prepare("SELECT id, name, slug FROM shops WHERE slug = ?");
    $stmt->execute(['ass555']);
    $shop = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($shop) {
        echo "\n✓ Shop found:\n";
        echo "  ID: " . $shop['id'] . "\n";
        echo "  Name: " . $shop['name'] . "\n";
        echo "  Slug: " . $shop['slug'] . "\n";
    } else {
        echo "❌ Shop not found\n";
    }
    
    // Check what category actually has the food products
    $stmt = $pdo->query("SELECT DISTINCT category FROM inventory WHERE quantity > 0 LIMIT 10");
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "\n✓ Sample categories in inventory:\n";
    foreach ($categories as $cat) {
        echo "  - " . $cat['category'] . "\n";
    }
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
