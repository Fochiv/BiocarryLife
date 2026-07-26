<?php
/**
 * Page catalogue produits — BiocarryLife
 */
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/Database.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Produits Bio';
$lang      = getCurrentLang();
$catSlug   = trim($_GET['cat'] ?? '');

try {
    $db = Database::getInstance();
    // Toutes les catégories feuilles
    $categories = $db->fetchAll(
        'SELECT * FROM categories WHERE parent_id IS NOT NULL ORDER BY sort_order ASC'
    );
    // Produits
    $where  = ['p.is_available = 1'];
    $params = [];
    if ($catSlug !== '') {
        $where[]  = 'c.slug = ?';
        $params[] = $catSlug;
    }
    $products = $db->fetchAll(
        'SELECT p.*, c.name_fr AS cat_fr, c.name_en AS cat_en, c.slug AS cat_slug
         FROM products p
         LEFT JOIN categories c ON p.category_id = c.id
         WHERE ' . implode(' AND ', $where) . '
         ORDER BY p.is_popular DESC, p.sort_order ASC, p.id ASC',
        $params
    );
} catch (Exception $e) {
    $categories = [];
    $products   = [];
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="container py-5">
  <!-- Titre -->
  <div class="section-title" data-aos="fade-up">
    <h2 data-i18n="section_products">Nos Produits Bio</h2>
    <div class="divider"></div>
  </div>

  <!-- Filtres & Recherche -->
  <div class="filters-bar" data-aos="fade-up">
    <div class="row g-3 align-items-center">
      <div class="col-md-5">
        <div class="input-group">
          <span class="input-group-text bg-transparent border-end-0"><i class="bi bi-search text-green"></i></span>
          <input type="text" id="search-input" class="form-control border-start-0"
                 placeholder="Rechercher un produit..." data-i18n="search_placeholder">
        </div>
      </div>
      <div class="col-md-4">
        <div class="d-flex flex-wrap gap-2">
          <button class="filter-chip active" data-filter="all" data-i18n="filter_all">Tous</button>
          <button class="filter-chip" data-filter="popular" data-i18n="filter_popular">Populaires</button>
          <button class="filter-chip" data-filter="promo" data-i18n="filter_promo">Promotions</button>
          <?php foreach ($categories as $c): ?>
          <button class="filter-chip <?= $catSlug === $c['slug'] ? 'active' : '' ?>"
                  data-filter="<?= sanitize($c['slug']) ?>">
            <?= sanitize($lang === 'en' ? ($c['name_en'] ?? $c['name_fr']) : $c['name_fr']) ?>
          </button>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="col-md-3">
        <select id="sort-select" class="form-select">
          <option value="default" data-i18n="sort_default">Par défaut</option>
          <option value="price_asc" data-i18n="sort_price_asc">Prix croissant</option>
          <option value="price_desc" data-i18n="sort_price_desc">Prix décroissant</option>
          <option value="popular" data-i18n="sort_popular">Popularité</option>
        </select>
      </div>
    </div>
  </div>

  <!-- Grille produits -->
  <div class="row g-4" id="products-grid">
    <?php foreach ($products as $i => $p):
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
         data-sort="<?= $p['sort_order'] ?>"
         data-views="<?= $p['views'] ?>"
         data-aos="fade-up" data-aos-delay="<?= ($i % 4) * 60 ?>">
      <div class="product-card"
           data-category="<?= sanitize($p['cat_slug'] ?? '') ?>"
           data-popular="<?= $p['is_popular'] ?>"
           data-promo="<?= $hasPromo ? 1 : 0 ?>">
        <div class="img-wrap">
          <img src="<?= $imgUrl ?>" alt="<?= sanitize($name) ?>" loading="lazy">
          <div class="badges">
            <?php if ($p['is_popular']): ?>
            <span class="badge-popular"><i class="bi bi-star-fill me-1"></i><span data-i18n="popular">Populaire</span></span>
            <?php endif; ?>
            <?php if ($hasPromo): ?>
            <span class="badge-promo"><i class="bi bi-percent me-1"></i><span data-i18n="promo">Promo</span></span>
            <?php endif; ?>
            <?php if (!$p['is_available']): ?>
            <span class="badge-out" data-i18n="out_of_stock">Rupture</span>
            <?php endif; ?>
          </div>
        </div>
        <div class="card-body">
          <?php if ($catName): ?>
          <small class="text-muted text-uppercase" style="font-size:.72rem;letter-spacing:.5px"><?= sanitize($catName) ?></small>
          <?php endif; ?>
          <div class="card-title mt-1"><?= sanitize($name) ?></div>
          <div class="card-text"><?= sanitize(mb_strimwidth($desc, 0, 90, '…')) ?></div>
          <div class="price-wrap">
            <span class="price-current"><?= formatPrice($displayPrice) ?></span>
            <?php if ($hasPromo): ?>
            <span class="price-old"><?= formatPrice($p['price']) ?></span>
            <?php endif; ?>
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
    <?php if (empty($products)): ?>
    <div class="col-12 text-center py-5 text-muted">
      <i class="bi bi-search" style="font-size:3rem"></i>
      <p class="mt-2">Aucun produit trouvé.</p>
    </div>
    <?php endif; ?>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
