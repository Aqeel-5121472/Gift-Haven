<?php
require_once __DIR__ . '/includes/functions.php';

$slug = $_GET['slug'] ?? '';
$stmt = $pdo->prepare("SELECT p.*, c.name AS category_name, c.slug AS category_slug FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.slug = ?");
$stmt->execute([$slug]);
$p = $stmt->fetch();

if (!$p) { http_response_code(404); echo 'Product not found'; exit; }

$related = $pdo->prepare("SELECT * FROM products WHERE category_id = ? AND id != ? ORDER BY RAND() LIMIT 4");
$related->execute([$p['category_id'], $p['id']]);
$related = $related->fetchAll();

$page_title = $p['name'];
$meta_desc = $p['meta_description'] ?: mb_substr(strip_tags($p['description']), 0, 160);
include __DIR__ . '/includes/header.php';
?>

<div class="container py-4">
  <nav aria-label="breadcrumb">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="<?= SITE_URL ?>">Home</a></li>
      <?php if ($p['category_slug']): ?>
        <li class="breadcrumb-item"><a href="<?= SITE_URL ?>/shop.php?category=<?= e($p['category_slug']) ?>"><?= e($p['category_name']) ?></a></li>
      <?php endif; ?>
      <li class="breadcrumb-item active"><?= e($p['name']) ?></li>
    </ol>
  </nav>

  <div class="row">
    <div class="col-md-6">
      <img src="<?= get_product_image($p['image']) ?>" class="img-fluid rounded shadow-sm" alt="<?= e($p['name']) ?>">
    </div>
    <div class="col-md-6">
      <h1 class="h2"><?= e($p['name']) ?></h1>
      <div class="my-3">
        <?php if (!empty($p['sale_price']) && $p['sale_price'] < $p['price']): ?>
          <span class="h3 text-danger"><?= format_price($p['sale_price']) ?></span>
          <span class="text-muted text-decoration-line-through ms-2"><?= format_price($p['price']) ?></span>
          <span class="badge bg-success ms-2">Save <?= format_price($p['price'] - $p['sale_price']) ?></span>
        <?php else: ?>
          <span class="h3"><?= format_price($p['price']) ?></span>
        <?php endif; ?>
      </div>

      <p class="text-muted"><?= nl2br(e($p['description'])) ?></p>

      <p>
        <strong>Availability:</strong>
        <?php if ($p['stock'] > 0): ?>
          <span class="text-success">In Stock (<?= (int)$p['stock'] ?> left)</span>
        <?php else: ?>
          <span class="text-danger">Out of Stock</span>
        <?php endif; ?>
      </p>

      <?php if ($p['stock'] > 0): ?>
      <form action="<?= SITE_URL ?>/cart.php" method="post" class="row g-2 align-items-end">
        <input type="hidden" name="action" value="add">
        <input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>">
        <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
        <div class="col-auto">
          <label class="form-label">Qty</label>
          <input type="number" name="quantity" value="1" min="1" max="<?= (int)$p['stock'] ?>" class="form-control" style="width:80px;">
        </div>
        <div class="col-auto">
          <button class="btn btn-primary btn-lg"><i class="bi bi-cart-plus"></i> Add to Cart</button>
        </div>
      </form>
      <?php endif; ?>

      <hr>
      <div class="small text-muted">
        <p><i class="bi bi-truck"></i> Free shipping on orders over $100</p>
        <p><i class="bi bi-arrow-counterclockwise"></i> 30-day return policy</p>
        <p><i class="bi bi-shield-check"></i> Secure checkout via Stripe & PayPal</p>
      </div>
    </div>
  </div>

  <?php if ($related): ?>
  <section class="mt-5">
    <h4>You May Also Like</h4>
    <div class="row g-3">
      <?php foreach ($related as $p): include __DIR__ . '/includes/product-card.php'; endforeach; ?>
    </div>
  </section>
  <?php endif; ?>
</div>

<script type="application/ld+json">
{
  "@context": "https://schema.org/",
  "@type": "Product",
  "name": "<?= e($p['name']) ?>",
  "description": "<?= e($meta_desc) ?>",
  "offers": {
    "@type": "Offer",
    "price": "<?= e($p['sale_price'] ?: $p['price']) ?>",
    "priceCurrency": "USD",
    "availability": "<?= $p['stock'] > 0 ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock' ?>"
  }
}
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
