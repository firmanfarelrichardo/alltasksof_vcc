<?php

define('BASE_PATH', __DIR__);
require 'vendor/autoload.php';
require_once 'app/Core/Env.php';
require_once 'app/Core/Database.php';

\App\Core\Env::load('.env');

// Simulasi full flow createSnapPayment
$consultationId = 10;
$userId = 5;

$pdo = \App\Core\Database::connection();

// Step 1: findForUser
$stmt = $pdo->prepare(
    'SELECT c.id, c.user_id, c.sub_service_id, c.status, c.created_at,
            ss.name AS sub_service_name, ss.price AS current_price,
            sc.name AS category_name,
            p.id AS payment_id, p.order_id, p.amount, p.internal_status
     FROM consultations c
     JOIN sub_services ss ON ss.id = c.sub_service_id
     JOIN service_categories sc ON sc.id = ss.service_category_id
     LEFT JOIN payments p ON p.consultation_id = c.id
     WHERE c.id = :id AND c.user_id = :user_id
     LIMIT 1'
);
$stmt->execute(['id' => $consultationId, 'user_id' => $userId]);
$consultation = $stmt->fetch(PDO::FETCH_ASSOC);

echo "=== findForUser ===" . PHP_EOL;
echo "consultation status: " . ($consultation['status'] ?? 'NULL') . PHP_EOL;

if ($consultation === false || $consultation === null) {
    echo "ERROR: Consultation not found or user mismatch!" . PHP_EOL;
    exit;
}

if ($consultation['status'] !== 'waiting_payment') {
    echo "ERROR: Status bukan waiting_payment, status = " . $consultation['status'] . PHP_EOL;
    exit;
}

// Step 2: latestForConsultationUser
echo PHP_EOL . "=== Checking existing payment ===" . PHP_EOL;
// Need to see the Payment model
$stmt2 = $pdo->prepare('SELECT * FROM payments WHERE consultation_id = :cid AND user_id = :uid ORDER BY created_at DESC LIMIT 1');
$stmt2->execute(['cid' => $consultationId, 'uid' => $userId]);
$latestPayment = $stmt2->fetch(PDO::FETCH_ASSOC);
echo "Latest payment: " . ($latestPayment ? json_encode($latestPayment) : 'NULL') . PHP_EOL;

// Step 3: findActive subservice
$stmt3 = $pdo->prepare('SELECT * FROM sub_services WHERE id = :id AND is_active = 1');
$stmt3->execute(['id' => $consultation['sub_service_id']]);
$subService = $stmt3->fetch(PDO::FETCH_ASSOC);
echo PHP_EOL . "=== Sub Service ===" . PHP_EOL;
echo "Sub service: " . ($subService ? $subService['name'] : 'NULL') . PHP_EOL;

// Step 4: findById user
$stmt4 = $pdo->prepare('SELECT * FROM users WHERE id = :id');
$stmt4->execute(['id' => $userId]);
$user = $stmt4->fetch(PDO::FETCH_ASSOC);
echo PHP_EOL . "=== User ===" . PHP_EOL;
echo "User: " . ($user ? $user['name'] . ' / ' . $user['email'] : 'NULL') . PHP_EOL;

if ($subService === null || $user === null) {
    echo "ERROR: subService or user is null!" . PHP_EOL;
    exit;
}

// Step 5: Try Midtrans
echo PHP_EOL . "=== Testing Midtrans ===" . PHP_EOL;

use Midtrans\Config;
use Midtrans\Snap;

$serverKey = \App\Core\Env::get('MIDTRANS_SERVER_KEY', '');
Config::$serverKey = $serverKey;
Config::$isProduction = false;
Config::$isSanitized = true;
Config::$is3ds = true;

$orderId = 'CONSULT-' . $consultationId . '-' . time() . '-' . rand(100, 999);
$amount = (float) $subService['price'];

$params = [
    'transaction_details' => [
        'order_id' => $orderId,
        'gross_amount' => (int) round($amount),
    ],
    'customer_details' => [
        'first_name' => $user['name'],
        'email' => $user['email'],
    ],
    'item_details' => [
        [
            'id' => 'SUBSERVICE-' . $subService['id'],
            'price' => (int) round($amount),
            'quantity' => 1,
            'name' => $subService['name'],
        ],
    ],
];

try {
    $token = Snap::getSnapToken($params);
    echo "SUCCESS! Token: " . $token . PHP_EOL;
} catch (Throwable $e) {
    echo "EXCEPTION: " . get_class($e) . PHP_EOL;
    echo "Code: " . $e->getCode() . PHP_EOL;
    echo "Message: " . $e->getMessage() . PHP_EOL;
    echo "Trace: " . $e->getTraceAsString() . PHP_EOL;
}
