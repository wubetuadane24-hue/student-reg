<?php
require 'db_connect.php';
$id = intval($_GET['id'] ?? 0);
if(!$id) die('Missing id');

$stmt = $conn->prepare("SELECT photo FROM students WHERE id = ?");
$stmt->bind_param('i',$id);
$stmt->execute();
$stmt->bind_result($photo);
$stmt->fetch();
$stmt->close();

$del = $conn->prepare("DELETE FROM students WHERE id = ?");
$del->bind_param('i', $id);
if($del->execute()){
    if($photo){
        @unlink(__DIR__ . '/uploads/' . $photo);
    }
    header('Location: view_students.php?msg=deleted');
    exit;
} else {
    die('Delete error: ' . $conn->error);
}
?>
