<?php
session_start();
require_once 'db.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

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
    $student_id = trim($_POST['student_id']);
    $teacher_id = trim($_POST['teacher_id']);
    $class_id   = trim($_POST['class_id']);
    $date       = trim($_POST['date']);
    $status     = trim($_POST['status']);
    $remarks    = trim($_POST['remarks']);

    if (!$student_id || !$teacher_id || !$class_id || !$date || !$status) {
        $err = "Please fill in all required fields.";
    } else {
        $stmt = $conn->prepare("INSERT INTO attendance (student_id, teacher_id, class_id, date, status, remarks) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("iiisss", $student_id, $teacher_id, $class_id, $date, $status, $remarks);
        if ($stmt->execute()) {
            $success = "Attendance record added successfully!";
        } else {
            $err = "Error: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>

<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Add Attendance - School Management</title>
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
    <a class="navbar-brand" href="#">Muganza primary School</a>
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
                    <h3 class="card-title mb-4 text-center"> Attendance Record</h3>

                    <?php if ($err): ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($err) ?></div>
                    <?php endif; ?>
                    <?php if ($success): ?>
                        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
                    <?php endif; ?>

                    <form method="post">
                        <div class="mb-3">
                            <label class="form-label">Student ID</label>
                            <input type="number" name="student_id" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Teacher ID</label>
                            <input type="number" name="teacher_id" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Class ID</label>
                            <input type="number" name="class_id" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Date</label>
                            <input type="date" name="date" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select" required>
                                <option value="">Select Status</option>
                                <option value="present">Present</option>
                                <option value="absent">Absent</option>
                                <option value="late">Late</option>
                                <option value="excused">Excused</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Remarks</label>
                            <input type="text" name="remarks" class="form-control" maxlength="120">
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Add Attendance</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- FOOTER -->
<footer class="text-center">
    <div class="container">
        <p>&copy; <?= date('Y') ?>Muganza primary School. All Rights Reserved PAPHG UG TECH.</p>
        <p>Contact: <a href="mailto:epaphrasema@gmail.com">epaphrasema@gmail.com</a></p>
    </div>
</footer>

</body>
</html>
