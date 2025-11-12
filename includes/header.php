<?php
// includes/header.php

// ✅ Step 1: Safe session start (prevents duplicate session notices)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/db.php';

// ✅ Helper functions
function is_logged() {
    return isset($_SESSION['user']) && !empty($_SESSION['user']);
}
function current_user() {
    return $_SESSION['user'] ?? null;
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>AgriMart — Fresh from Farmers</title>

  <!-- ✅ Bootstrap & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <!-- ✅ Custom Styles -->
  <link href="/agrimart/assets/css/style.css" rel="stylesheet">
</head>

<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-success shadow">
  <div class="container">
    <!-- ✅ Logo -->
    <a class="navbar-brand d-flex align-items-center" href="<?= is_logged() ? '/agrimart/products.php' : '/agrimart/login.php' ?>">
      <img src="/agrimart/assets/uploads/logo.png"
           alt="AgriMart Logo"
           style="height:36px;margin-right:8px;border-radius:6px;background:#fff;padding:4px;">
      <span class="fw-bold">AgriMart</span>
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navmenu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navmenu">
      <ul class="navbar-nav ms-auto align-items-lg-center">

        <?php if (!is_logged()): ?>
          <!-- Not Logged In -->
          <li class="nav-item"><a class="nav-link" href="/agrimart/register.php">Register</a></li>
          <li class="nav-item"><a class="nav-link" href="/agrimart/login.php">Login</a></li>

        <?php else:
          $u = current_user();
        ?>

          <!-- ✅ Common Links for All Logged Users -->
          <li class="nav-item"><a class="nav-link" href="/agrimart/products.php">Products</a></li>
          <li class="nav-item"><a class="nav-link" href="/agrimart/orders.php">Orders</a></li>
          <li class="nav-item">
            <a class="nav-link" href="/agrimart/cart.php">
              Cart
              <span id="cart-count" class="badge bg-light text-dark ms-1">
                <?= isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'],'qty')) : 0; ?>
              </span>
            </a>
          </li>

          <!-- ✅ Farmer Links -->
          <?php if($u['role'] === 'farmer' || $u['role'] === 'admin'): ?>
            <li class="nav-item"><a class="nav-link" href="/agrimart/product_add.php">Add Product</a></li>
            <li class="nav-item"><a class="nav-link" href="/agrimart/my_products.php">My Products</a></li>
          <?php endif; ?>

          <!-- ✅ Trader Links -->
          <?php if($u['role'] === 'trader'): ?>
            <li class="nav-item"><a class="nav-link" href="/agrimart/trader_dashboard.php">Trader Dashboard</a></li>
          <?php endif; ?>

          <!-- ✅ Admin Links -->
          <?php if($u['role'] === 'admin'): ?>
            <li class="nav-item"><a class="nav-link" href="/agrimart/admin_dashboard.php">Admin</a></li>
          <?php endif; ?>

          <!-- ✅ Username & Logout -->
          <li class="nav-item d-flex align-items-center">
            <span class="nav-link text-white me-2">
              👤 <?=htmlspecialchars($u['name'])?> (<?=htmlspecialchars($u['role'])?>)
            </span>
            <a href="/agrimart/logout.php" class="btn btn-light btn-sm">
              <i class="bi bi-box-arrow-right"></i> Logout
            </a>
          </li>

        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<div class="container py-4">
