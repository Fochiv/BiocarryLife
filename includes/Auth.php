<?php
/**
 * Gestion de l'authentification admin
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/Database.php';

class Auth {
    private Database $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    /** Démarre la session si nécessaire */
    public static function startSession(): void {
        if (session_status() === PHP_SESSION_NONE) {
            session_name('biocarry_admin');
            session_set_cookie_params([
                'lifetime' => 0,
                'path'     => '/',
                'httponly' => true,
                'samesite' => 'Strict',
            ]);
            session_start();
        }
    }

    /** Vérifie si l'admin est connecté */
    public static function isLoggedIn(): bool {
        self::startSession();
        if (empty($_SESSION['admin_id'])) return false;
        // Timeout inactivité
        if (!empty($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > SESSION_TIMEOUT) {
            self::logout();
            return false;
        }
        $_SESSION['last_activity'] = time();
        return true;
    }

    /** Redirige vers login si non connecté */
    public static function requireLogin(): void {
        if (!self::isLoggedIn()) {
            header('Location: /admin/login.php');
            exit;
        }
    }

    /** Tentative de connexion */
    public function login(string $username, string $password, string $ip): array {
        // Vérifier les tentatives
        if ($this->isLockedOut($ip)) {
            return ['success' => false, 'error' => 'Trop de tentatives. Réessayez dans 15 minutes.'];
        }

        $admin = $this->db->fetchOne(
            'SELECT * FROM admins WHERE username = ?',
            [$username]
        );

        if (!$admin || !password_verify($password, $admin['password_hash'])) {
            $this->recordAttempt($ip);
            return ['success' => false, 'error' => 'Identifiants incorrects.'];
        }

        self::startSession();
        session_regenerate_id(true);
        $_SESSION['admin_id']       = $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
        $_SESSION['last_activity']  = time();
        // Token CSRF
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

        return ['success' => true];
    }

    /** Déconnexion */
    public static function logout(): void {
        self::startSession();
        $_SESSION = [];
        session_destroy();
    }

    /** Génère / retourne le token CSRF */
    public static function getCsrfToken(): string {
        self::startSession();
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    /** Vérifie le token CSRF */
    public static function verifyCsrf(string $token): bool {
        self::startSession();
        return !empty($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
    }

    private function isLockedOut(string $ip): bool {
        $count = $this->db->count(
            'SELECT COUNT(*) FROM login_attempts WHERE ip = ? AND attempted_at > DATE_SUB(NOW(), INTERVAL ? SECOND)',
            [$ip, LOGIN_LOCKOUT_TIME]
        );
        return $count >= MAX_LOGIN_ATTEMPTS;
    }

    private function recordAttempt(string $ip): void {
        $this->db->query('INSERT INTO login_attempts (ip) VALUES (?)', [$ip]);
    }
}
