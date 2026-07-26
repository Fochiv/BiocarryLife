<?php
/**
 * Page d'accueil — BiocarryLife
 */
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/Database.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Accueil';
$pageDesc  = 'BiocarryLife — ' . SITE_SLOGAN . '. Produits bio du Cameroun : huiles, cosmétiques, cacao, café.';
$lang      = getCurrentLang();

try {
    $db = Database::getInstance();
    // Produits populaires (max 8)
    $popularProducts = $db->fetchAll(
        'SELECT p.*, c.name_fr AS cat_fr, c.name_en AS cat_en FROM products p
         LEFT JOIN categories c ON p.category_id = c.id
         WHERE p.is_popular = 1 AND p.is_available = 1
         ORDER BY p.sort_order ASC LIMIT 8'
    );
    // Avis visibles
    $reviews = $db->fetchAll(
        'SELECT * FROM reviews WHERE is_visible = 1 ORDER BY created_at DESC LIMIT 6'
    );
} catch (Exception $e) {
    $popularProducts = [];
    $reviews = [];
}

require_once __DIR__ . '/includes/header.php';
?>

<!-- ===== HERO ===== -->
<section class="hero">
  <div class="container hero-content text-center text-lg-start">
    <div class="row align-items-center">
      <div class="col-lg-7" data-aos="fade-right">
        <div class="mb-3">
          <span class="badge" style="background:var(--gold);color:#fff;font-size:.9rem;padding:.4rem 1rem;border-radius:20px">
            <i class="bi bi-leaf me-1"></i> 100% Bio depuis 2014
          </span>
        </div>
        <h1 class="mb-3" data-i18n="hero_title">Bienvenue chez BiocarryLife</h1>
        <p class="mb-4" data-i18n="hero_subtitle">Des produits 100% biologiques du Cameroun pour votre santé et bien-être</p>
        <div class="d-flex flex-wrap gap-3 justify-content-center justify-content-lg-start">
          <a href="/products.php" class="btn-bio">
            <i class="bi bi-grid-3x3-gap"></i>
            <span data-i18n="hero_btn_products">Voir nos produits</span>
          </a>
          <a href="https://wa.me/237690316041" target="_blank" class="btn-whatsapp">
            <i class="bi bi-whatsapp"></i>
            <span data-i18n="hero_btn_order">Commander via WhatsApp</span>
          </a>
        </div>
      </div>
      <div class="col-lg-5 text-center mt-4 mt-lg-0" data-aos="fade-left">
        <img src="/images/tous_les_huiles_dispo.jpg" alt="Produits BiocarryLife"
             style="max-height:380px;border-radius:20px;box-shadow:0 20px 60px rgba(0,0,0,.3)">
      </div>
    </div>
  </div>
</section>

<!-- ===== STATS ===== -->
<section style="background:var(--green-primary);padding:2.5rem 0">
  <div class="container">
    <div class="row text-center text-white g-3">
      <div class="col-6 col-md-3" data-aos="fade-up">
        <div style="font-size:2.2rem;font-weight:800">10+</div>
        <div style="opacity:.85;font-size:.9rem">Années d'expérience</div>
      </div>
      <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="100">
        <div style="font-size:2.2rem;font-weight:800">100%</div>
        <div style="opacity:.85;font-size:.9rem">Produits biologiques</div>
      </div>
      <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="200">
        <div style="font-size:2.2rem;font-weight:800">2</div>
        <div style="opacity:.85;font-size:.9rem">Boutiques à Douala</div>
      </div>
      <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="300">
        <div style="font-size:2.2rem;font-weight:800">17h</div>
        <div style="opacity:.85;font-size:.9rem">Ouvert chaque jour</div>
      </div>
    </div>
  </div>
</section>

