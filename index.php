<?php
// Future use: session_start(); or other PHP logic
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Traffic Control System</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

    <!-- Inline CSS -->
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(to right, #e0ecf8, #f9fcff);
            color: #333;
        }

        .marquee-container {
            background-color: #007acc;
            color: white;
            padding: 10px 0;
            font-weight: 700;
            font-size: 1.2rem;
            overflow: hidden;
            white-space: nowrap;
        }

        .marquee-text {
            display: inline-block;
            padding-left: 100%;
            animation: marquee 12s linear infinite;
        }

        @keyframes marquee {
            0% {
                transform: translateX(0);
            }

            100% {
                transform: translateX(-100%);
            }
        }

        .container {
            max-width: 900px;
            margin: 40px auto 80px;
            background-color: #ffffff;
            padding: 50px 40px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        h1 {
            font-size: 40px;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 20px;
        }

        p {
            font-size: 18px;
            color: #555;
            line-height: 1.6;
        }

        .creator {
            font-weight: 600;
            font-size: 20px;
            margin-top: 15px;
            color: #007acc;
        }

        .button-group {
            margin-top: 35px;
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .btn {
            padding: 14px 28px;
            font-size: 17px;
            font-weight: 600;
            background-color: #007acc;
            color: #fff;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }

        .btn:hover {
            background-color: #005c99;
            transform: translateY(-2px);
        }

        footer {
            margin-top: 50px;
            font-size: 14px;
            color: #999;
        }

        @media (max-width: 768px) {
            .container {
                margin: 40px 20px 60px;
                padding: 30px 20px;
            }

            h1 {
                font-size: 32px;
            }

            .button-group {
                flex-direction: column;
                gap: 15px;
            }

            .btn {
                width: 100%;
            }
        }
    </style>

    <!-- JavaScript -->
    <script>
        function welcomeMessage() {
            alert("Welcome to the Traffic Violation Fine System!");
        }
    </script>
</head>

<body onload="welcomeMessage()">

    <!-- Moving marquee message -->
    <div class="marquee-container" aria-label="Important message">
        <div class="marquee-text">Follow Traffic Rules for Your Safety! &nbsp; 🚦 &nbsp; Drive Carefully &nbsp; 🚗
            &nbsp; Obey Speed Limits</div>
    </div>

    <div class="container">

        <!-- Logo removed -->
        <!-- <div class="logo-container" role="img" aria-label="Traffic Police Logo">
            <img src="1.jpg" alt="Traffic Police Logo Placeholder" />
        </div> -->

        <h1>Traffic Control System for Violation Fines</h1>
        <p>This system enables efficient tracking, management, and resolution of traffic violations and fines in a
            digital format.</p>
        <p class="creator">Developed by: <span>Saifullah Awan</span></p>

        <div class="button-group">
            <button class="btn" onclick="location.href='login.php';">Admin Login</button>
            <button class="btn" onclick="location.href='user_search.php';">User</button>
        </div>

        <footer>
            &copy; <?php echo date("Y"); ?> Traffic Fine System. All rights reserved.
        </footer>
    </div>

</body>

</html>