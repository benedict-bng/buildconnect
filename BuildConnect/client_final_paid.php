<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "buildconnect");
$booking_id = intval($_POST['booking_id']);
$client_email = $_SESSION['email'] ?? null;
$q = $conn->query("SELECT pe.balance_amount, pe.contractor_email FROM project_estimates pe WHERE pe.booking_id=$booking_id LIMIT 1");
$r = $q->fetch_assoc();
if ($r && $client_email) {
    $stmt = $conn->prepare("INSERT INTO payments (booking_id, client_email, contractor_email, amount, payment_type) VALUES (?,?,?,?, 'final')");
    $stmt->bind_param("issd", $booking_id, $client_email, $r['contractor_email'], $r['balance_amount']);
    $stmt->execute();
}
header("Location: client_notifications.php");
exit();
