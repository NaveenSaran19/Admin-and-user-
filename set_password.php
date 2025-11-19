<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php"); exit();
}

$conn = new mysqli("localhost", "root", "", "admin");
if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}
?>

<?php
$err = $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = (int)$_POST['user_id'];
    $password = $_POST['password'];

    if (strlen($password) < 6) {
        $err = "Password must be at least 6 characters.";
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE userss SET password=? WHERE id=?");
        $stmt->bind_param("si", $hash, $user_id);
        if ($stmt->execute()) $success = "Password updated successfully!";
        else $err = "Database error: " . $conn->error;
        $stmt->close();
    }
}

// Fetch users for dropdown
$users = $conn->query("SELECT id, username FROM users ORDER BY username");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Set User Password</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea, #764ba2);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .card {
            background: #fff;
            padding: 40px 30px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            width: 400px;
            text-align: center;
        }

        h2 {
            margin-bottom: 25px;
            color: #333;
        }

        select, input[type="password"] {
            width: 100%;
            padding: 12px;
            margin: 12px 0;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 16px;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #667eea;
            border: none;
            border-radius: 8px;
            color: #fff;
            font-size: 18px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #5a67d8;
        }

        .error, .success {
            padding: 10px;
            margin: 15px 0;
            border-radius: 6px;
            font-size: 14px;
        }

        .error {
            background: #ffe0e0;
            color: #d8000c;
            border-left: 5px solid #d8000c;
        }

        .success {
            background: #e0ffe0;
            color: #2f8f2f;
            border-left: 5px solid #2f8f2f;
        }
    </style>
</head>
<body>

<div class="card">
    <h2>Set / Reset User Password</h2>

    <?php if($err) echo "<div class='error'>$err</div>"; ?>
    <?php if($success) echo "<div class='success'>$success</div>"; ?>

    <form method="post">
        <label>Select User</label><br>
        <select name="user_id" required>
            <?php while($u = $users->fetch_assoc()): ?>
                <option value="<?php echo $u['id']; ?>"><?php echo htmlspecialchars($u['username']); ?></option>
            <?php endwhile; ?>
        </select><br>

        <label>New Password</label><br>
        <input name="password" type="password" placeholder="Enter new password" required><br>

        <button type="submit">Update Password</button>
    </form>
</div>

</body>
</html>
