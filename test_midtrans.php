<?php

define('BASE_PATH', __DIR__);
require 'vendor/autoload.php';
require_once 'app/Core/Env.php';

\App\Core\Env::load('.env');

use Midtrans\Config;
use Midtrans\Snap;

$serverKey = \App\Core\Env::get('MIDTRANS_SERVER_KEY', '');
$clientKey = \App\Core\Env::get('MIDTRANS_CLIENT_KEY', '');

echo "Server Key: " . $serverKey . PHP_EOL;
echo "Client Key: " . $clientKey . PHP_EOL;
echo "Is Production: false" . PHP_EOL;

Config::$serverKey = $serverKey;
Config::$isProduction = false;
Config::$isSanitized = true;
Config::$is3ds = true;

$params = [
    'transaction_details' => [
        'order_id' => 'TEST-' . time(),
        'gross_amount' => 10000,
    ],
    'customer_details' => [
        'first_name' => 'Test User',
        'email' => 'test@test.com',
    ],
    'item_details' => [
        [
            'id' => 'ITEM-1',
            'price' => 10000,
            'quantity' => 1,
            'name' => 'Test Service',
        ],
    ],
];

try {
    $token = Snap::getSnapToken($params);
    echo "SUCCESS! Token: " . $token . PHP_EOL;
} catch (Exception $e) {
    echo "Error Code: " . $e->getCode() . PHP_EOL;
    echo "Error Message: " . $e->getMessage() . PHP_EOL;
}
