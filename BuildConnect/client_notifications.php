<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "buildconnect");

if (!isset($_SESSION['role'])) {
    header("Location: login.php");
    exit();
}

$viewer_role = $_SESSION['role'];
$showBookings = false;

if ($viewer_role === 'client') {
    if (!isset($_SESSION['client_id'])) {
        header("Location: login.php");
        exit();
    }
    $client_id = $_SESSION['client_id'];
    $clientRes = mysqli_query($conn, "SELECT email, full_name FROM clients WHERE client_id=$client_id LIMIT 1");
    $clientRow = mysqli_fetch_assoc($clientRes);
    $client_email = $clientRow['email'];
    $showBookings = true;
} else {
    if (!isset($_SESSION['email'])) {
        header("Location: login.php");
        exit();
    }
    $client_email = $_SESSION['email'];
    $tryClient = mysqli_query($conn, "SELECT client_id FROM clients WHERE email='$client_email' LIMIT 1");
    if ($tryClient && mysqli_num_rows($tryClient) === 1) {
        $rowC = mysqli_fetch_assoc($tryClient);
        $client_id = $rowC['client_id'];
        $showBookings = true;
    }
}

// Fetch client notifications
$notifications = mysqli_query($conn,
    "SELECT * FROM notifications 
     WHERE user_email='$client_email' 
     ORDER BY created_at DESC"
);
$view = isset($_GET['view']) ? $_GET['view'] : 'projects';

