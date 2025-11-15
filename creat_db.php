<?php
// create_db.php - run once, then delete for safety
$host = 'localhost';
$user = 'root';
$pass = ''; // change if you have a password
$NAME = 'gondar_registration';

$conn = new mysqli($host, $user, $pass,$NAME);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "CREATE DATABASE IF NOT EXISTS gondar_registration CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
if ($conn->query($sql) === TRUE) {
    echo "Database created successfully! Now import the table (see sql_setup.sql) or run the SQL here.";
} else {
    echo "Error creating database: " . $conn->error;
}
$conn->close();
