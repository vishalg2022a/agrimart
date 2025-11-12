<?php
require_once __DIR__ . '/includes/header.php';
if(!is_logged() || !in_array(current_user()['role'], ['farmer','admin'])) {
    echo "<div class='alert alert-danger'>Only farmers/admin can add products.</div>";
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

$errors = [];
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = trim($_POST['name'] ?? '');
    $cat = trim($_POST['category'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $price = floatval($_POST['price'] ?? 0);
    $qty = intval($_POST['quantity'] ?? 0);

    $img_name = null;
    if(!empty($_FILES['image']['name'])){
        $target_dir = __DIR__ . '/assets/uploads/';
        if(!is_dir($target_dir)) mkdir($target_dir,0755,true);
        $img_name = time() . '_' . preg_replace('/[^a-zA-Z0-9_\-\.]/','_',basename($_FILES['image']['name']));
        move_uploaded_file($_FILES['image']['tmp_name'], $target_dir . $img_name);
    }

    if(!$name) $errors[] = "Name required.";
    if($price <= 0) $errors[] = "Enter valid price.";
    if($qty < 0) $errors[] = "Quantity invalid.";

    if(empty($errors)){
        $ins = $pdo->prepare("INSERT INTO products (farmer_id,name,category,description,price,quantity,image) VALUES (?,?,?,?,?,?,?)");
        $ins->execute([current_user()['user_id'],$name,$cat,$desc,$price,$qty,$img_name]);
        header('Location: /agrimart/products.php');
        exit;
    }
}
?>
<h2>Add Product</h2>
<?php foreach($errors as $e): ?><div class="alert alert-danger"><?=$e?></div><?php endforeach; ?>

<form method="post" enctype="multipart/form-data" class="card p-3">
  <div class="mb-3"><label>Product name</label><input class="form-control" name="name" required></div>
  <div class="mb-3"><label>Category</label><input class="form-control" name="category"></div>
  <div class="mb-3"><label>Description</label><textarea class="form-control" name="description"></textarea></div>
  <div class="mb-3"><label>Price</label><input class="form-control" name="price" type="number" step="0.01" required></div>
  <div class="mb-3"><label>Quantity</label><input class="form-control" name="quantity" type="number" required></div>
  <div class="mb-3"><label>Image (optional)</label><input class="form-control" name="image" type="file" accept="image/*"></div>
  <button class="btn btn-accent">Add Product</button>
</form>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
