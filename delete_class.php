<?php
session_start();
require_once 'db.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

// Check if ID is provided
if (!isset($_GET['id'])) {
    header('Location: view_classes.php');
    exit;
}

$id = intval($_GET['id']);

// Delete the class
$stmt = $conn->prepare("DELETE FROM classes WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->close();

// Redirect back to class list
header("Location: view_classes.php?deleted=1");
exit;
?>
