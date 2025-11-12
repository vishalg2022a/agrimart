<?php
require_once __DIR__ . '/includes/header.php';
$cart = $_SESSION['cart'] ?? [];

if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    foreach($_POST['qty'] as $pid => $q){
        $pid = intval($pid);
        $q = max(0,intval($q));
        if($q <= 0){ unset($cart[$pid]); } else { $cart[$pid]['qty'] = $q; }
    }
    $_SESSION['cart'] = $cart;
    header('Location: /agrimart/cart.php');
    exit;
}

$total = 0;
?>
<h2>Your Cart</h2>
<?php if(empty($cart)): ?>
  <div class="alert alert-info">Cart is empty. Browse <a href="/agrimart/products.php">products</a>.</div>
<?php else: ?>
<form method="post">
  <table class="table table-hover">
    <thead><tr><th>Product</th><th>Price</th><th>Qty</th><th>Subtotal</th><th></th></tr></thead>
    <tbody>
      <?php foreach($cart as $c): $sub = $c['price']*$c['qty']; $total += $sub; ?>
        <tr>
          <td><?=htmlspecialchars($c['name'])?></td>
          <td>₹<?=number_format($c['price'],2)?></td>
          <td><input type="number" name="qty[<?=$c['product_id']?>]" value="<?=$c['qty']?>" min="0" class="form-control" style="width:90px;"></td>
          <td>₹<?=number_format($sub,2)?></td>
          <td><a href="/agrimart/cart_remove.php?id=<?=$c['product_id']?>" class="btn btn-sm btn-outline-danger">Remove</a></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <div class="d-flex justify-content-between align-items-center">
    <div><strong>Total: ₹<?=number_format($total,2)?></strong></div>
    <div>
      <button name="update" class="btn btn-outline-secondary">Update</button>
      <a href="/agrimart/checkout.php" class="btn btn-accent">Checkout</a>
    </div>
  </div>
</form>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
