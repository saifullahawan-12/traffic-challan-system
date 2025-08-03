<?php
// You can add session_start() and fetch data like username later
// session_start();
// $username = $_SESSION['username'] ?? "User";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Account</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f4f8;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 600px;
            margin: 80px auto;
            background: white;
            border-radius: 12px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            padding: 40px;
            text-align: center;
        }

        h2 {
            color: #2c3e50;
        }

        p {
            font-size: 18px;
            color: #333;
            margin-top: 10px;
        }

        .btn {
            margin-top: 30px;
            padding: 12px 24px;
            background-color: #007acc;
            color: white;
            font-size: 16px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }

        .btn:hover {
            background-color: #005f99;
        }

        .status {
            margin-top: 20px;
            color: green;
            font-weight: bold;
            display: none;
        }
    </style>
</head>
<body>

    <div class="container">
        <h2>Welcome to Your Traffic Portal</h2>
        <p>Thank you for clearing your violation fine.</p>
        <button class="btn" onclick="showStatus()">View Payment Status</button>
        <div class="status" id="statusMsg">✅ Your payment has been processed successfully.</div>
    </div>

    <script>
        function showStatus() {
            const statusDiv = document.getElementById("statusMsg");
            statusDiv.style.display = "block";
        }
    </script>

</body>
</html>
