<?php
require_once __DIR__ . '/includes/header.php';

$id = intval($_GET['id'] ?? 0);

// ✅ Fetch Order Details
$stmt = $pdo->prepare("
    SELECT o.*, u.name AS customer 
    FROM orders o 
    JOIN users u ON u.user_id = o.user_id 
    WHERE o.order_id = ?
");
$stmt->execute([$id]);
$order = $stmt->fetch();

if (!$order) {
    echo "<div class='alert alert-danger mt-4'>❌ Order not found.</div>";
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

// ✅ Fetch Ordered Items
$itemStmt = $pdo->prepare("
    SELECT od.*, p.name, p.image 
    FROM order_details od 
    JOIN products p ON p.product_id = od.product_id 
    WHERE od.order_id = ?
");
$itemStmt->execute([$id]);
$items = $itemStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container mt-4">
  <h2 class="fw-bold text-success mb-3">📦 Order #<?=$order['order_id']?></h2>

  <div class="card shadow-sm border-0 mb-4 p-3">
    <div><strong>🧑 Customer:</strong> <?=htmlspecialchars($order['customer'])?></div>
    <div><strong>📅 Placed:</strong> <?=date('d M Y, h:i A', strtotime($order['order_date']))?></div>
    <div><strong>🚚 Status:</strong> <?=ucfirst($order['delivery_status'])?></div>
  </div>

  <h5 class="fw-bold mb-3">🛒 Ordered Items</h5>

  <?php if (empty($items)): ?>
    <div class="alert alert-warning">No items found in this order.</div>
  <?php else: ?>
    <div class="table-responsive">
      <table class="table table-bordered align-middle">
        <thead class="table-success text-center">
          <tr>
            <th>Product</th>
            <th>Quantity</th>
            <th>Price (₹)</th>
            <th>Subtotal (₹)</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $total = 0;
          foreach ($items as $it):
              $subtotal = $it['quantity'] * $it['price_at_order'];
              $total += $subtotal;
          ?>
            <tr>
              <td>
                <div class="d-flex align-items-center">
                  <?php if(!empty($it['image']) && file_exists(__DIR__ . '/assets/uploads/' . $it['image'])): ?>
                    <img src="/agrimart/assets/uploads/<?=htmlspecialchars($it['image'])?>" 
                         style="height:50px;width:50px;object-fit:cover;margin-right:8px;border-radius:6px;">
                  <?php endif; ?>
                  <?=htmlspecialchars($it['name'])?>
                </div>
                <div class="text-muted small">
                  <?=$it['quantity']?> × ₹<?=number_format($it['price_at_order'], 2)?> = ₹<?=number_format($subtotal, 2)?>
                </div>
              </td>
              <td class="text-center"><?=$it['quantity']?></td>
              <td class="text-end"><?=number_format($it['price_at_order'], 2)?></td>
              <td class="text-end"><?=number_format($subtotal, 2)?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
        <tfoot>
          <tr class="table-light fw-bold">
            <td colspan="3" class="text-end">Total</td>
            <td class="text-end">₹<?=number_format($total, 2)?></td>
          </tr>
        </tfoot>
      </table>
    </div>
  <?php endif; ?>

  <a href="/agrimart/orders.php" class="btn btn-outline-success mt-3">← Back to Orders</a>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
