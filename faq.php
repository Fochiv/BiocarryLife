<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'FAQ';
require_once __DIR__ . '/includes/header.php';

$faqs = [
  ['Comment passer une commande ?', 'Ajoutez les produits désirés à votre panier, cliquez sur "Commander via WhatsApp" et finalisez votre commande directement avec notre équipe. C\'est simple et rapide !'],
  ['Quels sont les délais de livraison ?', 'Nous livrons à Douala dans les 24 à 48 heures suivant votre commande. Pour les autres villes du Cameroun, les délais varient selon la distance. Contactez-nous pour plus d\'informations.'],
  ['Vos produits sont-ils vraiment certifiés bio ?', 'Oui, absolument ! Tous nos produits sont issus de l\'agriculture biologique certifiée. Nous ne réclamons aucun produit chimique, pesticide ou OGM dans notre chaîne de production.'],
  ['Puis-je retourner un produit ?', 'En cas de problème (produit endommagé, erreur de commande), contactez-nous dans les 48h après réception. Nous trouverons ensemble la meilleure solution.'],
  ['Proposez-vous des tarifs en gros ?', 'Oui ! Nous avons des tarifs dégressifs pour les commandes en gros (revendeurs, restaurateurs, etc.). Contactez-nous directement pour un devis personnalisé.'],
  ['Comment stocker vos produits ?', 'Nos huiles biologiques doivent être conservées dans un endroit frais et à l\'abri de la lumière directe. Une fois ouvertes, utilisez-les dans les 6 à 12 mois.'],
  ['Livrez-vous en dehors de Douala ?', 'Oui, nous livrons dans plusieurs villes du Cameroun. Contactez-nous via WhatsApp pour connaître les tarifs et délais pour votre localité.'],
  ['Comment savoir si mes produits sont authentiques ?', 'Nos produits portent notre logo BiocarryLife et sont vendus exclusivement via notre site web et nos deux boutiques physiques à Bonanjo, Douala. Méfiez-vous des contrefaçons !'],
  ['Acceptez-vous Mobile Money ?', 'Oui, nous acceptons MTN Mobile Money, Orange Money et les paiements en espèces dans nos boutiques. Pour les commandes en ligne, les détails de paiement vous seront communiqués via WhatsApp.'],
  ['Vos produits sont-ils adaptés aux enfants ?', 'Certains de nos produits sont adaptés aux enfants (huile de coco, huile d\'avocat, etc.). Cependant, nous recommandons toujours de consulter un professionnel de santé avant d\'utiliser des huiles essentielles sur les enfants.'],
];
?>

<div class="container py-5">
  <div class="section-title" data-aos="fade-up">
    <h2 data-i18n="section_faq">Questions Fréquentes</h2>
    <div class="divider"></div>
    <p class="text-muted mt-3">Tout ce que vous devez savoir sur BiocarryLife</p>
  </div>

  <div class="row">
    <div class="col-lg-8 mx-auto" data-aos="fade-up">
      <div class="accordion" id="faqAccordion">
        <?php foreach ($faqs as $i => [$q, $a]): ?>
        <div class="accordion-item border mb-2" style="border-radius:var(--radius)!important;overflow:hidden">
          <h2 class="accordion-header">
            <button class="accordion-button <?= $i > 0 ? 'collapsed' : '' ?>" type="button"
                    data-bs-toggle="collapse" data-bs-target="#faq<?= $i ?>">
              <i class="bi bi-question-circle me-2 text-green"></i>
              <?= htmlspecialchars($q) ?>
            </button>
          </h2>
          <div id="faq<?= $i ?>" class="accordion-collapse collapse <?= $i === 0 ? 'show' : '' ?>" data-bs-parent="#faqAccordion">
            <div class="accordion-body"><?= htmlspecialchars($a) ?></div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>

      <!-- CTA -->
      <div class="text-center mt-5 p-4" style="background:var(--green-pale);border-radius:var(--radius)">
        <h5 style="font-weight:700">Vous n'avez pas trouvé votre réponse ?</h5>
        <p class="text-muted mb-3">Notre équipe est disponible 06h00 – 23h00 pour vous aider.</p>
        <div class="d-flex flex-wrap justify-content-center gap-3">
          <a href="/contact.php" class="btn-bio"><i class="bi bi-envelope"></i> Nous écrire</a>
          <a href="https://wa.me/237690316041" target="_blank" class="btn-whatsapp"><i class="bi bi-whatsapp"></i> WhatsApp</a>
        </div>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
