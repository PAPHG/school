<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) header('Location: index.php');

$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT * FROM users WHERE id=? LIMIT 1");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

$err = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sender_id = trim($_POST['sender_id']);
    $receiver_id = trim($_POST['receiver_id']);
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);

    if (!$sender_id || !$receiver_id || !$subject || !$message) {
        $err = "Please fill all fields.";
    } else {
        $stmt = $conn->prepare("INSERT INTO messages (sender_id, receiver_id, subject, message) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiss", $sender_id, $receiver_id, $subject, $message);
        if ($stmt->execute()) $success = "Message sent successfully!";
        else $err = "Error: " . $stmt->error;
        $stmt->close();
    }
}
?>

<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Send Message - School Management</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background-color: #f4f6f9; }
.navbar-brand { font-weight: bold; }
.card-hover:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.15); transition: all 0.3s; }
footer { background-color: #343a40; color: white; padding: 20px 0; margin-top: 50px; }
footer a { color: #ffc107; text-decoration: none; }
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand" href="#">School Management</a>
    <ul class="navbar-nav ms-auto">
        <li class="nav-item"><span class="nav-link">Hello, <?= htmlspecialchars($user['username']) ?></span></li>
        <li class="nav-item"><a class="nav-link btn btn-warning text-dark ms-2" href="index.php">Logout</a></li>
    </ul>
  </div>
</nav>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm card-hover">
                <div class="card-body">
                    <h3 class="card-title mb-4 text-center">Send Message</h3>

                    <?php if ($err): ?><div class="alert alert-danger"><?= htmlspecialchars($err) ?></div><?php endif; ?>
                    <?php if ($success): ?><div class="alert alert-success"><?= htmlspecialchars($success) ?></div><?php endif; ?>

                    <form method="post">
                        <div class="mb-3">
                            <label class="form-label">Sender ID</label>
                            <input type="number" name="sender_id" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Receiver ID</label>
                            <input type="number" name="receiver_id" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Subject</label>
                            <input type="text" name="subject" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Message</label>
                            <textarea name="message" class="form-control" rows="4" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<footer class="text-center">
    <div class="container">
        <p>&copy; <?= date('Y') ?> School Management. All Rights Reserved.</p>
        <p>Contact: <a href="mailto:support@school.com">support@school.com</a></p>
    </div>
</footer>

</body>
</html>
