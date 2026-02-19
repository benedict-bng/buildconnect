<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "buildconnect");
$payment_id = intval($_GET['id'] ?? $_POST['id'] ?? 0);
if (!$payment_id) { die("Invalid"); }
$admin_email = $_SESSION['email'] ?? 'admin';
$p = $conn->query("SELECT booking_id, payment_type FROM payments WHERE payment_id=$payment_id LIMIT 1");
$row = $p->fetch_assoc();
if (!$row) { die("Not found"); }
$stmt = $conn->prepare("UPDATE payments SET status='paid', admin_verified_by=?, verified_at=NOW() WHERE payment_id=?");
$stmt->bind_param("si", $admin_email, $payment_id);
$stmt->execute();
$stage = $row['payment_type'] === 'deposit' ? 'deposit_paid' : 'final_paid';
$conn->query("INSERT INTO project_status (booking_id, project_stage) VALUES ({$row['booking_id']}, '$stage') ON DUPLICATE KEY UPDATE project_stage='$stage', updated_at=NOW()");
header("Location: admin_dashboard.php?payments=updated");
exit();
