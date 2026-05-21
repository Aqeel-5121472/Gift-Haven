<?php
require_once __DIR__ . '/includes/functions.php';

$category_slug = $_GET['category'] ?? null;
$min_price = isset($_GET['min']) ? (float)$_GET['min'] : null;
$max_price = isset($_GET['max']) ? (float)$_GET['max'] : null;
$occasion = $_GET['occasion'] ?? null;
$gender = $_GET['gender'] ?? null;
$sort = $_GET['sort'] ?? 'newest';

$where = ['1=1'];
$params = [];

if ($category_slug) {
    $stmt = $pdo->prepare("SELECT id FROM categories WHERE slug = ?");
    $stmt->execute([$category_slug]);
    $cat = $stmt->fetch();
    if ($cat) {
        $child_ids = $pdo->prepare("SELECT id FROM categories WHERE parent_id = ?");
        $child_ids->execute([$cat['id']]);
        $ids = array_column($child_ids->fetchAll(), 'id');
        $ids[] = $cat['id'];
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $where[] = "p.category_id IN ($placeholders)";
        $params = array_merge($params, $ids);
    }
}
if ($min_price !== null) { $where[] = "p.price >= ?"; $params[] = $min_price; }
if ($max_price !== null) { $where[] = "p.price <= ?"; $params[] = $max_price; }
if ($occasion) { $where[] = "p.occasion = ?"; $params[] = $occasion; }
if ($gender) { $where[] = "p.gender = ?"; $params[] = $gender; }

$order = match($sort) {
    'price_asc' => 'p.price ASC',
    'price_desc' => 'p.price DESC',
    'name' => 'p.name ASC',
    default => 'p.created_at DESC',
};

$sql = "SELECT p.* FROM products p WHERE " . implode(' AND ', $where) . " ORDER BY $order";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

$page_title = $category_slug ? ucwords(str_replace('-', ' ', $category_slug)) : 'Shop';
include __DIR__ . '/includes/header.php';
?>

<div class="container py-4">
  <div class="row">
    <aside class="col-md-3">
      <div class="card mb-3">
        <div class="card-body">
          <h6 class="card-title">Filters</h6>
          <form method="get">
            <input type="hidden" name="category" value="<?= e($category_slug) ?>">

            <label class="form-label small">Price Range</label>
            <div class="d-flex gap-2 mb-3">
              <input type="number" class="form-control form-control-sm" name="min" placeholder="Min" value="<?= e($_GET['min'] ?? '') ?>">
              <input type="number" class="form-control form-control-sm" name="max" placeholder="Max" value="<?= e($_GET['max'] ?? '') ?>">
            </div>

            <label class="form-label small">Occasion</label>
            <select name="occasion" class="form-select form-select-sm mb-3">
              <option value="">Any</option>
              <option value="anniversary" <?= $occasion === 'anniversary' ? 'selected' : '' ?>>Anniversary</option>
              <option value="birthday" <?= $occasion === 'birthday' ? 'selected' : '' ?>>Birthday</option>
              <option value="love" <?= $occasion === 'love' ? 'selected' : '' ?>>Love</option>
            </select>

            <label class="form-label small">Gender</label>
            <select name="gender" class="form-select form-select-sm mb-3">
              <option value="">Any</option>
              <option value="male" <?= $gender === 'male' ? 'selected' : '' ?>>Men</option>
              <option value="female" <?= $gender === 'female' ? 'selected' : '' ?>>Women</option>
              <option value="unisex" <?= $gender === 'unisex' ? 'selected' : '' ?>>Unisex</option>
            </select>

            <button class="btn btn-primary btn-sm w-100">Apply Filters</button>
            <a href="<?= SITE_URL ?>/shop.php" class="btn btn-link btn-sm w-100">Clear</a>
          </form>
        </div>
      </div>
    </aside>

    <main class="col-md-9">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0"><?= e($page_title) ?> <small class="text-muted">(<?= count($products) ?> items)</small></h4>
        <form method="get" class="d-flex align-items-center">
          <?php foreach ($_GET as $k => $v): if ($k === 'sort') continue; ?>
            <input type="hidden" name="<?= e($k) ?>" value="<?= e($v) ?>">
          <?php endforeach; ?>
          <label class="me-2 small">Sort:</label>
          <select name="sort" class="form-select form-select-sm" onchange="this.form.submit()">
            <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>>Newest</option>
            <option value="price_asc" <?= $sort === 'price_asc' ? 'selected' : '' ?>>Price: Low to High</option>
            <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>Price: High to Low</option>
            <option value="name" <?= $sort === 'name' ? 'selected' : '' ?>>Name A-Z</option>
          </select>
        </form>
      </div>

      <?php if (empty($products)): ?>
        <div class="alert alert-info">No products found matching your filters.</div>
      <?php else: ?>
        <div class="row g-3">
          <?php foreach ($products as $p): include __DIR__ . '/includes/product-card.php'; endforeach; ?>
        </div>
      <?php endif; ?>
    </main>
  </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
