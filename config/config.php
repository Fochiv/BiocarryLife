<?php
/**
 * Configuration générale BiocarryLife
 */

define('SITE_NAME', 'BiocarryLife');
define('SITE_SLOGAN', 'Tout est bio chez nous');
define('SITE_URL', (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost'));

define('PHONE_1', '+237 690 316 041');
define('PHONE_2', '+237 674 493 242');
define('WHATSAPP_NUMBER', '237690316041');
define('WHATSAPP_LINK', 'https://wa.me/237690316041');

define('HOURS_OPEN', '06:00');
define('HOURS_CLOSE', '23:00');

define('FACEBOOK_URL', 'https://www.facebook.com/profile.php?id=61589369042513');
define('TIKTOK_URL', 'https://www.tiktok.com/@biocarrylife');
define('LINKEDIN_URL', 'https://www.linkedin.com/in/jean-aim%C3%A9-wokhui-03a1b2235/');

define('UPLOAD_DIR', __DIR__ . '/../uploads/products/');
define('UPLOAD_URL', '/uploads/products/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5 MB
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/webp', 'image/gif']);

define('SESSION_TIMEOUT', 600); // 10 minutes
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOGIN_LOCKOUT_TIME', 900); // 15 minutes

define('ADMIN_LOGIN', 'Biocarrylife');

// Timezone
date_default_timezone_set('Africa/Douala');

// Error reporting (désactivé en production)
error_reporting(0);
ini_set('display_errors', 0);
