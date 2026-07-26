<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Restauration';
require_once __DIR__ . '/includes/header.php';
?>

<section style="background:linear-gradient(135deg,var(--green-dark),var(--green-primary));padding:4rem 0;color:#fff">
  <div class="container text-center" data-aos="fade-up">
    <h1 style="font-weight:800">Restauration & Événementiel</h1>
    <p class="mt-2" style="opacity:.85">BiocarryLife vous accompagne dans vos événements avec des services bio et de qualité.</p>
  </div>
</section>

<div class="container py-5">
  <div class="row g-5">
    <!-- Coffee Event -->
    <div class="col-lg-6" id="coffee" data-aos="fade-right">
      <div class="info-card h-100">
        <div class="d-flex align-items-center gap-3 mb-4">
          <div style="background:var(--green-pale);border-radius:12px;padding:.85rem">
            <i class="bi bi-cup-straw" style="font-size:2.2rem;color:var(--green-primary)"></i>
          </div>
          <div>
            <h3 class="mb-0" data-i18n="nav_coffee_event">Coffee Event</h3>
            <small class="text-muted">Service événementiel café bio</small>
          </div>
        </div>
        <p>Notre service <strong>Coffee Event</strong> apporte l'expérience du café bio camerounais à vos événements. Mariages, séminaires, conférences, cocktails d'entreprise…</p>
        <p>Nous préparons et servons des boissons à base de café 100% biologique, accompagnées de nos produits naturels.</p>
        <ul class="list-unstyled mt-3 mb-4">
          <li class="mb-2"><i class="bi bi-check-circle-fill text-green me-2"></i>Café bio camerounais de première qualité</li>
          <li class="mb-2"><i class="bi bi-check-circle-fill text-green me-2"></i>Service personnalisé selon l'événement</li>
          <li class="mb-2"><i class="bi bi-check-circle-fill text-green me-2"></i>Formules adaptées à tous les budgets</li>
          <li class="mb-2"><i class="bi bi-check-circle-fill text-green me-2"></i>Dégustation de produits bio incluse</li>
        </ul>
        <a href="https://wa.me/237690316041?text=Bonjour%2C%20je%20souhaite%20des%20informations%20sur%20votre%20service%20Coffee%20Event." target="_blank" class="btn-whatsapp">
          <i class="bi bi-whatsapp"></i> Demander un devis
        </a>
      </div>
    </div>

    <!-- Location de Salle -->
    <div class="col-lg-6" id="salle" data-aos="fade-left">
      <div class="info-card h-100">
        <div class="d-flex align-items-center gap-3 mb-4">
          <div style="background:var(--green-pale);border-radius:12px;padding:.85rem">
            <i class="bi bi-building" style="font-size:2.2rem;color:var(--green-primary)"></i>
          </div>
          <div>
            <h3 class="mb-0" data-i18n="nav_room">Location de Salle</h3>
            <small class="text-muted">Espaces pour vos événements</small>
          </div>
        </div>
        <p>BiocarryLife met à votre disposition des <strong>espaces événementiels</strong> adaptés à vos besoins : réunions, formations, séminaires, fêtes privées…</p>
        <p>Chaque espace est aménagé dans notre esprit bio et naturel, pour des événements qui correspondent à vos valeurs.</p>
        <ul class="list-unstyled mt-3 mb-4">
          <li class="mb-2"><i class="bi bi-check-circle-fill text-green me-2"></i>Salles modulables et équipées</li>
          <li class="mb-2"><i class="bi bi-check-circle-fill text-green me-2"></i>Situation centrale à Bonanjo, Douala</li>
          <li class="mb-2"><i class="bi bi-check-circle-fill text-green me-2"></i>Service traiteur bio optionnel</li>
          <li class="mb-2"><i class="bi bi-check-circle-fill text-green me-2"></i>Tarifs compétitifs</li>
        </ul>
        <a href="https://wa.me/237690316041?text=Bonjour%2C%20je%20souhaite%20des%20informations%20sur%20la%20location%20de%20salle." target="_blank" class="btn-whatsapp">
          <i class="bi bi-whatsapp"></i> Réserver
        </a>
      </div>
    </div>
  </div>

  <!-- CTA -->
  <div class="text-center mt-5 p-5" style="background:var(--green-pale);border-radius:var(--radius)" data-aos="fade-up">
    <h4 style="font-weight:800;color:var(--text-dark)">Un événement à organiser ?</h4>
    <p class="text-muted mb-4">Contactez-nous pour un devis personnalisé et gratuit</p>
    <div class="d-flex flex-wrap justify-content-center gap-3">
      <a href="tel:+237690316041" class="btn-bio"><i class="bi bi-telephone"></i> <?= PHONE_1 ?></a>
      <a href="https://wa.me/237690316041" target="_blank" class="btn-whatsapp"><i class="bi bi-whatsapp"></i> WhatsApp</a>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
