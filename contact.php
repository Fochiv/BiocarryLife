<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/Database.php';
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Nous Contacter';
require_once __DIR__ . '/includes/header.php';
?>

<div class="container py-5">
  <div class="section-title" data-aos="fade-up">
    <h2 data-i18n="contact_title">Nous Contacter</h2>
    <div class="divider"></div>
  </div>

  <div class="row g-5">
    <!-- Formulaire -->
    <div class="col-lg-7" data-aos="fade-right">
      <div class="info-card">
        <h5 class="mb-4"><i class="bi bi-envelope-fill text-green me-2"></i>Envoyez-nous un message</h5>
        <div id="contact-alert" class="alert" style="display:none"></div>
        <form id="contact-form">
          <div class="row g-3">
            <div class="col-sm-6">
              <label class="form-label">Nom *</label>
              <input type="text" name="name" class="form-control" placeholder="Votre nom" required data-i18n="contact_name">
            </div>
            <div class="col-sm-6">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control" placeholder="Votre email" data-i18n="contact_email">
            </div>
            <div class="col-sm-6">
              <label class="form-label">Téléphone</label>
              <input type="tel" name="phone" class="form-control" placeholder="Votre téléphone" data-i18n="contact_phone">
            </div>
            <div class="col-sm-6">
              <label class="form-label">Sujet</label>
              <input type="text" name="subject" class="form-control" placeholder="Sujet" data-i18n="contact_subject">
            </div>
            <div class="col-12">
              <label class="form-label">Message *</label>
              <textarea name="message" class="form-control" rows="5" placeholder="Votre message..." required data-i18n="contact_message"></textarea>
            </div>
            <div class="col-12">
              <button type="submit" class="btn-bio">
                <i class="bi bi-send"></i>
                <span data-i18n="contact_send">Envoyer</span>
              </button>
            </div>
          </div>
        </form>
      </div>
    </div>

    <!-- Infos de contact -->
    <div class="col-lg-5" data-aos="fade-left">
      <div class="info-card mb-4">
        <h5 class="mb-4"><i class="bi bi-info-circle-fill text-green me-2"></i>Informations de contact</h5>

        <div class="d-flex gap-3 mb-3">
          <div><i class="bi bi-telephone-fill" style="color:var(--green-primary);font-size:1.3rem"></i></div>
          <div>
            <div class="fw-600" style="font-weight:600">Téléphone / WhatsApp</div>
            <a href="tel:+237690316041" class="d-block"><?= PHONE_1 ?></a>
            <a href="tel:+237674493242" class="d-block"><?= PHONE_2 ?></a>
          </div>
        </div>

        <div class="d-flex gap-3 mb-3">
          <div><i class="bi bi-whatsapp" style="color:#25D366;font-size:1.3rem"></i></div>
          <div>
            <div class="fw-600" style="font-weight:600">WhatsApp</div>
            <a href="https://wa.me/237690316041" target="_blank">+237 690 316 041</a><br>
            <a href="https://wa.me/237674493242" target="_blank">+237 674 493 242</a>
          </div>
        </div>

        <div class="d-flex gap-3 mb-3">
          <div><i class="bi bi-geo-alt-fill" style="color:var(--green-primary);font-size:1.3rem"></i></div>
          <div>
            <div class="fw-600" style="font-weight:600">Boutiques</div>
            <span>Palais 2000, Bonanjo, Douala</span><br>
            <span>Face à la SCB, Bonanjo, Douala</span>
          </div>
        </div>

        <div class="d-flex gap-3">
          <div><i class="bi bi-clock-fill" style="color:var(--green-primary);font-size:1.3rem"></i></div>
          <div>
            <div class="fw-600" style="font-weight:600">Horaires</div>
            <span>06h00 – 23h00, tous les jours</span>
          </div>
        </div>
      </div>

      <!-- Réseaux sociaux -->
      <div class="info-card">
        <h5 class="mb-3"><i class="bi bi-share-fill text-green me-2"></i>Réseaux sociaux</h5>
        <div class="d-flex flex-wrap gap-2">
          <a href="https://www.facebook.com/profile.php?id=61589369042513" target="_blank" class="btn-bio" style="padding:.45rem 1rem;font-size:.88rem">
            <i class="bi bi-facebook"></i> Facebook
          </a>
          <a href="https://wa.me/237690316041" target="_blank" class="btn-whatsapp" style="padding:.45rem 1rem;font-size:.88rem">
            <i class="bi bi-whatsapp"></i> WhatsApp
          </a>
          <a href="https://www.tiktok.com/@biocarrylife" target="_blank" class="btn btn-dark" style="border-radius:30px;padding:.45rem 1rem;font-size:.88rem">
            <i class="bi bi-tiktok"></i> TikTok
          </a>
          <a href="https://www.linkedin.com/in/jean-aim%C3%A9-wokhui-03a1b2235/" target="_blank" class="btn btn-primary" style="background:#0077b5;border:none;border-radius:30px;padding:.45rem 1rem;font-size:.88rem">
            <i class="bi bi-linkedin"></i> LinkedIn
          </a>
        </div>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
