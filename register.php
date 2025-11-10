<?php
require_once __DIR__ . '/db.php';
session_start();

$err = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username   = trim($_POST['username']);
    $email      = trim($_POST['email']);
    $password   = $_POST['password'];
    $confirm    = $_POST['confirm_password'];
    $role       = $_POST['role'];

    if (!$username || !$email || !$password || !$confirm || !$role) {
        $err = "Please fill in all fields";
    } elseif ($password !== $confirm) {
        $err = "Passwords do not match";
    } else {
        // Check if user/email exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE username=? OR email=? LIMIT 1");
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $exists = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($exists) {
            $err = "Username or Email already exists";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $username, $email, $hashed, $role);
            if ($stmt->execute()) $success = "Account created successfully! You can now login.";
            else $err = "Error: " . $stmt->error;
            $stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Register - School Management</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    background: linear-gradient(135deg, #667eea, #764ba2);
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    font-family: "Poppins", sans-serif;
}

.card {
    border-radius: 15px;
    padding: 30px;
    width: 100%;
    max-width: 450px;
    box-shadow: 0 15px 30px rgba(0,0,0,0.2);
    background-color: #fff;
}

.card h3 {
    text-align: center;
    margin-bottom: 25px;
    color: #764ba2;
    font-weight: 700;
}

input, select {
    border-radius: 10px;
    border: 1px solid #ddd;
    padding: 10px 12px;
    width: 100%;
    margin-bottom: 15px;
}

input:focus, select:focus {
    border-color: #764ba2;
    box-shadow: 0 0 5px rgba(118,75,162,0.5);
    outline: none;
}

.btn-primary {
    background: #764ba2;
    width: 100%;
    font-weight: 600;
    border-radius: 10px;
    border: none;
    padding: 10px;
    transition: all 0.3s;
}

.btn-primary:hover {
    background: #667eea;
}

.alert {
    border-radius: 10px;
    font-weight: 600;
    text-align: center;
}

.text-center a {
    color: #764ba2;
    font-weight: 600;
    text-decoration: none;
}

.text-center a:hover {
    text-decoration: underline;
}
</style>
</head>
<body>

<div class="card">
    <h3>📝 Create Account</h3>

    <?php if ($err): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($err) ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <form method="post">
        <input type="text" name="username" placeholder="Username" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="password" name="confirm_password" placeholder="Confirm Password" required>
        <select name="role" required>
            <option value="">Select Role</option>
            <option value="admin">Admin</option>
            <option value="teacher">Teacher</option>
            <option value="student">Student</option>
            <option value="staff">Staff</option>
        </select>
        <button type="submit" class="btn btn-primary">Register</button>
    </form>

    <div class="text-center mt-3">
        Already have an account? <a href="login.php">Login here</a>
    </div>
</div>

</body>
</html>
