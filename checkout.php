<?php
require_once __DIR__ . '/includes/header.php';

if (!is_logged()) {
    header('Location: /agrimart/login.php');
    exit;
}

$user = current_user();

if (empty($_SESSION['cart'])) {
    echo "<div class='alert alert-warning'>Your cart is empty.</div>";
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

$total = 0;
foreach ($_SESSION['cart'] as $item) {
    $total += $item['price'] * $item['qty'];
}

// ✅ Start transaction
$pdo->beginTransaction();

try {
    $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_amount, order_date, delivery_status) VALUES (?, ?, NOW(), 'Pending')");
    $stmt->execute([$user['user_id'], $total]);
    $order_id = $pdo->lastInsertId();

    $insert_detail = $pdo->prepare("INSERT INTO order_details (order_id, product_id, quantity, price_at_order) VALUES (?, ?, ?, ?)");
    $update_stock  = $pdo->prepare("UPDATE products SET quantity = quantity - ? WHERE product_id = ?");

    foreach ($_SESSION['cart'] as $item) {
        $pid   = $item['product_id'];
        $qty   = $item['qty'];
        $price = $item['price']; // per unit

        $insert_detail->execute([$order_id, $pid, $qty, $price]);
        $update_stock->execute([$qty, $pid]);
    }

    $pdo->commit();
    unset($_SESSION['cart']);

    echo "<div class='alert alert-success text-center fs-5 p-3'>
            ✅ Order placed successfully! Redirecting to orders page...
          </div>";
    echo "<meta http-equiv='refresh' content='2;url=/agrimart/orders.php'>";

} catch (Exception $e) {
    $pdo->rollBack();
    echo "<div class='alert alert-danger mt-4'>❌ Order failed: " . htmlspecialchars($e->getMessage()) . "</div>";
}

require_once __DIR__ . '/includes/footer.php';
?>
