<?php
/**
 * API — Avis clients
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/Database.php';
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $db      = Database::getInstance();
    $reviews = $db->fetchAll(
        'SELECT r.*, p.name_fr AS product_name FROM reviews r LEFT JOIN products p ON r.product_id = p.id WHERE r.is_visible = 1 ORDER BY r.created_at DESC LIMIT 20'
    );
    jsonResponse(['success' => true, 'reviews' => $reviews]);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data      = json_decode(file_get_contents('php://input'), true);
    $author    = substr(trim($data['author']     ?? ''), 0, 150);
    $rating    = max(1, min(5, intval($data['rating'] ?? 5)));
    $comment   = substr(trim($data['comment']    ?? ''), 0, 2000);
    $productId = intval($data['product_id']      ?? 0) ?: null;

    if ($author === '') {
        jsonResponse(['success' => false, 'error' => 'Nom obligatoire'], 400);
    }

    try {
        $db = Database::getInstance();
        $db->query(
            'INSERT INTO reviews (product_id, author, rating, comment, is_visible) VALUES (?,?,?,?,0)',
            [$productId, $author, $rating, $comment]
        );
        jsonResponse(['success' => true]);
    } catch (Exception $e) {
        jsonResponse(['success' => false, 'error' => 'Erreur serveur'], 500);
    }
}

jsonResponse(['success' => false, 'error' => 'Method not allowed'], 405);
