<?php
session_start();
include 'db_connect.php';

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = md5($_POST['password']);

    $query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' AND password='$password'");
    $row = mysqli_fetch_assoc($query);

    if ($row) {
        $_SESSION['username'] = $row['username'];
        $_SESSION['role'] = $row['role'];
        header("Location: index.php");
        exit();
    } else {
        echo "<script>alert('Invalid credentials!');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - Petty Cash System</title>
    <style>
        body { font-family: Arial; background: #e0e0e0; }
        .login-box {
            width: 400px; background: white; margin: 100px auto;
            padding: 20px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h2 { text-align: center; }
        input { width: 100%; padding: 10px; margin: 8px 0; }
        button {
            width: 100%; background: #0073e6; color: white; border: none;
            padding: 10px; cursor: pointer;
        }
        button:hover { background: #0059b3; }
    </style>
</head>
<body>
<div class="login-box">
    <h2>Login to Petty Cash System</h2>
    <form method="POST" action="">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="login">Login</button>
    </form>
</div>
</body>
</html>
