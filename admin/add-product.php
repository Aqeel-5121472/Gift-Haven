<?php
$active = 'products';
require_once __DIR__ . '/../includes/functions.php';
require_admin();

$errors = [];
$old = ['name'=>'','description'=>'','price'=>'','sale_price'=>'','stock'=>'','category_id'=>'','occasion'=>'','gender'=>'unisex','featured'=>0,'meta_title'=>'','meta_description'=>''];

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
        $old = compact('name','description','price','sale_price','stock','category_id','occasion','gender','featured','meta_title','meta_description');

        if (!$name) $errors[] = 'Name is required.';
        if ($price <= 0) $errors[] = 'Price must be greater than 0.';

        $image_name = null;
        if (!empty($_FILES['image']['tmp_name'])) {
            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg','jpeg','png','gif','webp'];
            if (!in_array($ext, $allowed)) {
                $errors[] = 'Image must be JPG, PNG, GIF, or WebP.';
            } elseif ($_FILES['image']['size'] > 5 * 1024 * 1024) {
                $errors[] = 'Image must be under 5MB.';
            } else {
                $image_name = uniqid('p_') . '.' . $ext;
                move_uploaded_file($_FILES['image']['tmp_name'], __DIR__ . '/../assets/images/products/' . $image_name);
            }
        }

        if (empty($errors)) {
            $slug = slugify($name);
            $stmt = $pdo->prepare("INSERT INTO products (name, slug, description, price, sale_price, stock, category_id, image, occasion, gender, featured, meta_title, meta_description) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$name, $slug, $description, $price, $sale_price, $stock, $category_id, $image_name, $occasion, $gender, $featured, $meta_title, $meta_desc]);
            flash('success', 'Product added successfully.');
            redirect(SITE_URL . '/admin/products.php');
        }
    }
}

$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();
include __DIR__ . '/_header.php';
?>

<h3>Add Product</h3>
<?php foreach ($errors as $err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endforeach; ?>

<form method="post" enctype="multipart/form-data" class="card"><div class="card-body">
  <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
  <div class="row g-3">
    <div class="col-md-8"><label class="form-label">Name *</label><input name="name" class="form-control" value="<?= e($old['name']) ?>" required></div>
    <div class="col-md-4"><label class="form-label">Category *</label><select name="category_id" class="form-select" required>
      <option value="">Choose...</option>
      <?php foreach ($categories as $c): ?><option value="<?= $c['id'] ?>" <?= $old['category_id'] == $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option><?php endforeach; ?>
    </select></div>
    <div class="col-12"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="4"><?= e($old['description']) ?></textarea></div>
    <div class="col-md-3"><label class="form-label">Price *</label><input type="number" step="0.01" name="price" class="form-control" value="<?= e($old['price']) ?>" required></div>
    <div class="col-md-3"><label class="form-label">Sale Price</label><input type="number" step="0.01" name="sale_price" class="form-control" value="<?= e($old['sale_price']) ?>"></div>
    <div class="col-md-3"><label class="form-label">Stock</label><input type="number" name="stock" class="form-control" value="<?= e($old['stock'] ?: 0) ?>"></div>
    <div class="col-md-3"><label class="form-label">Gender</label><select name="gender" class="form-select">
      <?php foreach (['unisex','male','female'] as $g): ?><option value="<?= $g ?>" <?= $old['gender'] === $g ? 'selected' : '' ?>><?= ucfirst($g) ?></option><?php endforeach; ?>
    </select></div>
    <div class="col-md-6"><label class="form-label">Occasion (anniversary/birthday/love)</label><input name="occasion" class="form-control" value="<?= e($old['occasion']) ?>"></div>
    <div class="col-md-6"><label class="form-label">Image</label><input type="file" name="image" class="form-control" accept="image/*"></div>
    <div class="col-md-12"><label class="form-label">Meta Title (SEO)</label><input name="meta_title" class="form-control" value="<?= e($old['meta_title']) ?>"></div>
    <div class="col-md-12"><label class="form-label">Meta Description (SEO)</label><textarea name="meta_description" class="form-control" rows="2"><?= e($old['meta_description']) ?></textarea></div>
    <div class="col-12"><div class="form-check"><input type="checkbox" name="featured" class="form-check-input" id="ft" <?= $old['featured'] ? 'checked' : '' ?>><label class="form-check-label" for="ft">Featured Product</label></div></div>
  </div>
  <button class="btn btn-primary mt-3">Save Product</button>
  <a href="<?= SITE_URL ?>/admin/products.php" class="btn btn-link">Cancel</a>
</div></form>

<?php include __DIR__ . '/_footer.php'; ?>
