<?php
require_once 'db.php';

if (isset($_POST['subject_code'])) {
    $code = trim($_POST['subject_code']);
    $stmt = $conn->prepare("SELECT name FROM subjects WHERE code = ? LIMIT 1");
    $stmt->bind_param("s", $code);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($result) {
        echo $result['name'];
    } else {
        echo "Not found";
    }
}
?>
