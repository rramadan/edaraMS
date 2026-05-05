<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Try to see what method we got
echo "REQUEST_METHOD: " . $_SERVER['REQUEST_METHOD'] . "\n";
echo "REQUEST_URI: " . $_SERVER['REQUEST_URI'] . "\n";
echo "HTTP_X_HTTP_METHOD_OVERRIDE: " . ($_SERVER['HTTP_X_HTTP_METHOD_OVERRIDE'] ?? 'NOT SET') . "\n";
echo "QUERY_STRING: " . $_SERVER['QUERY_STRING'] . "\n";

// Check route list
artisan('route:list', ['--filter' => 'categories']);
