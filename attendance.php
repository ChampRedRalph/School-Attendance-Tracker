<?php
require_once "db.php";
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$date = $_GET['date'] ?? date('Y-m-d');
$student_id = intval($_GET['student_id'] ?? 0);

// Get students
if ($student_id > 0) {
    $stmt = $conn->prepare("SELECT * FROM students WHERE id=?");
    $stmt->bind_param("i", $student_id);
    $stmt->execute();
    $students = $stmt->get_result();
} else {
    $students = $conn->query("SELECT * FROM students ORDER BY name");
}

// Fetch existing attendance for date
$att = [];
$stmt2 = $conn->prepare("SELECT student_id, status FROM attendance WHERE date=?");
$stmt2->bind_param("s", $date);
$stmt2->execute();
$res2 = $stmt2->get_result();
while($row = $res2->fetch_assoc()) {
    $att[intval($row['student_id'])] = $row['status'];
}
$stmt2->close();

// Handle POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $date = $_POST['date'];
    foreach ($_POST['status'] as $sid => $status) {
        $sid = intval($sid);
        // Upsert: delete then insert for simplicity
        $stmtDel = $conn->prepare("DELETE FROM attendance WHERE student_id=? AND date=?");
        $stmtDel->bind_param("is", $sid, $date);
        $stmtDel->execute();
        $stmtDel->close();

        $stmtIns = $conn->prepare("INSERT INTO attendance(student_id, date, status) VALUES (?,?,?)");
        $stmtIns->bind_param("iss", $sid, $date, $status);
        $stmtIns->execute();
        $stmtIns->close();
    }
    header("Location: attendance.php?date=".$date.($student_id>0 ? "&student_id=".$student_id : ""));
    exit;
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

<h3 class="mb-3">Mark Attendance</h3>
<form class="row g-3 mb-3" method="get" action="attendance.php">
  <div class="col-auto">
    <label class="form-label">Date</label>
    <input type="date" name="date" class="form-control" value="<?= htmlspecialchars($date) ?>">
  </div>
  <div class="col-auto align-self-end">
    <button class="btn btn-outline-secondary">Go</button>
  </div>
</form>

<form method="post" action="attendance.php" class="bg-white p-3 rounded shadow-sm">
  <input type="hidden" name="date" value="<?= htmlspecialchars($date) ?>">
  <div class="table-responsive">
    <table class="table table-striped table-hover">
      <thead class="table-dark">
        <tr>
          <th>#</th>
          <th>Name</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php $i=1; while($s = $students->fetch_assoc()): $sid = intval($s['id']); $cur = $att[$sid] ?? ''; ?>
        <tr>
          <td><?= $i++; ?></td>
          <td><?= htmlspecialchars($s['name']) ?></td>
          <td>
            <div class="btn-group" role="group">
              <input type="radio" class="btn-check" name="status[<?= $sid ?>]" id="present-<?= $sid ?>" value="Present" <?= $cur==='Present' ? 'checked' : '' ?>>
              <label class="btn btn-outline-success btn-sm" for="present-<?= $sid ?>">Present</label>
              <input type="radio" class="btn-check" name="status[<?= $sid ?>]" id="absent-<?= $sid ?>" value="Absent" <?= $cur==='Absent' ? 'checked' : '' ?>>
              <label class="btn btn-outline-danger btn-sm" for="absent-<?= $sid ?>">Absent</label>
            </div>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
  <div>
    <button class="btn btn-primary">Save Attendance</button>
    <a class="btn btn-outline-secondary" href="students.php">Back</a>
  </div>
</form>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

