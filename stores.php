<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/Database.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle  = 'Nos Boutiques';
$maps1 = getSetting('maps_boutique1');
$maps2 = getSetting('maps_boutique2');
require_once __DIR__ . '/includes/header.php';
?>

<div class="container py-5">
  <div class="section-title" data-aos="fade-up">
    <h2 data-i18n="stores_title">Nos Boutiques</h2>
    <div class="divider"></div>
  </div>

  <div class="row g-5">
    <!-- Boutique 1 -->
    <div class="col-lg-6" data-aos="fade-right">
      <div class="info-card h-100">
        <div class="d-flex align-items-center gap-3 mb-3">
          <div style="background:var(--green-pale);border-radius:12px;padding:.75rem">
            <i class="bi bi-shop" style="font-size:2rem;color:var(--green-primary)"></i>
          </div>
          <div>
            <h4 class="mb-0" data-i18n="stores_boutique1">Boutique du Palais 2000</h4>
            <small class="text-muted" data-i18n="stores_address1">Palais 2000, Bonanjo, Douala, Cameroun</small>
          </div>
        </div>
        <div class="d-flex gap-3 mb-3">
          <span><i class="bi bi-clock me-1 text-green"></i>06h00 – 23h00</span>
          <span><i class="bi bi-telephone me-1 text-green"></i><a href="tel:+237690316041"><?= PHONE_1 ?></a></span>
        </div>
        <div class="ratio ratio-4x3 rounded-xl overflow-hidden" style="border:1px solid var(--border)">
          <?php if ($maps1): ?>
          <iframe src="<?= htmlspecialchars($maps1) ?>" style="border:0" allowfullscreen loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
          <?php else: ?>
          <div class="d-flex align-items-center justify-content-center bg-light h-100">
            <p class="text-muted"><i class="bi bi-geo-alt"></i> Palais 2000, Bonanjo, Douala</p>
          </div>
          <?php endif; ?>
        </div>
        <div class="mt-3 d-flex gap-2">
          <a href="https://wa.me/237690316041?text=Bonjour%2C%20je%20souhaite%20des%20informations%20sur%20votre%20boutique%20Palais%202000." target="_blank" class="btn-whatsapp" style="font-size:.88rem;padding:.4rem 1rem">
            <i class="bi bi-whatsapp"></i> Contacter
          </a>
        </div>
      </div>
    </div>

    <!-- Boutique 2 -->
    <div class="col-lg-6" data-aos="fade-left">
      <div class="info-card h-100">
        <div class="d-flex align-items-center gap-3 mb-3">
          <div style="background:var(--green-pale);border-radius:12px;padding:.75rem">
            <i class="bi bi-shop" style="font-size:2rem;color:var(--green-primary)"></i>
          </div>
          <div>
            <h4 class="mb-0" data-i18n="stores_boutique2">Boutique face à la SCB</h4>
            <small class="text-muted" data-i18n="stores_address2">Face à la SCB, Bonanjo, Douala, Cameroun</small>
          </div>
        </div>
        <div class="d-flex gap-3 mb-3">
          <span><i class="bi bi-clock me-1 text-green"></i>06h00 – 23h00</span>
          <span><i class="bi bi-telephone me-1 text-green"></i><a href="tel:+237674493242"><?= PHONE_2 ?></a></span>
        </div>
        <div class="ratio ratio-4x3 rounded-xl overflow-hidden" style="border:1px solid var(--border)">
          <?php if ($maps2): ?>
          <iframe src="<?= htmlspecialchars($maps2) ?>" style="border:0" allowfullscreen loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
          <?php else: ?>
          <div class="d-flex align-items-center justify-content-center bg-light h-100">
            <p class="text-muted"><i class="bi bi-geo-alt"></i> Face SCB, Bonanjo, Douala</p>
          </div>
          <?php endif; ?>
        </div>
        <div class="mt-3 d-flex gap-2">
          <a href="https://wa.me/237674493242?text=Bonjour%2C%20je%20souhaite%20des%20informations%20sur%20votre%20boutique%20SCB." target="_blank" class="btn-whatsapp" style="font-size:.88rem;padding:.4rem 1rem">
            <i class="bi bi-whatsapp"></i> Contacter
          </a>
        </div>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
