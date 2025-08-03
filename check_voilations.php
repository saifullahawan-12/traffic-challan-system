<?php
session_start();
$conn = new mysqli("localhost", "root", "", "traffic");

$violation = null;
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $phone = $_POST['violator_phone'];

    $stmt = $conn->prepare("SELECT id, violation_type, fine_amount FROM violations WHERE violator_phone = ? ORDER BY id DESC LIMIT 1");
    $stmt->bind_param("s", $phone);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $violation = $result->fetch_assoc();
        $_SESSION['violation_id'] = $violation['id']; // store for payment
    } else {
        $message = "No violation found for this phone number.";
    }

    $stmt->close();
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Check Violation</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f4f8;
            padding: 40px;
            text-align: center;
        }

        form, .result {
            background: white;
            padding: 30px;
            border-radius: 10px;
            max-width: 400px;
            margin: auto;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        input[type="tel"] {
            padding: 12px;
            width: 100%;
            font-size: 16px;
            margin-top: 10px;
            border-radius: 8px;
            border: 1px solid #ccc;
        }

        button {
            margin-top: 20px;
            padding: 12px 24px;
            background-color: #007acc;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background-color: #005b99;
        }

        .msg {
            margin-top: 20px;
            color: red;
        }

        .success {
            color: green;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <h2>Check Your Violation</h2>

    <form method="POST" action="check_violation.php">
        <label for="violator_phone">Enter Your Phone Number</label><br>
        <input type="tel" name="violator_phone" id="violator_phone" required pattern="[0-9]{10,15}" placeholder="Phone Number" />
        <button type="submit">Check Violation</button>
    </form>

    <?php if ($violation): ?>
            <div class="result">
                <p><strong>Violation Type:</strong> <?php echo htmlspecialchars($violation['violation_type']); ?></p>
                <p><strong>Fine Amount:</strong> $<?php echo number_format($violation['fine_amount'], 2); ?></p>
                <form method="POST" action="pay_fine.php">
                    <button type="submit">Pay Online</button>
                </form>
            </div>
    <?php elseif ($message): ?>
            <p class="msg"><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

</body>
</html>
