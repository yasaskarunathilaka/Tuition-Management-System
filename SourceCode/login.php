<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if form submitted
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.html');
    exit;
}

require 'db.php';

// Check connection
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

// Get input
$whatsapp = trim($_POST['whatsapp'] ?? '');
$password = trim($_POST['password'] ?? '');

// Validation
if (empty($whatsapp) || empty($password)) {
    $error = "All fields are required!";
} else {
    // Check if user exists with matching WhatsApp and password
    $stmt = $mysqli->prepare("SELECT name, whatsapp, email FROM registration WHERE whatsapp = ? AND password = ?");
    $stmt->bind_param("ss", $whatsapp, $password);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        // Login successful - credentials match
        $user = $result->fetch_assoc();
        
        // Store user info in session
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['whatsapp'] = $user['whatsapp'];
        
        // Redirect to dashboard
        $stmt->close();
        $mysqli->close();
        header('Location: dashboard.php');
        exit;
        
    } else {
        // Login failed - no match found
        $error = "Invalid login";
    }
    
    $stmt->close();
}

$mysqli->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Failed</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .message-container {
            text-align: center;
            background: white;
            padding: 60px 80px;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            animation: slideUp 0.6s ease-out;
            max-width: 600px;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .message-container h1 {
            font-size: 48px;
            margin-bottom: 20px;
            color: #dc3545;
        }

        .message-container p {
            font-size: 18px;
            color: #666;
            margin-bottom: 30px;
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
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
        }

        .btn-secondary {
            background: #6c757d;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="message-container">
            <h1>❌ Invalid Login</h1>
            <p><?php echo isset($error) ? htmlspecialchars($error) : 'Login failed'; ?></p>
            <p>Please check your WhatsApp number and password.</p>
            <a href="login.html" class="btn">Try Again</a>
            <a href="index.html" class="btn btn-secondary">Register</a>
        </div>
    </div>
</body>
</html>