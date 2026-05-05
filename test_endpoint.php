<?php
// Test script to check the endpoint
$url = "http://localhost/edaraMS/public/store/ass555/categories/8/products";

echo "Testing URL: $url\n";
echo str_repeat("=", 80) . "\n\n";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);

$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$content_type = curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
curl_close($ch);

echo "✓ HTTP Code: " . $http_code . "\n";
echo "✓ Content-Type: " . $content_type . "\n";
echo "✓ Response Length: " . strlen($response) . " bytes\n\n";

if ($http_code === 200) {
    echo "✅ SUCCESS! Endpoint is working!\n";
    echo "First 300 chars:\n";
    echo substr($response, 0, 300) . "\n\n";
    
    // Count products
    $count = substr_count($response, 'product-card');
    echo "Total product-cards found: " . $count . "\n";
} else {
    echo "❌ ERROR: HTTP $http_code\n";
    echo "First 300 chars:\n";
    echo substr($response, 0, 300) . "\n";
}
?>
