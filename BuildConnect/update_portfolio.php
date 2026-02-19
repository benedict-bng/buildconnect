<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "buildconnect");

if (!isset($_SESSION['email'])) {
    header("Location: landing.php");
    exit();
}

$email = $_SESSION['email'];

/* ------------------- UPDATE BASIC INPUTS --------------------- */
$category = $_POST['category'];
$experience = $_POST['experience'];
$projects_done = $_POST['projects_done'];

/* ------------------- FILE UPLOAD HANDLING -------------------- */

$imageName = null;

if (!empty($_FILES['profile_picture']['name'])) {
    $targetDir = "uploads/";
    $imageName = time() . "_" . basename($_FILES["profile_picture"]["name"]);
    $targetFile = $targetDir . $imageName;
    move_uploaded_file($_FILES["profile_picture"]["tmp_name"], $targetFile);

    // Update with image
    $stmt = $conn->prepare("
        UPDATE contractors
        SET category=?, experience=?, projects_done=?, profile_picture=?
        WHERE email=?
    ");
    $stmt->bind_param("siiss", $category, $experience, $projects_done, $imageName, $email);

} else {
    // Update without image
    $stmt = $conn->prepare("
        UPDATE contractors
        SET category=?, experience=?, projects_done=?
        WHERE email=?
    ");
    $stmt->bind_param("siis", $category, $experience, $projects_done, $email);
}

if ($stmt->execute()) {
    header("Location: contractor_dashboard.php#editProfile");
    exit();
} else {
    echo "Error updating profile.";
}
?>
