<?php
$active = 'categories';
require_once __DIR__ . '/../includes/functions.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_check($_POST['csrf'] ?? '')) {
    $action = $_POST['action'] ?? '';
    if ($action === 'add') {
        $name = trim($_POST['name']);
        $parent_id = $_POST['parent_id'] !== '' ? (int)$_POST['parent_id'] : null;
        if ($name) {
            $pdo->prepare("INSERT INTO categories (name, slug, parent_id) VALUES (?, ?, ?)")
                ->execute([$name, slugify($name), $parent_id]);
            flash('success', 'Category added.');
        }
    } elseif ($action === 'delete') {
        $pdo->prepare("DELETE FROM categories WHERE id = ?")->execute([(int)$_POST['id']]);
        flash('success', 'Category deleted.');
    }
    redirect(SITE_URL . '/admin/categories.php');
}

$cats = $pdo->query("SELECT c.*, p.name AS parent_name FROM categories c LEFT JOIN categories p ON c.parent_id = p.id ORDER BY p.name, c.name")->fetchAll();
$top = $pdo->query("SELECT id, name FROM categories WHERE parent_id IS NULL ORDER BY name")->fetchAll();

include __DIR__ . '/_header.php';
?>

<h3>Categories</h3>
<div class="row">
  <div class="col-md-4">
    <div class="card"><div class="card-body">
      <h5>Add Category</h5>
      <form method="post">
        <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
        <input type="hidden" name="action" value="add">
        <div class="mb-3"><label class="form-label">Name</label><input name="name" class="form-control" required></div>
        <div class="mb-3"><label class="form-label">Parent (optional)</label>
          <select name="parent_id" class="form-select">
            <option value="">None (top-level)</option>
            <?php foreach ($top as $t): ?><option value="<?= $t['id'] ?>"><?= e($t['name']) ?></option><?php endforeach; ?>
          </select>
        </div>
        <button class="btn btn-primary">Add</button>
      </form>
    </div></div>
  </div>
  <div class="col-md-8">
    <div class="card"><div class="card-body p-0">
    <table class="table mb-0">
      <thead><tr><th>Name</th><th>Slug</th><th>Parent</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($cats as $c): ?>
        <tr>
          <td><?= e($c['name']) ?></td>
          <td><code><?= e($c['slug']) ?></code></td>
          <td><?= e($c['parent_name'] ?? '—') ?></td>
          <td>
            <form method="post" class="d-inline" onsubmit="return confirm('Delete this category?')">
              <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
              <input type="hidden" name="action" value="delete">
              <input type="hidden" name="id" value="<?= $c['id'] ?>">
              <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
    </div></div>
  </div>
</div>

<?php include __DIR__ . '/_footer.php'; ?>
