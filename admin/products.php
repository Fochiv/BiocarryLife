<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/Database.php';
require_once __DIR__ . '/../includes/Auth.php';
require_once __DIR__ . '/../includes/functions.php';

Auth::requireLogin();
$db = Database::getInstance();

$action  = $_GET['action'] ?? 'list';
$editId  = intval($_GET['id'] ?? 0);
$message = '';
$error   = '';

// Traitement POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!Auth::verifyCsrf($_POST['csrf_token'] ?? '')) { $error = 'CSRF invalide.'; }
    else {
        $name_fr     = substr(trim($_POST['name_fr'] ?? ''), 0, 200);
        $name_en     = substr(trim($_POST['name_en'] ?? ''), 0, 200);
        $desc_fr     = trim($_POST['description_fr'] ?? '');
        $desc_en     = trim($_POST['description_en'] ?? '');
        $category_id = intval($_POST['category_id'] ?? 0) ?: null;
        $price       = floatval($_POST['price'] ?? 0);
        $promo_price = $_POST['promo_price'] !== '' ? floatval($_POST['promo_price']) : null;
        $is_popular  = intval($_POST['is_popular'] ?? 0);
        $is_available= intval($_POST['is_available'] ?? 1);

        // Upload image
        $imageName = $_POST['current_image'] ?? '';
        if (!empty($_FILES['image']['name'])) {
            $val = validateUploadedImage($_FILES['image']);
            if (!$val['ok']) { $error = $val['msg']; }
            else {
                try { $imageName = saveUploadedImage($_FILES['image']); }
                catch (Exception $e) { $error = $e->getMessage(); }
            }
        }

        if (!$error && $name_fr !== '') {
            $pid = intval($_POST['product_id'] ?? 0);
            if ($pid > 0) {
                $db->query(
                    'UPDATE products SET name_fr=?,name_en=?,description_fr=?,description_en=?,category_id=?,price=?,promo_price=?,is_popular=?,is_available=?,image=? WHERE id=?',
                    [$name_fr,$name_en,$desc_fr,$desc_en,$category_id,$price,$promo_price,$is_popular,$is_available,$imageName,$pid]
                );
                $db->query('INSERT INTO admin_logs (admin_id, action) VALUES (?,?)',[$_SESSION['admin_id'],"Produit #$pid modifié: $name_fr"]);
                $message = 'Produit mis à jour !';
            } else {
                $db->query(
                    'INSERT INTO products (name_fr,name_en,description_fr,description_en,category_id,price,promo_price,is_popular,is_available,image) VALUES (?,?,?,?,?,?,?,?,?,?)',
                    [$name_fr,$name_en,$desc_fr,$desc_en,$category_id,$price,$promo_price,$is_popular,$is_available,$imageName]
                );
                $db->query('INSERT INTO admin_logs (admin_id, action) VALUES (?,?)',[$_SESSION['admin_id'],"Nouveau produit: $name_fr"]);
                $message = 'Produit ajouté !';
            }
            header('Location: /admin/products.php?msg=' . urlencode($message)); exit;
        }
    }
}

// Suppression
if ($action === 'delete' && $editId > 0) {
    if (Auth::verifyCsrf($_GET['csrf'] ?? '')) {
        $db->query('DELETE FROM products WHERE id=?', [$editId]);
        header('Location: /admin/products.php?msg=Produit+supprim%C3%A9'); exit;
    }
}

// Toggle disponibilité AJAX
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_avail'])) {
    if (!Auth::verifyCsrf($_POST['csrf_token'] ?? '')) { jsonResponse(['error'=>'CSRF'],403); }
    $pid   = intval($_POST['product_id']);
    $avail = intval($_POST['is_available']);
    $db->query('UPDATE products SET is_available=? WHERE id=?', [$avail, $pid]);
    jsonResponse(['success'=>true]);
}

$message = $message ?: ($_GET['msg'] ?? '');
$categories = $db->fetchAll('SELECT * FROM categories WHERE parent_id IS NOT NULL ORDER BY sort_order ASC');

if ($action === 'edit' && $editId > 0) {
    $product = $db->fetchOne('SELECT * FROM products WHERE id=?', [$editId]);
}

