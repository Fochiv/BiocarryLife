<?php
/**
 * Tableau de bord Admin — BiocarryLife
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/Database.php';
require_once __DIR__ . '/../includes/Auth.php';
require_once __DIR__ . '/../includes/functions.php';

Auth::requireLogin();
$db = Database::getInstance();

// Statistiques
$stats = [
    'products'   => $db->count('SELECT COUNT(*) FROM products'),
    'orders'     => $db->count('SELECT COUNT(*) FROM orders'),
    'new_orders' => $db->count("SELECT COUNT(*) FROM orders WHERE status='nouvelle'"),
    'reviews'    => $db->count('SELECT COUNT(*) FROM reviews'),
    'messages'   => $db->count('SELECT COUNT(*) FROM contacts'),
    'unread_msg' => $db->count('SELECT COUNT(*) FROM contacts WHERE is_read=0'),
    'visitors'   => $db->count('SELECT COUNT(*) FROM page_views'),
    'popular'    => $db->count('SELECT COUNT(*) FROM products WHERE is_popular=1'),
];

// Dernières commandes
$recentOrders = $db->fetchAll(
    "SELECT * FROM orders ORDER BY created_at DESC LIMIT 8"
);

// Commandes par statut pour le graphique
$ordersByStatus = $db->fetchAll(
    "SELECT status, COUNT(*) as cnt FROM orders GROUP BY status"
);

// Évolution commandes 7 derniers jours
$ordersByDay = $db->fetchAll(
    "SELECT DATE(created_at) as day, COUNT(*) as cnt FROM orders
     WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
     GROUP BY DATE(created_at) ORDER BY day ASC"
);

require_once __DIR__ . '/layout.php';
?>

<div class="row g-4 mb-4">
  <!-- Stat cards -->
  <?php
  $cards = [
    ['bi-box-seam','bg-success','Produits',$stats['products'],'dont '.$stats['popular'].' populaires'],
    ['bi-bag-check','bg-primary','Commandes',$stats['orders'],$stats['new_orders'].' nouvelles'],
    ['bi-chat-dots','bg-warning','Avis',$stats['reviews'],'à modérer'],
    ['bi-envelope','bg-danger','Messages',$stats['messages'],$stats['unread_msg'].' non lus'],
    ['bi-eye','bg-info','Visites',$stats['visitors'],'total'],
  ];
  foreach ($cards as [$icon,$bg,$label,$val,$sub]):
  ?>
  <div class="col-sm-6 col-xl-4" data-aos="fade-up">
    <div class="stat-card">
      <div class="stat-icon <?= $bg ?> text-white">
        <i class="bi <?= $icon ?>"></i>
      </div>
      <div>
        <div style="font-size:1.8rem;font-weight:800;color:var(--text-dark)"><?= number_format($val) ?></div>
        <div style="font-weight:600;color:var(--text-dark)"><?= $label ?></div>
        <small class="text-muted"><?= $sub ?></small>
      </div>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<!-- Graphiques -->
<div class="row g-4 mb-4">
  <div class="col-lg-8">
    <div class="info-card">
      <h6 class="mb-3 fw-bold"><i class="bi bi-graph-up me-2 text-green"></i>Commandes — 7 derniers jours</h6>
      <canvas id="ordersChart" height="120"></canvas>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="info-card">
      <h6 class="mb-3 fw-bold"><i class="bi bi-pie-chart me-2 text-green"></i>Statuts des commandes</h6>
      <canvas id="statusChart" height="180"></canvas>
    </div>
  </div>
</div>

<!-- Dernières commandes -->
<div class="info-card">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h6 class="fw-bold mb-0"><i class="bi bi-list-ul me-2 text-green"></i>Dernières commandes</h6>
    <a href="/admin/orders.php" class="btn-bio" style="padding:.35rem .9rem;font-size:.85rem">Toutes les commandes</a>
  </div>
  <div class="table-responsive">
    <table class="table table-hover align-middle" style="font-size:.9rem">
      <thead>
        <tr>
          <th>Référence</th><th>Client</th><th>Téléphone</th><th>Total</th><th>Statut</th><th>Date</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($recentOrders as $o): ?>
        <tr>
          <td><strong><?= sanitize($o['reference']) ?></strong></td>
          <td><?= sanitize($o['client_name'] ?: '—') ?></td>
          <td><?= sanitize($o['client_phone'] ?: '—') ?></td>
          <td><?= formatPrice($o['total']) ?></td>
          <td>
            <?php
            $statusMap = ['nouvelle'=>'primary','livree'=>'success','annulee'=>'danger'];
            $sc = $statusMap[$o['status']] ?? 'secondary';
            ?>
            <span class="badge bg-<?= $sc ?>"><?= ucfirst($o['status']) ?></span>
          </td>
          <td><?= date('d/m/Y H:i', strtotime($o['created_at'])) ?></td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($recentOrders)): ?>
        <tr><td colspan="6" class="text-center text-muted py-3">Aucune commande</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
// Données PHP → JS
const dayLabels = <?= json_encode(array_column($ordersByDay, 'day')) ?>;
const dayCounts = <?= json_encode(array_map('intval', array_column($ordersByDay, 'cnt'))) ?>;
const statusLabels = <?= json_encode(array_column($ordersByStatus, 'status')) ?>;
const statusCounts = <?= json_encode(array_map('intval', array_column($ordersByStatus, 'cnt'))) ?>;

// Graphique évolution
new Chart(document.getElementById('ordersChart'), {
  type: 'line',
  data: {
    labels: dayLabels,
    datasets: [{
      label: 'Commandes',
      data: dayCounts,
      borderColor: '#2d7a2d',
      backgroundColor: 'rgba(45,122,45,.1)',
      tension: .4, fill: true, pointRadius: 5,
    }]
  },
  options: { responsive: true, plugins: { legend: { display: false } } }
});

// Graphique statuts
new Chart(document.getElementById('statusChart'), {
  type: 'doughnut',
  data: {
    labels: statusLabels,
    datasets: [{
      data: statusCounts,
      backgroundColor: ['#0d6efd','#198754','#dc3545'],
    }]
  },
  options: { responsive: true }
});
</script>
