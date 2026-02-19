<?php
session_start();
$conn = new mysqli("localhost", "root", "", "buildconnect");
if ($conn->connect_error) { die("Connection failed"); }
$id = intval($_GET['id'] ?? $_POST['id'] ?? 0);
$action = $_GET['action'] ?? $_POST['action'] ?? '';
if (!$id || !$action) { die("Invalid"); }
$u = $conn->prepare("SELECT * FROM contractor_updates WHERE update_id=?");
$u->bind_param("i", $id);
$u->execute();
$res = $u->get_result();
$row = $res->fetch_assoc();
if (!$row) { die("Not found"); }
if ($action === 'approve') {
    $stmt = $conn->prepare("UPDATE contractors SET full_name=?, phone=?, category=?, experience=?, projects_done=?, profile_picture=IFNULL(?, profile_picture) WHERE contractor_id=?");
    $stmt->bind_param(
        "sssissi",
        $row['full_name'],
        $row['phone'],
        $row['category'],
        $row['experience'],
        $row['projects_done'],
        $row['profile_picture'],
        $row['contractor_id']
    );
    $stmt->execute();
    $conn->query("UPDATE contractor_updates SET status='approved' WHERE update_id=".$id);
    header("Location: admin_dashboard.php?portfolio=approved");
    exit();
} elseif ($action === 'reject') {
    $conn->query("UPDATE contractor_updates SET status='rejected' WHERE update_id=".$id);
    header("Location: admin_dashboard.php?portfolio=rejected");
    exit();
}
die("Unknown action");
