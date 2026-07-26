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
    if ($action === 'toggle') {
        $vis = intval($_POST['is_visible']);
        $db->query('UPDATE reviews SET is_visible=? WHERE id=?', [$vis, $id]);
        jsonResponse(['success'=>true]);
    }
    if ($action === 'delete') {
        $db->query('DELETE FROM reviews WHERE id=?', [$id]);
        jsonResponse(['success'=>true]);
    }
}

$reviews = $db->fetchAll(
    'SELECT r.*, p.name_fr AS product_name FROM reviews r LEFT JOIN products p ON r.product_id=p.id ORDER BY r.created_at DESC'
);

$pageTitle  = 'Avis clients';
$activeMenu = 'reviews';
require_once __DIR__ . '/layout.php';
$csrfToken = Auth::getCsrfToken();
?>

<div class="info-card">
  <div class="table-responsive">
    <table class="table table-hover align-middle" style="font-size:.88rem">
      <thead><tr><th>Auteur</th><th>Note</th><th>Commentaire</th><th>Produit</th><th>Date</th><th>Visible</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach ($reviews as $r): ?>
        <tr id="rev-<?= $r['id'] ?>">
          <td><strong><?= sanitize($r['author']) ?></strong></td>
          <td>
            <?php for ($s=1;$s<=5;$s++): ?><i class="bi bi-star<?= $s<=$r['rating']?'-fill':'' ?>" style="color:var(--gold)"></i><?php endfor; ?>
          </td>
          <td style="max-width:250px"><?= sanitize(mb_strimwidth($r['comment']??'',0,100,'…')) ?></td>
          <td><small><?= sanitize($r['product_name']??'—') ?></small></td>
          <td><?= date('d/m/Y', strtotime($r['created_at'])) ?></td>
          <td>
            <div class="form-check form-switch">
              <input type="checkbox" class="form-check-input vis-toggle" data-id="<?= $r['id'] ?>" data-csrf="<?= sanitize($csrfToken) ?>" <?= $r['is_visible']?'checked':'' ?>>
            </div>
          </td>
          <td>
            <button class="btn btn-sm btn-outline-danger del-btn" data-id="<?= $r['id'] ?>" data-csrf="<?= sanitize($csrfToken) ?>">
              <i class="bi bi-trash"></i>
            </button>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($reviews)): ?><tr><td colspan="7" class="text-center text-muted py-4">Aucun avis</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<script>
document.querySelectorAll('.vis-toggle').forEach(cb => {
  cb.addEventListener('change', async function() {
    const fd = new FormData();
    fd.append('action','toggle'); fd.append('id',this.dataset.id);
    fd.append('is_visible', this.checked?1:0); fd.append('csrf_token',this.dataset.csrf);
    await fetch('/admin/reviews.php', {method:'POST', body:fd});
  });
});
document.querySelectorAll('.del-btn').forEach(btn => {
  btn.addEventListener('click', async function() {
    if (!confirm('Supprimer cet avis ?')) return;
    const fd = new FormData();
    fd.append('action','delete'); fd.append('id',this.dataset.id); fd.append('csrf_token',this.dataset.csrf);
    const r = await fetch('/admin/reviews.php', {method:'POST', body:fd});
    const d = await r.json();
    if (d.success) document.getElementById('rev-'+this.dataset.id).remove();
  });
});
</script>
<?php require_once __DIR__ . '/layout_end.php'; ?>
