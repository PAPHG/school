<?php
require_once __DIR__ . '/../includes/auth.php';
require_login();
// Only admin and staff can access this
if ($_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'staff') {
die('Access denied');
}


// fetch students
$stmt = $conn->prepare("SELECT s.id, u.username, u.email, s.admission_no, s.dob, s.gender FROM students s JOIN users u ON s.user_id = u.id ORDER BY s