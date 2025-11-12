<?php
require_once __DIR__ . '/includes/header.php';

if (!is_logged()) {
    header('Location: /agrimart/login.php');
    exit;
}

$id  = intval($_GET['id'] ?? 0);
$qty = intval($_GET['qty'] ?? 1);
if ($qty <= 0) $qty = 1;

// ✅ Fetch product
$stmt = $pdo->prepare("SELECT * FROM products WHERE product_id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    echo "<script>alert('Product not found'); window.location='/agrimart/products.php';</script>";
    exit;
}

if ($product['quantity'] <= 0) {
    echo "<script>alert('Product is out of stock'); window.location='/agrimart/products.php';</script>";
    exit;
}

// ✅ Initialize cart
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// ✅ If item already in cart, update its quantity
if (isset($_SESSION['cart'][$id])) {
    $_SESSION['cart'][$id]['qty'] += $qty;
} else {
    $_SESSION['cart'][$id] = [
        'product_id' => $product['product_id'],
        'name'       => $product['name'],
        'price'      => (float)$product['price'], // per unit price
        'qty'        => $qty
    ];
}

// ✅ Debugging (you can remove later)
# echo "<pre>"; print_r($_SESSION['cart']); echo "</pre>"; exit;

// ✅ Redirect
echo "<script>alert('Added to cart successfully!'); window.location='/agrimart/cart.php';</script>";
exit;
?>
