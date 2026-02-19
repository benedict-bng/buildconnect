<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "buildconnect");
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'contractor') { header("Location: login.php"); exit(); }
$booking_id = intval($_POST['booking_id']);
$estimated_amount = floatval($_POST['estimated_amount']);
$contractor_email = $_SESSION['email'];
$deposit_required = round($estimated_amount * 0.20, 2);
$balance_amount = round($estimated_amount - $deposit_required, 2);
$stmt = $conn->prepare("INSERT INTO project_estimates (booking_id, contractor_email, estimated_amount, deposit_required, balance_amount) VALUES (?,?,?,?,?)");
$stmt->bind_param("isddd", $booking_id, $contractor_email, $estimated_amount, $deposit_required, $balance_amount);
$stmt->execute();
$conn->query("INSERT INTO project_status (booking_id, project_stage) VALUES ($booking_id, 'estimate_submitted') ON DUPLICATE KEY UPDATE project_stage='estimate_submitted', updated_at=NOW()");
$q = $conn->query("SELECT c.email AS client_email, b.work_description FROM bookings b JOIN clients c ON b.client_id=c.client_id WHERE b.booking_id=$booking_id LIMIT 1");
$r = $q->fetch_assoc();
if ($r) {
    $msg = "Estimate submitted for " . $r['work_description'] . ". Deposit required: " . number_format($deposit_required,2);
    $ins = $conn->prepare("INSERT INTO notifications (user_email, role, message, status, created_at, sender_email) VALUES (?, 'contractor', ?, 'Unread', NOW(), ?)");
    $ins->bind_param("sss", $r['client_email'], $msg, $contractor_email);
    $ins->execute();
}
header("Location: contractor_dashboard.php?tab=projects");
exit();
