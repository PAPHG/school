<?php
require_once 'db.php';

// The username or email of the user you want to update
$username_or_email = 'admin'; // or 'epaphrasema@gmail.com'

// The new plain password
$new_password_plain = '123456';

// Hash the password
$new_password_hashed = password_hash($new_password_plain, PASSWORD_DEFAULT);

// Update the password in the database
$stmt = $conn->prepare("UPDATE users SET password=? WHERE username=? OR email=?");
$stmt->bind_param('sss', $new_password_hashed, $username_or_email, $username_or_email);

if ($stmt->execute()) {
    echo "Password updated successfully for user '$username_or_email'.<br>";
    echo "You can now login with password: $new_password_plain";
} else {
    echo "Error updating password: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
