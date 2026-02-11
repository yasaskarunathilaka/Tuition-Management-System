<?php
session_start();

// Admin credentials (Change these)
$admin_username = "smartit";
$admin_password = "admin8232";

// Handle LOGOUT
if (isset($_GET['logout'])) {
    unset($_SESSION['admin_logged_in']);
    session_destroy();
    session_start(); // Restart session after destroy
    header('Location: allstud.php');
    exit;
}

// Handle LOGIN
if (isset($_POST['admin_login'])) {
    $input_username = trim($_POST['admin_username'] ?? '');
    $input_password = trim($_POST['admin_password'] ?? '');
    
    if ($input_username === $admin_username && $input_password === $admin_password) {
        $_SESSION['admin_logged_in'] = true;
        header('Location: allstud.php');
        exit;
    } else {
        $admin_error = "Invalid username or password!";
    }
}

// Check if admin is NOT logged in - show login form
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - SMARTIT</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            width: 100%;
            max-width: 450px;
        }

        .login-container {
            background: white;
            padding: 50px 60px;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            text-align: center;
            animation: slideUp 0.5s ease-out;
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

        .lock-icon {
            font-size: 48px;
            margin-bottom: 20px;
        }

        .login-container h1 {
            font-size: 32px;
            color: #667eea;
            margin-bottom: 10px;
        }

        .login-container p {
            color: #666;
            margin-bottom: 30px;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 600;
            font-size: 14px;
        }

        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 15px;
            transition: all 0.3s ease;
        }

        .form-group input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .login-btn {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
        }

        .error-msg {
            background: #f8d7da;
            color: #721c24;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid #f5c6cb;
            font-size: 14px;
        }

        .back-link {
            margin-top: 20px;
            display: inline-block;
            color: #667eea;
            text-decoration: none;
            font-size: 14px;
        }

        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="login-container">
            <div class="lock-icon">🔒</div>
            <h1>Admin Login</h1>
            <p>Enter credentials to view student details</p>
            
            <?php if (isset($admin_error)): ?>
                <div class="error-msg">❌ <?php echo htmlspecialchars($admin_error); ?></div>
            <?php endif; ?>

            <form method="POST" action="allstud.php">
                <div class="form-group">
                    <label for="admin_username">Username</label>
                    <input type="text" id="admin_username" name="admin_username" placeholder="Enter username" required autofocus>
                </div>

                <div class="form-group">
                    <label for="admin_password">Password</label>
                    <input type="password" id="admin_password" name="admin_password" placeholder="Enter password" required>
                </div>

                <button type="submit" name="admin_login" class="login-btn">Login</button>
            </form>

            <a href="login.html" class="back-link">← Back to Student Login</a>
        </div>
    </div>
</body>
</html>
<?php
    exit; // Stop execution here
}

// ==========================================
// ADMIN IS LOGGED IN - SHOW STUDENT TABLE
// ==========================================

require 'db.php';

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

$result = $mysqli->query("SELECT * FROM registration ORDER BY name ASC");
$total_students = $result->num_rows;

