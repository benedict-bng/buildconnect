<?php
session_start(); 
if (!isset($_SESSION['client_id']) || ($_SESSION['role'] ?? '') !== 'client') {
    header("Location: login.php");
    exit();
}
$client_id = $_SESSION['client_id'];

$conn = new mysqli("localhost", "root", "", "buildconnect");
if ($conn->connect_error) die("Connection failed");

$search = $_GET['search'] ?? '';

$sql = "SELECT contractor_id, full_name, category, experience, projects_done, profile_picture
        FROM contractors
        WHERE is_available='Yes'
        AND (full_name LIKE '%$search%' OR category LIKE '%$search%')";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
<title>BuildConnect</title>
<style>
body { font-family: Arial, sans-serif; background:#f4f6f9; margin:0; }

.header {
    padding:30px;
    background:linear-gradient(120deg,#0d2147,#0d2147);
    color:#fff;
}

.search-box {
    margin-top: 15px;
    display: flex;
    justify-content: center;
    gap: 10px;
}

.search-box input {
    width: 280px;
    padding: 10px 14px;
    border-radius: 10px;
    border: 1px solid #d1d5db;
    font-size: 14px;
}

.search-box input:focus {
    border-color: #0d2147;
    outline: none;
}


.contractor-grid {
    padding:30px;
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(280px,1fr));
    gap:20px;
}

.contractor-card {
    background:#fff;
    padding:20px;
    border-radius:14px;
    text-align:center;
    box-shadow:0 10px 20px rgba(0,0,0,0.1);
}

.contractor-card img {
    width:90px;
    height:90px;
    border-radius:50%;
    object-fit:cover;
}

.contractor-card button {
    margin-top:15px;
    width:100%;
    padding:12px;
    border:none;
    background:#0d2147;;
    color:#fff;
    border-radius:8px;
    cursor:pointer;
}

/* ===== MODAL BACKDROP ===== */
.modal {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.55);
    align-items: center;
    justify-content: center;
    z-index: 1000;
}

/* ===== MODAL BOX ===== */
.modal-content {
    background: #fff;
    width: 100%;
    max-width: 420px;
    border-radius: 14px;
    padding: 25px;
    box-shadow: 0 20px 40px rgba(0,0,0,0.2);
    animation: fadeIn 0.3s ease;
}

/* ===== CLOSE BUTTON ===== */
.modal-close {
    float: right;
    font-size: 20px;
    cursor: pointer;
    color: #888;
}

/* ===== FORM STYLES ===== */
.modal-content h2 {
    margin-bottom: 15px;
    font-size: 20px;
}

.modal-content label {
    font-weight: 600;
    display: block;
    margin-top: 15px;
}

.modal-content input,
.modal-content textarea {
    width: 100%;
    padding: 12px;
    border-radius: 8px;
    border: 1px solid #ddd;
    margin-top: 6px;
    font-size: 14px;
}

.modal-content textarea {
    resize: none;
    height: 90px;
}

.modal-content button {
    margin-top: 20px;
    width: 100%;
    padding: 12px;
    background: #2563eb;
    border: none;
    color: #fff;
    font-size: 15px;
    border-radius: 10px;
    cursor: pointer;
}

.modal-content button:hover {
    background: #1e4ed8;
}
.top-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px;
}

.notif-btn {
    background: #2563eb;
    color: #fff;
    padding: 10px 16px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: bold;
}

.notif-btn:hover {
    background: #1e4fc4;
}


/* ===== ANIMATION ===== */
@keyframes fadeIn {
    from { transform: scale(0.9); opacity: 0; }
    to { transform: scale(1); opacity: 1; }
}

</style>
</head>

<body>

<div class="header">
    <h1>ContractorHub</h1>
    <p>Find verified local contractors</p>

    <form class="search-box" method="GET">
        <input type="text" name="search" placeholder="Search contractors or category">
        <button>Search</button>
    </form>
</div>
<a href="client_notifications.php?view=notifications" class="notif-btn">
        🔔 Notifications
    </a>
<a href="client_notifications.php?view=projects" class="notif-btn" style="margin-left:10px;">
        📁 Project Updates
    </a>

<div class="contractor-grid">
<?php while($row = $result->fetch_assoc()): ?>
    <div class="contractor-card">
        <img src="uploads/<?php echo $row['profile_picture']; ?>">
        <h3><?php echo $row['full_name']; ?></h3>
        <p><?php echo $row['category']; ?></p>
        <small><?php echo $row['experience']; ?> yrs • <?php echo $row['projects_done']; ?> jobs</small>

        <button onclick="openRequestModal(<?php echo $row['contractor_id']; ?>)">
            Request Service
        </button>
    </div>
<?php endwhile; ?>
</div>

<!-- REQUEST MODAL -->
<div id="requestModal" class="modal">
    <div class="modal-content">
        <span class="modal-close" onclick="closeModal()">&times;</span>

        <h2>Request Service</h2>

         

        <form method="POST" action="submit_booking.php">
            <input type="hidden" name="client_id" value="<?php echo $client_id; ?>">
            <input type="hidden" name="contractor_id" id="contractor_id">
            <label>Location</label>
            <textarea name="location" required></textarea>
            <label>Work Description</label>
            <textarea name="work_description" required></textarea>
      
            <button type="submit">Submit Request</button>
        

    </div>
</div>


<script>
function openRequestModal(id) {
    document.getElementById('contractor_id').value = id;
    document.getElementById('requestModal').style.display = 'flex';
}

function closeModal() {
    document.getElementById('requestModal').style.display = 'none';
}
</script>


</body>
</html>
