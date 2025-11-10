<?php
require_once __DIR__ . '/db.php';
session_start();

$login_err = '';
$register_err = '';
$register_success = '';

// Redirect if logged in
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

// HANDLE LOGIN
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'login') {
    $username = trim($_POST['login_username']);
    $password = $_POST['login_password'];

    $stmt = $conn->prepare('SELECT id, password, role FROM users WHERE username = ? OR email = ? LIMIT 1');
    $stmt->bind_param('ss', $username, $username);
    $stmt->execute();
    $r = $stmt->get_result()->fetch_assoc();

    if ($r && password_verify($password, $r['password'])) {
        $_SESSION['user_id'] = $r['id'];
        $_SESSION['role'] = $r['role'];
        header('Location: dashboard.php');
        exit;
    } else {
        $login_err = 'Invalid login credentials';
    }
}

// HANDLE REGISTER
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'register') {
    $username = trim($_POST['reg_username']);
    $email = trim($_POST['reg_email']);
    $password = $_POST['reg_password'];
    $confirm = $_POST['reg_confirm_password'];
    $role = $_POST['reg_role'];

    if (!$username || !$email || !$password || !$confirm || !$role) {
        $register_err = "Please fill in all fields";
    } elseif ($password !== $confirm) {
        $register_err = "Passwords do not match";
    } else {
        $stmt = $conn->prepare("SELECT id FROM users WHERE username=? OR email=? LIMIT 1");
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $exists = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($exists) {
            $register_err = "Username or Email already exists";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $username, $email, $hashed, $role);
            if ($stmt->execute()) {
                $register_success = "Account created successfully! You can now login.";
            } else {
                $register_err = "Error: " . $stmt->error;
            }
            $stmt->close();
        }
    }
}
?>
