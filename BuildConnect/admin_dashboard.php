<?php
session_start();

// SHOW PHP ERRORS
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// DB CONNECTION
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "buildconnect";

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    die("DB Connection failed: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - BuildConnect</title>

    <!-- BOOTSTRAP -->
<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">

<style>
    body { 
        background: #f0f6ff;  /* soft blue background */
        font-family: 'Segoe UI', sans-serif;
    }

    /* SIDEBAR */
    .sidebar {
        width: 250px;
        height: 100vh;
        position: fixed;
        padding-top: 25px;
        background: linear-gradient(180deg, #0d2147, #0aa06e); 
        /* Blue → Green gradient */
        color: white;
        box-shadow: 2px 0 8px rgba(0,0,0,0.2);
    }

    .sidebar h2 {
        text-align: center;
        color: #eafff4;
        font-size: 24px;
        margin-bottom: 20px;
        font-weight: 700;
    }

    .sidebar a {
        display: block;
        padding: 12px 20px;
        margin: 5px 10px;
        border-radius: 6px;
        color: white;
        text-decoration: none;
        font-size: 15px;
        transition: 0.3s;
    }

    .sidebar a:hover {
        background: rgba(255,255,255,0.18);
        transform: translateX(5px);
    }

    .sidebar a.active {
        background: rgba(255,255,255,0.25);
        font-weight: bold;
    }

    /* CONTENT AREA */
    .content {
        margin-left: 260px;
        padding: 25px;
    }

    .section { display: none; }
    .section.active { display: block; }

    /* CARD STYLE */
    .card {
        border-radius: 10px;
        border: none;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
    }

    .table thead {
        background: #0d2147; /* Blue */
        color: white;
    }

    .btn-blue {
        background: #0d6efd;
        color: white;
    }

    .btn-green {
        background: #0aa06e;
        color: white;
    }

    .btn-blue:hover, .btn-green:hover {
        opacity: .85;
    }
    .table-container {
        background: white;
        padding: 15px;
        border-radius: 12px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        margin-bottom: 25px;
    }

    .table {
        border-radius: 10px;
        overflow: hidden;
        border: 1px solid #cfe2ff; /* soft blue outline */
    }

    .table thead {
        background: #0d2147; /* Blue header */
        color: white;
    }

    .table th {
        padding: 12px;
        font-size: 15px;
        font-weight: 600;
    }

    .table tbody tr {
        background: #f8faff; /* subtle light blue */
        transition: 0.2s;
    }

    .table tbody tr:nth-child(even) {
        background: #eef4ff; /* slightly deeper blue */
    }

    .table tbody tr:hover {
        background: #dceaff; /* hover blue */
    }

    .table td {
        padding: 12px;
        color: #00315c;
    }
</style>


</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h3 class="text-center">Admin Panel</h3>
    <hr style="background:white;">

    <a href="#" onclick="showSection('contractors')">Contractors</a>
    <a href="#" onclick="showSection('applications')">Applications</a>
    <a href="#" onclick="showSection('notifications')">Notifications</a>
    <a href="#" onclick="showSection('portfolio_updates')">Portfolio Updates</a>
    <a href="#" onclick="showSection('payments')">Payments</a>
    <a href="#" onclick="showSection('project_status')">Project Status</a>
</div>

<!-- MAIN CONTENT -->
<div class="content">

    <!-- CONTRACTORS SECTION -->
    <div id="contractors" class="section active">
        <h2>Registered Contractors</h2>

        <table class="table table-bordered table-striped">
            <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Category</th>
                <th>Experience</th>
                <th>Projects Done</th>
                <th>Available</th>
            </tr>
            </thead>

            <tbody>
            <?php
            $stmt = $conn->query("SELECT * FROM contractors ORDER BY contractor_id DESC");
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "
                <tr>
                    <td>{$row['contractor_id']}</td>
                    <td>{$row['full_name']}</td>
                    <td>{$row['email']}</td>
                    <td>{$row['phone']}</td>
                    <td>{$row['category']}</td>
                    <td>{$row['experience']} yrs</td>
                    <td>{$row['projects_done']}</td>
                    <td>{$row['is_available']}</td>
                </tr>";
            }
            ?>
            </tbody>
        </table>
    </div>

    <!-- APPLICATIONS SECTION -->
    <div id="applications" class="section active">
        <h2>Contractor Applications</h2>

        <table class="table table-bordered table-striped">
            <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Category</th>
                <th>Experience</th>
                <th>Documents</th>
                <th>Action</th>
            </tr>
            </thead>

            <tbody>
            <?php
            $stmt = $conn->query("SELECT * FROM contractor_applications ORDER BY application_id DESC");

            while ($app = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $docs = [];
                if (!empty($app['id_doc'])) {
                    $docs[] = "<a href='uploads/{$app['id_doc']}' target='_blank'>ID</a>";
                }
                if (!empty($app['permit'])) {
                    $docs[] = "<a href='uploads/{$app['permit']}' target='_blank'>Permit</a>";
                }
                if (!empty($app['kra_doc'])) {
                    $docs[] = "<a href='uploads/{$app['kra_doc']}' target='_blank'>KRA</a>";
                }
                $docLinks = $docs ? implode(' | ', $docs) : "-";

                echo "
                <tr>
                    <td>{$app['application_id']}</td>
                    <td>{$app['full_name']}</td>
                    <td>{$app['email']}</td>
                    <td>{$app['phone']}</td>
                    <td>{$app['category']}</td>
                    <td>{$app['experience']} yrs</td>
                    <td>$docLinks</td>
                    <td>
                        <a href='process_application.php?action=approve&id={$app['application_id']}'
                           class='btn btn-success btn-sm'>Approve</a>

                        <a href='process_application.php?action=reject&id={$app['application_id']}'
                           class='btn btn-danger btn-sm'>Reject</a>
                    </td>
                </tr>
            ";
            }
            ?>
            </tbody>
        </table>
    </div>

    <!-- NOTIFICATIONS SECTION -->
    <div id="notifications" class="section active">
        <h2>Notifications</h2>

        <div class="table-container">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>User Email</th>
                    <th>Role</th>
                    <th>Message</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
                </thead>

                <tbody>
                <?php
                $stmt = $conn->query("SELECT * FROM notifications ORDER BY notification_id DESC");

                while ($n = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    echo "
                    <tr>
                        <td>{$n['notification_id']}</td>
                        <td>{$n['user_email']}</td>
                        <td>{$n['role']}</td>
                        <td>{$n['message']}</td>
                        <td>{$n['status']}</td>
                        <td>{$n['created_at']}</td>
                    </tr>
                    ";
                }
                ?>
                </tbody>
            </table>
        </div>

        <div class="table-container">
            <h4>Send Message</h4>
            <form action="send_message.php" method="POST" class="row g-3">
                <div class="col-md-4">
                    <input type="email" name="recipient_email" class="form-control" placeholder="Recipient Email" required>
                </div>
                <div class="col-md-6">
                    <input type="text" name="message" class="form-control" placeholder="Type your message (e.g. contractor contact info)" required>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">Send</button>
                </div>
            </form>
        </div>
    </div>

    <div id="portfolio_updates" class="section">
        <h2>Contractor Portfolio Updates</h2>

        <div class="table-container">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                <tr>
                    <th>Update ID</th>
                    <th>Contractor ID</th>
                    <th>Full Name</th>
                    <th>Phone</th>
                    <th>Category</th>
                    <th>Experience</th>
                    <th>Projects</th>
                    <th>Profile Picture</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
                </thead>

                <tbody>
                <?php
                $conn->query("CREATE TABLE IF NOT EXISTS contractor_updates (
                    update_id INT AUTO_INCREMENT PRIMARY KEY,
                    contractor_id INT NOT NULL,
                    full_name VARCHAR(255) NULL,
                    email VARCHAR(255) NULL,
                    phone VARCHAR(100) NULL,
                    category VARCHAR(100) NULL,
                    experience INT NULL,
                    projects_done INT NULL,
                    profile_picture VARCHAR(255) NULL,
                    status VARCHAR(20) NOT NULL DEFAULT 'pending',
                    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
                $stmt = $conn->query("SELECT * FROM contractor_updates WHERE status='pending' ORDER BY created_at DESC");
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    $pic = $row['profile_picture'] ? "<img src='uploads/{$row['profile_picture']}' style='height:40px;border-radius:6px;'/>" : "-";
                    echo "
                    <tr>
                        <td>{$row['update_id']}</td>
                        <td>{$row['contractor_id']}</td>
                        <td>{$row['full_name']}</td>
                        <td>{$row['phone']}</td>
                        <td>{$row['category']}</td>
                        <td>{$row['experience']}</td>
                        <td>{$row['projects_done']}</td>
                        <td>$pic</td>
                        <td>{$row['status']}</td>
                        <td>
                            <a href='process_portfolio_update.php?action=approve&id={$row['update_id']}' class='btn btn-success btn-sm'>Approve</a>
                            <a href='process_portfolio_update.php?action=reject&id={$row['update_id']}' class='btn btn-danger btn-sm'>Reject</a>
                        </td>
                    </tr>";
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>

    <div id="payments" class="section">
        <h2>Payments</h2>

        <div class="table-container">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Booking</th>
                    <th>Client</th>
                    <th>Contractor</th>
                    <th>Amount</th>
                    <th>Type</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
                </thead>

                <tbody>
                <?php
                $pst = $conn->query("SELECT * FROM payments ORDER BY created_at DESC");
                while ($p = $pst->fetch(PDO::FETCH_ASSOC)) {
                    $btn = $p['status']==='pending' ? "<a href='admin_mark_payment.php?id={$p['payment_id']}' class='btn btn-success btn-sm'>Mark as Paid</a>" : "-";
                    echo "
                    <tr>
                        <td>{$p['payment_id']}</td>
                        <td>{$p['booking_id']}</td>
                        <td>{$p['client_email']}</td>
                        <td>{$p['contractor_email']}</td>
                        <td>{$p['amount']}</td>
                        <td>{$p['payment_type']}</td>
                        <td>{$p['status']}</td>
                        <td>$btn</td>
                    </tr>";
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>

    <div id="project_status" class="section">
        <h2>Project Status</h2>

        <div class="table-container">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                <tr>
                    <th>Booking</th>
                    <th>Stage</th>
                    <th>Total</th>
                    <th>Deposit</th>
                    <th>Balance</th>
                    <th>Updated At</th>
                    <th>Action</th>
                </tr>
                </thead>

                <tbody>
                <?php
                $sst = $conn->query("SELECT * FROM project_status ORDER BY updated_at DESC");
                while ($s = $sst->fetch(PDO::FETCH_ASSOC)) {
                    $bid = (int)$s['booking_id'];
                    $estStmt = $conn->query("SELECT estimated_amount, deposit_required, balance_amount FROM project_estimates WHERE booking_id=$bid LIMIT 1");
                    $est = $estStmt->fetch(PDO::FETCH_ASSOC);
                    $total = $est ? number_format($est['estimated_amount'],2) : '-';
                    $dep = $est ? number_format($est['deposit_required'],2) : '-';
                    $bal = $est ? number_format($est['balance_amount'],2) : '-';
                    $release = $s['project_stage']==='client_confirmed' ? "<a href='admin_release_payment.php?booking_id={$s['booking_id']}' class='btn btn-primary btn-sm'>Release Payment</a>" : "-";
                    $depPay = $conn->query("SELECT payment_id FROM payments WHERE booking_id=$bid AND payment_type='deposit' AND status='pending' ORDER BY created_at DESC LIMIT 1")->fetch(PDO::FETCH_ASSOC);
                    $finalPay = $conn->query("SELECT payment_id FROM payments WHERE booking_id=$bid AND payment_type='final' AND status='pending' ORDER BY created_at DESC LIMIT 1")->fetch(PDO::FETCH_ASSOC);
                    $markDeposit = ($s['project_stage']==='estimate_submitted' || $s['project_stage']==='waiting_for_deposit') && $depPay ? "<a href='admin_mark_payment.php?id={$depPay['payment_id']}' class='btn btn-success btn-sm'>Mark Deposit Paid</a>" : "-";
                    $markFinal = ($s['project_stage']==='waiting_final_payment') && $finalPay ? "<a href='admin_mark_payment.php?id={$finalPay['payment_id']}' class='btn btn-success btn-sm'>Mark Final Paid</a>" : "-";
                    $actionCell = $release !== "-" ? $release : ($markDeposit !== "-" ? $markDeposit : ($markFinal !== "-" ? $markFinal : "-"));
                    echo "
                    <tr>
                        <td>{$s['booking_id']}</td>
                        <td>{$s['project_stage']}</td>
                        <td>$total</td>
                        <td>$dep</td>
                        <td>$bal</td>
                        <td>{$s['updated_at']}</td>
                        <td>$actionCell</td>
                    </tr>";
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<script>
    function showSection(section) {
        document.querySelectorAll('.section').forEach(div => div.classList.remove('active'));
        document.getElementById(section).classList.add('active');
    }
</script>

</body>
</html>
