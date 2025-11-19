<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f4f4;
        }

        /* Sidebar */
        .sidebar {
            width: 230px;
            height: 100vh;
            background: #1e1e2d;
            color: #fff;
            position: fixed;
            left: 0;
            top: 0;
            padding: 20px;
        }

        .sidebar h2 {
            color: #ffd369;
            text-align: center;
            margin-bottom: 25px;
        }

        .sidebar a {
            display: block;
            color: #fff;
            padding: 12px;
            border-radius: 6px;
            margin: 10px 0;
            text-decoration: none;
            background: #2b2b3c;
            transition: 0.3s;
        }

        .sidebar a:hover {
            background: #ff9800;
        }

        /* Header */
        .header {
            margin-left: 250px;
            background: #ffffff;
            padding: 15px 25px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            font-size: 20px;
            font-weight: bold;
        }

        /* Page content */
        .content {
            margin-left: 250px;
            padding: 30px;
        }

        /* Dashboard boxes */
        .cards {
            display: flex;
            gap: 20px;
        }

        .card {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            width: 250px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            text-align: center;
        }

        .card h3 {
            margin: 0;
            font-size: 22px;
            color: #333;
        }

        .card p {
            font-size: 30px;
            font-weight: bold;
            margin-top: 10px;
            color: #ff9800;
        }
    </style>
</head>

<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <h2>Admin Panel</h2>

        <a href="admin_dashboard.php">🏠 Dashboard</a>
        <a href="manage_users.php">👥 Manage Users</a>
        <a href="attendance.php">🕒 Attendance</a>
        <a href="reports.php">📄 Reports</a>
        <a href="settings.php">⚙️ Settings</a>
        <a href="create_user.php">👥  Create User</a>

        <a href="../logout.php" style="background:#e63946; margin-top:20px;">🚪 Logout</a>
    </div>

    <!-- Header -->
    <div class="header">
        Welcome Admin: <?php echo $_SESSION['user']; ?>
    </div>

    <!-- Main Content -->
    <div class="content">
        <h2>Dashboard Overview</h2>

        <div class="cards">
            <div class="card">
                <h3>Total Users</h3>
                <p>152</p>
            </div>

            <div class="card">
                <h3>Active Employees</h3>
                <p>120</p>
            </div>

            <div class="card">
                <h3>Pending Tasks</h3>
                <p>34</p>
            </div>

            <div class="card">
                <h3>Monthly Reports</h3>
                <p>12</p>
            </div>
        </div>
    </div>

</body>
</html>
