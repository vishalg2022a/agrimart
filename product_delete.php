<?php
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/auth_check.php';

if (!is_logged()) {
    header("Location: /agrimart/login.php");
    exit;
}

$user = current_user();
$id = intval($_GET['id'] ?? 0);

if ($id <= 0) {
    header("Location: /agrimart/my_products.php?error=invalid");
    exit;
}

// Get the product
$stmt = $pdo->prepare("SELECT * FROM products WHERE product_id=?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    header("Location: /agrimart/my_products.php?error=notfound");
    exit;
}

// Permission check
if ($user['role'] === 'farmer' && $product['farmer_id'] != $user['user_id']) {
    header("Location: /agrimart/my_products.php?error=unauthorized");
    exit;
}

// ---------- SOFT DELETE ----------
$update = $pdo->prepare("UPDATE products SET status='deleted' WHERE product_id=?");
$update->execute([$id]);

// Optional: remove image file
if (!empty($product['image'])) {
    $imgPath = __DIR__ . '/assets/uploads/' . $product['image'];
    if (file_exists($imgPath)) unlink($imgPath);
}

header("Location: /agrimart/my_products.php?deleted=1");
exit;
?>