<!-- ===== PRODUITS POPULAIRES ===== -->
<section class="section-padding">
  <div class="container">
    <div class="section-title" data-aos="fade-up">
      <h2 data-i18n="section_products">Nos Produits Bio</h2>
      <div class="divider"></div>
    </div>

    <div class="row g-4" id="products-grid">
      <?php foreach ($popularProducts as $i => $p):
        $imgUrl  = productImageUrl($p['image'] ?? '');
        $name    = $lang === 'en' ? ($p['name_en'] ?? $p['name_fr']) : $p['name_fr'];
        $desc    = $lang === 'en' ? ($p['description_en'] ?? $p['description_fr']) : ($p['description_fr'] ?? '');
        $catName = $lang === 'en' ? ($p['cat_en'] ?? $p['cat_fr']) : ($p['cat_fr'] ?? '');
        $hasPromo = !empty($p['promo_price']) && $p['promo_price'] < $p['price'];
        $displayPrice = $hasPromo ? $p['promo_price'] : $p['price'];
      ?>
      <div class="col-sm-6 col-lg-3 product-col"
           data-id="<?= $p['id'] ?>" data-price="<?= $displayPrice ?>"
           data-name="<?= sanitize($name) ?>"
           data-aos="fade-up" data-aos-delay="<?= ($i % 4) * 80 ?>">
        <div class="product-card" data-category="<?= sanitize($p['cat_slug'] ?? '') ?>"
             data-popular="<?= $p['is_popular'] ?>" data-promo="<?= $hasPromo ? 1 : 0 ?>">
          <div class="img-wrap">
            <img src="<?= $imgUrl ?>" alt="<?= sanitize($name) ?>" loading="lazy">
            <div class="badges">
              <?php if ($p['is_popular']): ?><span class="badge-popular"><i class="bi bi-star-fill me-1"></i><span data-i18n="popular">Populaire</span></span><?php endif; ?>
              <?php if ($hasPromo): ?><span class="badge-promo"><i class="bi bi-percent me-1"></i><span data-i18n="promo">Promo</span></span><?php endif; ?>
              <?php if (!$p['is_available']): ?><span class="badge-out" data-i18n="out_of_stock">Rupture</span><?php endif; ?>
            </div>
          </div>
          <div class="card-body">
            <?php if ($catName): ?><small class="text-muted text-uppercase" style="font-size:.72rem;letter-spacing:.5px"><?= sanitize($catName) ?></small><?php endif; ?>
            <div class="card-title mt-1"><?= sanitize($name) ?></div>
            <div class="card-text"><?= sanitize(mb_strimwidth($desc, 0, 80, '…')) ?></div>
            <div class="price-wrap">
              <span class="price-current"><?= formatPrice($displayPrice) ?></span>
              <?php if ($hasPromo): ?><span class="price-old"><?= formatPrice($p['price']) ?></span><?php endif; ?>
            </div>
            <div class="qty-wrap">
              <button class="btn-qty btn-qty-minus" type="button"><i class="bi bi-dash"></i></button>
              <span class="qty-val">1</span>
              <button class="btn-qty btn-qty-plus" type="button"><i class="bi bi-plus"></i></button>
            </div>
            <?php if ($p['is_available']): ?>
            <button class="btn-bio w-100 btn-add-to-cart justify-content-center"
                    data-id="<?= $p['id'] ?>"
                    data-name="<?= sanitize($name) ?>"
                    data-price="<?= $displayPrice ?>"
                    data-image="<?= $imgUrl ?>">
              <i class="bi bi-cart-plus"></i>
              <span data-i18n="btn_add_cart">Ajouter au panier</span>
            </button>
            <?php else: ?>
            <button class="btn btn-secondary w-100" disabled data-i18n="out_of_stock">Rupture de stock</button>
            <?php endif; ?>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
      <?php if (empty($popularProducts)): ?>
      <div class="col-12 text-center py-4 text-muted">
        <i class="bi bi-box-seam" style="font-size:3rem"></i>
        <p class="mt-2">Les produits seront disponibles bientôt.</p>
      </div>
      <?php endif; ?>
    </div>

    <div class="text-center mt-4" data-aos="fade-up">
      <a href="/products.php" class="btn-bio">
        <i class="bi bi-grid-3x3-gap"></i> Voir tous les produits
      </a>
    </div>
  </div>
</section>

<!-- ===== POURQUOI NOUS ===== -->
<section class="section-padding" style="background:var(--green-pale)">
  <div class="container">
    <div class="section-title" data-aos="fade-up">
      <h2>Pourquoi choisir BiocarryLife ?</h2>
      <div class="divider"></div>
    </div>
    <div class="row g-4">
      <?php $features = [
        ['bi-leaf','100% Naturel','Tous nos produits sont issus de l\'agriculture biologique, sans pesticides ni produits chimiques.'],
        ['bi-geo-alt','Produit au Cameroun','Nous travaillons directement avec des producteurs locaux pour vous offrir le meilleur du terroir camerounais.'],
        ['bi-whatsapp','Commande facile','Commandez facilement via WhatsApp et recevez vos produits rapidement à Douala.'],
        ['bi-heart-pulse','Bien-être garanti','Nos produits sont formulés pour prendre soin de vous de la tête aux pieds.'],
      ]; foreach ($features as $i => [$icon, $title, $text]): ?>
      <div class="col-sm-6 col-lg-3" data-aos="fade-up" data-aos-delay="<?= $i * 100 ?>">
        <div class="info-card text-center h-100">
          <div class="mb-3"><i class="bi <?= $icon ?>" style="font-size:2.5rem;color:var(--green-primary)"></i></div>
          <h5 style="font-weight:700;color:var(--text-dark)"><?= $title ?></h5>
          <p class="text-muted mb-0" style="font-size:.9rem"><?= $text ?></p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ===== AVIS CLIENTS ===== -->
