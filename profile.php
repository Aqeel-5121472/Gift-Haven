<?php
require_once __DIR__ . '/includes/functions.php';
require_login();

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check($_POST['csrf'] ?? '')) {
        $errors[] = 'Invalid form submission.';
    } else {
        $name = trim($_POST['name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $address = trim($_POST['address'] ?? '');
        $city = trim($_POST['city'] ?? '');
        $country = trim($_POST['country'] ?? '');
        $new_pass = $_POST['new_password'] ?? '';

        if (strlen($name) < 2) $errors[] = 'Name is required.';

        if (empty($errors)) {
            if ($new_pass !== '') {
                if (strlen($new_pass) < 6) {
                    $errors[] = 'New password must be at least 6 characters.';
                } else {
                    $hash = password_hash($new_pass, PASSWORD_DEFAULT);
                    $pdo->prepare("UPDATE users SET password = ? WHERE id = ?")->execute([$hash, $user_id]);
                }
            }
            if (empty($errors)) {
                $pdo->prepare("UPDATE users SET name=?, phone=?, address=?, city=?, country=? WHERE id=?")
                    ->execute([$name, $phone, $address, $city, $country, $user_id]);
                $_SESSION['user_name'] = $name;
                flash('success', 'Profile updated successfully.');
                redirect(SITE_URL . '/profile.php');
            }
        }
    }
}

$orders = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$orders->execute([$user_id]);
$orders = $orders->fetchAll();

$page_title = 'My Profile';
include __DIR__ . '/includes/header.php';
?>

<div class="container py-4">
  <h3>My Profile</h3>
  <?php foreach ($errors as $err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endforeach; ?>

  <ul class="nav nav-tabs" role="tablist">
    <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#info">Profile Info</a></li>
    <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#orders">My Orders (<?= count($orders) ?>)</a></li>
  </ul>

  <div class="tab-content pt-3">
    <div class="tab-pane fade show active" id="info">
      <form method="post" class="row g-3">
        <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
        <div class="col-md-6"><label class="form-label">Name</label><input name="name" class="form-control" value="<?= e($user['name']) ?>" required></div>
        <div class="col-md-6"><label class="form-label">Email</label><input class="form-control" value="<?= e($user['email']) ?>" disabled></div>
        <div class="col-md-6"><label class="form-label">Phone</label><input name="phone" class="form-control" value="<?= e($user['phone']) ?>"></div>
        <div class="col-md-6"><label class="form-label">City</label><input name="city" class="form-control" value="<?= e($user['city']) ?>"></div>
        <div class="col-md-12"><label class="form-label">Address</label><textarea name="address" class="form-control"><?= e($user['address']) ?></textarea></div>
        <div class="col-md-6"><label class="form-label">Country</label><input name="country" class="form-control" value="<?= e($user['country']) ?>"></div>
        <div class="col-md-6"><label class="form-label">New Password (leave blank to keep current)</label><input type="password" name="new_password" class="form-control" minlength="6"></div>
        <div class="col-12"><button class="btn btn-primary">Save Changes</button></div>
      </form>
    </div>

    <div class="tab-pane fade" id="orders">
      <?php if (empty($orders)): ?>
        <p class="text-muted">You have no orders yet.</p>
      <?php else: ?>
        <table class="table">
          <thead><tr><th>Order #</th><th>Date</th><th>Total</th><th>Status</th><th>Payment</th></tr></thead>
          <tbody>
            <?php foreach ($orders as $o): ?>
              <tr>
                <td><?= e($o['order_number']) ?></td>
                <td><?= e(date('M d, Y', strtotime($o['created_at']))) ?></td>
                <td><?= format_price($o['total']) ?></td>
                <td><span class="badge bg-info"><?= e($o['status']) ?></span></td>
                <td><span class="badge bg-<?= $o['payment_status'] === 'paid' ? 'success' : 'warning' ?>"><?= e($o['payment_status']) ?></span></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
