<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "buildconnect");
$booking_id = intval($_POST['booking_id']);
$conn->query("INSERT INTO project_status (booking_id, project_stage) VALUES ($booking_id, 'client_confirmed') ON DUPLICATE KEY UPDATE project_stage='client_confirmed', updated_at=NOW()");
header("Location: client_notifications.php");
exit();
