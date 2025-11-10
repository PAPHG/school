<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$message = "";
$id = intval($_GET['id'] ?? 0);

// Fetch student details
$stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Redirect if student not found
if (!$student) {
    header("Location: students_list.php");
    exit;
}

// Handle update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_name   = $_POST['student_name'];
    $admission_no   = $_POST['admission_no'];
    $dob            = $_POST['dob'];
    $gender         = $_POST['gender'];
    $class_id       = $_POST['class_id'];
    $parent_name    = $_POST['parent_name'];
    $parent_contact = $_POST['parent_contact'];
    $address        = $_POST['address'];

    $stmt = $conn->prepare("UPDATE students SET student_name=?, admission_no=?, dob=?, gender=?, class_id=?, parent_name=?, parent_contact=?, address=? WHERE id=?");
    $stmt->bind_param("ssssisssi", $student_name, $admission_no, $dob, $gender, $class_id, $parent_name, $parent_contact, $address, $id);

    if ($stmt->execute()) {
        $message = "<div class='success'>✅ Student updated successfully!</div>";
    } else {
        $message = "<div class='error'>❌ Failed to update student.</div>";
    }
    $stmt->close();

    // Refresh student details
    $stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $student = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

// Fetch classes for dropdown
$classes = $conn->query("SELECT id, name FROM classes");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Student</title>
<style>
body { font-family: "Poppins", sans-serif; background: #f4f6f8; padding: 20px; }
.container { max-width: 700px; margin: auto; background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 8px 20px rgba(0,0,0,0.1); }
h2 { text-align: center; margin-bottom: 25px; color: #2c3e50; }
label { display:block; margin-top: 15px; font-weight:600; }
input, select, textarea { width:100%; padding:10px; border-radius:8px; border:1px solid #ccc; margin-top:5px; }
button { background:#27ae60; color:white; border:none; width:100%; padding:12px; border-radius:8px; margin-top:20px; cursor:pointer; font-size:16px; }
button:hover { background:#1e8449; }
.success { background:#2ecc71; color:white; padding:12px; border-radius:8px; margin-bottom:15px; text-align:center; }
.error { background:#e74c3c; color:white; padding:12px; border-radius:8px; margin-bottom:15px; text-align:center; }
a.back { display:inline-block; margin-top:15px; color:#3498db; text-decoration:none; }
a.back:hover { text-decoration:underline; }
</style>
</head>
<body>

<div class="container">
    <h2>✏ Edit Student</h2>
    <?php echo $message; ?>
    <form method="POST">
        <label>Student Name</label>
        <input type="text" name="student_name" value="<?= htmlspecialchars($student['student_name']) ?>" required>

        <label>Admission No</label>
        <input type="text" name="admission_no" value="<?= htmlspecialchars($student['admission_no']) ?>" required>

        <label>Date of Birth</label>
        <input type="date" name="dob" value="<?= $student['dob'] ?>" required>

        <label>Gender</label>
        <select name="gender" required>
            <option value="">-- Select Gender --</option>
            <option value="M" <?= $student['gender']=='M'?'selected':'' ?>>Male</option>
            <option value="F" <?= $student['gender']=='F'?'selected':'' ?>>Female</option>
            <option value="Other" <?= $student['gender']=='Other'?'selected':'' ?>>Other</option>
        </select>

        <label>Class</label>
        <select name="class_id" required>
            <option value="">-- Select Class --</option>
            <?php while($row = $classes->fetch_assoc()): ?>
                <option value="<?= $row['id'] ?>" <?= $student['class_id']==$row['id']?'selected':'' ?>><?= htmlspecialchars($row['name']) ?></option>
            <?php endwhile; ?>
        </select>

        <label>Parent Name</label>
        <input type="text" name="parent_name" value="<?= htmlspecialchars($student['parent_name']) ?>" required>

        <label>Parent Contact</label>
        <input type="text" name="parent_contact" value="<?= htmlspecialchars($student['parent_contact']) ?>" required>

        <label>Address</label>
        <textarea name="address" rows="3" required><?= htmlspecialchars($student['address']) ?></textarea>

        <button type="submit">Update Student</button>
    </form>
    <a href="students_list.php" class="back">⬅ Back to Students List</a>
</div>

</body>
</html>
