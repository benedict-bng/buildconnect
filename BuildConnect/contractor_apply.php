<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Become a Contractor - BuildConnect</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        body {
            font-family: "Poppins", sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 0;
        }

        /* TOP NAV */
        .navbar {
            width: 100%;
            padding: 20px 40px;
            background: linear-gradient(to right, #0a1b3c, #112a63);
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .navbar img {
            width: 35px;
        }

        .navbar h1 {
            color: white;
            font-size: 24px;
            font-weight: 700;
        }

        .navbar span {
            color: #ff8a00;
        }

        /* HEADER SECTION */
        .header {
            text-align: center;
            margin-top: 40px;
        }

        .header .icon-box {
            width: 70px;
            height: 70px;
            background: #ffe8d0;
            border-radius: 50%;
            margin: 0 auto 15px auto;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .header .icon-box i {
            font-size: 30px;
            color: #ff8a00;
        }

        .header h2 {
            font-size: 32px;
            color: #0a1b3c;
            font-weight: 700;
        }

        .header p {
            color: #6d7580;
            font-size: 16px;
            max-width: 500px;
            margin: 10px auto;
        }

        /* FORM CONTAINER */
        .form-card {
            width: 65%;
            margin: 40px auto;
            background: white;
            padding: 40px 50px;
            border-radius: 20px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.08);
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
        }

        .input-group label {
            font-weight: 600;
            margin-bottom: 5px;
            display: block;
            font-size: 15px;
        }

        .input-box {
            background: #f8f9fb;
            border: 1px solid #dde1e7;
            padding: 14px 15px;
            border-radius: 10px;
            display: flex;
            align-items: center;
        }

        .input-box i {
            font-size: 18px;
            color: #6a6f78;
            margin-right: 10px;
        }

        .input-box input {
            border: none;
            background: transparent;
            outline: none;
            font-size: 15px;
            width: 100%;
        }

        .file-label {
            margin-top: 30px;
            font-weight: 600;
            color: #0a1b3c;
        }

        .file-input {
            background: #f8f9fb;
            padding: 12px;
            border-radius: 10px;
            border: 1px solid #ccd1d9;
            margin-bottom: 15px;
        }

        .btn-submit {
            margin-top: 20px;
            padding: 15px;
            background: linear-gradient(to right, #ff8a00, #ff6600);
            color: white;
            font-size: 18px;
            border: none;
            border-radius: 10px;
            width: 100%;
            cursor: pointer;
            font-weight: bold;
        }

        .btn-submit:hover {
            opacity: 0.9;
        }

        /* RESPONSIVE */
        @media(max-width: 900px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
            .form-card {
                width: 90%;
                padding: 30px;
            }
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

<!-- TOP NAV -->
<div class="navbar">
    <span class="icon">🧱</span>
    <h1><span>BUILD</span>CONNECT</h1>
</div>
<a href="land.php" class="floating-home">
    <i class="fa fa-home"></i>
</a>

<!-- HEADER -->
<div class="header">
    <div class="icon-box">
        <i class="fa fa-briefcase"></i>
    </div>

    <h2>Become a Contractor</h2>
    <p>Join our network of verified professionals. Complete your application and our team will review it within 24–48 hours.</p>
</div>

<!-- FORM CARD -->
<div class="form-card">

    <form action="contractor_apply_process.php" method="POST" enctype="multipart/form-data">

        <div class="form-grid">

            <div class="input-group">
                <label>Full Name</label>
                <div class="input-box">
                    <i class="fa fa-user"></i>
                    <input type="text" name="full_name" placeholder="Your full name" required>
                </div>
            </div>

            <div class="input-group">
                <label>Email</label>
                <div class="input-box">
                    <i class="fa fa-envelope"></i>
                    <input type="email" name="email" placeholder="Your email" required>
                </div>
            </div>

            <div class="input-group">
                <label>Phone</label>
                <div class="input-box">
                    <i class="fa fa-phone"></i>
                    <input type="text" name="phone" placeholder="Your phone number" required>
                </div>
            </div>

            <div class="input-group">
                <label>Password</label>
                <div class="input-box">
                    <i class="fa fa-lock"></i>
                    <input type="password" name="password" placeholder="Create a password" required>
                </div>
            </div>
              
            <div class="input-group">
    <label>Confirm Password</label>
    <div class="input-box">
        <i class="fa fa-lock"></i>
        <input type="password" name="confirm_password" placeholder="Confirm your password" required>
    </div>
</div>

            <div class="input-group">
                <label>Years of Experience</label>
                <div class="input-box">
                    <i class="fa fa-clock"></i>
                    <input type="number" name="experience" placeholder="Experience in years" required>
                </div>
            </div>

            <div class="input-group">
                <label>Category</label>
                <div class="input-box">
                    <i class="fa fa-briefcase"></i>
                    <input type="text" name="category" placeholder="e.g., Electrical Contractor" required>
                </div>
            </div>

        </div>

        <br><br>

        <label class="file-label">Upload ID (PDF/JPG)</label>
        <input type="file" name="id_doc" class="file-input" required>

        <label class="file-label">Upload Business Permit</label>
        <input type="file" name="permit" class="file-input" required>
        <br>
        <label class="file-label">Upload KRA PIN Document</label>
        <input type="file" name="kra" class="file-input" required>

        <button type="submit" class="btn-submit">Submit Application</button>

        <p style="text-align:center; margin-top:15px;">
            Already have an account? <a href="landing.php" style="color:#ff6600; font-weight:bold;">Login here</a>
        </p>

    </form>

</div>

</body>
</html>
