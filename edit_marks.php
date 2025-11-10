<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

// Fetch the grade record
if (!isset($_GET['id'])) {
    header("Location: report_marks.php");
    exit;
}

$id = intval($_GET['id']);
$message = $error = "";

// Get record
$stmt = $conn->prepare("SELECT * FROM grades WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$grade = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$grade) {
    die("❌ Record not found!");
}

// Function to calculate letter grade
function getLetterGrade($total) {
    if ($total >= 70) return "A";
    if ($total >= 60) return "B";
    if ($total >= 50) return "C";
    if ($total >= 40) return "D";
    return "F";
}

// Update logic
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $coursework = (float) $_POST['coursework'];
    $test = (float) $_POST['test'];
    $final_exam = (float) $_POST['final_exam'];
    $term = trim($_POST['term']);
    $year = trim($_POST['year']);

    $total = $coursework + $test + $final_exam;
    $grade_letter = getLetterGrade($total);

    if ($coursework >= 0 && $coursework <= 10 && $test >= 0 && $test <= 20 && $final_exam >= 0 && $final_exam <= 70) {
        $update = $conn->prepare("
            UPDATE grades 
            SET coursework=?, test=?, final_exam=?, total=?, score=?, grade=?, term=?, year=?
            WHERE id=?
        ");
        $update->bind_param("dddddsssi", 
            $coursework, $test, $final_exam, $total, $total, $grade_letter, $term, $year, $id
        );

        if ($update->execute()) {
            $message = "✅ Marks updated successfully! Grade: $grade_letter (Total: $total)";
        } else {
            $error = "❌ Update failed: " . $update->error;
        }
        $update->close();
    } else {
        $error = "⚠️ Invalid marks! Ensure Coursework ≤ 10, Test ≤ 20, Final Exam ≤ 70.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Student Marks</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background: linear-gradient(120deg, #2ecc71, #1abc9c); font-family: "Poppins", sans-serif; }
.card { border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.15); background: #fff; }
.btn-primary { background-color: #2ecc71; border: none; }
.btn-primary:hover { background-color: #27ae60; }
</style>
<script>
function calculateTotal() {
    const cw = parseFloat(document.getElementById('coursework').value) || 0;
    const test = parseFloat(document.getElementById('test').value) || 0;
    const fe = parseFloat(document.getElementById('final_exam').value) || 0;
    document.getElementById('total').value = (cw + test + fe).toFixed(2);
}
</script>
</head>
<body>
<div class="container mt-5">
    <div class="card p-4">
        <h3 class="text-center text-success mb-4">✏️ Edit Student Marks</h3>

        <div class="text-center mb-3">
            <a href="report_marks_form.php" class="btn btn-secondary">⬅️ Back to Report</a>
        </div>

        <?php if ($message): ?><div class="alert alert-success"><?= $message ?></div><?php endif; ?>
        <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

        <form method="post">
            <div class="row mb-3">
                <div class="col-md-6">
                    <label>Term</label>
                    <input type="text" name="term" class="form-control" required value="<?= htmlspecialchars($grade['term']) ?>">
                </div>
                <div class="col-md-6">
                    <label>Year</label>
                    <input type="number" name="year" class="form-control" required value="<?= htmlspecialchars($grade['year']) ?>">
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4">
                    <label>Coursework (10)</label>
                    <input type="number" id="coursework" name="coursework" max="10" min="0" step="0.01" class="form-control" value="<?= $grade['coursework'] ?>" oninput="calculateTotal()" required>
                </div>
                <div class="col-md-4">
                    <label>Test (20)</label>
                    <input type="number" id="test" name="test" max="20" min="0" step="0.01" class="form-control" value="<?= $grade['test'] ?>" oninput="calculateTotal()" required>
                </div>
                <div class="col-md-4">
                    <label>Final Exam (70)</label>
                    <input type="number" id="final_exam" name="final_exam" max="70" min="0" step="0.01" class="form-control" value="<?= $grade['final_exam'] ?>" oninput="calculateTotal()" required>
                </div>
            </div>

            <div class="mb-3">
                <label>Total (100)</label>
                <input type="number" id="total" class="form-control" readonly value="<?= $grade['total'] ?>">
            </div>

            <div class="text-center">
                <button type="submit" class="btn btn-primary px-5">Update Marks</button>
            </div>
        </form>
    </div>
</div>
</body>
</html>
