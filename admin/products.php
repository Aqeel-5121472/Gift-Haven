<?php
$active = 'products';
require_once __DIR__ . '/../includes/functions.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_check($_POST['csrf'] ?? '')) {
    if (($_POST['action'] ?? '') === 'delete') {
        $id = (int)$_POST['id'];
        $stmt = $pdo->prepare("SELECT image FROM products WHERE id = ?");
        $stmt->execute([$id]);
        if ($p = $stmt->fetch()) {
            $imgPath = __DIR__ . '/../assets/images/products/' . $p['image'];
            if ($p['image'] && file_exists($imgPath)) @unlink($imgPath);
        }
        $pdo->prepare("DELETE FROM products WHERE id = ?")->execute([$id]);
        flash('success', 'Product deleted.');
        redirect(SITE_URL . '/admin/products.php');
    }
}

$products = $pdo->query("SELECT p.*, c.name AS category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.created_at DESC")->fetchAll();

include __DIR__ . '/_header.php';
?>

<div class="d-flex justify-content-between mb-3">
  <h3>Products (<?= count($products) ?>)</h3>
  <a href="<?= SITE_URL ?>/admin/add-product.php" class="btn btn-primary"><i class="bi bi-plus"></i> Add Product</a>
</div>

<div class="card"><div class="card-body p-0">
<table class="table mb-0">
  <thead><tr><th>Image</th><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th>Featured</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($products as $p): ?>
    <tr>
      <td><img src="<?= get_product_image($p['image']) ?>" width="50" class="rounded"></td>
      <td><?= e($p['name']) ?></td>
      <td><?= e($p['category_name']) ?></td>
      <td><?= format_price($p['sale_price'] ?: $p['price']) ?></td>
      <td><?= $p['stock'] ?></td>
      <td><?= $p['featured'] ? '<span class="badge bg-success">Yes</span>' : '<span class="badge bg-secondary">No</span>' ?></td>
      <td>
        <a href="<?= SITE_URL ?>/admin/edit-product.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
        <form method="post" class="d-inline" onsubmit="return confirm('Delete this product?')">
          <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
          <input type="hidden" name="action" value="delete">
          <input type="hidden" name="id" value="<?= $p['id'] ?>">
          <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div></div>

<?php include __DIR__ . '/_footer.php'; ?>
