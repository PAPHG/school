<?php
session_start();
require_once 'db.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM timetable WHERE id = $id");
    header("Location: view_timetable.php");
    exit;
}

// Handle Edit
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['edit_id'])) {
    $id         = $_POST['edit_id'];
    $day        = $_POST['day'];
    $start_time = $_POST['start_time'];
    $end_time   = $_POST['end_time'];
    $room       = $_POST['room'];

   $stmt = $conn->prepare("UPDATE timetable SET day=?, start_time=?, end_time=?, room=? WHERE id=?");
$stmt->bind_param("ssssi", $day, $start_time, $end_time, $room, $id);
    $stmt->execute();
    $stmt->close();

    header("Location: view_timetable.php");
    exit;
}

// Fetch timetable data with joins
$query = "
    SELECT t.id, c.name AS class_name, s.name AS subject_name, 
           CONCAT(te.first_name, ' ', te.last_name) AS teacher_name,
           t.day, t.start_time, t.end_time, t.room
    FROM timetable t
    JOIN classes c ON t.class_id = c.id
    JOIN subjects s ON t.subject_id = s.id
    JOIN teachers te ON t.teacher_id = te.id
    ORDER BY FIELD(t.day,'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'), t.start_time
";
$timetable = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>View Timetable - School Management</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
    body {
        font-family: "Poppins", sans-serif;
        background: linear-gradient(120deg, #74ebd5, #9face6);
        margin: 0;
        padding: 0;
    }

    .container {
        max-width: 1100px;
        margin: 60px auto;
        background: #fff;
        border-radius: 15px;
        padding: 25px 35px;
        box-shadow: 0 10px 20px rgba(0,0,0,0.2);
    }

    h2 {
        text-align: center;
        color: #2c3e50;
        font-size: 28px;
        margin-bottom: 25px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
        font-size: 15px;
    }

    th, td {
        border: 1px solid #ddd;
        padding: 10px 12px;
        text-align: center;
    }

    th {
        background: #3498db;
        color: #fff;
        font-weight: 600;
    }

    tr:nth-child(even) {
        background: #f4f6f8;
    }

    .actions button {
        border: none;
        padding: 6px 10px;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 600;
        margin: 2px;
        transition: 0.3s;
    }

    .edit-btn {
        background: #27ae60;
        color: #fff;
    }

    .edit-btn:hover {
        background: #219150;
    }

    .delete-btn {
        background: #e74c3c;
        color: #fff;
    }

    .delete-btn:hover {
        background: #c0392b;
    }

    /* Day color tags */
    .day-tag {
        font-weight: 600;
        color: white;
        padding: 5px 10px;
        border-radius: 20px;
    }
    .Monday { background: #3498db; }
    .Tuesday { background: #9b59b6; }
    .Wednesday { background: #16a085; }
    .Thursday { background: #f39c12; }
    .Friday { background: #e67e22; }
    .Saturday { background: #2ecc71; }

    /* Edit modal */
    .modal {
        display: none;
        position: fixed;
        z-index: 100;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.6);
        justify-content: center;
        align-items: center;
    }

    .modal-content {
        background: white;
        padding: 25px;
        border-radius: 10px;
        width: 400px;
    }

    .modal-content input, .modal-content select {
        width: 100%;
        margin: 8px 0;
        padding: 8px;
    }

    .close-btn {
        background: #e74c3c;
        color: #fff;
        border: none;
        padding: 6px 10px;
        border-radius: 5px;
        float: right;
        cursor: pointer;
    }

    footer {
        text-align: center;
        margin-top: 30px;
        color: #2c3e50;
        font-size: 14px;
    }
</style>
</head>
<body>
<div class="container">
    <h2>📅 School Timetable</h2>
<div class="text-center mb-3">
    <button onclick="printTimetable()" style="padding:10px 20px; background:#2980b9; color:white; border:none; border-radius:6px; cursor:pointer;">
        🖨️ Print Timetable
    </button>
</div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Class</th>
                <th>Subject</th>
                <th>Teacher</th>
                <th>Day</th>
                <th>Start</th>
                <th>End</th>
                <th>Room</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $count = 1;
            while ($row = $timetable->fetch_assoc()): ?>
            <tr>
                <td><?= $count++; ?></td>
                <td><?= htmlspecialchars($row['class_name']); ?></td>
                <td><?= htmlspecialchars($row['subject_name']); ?></td>
                <td><?= htmlspecialchars($row['teacher_name']); ?></td>
                <td><span class="day-tag <?= $row['day']; ?>"><?= $row['day']; ?></span></td>
                <td><?= date("g:i A", strtotime($row['start_time'])); ?></td>
                <td><?= date("g:i A", strtotime($row['end_time'])); ?></td>
                <td><?= htmlspecialchars($row['room']); ?></td>
                <td class="actions">
                    <button class="edit-btn" onclick="openEditModal(<?= $row['id']; ?>, '<?= $row['day']; ?>', '<?= $row['start_time']; ?>', '<?= $row['end_time']; ?>', '<?= htmlspecialchars($row['room']); ?>')">✏️ Edit</button>
                    <a href="?delete=<?= $row['id']; ?>" onclick="return confirm('Are you sure you want to delete this entry?')">
                        <button class="delete-btn">🗑️ Delete</button>
                    </a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<!-- Modal for editing -->
<div id="editModal" class="modal">
    <div class="modal-content">
        <button class="close-btn" onclick="closeEditModal()">✖</button>
        <h3>Edit Timetable Entry</h3>
        <form method="POST">
            <input type="hidden" name="edit_id" id="edit_id">
            <label>Day</label>
            <select name="day" id="edit_day" required>
                <option>Monday</option>
                <option>Tuesday</option>
                <option>Wednesday</option>
                <option>Thursday</option>
                <option>Friday</option>
                <option>Saturday</option>
            </select>

            <label>Start Time</label>
            <input type="time" name="start_time" id="edit_start_time" required>

            <label>End Time</label>
            <input type="time" name="end_time" id="edit_end_time" required>

            <label>Room</label>
            <input type="text" name="room" id="edit_room" required>

            <button type="submit" class="edit-btn" style="width:100%;">Save Changes</button>
        </form>
    </div>
</div>

<footer>© <?= date('Y') ?> School Management System — Timetable Module</footer>

<script>
function openEditModal(id, day, start, end, room) {
    document.getElementById('editModal').style.display = 'flex';
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_day').value = day;
    document.getElementById('edit_start_time').value = start;
    document.getElementById('edit_end_time').value = end;
    document.getElementById('edit_room').value = room;
}

function closeEditModal() {
    document.getElementById('editModal').style.display = 'none';
}
</script>
<script>
function printTimetable() {
    // Clone the table
    let table = document.querySelector("table").cloneNode(true);

    // Remove the last column (Actions)
    table.querySelectorAll("tr").forEach(tr => {
        tr.removeChild(tr.lastElementChild);
    });

    // Open a new window for printing
    let win = window.open("", "_blank");
    win.document.write("<html><head><title>Print Timetable</title>");
    win.document.write("<style>table { width: 100%; border-collapse: collapse; font-family: Poppins, sans-serif; } th, td { border: 1px solid #ddd; padding: 10px; text-align: center; } th { background: #3498db; color: white; }</style>");
    win.document.write("</head><body>");
    win.document.write("<h2 style='text-align:center;'>School Timetable</h2>");
    win.document.write(table.outerHTML);
    win.document.write("</body></html>");
    win.document.close();
    win.print();
}
</script>

</body>
</html>
