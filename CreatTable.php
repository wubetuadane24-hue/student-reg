<?php
require "db_connect.php";

$sql = "CREATE TABLE students (
  id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  student_id VARCHAR(50) NOT NULL,
  first_name VARCHAR(100) NOT NULL,
  last_name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL,
  program VARCHAR(100) NOT NULL,
  reg_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  photo VARCHAR(255)
)";
if ($conn->query($sql) === TRUE) {
    echo "Database created successfully! Now import the table (see sql_setup.sql) or run the SQL here.";
} else {
    echo "Error creating table: " . $conn->error;
}
$conn->close();
?>