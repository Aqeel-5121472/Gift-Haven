<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$active = $active ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin | <?= SITE_NAME ?></title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css">
<link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="<?= SITE_URL ?>/admin/index.php"><i class="bi bi-speedometer2"></i> <?= SITE_NAME ?> Admin</a>
    <div>
      <a class="text-light me-3" href="<?= SITE_URL ?>" target="_blank"><i class="bi bi-box-arrow-up-right"></i> View Site</a>
      <a class="text-light" href="<?= SITE_URL ?>/logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
    </div>
  </div>
</nav>
<div class="container-fluid">
  <div class="row">
    <aside class="col-md-2 bg-white border-end vh-100 p-0">
      <div class="list-group list-group-flush">
        <a class="list-group-item list-group-item-action <?= $active === 'dashboard' ? 'active' : '' ?>" href="<?= SITE_URL ?>/admin/index.php"><i class="bi bi-grid-1x2"></i> Dashboard</a>
        <a class="list-group-item list-group-item-action <?= $active === 'products' ? 'active' : '' ?>" href="<?= SITE_URL ?>/admin/products.php"><i class="bi bi-box-seam"></i> Products</a>
        <a class="list-group-item list-group-item-action <?= $active === 'orders' ? 'active' : '' ?>" href="<?= SITE_URL ?>/admin/orders.php"><i class="bi bi-cart-check"></i> Orders</a>
        <a class="list-group-item list-group-item-action <?= $active === 'users' ? 'active' : '' ?>" href="<?= SITE_URL ?>/admin/users.php"><i class="bi bi-people"></i> Users</a>
        <a class="list-group-item list-group-item-action <?= $active === 'categories' ? 'active' : '' ?>" href="<?= SITE_URL ?>/admin/categories.php"><i class="bi bi-tags"></i> Categories</a>
      </div>
    </aside>
    <main class="col-md-10 py-4 px-4">
      <?php if ($msg = flash('success')): ?><div class="alert alert-success"><?= e($msg) ?></div><?php endif; ?>
      <?php if ($msg = flash('error')): ?><div class="alert alert-danger"><?= e($msg) ?></div><?php endif; ?>
