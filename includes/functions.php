<?php
/**
 * Fonctions utilitaires BiocarryLife
 */

require_once __DIR__ . '/../config/config.php';

/** Nettoie une chaîne */
function sanitize(string $str): string {
    return htmlspecialchars(trim($str), ENT_QUOTES, 'UTF-8');
}

/** Retourne l'IP du visiteur */
function getClientIp(): string {
    foreach (['HTTP_X_FORWARDED_FOR','HTTP_CLIENT_IP','REMOTE_ADDR'] as $key) {
        if (!empty($_SERVER[$key])) {
            $ip = explode(',', $_SERVER[$key])[0];
            return trim($ip);
        }
    }
    return '0.0.0.0';
}

/** Formate un prix en FCFA */
function formatPrice(float $price): string {
    return number_format($price, 0, ',', ' ') . ' FCFA';
}

/** Génère une référence de commande unique */
function generateOrderRef(): string {
    return 'BCL-' . strtoupper(substr(uniqid(), -6)) . '-' . date('Ymd');
}

/** Vérifie si le magasin est ouvert */
function isOpen(): bool {
    $now   = (int) date('H') * 60 + (int) date('i');
    $open  = 6 * 60;   // 06:00
    $close = 23 * 60;  // 23:00
    return $now >= $open && $now < $close;
}

/** Retourne un slug à partir d'une chaîne */
function slugify(string $str): string {
    $str = mb_strtolower($str, 'UTF-8');
    $str = preg_replace('/[àáâãäå]/u', 'a', $str);
    $str = preg_replace('/[èéêë]/u', 'e', $str);
    $str = preg_replace('/[ìíîï]/u', 'i', $str);
    $str = preg_replace('/[òóôõö]/u', 'o', $str);
    $str = preg_replace('/[ùúûü]/u', 'u', $str);
    $str = preg_replace('/[ç]/u', 'c', $str);
    $str = preg_replace('/[^a-z0-9]+/', '-', $str);
    return trim($str, '-');
}

/** Enregistre une vue de page */
function trackPageView(string $page): void {
    try {
        $db = Database::getInstance();
        $db->query('INSERT INTO page_views (page, ip) VALUES (?, ?)', [$page, getClientIp()]);
    } catch (Exception $e) {}
}

/** Charge un paramètre depuis la base */
function getSetting(string $key, string $default = ''): string {
    try {
        $db  = Database::getInstance();
        $row = $db->fetchOne('SELECT `value` FROM settings WHERE `key` = ?', [$key]);
        return $row ? $row['value'] : $default;
    } catch (Exception $e) {
        return $default;
    }
}

/** Valide une image uploadée */
function validateUploadedImage(array $file): array {
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'msg' => 'Erreur lors de l\'upload.'];
    }
    if ($file['size'] > MAX_FILE_SIZE) {
        return ['ok' => false, 'msg' => 'Fichier trop volumineux (max 5 Mo).'];
    }
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime  = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    if (!in_array($mime, ALLOWED_IMAGE_TYPES, true)) {
        return ['ok' => false, 'msg' => 'Type de fichier non autorisé.'];
    }
    return ['ok' => true, 'mime' => $mime];
}

/** Sauvegarde une image uploadée */
function saveUploadedImage(array $file, string $prefix = 'prod'): string {
    $ext      = match($file['type']) { 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif', default => 'jpg' };
    $filename = $prefix . '_' . uniqid() . '.' . $ext;
    $dest     = UPLOAD_DIR . $filename;
    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        throw new RuntimeException('Impossible de sauvegarder l\'image.');
    }
    return $filename;
}

/** URL d'une image produit */
function productImageUrl(string $filename): string {
    if (empty($filename)) return '/assets/img/no-image.png';
    // Image dans images/ ou uploads/
    if (file_exists(__DIR__ . '/../images/' . $filename)) return '/images/' . rawurlencode($filename);
    if (file_exists(UPLOAD_DIR . $filename)) return UPLOAD_URL . rawurlencode($filename);
    return '/assets/img/no-image.png';
}

/** Retourne la lang courante */
function getCurrentLang(): string {
    return $_COOKIE['lang'] ?? 'fr';
}

/** Retourne le nom localisé d'un produit/catégorie */
function loc(array $row, string $field): string {
    $lang = getCurrentLang();
    $key  = $field . '_' . $lang;
    return $row[$key] ?? $row[$field . '_fr'] ?? '';
}

/** Envoie une réponse JSON et termine */
function jsonResponse(array $data, int $status = 200): never {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}
