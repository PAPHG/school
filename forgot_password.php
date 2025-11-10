<?php
require_once __DIR__ . '/db.php';
session_start();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'src/Exception.php';
require 'src/PHPMailer.php';
require 'src/SMTP.php';

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['forgot_email'])) {
    $email = trim($_POST['forgot_email']);

    $stmt = $conn->prepare("SELECT id FROM users WHERE email=? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if ($user) {
        $token = bin2hex(random_bytes(50));
        $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));

        $stmt = $conn->prepare("UPDATE users SET reset_token=?, reset_expires=? WHERE id=?");
        $stmt->bind_param("ssi", $token, $expires, $user['id']);
        $stmt->execute();

        $resetLink = "http://localhost/school/reset_password.php?token=$token";

        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'yourgmail@gmail.com'; // your Gmail
            $mail->Password = 'yourapppassword';     // Gmail App Password
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;

            $mail->setFrom('yourgmail@gmail.com', 'School System');
            $mail->addAddress($email);
            $mail->Subject = 'Password Reset Request';
            $mail->Body = "Hello,\n\nClick this link to reset your password:\n$resetLink\n\nThis link expires in 1 hour.";

            $mail->send();
            $msg = "<div class='alert alert-success text-center mt-3'>✅ Reset link sent to your email!</div>";
        } catch (Exception $e) {
            $msg = "<div class='alert alert-danger text-center mt-3'>❌ Failed to send email: {$mail->ErrorInfo}</div>";
        }
    } else {
        $msg = "<div class='alert alert-warning text-center mt-3'>⚠️ No account found with that email.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Forgot Password | School System</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<style>
body {
    background: linear-gradient(135deg, #667eea, #764ba2);
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    font-family: 'Poppins', sans-serif;
}
.card {
    width: 420px;
    border-radius: 20px;
    padding: 30px;
    background: #fff;
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    animation: fadeIn 0.6s ease-in-out;
}
@keyframes fadeIn {
    from {opacity: 0; transform: translateY(-15px);}
    to {opacity: 1; transform: translateY(0);}
}
h4 {
    color: #4b56d2;
    font-weight: 600;
    margin-bottom: 25px;
}
.form-control {
    border-radius: 12px;
    padding: 12px;
    border: 1px solid #ccc;
    transition: all 0.3s ease;
}
.form-control:focus {
    border-color: #667eea;
    box-shadow: 0 0 8px rgba(102,126,234,0.4);
}
.btn-primary {
    background: linear-gradient(90deg, #667eea, #764ba2);
    border: none;
    border-radius: 10px;
    padding: 10px;
    transition: all 0.3s;
}
.btn-primary:hover {
    transform: scale(1.05);
    background: linear-gradient(90deg, #5a67d8, #6b46c1);
}
.text-muted a {
    color: #667eea;
    text-decoration: none;
}
.text-muted a:hover {
    text-decoration: underline;
}
</style>
</head>
<body>

<div class="card">
    <h4 class="text-center"><i class="fa-solid fa-lock"></i> Forgot Password</h4>

    <?= $msg ?>

    <form method="POST" action="send_mail.php">
        <div class="mb-3">
            <label for="email" class="form-label">Enter your registered email</label>
            <input type="email" name="forgot_email" id="email" class="form-control" placeholder="example@gmail.com" required>
        </div>

        <button type="submit" class="btn btn-primary w-100">
            <i class="fa-solid fa-paper-plane"></i> Send Reset Link
        </button>

        <p class="text-center text-muted mt-3">
            <a href="index.php"><i class="fa-solid fa-arrow-left"></i> Back to Login</a>
        </p>
    </form>
</div>

</body>
</html>
