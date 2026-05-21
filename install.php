<?php
// One-time installer: creates the default admin user.
// Visit http://localhost/giftshop/install.php once, then DELETE this file.

require_once __DIR__ . '/config/db.php';

$admin_email = 'admin@giftshop.local';
$admin_password = 'admin123';
$admin_name = 'Admin';

$stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
$stmt->execute([$admin_email]);

if ($stmt->fetch()) {
    $hash = password_hash($admin_password, PASSWORD_DEFAULT);
    $pdo->prepare("UPDATE users SET password = ?, role = 'admin' WHERE email = ?")->execute([$hash, $admin_email]);
    $msg = "Admin password reset to <code>$admin_password</code>";
} else {
    $hash = password_hash($admin_password, PASSWORD_DEFAULT);
    $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'admin')")
        ->execute([$admin_name, $admin_email, $hash]);
    $msg = "Admin account created.";
}
?>
<!DOCTYPE html>
<html><head><title>Install</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head><body class="bg-light"><div class="container py-5"><div class="row justify-content-center"><div class="col-md-6">
<div class="card shadow"><div class="card-body p-4">
<h3>Installation Complete</h3>
<div class="alert alert-success"><?= $msg ?></div>
<p><strong>Login:</strong></p>
<ul>
  <li>Email: <code><?= htmlspecialchars($admin_email) ?></code></li>
  <li>Password: <code><?= htmlspecialchars($admin_password) ?></code></li>
</ul>
<div class="alert alert-warning"><strong>Important:</strong> Delete this <code>install.php</code> file after running it.</div>
<a href="<?= SITE_URL ?>/admin/login.php" class="btn btn-primary">Go to Admin Login</a>
<a href="<?= SITE_URL ?>" class="btn btn-link">Go to Storefront</a>
</div></div>
</div></div></div></body></html>
