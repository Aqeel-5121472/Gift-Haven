<?php
require_once __DIR__ . '/includes/functions.php';

$q = trim($_GET['q'] ?? '');
$products = [];
if ($q !== '') {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE name LIKE ? OR description LIKE ? OR occasion LIKE ? ORDER BY featured DESC, name ASC");
    $like = "%$q%";
    $stmt->execute([$like, $like, $like]);
    $products = $stmt->fetchAll();
}

$page_title = "Search: $q";
include __DIR__ . '/includes/header.php';
?>

<div class="container py-4">
  <h3>Search results for "<?= e($q) ?>"</h3>
  <p class="text-muted"><?= count($products) ?> products found</p>

  <?php if (empty($products)): ?>
    <div class="alert alert-info">No products matched your search. Try different keywords.</div>
  <?php else: ?>
    <div class="row g-3">
      <?php foreach ($products as $p): include __DIR__ . '/includes/product-card.php'; endforeach; ?>
    </div>
  <?php endif; ?>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
