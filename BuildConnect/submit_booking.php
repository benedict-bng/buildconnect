<?php
$conn = new mysqli("localhost", "root", "", "buildconnect");
if ($conn->connect_error) die("Connection failed");

$client_id = $_POST['client_id'];
$contractor_id = $_POST['contractor_id'];
$work_description = $_POST['work_description'];
$location = $_POST['location'];
$sql = "INSERT INTO bookings 
(client_id, contractor_id, booking_date, location,  work_description, status) 
VALUES (?, ?, CURDATE(), ?, ?, 'Pending')";

$stmt = $conn->prepare($sql);
$stmt->bind_param("iiss", $client_id, $contractor_id, $location, $work_description);
$stmt->execute();

header("Location: client_dashboard.php?success=1");
