<?php
session_start();
require_once 'db.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) header('Location: index.php');

// Get subject ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: subjects_form.php");
    exit;
}

$subject_id = (int) $_GET['id'];
$err = '';
$success = '';

// Fetch subject details
$stmt = $conn->prepare("SELECT * FROM subjects WHERE id = ? LIMIT 1");
$stmt->bind_param("i", $subject_id);
$stmt->execute();
$subject = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$subject) {
    die("<div style='text-align:center; margin-top:50px; font-family:Poppins; color:red;'>❌ Subject not found. <br><a href='subjects_form.php'>Go Back</a></div>");
}

// Handle update form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $code = trim($_POST['code']);

    if (!$name || !$code) {
        $err = "⚠️ Please fill in all fields.";
    } else {
        $stmt = $conn->prepare("UPDATE subjects SET name = ?, code = ? WHERE id = ?");
        $stmt->bind_param("ssi", $name, $code, $subject_id);
        if ($stmt->execute()) {
            $success = "✅ Subject updated successfully!";
            // Refresh subject data
            $subject['name'] = $name;
            $subject['code'] = $code;
        } else {
            $err = "❌ Update failed: " . $stmt->error;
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
<title>Edit Subject - School Management</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background-color: #f4f6f9; font-family: "Poppins", sans-serif; }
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
        <li class="nav-item"><a class="nav-link btn btn-light text-primary px-3" href="subjects_form.php">← Back</a></li>
    </ul>
  </div>
</nav>

<!-- MAIN CONTENT -->
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm card-hover">
                <div class="card-body">
                    <h3 class="card-title mb-4 text-center text-primary">✏️ Edit Subject</h3>

                    <?php if ($err): ?><div class="alert alert-danger"><?= htmlspecialchars($err) ?></div><?php endif; ?>
                    <?php if ($success): ?><div class="alert alert-success"><?= htmlspecialchars($success) ?></div><?php endif; ?>

                    <form method="post">
                        <div class="mb-3">
                            <label class="form-label">Subject Name</label>
                            <input type="text" name="name" value="<?= htmlspecialchars($subject['name']) ?>" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Subject Code</label>
                            <input type="text" name="code" value="<?= htmlspecialchars($subject['code']) ?>" class="form-control" required>
                        </div>

                        <button type="submit" class="btn btn-success w-100">Update Subject</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- FOOTER -->
<footer class="text-center">
    <div class="container">
        <p>&copy; <?= date('Y') ?>Muganza primary School Management System. All Rights Reserved To PAPHG UG TECH.</p>
        <p>Contact: <a href="mailto:epaphrasema@gmail.com">epaphrasema@gmail.com</a></p>
    </div>
</footer>

</body>
</html>
