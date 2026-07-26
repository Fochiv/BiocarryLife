<?php
/**
 * Pied de page commun — BiocarryLife
 */
?>
<!-- ===== BOUTONS FLOTTANTS ===== -->
<a id="btn-whatsapp-float" href="https://wa.me/237690316041?text=Bonjour%20BiocarryLife%2C%20je%20souhaite%20passer%20une%20commande." target="_blank" title="Commander via WhatsApp">
  <i class="bi bi-whatsapp"></i>
</a>
<button id="btn-back-top" title="Retour en haut">
  <i class="bi bi-arrow-up"></i>
</button>

<!-- ===== FOOTER ===== -->
<footer>
  <div class="container">
    <div class="row g-4">
      <!-- Marque -->
      <div class="col-lg-4">
        <div class="d-flex align-items-center gap-2 mb-3">
          <img src="/logo.jpg" alt="BiocarryLife" style="height:48px;border-radius:8px">
          <div>
            <div style="color:#fff;font-size:1.1rem;font-weight:700">BiocarryLife</div>
            <div style="color:var(--gold);font-size:.82rem;font-style:italic" data-i18n="slogan">Tout est bio chez nous</div>
          </div>
        </div>
        <p style="font-size:.9rem">Produits 100% biologiques du Cameroun depuis 2014. Cacao, café, cosmétiques naturels et bien-être.</p>
        <div class="social-links mt-3">
          <a href="https://www.facebook.com/profile.php?id=61589369042513" target="_blank" title="Facebook"><i class="bi bi-facebook"></i></a>
          <a href="https://wa.me/237690316041" target="_blank" title="WhatsApp"><i class="bi bi-whatsapp"></i></a>
          <a href="https://www.linkedin.com/in/jean-aim%C3%A9-wokhui-03a1b2235/" target="_blank" title="LinkedIn"><i class="bi bi-linkedin"></i></a>
          <a href="https://www.tiktok.com/@biocarrylife" target="_blank" title="TikTok"><i class="bi bi-tiktok"></i></a>
        </div>
      </div>

      <!-- Liens rapides -->
      <div class="col-lg-2 col-6">
        <h5 style="font-size:.95rem">Navigation</h5>
        <ul class="list-unstyled" style="font-size:.88rem">
          <li class="mb-1"><a href="/"><i class="bi bi-house me-1"></i><span data-i18n="nav_home">Accueil</span></a></li>
          <li class="mb-1"><a href="/about.php"><i class="bi bi-info-circle me-1"></i><span data-i18n="nav_about">BiocarryLife</span></a></li>
          <li class="mb-1"><a href="/products.php"><i class="bi bi-grid me-1"></i><span data-i18n="nav_products">Produits Bio</span></a></li>
          <li class="mb-1"><a href="/stores.php"><i class="bi bi-shop me-1"></i><span data-i18n="nav_stores">Boutiques</span></a></li>
          <li class="mb-1"><a href="/contact.php"><i class="bi bi-envelope me-1"></i><span data-i18n="nav_contact">Contact</span></a></li>
        </ul>
      </div>

      <!-- Produits -->
      <div class="col-lg-2 col-6">
        <h5 style="font-size:.95rem">Nos produits</h5>
        <ul class="list-unstyled" style="font-size:.88rem">
          <li class="mb-1"><a href="/products.php?cat=alimentaires">Alimentaires</a></li>
          <li class="mb-1"><a href="/products.php?cat=cosmetiques">Cosmétiques</a></li>
          <li class="mb-1"><a href="/products.php?cat=bien-etre">Bien-être</a></li>
          <li class="mb-1"><a href="/restauration.php">Restauration</a></li>
          <li class="mb-1"><a href="/faq.php"><span data-i18n="footer_faq">FAQ</span></a></li>
          <li class="mb-1"><a href="/legal.php"><span data-i18n="footer_legal">Mentions légales</span></a></li>
        </ul>
      </div>

      <!-- Contact -->
      <div class="col-lg-4">
        <h5 style="font-size:.95rem">Nous contacter</h5>
        <ul class="list-unstyled" style="font-size:.88rem">
          <li class="mb-2">
            <i class="bi bi-geo-alt-fill me-2" style="color:var(--gold)"></i>
            Bonanjo, Douala, Cameroun
          </li>
          <li class="mb-2">
            <i class="bi bi-telephone-fill me-2" style="color:var(--gold)"></i>
            <a href="tel:+237690316041"><?= PHONE_1 ?></a> /
            <a href="tel:+237674493242"><?= PHONE_2 ?></a>
          </li>
          <li class="mb-2">
            <i class="bi bi-whatsapp me-2" style="color:var(--gold)"></i>
            <a href="https://wa.me/237690316041">WhatsApp</a> /
            <a href="https://wa.me/237674493242">WhatsApp 2</a>
          </li>
          <li class="mb-2">
            <i class="bi bi-clock-fill me-2" style="color:var(--gold)"></i>
            <span data-i18n="hours">06h00 – 23h00, tous les jours</span>
          </li>
        </ul>
      </div>
    </div>

    <hr class="mt-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center" style="font-size:.82rem">
      <span>&copy; <?= date('Y') ?> BiocarryLife — <span data-i18n="footer_rights">Tous droits réservés</span></span>
      <span>Douala, Cameroun 🇨🇲</span>
    </div>
  </div>
</footer>

<!-- ===== SCRIPTS ===== -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script src="/assets/js/i18n.js"></script>
<script src="/assets/js/cart.js"></script>
<script src="/assets/js/main.js"></script>
</body>
</html>
