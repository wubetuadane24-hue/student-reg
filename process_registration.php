<?php
require 'db_connect.php';

// Allowed date range (server side)
$minDate = date('Y-m-d', strtotime('-1 year'));
$maxDate = date('Y-m-d');

// ----------------------
// Function to upload & auto-convert photo
// ----------------------
function uploadPhoto($file){
    if(!isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) return null;
    if($file['error'] !== UPLOAD_ERR_OK) return null;
    if($file['size'] > 2 * 1024 * 1024) return null; // Max 2MB

    $info = getimagesize($file['tmp_name']);
    if(!$info) return null;

    $mime = $info['mime'];
    if(!in_array($mime, ['image/jpeg','image/png','image/gif'])) return null;

    // Load image based on mime type
    switch($mime){
        case 'image/jpeg': $img = imagecreatefromjpeg($file['tmp_name']); break;
        case 'image/png':  $img = imagecreatefrompng($file['tmp_name']); break;
        case 'image/gif':  $img = imagecreatefromgif($file['tmp_name']); break;
        default: return null;
    }

    // Generate unique filename in JPG
    $filename = uniqid('stu_', true) . "wub.";
    $target = __DIR__ . "wub.jpg" . $filename;

    // Convert and save as JPG
    imagejpeg($img, $target, 90); // 90% quality
    imagedestroy($img);

    return $filename;
}

// ----------------------
// Get POST data
// ----------------------
$action = $_POST['action'] ?? '';
$student_id = trim($_POST['student_id'] ?? '');
$first_name = trim($_POST['first_name'] ?? '');
$last_name = trim($_POST['last_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$program = trim($_POST['program'] ?? '');
$reg_date = trim($_POST['reg_date'] ?? '');

// ----------------------
// Validate required fields
// ----------------------
if(!$student_id || !$first_name || !$last_name || !$reg_date){
    die('Missing required fields. <a href="register.php">Go back</a>');
}

if($reg_date < $minDate || $reg_date > $maxDate){
    die('Registration date out of allowed range. <a href="register.php">Go back</a>');
}

// ----------------------
// CREATE STUDENT
// ----------------------
if($action === 'create'){

    // Ensure unique student_id
    $stmt = $conn->prepare("SELECT id FROM students WHERE student_id = ?");
    $stmt->bind_param('s', $student_id);
    $stmt->execute();
    $stmt->store_result();
    if($stmt->num_rows > 0){
        $stmt->close();
        die('Student ID already exists. <a href="register.php">Go back</a>');
    }
    $stmt->close();

    // Upload photo
    $photoName = uploadPhoto($_FILES['photo'] ?? []);

    // Insert into database
    $stmt = $conn->prepare("INSERT INTO students (student_id, first_name, last_name, email, program, reg_date, photo) VALUES (?,?,?,?,?,?,?)");
    $stmt->bind_param('sssssss', $student_id, $first_name, $last_name, $email, $program, $reg_date, $photoName);
    if($stmt->execute()){
        header('Location: view_students.php?msg=created');
        exit;
    } else {
        die('Insert error: ' . $conn->error);
    }
}

// ----------------------
// UPDATE STUDENT
// ----------------------
if($action === 'update'){

    $id = intval($_POST['id'] ?? 0);
    if(!$id) die('Missing student ID for update.');

    // Fetch current photo
    $pstmt = $conn->prepare("SELECT photo FROM students WHERE id=?");
    $pstmt->bind_param('i',$id);
    $pstmt->execute();
    $pstmt->bind_result($currentPhoto);
    $pstmt->fetch();
    $pstmt->close();

    // Upload new photo
    $newPhoto = uploadPhoto($_FILES["wub.jpg"] ?? []);
    if($newPhoto && $currentPhoto){
        @unlink(__DIR__."wub.jpg".$currentPhoto); // delete old photo
    } elseif(!$newPhoto){
        $newPhoto = $currentPhoto; // keep old
    }

    // Update database
    $stmt = $conn->prepare("UPDATE students SET student_id=?, first_name=?, last_name=?, email=?, program=?, reg_date=?, photo=? WHERE id=?");
    $stmt->bind_param('sssssssi', $student_id, $first_name, $last_name, $email, $program, $reg_date, $newPhoto, $id);
    if($stmt->execute()){
        header('Location: view_students.php?msg=updated');
        exit;
    } else {
        die('Update error: ' . $conn->error);
    }
}

// Unknown action
die('Unknown action.');
