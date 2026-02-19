<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "buildconnect");
if (!isset($_SESSION['role']) || $_SESSION['role']!=='contractor') { header("Location: login.php"); exit(); }
$booking_id = intval($_POST['booking_id']);
$contractor_email = $_SESSION['email'];
$title = mysqli_real_escape_string($conn, $_POST['update_title']);
$desc = mysqli_real_escape_string($conn, $_POST['update_description']);
$progress = intval($_POST['progress_percentage']);
$stmt = $conn->prepare("INSERT INTO project_updates (booking_id, contractor_email, update_title, update_description, progress_percentage) VALUES (?,?,?,?,?)");
$stmt->bind_param("isssi", $booking_id, $contractor_email, $title, $desc, $progress);
$stmt->execute();
$stage = $progress >= 50 ? 'halfway_done' : 'in_progress';
$conn->query("INSERT INTO project_status (booking_id, project_stage) VALUES ($booking_id, '$stage') ON DUPLICATE KEY UPDATE project_stage='$stage', updated_at=NOW()");
$q = $conn->query("SELECT c.email AS client_email FROM bookings b JOIN clients c ON b.client_id=c.client_id WHERE b.booking_id=$booking_id LIMIT 1");
$r = $q->fetch_assoc();
if ($r) {
    $msg = $progress >= 50 ? "Project halfway done. Please confirm." : "Project update: " . $title;
    $ins = $conn->prepare("INSERT INTO notifications (user_email, role, message, status, created_at, sender_email) VALUES (?, 'contractor', ?, 'Unread', NOW(), ?)");
    $ins->bind_param("sss", $r['client_email'], $msg, $contractor_email);
    $ins->execute();
}
header("Location: contractor_dashboard.php?tab=projects");
exit();
