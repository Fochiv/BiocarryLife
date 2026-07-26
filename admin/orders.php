<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/Database.php';
require_once __DIR__ . '/../includes/Auth.php';
require_once __DIR__ . '/../includes/functions.php';

Auth::requireLogin();
$db = Database::getInstance();

// Changement statut via AJAX
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajax'])) {
    if (!Auth::verifyCsrf($_POST['csrf_token'] ?? '')) { jsonResponse(['error'=>'CSRF'], 403); }
    $id     = intval($_POST['order_id']);
    $status = $_POST['status'] ?? '';
    if (!in_array($status, ['nouvelle','livree','annulee'])) { jsonResponse(['error'=>'Invalid'], 400); }
    $db->query('UPDATE orders SET status=? WHERE id=?', [$status, $id]);
    // Log
    $db->query('INSERT INTO admin_logs (admin_id, action) VALUES (?,?)',
        [$_SESSION['admin_id'], "Commande #$id → statut: $status"]);
    jsonResponse(['success'=>true]);
}

// Filtres
$search     = trim($_GET['q'] ?? '');
$statusFilter = $_GET['status'] ?? '';
$dateFrom   = $_GET['from'] ?? '';
$dateTo     = $_GET['to'] ?? '';

$where  = ['1=1'];
$params = [];
if ($search) {
    $where[]  = '(reference LIKE ? OR client_name LIKE ? OR client_phone LIKE ?)';
    $params[] = "%$search%"; $params[] = "%$search%"; $params[] = "%$search%";
}
if (in_array($statusFilter, ['nouvelle','livree','annulee'])) {
    $where[] = 'status = ?'; $params[] = $statusFilter;
}
if ($dateFrom) { $where[] = 'DATE(created_at) >= ?'; $params[] = $dateFrom; }
if ($dateTo)   { $where[] = 'DATE(created_at) <= ?'; $params[] = $dateTo; }

$orders = $db->fetchAll(
    'SELECT * FROM orders WHERE ' . implode(' AND ', $where) . ' ORDER BY created_at DESC',
    $params
);

$pageTitle  = 'Gestion des commandes';
$activeMenu = 'orders';
require_once __DIR__ . '/layout.php';
$csrfToken = Auth::getCsrfToken();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
  <div></div>
  <div class="d-flex gap-2">
    <a href="/admin/orders.php?export=csv&q=<?= urlencode($search) ?>&status=<?= urlencode($statusFilter) ?>" class="btn btn-outline-success btn-sm">
      <i class="bi bi-file-earmark-spreadsheet me-1"></i>Export CSV
    </a>
  </div>
</div>

<!-- Filtres -->
<div class="info-card mb-4">
  <form method="GET" class="row g-3">
    <div class="col-md-4">
      <input type="text" name="q" class="form-control" placeholder="Réf, nom, téléphone..." value="<?= sanitize($search) ?>">
    </div>
    <div class="col-md-2">
      <select name="status" class="form-select">
        <option value="">Tous statuts</option>
        <option value="nouvelle"  <?= $statusFilter==='nouvelle'  ? 'selected':'' ?>>Nouvelle</option>
        <option value="livree"    <?= $statusFilter==='livree'    ? 'selected':'' ?>>Livrée</option>
        <option value="annulee"   <?= $statusFilter==='annulee'   ? 'selected':'' ?>>Annulée</option>
      </select>
    </div>
    <div class="col-md-2">
      <input type="date" name="from" class="form-control" value="<?= sanitize($dateFrom) ?>" placeholder="Du">
    </div>
    <div class="col-md-2">
      <input type="date" name="to" class="form-control" value="<?= sanitize($dateTo) ?>" placeholder="Au">
    </div>
    <div class="col-md-2 d-flex gap-2">
      <button type="submit" class="btn-bio flex-fill justify-content-center" style="padding:.45rem;font-size:.88rem"><i class="bi bi-search"></i></button>
      <a href="/admin/orders.php" class="btn btn-outline-secondary flex-fill" style="border-radius:8px;padding:.45rem;font-size:.88rem"><i class="bi bi-x-lg"></i></a>
    </div>
  </form>
</div>

<!-- Tableau -->
<div class="info-card">
  <div class="table-responsive">
    <table class="table table-hover align-middle" style="font-size:.88rem">
      <thead>
        <tr>
          <th>Réf</th><th>Client</th><th>Tél</th><th>Ville</th><th>Total</th><th>Statut</th><th>Date</th><th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($orders as $o): ?>
        <tr id="row-<?= $o['id'] ?>">
          <td><strong><?= sanitize($o['reference']) ?></strong></td>
          <td><?= sanitize($o['client_name'] ?: '—') ?></td>
          <td><?php if($o['client_phone']): ?>
            <a href="tel:<?= sanitize($o['client_phone']) ?>"><?= sanitize($o['client_phone']) ?></a>
          <?php else: ?>—<?php endif; ?></td>
          <td><?= sanitize($o['client_city'] ?: '—') ?></td>
          <td class="fw-bold"><?= formatPrice($o['total']) ?></td>
          <td>
            <select class="form-select form-select-sm status-select" style="width:120px"
                    data-id="<?= $o['id'] ?>" data-csrf="<?= sanitize($csrfToken) ?>">
              <option value="nouvelle" <?= $o['status']==='nouvelle' ? 'selected':'' ?>>Nouvelle</option>
              <option value="livree"   <?= $o['status']==='livree'   ? 'selected':'' ?>>Livrée</option>
              <option value="annulee"  <?= $o['status']==='annulee'  ? 'selected':'' ?>>Annulée</option>
            </select>
          </td>
          <td><?= date('d/m/Y H:i', strtotime($o['created_at'])) ?></td>
          <td>
            <a href="https://wa.me/<?= preg_replace('/\D/','',$o['client_phone'] ?? '') ?>" target="_blank"
               class="btn btn-sm btn-outline-success" <?= !$o['client_phone'] ? 'style="display:none"' : '' ?> title="WhatsApp">
              <i class="bi bi-whatsapp"></i>
            </a>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($orders)): ?>
        <tr><td colspan="8" class="text-center text-muted py-4">Aucune commande</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<script>
document.querySelectorAll('.status-select').forEach(sel => {
  sel.addEventListener('change', async function() {
    const id = this.dataset.id;
    const status = this.value;
    const csrf = this.dataset.csrf;
    const fd = new FormData();
    fd.append('ajax','1'); fd.append('order_id',id);
    fd.append('status',status); fd.append('csrf_token',csrf);
    const r = await fetch('/admin/orders.php', {method:'POST', body:fd});
    const d = await r.json();
    if (!d.success) alert('Erreur lors du changement de statut');
  });
});
</script>

<?php require_once __DIR__ . '/layout_end.php'; ?>
