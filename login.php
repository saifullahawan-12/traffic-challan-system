<?php
session_start();
$conn = new mysqli("localhost", "root", "", "traffic");

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, role FROM users WHERE username=? AND password=?");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {
        $stmt->bind_result($user_id, $role);
        $stmt->fetch();

        $_SESSION['user_id'] = $user_id;
        $_SESSION['username'] = $username;
        $_SESSION['role'] = $role;

        if ($role === 'admin') {
            header("Location: dashboard.php");
        } elseif ($role === 'officer') {
            header("Location: officer_dashboard.php");
        } else {
            $error = "Invalid user role.";
        }
        exit();
    } else {
        $error = "Invalid username or password.";
    }
    $stmt->close();
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title>Login - Traffic Fine System</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap');

        body {
            margin: 0;
            background: #eef4fa;
            font-family: 'Inter', sans-serif;
            color: #333;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            min-height: 100vh;
            padding: 80px 20px;
        }

        .container {
            background: white;
            padding: 30px 35px;
            border-radius: 10px;
            max-width: 400px;
            width: 100%;
            box-shadow: 0 5px 12px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        h2 {
            margin-bottom: 30px;
            font-weight: 700;
            font-size: 2rem;
            color: #007acc;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 10px 14px;
            margin-bottom: 18px;
            border-radius: 6px;
            border: 1px solid #ccc;
            font-size: 1rem;
            color: #333;
            transition: border-color 0.3s ease, background-color 0.3s ease;
        }

        input::placeholder {
            color: #999;
        }

        input[type="text"]:focus,
        input[type="password"]:focus {
            outline: none;
            border-color: #007acc;
            background-color: #f0f7ff;
        }

        button[type="submit"],
        .back-btn {
            width: 100%;
            background: #007acc;
            border: none;
            padding: 12px 0;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.3s ease;
            color: white;
            letter-spacing: 0.03em;
            margin-bottom: 15px;
        }

        button[type="submit"]:hover,
        .back-btn:hover {
            background: #005b99;
        }

        .error {
            color: #d93025;
            font-weight: 700;
            margin-top: 10px;
            font-size: 1rem;
            min-height: 24px;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>Login</h2>
        <form method="POST" action="login.php" autocomplete="off">
            <input type="text" name="username" placeholder="Username" required autofocus>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>

        <?php if ($error): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php else: ?>
            <div class="error" aria-live="polite" aria-atomic="true"></div>
        <?php endif; ?>

        <form action="index.php" method="get">
            <button type="submit" class="back-btn">← Back to Menu</button>
        </form>
    </div>
</body>

</html>