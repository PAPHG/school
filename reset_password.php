<?php
require_once __DIR__ . '/db.php';
session_start();

$msg = '';

if (!isset($_GET['token'])) {
    die('Invalid request');
}

$token = $_GET['token'];

// Check if token exists and is valid
$stmt = $conn->prepare("SELECT id, reset_expires FROM users WHERE reset_token=? LIMIT 1");
$stmt->bind_param("s", $token);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if (!$user) die("Invalid or expired token.");
if (strtotime($user['reset_expires']) < time()) die("Token expired.");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'];
    $confirm  = $_POST['confirm'];

    if ($password !== $confirm) {
        $msg = "Passwords do not match!";
    } else {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET password=?, reset_token=NULL, reset_expires=NULL WHERE id=?");
        $stmt->bind_param("si", $hashed, $user['id']);
        if ($stmt->execute()) {
            header("Location: index.php?reset=success");
            exit;
        } else {
            $msg = "Error updating password!";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Reset Password</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    background: linear-gradient(135deg, #667eea, #764ba2);
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}
.card {
    width: 400px;
    border-radius: 15px;
    padding: 25px;
    background: #fff;
    box-shadow: 0 15px 30px rgba(0,0,0,0.2);
}
</style>
</head>
<body>
<div class="card">
    <h4 class="text-center text-primary mb-3">Reset Password</h4>
    <?php if ($msg): ?><div class="alert alert-danger"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
    <form method="post">
        <input type="password" name="password" class="form-control mb-3" placeholder="New Password" required>
        <input type="password" name="confirm" class="form-control mb-3" placeholder="Confirm Password" required>
        <button type="submit" class="btn btn-primary w-100">Reset Password</button>
    </form>
</div>
</body>
</html>
