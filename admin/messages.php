<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/Database.php';
require_once __DIR__ . '/../includes/Auth.php';
require_once __DIR__ . '/../includes/functions.php';

Auth::requireLogin();
$db = Database::getInstance();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!Auth::verifyCsrf($_POST['csrf_token'] ?? '')) { jsonResponse(['error'=>'CSRF'],403); }
    $action = $_POST['action'] ?? '';
    $id     = intval($_POST['id'] ?? 0);
    if ($action === 'read') { $db->query('UPDATE contacts SET is_read=1 WHERE id=?',[$id]); jsonResponse(['success'=>true]); }
    if ($action === 'delete') { $db->query('DELETE FROM contacts WHERE id=?',[$id]); jsonResponse(['success'=>true]); }
}

// Marquer tous comme lus
if (isset($_GET['read_all'])) {
    $db->query('UPDATE contacts SET is_read=1');
    header('Location: /admin/messages.php'); exit;
}

$messages = $db->fetchAll('SELECT * FROM contacts ORDER BY created_at DESC');

$pageTitle  = 'Messages de contact';
$activeMenu = 'messages';
require_once __DIR__ . '/layout.php';
$csrfToken = Auth::getCsrfToken();
?>

<div class="d-flex justify-content-end mb-3">
  <a href="/admin/messages.php?read_all=1" class="btn btn-outline-secondary btn-sm">
    <i class="bi bi-check-all me-1"></i>Tout marquer comme lu
  </a>
</div>

<div class="info-card">
  <div class="table-responsive">
    <table class="table table-hover align-middle" style="font-size:.88rem">
      <thead><tr><th>Nom</th><th>Email / Tél</th><th>Sujet</th><th>Message</th><th>Date</th><th>Lu</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach ($messages as $m): ?>
        <tr id="msg-<?= $m['id'] ?>" class="<?= !$m['is_read']?'table-warning':'' ?>">
          <td><strong><?= sanitize($m['name']) ?></strong></td>
          <td>
            <?php if($m['email']): ?><a href="mailto:<?= sanitize($m['email']) ?>"><?= sanitize($m['email']) ?></a><?php endif; ?>
            <?php if($m['phone']): ?><br><a href="tel:<?= sanitize($m['phone']) ?>"><?= sanitize($m['phone']) ?></a><?php endif; ?>
          </td>
          <td><?= sanitize($m['subject']??'—') ?></td>
          <td style="max-width:250px"><?= sanitize(mb_strimwidth($m['message'],0,80,'…')) ?></td>
          <td><?= date('d/m/Y H:i', strtotime($m['created_at'])) ?></td>
          <td>
            <?php if (!$m['is_read']): ?>
            <span class="badge bg-danger">Non lu</span>
            <?php else: ?>
            <span class="badge bg-secondary">Lu</span>
            <?php endif; ?>
          </td>
          <td class="d-flex gap-1">
            <?php if (!$m['is_read']): ?>
            <button class="btn btn-sm btn-outline-success read-btn" data-id="<?= $m['id'] ?>" data-csrf="<?= sanitize($csrfToken) ?>" title="Marquer lu">
              <i class="bi bi-check"></i>
            </button>
            <?php endif; ?>
            <?php if($m['email']): ?>
            <a href="mailto:<?= sanitize($m['email']) ?>" class="btn btn-sm btn-outline-primary" title="Répondre"><i class="bi bi-reply"></i></a>
            <?php endif; ?>
            <?php if($m['phone']): ?>
            <a href="https://wa.me/<?= preg_replace('/\D/','',$m['phone']) ?>" target="_blank" class="btn btn-sm btn-outline-success" title="WhatsApp"><i class="bi bi-whatsapp"></i></a>
            <?php endif; ?>
            <button class="btn btn-sm btn-outline-danger del-msg-btn" data-id="<?= $m['id'] ?>" data-csrf="<?= sanitize($csrfToken) ?>" title="Supprimer">
              <i class="bi bi-trash"></i>
            </button>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($messages)): ?><tr><td colspan="7" class="text-center text-muted py-4">Aucun message</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<script>
document.querySelectorAll('.read-btn').forEach(btn => {
  btn.addEventListener('click', async function() {
    const fd = new FormData();
    fd.append('action','read'); fd.append('id',this.dataset.id); fd.append('csrf_token',this.dataset.csrf);
    await fetch('/admin/messages.php',{method:'POST',body:fd});
    const row = document.getElementById('msg-'+this.dataset.id);
    row.classList.remove('table-warning');
    this.closest('td').querySelector('span')?.remove();
    this.remove();
  });
});
document.querySelectorAll('.del-msg-btn').forEach(btn => {
  btn.addEventListener('click', async function() {
    if (!confirm('Supprimer ce message ?')) return;
    const fd = new FormData();
    fd.append('action','delete'); fd.append('id',this.dataset.id); fd.append('csrf_token',this.dataset.csrf);
    const r = await fetch('/admin/messages.php',{method:'POST',body:fd});
    const d = await r.json();
    if (d.success) document.getElementById('msg-'+this.dataset.id).remove();
  });
});
</script>
<?php require_once __DIR__ . '/layout_end.php'; ?>
