<?php
require_once __DIR__ . '/includes/functions.php';
$page_title = 'Home';
$meta_desc = 'Shop premium gifts, jewelry, watches, handbags and shoes online. Free shipping on orders over $100.';

$featured = $pdo->query("SELECT p.*, c.slug AS category_slug FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.featured = 1 ORDER BY p.created_at DESC LIMIT 8")->fetchAll();
$latest = $pdo->query("SELECT p.*, c.slug AS category_slug FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.created_at DESC LIMIT 8")->fetchAll();
$top_cats = get_categories($pdo);

include __DIR__ . '/includes/header.php';
?>

<section class="hero py-5 bg-light">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-md-6">
        <h1 class="display-4 fw-bold">Gifts That Speak From The Heart</h1>
        <p class="lead text-muted">Hand-picked jewelry, watches, handbags, shoes, and surprise hampers for every special occasion.</p>
        <a href="<?= SITE_URL ?>/shop.php" class="btn btn-primary btn-lg me-2">Shop Now</a>
        <a href="<?= SITE_URL ?>/shop.php?category=gifts" class="btn btn-outline-primary btn-lg">Explore Gifts</a>
      </div>
      <div class="col-md-6 text-center">
        <i class="bi bi-gift-fill text-primary" style="font-size: 12rem;"></i>
      </div>
    </div>
  </div>
</section>

<section class="py-5">
  <div class="container">
    <h2 class="text-center mb-4">Shop by Category</h2>
    <div class="row g-3">
      <?php foreach ($top_cats as $cat):
        $icons = ['gifts'=>'bi-gift', 'jewelry'=>'bi-gem', 'accessories'=>'bi-watch', 'footwear'=>'bi-bag-heart'];
        $icon = $icons[$cat['slug']] ?? 'bi-tag';
      ?>
        <div class="col-6 col-md-3">
          <a href="<?= SITE_URL ?>/shop.php?category=<?= e($cat['slug']) ?>" class="text-decoration-none">
            <div class="card text-center h-100 category-card">
              <div class="card-body">
                <i class="bi <?= $icon ?> text-primary" style="font-size: 3rem;"></i>
                <h5 class="mt-3"><?= e($cat['name']) ?></h5>
              </div>
            </div>
          </a>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php if ($featured): ?>
<section class="py-5 bg-light">
  <div class="container">
    <h2 class="text-center mb-4">Featured Products</h2>
    <div class="row g-3">
      <?php foreach ($featured as $p): include __DIR__ . '/includes/product-card.php'; endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="py-5">
  <div class="container">
    <h2 class="text-center mb-4">New Arrivals</h2>
    <div class="row g-3">
      <?php foreach ($latest as $p): include __DIR__ . '/includes/product-card.php'; endforeach; ?>
    </div>
  </div>
</section>

<section class="py-5 bg-primary text-white">
  <div class="container text-center">
    <h3>Get 10% Off Your First Order</h3>
    <p>Use code <strong>WELCOME10</strong> at checkout</p>
    <a href="<?= SITE_URL ?>/shop.php" class="btn btn-light btn-lg">Start Shopping</a>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
