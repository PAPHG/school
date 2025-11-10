<?php
require_once 'db.php';

// Test admin credentials
$username = 'admin';
$email = 'epaphrasema@gmail.com';
$password = password_hash('123456', PASSWORD_DEFAULT);
$role = 'admin';
$first_name = 'Epaphra';
$last_name = 'Semahoro';
$phone = '0777730957';

$stmt = $conn->prepare("INSERT INTO users (username, email, password, role, first_name, last_name, phone) VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param('sssssss', $username, $email, $password, $role, $first_name, $last_name, $phone);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    echo "Test admin user created successfully.<br>Username: admin<br>Password: 123456";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
