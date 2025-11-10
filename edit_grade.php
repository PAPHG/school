<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$id = intval($_GET['id'] ?? 0);
$message = $error = "";

// Fetch grade details
$stmt = $conn->prepare("SELECT * FROM grades WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$grade = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$grade) {
    header("Location: report_marks_form.php");
    exit;
}

// Fetch students and subjects
$students = $conn->query("SELECT id, student_name FROM students ORDER BY student_name ASC");
$subjects = $conn->query("SELECT id, name FROM subjects ORDER BY name ASC");

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = intval($_POST['student_id']);
    $subject_id = intval($_POST['subject_id']);
    $grade_val = trim($_POST['grade']);

    if ($student_id && $subject_id && $grade_val !== "") {
        $stmt = $conn->prepare("UPDATE grades SET student_id=?, subject_id=?, grade=? WHERE id=?");
        $stmt->bind_param("iisi", $student_id, $subject_id, $grade_val, $id);
        if ($stmt->execute()) {
            $message = "✅ Grade updated successfully!";
        } else {
            $error = "❌ Failed to update grade: " . $stmt->error;
        }
        $stmt->close();
    } else {
        $error = "⚠️ All fields are required!";
    }
}

// Refresh grade details
$stmt = $conn->prepare("SELECT * FROM grades WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$grade = $stmt->get_result()->fetch_assoc();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Student Grade</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background: #f4f6f8; font-family: "Poppins", sans-serif; }
.container { margin-top: 50px; max-width: 600px; }
.card { border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
button { background-color: #27ae60; color: white; }
button:hover { background-color: #1e8449; }
</style>
</head>
<body>

<div class="container">
    <div class="card p-4">
        <h3 class="text-center mb-4 text-primary">✏ Edit Student Grade</h3>

        <?php if($message): ?>
            <div class="alert alert-success"><?= $message ?></div>
        <?php endif; ?>
        <?php if($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <form method="post">
            <div class="mb-3">
                <label class="form-label">Student</label>
                <select name="student_id" class="form-select" required>
                    <option value="">-- Select Student --</option>
                    <?php while($s = $students->fetch_assoc()): ?>
                        <option value="<?= $s['id'] ?>" <?= $grade['student_id']==$s['id']?'selected':'' ?>><?= htmlspecialchars($s['student_name']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Subject</label>
                <select name="subject_id" class="form-select" required>
                    <option value="">-- Select Subject --</option>
                    <?php while($sub = $subjects->fetch_assoc()): ?>
                        <option value="<?= $sub['id'] ?>" <?= $grade['subject_id']==$sub['id']?'selected':'' ?>><?= htmlspecialchars($sub['name']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Grade</label>
                <input type="text" name="grade" class="form-control" value="<?= htmlspecialchars($grade['grade']) ?>" required>
            </div>

            <div class="text-center">
                <button type="submit" class="btn px-5">Update Grade</button>
            </div>

            <div class="text-center mt-3">
                <a href="report_marks_form.php" class="btn btn-secondary">⬅ Back to Report Marks</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>
