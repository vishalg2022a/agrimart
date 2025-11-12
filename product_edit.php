<?php
require_once __DIR__ . '/includes/auth_check.php';
require_once __DIR__ . '/includes/header.php';

$user = current_user();

// Only farmer or admin can edit
if (!is_logged() || !in_array($user['role'], ['farmer', 'admin'])) {
    echo "<div class='alert alert-danger mt-3'>❌ Unauthorized access.</div>";
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

$id = intval($_GET['id'] ?? 0);

// Fetch product and ensure ownership
$stmt = $pdo->prepare("SELECT * FROM products WHERE product_id = ?");
$stmt->execute([$id]);
$p = $stmt->fetch();

if (!$p) {
    echo "<div class='alert alert-danger mt-3'>⚠️ Product not found.</div>";
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

if ($user['role'] === 'farmer' && $p['farmer_id'] != $user['user_id']) {
    echo "<div class='alert alert-danger mt-3'>🚫 You don’t have permission to edit this product.</div>";
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

$errors = [];
$success = false;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $cat = trim($_POST['category'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $price = floatval($_POST['price'] ?? 0);
    $qty = intval($_POST['quantity'] ?? 0);

    // Validation
    if (!$name) $errors[] = "⚠️ Product name is required.";
    if (!$cat) $errors[] = "⚠️ Category is required.";
    if ($price <= 0) $errors[] = "⚠️ Price must be greater than zero.";
    if ($qty < 0) $errors[] = "⚠️ Quantity cannot be negative.";

    // Handle image upload (optional)
    $image = $p['image'];
    if (!empty($_FILES['image']['name'])) {
        $file = $_FILES['image'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        if (in_array($ext, $allowed)) {
            $newName = uniqid('prod_') . '.' . $ext;
            $target = __DIR__ . '/assets/uploads/' . $newName;
            move_uploaded_file($file['tmp_name'], $target);
            $image = $newName;
        } else {
            $errors[] = "⚠️ Only JPG, PNG, or WEBP images are allowed.";
        }
    }

    // Update database if valid
    if (empty($errors)) {
        $update = $pdo->prepare("UPDATE products 
            SET name=?, category=?, description=?, price=?, quantity=?, image=? 
            WHERE product_id=?");
        $update->execute([$name, $cat, $desc, $price, $qty, $image, $id]);
        $success = true;

        // Refresh product data
        $stmt->execute([$id]);
        $p = $stmt->fetch();
    }
}
?>

<div class="container mt-4">
  <h2 class="text-success fw-bold mb-3">✏️ Edit Product</h2>

  <?php if ($success): ?>
    <div class="alert alert-success">✅ Product updated successfully!</div>
  <?php endif; ?>

  <?php foreach ($errors as $e): ?>
    <div class="alert alert-danger"><?=$e?></div>
  <?php endforeach; ?>

  <form method="post" enctype="multipart/form-data" class="card p-4 shadow-sm border-0">
    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label fw-semibold">Product Name</label>
        <input class="form-control" name="name" value="<?=htmlspecialchars($p['name'])?>" required>
      </div>

      <div class="col-md-6">
        <label class="form-label fw-semibold">Category</label>
        <input class="form-control" name="category" value="<?=htmlspecialchars($p['category'])?>" required>
      </div>

      <div class="col-12">
        <label class="form-label fw-semibold">Description</label>
        <textarea class="form-control" name="description" rows="3" required><?=htmlspecialchars($p['description'])?></textarea>
      </div>

      <div class="col-md-6">
        <label class="form-label fw-semibold">Price (₹)</label>
        <input class="form-control" name="price" type="number" step="0.01" value="<?=htmlspecialchars($p['price'])?>" required>
      </div>

      <div class="col-md-6">
        <label class="form-label fw-semibold">Quantity</label>
        <input class="form-control" name="quantity" type="number" value="<?=htmlspecialchars($p['quantity'])?>" required>
      </div>

      <div class="col-md-6">
        <label class="form-label fw-semibold">Update Image (optional)</label>
        <input class="form-control" type="file" name="image">
      </div>

      <div class="col-md-6 d-flex align-items-center">
        <div>
          <p class="mb-1 fw-semibold">Current Image:</p>
          <img src="/agrimart/assets/uploads/<?=htmlspecialchars($p['image'])?>" width="100" height="100" class="rounded shadow-sm border">
        </div>
      </div>
    </div>

    <div class="mt-4">
      <button class="btn btn-success px-4">💾 Save Changes</button>
      <a href="/agrimart/my_products.php" class="btn btn-secondary ms-2">⬅️ Back</a>
    </div>
  </form>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
