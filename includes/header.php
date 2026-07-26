<?php
/**
 * En-tête commun — BiocarryLife
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/functions.php';

$lang       = getCurrentLang();
$isOpen     = isOpen();
$pageTitle  = $pageTitle ?? 'BiocarryLife';
$pageDesc   = $pageDesc  ?? 'Produits 100% biologiques du Cameroun — ' . SITE_SLOGAN;

trackPageView($_SERVER['PHP_SELF'] ?? '/');
?>
<!DOCTYPE html>
<html lang="<?= $lang ?>" data-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="<?= sanitize($pageDesc) ?>">
  <title><?= sanitize($pageTitle) ?> — BiocarryLife</title>

  <!-- Favicon -->
  <link rel="icon" type="image/jpeg" href="/logo.jpg">
  <link rel="apple-touch-icon" href="/logo.jpg">

  <!-- Bootstrap 5 -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <!-- AOS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css">
  <!-- CSS principal -->
  <link rel="stylesheet" href="/assets/css/style.css">

  <script>
    // Appliquer le thème immédiatement (évite le flash)
    (function(){
      var t = localStorage.getItem('biocarry_theme') || 'light';
      document.documentElement.setAttribute('data-theme', t);
    })();
  </script>
</head>
<body>

<!-- ===== BARRE SUPÉRIEURE ===== -->
<div class="top-bar d-none d-md-block">
  <div class="container d-flex justify-content-between align-items-center">
    <div class="d-flex align-items-center gap-3">
      <span>
        <i class="bi bi-telephone-fill me-1"></i>
        <a href="tel:+237690316041"><?= PHONE_1 ?></a>
        &nbsp;|&nbsp;
        <a href="tel:+237674493242"><?= PHONE_2 ?></a>
      </span>
      <span>
        <i class="bi bi-clock me-1"></i>
        <span class="status-badge <?= $isOpen ? 'status-open' : 'status-closed' ?>">
          <i class="bi bi-circle-fill" style="font-size:.55rem"></i>
          <span data-i18n="<?= $isOpen ? 'open_now' : 'closed_now' ?>"><?= $isOpen ? 'Ouvert maintenant' : 'Fermé' ?></span>
        </span>
        06h00 – 23h00
      </span>
    </div>
    <div class="d-flex align-items-center gap-3">
      <!-- Langue -->
      <div class="d-flex gap-1">
        <button class="lang-btn btn btn-sm btn-outline-light btn-sm py-0 px-2" data-lang="fr" style="font-size:.8rem">FR</button>
        <button class="lang-btn btn btn-sm btn-outline-light btn-sm py-0 px-2" data-lang="en" style="font-size:.8rem">EN</button>
      </div>
      <!-- Thème -->
      <button id="theme-toggle" class="btn btn-sm btn-outline-light py-0 px-2" style="font-size:.8rem">
        <i class="bi bi-moon-fill"></i> <span class="theme-label">Mode sombre</span>
      </button>
    </div>
  </div>
</div>

<!-- ===== NAVBAR ===== -->
<nav class="navbar navbar-expand-lg sticky-top">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center gap-2" href="/">
      <img src="/logo.jpg" alt="BiocarryLife Logo">
      <span>BiocarryLife</span>
    </a>

    <!-- Panier mobile + Toggle -->
    <div class="d-flex align-items-center gap-2 d-lg-none">
      <button class="btn btn-outline-light btn-sm position-relative" data-bs-toggle="offcanvas" data-bs-target="#cart-offcanvas">
        <i class="bi bi-cart3"></i>
        <span class="cart-count badge bg-danger position-absolute top-0 start-100 translate-middle rounded-pill" style="font-size:.65rem;display:none">0</span>
      </button>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
        <i class="bi bi-list text-white" style="font-size:1.4rem"></i>
      </button>
    </div>

    <div class="collapse navbar-collapse" id="navbarMain">
      <ul class="navbar-nav me-auto">
        <li class="nav-item">
          <a class="nav-link" href="/" data-i18n="nav_home">Accueil</a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" data-i18n="nav_about">BiocarryLife</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="/about.php#cacao"><i class="bi bi-tree me-2"></i><span data-i18n="nav_cacao">Production Cacao</span></a></li>
            <li><a class="dropdown-item" href="/about.php#cafe"><i class="bi bi-cup-hot me-2"></i><span data-i18n="nav_coffee">Production Café</span></a></li>
          </ul>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" data-i18n="nav_products">Produits Bio</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="/products.php?cat=alimentaires"><i class="bi bi-basket me-2"></i><span data-i18n="nav_food">Produits alimentaires</span></a></li>
            <li><a class="dropdown-item" href="/products.php?cat=cosmetiques"><i class="bi bi-droplet me-2"></i><span data-i18n="nav_cosmetics">Produits Cosmétiques</span></a></li>
            <li><a class="dropdown-item" href="/products.php?cat=bien-etre"><i class="bi bi-heart-pulse me-2"></i><span data-i18n="nav_wellness">Bien-être et thérapeutique</span></a></li>
          </ul>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" data-i18n="nav_catering">Restauration</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="/restauration.php#coffee"><i class="bi bi-cup-straw me-2"></i><span data-i18n="nav_coffee_event">Coffee Event</span></a></li>
            <li><a class="dropdown-item" href="/restauration.php#salle"><i class="bi bi-building me-2"></i><span data-i18n="nav_room">Location de Salle</span></a></li>
          </ul>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="/stores.php" data-i18n="nav_stores">Nos Boutiques</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="/contact.php" data-i18n="nav_contact">Nous Contacter</a>
        </li>
      </ul>

      <!-- Actions droite -->
      <div class="d-flex align-items-center gap-2">
        <!-- Lang desktop -->
        <div class="d-none d-lg-flex gap-1">
          <button class="lang-btn btn btn-sm btn-outline-light py-0 px-2" data-lang="fr" style="font-size:.8rem">FR</button>
          <button class="lang-btn btn btn-sm btn-outline-light py-0 px-2" data-lang="en" style="font-size:.8rem">EN</button>
        </div>
        <!-- Thème desktop -->
        <button id="theme-toggle-desk" class="btn btn-sm btn-outline-light d-none d-lg-flex align-items-center gap-1 py-0 px-2" style="font-size:.8rem" onclick="document.getElementById('theme-toggle').click()">
          <i class="bi bi-moon-fill"></i>
        </button>
        <!-- Panier -->
        <button class="btn-gold d-none d-lg-flex position-relative" style="padding:.45rem 1rem;font-size:.9rem" data-bs-toggle="offcanvas" data-bs-target="#cart-offcanvas">
          <i class="bi bi-cart3"></i>
          <span class="cart-count badge bg-danger position-absolute" style="top:-8px;right:-8px;font-size:.65rem;display:none;border-radius:50%;width:20px;height:20px;display:none;align-items:center;justify-content:center">0</span>
          Panier
        </button>
      </div>
    </div>
  </div>
</nav>

<!-- ===== OFFCANVAS PANIER ===== -->
<div class="offcanvas offcanvas-end" id="cart-offcanvas" tabindex="-1">
  <div class="offcanvas-header border-bottom">
    <h5 class="offcanvas-title d-flex align-items-center gap-2">
      <i class="bi bi-cart3 text-green"></i>
      <span data-i18n="cart_title">Mon Panier</span>
    </h5>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
  </div>
  <div class="offcanvas-body">
    <div id="cart-empty-msg" class="text-center py-4 text-muted">
      <i class="bi bi-cart-x" style="font-size:3rem;color:var(--green-light)"></i>
      <p class="mt-2" data-i18n="cart_empty">Votre panier est vide</p>
    </div>
    <div id="cart-items-list"></div>
    <div class="cart-total-bar mt-2" id="cart-actions" style="display:none">
      <div class="d-flex justify-content-between fw-bold mb-2">
        <span data-i18n="cart_total">Total</span>
        <span id="cart-total-amount">0 FCFA</span>
      </div>
      <!-- Formulaire client optionnel -->
      <form id="order-form">
        <input type="text" name="client_name"  class="form-control form-control-sm mb-2" placeholder="Votre nom (optionnel)" data-i18n="order_name">
        <input type="tel"  name="client_phone" class="form-control form-control-sm mb-2" placeholder="Votre téléphone (optionnel)" data-i18n="order_phone">
        <input type="text" name="client_city"  class="form-control form-control-sm mb-3" placeholder="Votre ville (optionnel)" data-i18n="order_city">
        <button type="submit" class="btn-whatsapp w-100 justify-content-center">
          <i class="bi bi-whatsapp"></i>
          <span data-i18n="order_confirm">Commander via WhatsApp</span>
        </button>
      </form>
      <button id="btn-clear-cart" class="btn btn-sm btn-outline-danger w-100 mt-2">
        <i class="bi bi-trash me-1"></i>
        <span data-i18n="cart_clear">Vider le panier</span>
      </button>
    </div>
  </div>
</div>

<!-- Toast notification panier -->
<div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index:9999">
  <div id="cart-toast" class="toast align-items-center text-bg-success border-0">
    <div class="d-flex">
      <div class="toast-body"><i class="bi bi-check-circle me-2"></i><span id="cart-toast-msg"></span></div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
    </div>
  </div>
</div>