// Liste
$search = trim($_GET['q'] ?? '');
$catFilter = $_GET['cat'] ?? '';
$where = ['1=1']; $params = [];
if ($search) { $where[] = '(p.name_fr LIKE ? OR p.name_en LIKE ?)'; $params[] = "%$search%"; $params[] = "%$search%"; }
if ($catFilter) { $where[] = 'c.slug = ?'; $params[] = $catFilter; }
$products = $db->fetchAll(
    'SELECT p.*, c.name_fr AS cat_name FROM products p LEFT JOIN categories c ON p.category_id=c.id WHERE '.implode(' AND ',$where).' ORDER BY p.created_at DESC',
    $params
);

$pageTitle  = 'Gestion des produits';
$activeMenu = 'products';
require_once __DIR__ . '/layout.php';
$csrfToken = Auth::getCsrfToken();
?>

<?php if ($message): ?><div class="alert alert-success"><i class="bi bi-check-circle me-2"></i><?= sanitize($message) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-danger"><i class="bi bi-x-circle me-2"></i><?= sanitize($error) ?></div><?php endif; ?>

<!-- Formulaire ajout/édition -->
<div class="info-card mb-4">
  <h6 class="fw-bold mb-3">
    <i class="bi bi-<?= ($action==='edit') ? 'pencil' : 'plus-circle' ?> text-green me-2"></i>
    <?= ($action==='edit') ? 'Modifier le produit' : 'Ajouter un produit' ?>
  </h6>
  <form method="POST" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?= sanitize($csrfToken) ?>">
    <input type="hidden" name="product_id" value="<?= ($action==='edit') ? $editId : 0 ?>">
    <input type="hidden" name="current_image" value="<?= sanitize($product['image'] ?? '') ?>">
    <div class="row g-3">
      <div class="col-md-6"><label class="form-label">Nom FR *</label>
        <input type="text" name="name_fr" class="form-control" required value="<?= sanitize($product['name_fr'] ?? '') ?>"></div>
      <div class="col-md-6"><label class="form-label">Nom EN</label>
        <input type="text" name="name_en" class="form-control" value="<?= sanitize($product['name_en'] ?? '') ?>"></div>
      <div class="col-md-6"><label class="form-label">Description FR</label>
        <textarea name="description_fr" class="form-control" rows="3"><?= sanitize($product['description_fr'] ?? '') ?></textarea></div>
      <div class="col-md-6"><label class="form-label">Description EN</label>
        <textarea name="description_en" class="form-control" rows="3"><?= sanitize($product['description_en'] ?? '') ?></textarea></div>
      <div class="col-md-3"><label class="form-label">Catégorie</label>
        <select name="category_id" class="form-select">
          <option value="">— Choisir —</option>
          <?php foreach ($categories as $c): ?>
          <option value="<?= $c['id'] ?>" <?= ($product['category_id'] ?? '')==$c['id']?'selected':'' ?>><?= sanitize($c['name_fr']) ?></option>
          <?php endforeach; ?>
        </select></div>
      <div class="col-md-3"><label class="form-label">Prix FCFA *</label>
        <input type="number" name="price" class="form-control" step="100" min="0" required value="<?= $product['price'] ?? '' ?>"></div>
      <div class="col-md-3"><label class="form-label">Prix promo FCFA</label>
        <input type="number" name="promo_price" class="form-control" step="100" min="0" value="<?= $product['promo_price'] ?? '' ?>"></div>
      <div class="col-md-3"><label class="form-label">Image</label>
        <input type="file" name="image" class="form-control" accept="image/*" onchange="previewImg(this)">
        <?php if (!empty($product['image'])): ?>
        <img src="<?= productImageUrl($product['image']) ?>" id="img-preview" style="height:60px;margin-top:.5rem;border-radius:6px">
        <?php else: ?><img id="img-preview" style="display:none;height:60px;margin-top:.5rem;border-radius:6px"><?php endif; ?>
      </div>
      <div class="col-md-3 d-flex align-items-end gap-3">
        <div class="form-check">
          <input type="checkbox" name="is_popular" value="1" class="form-check-input" id="chkPop" <?= ($product['is_popular'] ?? 0)?'checked':'' ?>>
          <label class="form-check-label" for="chkPop">Populaire</label>
        </div>
        <div class="form-check">
          <input type="checkbox" name="is_available" value="1" class="form-check-input" id="chkAvail" <?= ($product['is_available'] ?? 1)?'checked':'' ?>>
          <label class="form-check-label" for="chkAvail">Disponible</label>
        </div>
      </div>
      <div class="col-12 d-flex gap-2">
        <button type="submit" class="btn-bio"><i class="bi bi-save"></i> <?= ($action==='edit') ? 'Mettre à jour' : 'Ajouter' ?></button>
        <?php if ($action==='edit'): ?><a href="/admin/products.php" class="btn btn-outline-secondary">Annuler</a><?php endif; ?>
      </div>
    </div>
  </form>
