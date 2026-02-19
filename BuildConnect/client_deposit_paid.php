<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "buildconnect");
if (!isset($_SESSION['role'])) { header("Location: login.php"); exit(); }
$booking_id = intval($_POST['booking_id']);
$client_email = $_SESSION['email'] ?? null;
$q = $conn->query("SELECT pe.deposit_required, pe.contractor_email FROM project_estimates pe WHERE pe.booking_id=$booking_id LIMIT 1");
$r = $q->fetch_assoc();
if ($r && $client_email) {
    $stmt = $conn->prepare("INSERT INTO payments (booking_id, client_email, contractor_email, amount, payment_type) VALUES (?,?,?,?, 'deposit')");
    $stmt->bind_param("issd", $booking_id, $client_email, $r['contractor_email'], $r['deposit_required']);
    $stmt->execute();
    $conn->query("INSERT INTO project_status (booking_id, project_stage) VALUES ($booking_id, 'waiting_for_deposit') ON DUPLICATE KEY UPDATE project_stage='waiting_for_deposit', updated_at=NOW()");
}
header("Location: client_notifications.php");
exit();
