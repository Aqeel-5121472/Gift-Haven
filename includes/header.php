<?php
require_once __DIR__ . '/functions.php';
$page_title = $page_title ?? SITE_NAME;
$meta_desc = $meta_desc ?? 'Premium gifts, jewelry, watches, bags and footwear for every occasion.';
$cats = get_categories($pdo);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($page_title) ?> | <?= SITE_NAME ?></title>
<meta name="description" content="<?= e($meta_desc) ?>">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css">
<link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom sticky-top">
  <div class="container">
    <a class="navbar-brand fw-bold text-primary" href="<?= SITE_URL ?>/index.php">
      <i class="bi bi-gift-fill"></i> <?= SITE_NAME ?>
    </a>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>/index.php">Home</a></li>
        <?php foreach ($cats as $cat): ?>
          <li class="nav-item">
            <a class="nav-link" href="<?= SITE_URL ?>/shop.php?category=<?= e($cat['slug']) ?>"><?= e($cat['name']) ?></a>
          </li>
        <?php endforeach; ?>
      </ul>
      <form class="d-flex me-3" action="<?= SITE_URL ?>/search.php" method="get">
        <input class="form-control form-control-sm" type="search" name="q" placeholder="Search products..." value="<?= e($_GET['q'] ?? '') ?>">
        <button class="btn btn-sm btn-outline-primary ms-1" type="submit"><i class="bi bi-search"></i></button>
      </form>
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link position-relative" href="<?= SITE_URL ?>/cart.php">
            <i class="bi bi-cart3"></i>
            <?php if (cart_count() > 0): ?>
              <span class="badge bg-danger rounded-pill"><?= cart_count() ?></span>
            <?php endif; ?>
          </a>
        </li>
        <?php if (is_logged_in()): ?>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#">
              <i class="bi bi-person-circle"></i> <?= e($_SESSION['user_name']) ?>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="<?= SITE_URL ?>/profile.php">Profile</a></li>
              <?php if (is_admin()): ?>
                <li><a class="dropdown-item" href="<?= SITE_URL ?>/admin/index.php">Admin Panel</a></li>
              <?php endif; ?>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="<?= SITE_URL ?>/logout.php">Logout</a></li>
            </ul>
          </li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>/login.php">Login</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>/register.php">Register</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<?php if ($msg = flash('success')): ?>
  <div class="container mt-3"><div class="alert alert-success"><?= e($msg) ?></div></div>
<?php endif; ?>
<?php if ($msg = flash('error')): ?>
  <div class="container mt-3"><div class="alert alert-danger"><?= e($msg) ?></div></div>
<?php endif; ?>
