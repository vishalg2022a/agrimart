<?php
require_once __DIR__ . '/includes/db.php';
$id = intval($_GET['id'] ?? 0);
if(isset($_SESSION['cart'][$id])) {
    unset($_SESSION['cart'][$id]);
}
header('Location: /agrimart/cart.php');
exit;
