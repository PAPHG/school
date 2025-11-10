<?php
session_start();
require_once 'db.php';

// Restrict access
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

// Get optional filters
$term = $_GET['term'] ?? '';
$year = $_GET['year'] ?? '';

$query = "SELECT * FROM grades WHERE 1";
$params = [];
$types = '';

if ($term !== '') {
    $query .= " AND term = ?";
    $types .= "s";
    $params[] = $term;
}
if ($year !== '') {
    $query .= " AND year = ?";
    $types .= "s";
    $params[] = $year;
}

$query .= " ORDER BY student_name ASC, year DESC";

$stmt = $conn->prepare($query);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$results = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Printable Student Marks Report</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { font-family: "Poppins", sans-serif; background: #f8f9fa; }
.container { background: #fff; padding: 40px; margin-top: 20px; border-radius: 10px; }
.table { border: 1px solid #ccc; }
.table thead { background-color: #2ecc71; color: white; }
.header { text-align: center; margin-bottom: 40px; }
.header h2 { color: #2ecc71; }
.header small { color: #555; }
.btn-print { background-color: #2ecc71; border: none; }
.btn-print:hover { background-color: #27ae60; }
@media print {
    .no-print { display: none; }
    body { background: white; }
}
</style>
</head>
<body>
<div class="container">
    <div class="header">
        <h2>📘 SCHOOL MARKS REPORT</h2>
        <small><b>Term:</b> <?= htmlspecialchars($term ?: 'All') ?> |
               <b>Year:</b> <?= htmlspecialchars($year ?: 'All') ?></small>
        <hr>
    </div>

    <div class="no-print mb-4 d-flex justify-content-between">
        <div>
            <a href="report_marks.php" class="btn btn-secondary">⬅️ Back</a>
        </div>
        <div>
            <button class="btn btn-print" onclick="window.print()">🖨️ Print Report</button>
        </div>
    </div>

    <table class="table table-bordered table-striped text-center align-middle">
        <thead>
            <tr>
                <th>#</th>
                <th>Student</th>
                <th>Class</th>
                <th>Subject</th>
                <th>Coursework</th>
                <th>Test</th>
                <th>Final Exam</th>
                <th>Total</th>
                <th>Grade</th>
                <th>Term</th>
                <th>Year</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($results->num_rows > 0): 
                $count = 1;
                while ($row = $results->fetch_assoc()): ?>
                <tr>
                    <td><?= $count++ ?></td>
                    <td><?= htmlspecialchars($row['student_name']) ?></td>
                    <td><?= htmlspecialchars($row['class_name']) ?></td>
                    <td><?= htmlspecialchars($row['subject_name']) ?></td>
                    <td><?= htmlspecialchars($row['coursework']) ?></td>
                    <td><?= htmlspecialchars($row['test']) ?></td>
                    <td><?= htmlspecialchars($row['final_exam']) ?></td>
                    <td><b><?= htmlspecialchars($row['total']) ?></b></td>
                    <td><b><?= htmlspecialchars($row['grade']) ?></b></td>
                    <td><?= htmlspecialchars($row['term']) ?></td>
                    <td><?= htmlspecialchars($row['year']) ?></td>
                </tr>
            <?php endwhile; else: ?>
                <tr><td colspan="11" class="text-center text-muted">No records found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="text-end mt-4">
        <p><b>Generated on:</b> <?= date("d M Y, h:i A") ?></p>
    </div>
</div>
</body>
</html>
