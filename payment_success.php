<?php
// Future: store payment status in DB
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Payment Success</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #eaf7ea;
            text-align: center;
            padding: 80px;
        }

        .box {
            background: #fff;
            padding: 40px;
            border-radius: 10px;
            display: inline-block;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        }

        h2 {
            color: #28a745;
        }

        .button {
            display: inline-block;
            margin: 10px 10px 0 10px;
            text-decoration: none;
            color: #fff;
            background: #007acc;
            padding: 10px 20px;
            border-radius: 6px;
        }

        .button:hover {
            background: #005f99;
        }
    </style>
</head>

<body>
    <div class="box">
        <h2>Payment Successful!</h2>
        <p>Thank you for clearing your traffic violation fine.</p>
        <a class="button" href="user_search.php">Go to Your Account</a>
        <a class="button" href="index.php">Back to Home Page</a>
    </div>
</body>

</html>