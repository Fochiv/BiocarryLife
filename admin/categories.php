<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/Database.php';
require_once __DIR__ . '/../includes/Auth.php';
require_once __DIR__ . '/../includes/functions.php';

Auth::requireLogin();
$db = Database::getInstance();
$message = ''; $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!Auth::verifyCsrf($_POST['csrf_token'] ?? '')) { $error = 'CSRF invalide.'; }
    else {
        $action    = $_POST['action'] ?? 'save';
        $id        = intval($_POST['cat_id'] ?? 0);
        $name_fr   = substr(trim($_POST['name_fr'] ?? ''), 0, 100);
        $name_en   = substr(trim($_POST['name_en'] ?? ''), 0, 100);
        $parent_id = intval($_POST['parent_id'] ?? 0) ?: null;
        $sort      = intval($_POST['sort_order'] ?? 0);
        if ($action === 'delete' && $id > 0) {
            $db->query('DELETE FROM categories WHERE id=?', [$id]);
            $message = 'Catégorie supprimée.';
        } elseif ($name_fr !== '') {
            $slug = slugify($name_fr);
            if ($id > 0) {
                $db->query('UPDATE categories SET name_fr=?,name_en=?,parent_id=?,slug=?,sort_order=? WHERE id=?',
                    [$name_fr,$name_en,$parent_id,$slug,$sort,$id]);
                $message = 'Catégorie mise à jour.';
            } else {
                $db->query('INSERT INTO categories (name_fr,name_en,parent_id,slug,sort_order) VALUES (?,?,?,?,?)',
                    [$name_fr,$name_en,$parent_id,$slug,$sort]);
                $message = 'Catégorie ajoutée.';
            }
        }
    }
}

$categories   = $db->fetchAll('SELECT c.*, p.name_fr AS parent_name FROM categories c LEFT JOIN categories p ON c.parent_id=p.id ORDER BY c.sort_order ASC, c.id ASC');
$rootCats     = $db->fetchAll('SELECT * FROM categories WHERE parent_id IS NULL ORDER BY sort_order ASC');

$pageTitle  = 'Catégories';
$activeMenu = 'categories';
require_once __DIR__ . '/layout.php';
$csrfToken = Auth::getCsrfToken();
?>

<?php if ($message): ?><div class="alert alert-success"><?= sanitize($message) ?></div><?php endif; ?>
<?php if ($error):   ?><div class="alert alert-danger"><?= sanitize($error) ?></div><?php endif; ?>

<div class="row g-4">
  <div class="col-lg-5">
    <div class="info-card">
      <h6 class="fw-bold mb-3"><i class="bi bi-plus-circle text-green me-2"></i>Ajouter une catégorie</h6>
      <form method="POST">
        <input type="hidden" name="csrf_token" value="<?= sanitize($csrfToken) ?>">
        <input type="hidden" name="action" value="save">
        <input type="hidden" name="cat_id" value="0">
        <div class="mb-3"><label class="form-label">Nom FR *</label>
          <input type="text" name="name_fr" class="form-control" required></div>
        <div class="mb-3"><label class="form-label">Nom EN</label>
          <input type="text" name="name_en" class="form-control"></div>
        <div class="mb-3"><label class="form-label">Parent</label>
          <select name="parent_id" class="form-select">
            <option value="">— Aucun (catégorie principale) —</option>
            <?php foreach ($rootCats as $rc): ?>
            <option value="<?= $rc['id'] ?>"><?= sanitize($rc['name_fr']) ?></option>
            <?php endforeach; ?>
          </select></div>
        <div class="mb-3"><label class="form-label">Ordre</label>
          <input type="number" name="sort_order" class="form-control" value="0" min="0"></div>
        <button type="submit" class="btn-bio"><i class="bi bi-save"></i> Ajouter</button>
      </form>
    </div>
  </div>

  <div class="col-lg-7">
    <div class="info-card">
      <h6 class="fw-bold mb-3"><i class="bi bi-tags text-green me-2"></i>Liste des catégories</h6>
      <div class="table-responsive">
        <table class="table table-hover" style="font-size:.88rem">
          <thead><tr><th>Nom</th><th>Slug</th><th>Parent</th><th>Ordre</th><th>Actions</th></tr></thead>
          <tbody>
            <?php foreach ($categories as $c): ?>
            <tr>
              <td><strong><?= sanitize($c['name_fr']) ?></strong><br><small class="text-muted"><?= sanitize($c['name_en'] ?? '') ?></small></td>
              <td><code><?= sanitize($c['slug']) ?></code></td>
              <td><?= sanitize($c['parent_name'] ?? '—') ?></td>
              <td><?= $c['sort_order'] ?></td>
              <td>
                <form method="POST" style="display:inline" onsubmit="return confirm('Supprimer ?')">
                  <input type="hidden" name="csrf_token" value="<?= sanitize($csrfToken) ?>">
                  <input type="hidden" name="action" value="delete">
                  <input type="hidden" name="cat_id" value="<?= $c['id'] ?>">
                  <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                </form>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/layout_end.php'; ?>
