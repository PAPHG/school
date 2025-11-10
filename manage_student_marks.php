<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

// Handle delete request
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM grades WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: manage_student_marks.php");
    exit;
}

// Handle update request
$message = $error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_id'])) {
    $id = intval($_POST['edit_id']);
    $coursework = floatval($_POST['coursework']);
    $test = floatval($_POST['test']);
    $final_exam = floatval($_POST['final_exam']);
    $total = $coursework + $test + $final_exam;

    if ($coursework <= 10 && $test <= 20 && $final_exam <= 70) {
        $stmt = $conn->prepare("UPDATE grades SET coursework=?, test=?, final_exam=?, total=? WHERE id=?");
        $stmt->bind_param("ddddi", $coursework, $test, $final_exam, $total, $id);
        if ($stmt->execute()) {
            $message = "✅ Marks updated successfully!";
        } else {
            $error = "❌ Database error: " . $stmt->error;
        }
        $stmt->close();
    } else {
        $error = "⚠️ Marks out of valid range!";
    }
}

// Fetch all grades
$sql = "SELECT g.id, s.student_name, s.admission_no, c.name AS class_name, sub.name AS subject_name,
        g.coursework, g.test, g.final_exam, g.total
        FROM grades g
        JOIN students s ON g.student_id = s.id
        JOIN subjects sub ON g.subject_id = sub.id
        JOIN classes c ON s.class_id = c.id
        ORDER BY s.student_name ASC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Student Marks</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background: #f4f6f8; font-family: "Poppins", sans-serif; }
.container { margin-top: 40px; }
.card { border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
.btn-edit { background-color: #27ae60; color: white; }
.btn-edit:hover { background-color: #1e8449; }
.btn-delete { background-color: #e74c3c; color: white; }
.btn-delete:hover { background-color: #c0392b; }
</style>
<script>
function calculateTotal(edit_id) {
    const coursework = parseFloat(document.getElementById('coursework_'+edit_id).value) || 0;
    const test = parseFloat(document.getElementById('test_'+edit_id).value) || 0;
    const finalExam = parseFloat(document.getElementById('final_exam_'+edit_id).value) || 0;
    document.getElementById('total_'+edit_id).value = (coursework + test + finalExam).toFixed(2);
}
</script>
</head>
<body>

<div class="container">
    <div class="card p-4">
        <h3 class="text-center text-primary mb-4">📊 Manage Student Marks</h3>

        <?php if($message): ?>
            <div class="alert alert-success"><?= $message ?></div>
        <?php endif; ?>
        <?php if($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <div class="table-responsive">
            <table class="table table-striped table-bordered align-middle">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Admission No</th>
                        <th>Class</th>
                        <th>Subject</th>
                        <th>Coursework (10)</th>
                        <th>Test (20)</th>
                        <th>Final Exam (70)</th>
                        <th>Total (100)</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <form method="post">
                                    <td><?= htmlspecialchars($row['student_name']) ?></td>
                                    <td><?= htmlspecialchars($row['admission_no']) ?></td>
                                    <td><?= htmlspecialchars($row['class_name']) ?></td>
                                    <td><?= htmlspecialchars($row['subject_name']) ?></td>
                                    <td>
                                        <input type="number" name="coursework" id="coursework_<?= $row['id'] ?>" value="<?= $row['coursework'] ?>" max="10" min="0" step="0.01" class="form-control" oninput="calculateTotal(<?= $row['id'] ?>)">
                                    </td>
                                    <td>
                                        <input type="number" name="test" id="test_<?= $row['id'] ?>" value="<?= $row['test'] ?>" max="20" min="0" step="0.01" class="form-control" oninput="calculateTotal(<?= $row['id'] ?>)">
                                    </td>
                                    <td>
                                        <input type="number" name="final_exam" id="final_exam_<?= $row['id'] ?>" value="<?= $row['final_exam'] ?>" max="70" min="0" step="0.01" class="form-control" oninput="calculateTotal(<?= $row['id'] ?>)">
                                    </td>
                                    <td>
                                        <input type="number" id="total_<?= $row['id'] ?>" value="<?= $row['total'] ?>" readonly class="form-control">
                                    </td>
                                    <td>
                                        <input type="hidden" name="edit_id" value="<?= $row['id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-edit mb-1">Edit</button>
                                        <a href="manage_student_marks.php?delete=<?= $row['id'] ?>" class="btn btn-sm btn-delete" onclick="return confirm('Are you sure you want to delete this record?')">Delete</a>
                                    </td>
                                </form>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="9" class="text-center">No marks recorded yet.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="text-center mt-3">
            <a href="add_student_marks.php" class="btn btn-primary">➕ Add New Student Marks</a>
        </div>
    </div>
</div>

</body>
</html>
