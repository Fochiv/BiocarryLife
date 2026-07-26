<?php
/**
 * API — Produits (lecture publique)
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/Database.php';
require_once __DIR__ . '/../includes/functions.php';

$db   = Database::getInstance();
$lang = $_GET['lang'] ?? 'fr';
$lang = in_array($lang, ['fr','en']) ? $lang : 'fr';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $q       = trim($_GET['q'] ?? '');
    $cat     = trim($_GET['cat'] ?? '');
    $sort    = $_GET['sort'] ?? 'default';
    $popular = isset($_GET['popular']) ? 1 : null;

    $where  = ['p.is_available = 1'];
    $params = [];

    if ($q !== '') {
        $where[]  = "(p.name_fr LIKE ? OR p.name_en LIKE ? OR p.description_fr LIKE ?)";
        $params[] = "%$q%"; $params[] = "%$q%"; $params[] = "%$q%";
    }
    if ($cat !== '') {
        $where[]  = "c.slug = ?";
        $params[] = $cat;
    }
    if ($popular !== null) {
        $where[] = "p.is_popular = 1";
    }

    $orderBy = match($sort) {
        'price_asc'  => 'p.price ASC',
        'price_desc' => 'p.price DESC',
        'popular'    => 'p.views DESC',
        default      => 'p.is_popular DESC, p.sort_order ASC, p.id ASC',
    };

    $sql = "SELECT p.*, c.name_fr AS cat_fr, c.name_en AS cat_en, c.slug AS cat_slug
            FROM products p
            LEFT JOIN categories c ON p.category_id = c.id
            WHERE " . implode(' AND ', $where) . "
            ORDER BY $orderBy";

    $products = $db->fetchAll($sql, $params);

    // Ajouter URL image
    foreach ($products as &$p) {
        $p['image_url']  = productImageUrl($p['image'] ?? '');
        $p['cat_name']   = $lang === 'en' ? ($p['cat_en'] ?? $p['cat_fr']) : ($p['cat_fr'] ?? '');
        $p['name']       = $lang === 'en' ? ($p['name_en'] ?? $p['name_fr']) : $p['name_fr'];
        $p['description']= $lang === 'en' ? ($p['description_en'] ?? $p['description_fr']) : $p['description_fr'];
    }

    jsonResponse(['success' => true, 'products' => $products]);
}

jsonResponse(['success' => false, 'error' => 'Method not allowed'], 405);
