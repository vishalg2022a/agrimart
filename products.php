<?php
require_once __DIR__ . '/includes/header.php';

// Redirect if not logged in
if (!is_logged()) {
    header("Location: /agrimart/login.php");
    exit();
}

require_once __DIR__ . '/includes/auth_check.php';

// Get logged-in user
$user = current_user();

// Fetch only active products with average rating
$sql = "SELECT p.*, u.name AS farmer_name,
        IFNULL((SELECT ROUND(AVG(rating),1) FROM feedbacks f WHERE f.product_id = p.product_id), 0) AS avg_rating
        FROM products p
        JOIN users u ON u.user_id = p.farmer_id
        WHERE p.quantity > 0
        ORDER BY p.created_at DESC";

$products = $pdo->query($sql)->fetchAll();
?>

<div class="hero d-flex justify-content-between align-items-center">
  <div>
    <h1 class="mb-1">Fresh produce — straight from local farmers</h1>
    <p class="small-muted mb-0">Support farmers, buy fresh — seasonal vegetables, fruits & grains.</p>
  </div>
  <div>
    <a href="/agrimart/product_add.php" class="btn btn-outline-success">Sell on AgriMart</a>
    <?php if ($user['role'] === 'farmer'): ?>
        <a href="/agrimart/farmer_dashboard.php" class="btn btn-outline-primary ms-2">Dashboard</a>
    <?php endif; ?>
  </div>
</div>

<div class="row g-4 mt-3">
  <?php if (!$products): ?>
    <div class="col-12"><div class="alert alert-info">No products available yet.</div></div>
  <?php endif; ?>

  <?php foreach ($products as $p): ?>
    <div class="col-md-4">
      <div class="card product-card h-100">
        <?php if ($p['image'] && file_exists(__DIR__ . '/assets/uploads/' . $p['image'])): ?>
          <img src="/agrimart/assets/uploads/<?=htmlspecialchars($p['image'])?>" class="product-image w-100" alt="">
        <?php else: ?>
          <div class="product-image w-100 d-flex align-items-center justify-content-center" style="background:#f1f5f9;">
            <div class="text-center small-muted">No image</div>
          </div>
        <?php endif; ?>

        <div class="card-body d-flex flex-column">
          <div class="d-flex justify-content-between mb-2">
            <h5 class="mb-0"><?=htmlspecialchars($p['name'])?></h5>
            <span class="badge badge-accent">₹<?=number_format($p['price'],2)?></span>
          </div>
          <p class="small-muted mb-2">By <?=htmlspecialchars($p['farmer_name'])?></p>
          <p class="flex-grow-1"><?=nl2br(htmlspecialchars(strlen($p['description'])>150 ? substr($p['description'],0,150).'...' : $p['description']))?></p>

          <div class="d-flex justify-content-between align-items-center mt-3">
            <div>
              <small class="text-muted">Qty: <?=$p['quantity']?></small><br>
              <small class="text-muted">Rating: <?=$p['avg_rating']>0 ? $p['avg_rating'].' ★' : '—'?></small>
            </div>
            <div>
              <a href="/agrimart/product_view.php?id=<?=$p['product_id']?>" class="btn btn-sm btn-outline-success">View</a>
              <?php if ($user['role'] !== 'farmer' || $user['user_id'] !== $p['farmer_id']): ?>
                <a href="/agrimart/cart_add.php?id=<?=$p['product_id']?>" class="btn btn-sm btn-accent">Add</a>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
