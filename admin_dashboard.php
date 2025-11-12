<?php
require_once __DIR__ . '/includes/header.php';

// ✅ Only Admin Access
if (!is_logged() || current_user()['role'] !== 'admin') {
    echo "<div class='alert alert-danger mt-4'>Access denied. Admins only.</div>";
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

// ✅ Total Counts
$total_users = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$total_products = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$total_orders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();

// ✅ Role Breakdown
$role_counts = $pdo->query("
    SELECT role, COUNT(*) AS count 
    FROM users 
    GROUP BY role
")->fetchAll(PDO::FETCH_KEY_PAIR);

$farmers   = $role_counts['farmer']   ?? 0;
$traders   = $role_counts['trader']   ?? 0;
$customers = $role_counts['customer'] ?? 0;
$admins    = $role_counts['admin']    ?? 0;
?>

<div class="container mt-5">
  <h2 class="fw-bold text-success mb-4">👑 Admin Dashboard</h2>

  <div class="row g-4">
    <!-- ✅ Total Users -->
    <div class="col-md-6 col-lg-3">
      <div class="card text-center shadow-sm border-0">
        <div class="card-body">
          <h5 class="fw-bold text-primary">👥 Total Users</h5>
          <h2 class="display-6 mb-0"><?=$total_users?></h2>
          <hr class="my-2">
          <p class="small text-muted mb-0">
            Farmers: <?=$farmers?> |
            Traders: <?=$traders?> |
            Customers: <?=$customers?> |
            Admins: <?=$admins?>
          </p>
        </div>
      </div>
    </div>

    <!-- ✅ Total Products -->
    <div class="col-md-6 col-lg-3">
      <div class="card text-center shadow-sm border-0">
        <div class="card-body">
          <h5 class="fw-bold text-success">🌾 Total Products</h5>
          <h2 class="display-6 mb-0"><?=$total_products?></h2>
        </div>
      </div>
    </div>

    <!-- ✅ Total Orders -->
    <div class="col-md-6 col-lg-3">
      <div class="card text-center shadow-sm border-0">
        <div class="card-body">
          <h5 class="fw-bold text-warning">📦 Total Orders</h5>
          <h2 class="display-6 mb-0"><?=$total_orders?></h2>
        </div>
      </div>
    </div>
  </div>

  <hr class="my-4">

  <!-- ✅ Navigation Buttons -->
  <div class="text-center">
    <a href="/agrimart/products.php" class="btn btn-outline-success me-2">View Products</a>
    <a href="/agrimart/orders.php" class="btn btn-outline-primary me-2">View Orders</a>
    <a href="/agrimart/logout.php" class="btn btn-danger">Logout</a>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
