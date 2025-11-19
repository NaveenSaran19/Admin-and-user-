<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['role'] != 'user') {
    header("Location: ../login.php");
    exit();
}
?>

<!-- SIDEBAR -->
<style>
    .sidebar {
        width: 220px;
        height: 100vh;
        background: #1e1e2d;
        color: #fff;
        padding: 20px;
        position: fixed;
        top: 0;
        left: 0;
        overflow-y: auto;
    }

    .sidebar h2 {
        font-size: 18px;
        margin-bottom: 20px;
        text-align: center;
        color: #ffd369;
    }

    .sidebar a {
        display: block;
        color: #fff;
        padding: 10px 12px;
        margin: 8px 0;
        background: #2b2b3c;
        border-radius: 6px;
        text-decoration: none;
        transition: 0.3s;
    }

    .sidebar a:hover {
        background: #ff9800;
    }

    .logout-btn {
        margin-top: 30px;
        background: #e63946 !important;
    }
</style>

<div class="sidebar">
    <h2>User: <?php echo $_SESSION['user']; ?></h2>

    <!-- Navigation Links -->
    <a href="dashboard.php">🏠 Dashboard</a>
    <a href="profile.php">👤 Profile</a>
    <a href="attendance.php">🕒 Attendance</a>
    <a href="tasks.php">✅ Tasks</a>
    <a href="reports.php">📄 Reports</a>

    <a href="../logout.php" class="logout-btn">🚪 Logout</a>
</div>
