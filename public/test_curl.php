<?php
// Test curl ke Midtrans Snap API dari konteks web

$serverKey = 'Mid-server-cG6o4fqcR8dV2b_VdA5dUfok';
$url = 'https://app.sandbox.midtrans.com/snap/v1/transactions';

$params = json_encode([
    'transaction_details' => [
        'order_id' => 'TEST-WEB-' . time(),
        'gross_amount' => 10000,
    ],
    'customer_details' => [
        'first_name' => 'Test',
        'email' => 'test@test.com',
    ],
]);

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $params);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Accept: application/json',
    'Authorization: Basic ' . base64_encode($serverKey . ':'),
]);
// SSL verify bawaan
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 2);

$result = curl_exec($ch);
$error = curl_error($ch);
$errno = curl_errno($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "<pre>";
echo "HTTP Code: $httpCode\n";
echo "cURL errno: $errno\n";
echo "cURL error: $error\n";
echo "Response: " . htmlspecialchars($result ?: '') . "\n";

// Test lagi tanpa SSL verify
echo "\n\n--- Test tanpa SSL verify ---\n";
$ch2 = curl_init();
curl_setopt($ch2, CURLOPT_URL, $url);
curl_setopt($ch2, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch2, CURLOPT_POST, true);
curl_setopt($ch2, CURLOPT_POSTFIELDS, $params);
curl_setopt($ch2, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Accept: application/json',
    'Authorization: Basic ' . base64_encode($serverKey . ':'),
]);
curl_setopt($ch2, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch2, CURLOPT_SSL_VERIFYHOST, 0);

$result2 = curl_exec($ch2);
$error2 = curl_error($ch2);
$errno2 = curl_errno($ch2);
$httpCode2 = curl_getinfo($ch2, CURLINFO_HTTP_CODE);
curl_close($ch2);

echo "HTTP Code: $httpCode2\n";
echo "cURL errno: $errno2\n";
echo "cURL error: $error2\n";
echo "Response: " . htmlspecialchars($result2 ?: '') . "\n";
echo "</pre>";