<?php if (!empty($reviews)): ?>
<section class="section-padding">
  <div class="container">
    <div class="section-title" data-aos="fade-up">
      <h2 data-i18n="section_reviews">Avis de nos clients</h2>
      <div class="divider"></div>
    </div>
    <div class="row g-4">
      <?php foreach ($reviews as $i => $r): ?>
      <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="<?= $i * 80 ?>">
        <div class="review-card h-100">
          <div class="stars mb-2">
            <?php for ($s = 1; $s <= 5; $s++): ?>
            <i class="bi bi-star<?= $s <= $r['rating'] ? '-fill' : '' ?>"></i>
            <?php endfor; ?>
          </div>
          <p class="mb-3" style="font-style:italic;color:var(--text-muted)">"<?= sanitize($r['comment'] ?? '') ?>"</p>
          <div class="fw-600" style="font-weight:600;color:var(--text-dark)">
            <i class="bi bi-person-circle me-1 text-green"></i><?= sanitize($r['author']) ?>
          </div>
          <?php if (!empty($r['product_name'])): ?>
          <small class="text-muted">Produit : <?= sanitize($r['product_name']) ?></small>
          <?php endif; ?>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

    <!-- Formulaire avis -->
    <div class="mt-5" data-aos="fade-up">
      <div class="info-card" style="max-width:600px;margin:0 auto">
        <h5 class="mb-3"><i class="bi bi-star-fill text-gold me-2"></i>Laisser un avis</h5>
        <div id="review-alert" class="alert" style="display:none"></div>
        <form id="review-form">
          <div class="mb-3">
            <input type="text" name="author" class="form-control" placeholder="Votre nom *" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Note *</label>
            <div class="d-flex gap-2">
              <?php for ($s = 5; $s >= 1; $s--): ?>
              <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="rating" value="<?= $s ?>" id="star<?= $s ?>" <?= $s === 5 ? 'checked' : '' ?>>
                <label class="form-check-label" for="star<?= $s ?>"><?= $s ?><i class="bi bi-star-fill text-gold ms-1" style="font-size:.8rem"></i></label>
              </div>
              <?php endfor; ?>
            </div>
          </div>
          <div class="mb-3">
            <textarea name="comment" class="form-control" rows="3" placeholder="Votre commentaire..."></textarea>
          </div>
          <button type="submit" class="btn-bio">
            <i class="bi bi-send"></i> Envoyer mon avis
          </button>
        </form>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ===== FAQ RAPIDE ===== -->
<section class="section-padding" style="background:var(--green-pale)">
  <div class="container">
    <div class="section-title" data-aos="fade-up">
      <h2 data-i18n="section_faq">Questions fréquentes</h2>
      <div class="divider"></div>
    </div>
    <div class="accordion" id="faqAccordion" style="max-width:800px;margin:0 auto" data-aos="fade-up">
      <?php
      $faqs = [
        ['faq_q1','faq_a1','Comment passer une commande ?','Ajoutez vos produits au panier, cliquez sur Commander via WhatsApp et finalisez avec notre équipe.'],
        ['faq_q2','faq_a2','Quels sont les délais de livraison ?','Nous livrons à Douala dans les 24 à 48 heures. Pour les autres villes, contactez-nous.'],
        ['faq_q3','faq_a3','Vos produits sont-ils certifiés bio ?','Oui, tous nos produits sont issus de l\'agriculture biologique sans produits chimiques.'],
      ];
      foreach ($faqs as $i => [$qKey, $aKey, $q, $a]):
      ?>
      <div class="accordion-item border mb-2" style="border-radius:var(--radius)!important;overflow:hidden">
        <h2 class="accordion-header">
          <button class="accordion-button <?= $i > 0 ? 'collapsed' : '' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#faq<?= $i ?>">
            <i class="bi bi-question-circle me-2 text-green"></i>
            <span data-i18n="<?= $qKey ?>"><?= $q ?></span>
          </button>
        </h2>
        <div id="faq<?= $i ?>" class="accordion-collapse collapse <?= $i === 0 ? 'show' : '' ?>" data-bs-parent="#faqAccordion">
          <div class="accordion-body" data-i18n="<?= $aKey ?>"><?= $a ?></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <div class="text-center mt-4">
      <a href="/faq.php" class="btn-bio"><i class="bi bi-question-circle"></i> Toutes les questions</a>
    </div>
  </div>
</section>

<!-- ===== CTA ===== -->
<section style="background:linear-gradient(135deg,var(--green-dark),var(--green-primary));padding:4rem 0">
  <div class="container text-center text-white" data-aos="fade-up">
    <h2 style="font-weight:800;margin-bottom:1rem">Prêt à commander ?</h2>
    <p style="opacity:.9;margin-bottom:2rem">Contactez-nous directement sur WhatsApp pour passer votre commande</p>
    <a href="https://wa.me/237690316041?text=Bonjour%20BiocarryLife%2C%20je%20souhaite%20passer%20une%20commande." target="_blank" class="btn-whatsapp" style="font-size:1.1rem;padding:.85rem 2.5rem">
      <i class="bi bi-whatsapp"></i> Commander maintenant
    </a>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
