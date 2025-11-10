<?php
session_start();
require_once 'db.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) header('Location: index.php');

// Fetch logged-in user info
$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT * FROM users WHERE id=? LIMIT 1");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

$err = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $role = trim($_POST['role']); // e.g., teacher, staff

    if (!$first_name || !$last_name || !$email || !$phone || !$role) {
        $err = "Please fill in all fields.";
    } else {
        $stmt = $conn->prepare("INSERT INTO teachers (first_name, last_name, email, phone, role) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $first_name, $last_name, $email, $phone, $role);
        if ($stmt->execute()) $success = "Teacher added successfully!";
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
<title>Add Teacher - School Management</title>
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

<!-- HEADER -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand" href="#">School Management</a>
    <ul class="navbar-nav ms-auto">
        <li class="nav-item"><span class="nav-link">Hello, <?= htmlspecialchars($user['username']) ?></span></li>
        <li class="nav-item"><a class="nav-link btn btn-warning text-dark ms-2" href="index.php">Logout</a></li>
    </ul>
  </div>
</nav>

<!-- FORM -->
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm card-hover">
                <div class="card-body">
                    <h3 class="card-title mb-4 text-center">Add Teacher</h3>
 <a href="view_teachers.php" class="btn btn-success w-50">View Teachers</a>
                    <?php if ($err): ?><div class="alert alert-danger"><?= htmlspecialchars($err) ?></div><?php endif; ?>
                    <?php if ($success): ?><div class="alert alert-success"><?= htmlspecialchars($success) ?></div><?php endif; ?>

                    <form method="post">
                        <div class="mb-3">
                            <label class="form-label">First Name</label>
                            <input type="text" name="first_name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Last Name</label>
                            <input type="text" name="last_name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Phone</label>
                            <input type="text" name="phone" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Role</label>
                            <select name="role" class="form-select" required>
                                <option value="">Select Role</option>
                                <option value="teacher">Teacher</option>
                                <option value="staff">Staff</option>
                            </select>
                        </div>

                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-primary w-50 me-2">Add Teacher</button>
                           
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- FOOTER -->
<footer class="text-center">
    <div class="container">
        <p>&copy; <?= date('Y') ?> School Management. All Rights Reserved.</p>
        <p>Contact: <a href="mailto:support@school.com">support@school.com</a></p>
    </div>
</footer>

</body>
</html>
