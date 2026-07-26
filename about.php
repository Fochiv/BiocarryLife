<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/Database.php';
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'BiocarryLife';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Hero about -->
<section style="background:linear-gradient(135deg,var(--green-dark),var(--green-primary));padding:5rem 0;color:#fff">
  <div class="container text-center" data-aos="fade-up">
    <h1 style="font-weight:800" data-i18n="about_title">BiocarryLife, acteur du bio au Cameroun</h1>
    <p class="mt-3" style="opacity:.9;max-width:700px;margin:0 auto" data-i18n="about_text">
      Depuis 2014, BiocarryLife propose des produits 100% biologiques issus du terroir camerounais.
    </p>
  </div>
</section>

<div class="container py-5">
  <!-- Notre histoire -->
  <div class="row align-items-center g-5 mb-5">
    <div class="col-lg-6" data-aos="fade-right">
      <img src="/images/all_in_one.jpg" alt="BiocarryLife" class="rounded-xl w-100" style="box-shadow:var(--shadow)">
    </div>
    <div class="col-lg-6" data-aos="fade-left">
      <h2 class="mb-3" style="font-weight:800;color:var(--text-dark)">Notre Histoire</h2>
      <p>Fondée en 2014 à Douala, <strong>BiocarryLife</strong> est née d'une passion profonde pour le bien-être naturel et la valorisation des ressources biologiques du Cameroun.</p>
      <p>Notre engagement : vous offrir des produits 100% naturels, issus directement des producteurs locaux, pour prendre soin de vous au quotidien sans compromis sur la qualité.</p>
      <p>Avec deux boutiques à Bonanjo (Douala) et une présence en ligne active, nous servons des milliers de clients satisfaits chaque année.</p>
      <div class="d-flex gap-4 mt-4">
        <div class="text-center">
          <div style="font-size:2rem;font-weight:800;color:var(--green-primary)">10+</div>
          <div style="font-size:.85rem;color:var(--text-muted)">Années d'expérience</div>
        </div>
        <div class="text-center">
          <div style="font-size:2rem;font-weight:800;color:var(--green-primary)">2</div>
          <div style="font-size:.85rem;color:var(--text-muted)">Boutiques</div>
        </div>
        <div class="text-center">
          <div style="font-size:2rem;font-weight:800;color:var(--green-primary)">100%</div>
          <div style="font-size:.85rem;color:var(--text-muted)">Bio garanti</div>
        </div>
      </div>
    </div>
  </div>

  <!-- Production Cacao -->
  <div id="cacao" class="row align-items-center g-5 mb-5" style="padding-top:2rem">
    <div class="col-lg-6 order-lg-2" data-aos="fade-left">
      <img src="/images/huile_de_coco.jpg" alt="Production Cacao" class="rounded-xl w-100" style="box-shadow:var(--shadow)">
    </div>
    <div class="col-lg-6 order-lg-1" data-aos="fade-right">
      <div class="mb-2">
        <span class="badge" style="background:var(--green-pale);color:var(--green-primary);padding:.4rem 1rem;border-radius:20px;font-weight:600">
          <i class="bi bi-tree me-1"></i><span data-i18n="nav_cacao">Production Cacao</span>
        </span>
      </div>
      <h2 class="mb-3" style="font-weight:800;color:var(--text-dark)">Notre filière Cacao</h2>
      <p>Le Cameroun est l'un des principaux producteurs de cacao en Afrique. BiocarryLife travaille directement avec des agriculteurs certifiés bio pour vous proposer du cacao pur, riche en nutriments et sans traitements chimiques.</p>
      <p>Du verger à votre assiette, chaque étape de notre chaîne de production est contrôlée pour garantir la qualité et la traçabilité de nos produits à base de cacao.</p>
      <ul class="list-unstyled mt-3">
        <li class="mb-2"><i class="bi bi-check-circle-fill text-green me-2"></i>Cacao 100% issu de l'agriculture biologique</li>
        <li class="mb-2"><i class="bi bi-check-circle-fill text-green me-2"></i>Partenariat direct avec des producteurs locaux</li>
        <li class="mb-2"><i class="bi bi-check-circle-fill text-green me-2"></i>Transformation artisanale préservant les bienfaits naturels</li>
      </ul>
    </div>
  </div>

  <!-- Production Café -->
  <div id="cafe" class="row align-items-center g-5" style="padding-top:2rem">
    <div class="col-lg-6" data-aos="fade-right">
      <img src="/images/huile_de_cafe.jpg" alt="Production Café" class="rounded-xl w-100" style="box-shadow:var(--shadow)">
    </div>
    <div class="col-lg-6" data-aos="fade-left">
      <div class="mb-2">
        <span class="badge" style="background:var(--green-pale);color:var(--green-primary);padding:.4rem 1rem;border-radius:20px;font-weight:600">
          <i class="bi bi-cup-hot me-1"></i><span data-i18n="nav_coffee">Production Café</span>
        </span>
      </div>
      <h2 class="mb-3" style="font-weight:800;color:var(--text-dark)">Notre filière Café</h2>
      <p>Le café camerounais est reconnu mondialement pour ses arômes exceptionnels. Chez BiocarryLife, nous valorisons cette richesse en proposant des produits à base de café biologique de première qualité.</p>
      <p>De l'huile de café pour les soins de la peau au gommage au café pour le corps, nos produits exploitent toutes les vertus de cette plante remarquable.</p>
      <ul class="list-unstyled mt-3">
        <li class="mb-2"><i class="bi bi-check-circle-fill text-green me-2"></i>Café arabica et robusta d'origine camerounaise</li>
        <li class="mb-2"><i class="bi bi-check-circle-fill text-green me-2"></i>Propriétés antioxydantes et énergisantes</li>
        <li class="mb-2"><i class="bi bi-check-circle-fill text-green me-2"></i>Gamme cosmétique et alimentaire à base de café</li>
      </ul>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
