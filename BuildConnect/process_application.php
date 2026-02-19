<?php
session_start();

// SHOW ERRORS
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// DB CONNECTION
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "buildconnect";

$conn = new mysqli($host, $user, $pass, $dbname);

// CHECK CONNECTION
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// SUPPORT BOTH POST & GET
$application_id = $_POST['application_id'] ?? $_GET['id'] ?? null;
$action         = $_POST['action'] ?? $_GET['action'] ?? null;

if (!$application_id || !$action) {
    die("Invalid request: missing action or id.");
}

// APPROVE
if ($action == "approve") {

    // Fetch data
    $query = "SELECT full_name, email, password, phone, category, experience 
              FROM contractor_applications WHERE application_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $application_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $application = $result->fetch_assoc();

    if ($application) {

        // Insert into contractors
        $insert = "INSERT INTO contractors (full_name, email, password, phone, category, experience)
                   VALUES (?, ?, ?, ?, ?, ?)";
        $stmt_insert = $conn->prepare($insert);
        $stmt_insert->bind_param(
            "sssssi",
            $application['full_name'],
            $application['email'],
            $application['password'],
            $application['phone'],
            $application['category'],
            $application['experience']
        );
        $stmt_insert->execute();

        // Delete original application
        $delete = "DELETE FROM contractor_applications WHERE application_id = ?";
        $stmt_delete = $conn->prepare($delete);
        $stmt_delete->bind_param("i", $application_id);
        $stmt_delete->execute();
    }

    header("Location: admin_dashboard.php?success=approved");
    exit();
}

// REJECT
elseif ($action == "reject") {

    $delete = "DELETE FROM contractor_applications WHERE application_id = ?";
    $stmt = $conn->prepare($delete);
    $stmt->bind_param("i", $application_id);
    $stmt->execute();

    header("Location: admin_dashboard.php?success=rejected");
    exit();
}

?>
