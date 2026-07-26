<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Mentions légales';
require_once __DIR__ . '/includes/header.php';
?>

<div class="container py-5">
  <div class="col-lg-8 mx-auto">
    <h1 class="mb-4" style="font-weight:800">Mentions légales & Politique de confidentialité</h1>
    <p class="text-muted mb-5">Dernière mise à jour : <?= date('d/m/Y') ?></p>

    <div class="info-card mb-4">
      <h4><i class="bi bi-building me-2 text-green"></i>Éditeur du site</h4>
      <ul class="list-unstyled mt-3">
        <li class="mb-2"><strong>Raison sociale :</strong> BiocarryLife</li>
        <li class="mb-2"><strong>Activité :</strong> Commerce de produits biologiques & Restauration événementielle</li>
        <li class="mb-2"><strong>Adresse :</strong> Bonanjo, Douala, Cameroun</li>
        <li class="mb-2"><strong>Téléphone :</strong> <?= PHONE_1 ?> / <?= PHONE_2 ?></li>
        <li class="mb-2"><strong>Slogan :</strong> "Tout est bio chez nous"</li>
        <li><strong>Actif depuis :</strong> 2014</li>
      </ul>
    </div>

    <div class="info-card mb-4">
      <h4><i class="bi bi-shield-check me-2 text-green"></i>Collecte de données personnelles</h4>
      <p class="mt-3">Dans le cadre de l'utilisation de notre site, nous collectons les données suivantes :</p>
      <ul>
        <li><strong>Données de commande :</strong> nom, téléphone, ville (facultatifs) — utilisés uniquement pour traiter votre commande via WhatsApp.</li>
        <li><strong>Messages de contact :</strong> nom, email, téléphone, message — utilisés pour vous répondre.</li>
        <li><strong>Avis clients :</strong> nom et commentaire — affichés sur le site après modération.</li>
        <li><strong>Données de navigation :</strong> pages visitées (anonymisées) — pour améliorer notre site.</li>
      </ul>
      <p class="mt-3">Ces données ne sont jamais vendues à des tiers.</p>
    </div>

    <div class="info-card mb-4">
      <h4><i class="bi bi-cookie me-2 text-green"></i>Cookies & Stockage local</h4>
      <p class="mt-3">Notre site utilise :</p>
      <ul>
        <li><strong>localStorage :</strong> pour sauvegarder votre panier et vos préférences (thème clair/sombre, langue).</li>
        <li><strong>Cookie de langue :</strong> pour mémoriser votre choix de langue (FR/EN).</li>
      </ul>
      <p>Ces données restent sur votre appareil et peuvent être supprimées en effaçant les données de votre navigateur.</p>
    </div>

    <div class="info-card mb-4">
      <h4><i class="bi bi-eye me-2 text-green"></i>Vos droits</h4>
      <p class="mt-3">Conformément aux lois applicables, vous disposez des droits suivants :</p>
      <ul>
        <li>Droit d'accès à vos données personnelles</li>
        <li>Droit de rectification</li>
        <li>Droit de suppression ("droit à l'oubli")</li>
        <li>Droit d'opposition au traitement</li>
      </ul>
      <p class="mt-3">Pour exercer ces droits, contactez-nous via WhatsApp ou notre formulaire de contact.</p>
    </div>

    <div class="info-card mb-4">
      <h4><i class="bi bi-link-45deg me-2 text-green"></i>Liens externes</h4>
      <p class="mt-3">Notre site contient des liens vers des services externes (Google Maps, WhatsApp, réseaux sociaux). BiocarryLife n'est pas responsable des pratiques de confidentialité de ces services tiers.</p>
    </div>

    <div class="info-card">
      <h4><i class="bi bi-code-slash me-2 text-green"></i>Hébergement</h4>
      <p class="mt-3">Ce site est hébergé par <strong>Replit</strong> — 2 Marina Blvd. Suite 200, San Francisco, CA 94123, États-Unis.</p>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
