<?php
// Simple curl test to see the actual 404 response
$url = "http://localhost/edaraMS/public/store/ass555/categories/8/products";
$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HEADER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);

$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "HTTP: $http_code\n";
echo "URL: $url\n\n";

// Extract headers
$parts = explode("\r\n\r\n", $response, 2);
echo "Headers:\n" . $parts[0] . "\n\n";

// Check if it's an error page containing "No query results"
if (strpos($response, 'No query results') !== false) {
    echo "⚠️ FOUND: 'No query results' - This means a Model::firstOrFail() failed\n";
    echo "Check if shop or category doesn't exist\n";
}

// Check for 404
if ($http_code === 404) {
    echo "❌ HTTP 404 - Route not found or model binding failed\n";
    
    // Look for Laravel error details
    if (preg_match('/<h1 class="[^"]*">([^<]+)<\/h1>/i', $response, $matches)) {
        echo "Error: " . trim($matches[1]) . "\n";
    }
}

// Show body snippet
echo "\nResponse body (first 500 chars):\n";
echo substr($parts[1] ?? '', 0, 500) . "\n";
