<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

if (!isset($_GET['id'])) {
    header('Location: view_teachers.php');
    exit;
}

$id = intval($_GET['id']);
$stmt = $conn->prepare("DELETE FROM teachers WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->close();

header("Location: view_teachers.php?deleted=1");
exit;
?>