</div>

<!-- Recherche -->
<form method="GET" class="d-flex gap-2 mb-3">
  <input type="text" name="q" class="form-control" placeholder="Rechercher..." value="<?= sanitize($search) ?>" style="max-width:300px">
  <select name="cat" class="form-select" style="max-width:200px">
    <option value="">Toutes catégories</option>
    <?php foreach ($categories as $c): ?>
    <option value="<?= $c['slug'] ?>" <?= $catFilter===$c['slug']?'selected':'' ?>><?= sanitize($c['name_fr']) ?></option>
    <?php endforeach; ?>
  </select>
  <button type="submit" class="btn-bio" style="padding:.45rem 1rem"><i class="bi bi-search"></i></button>
</form>

<!-- Liste produits -->
<div class="info-card">
  <div class="table-responsive">
    <table class="table table-hover align-middle" style="font-size:.88rem">
      <thead><tr><th>Image</th><th>Nom</th><th>Catégorie</th><th>Prix</th><th>Promo</th><th>Pop.</th><th>Dispo</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach ($products as $p): ?>
        <tr>
          <td><img src="<?= productImageUrl($p['image']??'') ?>" style="width:50px;height:40px;object-fit:cover;border-radius:6px"></td>
          <td><strong><?= sanitize($p['name_fr']) ?></strong></td>
          <td><small class="text-muted"><?= sanitize($p['cat_name']??'—') ?></small></td>
          <td><?= formatPrice($p['price']) ?></td>
          <td><?= $p['promo_price'] ? formatPrice($p['promo_price']) : '—' ?></td>
          <td><i class="bi bi-star<?= $p['is_popular']?'-fill text-warning':'' ?>"></i></td>
          <td>
            <div class="form-check form-switch">
              <input type="checkbox" class="form-check-input avail-toggle" data-id="<?= $p['id'] ?>" data-csrf="<?= sanitize($csrfToken) ?>" <?= $p['is_available']?'checked':'' ?>>
            </div>
          </td>
          <td>
            <a href="/admin/products.php?action=edit&id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-primary me-1" title="Modifier"><i class="bi bi-pencil"></i></a>
            <a href="/admin/products.php?action=delete&id=<?= $p['id'] ?>&csrf=<?= urlencode($csrfToken) ?>"
               class="btn btn-sm btn-outline-danger" title="Supprimer"
               onclick="return confirm('Supprimer ce produit ?')"><i class="bi bi-trash"></i></a>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($products)): ?><tr><td colspan="8" class="text-center text-muted py-4">Aucun produit</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<script>
function previewImg(input) {
  if (input.files && input.files[0]) {
    const reader = new FileReader();
    reader.onload = e => { const i = document.getElementById('img-preview'); i.src = e.target.result; i.style.display='block'; };
    reader.readAsDataURL(input.files[0]);
  }
}
document.querySelectorAll('.avail-toggle').forEach(cb => {
  cb.addEventListener('change', async function() {
    const fd = new FormData();
    fd.append('toggle_avail','1'); fd.append('product_id',this.dataset.id);
    fd.append('is_available', this.checked?1:0); fd.append('csrf_token', this.dataset.csrf);
    await fetch('/admin/products.php', {method:'POST', body:fd});
  });
});
</script>
<?php require_once __DIR__ . '/layout_end.php'; ?>
