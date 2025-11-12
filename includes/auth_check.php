<?php
// includes/auth_check.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/db.php'; // keep database connection

// ✅ DO NOT redeclare is_logged() and current_user()
// They already exist in header.php

if (!isset($_SESSION['user'])) {
    header("Location: /agrimart/login.php");
    exit();
}
?>
