<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "buildconnect");

if (!isset($_SESSION['email'])) {
    header("Location: landing.php");
    exit();
}

$email = $_SESSION['email'];
$availability = $_POST['availability'];

$stmt = $conn->prepare("UPDATE contractors SET availability=? WHERE email=?");
$stmt->bind_param("ss", $availability, $email);

if ($stmt->execute()) {
    header("Location: contractor_dashboard.php#status");
} else {
    echo "Failed to update.";
}
?>
