<?php
// DATABASE CONNECTION
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "buildconnect";

$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // VALIDATION
    if (empty($full_name) || empty($email) || empty($password) || empty($confirm_password)) {
        $message = "<div class='msg error'>All required fields must be filled.</div>";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "<div class='msg error'>Invalid email format.</div>";
    } elseif ($password !== $confirm_password) {
        $message = "<div class='msg error'>Passwords do not match.</div>";
    } else {
        // CHECK IF EMAIL EXISTS
        $check = $conn->prepare("SELECT email FROM clients WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $message = "<div class='msg error'>Email already exists. Try logging in instead.</div>";
        } else {
            // INSERT NEW CLIENT
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("INSERT INTO clients (full_name, email, password, phone) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $full_name, $email, $hashed_password, $phone);

            if ($stmt->execute()) {
                $message = "<div class='msg success'>Account created successfully! <a href='landing.php'>Login now</a>.</div>";
            } else {
                $message = "<div class='msg error'>Error creating account. Try again.</div>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sign Up - BuildConnect</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Poppins", sans-serif;
        }

        .wrapper {
            display: flex;
            height: 100vh;
            background: #f3f5f7;
        }

        /* LEFT SIDE */
        .left {
            width: 50%;
            background: #0c1b3b;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: white;
            padding: 40px;
            text-align: center;
        }

        .left img {
            width: 80px;
            margin-bottom: 20px;
            filter: brightness(200%) sepia(80%) hue-rotate(10deg) saturate(200%);
        }

        .left h1 {
            font-size: 36px;
            margin-bottom: 15px;
        }

        .left p {
            font-size: 18px;
            max-width: 420px;
            line-height: 1.6;
            color: #d4d7dd;
        }

        /* RIGHT SIDE FORM */
        .right {
            width: 50%;
            background: #ffffff;
            padding: 60px;
            overflow-y: auto;
        }

        h2 {
            font-size: 28px;
            margin-bottom: 10px;
            color: #0c1b3b;
        }

        .subtitle {
            color: #6a6f78;
            margin-bottom: 25px;
        }

        .input-group {
            margin-bottom: 20px;
        }

        label {
            font-weight: 600;
            color: #333;
            margin-bottom: 6px;
            display: block;
        }

        .input-box {
            display: flex;
            align-items: center;
            background: #f8f9fb;
            border: 1px solid #dde1e7;
            border-radius: 8px;
            padding: 12px;
        }

        .input-box input {
            width: 100%;
            border: none;
            background: transparent;
            margin-left: 10px;
            font-size: 15px;
            outline: none;
        }

        .input-box i {
            font-size: 18px;
            color: #6a6f78;
        }

        .btn {
            width: 100%;
            padding: 15px;
            border-radius: 8px;
            border: none;
            font-size: 18px;
            font-weight: bold;
            color: white;
            cursor: pointer;
            background: linear-gradient(to right, #ff8a00, #ff6600);
            margin-top: 10px;
        }

        .btn:hover {
            opacity: 0.9;
        }

        .login-link {
            text-align: center;
            margin-top: 20px;
            color: #555;
        }

        .login-link a {
            color: #ff8a00;
            text-decoration: none;
            font-weight: 600;
        }

        /* MESSAGE STYLES */
        .msg {
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 6px;
            font-size: 15px;
        }
        .msg.error {
            background: #ffe5e5;
            color: #c70000;
        }
        .msg.success {
            background: #e3ffe5;
            color: #056b1d;
        }

        @media (max-width: 850px) {
            .wrapper { flex-direction: column; }
            .left, .right { width: 100%; height: auto; }
        }
        .floating-home {
    position: fixed;
    top: 20px;
    left: 20px;
    background: #ff8a00;
    padding: 12px 16px;
    border-radius: 10px;
    color: white;
    font-size: 18px;
    text-decoration: none;
    z-index: 1000;
}

.floating-home:hover {
    background: #ff6600;
}

    </style>
</head>

<body>

<div class="wrapper">

    <!-- LEFT SIDE INFO -->
    <div class="left">
        <span class="icon">🧱</span>
        <h1>Join BuildConnect</h1>
        <p>Create your account and start connecting with professional contractors today.</p>
    </div>
    <a href="land.php" class="floating-home">
    <i class="fa fa-home"></i>
</a>


    <!-- RIGHT SIDE FORM -->
    <div class="right">

        <h2>Create Account</h2>
        <p class="subtitle">Fill in the details to get started</p>

        <?= $message ?>

        <form action="" method="POST">

            <div class="input-group">
                <label>Full Name *</label>
                <div class="input-box">
                    <i class="fa fa-user"></i>
                    <input type="text" name="full_name" placeholder="Enter your full name" required>
                </div>
            </div>

            <div class="input-group">
                <label>Email *</label>
                <div class="input-box">
                    <i class="fa fa-envelope"></i>
                    <input type="email" name="email" placeholder="Enter your email" required>
                </div>
            </div>

            <div class="input-group">
                <label>Phone (optional)</label>
                <div class="input-box">
                    <i class="fa fa-phone"></i>
                    <input type="text" name="phone" placeholder="Enter your phone number">
                </div>
            </div>

            <div class="input-group">
                <label>Password *</label>
                <div class="input-box">
                    <i class="fa fa-lock"></i>
                    <input type="password" name="password" placeholder="Create a password" required>
                </div>
            </div>

            <div class="input-group">
                <label>Confirm Password *</label>
                <div class="input-box">
                    <i class="fa fa-lock"></i>
                    <input type="password" name="confirm_password" placeholder="Confirm your password" required>
                </div>
            </div>

            <button type="submit" class="btn">Create Account →</button>

        </form>

        <p class="login-link">
            Already have an account? <a href="landing.php">Sign in</a>
        </p>

    </div>

</div>

<!-- ICONS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

</body>
</html>
