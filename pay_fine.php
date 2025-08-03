<?php
session_start();
if (!isset($_SESSION['violation_id'])) {
    header("Location: check_violation.php");
    exit();
}

// Simulate payment success (add DB logic if needed)
$paid_violation_id = $_SESSION['violation_id'];
unset($_SESSION['violation_id']); // clear session to avoid repeat payment

// Redirect to account after 3 seconds
header("refresh:3;url=user_account.php");
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Payment Successful</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #e0ffe0;
            text-align: center;
            padding-top: 100px;
        }

        h2 {
            color: #2e7d32;
        }
    </style>
</head>

<body>
    <h2>✅ Payment Successful!</h2>
    <p>You will be redirected to your account shortly...</p>
</body>

</html>