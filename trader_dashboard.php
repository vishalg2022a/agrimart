<?php
require_once __DIR__ . '/includes/header.php';
$user = current_user();

if (!$user || $user['role'] !== 'trader') {
    echo "<div class='alert alert-danger mt-4 text-center'>🚫 Access denied. Traders only.</div>";
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

$stmt = $pdo->prepare("
    SELECT b.*, p.name AS product_name, u.name AS farmer_name 
    FROM bulk_orders b 
    JOIN products p ON p.product_id = b.product_id
    JOIN users u ON u.user_id = p.farmer_id
    WHERE b.trader_id = ?
    ORDER BY b.created_at DESC
");
$stmt->execute([$user['user_id']]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container mt-5">
  <h2 class="fw-bold text-success mb-4">📦 Trader Dashboard</h2>
  <?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success">✅ Bulk order request sent successfully!</div>
  <?php endif; ?>

  <a href="/agrimart/products.php" class="btn btn-outline-success mb-4">🌾 Browse More Products</a>

  <?php if (!$orders): ?>
    <div class="alert alert-info">You haven't made any bulk orders yet.</div>
  <?php else: ?>
    <table class="table table-bordered align-middle shadow-sm">
      <thead class="table-success">
        <tr>
          <th>Product</th>
          <th>Farmer</th>
          <th>Quantity (kg)</th>
          <th>Price (₹)</th>
          <th>Status</th>
          <th>Date</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($orders as $o): ?>
          <tr>
            <td><?=htmlspecialchars($o['product_name'])?></td>
            <td><?=htmlspecialchars($o['farmer_name'])?></td>
            <td><?=$o['quantity']?></td>
            <td><?=number_format($o['price'], 2)?></td>
            <td>
              <span class="badge bg-<?= 
                $o['status']=='accepted' ? 'success' : ($o['status']=='rejected' ? 'danger' : 'warning')
              ?>">
                <?=ucfirst($o['status'])?>
              </span>
            </td>
            <td><?=date('d M Y, h:i A', strtotime($o['created_at']))?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
