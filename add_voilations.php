<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "traffic");

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $vehicle = $_POST['vehicle_number'];
    $driver = $_POST['driver_name'];
    $type = $_POST['violation_type'];
    $fine = $_POST['fine_amount'];
    $date = $_POST['violation_date'];
    $remarks = $_POST['remarks'];

    $stmt = $conn->prepare("INSERT INTO violations (vehicle_number, driver_name, violation_type, fine_amount, violation_date, remarks) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssiss", $vehicle, $driver, $type, $fine, $date, $remarks);

    if ($stmt->execute()) {
        $message = "Violation recorded successfully!";
    } else {
        $message = "Error: " . $conn->error;
    }
    $stmt->close();
}
$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Violation</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #eef4fa;
            padding: 40px;
        }
        form {
            background: white;
            padding: 30px;
            border-radius: 10px;
            max-width: 600px;
            margin: auto;
            box-shadow: 0 5px 12px rgba(0, 0, 0, 0.1);
        }
        input, textarea, select {
            width: 100%;
            padding: 10px;
            margin-top: 12px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        button {
            padding: 10px 20px;
            background-color: #007acc;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
        button:hover {
            background-color: #005b99;
        }
        .msg {
            text-align: center;
            font-weight: bold;
            color: green;
        }
    </style>
</head>
<body>

<form method="POST" action="add_violation.php">
    <h2>Add Traffic Violation</h2>
    <input type="text" name="vehicle_number" placeholder="Vehicle Number" required>
    <input type="text" name="driver_name" placeholder="Driver Name" required>
    <input type="text" name="violation_type" placeholder="Violation Type" required>
    <input type="number" step="0.01" name="fine_amount" placeholder="Fine Amount" required>
    <input type="date" name="violation_date" required>
    <textarea name="remarks" placeholder="Additional Remarks"></textarea>
    <button type="submit">Submit Violation</button>
    <div class="msg"><?php echo $message; ?></div>
</form>

</body>
</html>
