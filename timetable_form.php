<?php
session_start();
require_once 'db.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Fetch dropdown data (fixed column names)
$classes  = $conn->query("SELECT id, name FROM classes");
$subjects = $conn->query("SELECT id, name FROM subjects");
$teachers = $conn->query("SELECT id, CONCAT(first_name, ' ', last_name) AS name FROM teachers");


// Handle form submission
$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $class_id   = $_POST['class_id'];
    $subject_id = $_POST['subject_id'];
    $teacher_id = $_POST['teacher_id'];
    $day        = $_POST['day'];
    $start_time = $_POST['start_time'];
    $end_time   = $_POST['end_time'];
    $room       = $_POST['room'];

    // Fetch class name from classes table
    $classQuery = $conn->prepare("SELECT name FROM classes WHERE id = ?");
    $classQuery->bind_param("i", $class_id);
    $classQuery->execute();
    $classResult = $classQuery->get_result();
    $classRow = $classResult->fetch_assoc();
    $class_name = $classRow['name'] ?? 'Unknown';
    $classQuery->close();

    // Insert timetable record including class_name
    $stmt = $conn->prepare("
        INSERT INTO timetable (class_id, class_name, subject_id, teacher_id, day, start_time, end_time, room)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->bind_param("isiiisss", $class_id, $class_name, $subject_id, $teacher_id, $day, $start_time, $end_time, $room);

    if ($stmt->execute()) {
        $message = "<div class='success'>✅ Timetable entry added successfully!</div>";
    } else {
        $message = "<div class='error'>❌ Failed to add timetable entry.</div>";
    }

    $stmt->close();
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Add Timetable - School Management</title>
<style>
    body {
        font-family: "Poppins", sans-serif;
        background: url('school_bg.jpg') no-repeat center center fixed;
        background-size: cover;
        margin: 0;
        padding: 0;
    }

    .form-container {
        max-width: 650px;
        margin: 80px auto;
        background: rgba(255, 255, 255, 0.93);
        border-radius: 15px;
        box-shadow: 0 8px 16px rgba(0,0,0,0.2);
        padding: 35px 45px;
        backdrop-filter: blur(8px);
    }

    h2 {
        text-align: center;
        color: #2c3e50;
        margin-bottom: 25px;
        font-size: 24px;
    }

    label {
        font-weight: 600;
        display: block;
        margin-top: 15px;
        color: #34495e;
    }

    select, input[type="time"], input[type="text"] {
        width: 100%;
        padding: 10px;
        border-radius: 8px;
        border: 1px solid #ccc;
        margin-top: 5px;
        font-size: 15px;
        box-sizing: border-box;
    }

    button {
        background: #3498db;
        color: #fff;
        border: none;
        width: 100%;
        padding: 12px;
        border-radius: 8px;
        font-size: 16px;
        margin-top: 25px;
        cursor: pointer;
        transition: background 0.3s ease;
    }

    button:hover {
        background: #2980b9;
    }

    .success, .error {
        padding: 12px;
        border-radius: 8px;
        text-align: center;
        margin-bottom: 15px;
        font-weight: bold;
    }

    .success {
        background: #2ecc71;
        color: white;
    }

    .error {
        background: #e74c3c;
        color: white;
    }

    footer {
        text-align: center;
        color: #7f8c8d;
        margin-top: 30px;
        font-size: 13px;
    }
</style>
</head>
<body>
<div class="form-container">
    <h2>🕒 Add Timetable Entry</h2>
    <a href="view_timetable.php" class="btn btn-success px-4">📋 View Students List</a>
    <?php echo $message; ?>
    <form method="POST">
        <label>Class</label>
        <select name="class_id" required>
            <option value="">-- Select Class --</option>
            <?php while($row = $classes->fetch_assoc()): ?>
                <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['name']) ?></option>
            <?php endwhile; ?>
        </select>

        <label>Subject</label>
        <select name="subject_id" required>
            <option value="">-- Select Subject --</option>
            <?php while($row = $subjects->fetch_assoc()): ?>
                <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['name']) ?></option>
            <?php endwhile; ?>
        </select>

        <label>Teacher</label>
        <select name="teacher_id" required>
            <option value="">-- Select Teacher --</option>
            <?php while($row = $teachers->fetch_assoc()): ?>
                <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['name']) ?></option>
            <?php endwhile; ?>
        </select>

        <label>Day</label>
        <select name="day" required>
            <option value="">-- Select Day --</option>
            <option>Monday</option>
            <option>Tuesday</option>
            <option>Wednesday</option>
            <option>Thursday</option>
            <option>Friday</option>
            <option>Saturday</option>
        </select>

        <label>Start Time</label>
        <input type="time" name="start_time" required>

        <label>End Time</label>
        <input type="time" name="end_time" required>

        <label>Room</label>
        <input type="text" name="room" placeholder="Enter Room Name/Number" required>

        <button type="submit">Add Timetable</button>
    </form>
</div>

<footer>© <?= date('Y') ?> School Management System — Timetable Module</footer>
</body>
</html>
