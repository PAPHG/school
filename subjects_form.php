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

// Handle Add Subject
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $code = trim($_POST['code']);

    if (!$name || !$code) {
        $err = "⚠️ Please fill in all fields.";
    } else {
        $stmt = $conn->prepare("INSERT INTO subjects (name, code) VALUES (?, ?)");
        $stmt->bind_param("ss", $name, $code);
        if ($stmt->execute()) {
            $success = "✅ Subject added successfully!";
        } else {
            $err = "❌ Error: " . $stmt->error;
        }
        $stmt->close();
    }
}

// Handle Delete Subject
if (isset($_GET['delete'])) {
    $delete_id = (int) $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM subjects WHERE id = ?");
    $stmt->bind_param("i", $delete_id);
    if ($stmt->execute()) {
        $success = "🗑️ Subject deleted successfully!";
    } else {
        $err = "❌ Delete failed: " . $stmt->error;
    }
    $stmt->close();
}

// Fetch all subjects
$result = $conn->query("SELECT * FROM subjects ORDER BY id DESC");
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Manage Subjects - School Management</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background-color: #f4f6f9; font-family: "Poppins", sans-serif; }
.navbar-brand { font-weight: bold; }
.card-hover:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.15); transition: all 0.3s; }
footer { background-color: #343a40; color: white; padding: 20px 0; margin-top: 50px; }
footer a { color: #ffc107; text-decoration: none; }
.table-hover tbody tr:hover { background-color: #f1f1f1; }
.btn-edit { background-color: #3498db; color: #fff; border: none; }
.btn-edit:hover { background-color: #2980b9; }
.btn-delete { background-color: #e74c3c; color: #fff; border: none; }
.btn-delete:hover { background-color: #c0392b; }
</style>
</head>
<body>

<!-- HEADER -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand" href="#">School Management</a>
    <ul class="navbar-nav ms-auto">
        <li class="nav-item"><span class="nav-link">👋 Hello, <?= htmlspecialchars($user['username']) ?></span></li>
        <li class="nav-item"><a class="nav-link btn btn-warning text-dark ms-2 px-3" href="logout.php">Logout</a></li>
    </ul>
  </div>
</nav>

<!-- MAIN CONTENT -->
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm card-hover mb-4">
                <div class="card-body">
                    <h3 class="card-title mb-4 text-center text-primary">➕ Add New Subject</h3>

                    <?php if ($err): ?><div class="alert alert-danger"><?= htmlspecialchars($err) ?></div><?php endif; ?>
                    <?php if ($success): ?><div class="alert alert-success"><?= htmlspecialchars($success) ?></div><?php endif; ?>

                    <form method="post">
                        <div class="mb-3">
                            <label class="form-label">Subject Name</label>
                            <input type="text" name="name" class="form-control" required placeholder="e.g. Mathematics">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Subject Code</label>
                            <input type="text" name="code" class="form-control" required placeholder="e.g. MATH101">
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Add Subject</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- SUBJECT LIST -->
    <div class="card shadow-sm card-hover">
        <div class="card-body">
            <h4 class="card-title mb-3 text-center text-success">📋 Subjects List</h4>

            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover align-middle text-center">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Subject Name</th>
                            <th>Code</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if ($result->num_rows > 0): $i=1; ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td><?= htmlspecialchars($row['name']) ?></td>
                                <td><?= htmlspecialchars($row['code']) ?></td>
                                <td>
                                    <a href="edit_subject.php?id=<?= $row['id'] ?>" class="btn btn-edit btn-sm">Edit</a>
                                    <a href="?delete=<?= $row['id'] ?>" class="btn btn-delete btn-sm" onclick="return confirm('Are you sure you want to delete this subject?')">Delete</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="4">No subjects found.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- FOOTER -->
<footer class="text-center">
    <div class="container">
        <p>&copy; <?= date('Y') ?> School Management System. All Rights Reserved.</p>
        <p>Contact: <a href="mailto:support@school.com">support@school.com</a></p>
    </div>
</footer>

</body>
</html>
