<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "traffic");

$result = $conn->query("SELECT v.*, u.username as officer_name FROM violations v LEFT JOIN users u ON v.officer_id = u.id ORDER BY v.violation_date DESC");
?>

<!DOCTYPE html>
<html>

<head>
    <title>Admin Dashboard - View Violations</title>
    <style>
        body {
            font-family: Arial;
            background: #eef4fa;
            padding: 40px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            background: white;
            box-shadow: 0 5px 12px rgba(0, 0, 0, 0.1);
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
        }

        th {
            background: #007acc;
            color: white;
        }

        tr:nth-child(even) {
            background: #f2f2f2;
        }

        h1 {
            margin-bottom: 20px;
        }

        .logout-btn {
            margin-top: 20px;
        }

        button.logout {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
        }

        button.logout:hover {
            background: #c0392b;
        }
    </style>
</head>

<body>

    <h1>All Violations</h1>

    <table>
        <tr>
            <th>ID</th>
            <th>Vehicle Number</th>
            <th>Violation Type</th>
            <th>Fine Amount</th>
            <th>Date</th>
            <th>Remarks</th>
            <th>Officer</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['id']); ?></td>
                <td><?php echo htmlspecialchars($row['vehicle_number']); ?></td>
                <td><?php echo htmlspecialchars($row['violation_type']); ?></td>
                <td><?php echo htmlspecialchars($row['fine_amount']); ?></td>
                <td><?php echo htmlspecialchars($row['violation_date']); ?></td>
                <td><?php echo htmlspecialchars($row['remarks']); ?></td>
                <td><?php echo htmlspecialchars($row['officer_name'] ?? 'Unknown'); ?></td>
            </tr>
        <?php endwhile; ?>
    </table>

    <div class="logout-btn">
        <form method="POST" action="logout.php">
            <button class="logout" type="submit" name="logout">Logout</button>
        </form>
    </div>

</body>

</html>