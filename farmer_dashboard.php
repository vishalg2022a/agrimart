<?php
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/auth_check.php';

$user = current_user();
if ($user['role'] !== 'farmer') {
    header("Location: /agrimart/products.php");
    exit;
}

// Handle success message
$success_msg = '';
if (isset($_GET['success']) && $_GET['success'] == 1) {
    $success_msg = "✅ Response submitted successfully!";
}

// Fetch bulk orders for farmer's products
$stmt = $pdo->prepare("
    SELECT b.*, p.name AS product_name, u.name AS trader_name
    FROM bulk_orders b
    JOIN products p ON p.product_id = b.product_id
    JOIN users u ON u.user_id = b.trader_id
    WHERE p.farmer_id = :farmer_id
    ORDER BY b.created_at DESC
");
$stmt->execute([':farmer_id' => $user['user_id']]);
$requests = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container mt-4">
    <h2>👨‍🌾 Farmer Dashboard</h2>

    <?php if ($success_msg): ?>
        <div class="alert alert-success"><?=$success_msg?></div>
    <?php endif; ?>

    <h4 class="mt-4">📦 Bulk Order Requests</h4>

    <?php if ($requests): ?>
        <table class="table table-bordered table-striped mt-3">
            <thead>
                <tr>
                    <th>Trader</th>
                    <th>Product</th>
                    <th>Quantity</th>
                    <th>Price (₹)</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($requests as $r): ?>
                    <tr>
                        <td><?=htmlspecialchars($r['trader_name'])?></td>
                        <td><?=htmlspecialchars($r['product_name'])?></td>
                        <td><?=intval($r['quantity'])?></td>
                        <td><?=number_format($r['price'],2)?></td>
                        <td>
                            <?php
                                if ($r['status'] === 'pending') echo '<span class="text-warning fw-bold">Pending</span>';
                                elseif ($r['status'] === 'accepted') echo '<span class="text-success fw-bold">Accepted</span>';
                                elseif ($r['status'] === 'rejected') echo '<span class="text-danger fw-bold">Rejected</span>';
                                else echo '<span>—</span>';
                            ?>
                        </td>
                        <td>
                            <?php if ($r['status'] === 'pending'): ?>
                                <form method="post" action="bulk_response.php" style="display:inline-block;">
                                    <input type="hidden" name="order_id" value="<?=$r['bulk_id']?>">
                                    <input type="hidden" name="action" value="accepted">
                                    <button class="btn btn-sm btn-success">Accept</button>
                                </form>
                                <form method="post" action="bulk_response.php" style="display:inline-block;">
                                    <input type="hidden" name="order_id" value="<?=$r['bulk_id']?>">
                                    <input type="hidden" name="action" value="rejected">
                                    <button class="btn btn-sm btn-danger">Reject</button>
                                </form>
                            <?php else: ?>
                                <em>Responded at <?=date('d M Y, h:i A', strtotime($r['responded_at']))?></em>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="alert alert-info mt-3">No bulk order requests yet.</div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
