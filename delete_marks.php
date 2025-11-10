<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: report_marks_form.php");
    exit;
}

$id = intval($_GET['id']);

// Delete record
$stmt = $conn->prepare("DELETE FROM grades WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: report_marks_form.php?msg=deleted");
    exit;
} else {
    echo "<script>alert('❌ Failed to delete record.'); window.location='report_marks.php';</script>";
}
$stmt->close();
?>
