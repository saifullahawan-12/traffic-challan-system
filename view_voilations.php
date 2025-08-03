<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
$conn = new mysqli("localhost", "root", "", "traffic");

$message = "";
$messageClass = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Sanitize inputs
    $vehicle = trim($_POST['vehicle_number']);
    $driver = trim($_POST['driver_name']);
    $type = trim($_POST['violation_type']);
    $fine = $_POST['fine_amount'];
    $date = $_POST['violation_date'];
    $remarks = trim($_POST['remarks']);

    // Basic validation
    if (empty($vehicle) || empty($driver) || empty($type) || empty($fine) || empty($date)) {
        $message = "Please fill in all required fields.";
        $messageClass = "error";
    } elseif (!is_numeric($fine) || $fine < 0) {
        $message = "Fine amount must be a positive number.";
        $messageClass = "error";
    } else {
        $stmt = $conn->prepare("INSERT INTO violations (vehicle_number, driver_name, violation_type, fine_amount, violation_date, remarks) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssiss", $vehicle, $driver, $type, $fine, $date, $remarks);

        if ($stmt->execute()) {
            $message = "Violation recorded successfully!";
            $messageClass = "success";
        } else {
            $message = "Error: " . $conn->error;
            $messageClass = "error";
        }
        $stmt->close();
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title>Add Violation - Traffic Fine System</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #eef4fa;
            padding: 40px 20px;
        }

        form {
            background: white;
            padding: 30px 40px;
            border-radius: 10px;
            max-width: 600px;
            margin: 40px auto;
            box-shadow: 0 5px 12px rgba(0, 0, 0, 0.1);
        }

        h2 {
            margin-bottom: 25px;
            color: #2c3e50;
            text-align: center;
        }

        input,
        textarea,
        select {
            width: 100%;
            padding: 12px 14px;
            margin-top: 12px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 16px;
            box-sizing: border-box;
            transition: border-color 0.3s;
        }

        input:focus,
        textarea:focus {
            border-color: #007acc;
            outline: none;
        }

        button {
            width: 100%;
            padding: 14px;
            background-color: #007acc;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 18px;
            font-weight: 600;
            transition: background-color 0.3s;
        }

        button:hover {
            background-color: #005b99;
        }

        .msg {
            text-align: center;
            font-weight: bold;
            padding: 12px;
            border-radius: 8px;
            margin-top: 15px;
        }

        .success {
            color: #155724;
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
        }

        .error {
            color: #721c24;
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
        }

        .nav-links {
            max-width: 600px;
            margin: 0 auto;
            padding: 0 40px;
            text-align: center;
        }

        .nav-links a {
            color: #007acc;
            text-decoration: none;
            margin: 0 10px;
            font-weight: 600;
        }

        .nav-links a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

    <form method="POST" action="add_violation.php" novalidate>
        <h2>Add Traffic Violation</h2>

        <input type="text" name="vehicle_number" placeholder="Vehicle Number" required autocomplete="off"
            value="<?php echo isset($vehicle) ? htmlspecialchars($vehicle) : '' ?>">
        <input type="text" name="driver_name" placeholder="Driver Name" required autocomplete="off"
            value="<?php echo isset($driver) ? htmlspecialchars($driver) : '' ?>">
        <input type="text" name="violation_type" placeholder="Violation Type" required autocomplete="off"
            value="<?php echo isset($type) ? htmlspecialchars($type) : '' ?>">
        <input type="number" step="0.01" name="fine_amount" placeholder="Fine Amount" required min="0"
            value="<?php echo isset($fine) ? htmlspecialchars($fine) : '' ?>">
        <input type="date" name="violation_date" required
            value="<?php echo isset($date) ? htmlspecialchars($date) : '' ?>">
        <textarea name="remarks"
            placeholder="Additional Remarks"><?php echo isset($remarks) ? htmlspecialchars($remarks) : '' ?></textarea>

        <button type="submit">Submit Violation</button>

        <?php if ($message): ?>
            <div class="msg <?php echo $messageClass; ?>"><?php echo $message; ?></div>
        <?php endif; ?>
    </form>

    <div class="nav-links">
        <a href="dashboard.php">&larr; Back to Dashboard</a> |
        <a href="view_violations.php">View Violations</a>
    </div>

</body>

</html>