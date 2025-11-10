<?php
session_start();
require_once 'db.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$username = $_SESSION['username'] ?? 'User';
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Dashboard - School Management</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<style>
body {
  background: linear-gradient(135deg, #e0f7fa, #e3f2fd);
  min-height: 100vh;
}
.card {
  border: none;
  border-radius: 1rem;
  transition: all 0.3s ease-in-out;
  box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}
.card:hover {
  transform: translateY(-6px);
  box-shadow: 0 6px 20px rgba(0,0,0,0.15);
}
footer {
  background-color: #0d6efd;
  color: white;
  padding: 15px 0;
  margin-top: 40px;
}
.modal-lg {
  max-width: 90%;
}
iframe {
  width: 100%;
  height: 80vh;
  border: none;
}
</style>
</head>
<body>

<!-- HEADER -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand fw-bold" href="#">MUGANZA PRIMARY SCHOOL</a>
    <div class="d-flex">
      <span class="navbar-text text-light me-3">👋 <?= htmlspecialchars($username) ?></span>
      <a href="logout.php" class="btn btn-warning btn-sm text-dark">Logout</a>
    </div>
  </div>
</nav>

<!-- DASHBOARD -->
<div class="container py-5">

  <div class="row g-4">

    <!-- Each card below opens a form inside a modal -->
    <?php
   $sections = [ 
    ['students_form.php', 'bi-people-fill', 'Students', 'Add and manage student records', 'text-primary'],
    ['classes_form.php', 'bi-building', 'Classes', 'Create and organize class info', 'text-success'],
    ['teachers_form.php', 'bi-person-workspace', 'stuff', 'Manage stuff profiles', 'text-danger'],
    ['subjects_form.php', 'bi-journal-bookmark', 'Subjects', 'Add or edit subject details', 'text-warning'],
    ['grades_form.php', 'bi-clipboard-data', 'Grades', 'Record student performance', 'text-info'],
    ['attendance_form.php', 'bi-calendar-check', 'Attendance', 'Track daily attendance', 'text-secondary'],
    ['enrollments_form.php', 'bi-file-earmark-person', 'Enrollments', 'Manage student enrollments', 'text-dark'],
    ['timetable_form.php', 'bi-clock-history', 'Timetable', 'Set up and edit class schedules', 'text-primary'],
    ['messages_form.php', 'bi-envelope-fill', 'Messages', 'Communicate with students or staff', 'text-success'],
    ['users_form.php', 'bi-person-badge', 'Users', 'Add system users and admins', 'text-danger'],

    // ✅ Added section for Student Report Marks
    ['report_marks_form.php', 'bi-bar-chart-line-fill', 'Report Marks', 'View and manage student marks', 'text-warning'],

    // ✅ Optional: Add new page to Add Marks if separate
    ['add_student_marks.php', 'bi-pencil-square', 'Add Marks', 'Enter student marks for coursework, tests, and exams', 'text-info']
];


    foreach ($sections as $i => $s): ?>
      <div class="col-md-3">
        <div class="card text-center p-4 open-modal" data-bs-toggle="modal" data-bs-target="#formModal" data-src="<?= $s[0] ?>">
          <i class="bi <?= $s[1] ?> display-4 <?= $s[4] ?>"></i>
          <h5 class="mt-3"><?= $s[2] ?></h5>
          <p class="text-muted small"><?= $s[3] ?></p>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<!-- MODAL PREVIEW -->
<div class="modal fade" id="formModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">Form Preview</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-0">
        <iframe id="formFrame" src=""></iframe>
      </div>
    </div>
  </div>
</div>

<!-- FOOTER -->
<footer class="text-center">
  <div class="container">
    <p>&copy; <?= date('Y') ?>Muganza primary School Management System | Designed by <b>PAPHG UG TECH</b></p>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.querySelectorAll('.open-modal').forEach(card => {
  card.addEventListener('click', function() {
    document.getElementById('formFrame').src = this.getAttribute('data-src');
  });
});
</script>

</body>
</html>
