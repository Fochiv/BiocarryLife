<?php
/**
 * Page de connexion Admin — BiocarryLife
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/Database.php';
require_once __DIR__ . '/../includes/Auth.php';
require_once __DIR__ . '/../includes/functions.php';

Auth::startSession();

// Déjà connecté → dashboard
if (Auth::isLoggedIn()) {
    header('Location: /admin/');
    exit;
}

$error = '';
$csrfToken = Auth::getCsrfToken();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!Auth::verifyCsrf($_POST['csrf_token'] ?? '')) {
        $error = 'Session expirée. Veuillez réessayer.';
    } else {
        $auth   = new Auth();
        $result = $auth->login(
            trim($_POST['username'] ?? ''),
            $_POST['password'] ?? '',
            getClientIp()
        );
        if ($result['success']) {
            header('Location: /admin/');
            exit;
        }
        $error = $result['error'];
    }
}
?>
<!DOCTYPE html>
<html lang="fr" data-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Administration — BiocarryLife</title>
  <link rel="icon" type="image/jpeg" href="/logo.jpg">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="/assets/css/style.css">
  <style>
    body { min-height:100vh; display:flex; align-items:center; justify-content:center;
           background:linear-gradient(135deg,#1a4d1a 0%,#2d7a2d 100%); }
    .login-card { width:100%; max-width:420px; background:#fff; border-radius:16px;
                  padding:2.5rem; box-shadow:0 20px 60px rgba(0,0,0,.3); }
    [data-theme="dark"] .login-card { background:#1e2d1e; }
  </style>
</head>
<body>
<div class="login-card">
  <div class="text-center mb-4">
    <img src="/logo.jpg" alt="BiocarryLife" style="height:64px;border-radius:10px;margin-bottom:1rem">
    <h4 style="font-weight:800;color:var(--text-dark)">Espace Administration</h4>
    <p style="color:var(--text-muted);font-size:.9rem">BiocarryLife — Panneau de gestion</p>
  </div>

  <?php if ($error): ?>
  <div class="alert alert-danger">
    <i class="bi bi-exclamation-triangle me-2"></i><?= sanitize($error) ?>
  </div>
  <?php endif; ?>

  <form method="POST" action="/admin/login.php">
    <input type="hidden" name="csrf_token" value="<?= sanitize($csrfToken) ?>">
    <div class="mb-3">
      <label class="form-label fw-600" style="font-weight:600">Identifiant</label>
      <div class="input-group">
        <span class="input-group-text"><i class="bi bi-person-fill text-green"></i></span>
        <input type="text" name="username" class="form-control" placeholder="Votre identifiant"
               value="<?= sanitize($_POST['username'] ?? '') ?>" required autofocus>
      </div>
    </div>
    <div class="mb-4">
      <label class="form-label fw-600" style="font-weight:600">Mot de passe</label>
      <div class="input-group">
        <span class="input-group-text"><i class="bi bi-lock-fill text-green"></i></span>
        <input type="password" name="password" id="pwd" class="form-control" placeholder="Votre mot de passe" required>
        <button class="btn btn-outline-secondary" type="button" onclick="togglePwd()">
          <i class="bi bi-eye" id="eye-icon"></i>
        </button>
      </div>
    </div>
    <button type="submit" class="btn-bio w-100 justify-content-center" style="font-size:1rem">
      <i class="bi bi-box-arrow-in-right"></i> Se connecter
    </button>
  </form>

  <div class="text-center mt-4">
    <a href="/" style="color:var(--text-muted);font-size:.85rem">
      <i class="bi bi-arrow-left me-1"></i>Retour au site
    </a>
  </div>
</div>

<script>
function togglePwd() {
  const f = document.getElementById('pwd');
  const i = document.getElementById('eye-icon');
  if (f.type === 'password') { f.type = 'text'; i.className = 'bi bi-eye-slash'; }
  else { f.type = 'password'; i.className = 'bi bi-eye'; }
}
// Appliquer thème
(function(){ var t=localStorage.getItem('biocarry_theme')||'light'; document.documentElement.setAttribute('data-theme',t); })();
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
