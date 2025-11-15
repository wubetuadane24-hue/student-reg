<?php
// index.php - Home page
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Gondar University - Online Registration (2018 EC)</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <header class="header">
    <div class="brand">
      <img src="UOG.jpg" alt="Gondar Univ Logo" onerror="this.src='https://via.placeholder.com/46'">
      <img src="regis.jpg" alt="Student">
      <div>
        <h1>Gondar University — Online Registration (2016 EC)</h1>
        <div class="small">Fast • Secure • Responsive</div>
      </div>
    </div>

    <div class="header-right">
      <nav id="navLinks" class="nav">
        <a href="index.php">Home</a>
        <a href="register.php">Register</a>
        <a href="view_students.php">Manage Students</a>
        <a href="#contact">Contact</a>
      </nav>
      <button id="mobileToggle" class="mobile-toggle" onclick="void(0)">☰</button>
    </div>
  </header>

  <main class="container">
    <div class="grid">
      <div>
        <div class="card">
          <h2>Welcome</h2>
          <p>This project demonstrates a full PHP + MySQL responsive student registration system for Gondar University. Use the <strong>Register</strong> page to add students; go to <strong>Manage Students</strong> to edit or delete entries.</p>

          <h3>Main tasks</h3>
          <ul>
            <li>Home (this page)</li>
            <li>Service/Features — Registration, Management, Contact</li>
            <li>Submit (form), Delete, Update/Modify</li>
            <li>Registration date limited to allowed range (client + server)</li>
            <li>Image upload for students & logo</li>
          </ul>
        </div>

        <div class="card" id="contact" style="margin-top:12px">
          <h3>Contact</h3>
          <p><strong>University Office</strong><br>Email: admissions@gondaruni.edu (example)<br>Phone: +251-XXX-XXXX</p>
        </div>
      </div>

      <aside>
        <div class="card">
          <h3>Quick Links</h3>
          <p class="small">Start registering students or manage existing registrations.</p>
          <p style="margin-top:12px">
            <a href="register.php"><button>Register Student</button></a>
            <a href="view_students.php"><button class="secondary">Manage Students</button></a>
          </p>
        </div>
        <div class="card" style="margin-top:12px">
          <h4>Organization Image</h4>
          <img src="UOG.jpg" alt="Org banner" style="width:100%; border-radius:8px; object-fit:cover;" onerror="this.src='https://via.placeholder.com/350x120'">
          <img src="" alt="students regisrationf">
        </div>
      </aside>
    </div>

    <div class="footer">© Gondar University — Online Registration (demo). Built for 2018 EC project.</div>
  </main>

  <script src="script.js"></script>
</body>
</html>
