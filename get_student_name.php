<?php
require_once 'db.php';

// Check if student_id was sent via AJAX
if (isset($_POST['student_id'])) {
    $student_id = intval($_POST['student_id']);

    // Fetch student name from the students table
    $stmt = $conn->prepare("SELECT student_name FROM students WHERE id = ?");
    $stmt->bind_param("i", $student_id);
    $stmt->execute();
    $stmt->bind_result($student_name);

    if ($stmt->fetch()) {
        echo $student_name;
    } else {
        echo "Not found";
    }

    $stmt->close();
}
?>
