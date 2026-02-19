<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "buildconnect");
$booking_id = intval($_GET['booking_id'] ?? $_POST['booking_id'] ?? 0);
if (!$booking_id) { die("Invalid"); }
$conn->query("INSERT INTO project_status (booking_id, project_stage) VALUES ($booking_id, 'admin_released_payment') ON DUPLICATE KEY UPDATE project_stage='admin_released_payment', updated_at=NOW()");
header("Location: admin_dashboard.php?release=ok");
exit();
