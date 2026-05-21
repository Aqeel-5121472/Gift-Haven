<?php
$active = 'dashboard';
require_once __DIR__ . '/../includes/functions.php';
require_admin();

$total_products = (int)$pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$total_orders = (int)$pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$total_users = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role = 'customer'")->fetchColumn();
$total_sales = (float)$pdo->query("SELECT COALESCE(SUM(total), 0) FROM orders WHERE payment_status = 'paid'")->fetchColumn();
$pending = (int)$pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'")->fetchColumn();
$low_stock = $pdo->query("SELECT id, name, stock FROM products WHERE stock < 5 ORDER BY stock ASC LIMIT 5")->fetchAll();
$recent_orders = $pdo->query("SELECT * FROM orders ORDER BY created_at DESC LIMIT 5")->fetchAll();

include __DIR__ . '/_header.php';
?>

<h3>Dashboard</h3>
<div class="row g-3 mb-4">
  <div class="col-md-3"><div class="card text-white bg-primary"><div class="card-body"><h6>Total Sales</h6><h3><?= format_price($total_sales) ?></h3></div></div></div>
  <div class="col-md-3"><div class="card text-white bg-success"><div class="card-body"><h6>Orders</h6><h3><?= $total_orders ?></h3><small><?= $pending ?> pending</small></div></div></div>
  <div class="col-md-3"><div class="card text-white bg-info"><div class="card-body"><h6>Products</h6><h3><?= $total_products ?></h3></div></div></div>
  <div class="col-md-3"><div class="card text-white bg-warning"><div class="card-body"><h6>Customers</h6><h3><?= $total_users ?></h3></div></div></div>
</div>

<div class="row">
  <div class="col-md-7">
    <div class="card"><div class="card-body">
      <h5>Recent Orders</h5>
      <table class="table table-sm">
        <thead><tr><th>Order #</th><th>Customer</th><th>Total</th><th>Status</th></tr></thead>
        <tbody>
        <?php foreach ($recent_orders as $o): ?>
          <tr>
            <td><a href="<?= SITE_URL ?>/admin/orders.php?id=<?= $o['id'] ?>"><?= e($o['order_number']) ?></a></td>
            <td><?= e($o['billing_name']) ?></td>
            <td><?= format_price($o['total']) ?></td>
            <td><span class="badge bg-secondary"><?= e($o['status']) ?></span></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div></div>
  </div>
  <div class="col-md-5">
    <div class="card"><div class="card-body">
      <h5>Low Stock Alert</h5>
      <?php if (empty($low_stock)): ?>
        <p class="text-muted small">All products are well-stocked.</p>
      <?php else: ?>
        <ul class="list-group list-group-flush">
        <?php foreach ($low_stock as $ls): ?>
          <li class="list-group-item d-flex justify-content-between">
            <a href="<?= SITE_URL ?>/admin/edit-product.php?id=<?= $ls['id'] ?>"><?= e($ls['name']) ?></a>
            <span class="badge bg-danger"><?= $ls['stock'] ?> left</span>
          </li>
        <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </div></div>
  </div>
</div>

<?php include __DIR__ . '/_footer.php'; ?>
