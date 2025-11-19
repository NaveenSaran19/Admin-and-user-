<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "admin");
if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}
?>

<?php
$err = $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];
    $role     = ($_POST['role'] === 'admin') ? 'admin' : 'user';

    // basic validation
    if (strlen($username) < 3 || strlen($password) < 6) {
        $err = "Username must be 3+ chars and password 6+ chars.";
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO userss (username, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $username, $email, $hash, $role);

        if ($stmt->execute()) {
            $success = "User created successfully.";
        } else {
            if ($conn->errno === 1062) $err = "Username already exists.";
            else $err = "DB error: " . $conn->error;
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create User (Admin)</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #43e97b, #38f9d7);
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
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #333;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
            color: #555;
        }

        input[type="text"], input[type="email"], input[type="password"], select {
            width: 100%;
            padding: 12px;
            margin-top: 5px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 16px;
        }

        button {
            width: 100%;
            padding: 12px;
            margin-top: 20px;
            background: #43e97b;
            border: none;
            border-radius: 8px;
            color: #fff;
            font-size: 18px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #38f9d7;
        }

        .error, .success {
            padding: 12px;
            margin: 15px 0;
            border-radius: 6px;
            font-size: 14px;
            text-align: center;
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

        @media (max-width: 450px) {
            .card {
                width: 90%;
                padding: 30px 20px;
            }
        }
    </style>
</head>
<body>

<div class="card">
    <h2>Create User (Admin)</h2>

    <?php if($err) echo "<div class='error'>$err</div>"; ?>
    <?php if($success) echo "<div class='success'>$success</div>"; ?>

    <form method="post">
        <label>Username</label>
        <input name="username" type="text" placeholder="Enter username" required>

        <label>Email (optional)</label>
        <input name="email" type="email" placeholder="Enter email">

        <label>Password</label>
        <input name="password" type="password" placeholder="Enter password" required>

        <label>Role</label>
        <select name="role">
            <option value="user">User</option>
            <option value="admin">Admin</option>
        </select>

        <button type="submit">Create User</button>
    </form>
</div>

</body>
</html>
