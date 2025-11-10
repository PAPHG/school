<?php
session_start();
require_once 'db.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) header('Location: index.php');

// Handle Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM users WHERE id=$id");
    header("Location: view_users.php");
    exit;
}

// Handle Edit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_id'])) {
    $id = $_POST['edit_id'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $role = $_POST['role'];
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $phone = $_POST['phone'];

    $stmt = $conn->prepare("UPDATE users SET username=?, email=?, role=?, first_name=?, last_name=?, phone=? WHERE id=?");
    $stmt->bind_param("ssssssi", $username, $email, $role, $first_name, $last_name, $phone, $id);
    $stmt->execute();
    $stmt->close();

    header("Location: view_users.php");
    exit;
}

// Fetch all users
$users = $conn->query("SELECT * FROM users ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>View Users</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { font-family: "Poppins", sans-serif; background: #f4f6f9; padding: 30px; }
.container { max-width: 1000px; margin: auto; background: #fff; padding: 20px 30px; border-radius: 15px; box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
table { width: 100%; border-collapse: collapse; margin-top: 20px; }
th, td { border: 1px solid #ddd; padding: 10px; text-align: center; }
th { background: #3498db; color: #fff; }
tr:nth-child(even) { background: #f9f9f9; }
button { margin: 2px; }
.edit-btn { background: #27ae60; color: white; border: none; padding: 5px 10px; border-radius: 5px; cursor: pointer; }
.edit-btn:hover { background: #219150; }
.delete-btn { background: #e74c3c; color: white; border: none; padding: 5px 10px; border-radius: 5px; cursor: pointer; }
.delete-btn:hover { background: #c0392b; }
.modal { display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); justify-content: center; align-items: center; }
.modal-content { background: #fff; padding: 20px; border-radius: 10px; width: 400px; }
.modal-content input, .modal-content select { width: 100%; padding: 8px; margin: 8px 0; }
.close-btn { background: #e74c3c; color: white; border: none; padding: 5px 10px; float: right; cursor: pointer; border-radius: 5px; }
</style>
</head>
<body>
<div class="container">
    <h2 class="text-center mb-4">👥 Users List</h2>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Username</th>
                <th>Email</th>
                <th>Role</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php $count=1; while($row = $users->fetch_assoc()): ?>
            <tr>
                <td><?= $count++; ?></td>
                <td><?= htmlspecialchars($row['username']); ?></td>
                <td><?= htmlspecialchars($row['email']); ?></td>
                <td><?= htmlspecialchars($row['role']); ?></td>
                <td><?= htmlspecialchars($row['first_name']); ?></td>
                <td><?= htmlspecialchars($row['last_name']); ?></td>
                <td><?= htmlspecialchars($row['phone']); ?></td>
                <td>
                    <button class="edit-btn" onclick="openEditModal('<?= $row['id']; ?>', '<?= htmlspecialchars($row['username']); ?>', '<?= htmlspecialchars($row['email']); ?>', '<?= $row['role']; ?>', '<?= htmlspecialchars($row['first_name']); ?>', '<?= htmlspecialchars($row['last_name']); ?>', '<?= htmlspecialchars($row['phone']); ?>')">✏️ Edit</button>
                    <a href="?delete=<?= $row['id']; ?>" onclick="return confirm('Delete this user?')">
                        <button class="delete-btn">🗑️ Delete</button>
                    </a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

<!-- Edit Modal -->
<div id="editModal" class="modal">
    <div class="modal-content">
        <button class="close-btn" onclick="closeEditModal()">✖</button>
        <h4>Edit User</h4>
        <form method="POST">
            <input type="hidden" name="edit_id" id="edit_id">
            <label>Username</label>
            <input type="text" name="username" id="edit_username" required>
            <label>Email</label>
            <input type="email" name="email" id="edit_email" required>
            <label>Role</label>
            <select name="role" id="edit_role" required>
                <option value="admin">Admin</option>
                <option value="teacher">Teacher</option>
                <option value="student">Student</option>
                <option value="staff">Staff</option>
            </select>
            <label>First Name</label>
            <input type="text" name="first_name" id="edit_first_name" required>
            <label>Last Name</label>
            <input type="text" name="last_name" id="edit_last_name" required>
            <label>Phone</label>
            <input type="text" name="phone" id="edit_phone" required>
            <button type="submit" class="edit-btn" style="width:100%; margin-top:10px;">Save Changes</button>
        </form>
    </div>
</div>

<script>
function openEditModal(id, username, email, role, first_name, last_name, phone) {
    document.getElementById('editModal').style.display = 'flex';
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_username').value = username;
    document.getElementById('edit_email').value = email;
    document.getElementById('edit_role').value = role;
    document.getElementById('edit_first_name').value = first_name;
    document.getElementById('edit_last_name').value = last_name;
    document.getElementById('edit_phone').value = phone;
}
function closeEditModal() {
    document.getElementById('editModal').style.display = 'none';
}
</script>
</body>
</html>
