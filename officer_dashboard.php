<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'officer') {
    header("Location: login.php");
    exit();
}

$officer_id = $_SESSION['user_id'];
$username = $_SESSION['username'];  // Grab username for greeting

$conn = new mysqli("localhost", "root", "", "traffic");

$message = "";

// Define violations and their fines (you can later move this to DB)
$violation_fines = [
    "Speeding" => 100.00,
    "No License" => 200.00,
    "Illegal Parking" => 50.00,
    "Running Red Light" => 150.00,
    "Seatbelt Violation" => 75.00,
    "Reckless Driving" => 250.00
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $vehicle = $_POST['vehicle_number'];
    $violator_name = $_POST['violator_name'];
    $violator_phone = $_POST['violator_phone'];
    $type = $_POST['violation_type'];
    $fine = $_POST['fine_amount'];
    $date = $_POST['violation_date'];
    $remarks = $_POST['remarks'];

    $stmt = $conn->prepare("INSERT INTO violations (vehicle_number, violator_name, violator_phone, violation_type, fine_amount, violation_date, remarks, officer_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssdssi", $vehicle, $violator_name, $violator_phone, $type, $fine, $date, $remarks, $officer_id);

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
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title>Officer Dashboard - Add Violation</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap');

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
            color: #2c3e50;
        }

        header {
            background-color: #124178;
            width: 100%;
            padding: 20px 0;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            color: #ffffff;
            text-align: center;
            margin-bottom: 30px;
        }

        header h1 {
            margin: 0;
            font-weight: 700;
            font-size: 2rem;
            letter-spacing: 1px;
        }

        header p {
            margin: 5px 0 0;
            font-weight: 400;
            font-size: 1.1rem;
            opacity: 0.85;
        }

        form {
            background: #ffffff;
            padding: 40px 50px;
            border-radius: 16px;
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.2);
            max-width: 500px;
            width: 100%;
            box-sizing: border-box;
        }

        h2 {
            margin-bottom: 30px;
            font-weight: 600;
            color: #2c3e50;
            text-align: center;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
            margin-top: 20px;
        }

        select,
        input[type="text"],
        input[type="number"],
        input[type="date"],
        input[type="tel"],
        textarea {
            width: 100%;
            padding: 12px 14px;
            font-size: 16px;
            border-radius: 8px;
            border: 1.5px solid #ccc;
            transition: border-color 0.3s ease;
            box-sizing: border-box;
        }

        select:focus,
        input[type="text"]:focus,
        input[type="number"]:focus,
        input[type="date"]:focus,
        input[type="tel"]:focus,
        textarea:focus {
            outline: none;
            border-color: #007acc;
            box-shadow: 0 0 5px #007acc;
        }

        textarea {
            resize: vertical;
            min-height: 80px;
        }

        button {
            margin-top: 30px;
            width: 100%;
            padding: 14px;
            font-size: 18px;
            font-weight: 700;
            background-color: #007acc;
            color: white;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #005b99;
        }

        .msg {
            margin-top: 20px;
            text-align: center;
            font-weight: 600;
            color: green;
        }

        .logout-btn {
            margin-top: 30px;
            text-align: center;
            width: 500px;
            max-width: 100%;
        }

        .logout-btn form button {
            background-color: #e74c3c;
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s ease;
            border: none;
            width: 100%;
        }

        .logout-btn form button:hover {
            background-color: #c0392b;
        }
    </style>
</head>

<body>

    <header>
        <h1>Officer Dashboard</h1>
        <p>Welcome, <?php echo htmlspecialchars($username); ?>. Manage traffic violations efficiently and securely.</p>
    </header>

    <form method="POST" action="officer_dashboard.php" novalidate>
        <h2>Add Traffic Violation</h2>

        <?php if ($message): ?>
            <div class="msg"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <label for="vehicle_number">Vehicle Number</label>
        <input type="text" name="vehicle_number" id="vehicle_number" placeholder="Enter Vehicle Number" required />

        <label for="violator_name">Violator Name</label>
        <input type="text" name="violator_name" id="violator_name" placeholder="Enter Violator Name" required />

        <label for="violator_phone">Violator Phone Number</label>
        <input type="tel" name="violator_phone" id="violator_phone" placeholder="Enter Phone Number"
            pattern="[0-9]{10,15}" title="Enter a valid phone number (10-15 digits)" required />

        <label for="violation_type">Violation Type</label>
        <select name="violation_type" id="violation_type" required>
            <option value="" disabled selected>Select Violation</option>
            <?php foreach ($violation_fines as $type => $fine): ?>
                <option value="<?php echo htmlspecialchars($type); ?>"><?php echo htmlspecialchars($type); ?></option>
            <?php endforeach; ?>
        </select>

        <label for="fine_amount">Fine Amount ($)</label>
        <input type="number" step="0.01" name="fine_amount" id="fine_amount" placeholder="Fine Amount" required
            readonly />

        <label for="violation_date">Violation Date</label>
        <input type="date" name="violation_date" id="violation_date" required />

        <label for="remarks">Additional Remarks</label>
        <textarea name="remarks" id="remarks" placeholder="Optional"></textarea>

        <button type="submit">Submit Violation</button>
    </form>

    <div class="logout-btn">
        <form method="POST" action="logout.php">
            <button type="submit" name="logout">Logout</button>
        </form>
    </div>

    <script>
        const violationFines = <?php echo json_encode($violation_fines); ?>;
        const violationSelect = document.getElementById('violation_type');
        const fineInput = document.getElementById('fine_amount');

        violationSelect.addEventListener('change', () => {
            const selected = violationSelect.value;
            if (violationFines.hasOwnProperty(selected)) {
                fineInput.value = violationFines[selected].toFixed(2);
            } else {
                fineInput.value = '';
            }
        });
    </script>

</body>

</html>