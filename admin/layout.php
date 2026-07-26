<?php
/**
 * Layout commun admin — BiocarryLife
 * Inclus depuis chaque page admin AVANT le contenu
 */
$pageTitle  = $pageTitle ?? 'Tableau de bord';
$activeMenu = $activeMenu ?? 'dashboard';
$username   = $_SESSION['admin_username'] ?? 'Admin';

$menuItems = [
  'dashboard'  => ['url'=>'/admin/','icon'=>'bi-speedometer2','label'=>'Tableau de bord'],
  'products'   => ['url'=>'/admin/products.php','icon'=>'bi-box-seam','label'=>'Produits'],
  'categories' => ['url'=>'/admin/categories.php','icon'=>'bi-tags','label'=>'Catégories'],
  'orders'     => ['url'=>'/admin/orders.php','icon'=>'bi-bag-check','label'=>'Commandes'],
  'reviews'    => ['url'=>'/admin/reviews.php','icon'=>'bi-star','label'=>'Avis clients'],
  'messages'   => ['url'=>'/admin/messages.php','icon'=>'bi-envelope','label'=>'Messages'],
  'settings'   => ['url'=>'/admin/settings.php','icon'=>'bi-gear','label'=>'Paramètres'],
];
?>
<!DOCTYPE html>
<html lang="fr" data-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1.0">
  <title><?= sanitize($pageTitle) ?> — Admin BiocarryLife</title>
  <link rel="icon" type="image/jpeg" href="/logo.jpg">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css">
  <link rel="stylesheet" href="/assets/css/style.css">
  <style>
    body { background: var(--light-bg); }
    .admin-layout { display:flex; min-height:100vh; }
    .admin-main { flex:1; overflow-x:hidden; }
    .admin-topbar { background:var(--white); border-bottom:1px solid var(--border);
                    padding:.75rem 1.5rem; display:flex; justify-content:space-between;
                    align-items:center; position:sticky; top:0; z-index:100; box-shadow:0 2px 8px rgba(0,0,0,.05); }
    .admin-content { padding:1.5rem; }
    .admin-sidebar { width:240px; flex-shrink:0; }
    @media(max-width:991px){ .admin-sidebar{ display:none; } .admin-sidebar.show{ display:block; position:fixed; z-index:200; } }
    .badge-notif { background:var(--danger);color:#fff;border-radius:50%;min-width:18px;height:18px;font-size:.68rem;display:inline-flex;align-items:center;justify-content:center;margin-left:.3rem }
  </style>
  <script>(function(){var t=localStorage.getItem('biocarry_theme')||'light';document.documentElement.setAttribute('data-theme',t);})()</script>
</head>
<body>
<div class="admin-layout">
  <!-- Sidebar -->
  <aside class="admin-sidebar" id="adminSidebar">
    <div class="sidebar-logo">
      <img src="/logo.jpg" alt="BiocarryLife" style="border-radius:6px">
      <span style="color:#fff;font-weight:700;font-size:.9rem;margin-left:.5rem">BiocarryLife</span>
    </div>
    <nav class="mt-2">
      <?php foreach ($menuItems as $key => $item): ?>
      <a href="<?= $item['url'] ?>" class="nav-link <?= $activeMenu === $key ? 'active' : '' ?>">
        <i class="bi <?= $item['icon'] ?>"></i>
        <?= $item['label'] ?>
      </a>
      <?php endforeach; ?>
      <hr style="border-color:rgba(255,255,255,.1);margin:1rem">
      <a href="/" class="nav-link" target="_blank">
        <i class="bi bi-house"></i> Voir le site
      </a>
      <a href="/admin/logout.php" class="nav-link" style="color:rgba(255,100,100,.8)">
        <i class="bi bi-box-arrow-right"></i> Déconnexion
      </a>
    </nav>
  </aside>

  <!-- Contenu principal -->
  <div class="admin-main">
    <!-- Topbar -->
    <div class="admin-topbar">
      <div class="d-flex align-items-center gap-3">
        <button class="btn btn-sm btn-outline-secondary d-lg-none" onclick="document.getElementById('adminSidebar').classList.toggle('show')">
          <i class="bi bi-list"></i>
        </button>
        <h5 class="mb-0 fw-bold"><?= sanitize($pageTitle) ?></h5>
      </div>
      <div class="d-flex align-items-center gap-3">
        <span style="font-size:.85rem;color:var(--text-muted)"><i class="bi bi-person-circle me-1"></i><?= sanitize($username) ?></span>
        <button id="theme-toggle" class="btn btn-sm btn-outline-secondary" onclick="toggleTheme()">
          <i class="bi bi-moon-fill"></i>
        </button>
        <a href="/admin/logout.php" class="btn btn-sm btn-outline-danger">
          <i class="bi bi-box-arrow-right"></i>
        </a>
      </div>
    </div>

    <!-- Page content -->
    <div class="admin-content">