if ($showBookings) {
    $bookings = mysqli_query($conn,
        "SELECT b.*, ct.full_name AS contractor_name, ct.email AS contractor_email
         FROM bookings b
         LEFT JOIN contractors ct ON b.contractor_id = ct.contractor_id
         WHERE b.client_id=$client_id
         ORDER BY b.created_at DESC"
    );
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Your Notifications</title>
<style>
body {
    font-family: Arial;
    background: #f2f2f2;
    padding: 20px;
}

.back-btn {
    background: #444;
    padding: 10px 14px;
    border-radius: 6px;
    text-decoration: none;
    color: white;
}

.section-title {
    margin-top: 10px;
    margin-bottom: 10px;
    font-size: 22px;
    font-weight: 700;
}

.grid { display: grid; gap: 20px; align-items: start; }
.two-cols { grid-template-columns: 2fr 1fr; }
.single-col { grid-template-columns: 1fr; }

.table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    border-radius: 8px;
    overflow: hidden;
}
.table th, .table td {
    padding: 10px;
    border-bottom: 1px solid #e5e7eb;
    font-size: 14px;
}
.table th {
    background: #f3f4f6;
    text-align: left;
}
.badge {
    display: inline-block;
    padding: 4px 10px;
    border-radius: 10px;
    font-size: 12px;
}
.pending { background: #fbbf24; color: #fff; }
.accepted { background: #10b981; color: #fff; }
.rejected { background: #ef4444; color: #fff; }

.notif-card {
    background: white;
    padding: 15px;
    margin-top: 15px;
    border-radius: 8px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
}

.notif-card p {
    margin: 5px 0;
}

.reply-form {
    margin-top: 10px;
    display: grid;
    grid-template-columns: 1fr auto;
    gap: 10px;
}

.message-box {
    background: #fff;
    padding: 20px;
    margin-top: 25px;
    border-radius: 8px;
}

.message-box input,
.message-box textarea {
    width: 100%;
    padding: 10px;
    margin-top: 8px;
    border-radius: 6px;
    border: 1px solid #ccc;
}

.message-box button {
    background: #2563eb;
    color: #fff;
    padding: 10px 14px;
    border-radius: 6px;
    margin-top: 10px;
    border: none;
}

</style>
</head>

<body>

<a href="client_dashboard.php" class="back-btn">⬅ Back to Dashboard</a>

<div class="grid <?php echo $view==='projects' ? 'single-col' : 'two-cols'; ?>">
    <?php if ($view==='projects'): ?>
    <div>
        <?php if ($showBookings): ?>
            <div class="section-title">Your Requests</div>
            <table class="table">
                <thead>
                    <tr>
                        <th>booking_id</th>
                        <th>client_id</th>
                        <th>contractor_id</th>
                        <th>booking_date</th>
                        <th>location</th>
                        <th>work_description</th>
                        <th>status</th>
                        <th>created_at</th>
                        <th>estimated_amount</th>
                        <th>deposit_required</th>
                        <th>balance_amount</th>
                        <th>actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($b = mysqli_fetch_assoc($bookings)): ?>
                    <?php
                        $bid = intval($b['booking_id']);
                        $est = mysqli_query($conn, "SELECT * FROM project_estimates WHERE booking_id=$bid LIMIT 1");
                        $estRow = mysqli_fetch_assoc($est);
                        $stageRes = mysqli_query($conn, "SELECT project_stage FROM project_status WHERE booking_id=$bid LIMIT 1");
                        $stageRow = mysqli_fetch_assoc($stageRes);
                        $stage = $stageRow['project_stage'] ?? 'requested';
                    ?>
                    <tr>
                        <td><?php echo $b['booking_id']; ?></td>
                        <td><?php echo $b['client_id']; ?></td>
                        <td><?php echo $b['contractor_id']; ?></td>
                        <td><?php echo $b['booking_date']; ?></td>
                        <td><?php echo $b['location']; ?></td>
                        <td><?php echo $b['work_description']; ?></td>
                        <td>
                            <span class="badge <?php echo strtolower($b['status']); ?>"><?php echo ucfirst($b['status']); ?></span>
                        </td>
                        <td><?php echo $b['created_at']; ?></td>
                        <td><?php echo $estRow ? number_format($estRow['estimated_amount'],2) : '-'; ?></td>
                        <td><?php echo $estRow ? number_format($estRow['deposit_required'],2) : '-'; ?></td>
                        <td><?php echo $estRow ? number_format($estRow['balance_amount'],2) : '-'; ?></td>
                        <td>
                            <?php if ($estRow && ($stage==='estimate_submitted' || $stage==='waiting_for_deposit')) { ?>
                                <div style="margin-bottom:6px;">
                                    You are required to pay a deposit of 
                                    <strong><?php echo number_format($estRow['deposit_required'],2); ?></strong>
                                    for the work to start. After paying, click below so admin can mark it as paid.<br>
                                    ESCROW ACCOUNT - PAYBILL(876654), MPESA, BuildConnect Ltd.
                                </div>
                                <form action="client_deposit_paid.php" method="POST">
                                    <input type="hidden" name="booking_id" value="<?php echo $bid; ?>">
                                    <button type="submit">I HAVE PAID THE DEPOSIT</button>
                                </form>
                            <?php } ?>
                            <?php if ($stage==='halfway_done') { ?>
                                <form action="client_confirm_halfway.php" method="POST" style="margin-top:6px;">
                                    <input type="hidden" name="booking_id" value="<?php echo $bid; ?>">
                                    <button type="submit">Confirm Halfway Done</button>
                                </form>
                            <?php } ?>
                            <?php if ($estRow && $stage==='waiting_final_payment') { ?>
                                <div style="margin-bottom:6px;">
                                    Final amount required: 
                                    <strong><?php echo number_format($estRow['balance_amount'],2); ?></strong>.
                                    After paying, click below so admin can mark it as paid.
                                    ESCROW ACCOUNT - PAYBILL(876654), MPESA, BuildConnect Ltd.
                                </div>
                                <form action="client_final_paid.php" method="POST" style="margin-top:6px;">
                                    <input type="hidden" name="booking_id" value="<?php echo $bid; ?>">
                                    <button type="submit">I HAVE PAID THE FINAL AMOUNT</button>
                                </form>
                            <?php } ?>
                            <?php if ($stage==='completed') { ?>
                                <form action="client_confirm_completed.php" method="POST" style="margin-top:6px;">
                                    <input type="hidden" name="booking_id" value="<?php echo $bid; ?>">
                                    <button type="submit">Confirm Completion</button>
                                </form>
                            <?php } ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
                <?php if ($bookings && mysqli_num_rows($bookings) === 0): ?>
                    <tr><td colspan="8">No bookings yet.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
    <?php else: ?>
    <div>
        <div class="section-title">Your Notifications</div>

        <table class="table">
            <thead>
                <tr>
                    <th>notification_id</th>
                    <th>user_email</th>
                    <th>role</th>
                    <th>message</th>
                    <th>status</th>
                    <th>created_at</th>
                    <th>sender_email</th>
                </tr>
            </thead>
            <tbody>
            <?php while ($row = mysqli_fetch_assoc($notifications)): ?>
                <tr>
                    <td><?php echo $row['notification_id']; ?></td>
                    <td><?php echo $row['user_email']; ?></td>
                    <td><?php echo $row['role']; ?></td>
                    <td><?php echo $row['message']; ?></td>
                    <td><?php echo ucfirst($row['status']); ?></td>
                    <td><?php echo $row['created_at']; ?></td>
                    <td><?php echo $row['sender_email']; ?></td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>

<!-- SEND MESSAGE BOX -->
<div class="message-box">
    <h3>Send Message</h3>

    <form action="send_message.php" method="POST">
        <input type="email" name="recipient_email" placeholder="Recipient Email" required>
        <textarea name="message" placeholder="Type your message..." required></textarea>
        <button type="submit">Send Message</button>
    </form>
</div>
    </div>
    <?php endif; ?>
</div>

</body>
</html>
