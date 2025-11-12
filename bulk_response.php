<?php
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/auth_check.php';

$user = current_user();
if ($user['role'] !== 'farmer') {
    header("Location: /agrimart/products.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_id = intval($_POST['order_id'] ?? 0);
    $action = $_POST['action'] ?? '';

    if (!in_array($action, ['accepted', 'rejected'])) {
        header("Location: /agrimart/farmer_dashboard.php");
        exit;
    }

    // Update bulk order status
    $stmt = $pdo->prepare("
        UPDATE bulk_orders b
        JOIN products p ON p.product_id = b.product_id
        SET b.status = :status, b.responded_at = NOW()
        WHERE b.bulk_id = :order_id AND p.farmer_id = :farmer_id
    ");
    $stmt->execute([
        ':status' => $action,
        ':order_id' => $order_id,
        ':farmer_id' => $user['user_id']
    ]);

    header("Location: /agrimart/farmer_dashboard.php?success=1");
    exit;
}
