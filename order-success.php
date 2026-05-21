<?php
require_once __DIR__ . '/includes/functions.php';

$order_number = $_GET['order'] ?? '';
$stmt = $pdo->prepare("SELECT * FROM orders WHERE order_number = ?");
$stmt->execute([$order_number]);
$order = $stmt->fetch();

if (!$order) { http_response_code(404); echo 'Order not found'; exit; }

$items = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
$items->execute([$order['id']]);
$items = $items->fetchAll();

$page_title = 'Order Confirmed';
include __DIR__ . '/includes/header.php';
?>

<div class="container py-5">
  <div class="text-center mb-4">
    <i class="bi bi-check-circle-fill text-success" style="font-size: 5rem;"></i>
    <h2 class="mt-3">Thank You for Your Order!</h2>
    <p class="text-muted">Order #<strong><?= e($order['order_number']) ?></strong> has been placed successfully.</p>
  </div>

  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="card">
        <div class="card-body">
          <h5>Order Summary</h5>
          <table class="table">
            <thead><tr><th>Product</th><th>Qty</th><th class="text-end">Price</th></tr></thead>
            <tbody>
              <?php foreach ($items as $it): ?>
                <tr><td><?= e($it['product_name']) ?></td><td><?= $it['quantity'] ?></td><td class="text-end"><?= format_price($it['price'] * $it['quantity']) ?></td></tr>
              <?php endforeach; ?>
              <tr><td colspan="2">Subtotal</td><td class="text-end"><?= format_price($order['subtotal']) ?></td></tr>
              <?php if ($order['discount'] > 0): ?><tr class="text-success"><td colspan="2">Discount</td><td class="text-end">-<?= format_price($order['discount']) ?></td></tr><?php endif; ?>
              <tr><td colspan="2">Shipping</td><td class="text-end"><?= format_price($order['shipping']) ?></td></tr>
              <tr class="fw-bold h5"><td colspan="2">Total</td><td class="text-end"><?= format_price($order['total']) ?></td></tr>
            </tbody>
          </table>

          <div class="row">
            <div class="col-md-6">
              <h6>Shipping To</h6>
              <p class="small">
                <?= e($order['billing_name']) ?><br>
                <?= e($order['billing_address']) ?><br>
                <?= e($order['city']) ?> <?= e($order['postal_code']) ?><br>
                <?= e($order['country']) ?>
              </p>
            </div>
            <div class="col-md-6">
              <h6>Payment</h6>
              <p class="small">
                Method: <?= strtoupper($order['payment_method']) ?><br>
                Status: <span class="badge bg-<?= $order['payment_status'] === 'paid' ? 'success' : 'warning' ?>"><?= e($order['payment_status']) ?></span>
              </p>
            </div>
          </div>

          <div class="text-center mt-4">
            <a href="<?= SITE_URL ?>/shop.php" class="btn btn-primary">Continue Shopping</a>
            <?php if (is_logged_in()): ?>
              <a href="<?= SITE_URL ?>/profile.php" class="btn btn-outline-secondary">View My Orders</a>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
