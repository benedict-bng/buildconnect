<?php
session_start();

$conn = new mysqli("localhost", "root", "", "buildconnect");
if ($conn->connect_error) {
    die("Connection failed");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = $_POST['email'];
    $password = $_POST['password'];

    /* =======================
       1. CLIENT LOGIN
       ======================= */
    $client = $conn->prepare("SELECT * FROM clients WHERE email=?");
    $client->bind_param("s", $email);
    $client->execute();
    $clientResult = $client->get_result();

    if ($clientResult->num_rows === 1) {
        $row = $clientResult->fetch_assoc();

        
        if (password_verify($password, $row['password'])) {

            $_SESSION['client_id'] = $row['client_id'];
            $_SESSION['role'] = 'client';
            header("Location: client_dashboard.php");
            exit();
        }
    }

    /* =======================
       2. CONTRACTOR LOGIN
       ======================= */
   // CONTRACTOR LOGIN (MAIN CONTRACTORS TABLE)
$contractorStmt = $conn->prepare("SELECT * FROM contractors WHERE email=?");
$contractorStmt->bind_param("s", $email);
$contractorStmt->execute();
$contractorResult = $contractorStmt->get_result();

if ($contractorResult->num_rows === 1) {
    $row = $contractorResult->fetch_assoc();

    if (password_verify($password, $row['password'])) {

        // SESSION VALUES
        $_SESSION['email'] = $row['email'];
        $_SESSION['contractor_id'] = $row['contractor_id'];
        $_SESSION['role'] = 'contractor';

        header("Location: contractor_dashboard.php");
        exit();
    }
}


$applicationStmt = $conn->prepare("SELECT * FROM contractor_applications WHERE email=?");
$applicationStmt->bind_param("s", $email);
$applicationStmt->execute();
$applicationResult = $applicationStmt->get_result();

if ($applicationResult->num_rows === 1) {
    $row = $applicationResult->fetch_assoc();

    if (password_verify($password, $row['password'])) {

        // SESSION VALUES
        $_SESSION['email'] = $row['email'];
        $_SESSION['application_id'] = $row['application_id'];
        $_SESSION['role'] = 'contractor';

        header("Location: contractor_dashboard.php");
        exit();
    }
}

    /* =======================
       3. ADMIN LOGIN
       ======================= */
    $admin = $conn->prepare("SELECT * FROM admins WHERE email=? AND password=?");
    $admin->bind_param("ss", $email, $password);
    $admin->execute();
    $adminResult = $admin->get_result();

    if ($adminResult->num_rows === 1) {
        $adminRow = $adminResult->fetch_assoc();
        $_SESSION['role'] = 'admin';
        $_SESSION['email'] = $adminRow['email'];
        header("Location: admin_dashboard.php");
        exit();
    }

    echo "<script>alert('Invalid login details'); window.location='landing.php';</script>";
}
?>
