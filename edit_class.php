<?php
session_start();
require_once 'db.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

// Check if ID is provided
if (!isset($_GET['id'])) {
    header('Location: view_classes.php');
    exit;
}

$id = intval($_GET['id']);
$err = '';
$success = '';

// Fetch the existing class
$stmt = $conn->prepare("SELECT * FROM classes WHERE id=? LIMIT 1");
$stmt->bind_param("i", $id);
$stmt->execute();
$class = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$class) {
    die("Class not found!");
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $year = trim($_POST['year']);
    $section = trim($_POST['section']);

    if (!$name || !$year || !$section) {
        $err = "Please fill in all fields.";
    } else {
        $stmt = $conn->prepare("UPDATE classes SET name=?, year=?, section=? WHERE id=?");
        $stmt->bind_param("sssi", $name, $year, $section, $id);
        if ($stmt->execute()) {
            $success = "Class updated successfully!";
        } else {
            $err = "Error updating class: " . $stmt->error;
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
<title>Edit Class -Muganza primary School</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h3 class="text-center mb-4">Edit Class</h3>

                    <?php if ($err): ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($err) ?></div>
                    <?php endif; ?>
                    <?php if ($success): ?>
                        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
                    <?php endif; ?>

                    <form method="post">
                        <div class="mb-3">
                            <label class="form-label">Class Name</label>
                            <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($class['name']) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Year</label>
                            <input type="text" name="year" class="form-control" value="<?= htmlspecialchars($class['year']) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Section</label>
                            <input type="text" name="section" class="form-control" value="<?= htmlspecialchars($class['section']) ?>" required>
                        </div>

                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-primary w-50 me-2">Update</button>
                            <a href="view_classes.php" class="btn btn-secondary w-50">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
