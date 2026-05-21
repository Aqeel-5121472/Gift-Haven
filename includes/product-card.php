<?php /* expects $p as product row */ ?>
<div class="col-6 col-md-3">
  <div class="card h-100 product-card">
    <a href="<?= SITE_URL ?>/product.php?slug=<?= e($p['slug']) ?>">
      <img src="<?= get_product_image($p['image']) ?>" class="card-img-top" alt="<?= e($p['name']) ?>">
    </a>
    <div class="card-body d-flex flex-column">
      <h6 class="card-title">
        <a class="text-dark text-decoration-none" href="<?= SITE_URL ?>/product.php?slug=<?= e($p['slug']) ?>"><?= e($p['name']) ?></a>
      </h6>
      <div class="mt-auto">
        <?php if (!empty($p['sale_price']) && $p['sale_price'] < $p['price']): ?>
          <span class="text-danger fw-bold"><?= format_price($p['sale_price']) ?></span>
          <small class="text-muted text-decoration-line-through"><?= format_price($p['price']) ?></small>
        <?php else: ?>
          <span class="fw-bold"><?= format_price($p['price']) ?></span>
        <?php endif; ?>
        <form action="<?= SITE_URL ?>/cart.php" method="post" class="mt-2">
          <input type="hidden" name="action" value="add">
          <input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>">
          <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
          <button class="btn btn-sm btn-primary w-100" <?= $p['stock'] < 1 ? 'disabled' : '' ?>>
            <i class="bi bi-cart-plus"></i> <?= $p['stock'] < 1 ? 'Out of Stock' : 'Add to Cart' ?>
          </button>
        </form>
      </div>
    </div>
  </div>
</div>
