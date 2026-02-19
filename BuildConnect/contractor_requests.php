<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "buildconnect");

if (!isset($_SESSION['contractor_id'])) {
    header("Location: login.php");
    exit();
}

$contractor_id = $_SESSION['contractor_id'];

// FETCH BOOKINGS FOR THIS CONTRACTOR
$sql = "
    SELECT b.*, c.full_name AS client_name, c.email AS client_email 
    FROM bookings b
    JOIN clients c ON b.client_id = c.client_id
    WHERE b.contractor_id = ?
    ORDER BY b.created_at DESC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $contractor_id);
$stmt->execute();
$bookings = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Service Requests</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f4f6;
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 1000px;
            margin: auto;
        }

        h2 {
            margin-bottom: 20px;
            color: #333;
        }

        .request-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 20px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.1);
        }

        .request-card h3 {
            margin: 0;
            color: #2563eb;
        }

        .info {
            margin: 10px 0;
        }

        .status {
            font-weight: bold;
            padding: 5px 10px;
            border-radius: 6px;
            display: inline-block;
        }

        .pending   { background: #fbbf24; color: #fff; }
        .accepted  { background: #10b981; color: #fff; }
        .rejected  { background: #ef4444; color: #fff; }

        .actions {
            margin-top: 15px;
        }

        button {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            margin-right: 10px;
            font-size: 14px;
        }

        .accept-btn { background: #10b981; color: white; }
        .reject-btn { background: #ef4444; color: white; }
    </style>
</head>
<body>

<div class="container">
    <h2>Service Requests</h2>

    <?php if ($bookings->num_rows == 0): ?>
        <p>No requests yet.</p>
    <?php endif; ?>

    <?php while ($row = $bookings->fetch_assoc()): ?>
        <div class="request-card">
            <h3>Request from: <?= $row['client_name']; ?></h3>

            <div class="info">
                <p><strong>Email:</strong> <?= $row['client_email']; ?></p>
                <p><strong>Location:</strong> <?= $row['location']; ?></p>
                <p><strong>Date:</strong> <?= $row['booking_date']; ?></p>
                <p><strong>Description:</strong> <?= $row['work_description']; ?></p>
                <p><strong>Status:</strong> 
                    <span class="status <?= strtolower($row['status']); ?>">
                        <?= ucfirst($row['status']); ?>
                    </span>
                </p>
            </div>

            <?php if (strtolower($row['status']) == 'pending'): ?>
                <div class="actions">
                    <form method="POST" action="update_booking_status.php" style="display:inline;">
                        <input type="hidden" name="booking_id" value="<?= $row['booking_id']; ?>">
                        <button class="accept-btn" name="status" value="accepted">Accept</button>
                    </form>

                    <form method="POST" action="update_booking_status.php" style="display:inline;">
                        <input type="hidden" name="booking_id" value="<?= $row['booking_id']; ?>">
                        <button class="reject-btn" name="status" value="rejected">Reject</button>
                    </form>
                </div>
            <?php endif; ?>

        </div>
    <?php endwhile; ?>

</div>

</body>
</html>
