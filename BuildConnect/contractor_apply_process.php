<?php
// DB CONNECTION
$conn = mysqli_connect("localhost", "root", "", "buildconnect");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// CHECK IF FORM SUBMITTED
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // SANITIZE INPUTS
    $full_name  = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email      = mysqli_real_escape_string($conn, $_POST['email']);
    $phone      = mysqli_real_escape_string($conn, $_POST['phone']);
    $experience = (int) $_POST['experience'];
    $category   = mysqli_real_escape_string($conn, $_POST['category']);
    $password   = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // STATUS
    $status = "pending";

    // UPLOAD DIRECTORY
    $uploadDir = "uploads/";

    // FILE NAMES
    $time = time();

    $idFileName     = $time . "_id_" . basename($_FILES["id_doc"]["name"]);
    $permitFileName = $time . "_permit_" . basename($_FILES["permit"]["name"]);
    $kraFileName    = $time . "_kra_" . basename($_FILES["kra"]["name"]);

    $idPath     = $uploadDir . $idFileName;
    $permitPath = $uploadDir . $permitFileName;
    $kraPath    = $uploadDir . $kraFileName;

    // MOVE FILES
    if (
        move_uploaded_file($_FILES["id_doc"]["tmp_name"], $idPath) &&
        move_uploaded_file($_FILES["permit"]["tmp_name"], $permitPath) &&
        move_uploaded_file($_FILES["kra"]["tmp_name"], $kraPath)
    ) {

        // INSERT INTO DATABASE (NO SCORE COLUMN)
        $sql = "INSERT INTO contractor_applications
        (full_name, email, phone, experience, category, id_doc, permit, kra_doc, status, password)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "sssissssss",
            $full_name,
            $email,
            $phone,
            $experience,
            $category,
            $idFileName,
            $permitFileName,
            $kraFileName,
            $status,
            $password
        );

        if (mysqli_stmt_execute($stmt)) {
            echo "<script>
                alert('Application submitted successfully. Please wait for admin approval.');
                window.location.href = 'landing.php';
            </script>";
        } else {
            echo "Database Error: " . mysqli_error($conn);
        }

        mysqli_stmt_close($stmt);

    } else {
        echo "File upload failed. Please try again.";
    }
}

mysqli_close($conn);
?>
