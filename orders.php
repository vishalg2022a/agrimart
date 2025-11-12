<?php
require_once __DIR__ . '/includes/header.php';
if(!is_logged()){ header('Location: /agrimart/login.php'); exit; }

$uid = $_SESSION['user']['user_id'];
$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY order_date DESC");
$stmt->execute([$uid]);
$orders = $stmt->fetchAll();
?>
<h2>Your Orders</h2>

<?php if(isset($_GET['placed'])): ?><div class="alert alert-success">Order placed successfully.</div><?php endif; ?>

<?php if(!$orders): ?>
  <div class="alert alert-info">No orders yet.</div>
<?php else: ?>
  <?php foreach($orders as $o): ?>
    <div class="card mb-3">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <div>
            <h5>Order #<?=$o['order_id']?></h5>
            <div class="small-muted">Placed: <?=$o['order_date']?></div>
          </div>
          <div class="text-end">
            <div><strong>₹<?=number_format($o['total_amount'],2)?></strong></div>
            <div><span class="badge bg-secondary"><?=htmlspecialchars($o['delivery_status'])?></span></div>
            <a href="/agrimart/order_view.php?id=<?=$o['order_id']?>" class="btn btn-sm btn-outline-primary mt-2">View</a>
          </div>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
