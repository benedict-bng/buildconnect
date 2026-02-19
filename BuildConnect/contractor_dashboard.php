<?php
session_start();

// ----------------------
// DATABASE CONNECTION
// ----------------------
$conn = mysqli_connect("localhost", "root", "", "buildconnect");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// ----------------------
// VERIFY SESSION LOGIN
// ----------------------
if (!isset($_SESSION['email']) || !isset($_SESSION['role'])) {
    header("Location: login.php");
    exit();
}

// Must be a contractor
if ($_SESSION['role'] !== "contractor") {
    header("Location: login.php");
    exit();
}

$contractor_email = $_SESSION['email'];


// ----------------------
// CHECK IF CONTRACTOR IS APPROVED OR PENDING
// ----------------------

// 1️⃣ First check approved contractors table
$getContractor = mysqli_query($conn,
    "SELECT contractor_id FROM contractors WHERE email='$contractor_email' LIMIT 1"
);

if (mysqli_num_rows($getContractor) > 0) {
    // Approved contractor
    $row = mysqli_fetch_assoc($getContractor);
    $contractor_id = $row['contractor_id'];
    $is_pending = false;

} else {

    // 2️⃣ Check pending applications table
    $getApplicant = mysqli_query($conn,
        "SELECT application_id FROM contractor_applications WHERE email='$contractor_email' LIMIT 1"
    );

    if (mysqli_num_rows($getApplicant) > 0) {
        // Pending contractor, still allowed in dashboard
        $row = mysqli_fetch_assoc($getApplicant);
        $contractor_id = $row['application_id'];
        $is_pending = true;

    } else {
        // Not found anywhere → force logout
        session_destroy();
        header("Location: login.php");
        exit();
    }
}


// ----------------------
// FETCH NOTIFICATIONS
// ----------------------
$notifications = mysqli_query($conn, 
    "SELECT * FROM notifications 
     WHERE user_email='$contractor_email' 
     AND role='contractor'
     ORDER BY created_at DESC"
);


