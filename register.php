<?php
session_start();

$conn = new mysqli("localhost", "root", "", "admin");
if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}
?>
;
<?php
$err = $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm'];

    if ($password !== $confirm) {
        $err = "Passwords do not match.";
    } elseif (strlen($password) < 6) {
        $err = "Password must be at least 6 characters.";
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO userss (username, email, password, role) VALUES (?, ?, ?, 'user')");
        $stmt->bind_param("sss", $username, $email, $hash);
        if ($stmt->execute()) {
            $success = "Registration successful. You can now log in.";
        } else {
            if ($conn->errno === 1062) $err = "Username already taken.";
            else $err = "DB error: " . $conn->error;
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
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

        input[type="text"], input[type="email"], input[type="password"] {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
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
            margin-top: 15px;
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

        /* Responsive */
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
    <h2>User Registration</h2>

    <?php if($err) echo "<div class='error'>$err</div>"; ?>
    <?php if($success) echo "<div class='success'>$success</div>"; ?>

    <form method="post" action="">
        <input name="username" type="text" placeholder="Username" required>
        <input name="email" type="email" placeholder="Email (optional)">
        <input name="password" type="password" placeholder="Password" required>
        <input name="confirm" type="password" placeholder="Confirm Password" required>
        <button type="submit">Register</button>
    </form>
</div>

</body>
</html>
