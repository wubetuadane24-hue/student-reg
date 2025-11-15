<?php
// db_connect.php
$DB_HOST = 'localhost';
$DB_USER = 'root';        // change if needed
$DB_PASS = '';            // change if needed
$DB_NAME = 'gondar_registration';

// Create connection
$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($conn->connect_errno) {
    die("DB Connection failed: " . $conn->connect_error);
}
$conn->set_charset('utf8mb4');
?>
