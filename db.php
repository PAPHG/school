<?php
// db.php - Database connection
$servername = "localhost";
$dbusername = "root";    // Wamp default
$dbpassword = "";        // Wamp default empty
$dbname = "school_db";

$conn = new mysqli($servername, $dbusername, $dbpassword, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
