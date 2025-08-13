<?php
require_once "db.php";
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$id = intval($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT * FROM students WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$student) {
    die("Student not found.");
}

$stmt2 = $conn->prepare("SELECT date, status FROM attendance WHERE student_id=? ORDER BY date DESC");
$stmt2->bind_param("i", $id);
$stmt2->execute();
$records = $stmt2->get_result();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>School Attendance Tracker (Mock)</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">Attendance Mock</a>
    <div class="d-flex">
      <a class="btn btn-outline-light btn-sm me-2" href="students.php">Students</a>
      <a class="btn btn-outline-light btn-sm me-2" href="attendance.php">Mark Attendance</a>
      <a class="btn btn-outline-warning btn-sm" href="logout.php">Logout</a>
    </div>
  </div>
</nav>
<div class="container py-4">

<h3 class="mb-3">Attendance for <?= htmlspecialchars($student['name']) ?></h3>
<div class="table-responsive shadow-sm">
<table class="table table-striped table-hover bg-white">
  <thead class="table-dark">
    <tr>
      <th>Date</th>
      <th>Status</th>
    </tr>
  </thead>
  <tbody>
    <?php while($r = $records->fetch_assoc()): ?>
    <tr>
      <td><?= htmlspecialchars($r['date']) ?></td>
      <td>
        <?php if ($r['status'] === 'Present'): ?>
          <span class="badge text-bg-success">Present</span>
        <?php else: ?>
          <span class="badge text-bg-danger">Absent</span>
        <?php endif; ?>
      </td>
    </tr>
    <?php endwhile; ?>
  </tbody>
</table>
</div>
<div class="mt-3">
  <a class="btn btn-outline-secondary" href="students.php">Back</a>
</div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

