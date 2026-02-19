<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "buildconnect");
if (!isset($_SESSION['role']) || $_SESSION['role']!=='contractor') { header("Location: login.php"); exit(); }
$booking_id = intval($_POST['booking_id']);
$conn->query("INSERT INTO project_status (booking_id, project_stage) VALUES ($booking_id, 'completed') ON DUPLICATE KEY UPDATE project_stage='completed', updated_at=NOW()");
header("Location: contractor_dashboard.php?tab=projects");
exit();
