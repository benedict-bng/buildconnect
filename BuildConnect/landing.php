<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BuildConnect – Login</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Poppins", sans-serif;
        }

        body {
            background: #f5f7fa;
        }

        .wrapper {
            display: flex;
            height: 100vh;
        }

        /* LEFT SIDE (Login form) */
        .left {
            width: 50%;
            background: #ffffff;
            padding: 60px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .brand {
            font-size: 32px;
            font-weight: 700;
            color: #ff8a00;
            margin-bottom: 40px;
        }

        .brand span {
            color: #0c1b3b;
        }

        .left h2 {
            font-size: 32px;
            margin-bottom: 10px;
            color: #0c1b3b;
        }

        .left p {
            color: #6a6f78;
            margin-bottom: 30px;
        }

        .input-box {
            margin-bottom: 20px;
        }

        .input-box input {
            width: 100%;
            padding: 15px;
            border-radius: 8px;
            border: 1px solid #d3d7dd;
            font-size: 15px;
        }

        .btn {
            width: 100%;
            padding: 15px;
            background: linear-gradient(to right, #ff8a00, #ff6a00);
            border: none;
            border-radius: 8px;
            color: white;
            font-size: 16px;
            cursor: pointer;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .btn:hover {
            opacity: .9;
        }

        .signup {
            margin-top: 10px;
            text-align: center;
            color: #555;
        }

        .signup a {
            color: #ff8a00;
            text-decoration: none;
            font-weight: 600;
        }

        /* RIGHT SIDE (Promo section) */
        .right {
            width: 50%;
            background: #0c1b3b;
            color: white;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 40px;
            text-align: center;
        }

        .icon-box {
            margin-bottom: 20px;
        }

        .icon-box img {
            width: 80px;
            filter: brightness(200%) sepia(80%) hue-rotate(10deg) saturate(200%);
        }

        .right h1 {
            font-size: 32px;
            margin-bottom: 15px;
            font-weight: 700;
        }

        .right p {
            font-size: 18px;
            max-width: 400px;
            line-height: 1.6;
            color: #d9dce1;
        }

        @media (max-width: 850px) {
            .wrapper {
                flex-direction: column;
            }

            .left, .right {
                width: 100%;
                height: auto;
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

    <div class="wrapper">
      <a href="land.php" class="floating-home">
    <i class="fa fa-home"></i>
</a>

        <!-- LEFT SIDE -->
        <div class="left">
            <div class="brand"><span>BUILD</span>CONNECT</div>

            <h2>Welcome back</h2>
            <p>Sign in to your account to continue</p>

            <form action="login.php" method="POST">

                <div class="input-box">
                    <input type="text" name="email" placeholder="Enter your email" required>
                </div>

                <div class="input-box">
                    <input type="password" name="password" placeholder="Enter your password" required>
                </div>

                <button class="btn" type="submit">Sign In →</button>
            </form>

            <p class="signup">
                Don't have an account? <a href="signup.php">Sign up</a>
            </p>
        </div>

        <!-- RIGHT SIDE -->
        <div class="right">
            <div class="icon-box">
                <!-- Use any PNG icon you prefer -->
                <span class="icon">🧱</span>
            </div>

            <h1>Your Trusted Platform</h1>
            <p>
                Connect with verified contractors and get your projects done right.
            </p>
        </div>

    </div>

</body>
</html>
