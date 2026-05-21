<?php
$active = 'products';
require_once __DIR__ . '/../includes/functions.php';
require_admin();

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$p = $stmt->fetch();
if (!$p) { flash('error', 'Product not found.'); redirect(SITE_URL . '/admin/products.php'); }

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check($_POST['csrf'] ?? '')) {
        $errors[] = 'Invalid form.';
    } else {
        $name = trim($_POST['name']);
        $description = trim($_POST['description']);
        $price = (float)$_POST['price'];
        $sale_price = $_POST['sale_price'] !== '' ? (float)$_POST['sale_price'] : null;
        $stock = (int)$_POST['stock'];
        $category_id = (int)$_POST['category_id'];
        $occasion = trim($_POST['occasion']) ?: null;
        $gender = $_POST['gender'] ?? 'unisex';
        $featured = isset($_POST['featured']) ? 1 : 0;
        $meta_title = trim($_POST['meta_title']);
        $meta_desc = trim($_POST['meta_description']);

        if (!$name) $errors[] = 'Name is required.';
        if ($price <= 0) $errors[] = 'Price must be > 0.';

        $image_name = $p['image'];
        if (!empty($_FILES['image']['tmp_name'])) {
            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg','jpeg','png','gif','webp'];
            if (in_array($ext, $allowed) && $_FILES['image']['size'] <= 5*1024*1024) {
                $image_name = uniqid('p_') . '.' . $ext;
                move_uploaded_file($_FILES['image']['tmp_name'], __DIR__ . '/../assets/images/products/' . $image_name);
                if ($p['image']) @unlink(__DIR__ . '/../assets/images/products/' . $p['image']);
            } else {
                $errors[] = 'Invalid image (must be JPG/PNG/GIF/WebP, max 5MB).';
            }
        }

        if (empty($errors)) {
            $slug = slugify($name);
            $stmt = $pdo->prepare("UPDATE products SET name=?, slug=?, description=?, price=?, sale_price=?, stock=?, category_id=?, image=?, occasion=?, gender=?, featured=?, meta_title=?, meta_description=? WHERE id=?");
            $stmt->execute([$name, $slug, $description, $price, $sale_price, $stock, $category_id, $image_name, $occasion, $gender, $featured, $meta_title, $meta_desc, $id]);
            flash('success', 'Product updated.');
            redirect(SITE_URL . '/admin/products.php');
        }
        $p = array_merge($p, $_POST);
        $p['image'] = $image_name;
    }
}

$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();
include __DIR__ . '/_header.php';
?>

<h3>Edit Product</h3>
<?php foreach ($errors as $err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endforeach; ?>

<form method="post" enctype="multipart/form-data" class="card"><div class="card-body">
  <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
  <div class="row g-3">
    <div class="col-md-8"><label class="form-label">Name *</label><input name="name" class="form-control" value="<?= e($p['name']) ?>" required></div>
    <div class="col-md-4"><label class="form-label">Category *</label><select name="category_id" class="form-select" required>
      <?php foreach ($categories as $c): ?><option value="<?= $c['id'] ?>" <?= $p['category_id'] == $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option><?php endforeach; ?>
    </select></div>
    <div class="col-12"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="4"><?= e($p['description']) ?></textarea></div>
    <div class="col-md-3"><label class="form-label">Price *</label><input type="number" step="0.01" name="price" class="form-control" value="<?= e($p['price']) ?>" required></div>
    <div class="col-md-3"><label class="form-label">Sale Price</label><input type="number" step="0.01" name="sale_price" class="form-control" value="<?= e($p['sale_price']) ?>"></div>
    <div class="col-md-3"><label class="form-label">Stock</label><input type="number" name="stock" class="form-control" value="<?= e($p['stock']) ?>"></div>
    <div class="col-md-3"><label class="form-label">Gender</label><select name="gender" class="form-select">
      <?php foreach (['unisex','male','female'] as $g): ?><option value="<?= $g ?>" <?= $p['gender'] === $g ? 'selected' : '' ?>><?= ucfirst($g) ?></option><?php endforeach; ?>
    </select></div>
    <div class="col-md-6"><label class="form-label">Occasion</label><input name="occasion" class="form-control" value="<?= e($p['occasion']) ?>"></div>
    <div class="col-md-6"><label class="form-label">Image</label>
      <?php if ($p['image']): ?><div><img src="<?= get_product_image($p['image']) ?>" width="100" class="mb-2 rounded"></div><?php endif; ?>
      <input type="file" name="image" class="form-control" accept="image/*">
    </div>
    <div class="col-md-12"><label class="form-label">Meta Title</label><input name="meta_title" class="form-control" value="<?= e($p['meta_title']) ?>"></div>
    <div class="col-md-12"><label class="form-label">Meta Description</label><textarea name="meta_description" class="form-control" rows="2"><?= e($p['meta_description']) ?></textarea></div>
    <div class="col-12"><div class="form-check"><input type="checkbox" name="featured" class="form-check-input" id="ft" <?= $p['featured'] ? 'checked' : '' ?>><label class="form-check-label" for="ft">Featured Product</label></div></div>
  </div>
  <button class="btn btn-primary mt-3">Update Product</button>
  <a href="<?= SITE_URL ?>/admin/products.php" class="btn btn-link">Cancel</a>
</div></form>

<?php include __DIR__ . '/_footer.php'; ?>
