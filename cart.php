<?php
require_once __DIR__ . '/includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check($_POST['csrf'] ?? '')) {
        flash('error', 'Invalid request.');
        redirect(SITE_URL . '/cart.php');
    }

    $action = $_POST['action'] ?? '';
    $pid = (int)($_POST['product_id'] ?? 0);

    if ($action === 'add') {
        $qty = max(1, (int)($_POST['quantity'] ?? 1));
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$pid]);
        $p = $stmt->fetch();
        if ($p && $p['stock'] > 0) {
            $price = $p['sale_price'] ?: $p['price'];
            if (isset($_SESSION['cart'][$pid])) {
                $_SESSION['cart'][$pid]['quantity'] = min($p['stock'], $_SESSION['cart'][$pid]['quantity'] + $qty);
            } else {
                $_SESSION['cart'][$pid] = [
                    'id' => $p['id'],
                    'name' => $p['name'],
                    'slug' => $p['slug'],
                    'image' => $p['image'],
                    'price' => $price,
                    'quantity' => min($p['stock'], $qty),
                    'stock' => $p['stock'],
                ];
            }
            flash('success', $p['name'] . ' added to cart.');
        }
    } elseif ($action === 'update') {
        foreach ($_POST['qty'] ?? [] as $id => $q) {
            $id = (int)$id;
            $q = (int)$q;
            if (isset($_SESSION['cart'][$id])) {
                if ($q <= 0) {
                    unset($_SESSION['cart'][$id]);
                } else {
                    $_SESSION['cart'][$id]['quantity'] = min($_SESSION['cart'][$id]['stock'], $q);
                }
            }
        }
        flash('success', 'Cart updated.');
    } elseif ($action === 'remove') {
        unset($_SESSION['cart'][$pid]);
        flash('success', 'Item removed from cart.');
    } elseif ($action === 'apply_coupon') {
        $code = strtoupper(trim($_POST['coupon'] ?? ''));
        $stmt = $pdo->prepare("SELECT * FROM coupons WHERE code = ? AND active = 1 AND (expires_at IS NULL OR expires_at >= CURDATE())");
        $stmt->execute([$code]);
        $coupon = $stmt->fetch();
        if ($coupon) {
            $_SESSION['coupon'] = $coupon;
            flash('success', "Coupon applied: {$coupon['discount_percent']}% off");
        } else {
            unset($_SESSION['coupon']);
            flash('error', 'Invalid or expired coupon code.');
        }
    }
    redirect(SITE_URL . '/cart.php');
}

$cart = $_SESSION['cart'] ?? [];
$subtotal = cart_subtotal();
$coupon = $_SESSION['coupon'] ?? null;
$discount = $coupon ? round($subtotal * $coupon['discount_percent'] / 100, 2) : 0;
$shipping = $subtotal > 100 || $subtotal == 0 ? 0 : SHIPPING_FEE;
$total = max(0, $subtotal - $discount + $shipping);

$page_title = 'Shopping Cart';
include __DIR__ . '/includes/header.php';
?>

<div class="container py-4">
  <h3>Your Shopping Cart</h3>

  <?php if (empty($cart)): ?>
    <div class="alert alert-info">Your cart is empty. <a href="<?= SITE_URL ?>/shop.php">Continue shopping</a></div>
  <?php else: ?>
    <form method="post">
      <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
      <input type="hidden" name="action" value="update">
      <div class="row">
        <div class="col-md-8">
          <table class="table align-middle">
            <thead><tr><th>Product</th><th>Price</th><th>Qty</th><th>Subtotal</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($cart as $item): ?>
              <tr>
                <td>
                  <img src="<?= get_product_image($item['image']) ?>" width="60" class="me-2 rounded">
                  <a href="<?= SITE_URL ?>/product.php?slug=<?= e($item['slug']) ?>"><?= e($item['name']) ?></a>
                </td>
                <td><?= format_price($item['price']) ?></td>
                <td><input type="number" name="qty[<?= $item['id'] ?>]" value="<?= $item['quantity'] ?>" min="0" max="<?= $item['stock'] ?>" class="form-control form-control-sm" style="width:80px;"></td>
                <td><?= format_price($item['price'] * $item['quantity']) ?></td>
                <td>
                  <button type="submit" form="rm-<?= $item['id'] ?>" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                </td>
              </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
          <button class="btn btn-outline-secondary">Update Cart</button>
          <a href="<?= SITE_URL ?>/shop.php" class="btn btn-link">Continue Shopping</a>
        </div>

        <div class="col-md-4">
          <div class="card">
            <div class="card-body">
              <h5>Order Summary</h5>
              <div class="d-flex justify-content-between"><span>Subtotal:</span><span><?= format_price($subtotal) ?></span></div>
              <?php if ($discount > 0): ?>
                <div class="d-flex justify-content-between text-success"><span>Discount (<?= e($coupon['code']) ?>):</span><span>-<?= format_price($discount) ?></span></div>
              <?php endif; ?>
              <div class="d-flex justify-content-between"><span>Shipping:</span><span><?= $shipping == 0 ? 'Free' : format_price($shipping) ?></span></div>
              <hr>
              <div class="d-flex justify-content-between fw-bold h5"><span>Total:</span><span><?= format_price($total) ?></span></div>
              <a href="<?= SITE_URL ?>/checkout.php" class="btn btn-primary w-100 mt-3">Proceed to Checkout</a>
            </div>
          </div>
        </div>
      </div>
    </form>

    <?php foreach ($cart as $item): ?>
      <form id="rm-<?= $item['id'] ?>" method="post" style="display:none;">
        <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
        <input type="hidden" name="action" value="remove">
        <input type="hidden" name="product_id" value="<?= $item['id'] ?>">
      </form>
    <?php endforeach; ?>

    <div class="row mt-3">
      <div class="col-md-8">
        <form method="post" class="row g-2">
          <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
          <input type="hidden" name="action" value="apply_coupon">
          <div class="col-auto"><input type="text" name="coupon" class="form-control" placeholder="Coupon code"></div>
          <div class="col-auto"><button class="btn btn-outline-primary">Apply Coupon</button></div>
        </form>
      </div>
    </div>
  <?php endif; ?>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
