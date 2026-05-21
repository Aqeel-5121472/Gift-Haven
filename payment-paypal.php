<?php
require_once __DIR__ . '/includes/functions.php';

$order_id = $_SESSION['pending_order_id'] ?? null;
if (!$order_id) redirect(SITE_URL . '/cart.php');

$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->execute([$order_id]);
$order = $stmt->fetch();
if (!$order) redirect(SITE_URL . '/cart.php');

if (isset($_POST['simulate_payment'])) {
    $pdo->prepare("UPDATE orders SET payment_status = 'paid', payment_ref = ?, status = 'processing' WHERE id = ?")
        ->execute(['PAYPAL_SIM_' . time(), $order_id]);
    unset($_SESSION['cart'], $_SESSION['coupon'], $_SESSION['pending_order_id']);
    redirect(SITE_URL . '/order-success.php?order=' . $order['order_number']);
}

$page_title = 'PayPal Payment';
include __DIR__ . '/includes/header.php';
?>

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card">
        <div class="card-body p-4">
          <h4><i class="bi bi-paypal"></i> PayPal Checkout</h4>
          <p class="text-muted">Order #<?= e($order['order_number']) ?> — Total: <?= format_price($order['total']) ?></p>

          <div class="alert alert-warning small">
            <strong>Developer note:</strong> This is a demo placeholder. To enable real PayPal, get a Client ID from the
            <a href="https://developer.paypal.com/" target="_blank">PayPal Developer dashboard</a>, set <code>PAYPAL_CLIENT_ID</code>
            in <code>config/db.php</code>, and load the JS SDK: <code>&lt;script src="https://www.paypal.com/sdk/js?client-id=YOUR_ID"&gt;&lt;/script&gt;</code>
            then render the PayPal Buttons component.
          </div>

          <form method="post">
            <button name="simulate_payment" class="btn btn-warning w-100 btn-lg">
              <i class="bi bi-paypal"></i> Pay <?= format_price($order['total']) ?> with PayPal
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
