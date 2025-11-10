<?php
session_start();
require_once 'db.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

// Fetch classes for dropdown
$classes = [];
$result = $conn->query("SELECT id, name FROM classes ORDER BY name ASC");
while ($row = $result->fetch_assoc()) {
    $classes[] = $row;
}

// Handle form submission
$err = $success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = intval($_SESSION['user_id']);
    $admission_no = trim($_POST['admission_no']);
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];
    $class_id = intval($_POST['class_id']);
    $parent_name = trim($_POST['parent_name']);
    $parent_contact = trim($_POST['parent_contact']);
    $address = trim($_POST['address']);

    if ($admission_no && $dob && $gender && $class_id && $parent_name && $parent_contact && $address) {
        $stmt = $conn->prepare("INSERT INTO students (user_id, admission_no, dob, gender, class_id, parent_name, parent_contact, address) 
                                VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("isssisss", $user_id, $admission_no, $dob, $gender, $class_id, $parent_name, $parent_contact, $address);
        if ($stmt->execute()) {
            $success = "✅ Student record added successfully!";
        } else {
            $err = "❌ Database error: " . $stmt->error;
        }
        $stmt->close();
    } else {
        $err = "⚠️ All fields are required!";
    }
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Add Student - School Management</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
  background: linear-gradient(135deg, #e0f7fa, #e3f2fd);
  min-height: 100vh;
}
.navbar-brand {
  font-weight: 700;
}
.card {
  border: none;
  border-radius: 1rem;
  box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}
footer {
  background-color: #0d6efd;
  color: white;
  padding: 20px 0;
  margin-top: 40px;
}
footer a {
  color: #ffc107;
  text-decoration: none;
}
</style>
</head>
<body>

<!-- HEADER -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand" href="dashboard.php">MUGANZA PRIMARY SCHOOL</a>
    <div class="d-flex">
      <span class="navbar-text text-light me-3">👋 <?= htmlspecialchars($_SESSION['username'] ?? 'User') ?></span>
      <a href="logout.php" class="btn btn-warning btn-sm text-dark">Logout</a>
    </div>
  </div>
</nav>

<!-- FORM -->
<div class="container py-5">
  <div class="card p-4 mx-auto" style="max-width: 700px;">
    <h3 class="text-center mb-4 text-primary">📘 Add Student Record</h3>

<!-- VIEW STUDENTS BUTTON -->
<div class="text-center mb-4">
  <a href="students_list.php" class="btn btn-success px-4">📋 View Students List</a>
</div>

<?php if($err): ?>
  <div class="alert alert-danger"><?= $err ?></div>
<?php endif; ?>

<?php if($success): ?>
  <div class="alert alert-success"><?= $success ?></div>
<?php endif; ?>


    <form method="post">
      <div class="row mb-3">
        <div class="col-md-6">
          <label class="form-label">Student Name</label>
          <input type="text" name="admission_no" class="form-control" required>
        </div>
      <div class="row mb-3">
        <div class="col-md-6">
          <label class="form-label">Admission No</label>
          <input type="text" name="admission_no" class="form-control" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Date of Birth</label>
          <input type="date" name="dob" class="form-control" required>
        </div>
      </div>

      <div class="row mb-3">
        <div class="col-md-6">
          <label class="form-label">Gender</label>
          <select name="gender" class="form-select" required>
            <option value="">Select</option>
            <option value="M">Male</option>
            <option value="F">Female</option>
            <option value="Other">Other</option>
          </select>
        </div>
        <div class="col-md-6">
          <label class="form-label">Class</label>
          <select name="class_id" class="form-select" required>
            <option value="">Select Class</option>
            <?php foreach($classes as $class): ?>
              <option value="<?= $class['id'] ?>"><?= htmlspecialchars($class['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <div class="mb-3">
        <label class="form-label">Parent Name</label>
        <input type="text" name="parent_name" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Parent Contact</label>
        <input type="text" name="parent_contact" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Address</label>
        <textarea name="address" class="form-control" rows="3" required></textarea>
      </div>

      <div class="text-center">
        <button class="btn btn-primary px-5">Add Student</button>
      </div>
    </form>
  </div>
</div>

<!-- FOOTER -->
<footer class="text-center">
  <div class="container">
    <p>&copy; <?= date('Y') ?> School Management System | Designed by PAPHG UG TECH</p>
  </div>
</footer>

</body>
</html>
