<?php
require_once __DIR__ . '/includes/auth_check.php';
require_once __DIR__ . '/includes/header.php';

$user = current_user();

if ($user['role'] !== 'farmer' && $user['role'] !== 'admin') {
    echo "<div class='alert alert-danger mt-4'>🚫 Access denied. Only farmers and admins can view this page.</div>";
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

// ✅ Fetch only the products created by this farmer
$stmt = $pdo->prepare("SELECT * FROM products WHERE farmer_id = ?");
$stmt->execute([$user['user_id']]);
$myProducts = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container mt-4">
  <h2 class="fw-bold text-success mb-3">🌾 My Products</h2>

  <?php if (isset($_GET['deleted'])): ?>
    <div class="alert alert-success">✅ Product deleted successfully!</div>
  <?php elseif (isset($_GET['error'])): ?>
    <div class="alert alert-danger">❌ <?=htmlspecialchars($_GET['error'])?></div>
  <?php endif; ?>

  <a href="/agrimart/product_add.php" class="btn btn-success mb-3">➕ Add New Product</a>

  <?php if (empty($myProducts)): ?>
    <div class="alert alert-info">You haven’t added any products yet.</div>
  <?php else: ?>
    <div class="row g-3">
      <?php foreach ($myProducts as $p): ?>
        <div class="col-md-4">
          <div class="card h-100 shadow-sm border-0">
            <img src="/agrimart/assets/uploads/<?=htmlspecialchars($p['image'])?>" 
                 class="card-img-top" style="height:200px;object-fit:cover;">
            <div class="card-body">
              <h5 class="card-title text-success"><?=htmlspecialchars($p['name'])?></h5>
              <p class="card-text small mb-1"><strong>Category:</strong> <?=htmlspecialchars($p['category'])?></p>
              <p class="card-text mb-1"><strong>Price:</strong> ₹<?=htmlspecialchars($p['price'])?></p>
              <p class="card-text mb-1"><strong>Qty:</strong> <?=htmlspecialchars($p['quantity'])?></p>
            </div>
            <div class="card-footer bg-white text-center">
              <a href="/agrimart/product_edit.php?id=<?=$p['product_id']?>" class="btn btn-warning btn-sm me-2">
                ✏️ Edit
              </a>
              <a href="/agrimart/product_delete.php?id=<?=$p['product_id']?>" class="btn btn-danger btn-sm"
                 onclick="return confirm('Are you sure you want to delete this product?');">
                🗑️ Delete
              </a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
