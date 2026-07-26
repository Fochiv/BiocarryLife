<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../includes/Database.php';
require_once __DIR__ . '/../../includes/Auth.php';
require_once __DIR__ . '/../../includes/functions.php';

Auth::startSession();
if (!Auth::isLoggedIn()) { jsonResponse(['count' => 0]); }

$db    = Database::getInstance();
$count = $db->count("SELECT COUNT(*) FROM orders WHERE status='nouvelle'");
jsonResponse(['count' => $count]);
