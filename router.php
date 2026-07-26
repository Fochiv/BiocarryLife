<?php
/**
 * Routeur PHP built-in server — BiocarryLife
 */

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Fichiers statiques (images, CSS, JS, fonts)
$staticExts = ['css','js','jpg','jpeg','png','gif','webp','ico','svg','woff','woff2','ttf','eot','map','json'];
$ext = strtolower(pathinfo($uri, PATHINFO_EXTENSION));

if (in_array($ext, $staticExts) && file_exists(__DIR__ . $uri)) {
    return false; // Servir le fichier directement
}

// Routes principales
$routes = [
    '/'              => 'index.php',
    '/index.php'     => 'index.php',
    '/products.php'  => 'products.php',
    '/about.php'     => 'about.php',
    '/contact.php'   => 'contact.php',
    '/stores.php'    => 'stores.php',
    '/restauration.php' => 'restauration.php',
    '/faq.php'       => 'faq.php',
    '/legal.php'     => 'legal.php',
];

// API
if (str_starts_with($uri, '/api/')) {
    $file = __DIR__ . $uri;
    if (file_exists($file)) { require $file; exit; }
}

// Admin
if (str_starts_with($uri, '/admin/')) {
    $file = __DIR__ . $uri;
    if (is_dir($file)) $file .= '/index.php';
    if (file_exists($file)) { require $file; exit; }
    require __DIR__ . '/admin/index.php'; exit;
}

// Route standard
if (isset($routes[$uri])) {
    require __DIR__ . '/' . $routes[$uri];
    exit;
}

// Fichier PHP direct
$phpFile = __DIR__ . $uri;
if (file_exists($phpFile) && str_ends_with($phpFile, '.php')) {
    require $phpFile; exit;
}

// 404
http_response_code(404);
require __DIR__ . '/index.php';
