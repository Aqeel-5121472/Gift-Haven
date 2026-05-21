<?php
require_once __DIR__ . '/includes/functions.php';

$cart = $_SESSION['cart'] ?? [];
if (empty($cart)) { flash('error', 'Your cart is empty.'); redirect(SITE_URL . '/cart.php'); }

$subtotal = cart_subtotal();
$coupon = $_SESSION['coupon'] ?? null;
$discount = $coupon ? round($subtotal * $coupon['discount_percent'] / 100, 2) : 0;
$shipping = $subtotal > 100 ? 0 : SHIPPING_FEE;
$total = max(0, $subtotal - $discount + $shipping);

$errors = [];
$user_data = ['name' => '', 'email' => '', 'phone' => '', 'address' => '', 'city' => '', 'country' => '', 'postal_code' => ''];
if (is_logged_in()) {
    $stmt = $pdo->prepare("SELECT name, email, phone, address, city, country FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    if ($u = $stmt->fetch()) $user_data = array_merge($user_data, $u);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check($_POST['csrf'] ?? '')) {
        $errors[] = 'Invalid form submission.';
    } else {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $address = trim($_POST['address'] ?? '');
        $city = trim($_POST['city'] ?? '');
        $country = trim($_POST['country'] ?? '');
        $postal = trim($_POST['postal_code'] ?? '');
        $payment = $_POST['payment_method'] ?? 'cod';
        $notes = trim($_POST['notes'] ?? '');

        if (!$name) $errors[] = 'Name is required.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email required.';
        if (!$phone) $errors[] = 'Phone is required.';
        if (!$address) $errors[] = 'Address is required.';
        if (!in_array($payment, ['stripe', 'paypal', 'cod'])) $errors[] = 'Invalid payment method.';

        if (empty($errors)) {
            $pdo->beginTransaction();
            try {
                $order_number = 'ORD-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
                $stmt = $pdo->prepare("INSERT INTO orders (user_id, order_number, subtotal, discount, shipping, total, billing_name, billing_email, billing_phone, billing_address, shipping_address, city, country, postal_code, payment_method, notes) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([
                    $_SESSION['user_id'] ?? null, $order_number, $subtotal, $discount, $shipping, $total,
                    $name, $email, $phone, $address, $address, $city, $country, $postal, $payment, $notes
                ]);
                $order_id = $pdo->lastInsertId();

                $itemStmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, product_name, quantity, price) VALUES (?, ?, ?, ?, ?)");
                $stockStmt = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
                foreach ($cart as $item) {
                    $itemStmt->execute([$order_id, $item['id'], $item['name'], $item['quantity'], $item['price']]);
                    $stockStmt->execute([$item['quantity'], $item['id']]);
                }
                $pdo->commit();

                $_SESSION['pending_order_id'] = $order_id;

                if ($payment === 'stripe') {
                    redirect(SITE_URL . '/payment-stripe.php');
                } elseif ($payment === 'paypal') {
                    redirect(SITE_URL . '/payment-paypal.php');
                } else {
                    // Cash on delivery — finalize immediately
                    unset($_SESSION['cart'], $_SESSION['coupon']);
                    redirect(SITE_URL . '/order-success.php?order=' . $order_number);
                }
            } catch (Exception $e) {
                $pdo->rollBack();
                $errors[] = 'Order failed: ' . $e->getMessage();
            }
        }
        $user_data = compact('name', 'email', 'phone', 'address', 'city', 'country') + ['postal_code' => $postal];
    }
}

$page_title = 'Checkout';
include __DIR__ . '/includes/header.php';
?>

<div class="container py-4">
  <h3>Checkout</h3>
  <?php foreach ($errors as $err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endforeach; ?>

  <form method="post">
    <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
    <div class="row">
      <div class="col-md-7">
        <h5>Billing & Shipping</h5>
        <div class="row g-3">
          <div class="col-md-6"><label class="form-label">Full Name *</label><input name="name" class="form-control" value="<?= e($user_data['name']) ?>" required></div>
          <div class="col-md-6"><label class="form-label">Email *</label><input type="email" name="email" class="form-control" value="<?= e($user_data['email']) ?>" required></div>
          <div class="col-md-6"><label class="form-label">Phone *</label><input name="phone" class="form-control" value="<?= e($user_data['phone']) ?>" required></div>
          <div class="col-md-6"><label class="form-label">Postal Code</label><input name="postal_code" class="form-control" value="<?= e($user_data['postal_code']) ?>"></div>
          <div class="col-12"><label class="form-label">Address *</label><textarea name="address" class="form-control" required><?= e($user_data['address']) ?></textarea></div>
          <div class="col-md-6"><label class="form-label">City</label><input name="city" class="form-control" value="<?= e($user_data['city']) ?>"></div>
          <div class="col-md-6"><label class="form-label">Country</label><input name="country" class="form-control" value="<?= e($user_data['country']) ?>"></div>
          <div class="col-12"><label class="form-label">Order Notes (optional)</label><textarea name="notes" class="form-control" rows="2"></textarea></div>
        </div>

        <h5 class="mt-4">Payment Method</h5>
        <div class="form-check"><input class="form-check-input" type="radio" name="payment_method" id="pm-cod" value="cod" checked><label class="form-check-label" for="pm-cod">Cash on Delivery</label></div>
        <div class="form-check"><input class="form-check-input" type="radio" name="payment_method" id="pm-stripe" value="stripe"><label class="form-check-label" for="pm-stripe">Credit/Debit Card (Stripe)</label></div>
        <div class="form-check"><input class="form-check-input" type="radio" name="payment_method" id="pm-paypal" value="paypal"><label class="form-check-label" for="pm-paypal">PayPal</label></div>
      </div>

      <div class="col-md-5">
        <div class="card">
          <div class="card-body">
            <h5>Your Order</h5>
            <table class="table table-sm">
              <?php foreach ($cart as $item): ?>
                <tr><td><?= e($item['name']) ?> × <?= $item['quantity'] ?></td><td class="text-end"><?= format_price($item['price'] * $item['quantity']) ?></td></tr>
              <?php endforeach; ?>
              <tr><td>Subtotal</td><td class="text-end"><?= format_price($subtotal) ?></td></tr>
              <?php if ($discount > 0): ?><tr class="text-success"><td>Discount</td><td class="text-end">-<?= format_price($discount) ?></td></tr><?php endif; ?>
              <tr><td>Shipping</td><td class="text-end"><?= $shipping == 0 ? 'Free' : format_price($shipping) ?></td></tr>
              <tr class="fw-bold"><td>Total</td><td class="text-end h5"><?= format_price($total) ?></td></tr>
            </table>
            <button type="submit" class="btn btn-primary w-100">Place Order</button>
          </div>
        </div>
      </div>
    </div>
  </form>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
