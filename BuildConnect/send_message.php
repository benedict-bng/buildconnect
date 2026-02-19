<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "buildconnect");

if (!isset($_SESSION['role'])) {
    header("Location: login.php");
    exit();
}

$sender_role  = $_SESSION['role'];
$sender_email = '';

if ($sender_role === 'client') {
    $client_id = $_SESSION['client_id'] ?? null;
    if (!$client_id) {
        header("Location: login.php");
        exit();
    }
    $res = mysqli_query($conn, "SELECT email FROM clients WHERE client_id=$client_id LIMIT 1");
    $row = mysqli_fetch_assoc($res);
    $sender_email = $row['email'];
} else {
    $sender_email = $_SESSION['email'] ?? 'admin';
}

$recipient_email = $_POST['recipient_email'] ?? ($_POST['email'] ?? '');
$message = $_POST['message'] ?? '';

if (empty($recipient_email) || empty($message)) {
    $redirect = $_SERVER['HTTP_REFERER'] ?? 'login.php';
    header("Location: " . $redirect);
    exit();
}

$sql = "INSERT INTO notifications 
        (user_email, role, message, status, created_at, sender_email)
        VALUES 
        ('$recipient_email', '$sender_role', '$message', 'Unread', NOW(), '$sender_email')";

mysqli_query($conn, $sql);

if ($sender_role === "client") {
    $defaultRedirect = "client_notifications.php";
} elseif ($sender_role === "contractor") {
    $defaultRedirect = "contractor_dashboard.php";
} else {
    $defaultRedirect = "admin_dashboard.php";
}

$redirect = $_SERVER['HTTP_REFERER'] ?? $defaultRedirect;
header("Location: " . $redirect);
exit();
?>
