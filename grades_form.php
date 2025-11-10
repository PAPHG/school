<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$message = $error = "";

// Function to calculate letter grade
function getLetterGrade($total) {
    if ($total >= 70) return "A";
    if ($total >= 60) return "B";
    if ($total >= 50) return "C";
    if ($total >= 40) return "D";
    return "F";
}

// ✅ Get next auto IDs for student and subject
$student_res = $conn->query("SELECT IFNULL(MAX(id), 0) + 1 AS next_student_id FROM students");
$subject_res = $conn->query("SELECT IFNULL(MAX(id), 0) + 1 AS next_subject_id FROM subjects");

$next_student_id = $student_res->fetch_assoc()['next_student_id'];
$next_subject_id = $subject_res->fetch_assoc()['next_subject_id'];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = $next_student_id;
    $subject_id = $next_subject_id;
    $term = trim($_POST['term']);
    $year = trim($_POST['year']);
    $coursework = isset($_POST['coursework']) ? (float) $_POST['coursework'] : 0;
    $test = isset($_POST['test']) ? (float) $_POST['test'] : 0;
    $final_exam = isset($_POST['final_exam']) ? (float) $_POST['final_exam'] : 0;

    // Calculate total and grade
    $total = $coursework + $test + $final_exam;
    $grade = getLetterGrade($total);

    // Validation
    if ($term && $year &&
        $coursework >= 0 && $coursework <= 10 &&
        $test >= 0 && $test <= 20 &&
        $final_exam >= 0 && $final_exam <= 70) {

        $stmt = $conn->prepare("
            INSERT INTO grades 
            (student_id, subject_id, term, year, coursework, test, final_exam, total, score, grade)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->bind_param("iissddddds", $student_id, $subject_id, $term, $year, $coursework, $test, $final_exam, $total, $total, $grade);

        if ($stmt->execute()) {
            $message = "✅ Marks added successfully! Student ID: $student_id | Subject ID: $subject_id | Total: $total / 100 | Grade: $grade";
        } else {
            $error = "❌ Database error: " . $stmt->error;
        }
        $stmt->close();
    } else {
        $error = "⚠️ Please enter valid marks within the specified range!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Student Marks</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background: #eef2f3; font-family: "Poppins", sans-serif; }
.container { margin-top: 50px; max-width: 700px; }
.card { border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
.btn-primary { background-color: #3498db; border: none; }
.btn-primary:hover { background-color: #2980b9; }
</style>
<script>
function calculateTotal() {
    const coursework = parseFloat(document.getElementById('coursework').value) || 0;
    const test = parseFloat(document.getElementById('test').value) || 0;
    const finalExam = parseFloat(document.getElementById('final_exam').value) || 0;
    const total = coursework + test + finalExam;
    document.getElementById('total').value = total.toFixed(2);
}
</script>
</head>
<body>

<div class="container">
    <div class="card p-4">
        <h3 class="text-center text-primary mb-4">📘 Add New Student Marks</h3>

        <div class="text-center my-3">
            <a href="report_marks_form.php" class="btn btn-warning btn-lg">📊 View Marks</a>
        </div>

        <?php if($message): ?>
            <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>
        <?php if($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="post">
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Student ID (Auto)</label>
                    <input type="text" class="form-control bg-light" value="<?= $next_student_id ?>" readonly>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Subject ID (Auto)</label>
                    <input type="text" class="form-control bg-light" value="<?= $next_subject_id ?>" readonly>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Term</label>
                    <input type="text" name="term" class="form-control" required placeholder="e.g., First Term">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Year</label>
                    <input type="number" name="year" class="form-control" required value="<?= date('Y') ?>">
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label">Coursework (10)</label>
                    <input type="number" name="coursework" id="coursework" max="10" min="0" step="0.01" class="form-control" oninput="calculateTotal()" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Test (20)</label>
                    <input type="number" name="test" id="test" max="20" min="0" step="0.01" class="form-control" oninput="calculateTotal()" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Final Exam (70)</label>
                    <input type="number" name="final_exam" id="final_exam" max="70" min="0" step="0.01" class="form-control" oninput="calculateTotal()" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Total (100)</label>
                <input type="number" id="total" class="form-control" readonly>
            </div>

            <div class="text-center">
                <button class="btn btn-primary px-5">Add Marks</button>
            </div>
        </form>
    </div>
</div>

</body>
</html>