$year_2026 = $mysqli->query("SELECT COUNT(*) as count FROM registration WHERE year = '2026'")->fetch_assoc()['count'];
$year_2027 = $mysqli->query("SELECT COUNT(*) as count FROM registration WHERE year = '2027'")->fetch_assoc()['count'];
$year_2028 = $mysqli->query("SELECT COUNT(*) as count FROM registration WHERE year = '2028'")->fetch_assoc()['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Students - SMARTIT</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 40px 20px;
        }

        .container {
            max-width: 1600px;
            margin: 0 auto;
            animation: fadeIn 0.5s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .page-header {
            background: white;
            padding: 30px 40px;
            border-radius: 15px 15px 0 0;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .page-header h1 {
            font-size: 36px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .header-buttons {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 15px rgba(102, 126, 234, 0.3);
        }

        .btn-secondary {
            background: #f0f0f0;
            color: #333;
        }

        .btn-secondary:hover {
            background: #e0e0e0;
        }

        .btn-success {
            background: #28a745;
            color: white;
        }

        .btn-success:hover {
            background: #218838;
            transform: translateY(-2px);
        }

        .btn-danger {
            background: #dc3545;
            color: white;
        }

        .btn-danger:hover {
            background: #c82333;
            transform: translateY(-2px);
        }

        .stats-container {
            background: white;
            padding: 25px 40px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }

        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px;
            border-radius: 12px;
            color: white;
            text-align: center;
        }

        .stat-card h3 {
            font-size: 36px;
            margin-bottom: 5px;
        }

        .stat-card p {
            font-size: 14px;
            opacity: 0.9;
        }

        .stat-card.year-2026 {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }

        .stat-card.year-2027 {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }

        .stat-card.year-2028 {
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
        }

        .table-container {
            background: white;
            padding: 40px;
            border-radius: 0 0 15px 15px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
            overflow-x: auto;
        }

        .search-filter {
            margin-bottom: 25px;
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .search-filter input,
        .search-filter select {
            padding: 10px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            min-width: 200px;
        }

        .search-filter input:focus,
        .search-filter select:focus {
            outline: none;
            border-color: #667eea;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        thead {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        th {
            padding: 15px 12px;
            text-align: left;
            font-weight: 600;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        td {
            padding: 15px 12px;
            border-bottom: 1px solid #e0e0e0;
            color: #333;
            font-size: 14px;
        }

        tbody tr:hover {
            background-color: #f8f9fa;
        }

        .badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-2026 { background: #f093fb; color: white; }
        .badge-2027 { background: #4facfe; color: white; }
        .badge-2028 { background: #43e97b; color: white; }

        .serial-number {
            font-weight: 600;
            color: #667eea;
        }

        .email-cell {
            color: #667eea;
            text-decoration: none;
        }

        .whatsapp-cell {
            color: #25D366;
        }

        .password-cell {
            font-family: monospace;
            background: #f8f9fa;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 13px;
        }

        .no-data {
            text-align: center;
            padding: 60px 20px;
            color: #999;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="page-header">
            <div>
                <h1>📚 All Student Details</h1>
                <p style="color: #666; margin-top: 5px;">SMARTIT - Student Management System</p>
            </div>
            <div class="header-buttons">
                <a href="allstud.php" class="btn btn-success">📄 Download PDF</a>
                <a href="index.html" class="btn btn-primary">+ Add Student</a>
                <a href="allstud.php?logout=1" class="btn btn-danger">🔓 Logout</a>
            </div>
        </div>

        <div class="stats-container">
            <div class="stat-card">
                <h3><?php echo $total_students; ?></h3>
                <p>Total Students</p>
            </div>
            <div class="stat-card year-2026">
                <h3><?php echo $year_2026; ?></h3>
                <p>Class of 2026</p>
            </div>
            <div class="stat-card year-2027">
                <h3><?php echo $year_2027; ?></h3>
                <p>Class of 2027</p>
            </div>
            <div class="stat-card year-2028">
                <h3><?php echo $year_2028; ?></h3>
                <p>Class of 2028</p>
            </div>
        </div>

        <div class="table-container">
            <div class="search-filter">
                <input type="text" id="searchInput" placeholder="🔍 Search..." onkeyup="searchTable()">
                <select id="yearFilter" onchange="filterByYear()">
                    <option value="">All Years</option>
                    <option value="2026">2026</option>
                    <option value="2027">2027</option>
                    <option value="2028">2028</option>
                </select>
                <button class="btn btn-secondary" onclick="resetFilters()">Reset</button>
            </div>

            <?php if ($result->num_rows > 0): ?>
            <table id="studentsTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>NIC</th>
                        <th>WhatsApp</th>
                        <th>Year</th>
                        <th>Address</th>
                        <th>Password</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $count = 1;
                    while($row = $result->fetch_assoc()): 
                    ?>
                    <tr>
                        <td class="serial-number"><?php echo $count++; ?></td>
                        <td><strong><?php echo htmlspecialchars($row['name']); ?></strong></td>
                        <td><a href="mailto:<?php echo htmlspecialchars($row['email']); ?>" class="email-cell"><?php echo htmlspecialchars($row['email']); ?></a></td>
                        <td><?php echo htmlspecialchars($row['nic']); ?></td>
                        <td class="whatsapp-cell">📱 <?php echo htmlspecialchars($row['whatsapp']); ?></td>
                        <td><span class="badge badge-<?php echo htmlspecialchars($row['year']); ?>"><?php echo htmlspecialchars($row['year']); ?></span></td>
                        <td><?php echo htmlspecialchars($row['address']); ?></td>
                        <td><span class="password-cell"><?php echo htmlspecialchars($row['password']); ?></span></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <?php else: ?>
            <div class="no-data">
                <p>📭 No students found.</p>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        function searchTable() {
            const input = document.getElementById('searchInput');
            const filter = input.value.toUpperCase();
            const table = document.getElementById('studentsTable');
            const tr = table.getElementsByTagName('tr');

            for (let i = 1; i < tr.length; i++) {
                let found = false;
                const td = tr[i].getElementsByTagName('td');
                for (let j = 0; j < td.length; j++) {
                    if (td[j] && td[j].textContent.toUpperCase().indexOf(filter) > -1) {
                        found = true;
                        break;
                    }
                }
                tr[i].style.display = found ? '' : 'none';
            }
        }

        function filterByYear() {
            const filter = document.getElementById('yearFilter').value;
            const table = document.getElementById('studentsTable');
            const tr = table.getElementsByTagName('tr');

            for (let i = 1; i < tr.length; i++) {
                const yearCell = tr[i].getElementsByTagName('td')[5];
                tr[i].style.display = (filter === '' || yearCell.textContent.includes(filter)) ? '' : 'none';
            }
        }

        function resetFilters() {
            document.getElementById('searchInput').value = '';
            document.getElementById('yearFilter').value = '';
            const tr = document.getElementById('studentsTable').getElementsByTagName('tr');
            for (let i = 1; i < tr.length; i++) {
                tr[i].style.display = '';
            }
        }
    </script>
</body>
</html>
<?php $mysqli->close(); ?>