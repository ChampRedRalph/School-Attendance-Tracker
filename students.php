<?php
require_once "db.php";
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$search = trim($_GET['q'] ?? '');
if ($search !== '') {
    $stmt = $conn->prepare("SELECT * FROM students WHERE name LIKE ? ORDER BY name");
    $like = "%".$search."%";
    $stmt->bind_param("s", $like);
    $stmt->execute();
    $students = $stmt->get_result();
} else {
    $students = $conn->query("SELECT * FROM students ORDER BY name");
}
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

<div class="d-flex justify-content-between align-items-center mb-3">
  <h3 class="mb-0">Students</h3>
  <div>
    <a class="btn btn-primary" href="attendance.php">Mark Attendance</a>
  </div>
</div>
<form class="row g-2 mb-3" method="get" action="students.php">
  <div class="col-auto">
    <input type="text" name="q" class="form-control" placeholder="Search student" value="<?= htmlspecialchars($search) ?>">
  </div>
  <div class="col-auto">
    <button class="btn btn-outline-secondary">Search</button>
    <a class="btn btn-outline-dark" href="students.php">Reset</a>
  </div>
</form>
<div class="table-responsive shadow-sm">
<table class="table table-striped table-hover bg-white">
  <thead class="table-dark">
    <tr>
      <th>#</th>
      <th>Name</th>
      <th>Actions</th>
    </tr>
  </thead>
  <tbody>
    <?php $i=1; while($s = $students->fetch_assoc()): ?>
    <tr>
      <td><?= $i++; ?></td>
      <td><?= htmlspecialchars($s['name']); ?></td>
      <td>
        <a class="btn btn-sm btn-outline-success" href="attendance.php?student_id=<?= $s['id'] ?>">Mark Today</a>
        <a class="btn btn-sm btn-outline-info" href="student_view.php?id=<?= $s['id'] ?>">View</a>
      </td>
    </tr>
    <?php endwhile; ?>
  </tbody>
</table>
</div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

