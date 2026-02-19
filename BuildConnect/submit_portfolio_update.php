<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "buildconnect");
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'contractor') {
    header("Location: login.php");
    exit();
}
$contractor_id = intval($_POST['contractor_id']);
$full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
$email = mysqli_real_escape_string($conn, $_POST['email']);
$phone = mysqli_real_escape_string($conn, $_POST['phone']);
$category = mysqli_real_escape_string($conn, $_POST['category']);
$experience = intval($_POST['experience']);
$projects_done = intval($_POST['projects_done']);
$profile_picture_name = null;
if (!empty($_FILES['profile_picture']['name'])) {
    $dir = __DIR__ . "/uploads";
    if (!is_dir($dir)) { mkdir($dir, 0777, true); }
    $ext = pathinfo($_FILES['profile_picture']['name'], PATHINFO_EXTENSION);
    $profile_picture_name = "contractor_" . $contractor_id . "_" . time() . "." . $ext;
    move_uploaded_file($_FILES['profile_picture']['tmp_name'], $dir . "/" . $profile_picture_name);
}
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS contractor_updates (
    update_id INT AUTO_INCREMENT PRIMARY KEY,
    contractor_id INT NOT NULL,
    full_name VARCHAR(255) NULL,
    email VARCHAR(255) NULL,
    phone VARCHAR(100) NULL,
    category VARCHAR(100) NULL,
    experience INT NULL,
    projects_done INT NULL,
    profile_picture VARCHAR(255) NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'pending',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
$stmt = $conn->prepare("INSERT INTO contractor_updates 
    (contractor_id, full_name, email, phone, category, experience, projects_done, profile_picture, status) 
    VALUES (?,?,?,?,?,?,?,?, 'pending')");
$stmt->bind_param(
    "issssiis",
    $contractor_id,
    $full_name,
    $email,
    $phone,
    $category,
    $experience,
    $projects_done,
    $profile_picture_name
);
$stmt->execute();
header("Location: contractor_dashboard.php?portfolio=submitted");
exit();
