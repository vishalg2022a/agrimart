<?php
require_once __DIR__ . '/includes/header.php';   // ✅ Added missing semicolon
require_once __DIR__ . '/includes/auth_check.php';

$user = current_user();

// Only traders can access
if ($user['role'] !== 'trader') {
    header("Location: /agrimart/products.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = intval($_POST['product_id']);
    $qty = intval($_POST['quantity']);
    $price = floatval($_POST['price']);

    // Simple validation
    if ($qty < 50 || $price <= 0) {
        header("Location: /agrimart/products.php?error=invalid");
        exit;
    }

    // Insert bulk order request
    $stmt = $pdo->prepare("INSERT INTO bulk_orders (trader_id, product_id, quantity, price) VALUES (?,?,?,?)");
    $stmt->execute([$user['user_id'], $product_id, $qty, $price]);

    // Redirect to trader dashboard with success message
    header("Location: /agrimart/trader_dashboard.php?success=1");
    exit;
}
?>
