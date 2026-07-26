<?php
/**
 * API — Messages de contact
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/Database.php';
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['success' => false, 'error' => 'Method not allowed'], 405);
}

$data = json_decode(file_get_contents('php://input'), true);

$name    = substr(trim($data['name']    ?? ''), 0, 150);
$email   = substr(trim($data['email']   ?? ''), 0, 200);
$phone   = substr(trim($data['phone']   ?? ''), 0, 30);
$subject = substr(trim($data['subject'] ?? ''), 0, 200);
$message = substr(trim($data['message'] ?? ''), 0, 5000);

if ($name === '' || $message === '') {
    jsonResponse(['success' => false, 'error' => 'Nom et message obligatoires'], 400);
}

if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    jsonResponse(['success' => false, 'error' => 'Email invalide'], 400);
}

try {
    $db = Database::getInstance();
    $db->query(
        'INSERT INTO contacts (name, email, phone, subject, message) VALUES (?,?,?,?,?)',
        [$name, $email, $phone, $subject, $message]
    );
    jsonResponse(['success' => true]);
} catch (Exception $e) {
    jsonResponse(['success' => false, 'error' => 'Erreur serveur'], 500);
}
