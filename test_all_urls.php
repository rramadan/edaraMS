<?php
$tests = [
    "Test 1" => "http://localhost/edaraMS/public/store/ass555/test-debug",
    "Test 2" => "http://localhost/edaraMS/public/store/ass555",
    "Test 3" => "http://localhost/edaraMS/public/store/ass555/categories",
    "Test 4" => "http://localhost/edaraMS/public/store/ass555/categories/8/products",
];

foreach ($tests as $name => $url) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 5);
    
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    echo "$name: [HTTP $http_code] " . substr($url, 30) . "\n";
}
?>
