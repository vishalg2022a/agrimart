<?php
session_start();
require_once __DIR__ . '/includes/db.php';

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
    $stmt->execute([$email]);
    $u = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($u) {
        $valid = password_verify($password, $u['password']);
        // fallback for legacy plain admin password (if present)
        if (!$valid && $u['role'] === 'admin' && $u['password'] === $password) {
            $valid = true;
        }

        if ($valid) {
            $_SESSION['user'] = [
                'user_id' => $u['user_id'],
                'name' => $u['name'],
                'email' => $u['email'],
                'role' => $u['role'],
                'address' => $u['address'] ?? ''
            ];
            if ($u['role'] === 'admin') {
                header('Location: /agrimart/admin_dashboard.php');
            } elseif ($u['role'] === 'trader') {
                header('Location: /agrimart/trader_dashboard.php');
            } else {
                header('Location: /agrimart/products.php');
            }
            exit;
        }
    }
    $error = "Invalid credentials.";
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="container mt-5">
  <h2 class="text-success mb-4">🔐 Login</h2>

  <?php if (isset($_GET['registered'])): ?>
    <div class="alert alert-success">✅ Registered successfully. Please login.</div>
  <?php endif; ?>

  <?php if ($error): ?>
    <div class="alert alert-danger"><?=$error?></div>
  <?php endif; ?>

  <form method="post" class="card p-4 shadow-sm border-0">
    <div class="mb-3">
      <label class="form-label fw-bold">Email</label>
      <input class="form-control" name="email" type="email" required placeholder="Enter your email">
    </div>

    <div class="mb-3">
      <label class="form-label fw-bold">Password</label>
      <input class="form-control" name="password" type="password" required placeholder="Enter your password">
    </div>

    <button class="btn btn-success w-100 fw-bold">Login</button>
  </form>

  <p class="mt-3 text-center">
    New user? <a href="/agrimart/register.php" class="text-success fw-bold">Create an account</a>
  </p>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
