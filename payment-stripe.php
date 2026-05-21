<?php
require_once __DIR__ . '/includes/functions.php';

$order_id = $_SESSION['pending_order_id'] ?? null;
if (!$order_id) redirect(SITE_URL . '/cart.php');

$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->execute([$order_id]);
$order = $stmt->fetch();
if (!$order) redirect(SITE_URL . '/cart.php');

// Simulated Stripe success — in production, integrate Stripe PHP SDK
// composer require stripe/stripe-php, then use \Stripe\Checkout\Session::create([...])
if (isset($_POST['simulate_payment'])) {
    $pdo->prepare("UPDATE orders SET payment_status = 'paid', payment_ref = ?, status = 'processing' WHERE id = ?")
        ->execute(['STRIPE_SIM_' . time(), $order_id]);
    unset($_SESSION['cart'], $_SESSION['coupon'], $_SESSION['pending_order_id']);
    redirect(SITE_URL . '/order-success.php?order=' . $order['order_number']);
}

$page_title = 'Stripe Payment';
include __DIR__ . '/includes/header.php';
?>

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card">
        <div class="card-body p-4">
          <h4>Stripe Card Payment</h4>
          <p class="text-muted">Order #<?= e($order['order_number']) ?> — Total: <?= format_price($order['total']) ?></p>

          <div class="alert alert-warning small">
            <strong>Developer note:</strong> This is a demo placeholder. To process real payments, install the Stripe PHP SDK
            (<code>composer require stripe/stripe-php</code>), replace <code>STRIPE_SECRET_KEY</code> in <code>config/db.php</code> with your live key,
            and use <code>\Stripe\Checkout\Session::create([...])</code> to redirect to Stripe Checkout.
          </div>

          <form method="post">
            <div class="mb-3"><label class="form-label">Card Number</label><input class="form-control" value="4242 4242 4242 4242" disabled></div>
            <div class="row">
              <div class="col-6 mb-3"><label class="form-label">Expiry</label><input class="form-control" value="12/30" disabled></div>
              <div class="col-6 mb-3"><label class="form-label">CVC</label><input class="form-control" value="123" disabled></div>
            </div>
            <button name="simulate_payment" class="btn btn-primary w-100">Pay <?= format_price($order['total']) ?></button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
