<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

// ✅ Fixed query — use s.student_name instead of first_name & last_name
$query = "
SELECT g.id, g.student_id, s.student_name AS student_name, 
       sub.code AS subject_code, sub.name AS subject_name, 
       g.term, g.year, g.coursework, g.test, g.final_exam, g.total, g.grade
FROM grades g
JOIN students s ON g.student_id = s.id
JOIN subjects sub ON g.subject_id = sub.id
ORDER BY g.year DESC, g.term DESC, g.student_id
";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Marks Report</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background: linear-gradient(120deg, #f8f9fa, #e9ecef); font-family: "Poppins", sans-serif; }
.card { border-radius: 15px; box-shadow: 0 6px 25px rgba(0,0,0,0.1); }
.table th { background: linear-gradient(90deg, #3498db, #8e44ad); color: #fff; }
.table td, .table th { vertical-align: middle !important; }
.grade-badge { font-size: 0.9rem; padding: 0.4em 0.6em; border-radius: 5px; }
.grade-A { background-color: #28a745; color: #fff; }
.grade-B { background-color: #17a2b8; color: #fff; }
.grade-C { background-color: #ffc107; color: #212529; }
.grade-D { background-color: #fd7e14; color: #fff; }
.grade-F { background-color: #dc3545; color: #fff; }
.btn-edit { background-color: #007bff; color: #fff; }
.btn-edit:hover { background-color: #0056b3; }
.btn-delete { background-color: #dc3545; color: #fff; }
.btn-delete:hover { background-color: #a71d2a; }
</style>
</head>
<body>
<div class="container my-5">
    <div class="card p-4">
        <h3 class="text-center text-primary mb-4">📊 Student Marks Report</h3>
        <div class="mb-4 text-center">
            <a href="add_student_marks.php" class="btn btn-success me-2">➕ Add New Marks</a>
            <a href="dashboard.php" class="btn btn-secondary">🏠 Dashboard</a>
        </div>

        <div class="table-responsive">
            <table class="table table-striped table-bordered align-middle text-center">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Student ID</th>
                        <th>Student Name</th>
                        <th>Subject Code</th>
                        <th>Subject Name</th>
                        <th>Term</th>
                        <th>Year</th>
                        <th>Coursework (10)</th>
                        <th>Test (20)</th>
                        <th>Final Exam (70)</th>
                        <th>Total (100)</th>
                        <th>Grade</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result && $result->num_rows > 0): $i=1; ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $i++ ?></td>
                            <td><?= htmlspecialchars($row['student_id']) ?></td>
                            <!-- ✅ Use student_name instead of first/last -->
                            <td><?= htmlspecialchars($row['student_name']) ?></td>
                            <td><?= htmlspecialchars($row['subject_code']) ?></td>
                            <td><?= htmlspecialchars($row['subject_name']) ?></td>
                            <td><?= htmlspecialchars($row['term']) ?></td>
                            <td><?= htmlspecialchars($row['year']) ?></td>
                            <td><?= $row['coursework'] ?></td>
                            <td><?= $row['test'] ?></td>
                            <td><?= $row['final_exam'] ?></td>
                            <td><strong><?= $row['total'] ?></strong></td>
                            <td>
                                <span class="grade-badge grade-<?= $row['grade'] ?>">
                                    <?= $row['grade'] ?>
                                </span>
                            </td>
                            <td>
                                <a href="edit_marks.php?id=<?= $row['id'] ?>" class="btn btn-edit btn-sm mb-1">Edit</a>
                                <a href="delete_marks.php?id=<?= $row['id'] ?>" class="btn btn-delete btn-sm mb-1" onclick="return confirm('Are you sure you want to delete this record?')">Delete</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="13" class="text-center">No marks recorded yet.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
