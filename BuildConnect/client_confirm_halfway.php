<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "buildconnect");
$booking_id = intval($_POST['booking_id']);
$conn->query("INSERT INTO project_status (booking_id, project_stage) VALUES ($booking_id, 'waiting_final_payment') ON DUPLICATE KEY UPDATE project_stage='waiting_final_payment', updated_at=NOW()");
header("Location: client_notifications.php");
exit();
