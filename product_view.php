<?php
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/auth_check.php';

$user = current_user();
$id = intval($_GET['id'] ?? 0);

// 🧩 Fetch product details
$stmt = $pdo->prepare("
    SELECT p.*, u.name AS farmer_name, u.phone, u.address 
    FROM products p 
    JOIN users u ON u.user_id = p.farmer_id 
    WHERE p.product_id = ?
");
$stmt->execute([$id]);
$p = $stmt->fetch();

if (!$p) {
    echo "<div class='alert alert-danger'>Product not found.</div>";
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

// 🧩 Handle feedback form
$stmt = $pdo->prepare("SELECT * FROM feedbacks WHERE product_id=? AND user_id=?");
$stmt->execute([$p['product_id'], $user['user_id']]);
$existing = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['feedback_submit'])) {
    $rating = intval($_POST['rating'] ?? 0);
    $comment = trim($_POST['comment'] ?? '');

    if ($rating < 1 || $rating > 5) {
        echo "<div class='alert alert-danger'>⚠️ Please select a valid rating (1–5).</div>";
    } else {
        if ($existing) {
            $stmt = $pdo->prepare("UPDATE feedbacks SET comment=?, rating=? WHERE feedback_id=?");
            $stmt->execute([$comment, $rating, $existing['feedback_id']]);
            echo "<div class='alert alert-success'>✅ Feedback updated successfully!</div>";
        } else {
            $stmt = $pdo->prepare("INSERT INTO feedbacks (user_id, product_id, comment, rating) VALUES (?,?,?,?)");
            $stmt->execute([$user['user_id'], $p['product_id'], $comment, $rating]);
            echo "<div class='alert alert-success'>✅ Feedback added successfully!</div>";
        }
    }
}

// 🧩 Fetch feedbacks list
$stmt = $pdo->prepare("
    SELECT f.*, u.name 
    FROM feedbacks f 
    JOIN users u ON u.user_id = f.user_id 
    WHERE f.product_id=? 
    ORDER BY f.created_at DESC
");
$stmt->execute([$p['product_id']]);
$feedbacks = $stmt->fetchAll();
?>

<div class="row mt-4">
  <div class="col-md-6">
    <?php if ($p['image'] && file_exists(__DIR__ . '/assets/uploads/' . $p['image'])): ?>
      <img src="/agrimart/assets/uploads/<?=htmlspecialchars($p['image'])?>" class="w-100 rounded shadow-sm" alt="">
    <?php else: ?>
      <div class="border rounded p-5 text-center text-muted bg-light">No image available</div>
    <?php endif; ?>
  </div>

  <div class="col-md-6">
    <h2 class="fw-bold"><?=htmlspecialchars($p['name'])?></h2>
    <p class="text-muted mb-1">By <strong><?=htmlspecialchars($p['farmer_name'])?></strong></p>
    <h4 class="text-success mb-2">₹<?=number_format($p['price'], 2)?></h4>
    <p><?=nl2br(htmlspecialchars($p['description']))?></p>
    <p><strong>Available:</strong> <?=$p['quantity']?> units</p>

    <!-- Normal Add to Cart -->
    <div class="d-flex gap-2 mb-3">
      <?php if ($user && $user['role'] !== 'farmer' && $user['user_id'] !== $p['farmer_id']): ?>
        <a href="/agrimart/cart_add.php?id=<?=$p['product_id']?>" class="btn btn-accent">Add to cart</a>
      <?php else: ?>
        <button class="btn btn-secondary" disabled>Not available for farmers</button>
      <?php endif; ?>
      <a href="/agrimart/products.php" class="btn btn-outline-secondary">Back</a>
    </div>

    <!-- Trader Bulk Order Form -->
    <?php if ($user['role'] === 'trader'): ?>
      <hr>
      <h5 class="text-success">📦 Request Bulk Order</h5>
      <form method="post" action="/agrimart/request_bulk.php" class="card p-3 shadow-sm">
        <input type="hidden" name="product_id" value="<?=$p['product_id']?>">
        <div class="mb-3">
          <label class="form-label">Quantity (kg)</label>
          <input type="number" name="quantity" class="form-control" min="50" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Offered Price (₹)</label>
          <input type="number" name="price" class="form-control" min="1" required>
        </div>
        <button class="btn btn-success">Send Request</button>
      </form>

      <div class="alert alert-info mt-3">
        <strong>👨‍🌾 Farmer Contact:</strong><br>
        Name: <?=htmlspecialchars($p['farmer_name'])?><br>
        Phone: <?=htmlspecialchars($p['phone'] ?: 'Not provided')?><br>
        Address: <?=htmlspecialchars($p['address'] ?: 'Not available')?>
      </div>
    <?php endif; ?>
  </div>
</div>

<hr class="my-4">

<!-- Feedback Section -->
<div class="feedback-section mt-4">
  <h4 class="text-success mb-3">💬 Product Feedback</h4>

  <?php if (in_array($user['role'], ['customer','trader'])): ?>
    <form method="post" class="card p-3 mb-4 shadow-sm">
      <h5 class="fw-bold mb-2">Leave your feedback</h5>
      <div class="mb-2">
        <label class="form-label">Rating (1 to 5)</label>
        <select class="form-select" name="rating" required>
          <option value="">Select rating</option>
          <?php for($i=1;$i<=5;$i++): ?>
            <option value="<?=$i?>" <?=($existing && $existing['rating']==$i)?'selected':''?>><?=$i?> ★</option>
          <?php endfor; ?>
        </select>
      </div>
      <div class="mb-3">
        <label class="form-label">Comment</label>
        <textarea class="form-control" name="comment" rows="3"><?=htmlspecialchars($existing['comment'] ?? '')?></textarea>
      </div>
      <button type="submit" name="feedback_submit" class="btn btn-success">Submit Feedback</button>
    </form>
  <?php endif; ?>

  <?php if ($feedbacks): ?>
    <?php foreach ($feedbacks as $fb): ?>
      <div class="card mb-3 shadow-sm">
        <div class="card-body">
          <h6 class="mb-1 text-success"><?=htmlspecialchars($fb['name'])?></h6>
          <p class="text-warning mb-1">
            <?=str_repeat("★", intval($fb['rating']))?>
            <?=str_repeat("☆", 5 - intval($fb['rating']))?>
          </p>
          <p><?=nl2br(htmlspecialchars($fb['comment']))?></p>
          <small class="text-muted"><?=date('d M Y, h:i A', strtotime($fb['created_at']))?></small>
        </div>
      </div>
    <?php endforeach; ?>
  <?php else: ?>
    <div class="alert alert-secondary">No feedback yet. Be the first to review!</div>
  <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
