<?php
/**
 * API — Commandes (création publique)
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/Database.php';
require_once __DIR__ . '/../includes/functions.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['success' => false, 'error' => 'Method not allowed'], 405);
}

$data = json_decode(file_get_contents('php://input'), true);
if (!$data || empty($data['items'])) {
    jsonResponse(['success' => false, 'error' => 'Données invalides'], 400);
}

$items       = $data['items'];
$clientName  = substr(trim($data['client_name']  ?? ''), 0, 150);
$clientPhone = substr(trim($data['client_phone'] ?? ''), 0, 30);
$clientCity  = substr(trim($data['client_city']  ?? ''), 0, 100);
$total       = floatval($data['total'] ?? 0);

// Validation des items
foreach ($items as $item) {
    if (!isset($item['id'], $item['price'], $item['qty'])) {
        jsonResponse(['success' => false, 'error' => 'Item invalide'], 400);
    }
}

try {
    $db  = Database::getInstance();
    $ref = generateOrderRef();

    $db->query(
        'INSERT INTO orders (reference, client_name, client_phone, client_city, total, status) VALUES (?,?,?,?,?,?)',
        [$ref, $clientName, $clientPhone, $clientCity, $total, 'nouvelle']
    );
    $orderId = $db->lastInsertId();

    foreach ($items as $item) {
        $productId   = intval($item['id']);
        $productName = substr($item['name'] ?? '', 0, 200);
        $unitPrice   = floatval($item['price']);
        $qty         = max(1, intval($item['qty']));
        $subtotal    = $unitPrice * $qty;

        $db->query(
            'INSERT INTO order_items (order_id, product_id, product_name, unit_price, quantity, subtotal) VALUES (?,?,?,?,?,?)',
            [$orderId, $productId ?: null, $productName, $unitPrice, $qty, $subtotal]
        );
    }

    jsonResponse(['success' => true, 'order_id' => $orderId, 'reference' => $ref]);

} catch (Exception $e) {
    jsonResponse(['success' => false, 'error' => 'Erreur serveur'], 500);
}
