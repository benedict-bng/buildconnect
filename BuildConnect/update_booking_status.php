<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "buildconnect");

if (!isset($_SESSION['contractor_id'])) {
    header("Location: login.php");
    exit();
}

$booking_id = intval($_POST['booking_id']);
$status_in = $_POST['status'];
$status = ucfirst(strtolower($status_in));

$q = $conn->prepare("SELECT b.work_description, b.client_id, c.email AS client_email 
                     FROM bookings b 
                     JOIN clients c ON b.client_id = c.client_id 
                     WHERE b.booking_id=?");
$q->bind_param("i", $booking_id);
$q->execute();
$info = $q->get_result()->fetch_assoc();

$stmt = $conn->prepare("UPDATE bookings SET status=? WHERE booking_id=?");
$stmt->bind_param("si", $status, $booking_id);
$stmt->execute();

$sender_email = $_SESSION['email'] ?? null;
if ($info && $sender_email) {
    $msg = "Your request " . $info['work_description'] . " was " . strtolower($status);
    $user_email = $info['client_email'];
    $ins = $conn->prepare("INSERT INTO notifications (user_email, role, message, status, created_at, sender_email)
                           VALUES (?, 'contractor', ?, 'Unread', NOW(), ?)");
    $ins->bind_param("sss", $user_email, $msg, $sender_email);
    $ins->execute();
}

$redirect = 'contractor_dashboard.php?tab=notifications';
header("Location: " . $redirect);
exit();
?>
