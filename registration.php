<?php
// register.php - show blank register form (or use edit.php for editing)
$minDate = date('Y-m-d', strtotime('-1 year'));   // adjust allowed min date here
$maxDate = date('Y-m-d');                         // adjust allowed max date here
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Register Student - Gondar University</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
  <header class="header">
    <div class="brand">
      <img src= "wub.jpg" alt="Gondar Univ">
      <div>
        <h1>Register Student</h1>
      </div>
    </div>
    <div class="header-right">
      <nav class="nav">
        <a href="index.php">Home</a>
        <a href="register.php">Register</a>
        <a href="view_students.php">Manage Students</a>
      </nav>
    </div>
  </header>

  <main class="container">
    <div class="card">
      <form id="regForm" action="process_register.php" method="post" enctype="multipart/form-data">
        <input type="hidden" name="action" value="create">
        <div class="form-group">
          <label for="student_id">Student ID *</label>
          <input id="student_id" name="student_id" type="text" required placeholder="e.g. GU2018-0001">
        </div>

        <div class="form-group">
          <label for="first_name">First name *</label>
          <input id="first_name" name="first_name" type="text" required>
        </div>

        <div class="form-group">
          <label for="last_name">Last name *</label>
          <input id="last_name" name="last_name" type="text" required>
        </div>

        <div class="form-group">
          <label for="email">Email</label>
          <input id="email" name="email" type="email">
        </div>

        <div class="form-group">
          <label for="program">Program</label>
          <select id="program" name="program">
            <option value="">-- Select program --</option>
            <option value="Computer Science">Information Technolo</option>
            <option value="Business">Computer Science</option>
            <option value="Education">Marketing</option>
            <option value="Other">Other</option>
          </select>
        </div>

        <div class="form-group">
          <label for="reg_date">Registration date *</label>
          <input id="reg_date" name="reg_date" type="date" required
                 min="<?= htmlspecialchars($minDate) ?>" max="<?= htmlspecialchars($maxDate) ?>">
          <div class="small">Allowed range: <?= htmlspecialchars($minDate) ?> — <?= htmlspecialchars($maxDate) ?></div>
        </div>

        <div class="form-group">
          <label for="photo">Student photo (jpg/png, max 2MB)</label>
          <input id="photo" name="photo" type="file" accept="image/png,image/jpeg">
        </div>

        <div style="display:flex;gap:8px">
          <button type="submit">Submit</button>
          <a href="view_students.php"><button type="button" class="secondary">View Students</button></a>
        </div>
      </form>
    </div>
  </main>

  <script src="script.js"></script>
</body>
</html>
