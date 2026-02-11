<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_name'])) {
    // If not logged in, redirect to login page
    header('Location: login.html');
    exit;
}

// Get user name from session
$user_name = $_SESSION['user_name'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .dashboard-container {
            background: white;
            padding: 60px;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            text-align: center;
            max-width: 800px;
        }

        .dashboard-container h1 {
            font-size: 48px;
            color: #667eea;
            margin-bottom: 20px;
        }

        .welcome-text {
            font-size: 24px;
            color: #333;
            margin-bottom: 30px;
        }

        .student-name {
            font-weight: bold;
            color: #764ba2;
        }

        .btn {
            display: inline-block;
            padding: 15px 40px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            margin: 10px;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
            transition: all 0.3s ease;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="dashboard-container">
            <h1>🎉</h1>
            <h1>Welcome to Dashboard</h1>
            <p class="welcome-text">Hello, <span class="student-name"><?php echo htmlspecialchars($user_name); ?></span>!</p>
            <p>You have successfully logged in.</p>
            <a href="login.html" class="btn">Logout</a>
        </div>
    </div>
</body>
</html>