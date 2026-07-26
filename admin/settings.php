<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/Database.php';
require_once __DIR__ . '/../includes/Auth.php';
require_once __DIR__ . '/../includes/functions.php';

Auth::requireLogin();
$db = Database::getInstance();
$message = ''; $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!Auth::verifyCsrf($_POST['csrf_token'] ?? '')) { $error = 'CSRF invalide.'; }
    else {
        $section = $_POST['section'] ?? '';

        if ($section === 'general') {
            $keys = ['phone_1','phone_2','whatsapp','facebook','tiktok','linkedin','maps_boutique1','maps_boutique2'];
            foreach ($keys as $k) {
                $v = trim($_POST[$k] ?? '');
                $db->query('REPLACE INTO settings (`key`,`value`) VALUES (?,?)', [$k, $v]);
            }
            $db->query('INSERT INTO admin_logs (admin_id, action) VALUES (?,?)', [$_SESSION['admin_id'], 'Paramètres généraux mis à jour']);
            $message = 'Paramètres sauvegardés !';
        }

        if ($section === 'password') {
            $oldPwd  = $_POST['old_password']  ?? '';
            $newPwd  = $_POST['new_password']  ?? '';
            $confPwd = $_POST['conf_password'] ?? '';
            if ($newPwd !== $confPwd) {
                $error = 'Les mots de passe ne correspondent pas.';
            } else {
                $admin = $db->fetchOne('SELECT * FROM admins WHERE id=?', [$_SESSION['admin_id']]);
                if (!$admin || !password_verify($oldPwd, $admin['password_hash'])) {
                    $error = 'Mot de passe actuel incorrect.';
                } elseif (strlen($newPwd) < 8) {
                    $error = 'Le nouveau mot de passe doit faire au moins 8 caractères.';
                } else {
                    $hash = password_hash($newPwd, PASSWORD_BCRYPT, ['cost'=>12]);
                    $db->query('UPDATE admins SET password_hash=? WHERE id=?', [$hash, $_SESSION['admin_id']]);
                    $db->query('INSERT INTO admin_logs (admin_id, action) VALUES (?,?)', [$_SESSION['admin_id'], 'Mot de passe modifié']);
                    $message = 'Mot de passe mis à jour !';
                }
            }
        }
    }
}

// Charger paramètres
$settings = [];
$rows = $db->fetchAll('SELECT `key`, `value` FROM settings');
foreach ($rows as $r) { $settings[$r['key']] = $r['value']; }

// Logs admin
$logs = $db->fetchAll('SELECT l.*, a.username FROM admin_logs l LEFT JOIN admins a ON l.admin_id=a.id ORDER BY l.created_at DESC LIMIT 30');

$pageTitle  = 'Paramètres';
$activeMenu = 'settings';
require_once __DIR__ . '/layout.php';
$csrfToken = Auth::getCsrfToken();
?>

<?php if ($message): ?><div class="alert alert-success"><i class="bi bi-check-circle me-2"></i><?= sanitize($message) ?></div><?php endif; ?>
<?php if ($error):   ?><div class="alert alert-danger"><i class="bi bi-x-circle me-2"></i><?= sanitize($error) ?></div><?php endif; ?>

<div class="row g-4">
  <!-- Paramètres généraux -->
  <div class="col-lg-7">
    <div class="info-card mb-4">
      <h6 class="fw-bold mb-3"><i class="bi bi-sliders text-green me-2"></i>Paramètres généraux</h6>
      <form method="POST">
        <input type="hidden" name="csrf_token" value="<?= sanitize($csrfToken) ?>">
        <input type="hidden" name="section" value="general">
        <div class="row g-3">
          <div class="col-sm-6"><label class="form-label">Téléphone 1</label>
            <input type="text" name="phone_1" class="form-control" value="<?= sanitize($settings['phone_1']??PHONE_1) ?>"></div>
          <div class="col-sm-6"><label class="form-label">Téléphone 2</label>
            <input type="text" name="phone_2" class="form-control" value="<?= sanitize($settings['phone_2']??PHONE_2) ?>"></div>
          <div class="col-12"><label class="form-label">Numéro WhatsApp (sans +)</label>
            <input type="text" name="whatsapp" class="form-control" value="<?= sanitize($settings['whatsapp']??WHATSAPP_NUMBER) ?>"></div>
          <div class="col-12"><label class="form-label">Facebook</label>
            <input type="url" name="facebook" class="form-control" value="<?= sanitize($settings['facebook']??FACEBOOK_URL) ?>"></div>
          <div class="col-sm-6"><label class="form-label">TikTok</label>
            <input type="url" name="tiktok" class="form-control" value="<?= sanitize($settings['tiktok']??TIKTOK_URL) ?>"></div>
          <div class="col-sm-6"><label class="form-label">LinkedIn</label>
            <input type="url" name="linkedin" class="form-control" value="<?= sanitize($settings['linkedin']??LINKEDIN_URL) ?>"></div>
          <div class="col-12"><label class="form-label">Lien Maps Boutique 1</label>
            <textarea name="maps_boutique1" class="form-control" rows="2"><?= sanitize($settings['maps_boutique1']??'') ?></textarea></div>
          <div class="col-12"><label class="form-label">Lien Maps Boutique 2</label>
            <textarea name="maps_boutique2" class="form-control" rows="2"><?= sanitize($settings['maps_boutique2']??'') ?></textarea></div>
          <div class="col-12">
            <button type="submit" class="btn-bio"><i class="bi bi-save"></i> Sauvegarder</button>
          </div>
        </div>
      </form>
    </div>

    <!-- Changer mot de passe -->
    <div class="info-card">
      <h6 class="fw-bold mb-3"><i class="bi bi-lock text-green me-2"></i>Changer le mot de passe</h6>
      <form method="POST">
        <input type="hidden" name="csrf_token" value="<?= sanitize($csrfToken) ?>">
        <input type="hidden" name="section" value="password">
        <div class="mb-3"><label class="form-label">Mot de passe actuel</label>
          <input type="password" name="old_password" class="form-control" required></div>
        <div class="mb-3"><label class="form-label">Nouveau mot de passe</label>
          <input type="password" name="new_password" class="form-control" required minlength="8"></div>
        <div class="mb-3"><label class="form-label">Confirmer le nouveau mot de passe</label>
          <input type="password" name="conf_password" class="form-control" required minlength="8"></div>
        <button type="submit" class="btn-bio"><i class="bi bi-shield-check"></i> Changer le mot de passe</button>
      </form>
    </div>
  </div>

  <!-- Journal des actions -->
  <div class="col-lg-5">
    <div class="info-card">
      <h6 class="fw-bold mb-3"><i class="bi bi-journal-text text-green me-2"></i>Journal des actions admin</h6>
      <div style="max-height:500px;overflow-y:auto">
        <?php foreach ($logs as $log): ?>
        <div class="d-flex gap-2 mb-2 pb-2 border-bottom">
          <div style="flex-shrink:0"><i class="bi bi-person-circle text-muted"></i></div>
          <div>
            <div style="font-size:.85rem"><?= sanitize($log['action']) ?></div>
            <small class="text-muted"><?= sanitize($log['username']??'Admin') ?> — <?= date('d/m/Y H:i', strtotime($log['created_at'])) ?></small>
          </div>
        </div>
        <?php endforeach; ?>
        <?php if (empty($logs)): ?><p class="text-muted text-center">Aucune action enregistrée</p><?php endif; ?>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/layout_end.php'; ?>
