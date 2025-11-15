<?php
require 'db_connect.php';

// Get search term from URL if any
$search = $_GET['s'] ?? '';

// Base query
$q = "SELECT id, student_id, first_name, last_name, email, program, reg_date, photo FROM students";

// Add search conditions if search term exists
if ($search) {
    $q .= " WHERE student_id LIKE ? OR first_name LIKE ? OR last_name LIKE ?";
}

// Order by newest first
$q .= " ORDER BY id DESC";

// Prepare statement
$stmt = $conn->prepare($q);

// Bind parameters if searching
if ($search) {
    $like = "%$search%";
    $stmt->bind_param("sss", $like, $like, $like);
}

// Execute query
$stmt->execute();
$res = $stmt->get_result();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Manage Students</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<header class="header">
    <div class="brand">
        <h1>Manage Students</h1>
    </div>
    <nav>
        <a href="index.php">Home</a>
        <a href="register.php">Register Student</a>
    </nav>
</header>

<main class="container">
    <div class="card">
        <form method="get" style="display:flex; gap:8px; margin-bottom:12px;">
            <input type="text" name="s" placeholder="Search by ID or Name" value="<?= htmlspecialchars($search) ?>">
            <button type="submit">Search</button>
        </form>

        <table class="table">
            <thead>
            <tr>
                <th>ID</th>
                <th>Student</th>
                <th>Program</th>
                <th>Reg Date</th>
                <th>Photo</th>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php if ($res->num_rows > 0): ?>
                <?php while ($row = $res->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['student_id'] ?? '') ?></td>
                        <td>
                            <?= htmlspecialchars(($row['first_name'] ?? '') . ' ' . ($row['last_name'] ?? '')) ?>
                            <br>
                            <span class="small"><?= htmlspecialchars($row['email'] ?? '') ?></span>
                        </td>
                        <td><?= htmlspecialchars($row['program'] ?? '') ?></td>
                        <td><?= htmlspecialchars($row['reg_date'] ?? '') ?></td>
                        <td>
                            <?php if (!empty($row['photo'])): ?>
                                <img src="uploads/<?= htmlspecialchars($row['photo']) ?>" 
                                     alt="photo" 
                                     style="width:64px;height:64px;object-fit:cover;border-radius:8px">
                            <?php else: ?>
                                <div class="small">No photo</div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="edit.php?id=<?= $row['id'] ?>">Edit</a> |
                            <a href="delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Delete this student?')">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" style="text-align:center;">No students found.</td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

</body>
</html>
