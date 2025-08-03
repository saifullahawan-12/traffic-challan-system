<?php
$violationData = null;
$error = "";

$host = "localhost";
$dbname = "traffic";
$username = "root";
$password = "";

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $phone = trim($_POST["phone"]);

        // Select all relevant columns
        $stmt = $conn->prepare("SELECT violator_name, violator_phone, violation_type, fine_amount, violation_date FROM violations WHERE violator_phone = ?");
        $stmt->execute([$phone]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($result) {
            $violationData = $result;
        } else {
            $error = "No violations found for this phone number.";
        }
    }
} catch (PDOException $e) {
    $error = "Connection failed: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title>Check Traffic Violation</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap');

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background-color: #eef4fa;
            color: #333;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding: 50px 20px;
        }

        .container {
            background-color: #fff;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            max-width: 480px;
            width: 100%;
            padding: 40px 35px;
            text-align: center;
        }

        h2 {
            font-weight: 700;
            font-size: 2rem;
            margin-bottom: 30px;
            color: #007acc;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        form input[type="text"] {
            width: 100%;
            padding: 14px 18px;
            font-size: 1rem;
            border-radius: 8px;
            border: 1.5px solid #ccc;
            background-color: #f8faff;
            color: #333;
            margin-bottom: 25px;
            transition: border-color 0.3s ease, background-color 0.3s ease;
        }

        form input[type="text"]::placeholder {
            color: #888;
        }

        form input[type="text"]:focus {
            outline: none;
            border-color: #007acc;
            background-color: #e6f0ff;
        }

        form button[type="submit"],
        form button.pay-btn,
        .home-btn {
            background-color: #007acc;
            color: white;
            border: none;
            padding: 14px 32px;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s ease;
            letter-spacing: 0.03em;
            text-decoration: none;
            display: inline-block;
            margin-top: 20px;
        }

        form button[type="submit"]:hover,
        form button.pay-btn:hover,
        .home-btn:hover {
            background-color: #005b99;
        }

        .error {
            margin-top: 25px;
            color: #d93025;
            font-weight: 700;
            font-size: 1rem;
        }

        .result {
            margin-top: 35px;
            background-color: #f4faff;
            border-radius: 12px;
            padding: 30px 35px;
            box-shadow: 0 4px 20px rgba(0, 122, 204, 0.2);
            text-align: left;
            color: #333;
        }

        .result h3 {
            color: #007acc;
            font-weight: 700;
            font-size: 1.8rem;
            margin-bottom: 20px;
            border-bottom: 2px solid #007acc;
            padding-bottom: 8px;
        }

        .result p {
            font-size: 1.1rem;
            margin: 12px 0;
        }

        @media (max-width: 600px) {
            .container {
                padding: 30px 25px;
            }

            h2 {
                font-size: 1.6rem;
                margin-bottom: 25px;
            }

            .result h3 {
                font-size: 1.5rem;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>Check Traffic Violation</h2>
        <form method="post" autocomplete="off">
            <input type="text" name="phone" placeholder="Enter Phone Number" required
                value="<?= isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : '' ?>">
            <button type="submit">Check Violation</button>
        </form>

        <?php if ($error): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php elseif ($violationData): ?>
            <div class="result" role="region" aria-live="polite">
                <h3>Violation Details</h3>
                <p><strong>Name:</strong> <?= htmlspecialchars($violationData['violator_name']) ?></p>
                <p><strong>Phone:</strong> <?= htmlspecialchars($violationData['violator_phone']) ?></p>
                <p><strong>Violation Type:</strong> <?= htmlspecialchars($violationData['violation_type']) ?></p>
                <p><strong>Fine Amount:</strong> Rs <?= htmlspecialchars($violationData['fine_amount']) ?></p>
                <p><strong>Date:</strong> <?= htmlspecialchars($violationData['violation_date']) ?></p>

                <form action="payment_success.php" method="post">
                    <input type="hidden" name="amount" value="<?= htmlspecialchars($violationData['fine_amount']) ?>">
                    <button type="submit" class="pay-btn">Pay Online</button>
                </form>
            </div>
        <?php endif; ?>

        <!-- Back to Home Page button -->
        <a href="index.php" class="home-btn">Back to Home Page</a>
    </div>
</body>

</html>