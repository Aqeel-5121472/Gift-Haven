<?php
$active = 'users';
require_once __DIR__ . '/../includes/functions.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_check($_POST['csrf'] ?? '')) {
    if (($_POST['action'] ?? '') === 'delete') {
        $id = (int)$_POST['id'];
        if ($id != $_SESSION['user_id']) {
            $pdo->prepare("DELETE FROM users WHERE id = ?")->execute([$id]);
            flash('success', 'User deleted.');
        } else {
            flash('error', 'Cannot delete yourself.');
        }
        redirect(SITE_URL . '/admin/users.php');
    }
}

$users = $pdo->query("SELECT u.*, COUNT(o.id) AS order_count FROM users u LEFT JOIN orders o ON o.user_id = u.id GROUP BY u.id ORDER BY u.created_at DESC")->fetchAll();
include __DIR__ . '/_header.php';
?>

<h3>Users (<?= count($users) ?>)</h3>
<div class="card"><div class="card-body p-0">
<table class="table mb-0">
  <thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Role</th><th>Orders</th><th>Joined</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($users as $u): ?>
    <tr>
      <td><?= e($u['name']) ?></td>
      <td><?= e($u['email']) ?></td>
      <td><?= e($u['phone']) ?></td>
      <td><span class="badge bg-<?= $u['role'] === 'admin' ? 'danger' : 'secondary' ?>"><?= e($u['role']) ?></span></td>
      <td><?= $u['order_count'] ?></td>
      <td><?= e(date('M d, Y', strtotime($u['created_at']))) ?></td>
      <td>
        <?php if ($u['id'] != $_SESSION['user_id']): ?>
        <form method="post" class="d-inline" onsubmit="return confirm('Delete this user?')">
          <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
          <input type="hidden" name="action" value="delete">
          <input type="hidden" name="id" value="<?= $u['id'] ?>">
          <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
        </form>
        <?php endif; ?>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div></div>

<?php include __DIR__ . '/_footer.php'; ?>
