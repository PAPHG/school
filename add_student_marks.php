<?php 
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$message = $error = "";

// Function to get letter grade
function getLetterGrade($total) {
    if ($total >= 70) return "A";
    if ($total >= 60) return "B";
    if ($total >= 50) return "C";
    if ($total >= 40) return "D";
    return "F";
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = trim($_POST['student_id']);
    $subject_code = trim($_POST['subject_code']);
    $term = trim($_POST['term']);
    $year = trim($_POST['year']);
    $coursework = (float) $_POST['coursework'];
    $test = (float) $_POST['test'];
    $final_exam = (float) $_POST['final_exam'];

    // Find subject_id using subject code
    $stmt = $conn->prepare("SELECT id FROM subjects WHERE code = ?");
    $stmt->bind_param("s", $subject_code);
    $stmt->execute();
    $subject = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$subject) {
        $error = "❌ Subject code '$subject_code' not found.";
    } else {
        $subject_id = $subject['id'];
        $total = $coursework + $test + $final_exam;
        $grade = getLetterGrade($total);

        if ($term && $year &&
            $coursework >= 0 && $coursework <= 10 &&
            $test >= 0 && $test <= 20 &&
            $final_exam >= 0 && $final_exam <= 70) {

            $stmt = $conn->prepare("INSERT INTO grades 
                (student_id, subject_id, term, year, coursework, test, final_exam, total, score, grade)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("iissddddds", 
                $student_id, $subject_id, $term, $year, 
                $coursework, $test, $final_exam, $total, $total, $grade
            );

            if ($stmt->execute()) {
                $message = "✅ Marks added successfully! Grade: $grade (Total: $total)";
            } else {
                $error = "❌ Database Error: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $error = "⚠️ Please enter valid marks within range.";
        }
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
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<style>
body { background: linear-gradient(120deg, #3498db, #8e44ad); font-family: "Poppins", sans-serif; color: #333; }
.card { border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.15); background: #fff; }
.btn-primary { background-color: #3498db; border: none; }
.btn-primary:hover { background-color: #2980b9; }
</style>

<script>
// Auto-calculate total
function calculateTotal() {
    const cw = parseFloat(document.getElementById('coursework').value) || 0;
    const test = parseFloat(document.getElementById('test').value) || 0;
    const fe = parseFloat(document.getElementById('final_exam').value) || 0;
    document.getElementById('total').value = (cw + test + fe).toFixed(2);
}

// Auto-fetch student name
function fetchStudentName() {
    let id = $('#student_id').val();
    if (id !== '') {
        $.ajax({
            url: 'get_student_name.php',
            method: 'POST',
            data: { student_id: id },
            success: function(response) {
                $('#student_name').val(response);
            },
            error: function() {
                $('#student_name').val('Error fetching name');
            }
        });
    } else {
        $('#student_name').val('');
    }
}
// Auto-fetch subject name
function fetchSubjectName() {
    let code = $('#subject_code').val();
    if (code !== '') {
        $.ajax({
            url: 'get_subject_name.php',
            method: 'POST',
            data: { subject_code: code },
            success: function(response) {
                $('#subject_name').val(response);
            },
            error: function() {
                $('#subject_name').val('Error fetching name');
            }
        });
    } else {
        $('#subject_name').val('');
    }
}

</script>
</head>
<body>
<div class="container mt-5">
    <div class="card p-4">
        <h3 class="text-center text-primary mb-4">📘 Add Student Marks</h3>
        <a href="dashboard.php" class="btn btn-success w-50">Back</a>
        <div class="text-center mb-3">
            <a href="report_marks_form.php" class="btn btn-warning btn-lg">📊 View Marks Report</a>
        </div>

        <?php if ($message): ?><div class="alert alert-success"><?= $message ?></div><?php endif; ?>
        <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

        <form method="post">
            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label">Student ID</label>
                    <input type="number" id="student_id" name="student_id" class="form-control" required placeholder="Enter Student ID" onkeyup="fetchStudentName()">
                </div>
                <div class="col-md-8">
                    <label class="form-label">Student Name</label>
                    <input type="text" id="student_name" class="form-control" placeholder="Auto-filled student name" readonly>
                </div>
            </div>

          <!-- Inside your form, modify the subject section -->
<div class="row mb-3">
    <div class="col-md-6">
        <label class="form-label">Subject Code</label>
        <input type="text" id="subject_code" name="subject_code" class="form-control" required placeholder="e.g., ENG101" onkeyup="fetchSubjectName()">
    </div>
    <div class="col-md-6">
        <label class="form-label">Subject Name</label>
        <input type="text" id="subject_name" class="form-control" placeholder="Auto-filled subject name" readonly>
    </div>
</div>

                <div class="col-md-3">
                    <label class="form-label">Term</label>
                    <input type="text" name="term" class="form-control" required placeholder="Term 1">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Year</label>
                    <input type="number" name="year" class="form-control" required value="<?= date('Y') ?>">
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4">
                    <label>Coursework (10)</label>
                    <input type="number" id="coursework" name="coursework" max="10" min="0" step="0.01" class="form-control" oninput="calculateTotal()" required>
                </div>
                <div class="col-md-4">
                    <label>Test (20)</label>
                    <input type="number" id="test" name="test" max="20" min="0" step="0.01" class="form-control" oninput="calculateTotal()" required>
                </div>
                <div class="col-md-4">
                    <label>Final Exam (70)</label>
                    <input type="number" id="final_exam" name="final_exam" max="70" min="0" step="0.01" class="form-control" oninput="calculateTotal()" required>
                </div>
            </div>

            <div class="mb-3">
                <label>Total (100)</label>
                <input type="number" id="total" class="form-control" readonly>
            </div>

            <div class="text-center">
                <button type="submit" class="btn btn-primary px-5">Save Marks</button>
            </div>
        </form>
    </div>
</div>

</body>
</html>