// ----------------------
// FETCH BOOKINGS FOR APPROVED CONTRACTORS ONLY
// ----------------------
if (!$is_pending) {
    $bookings = mysqli_query($conn, 
        "SELECT b.*, c.full_name AS client_name, c.email AS client_email
         FROM bookings b
         INNER JOIN clients c ON b.client_id = c.client_id
         WHERE b.contractor_id = $contractor_id
         ORDER BY b.created_at DESC"
    );
    $profileRes = mysqli_query($conn, "SELECT * FROM contractors WHERE contractor_id=$contractor_id LIMIT 1");
    $profile = mysqli_fetch_assoc($profileRes);
} else {
    $bookings = [];
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Contractor Dashboard</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f5f7fb;
            margin: 0;
            display: flex;
        }

        /* SIDEBAR */
        .sidebar {
            width: 250px;
            background: #0d1b2a;
            height: 100vh;
            padding: 25px;
            color: #fff;
        }
        .sidebar h2 {
            font-size: 22px;
            margin-bottom: 40px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .sidebar a {
            display: block;
            padding: 12px 15px;
            margin-bottom: 10px;
            color: #cbd5e1;
            text-decoration: none;
            border-radius: 8px;
            transition: 0.2s;
        }
        .sidebar a:hover,
        .sidebar a.active {
            background: #1b263b;
            color: #fff;
        }

        /* MAIN */
        .main {
            padding: 30px;
            width: 100%;
        }

        .section-title {
            font-size: 28px;
            margin-bottom: 5px;
            font-weight: bold;
        }
        .section-subtitle {
            color: #6b7280;
            margin-bottom: 25px;
        }

        /* NOTIFICATIONS */
        .notification-card, .booking-card {
            background: #fff;
            padding: 20px;
            margin-bottom: 15px;
            border-radius: 12px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.05);
        }
        .notif-title {
            font-weight: bold;
            font-size: 18px;
        }
        .notif-time {
            color: gray;
            font-size: 13px;
        }

        /* BOOKINGS */
        .booking-title {
            font-size: 20px;
            font-weight: bold;
        }
        .badge {
            padding: 4px 10px;
            font-size: 12px;
            border-radius: 10px;
        }
        .pending { background: #fde047; }
        .accepted { background: #4ade80; color: #fff; }
        .rejected { background: #f87171; color: #fff; }

        /* MESSAGE FORM */
        .message-box {
            background: #fff;
            padding: 20px;
            border-radius: 12px;
            width: 350px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.05);
        }
        input, textarea {
            width: 100%;
            padding: 12px;
            margin-bottom: 12px;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
        }
        button {
            width: 100%;
            padding: 12px;
            background: linear-gradient(to right, #f59e0b, #d97706);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
        }
        button:hover {
            opacity: 0.9;
        }

        .content-layout {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 25px;
        }
        .portfolio-grid {
            display: grid;
            grid-template-columns: 1fr 1.3fr;
            gap: 25px;
            align-items: start;
        }
        .card {
            background: #fff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.06);
        }
        .upload-box {
            border: 2px dashed #cbd5e1;
            border-radius: 12px;
            height: 220px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #6b7280;
        }
        .two-col {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }
        .save-btn {
            width: 100%;
            padding: 12px;
            background: linear-gradient(to right, #f59e0b, #d97706);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>⚒️ ContractPro</h2>
    <a href="#" class="active" data-section="notifications" onclick="showSection('notifications'); return false;">Notifications</a>
    <a href="#" data-section="requests" onclick="showSection('requests'); return false;">Requests</a>
    <a href="#" data-section="portfolio" onclick="showSection('portfolio'); return false;">Portfolio</a>
    <a href="#" data-section="projects" onclick="showSection('projects'); return false;">Project Updates</a>

</div>

<div class="main">
    <?php if ($is_pending): ?>
        <div class="section-title">Awaiting Admin Approval</div>
        <div class="section-subtitle">
            Your application has been received. Please wait for the admin to approve your account.
            You will be able to manage requests, portfolio, and project updates after approval.
        </div>
    <?php else: ?>
    <div id="page-title" class="section-title">Notifications</div>
    <div class="section-subtitle">Stay updated and communicate with clients</div>

    <div class="content-layout">

        <div>
            <div id="notifications-section">
            <?php while ($n = mysqli_fetch_assoc($notifications)) { ?>
                <div class="notification-card">
                    <div class="notif-title"><?php echo $n['message']; ?></div>
                    <div class="notif-time">
                        <?php echo date("M d, Y • h:i A", strtotime($n['created_at'])); ?>
                    </div>
                </div>
            <?php } ?>

            <hr><br>
            </div>

            <div id="requests-section" style="display:none;">
            <div class="section-title">Service Requests</div>

            <?php while ($b = mysqli_fetch_assoc($bookings)) { ?>
                <div class="booking-card">
                    <div class="booking-title"><?php echo $b['work_description']; ?></div>

                    <p><strong>Client:</strong> <?php echo $b['client_name']; ?>  
                    (<?php echo $b['client_email']; ?>)</p>

                    <p><strong>Location:</strong> <?php echo $b['location']; ?></p>
                    <p><strong>Booking Date:</strong> <?php echo $b['booking_date']; ?></p>

                    <span class="badge <?php echo strtolower($b['status']); ?>">
                        <?php echo ucfirst($b['status']); ?>
                    </span>

                    <?php if (strtolower($b['status']) === 'pending') { ?>
                        <div style="margin-top:12px; display:flex; gap:10px;">
                            <form method="POST" action="update_booking_status.php">
                                <input type="hidden" name="booking_id" value="<?php echo $b['booking_id']; ?>">
                                <button name="status" value="Accepted" style="background:#10b981;color:#fff;border:none;padding:10px 16px;border-radius:8px;cursor:pointer;">Accept</button>
                            </form>
                            <form method="POST" action="update_booking_status.php">
                                <input type="hidden" name="booking_id" value="<?php echo $b['booking_id']; ?>">
                                <button name="status" value="Rejected" style="background:#ef4444;color:#fff;border:none;padding:10px 16px;border-radius:8px;cursor:pointer;">Reject</button>
                            </form>
                        </div>
                    <?php } ?>
                </div>
            <?php } ?>
            </div>

            <div id="portfolio-section" style="display:none;">
                <div class="section-title">Portfolio</div>
                <div class="portfolio-grid">
                    <div class="card">
                        <div class="upload-box">
                            <?php if (!empty($profile['profile_picture'])) { ?>
                                <img src="uploads/<?php echo $profile['profile_picture']; ?>" style="max-height:200px; border-radius:8px;">
                            <?php } else { ?>
                                Upload
                            <?php } ?>
                        </div>
                        <h3 style="margin-top:12px;"><?php echo $profile['full_name'] ?? ''; ?></h3>
                        <div><?php echo $profile['category'] ?? ''; ?></div>
                        <div style="margin-top:8px;"><span class="badge accepted"><?php echo $profile['experience'] ?? 0; ?> yrs</span></div>
                    </div>
                    <div class="card">
                        <form action="submit_portfolio_update.php" method="POST" enctype="multipart/form-data">
                            <div class="two-col">
                                <div>
                                    <label>Full Name</label>
                                    <input type="text" name="full_name" value="<?php echo $profile['full_name'] ?? ''; ?>" required>
                                </div>
                                <div>
                                    <label>Email</label>
                                    <input type="email" name="email" value="<?php echo $profile['email'] ?? $contractor_email; ?>" readonly>
                                </div>
                            </div>
                            <div class="two-col">
                                <div>
                                    <label>Phone</label>
                                    <input type="text" name="phone" value="<?php echo $profile['phone'] ?? ''; ?>" required>
                                </div>
                                <div>
                                    <label>Specialty</label>
                                    <input type="text" name="category" value="<?php echo $profile['category'] ?? ''; ?>" required>
                                </div>
                            </div>
                            <div class="two-col">
                                <div>
                                    <label>Experience (yrs)</label>
                                    <input type="number" name="experience" value="<?php echo $profile['experience'] ?? 0; ?>" min="0" required>
                                </div>
                                <div>
                                    <label>Projects Done</label>
                                    <input type="number" name="projects_done" value="<?php echo $profile['projects_done'] ?? 0; ?>" min="0" required>
                                </div>
                            </div>
                            <div style="margin-top:12px;">
                                <label>Profile Picture</label>
                                <input type="file" name="profile_picture" accept="image/*">
                            </div>
                            <input type="hidden" name="contractor_id" value="<?php echo $contractor_id; ?>">
                            <button type="submit" class="save-btn" style="margin-top:12px;">Save Changes</button>
                        </form>
                    </div>
                </div>
            </div>

            <div id="projects-section" style="display:none;">
                <div class="section-title">Project Updates</div>
                <?php
                if (!$is_pending) {
                    $projBookings = mysqli_query($conn,
                        "SELECT b.booking_id, b.work_description, b.location, b.booking_date, b.status, c.email AS client_email
                         FROM bookings b
                         JOIN clients c ON b.client_id=c.client_id
                         WHERE b.contractor_id=$contractor_id
                         ORDER BY b.created_at DESC"
                    );
                    while ($pb = mysqli_fetch_assoc($projBookings)) {
                        $bid = intval($pb['booking_id']);
                        $est = mysqli_query($conn, "SELECT * FROM project_estimates WHERE booking_id=$bid LIMIT 1");
                        $estRow = mysqli_fetch_assoc($est);
                        $stageRes = mysqli_query($conn, "SELECT project_stage FROM project_status WHERE booking_id=$bid LIMIT 1");
                        $stageRow = mysqli_fetch_assoc($stageRes);
                        $stage = $stageRow['project_stage'] ?? strtolower($pb['status'])==='accepted' ? 'accepted' : 'requested';
                        ?>
                        <div class="booking-card">
                            <div class="booking-title"><?php echo $pb['work_description']; ?></div>
                            <p><strong>Stage:</strong> <?php echo $stage; ?></p>
                            <?php if (!$estRow && strtolower($pb['status'])==='accepted') { ?>
                                <form method="POST" action="submit_estimate.php" style="margin-top:10px;">
                                    <input type="hidden" name="booking_id" value="<?php echo $bid; ?>">
                                    <input type="number" step="0.01" name="estimated_amount" placeholder="Estimated Amount" required>
                                    <button type="submit">Submit Estimate</button>
                                </form>
                            <?php } else if ($estRow) { ?>
                                <p><strong>Estimate:</strong> <?php echo number_format($estRow['estimated_amount'],2); ?></p>
                                <p><strong>Deposit:</strong> <?php echo number_format($estRow['deposit_required'],2); ?></p>
                                <p><strong>Balance:</strong> <?php echo number_format($estRow['balance_amount'],2); ?></p>
                                <form method="POST" action="contractor_add_update.php" style="margin-top:10px;">
                                    <input type="hidden" name="booking_id" value="<?php echo $bid; ?>">
                                    <input type="text" name="update_title" placeholder="Update Title" required>
                                    <textarea name="update_description" placeholder="Describe progress..." required></textarea>
                                    <input type="number" name="progress_percentage" min="0" max="100" placeholder="Progress %" required>
                                    <button type="submit">Add Update</button>
                                </form>
                                <form method="POST" action="contractor_mark_completed.php" style="margin-top:10px;">
                                    <input type="hidden" name="booking_id" value="<?php echo $bid; ?>">
                                    <button type="submit">Mark Completed</button>
                                </form>
                            <?php } ?>
                        </div>
                        <?php
                    }
                }
                ?>
            </div>
        </div>

        <div class="message-box">
            <h3>Send Message</h3>
            <form action="send_message.php" method="POST">
                <input type="email" name="recipient_email" placeholder="Recipient Email" required>
                <textarea name="message" placeholder="Type your message here..." rows="6" required></textarea>
                <button type="submit">Send Message</button>
            </form>
        </div>

    </div>
    <?php endif; ?>
</div>

<script>
function getParam(name) {
    var params = new URLSearchParams(window.location.search);
    return params.get(name);
}
function showSection(name) {
    var notif = document.getElementById('notifications-section');
    var req = document.getElementById('requests-section');
    var port = document.getElementById('portfolio-section');
    var proj = document.getElementById('projects-section');
    var title = document.getElementById('page-title');
    if (!notif || !req || !port || !proj || !title) return;
    notif.style.display = name === 'notifications' ? 'block' : 'none';
    req.style.display = name === 'requests' ? 'block' : 'none';
    port.style.display = name === 'portfolio' ? 'block' : 'none';
    proj.style.display = name === 'projects' ? 'block' : 'none';
    title.textContent = name === 'notifications' ? 'Notifications' : 'Service Requests';
    var links = document.querySelectorAll('.sidebar a[data-section]');
    links.forEach(function(a){
        a.classList.remove('active');
        if (a.getAttribute('data-section') === name) a.classList.add('active');
    });
    if (name === 'portfolio') title.textContent = 'Portfolio';
    if (name === 'projects') title.textContent = 'Project Updates';
}
// Initial tab selection
var initialTab = getParam('tab') || 'notifications';
showSection(initialTab);
</script>

</body>
</html>
