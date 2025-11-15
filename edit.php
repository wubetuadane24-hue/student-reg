<?php
require 'db_connect.php';
$id = intval($_GET['id'] ?? 0);
if(!$id) die('Missing id');
$stmt = $conn->prepare("SELECT id, student_id, first_name, last_name, email, program, reg_date, photo FROM students WHERE id = ?");
$stmt->bind_param('i',$id);
$stmt->execute();
$res = $stmt->get_result();
$row = $res->fetch_assoc();
if(!$row) die('Student not found');

$minDate = date('Y-m-d', strtotime('-1 year'));
$maxDate = date('Y-m-d');
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Edit Student</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="stylesheet" href="styles.css">
</head>
<body>
<header class="header">
  <div class="brand">
    <img src="uploads/org_logo.png" alt="logo">
    <div><h1>Edit Student</h1></div>
  </div>
  <div class="header-right"><nav class="nav"><a href="view_students.php">Back</a></nav></div>
</header>

<main class="container">
  <div class="card">
    <form id="regForm" action="process_register.php" method="post" enctype="multipart/form-data">
      <input type="hidden" name="action" value="update">
      <input type="hidden" name="id" value="<?= $row['id'] ?>">

      <div class="form-group">
        <label>Student ID *</label>
        <input type="text" name="student_id" value="<?= htmlspecialchars($row['student_id']) ?>" required>
      </div>

      <div class="form-group">
        <label>First name *</label>
        <input type="text" name="first_name" value="<?= htmlspecialchars($row['first_name']) ?>" required>
      </div>

      <div class="form-group">
        <label>Last name *</label>
        <input type="text" name="last_name" value="<?= htmlspecialchars($row['last_name']) ?>" required>
      </div>

      <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" value="<?= htmlspecialchars($row['email']) ?>">
      </div>

      <div class="form-group">
        <label>Program</label>
        <input type="text" name="program" value="<?= htmlspecialchars($row['program']) ?>">
      </div>

      <div class="form-group">
        <label>Registration date *</label>
        <input type="date" name="reg_date" value="<?= htmlspecialchars($row['reg_date']) ?>" min="<?= $minDate ?>" max="<?= $maxDate ?>" required>
      </div>

      <div class="form-group">
        <label>Photo (leave blank to keep existing)</label>
        <input type="file" name="photo" accept="image/png,image/jpeg">
        <?php if($row['photo']): ?>
          <div style="margin-top:8px"><img src="uploads/<?= htmlspecialchars($row['photo']) ?>" style="width:96px;height:96px;object-fit:cover;border-radius:8px"></div>
        <?php endif; ?>
      </div>

      <div style="display:flex;gap:8px">
        <button type="submit">Update</button>
        <a href="view_students.php"><button type="button" class="secondary">Cancel</button></a>
      </div>
    </form>
  </div>
</main>

<script src="script.js"></script>
</body>
</html>
