<?php
// Test: apakah stream_context bisa hit Midtrans API?
// Akses: http://localhost/alltasksof_vcc/v2.0/public/test_stream.php

require_once __DIR__ . '/../../vendor/autoload.php';

// Load env
$envFile = __DIR__ . '/../../.env';
$env = [];
if (file_exists($envFile)) {
    foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        if (strpos($line, '=') !== false && strpos($line, '#') !== 0) {
            [$k, $v] = explode('=', $line, 2);
            $env[trim($k)] = trim($v);
        }
    }
}

$serverKey = $env['MIDTRANS_SERVER_KEY'] ?? '';

echo "<h2>Stream Context HTTPS Test</h2>";
echo "<b>curl available:</b> " . (function_exists('curl_init') ? '✅ YES' : '❌ NO (will use stream fallback)') . "<br>";
echo "<b>allow_url_fopen:</b> " . (ini_get('allow_url_fopen') ? '✅ ON' : '❌ OFF') . "<br>";
echo "<b>openssl extension:</b> " . (extension_loaded('openssl') ? '✅ OK' : '❌ MISSING') . "<br>";
echo "<b>CA bundle:</b> " . ini_get('curl.cainfo') . "<br><br>";

// Test file_get_contents ke Midtrans API
$url = 'https://api.sandbox.midtrans.com/v2/token';
$caFile = ini_get('curl.cainfo');

$contextOptions = [
    'http' => [
        'method' => 'GET',
        'header' => implode("\r\n", [
            'Content-Type: application/json',
            'Authorization: Basic ' . base64_encode($serverKey . ':'),
        ]),
        'ignore_errors' => true,
        'timeout' => 15,
    ],
    'ssl' => [
        'verify_peer' => !empty($caFile) && is_file($caFile),
        'verify_peer_name' => !empty($caFile) && is_file($caFile),
        'cafile' => (!empty($caFile) && is_file($caFile)) ? $caFile : null,
    ],
];

$context = stream_context_create($contextOptions);
$result = @file_get_contents($url, false, $context);

echo "<b>Midtrans API response:</b><br>";
if ($result === false) {
    $err = error_get_last();
    echo "❌ FAILED: " . $err['message'];
} else {
    echo "✅ SUCCESS: " . htmlspecialchars(substr($result, 0, 300));
}

echo "<br><br><b>HTTP response headers:</b><br>";
if (!empty($http_response_header)) {
    foreach ($http_response_header as $h) echo htmlspecialchars($h) . "<br>";
}
