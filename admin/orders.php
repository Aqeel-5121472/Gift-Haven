<?php
$active = 'orders';
require_once __DIR__ . '/../includes/functions.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_check($_POST['csrf'] ?? '')) {
    if (($_POST['action'] ?? '') === 'update_status') {
        $id = (int)$_POST['id'];
        $status = $_POST['status'];
        if (in_array($status, ['pending','processing','shipped','delivered','cancelled'])) {
            $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?")->execute([$status, $id]);
            flash('success', 'Order status updated.');
        }
        redirect(SITE_URL . '/admin/orders.php' . (isset($_POST['view_id']) ? '?id=' . (int)$_POST['view_id'] : ''));
    }
}

$view_id = (int)($_GET['id'] ?? 0);
if ($view_id) {
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
    $stmt->execute([$view_id]);
    $order = $stmt->fetch();
    $items = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
    $items->execute([$view_id]);
    $items = $items->fetchAll();
} else {
    $orders = $pdo->query("SELECT * FROM orders ORDER BY created_at DESC")->fetchAll();
}

include __DIR__ . '/_header.php';
?>

<?php if (!empty($order)): ?>
  <a href="<?= SITE_URL ?>/admin/orders.php" class="btn btn-sm btn-outline-secondary mb-3"><i class="bi bi-arrow-left"></i> Back to Orders</a>
  <h3>Order <?= e($order['order_number']) ?></h3>
  <div class="row">
    <div class="col-md-8">
      <div class="card mb-3"><div class="card-body">
        <h5>Items</h5>
        <table class="table">
          <thead><tr><th>Product</th><th>Qty</th><th>Price</th><th>Subtotal</th></tr></thead>
          <tbody>
            <?php foreach ($items as $it): ?>
              <tr><td><?= e($it['product_name']) ?></td><td><?= $it['quantity'] ?></td><td><?= format_price($it['price']) ?></td><td><?= format_price($it['price'] * $it['quantity']) ?></td></tr>
            <?php endforeach; ?>
            <tr><td colspan="3" class="text-end">Subtotal</td><td><?= format_price($order['subtotal']) ?></td></tr>
            <tr><td colspan="3" class="text-end">Discount</td><td>-<?= format_price($order['discount']) ?></td></tr>
            <tr><td colspan="3" class="text-end">Shipping</td><td><?= format_price($order['shipping']) ?></td></tr>
            <tr class="fw-bold"><td colspan="3" class="text-end">Total</td><td><?= format_price($order['total']) ?></td></tr>
          </tbody>
        </table>
      </div></div>
    </div>
    <div class="col-md-4">
      <div class="card mb-3"><div class="card-body">
        <h5>Customer</h5>
        <p class="small mb-1"><strong><?= e($order['billing_name']) ?></strong></p>
        <p class="small mb-1"><?= e($order['billing_email']) ?></p>
        <p class="small mb-1"><?= e($order['billing_phone']) ?></p>
        <hr>
        <p class="small"><?= nl2br(e($order['shipping_address'])) ?><br><?= e($order['city']) ?> <?= e($order['postal_code']) ?><br><?= e($order['country']) ?></p>
      </div></div>
      <div class="card mb-3"><div class="card-body">
        <h5>Status</h5>
        <p>Payment: <span class="badge bg-<?= $order['payment_status'] === 'paid' ? 'success' : 'warning' ?>"><?= e($order['payment_status']) ?></span> via <?= strtoupper($order['payment_method']) ?></p>
        <form method="post">
          <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
          <input type="hidden" name="action" value="update_status">
          <input type="hidden" name="id" value="<?= $order['id'] ?>">
          <input type="hidden" name="view_id" value="<?= $order['id'] ?>">
          <label class="form-label">Order Status</label>
          <select name="status" class="form-select mb-2">
            <?php foreach (['pending','processing','shipped','delivered','cancelled'] as $s): ?>
              <option value="<?= $s ?>" <?= $order['status'] === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
            <?php endforeach; ?>
          </select>
          <button class="btn btn-sm btn-primary">Update Status</button>
        </form>
      </div></div>
    </div>
  </div>
<?php else: ?>
  <h3>Orders</h3>
  <div class="card"><div class="card-body p-0">
  <table class="table mb-0">
    <thead><tr><th>Order #</th><th>Customer</th><th>Total</th><th>Payment</th><th>Status</th><th>Date</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($orders as $o): ?>
      <tr>
        <td><?= e($o['order_number']) ?></td>
        <td><?= e($o['billing_name']) ?></td>
        <td><?= format_price($o['total']) ?></td>
        <td><span class="badge bg-<?= $o['payment_status'] === 'paid' ? 'success' : 'warning' ?>"><?= e($o['payment_status']) ?></span></td>
        <td><span class="badge bg-info"><?= e($o['status']) ?></span></td>
        <td><?= e(date('M d, Y', strtotime($o['created_at']))) ?></td>
        <td><a href="?id=<?= $o['id'] ?>" class="btn btn-sm btn-outline-primary">View</a></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  </div></div>
<?php endif; ?>

<?php include __DIR__ . '/_footer.php'; ?>
