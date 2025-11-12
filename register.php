<?php
require_once __DIR__ . '/includes/header.php';
$errors = [];
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = trim($_POST['name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $role = in_array($_POST['role'] ?? 'customer',['customer','farmer','trader']) ? $_POST['role'] : 'customer';

    if(!$name || !$email || !$password) $errors[] = "All fields required.";
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email.";

    if(empty($errors)){
        $stmt = $pdo->prepare("SELECT user_id FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        if($stmt->fetch()) $errors[] = "Email already registered.";
        else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins = $pdo->prepare("INSERT INTO users (name,email,password,role) VALUES (?,?,?,?)");
            $ins->execute([$name,$email,$hash,$role]);
            header('Location: /agrimart/login.php?registered=1');
            exit;
        }
    }
}
?>
<h2>Register</h2>
<?php foreach($errors as $e): ?>
  <div class="alert alert-danger"><?=$e?></div>
<?php endforeach; ?>

<form method="post" class="card p-3">
  <div class="mb-3"><label>Name</label><input class="form-control" name="name" required></div>
  <div class="mb-3"><label>Email</label><input class="form-control" name="email" type="email" required></div>
  <div class="mb-3"><label>Password</label><input class="form-control" name="password" type="password" required></div>
  <div class="mb-3"><label>Role</label>
    <select name="role" class="form-select">
      <option value="customer">Customer</option>
      <option value="farmer">Farmer</option>
      <option value="trader">Trader</option>
    </select>
  </div>
  <button class="btn btn-accent">Register</button>
</form>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
