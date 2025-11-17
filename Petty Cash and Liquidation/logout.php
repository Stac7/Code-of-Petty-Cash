<?php
session_start();
session_destroy();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Logged Out - Petty Cash System</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #0073e6, #004d99);
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .logout-box {
            background: white;
            color: #333;
            padding: 40px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 0 20px rgba(0,0,0,0.2);
            width: 400px;
            animation: fadeIn 0.8s ease-in-out;
        }
        .logout-box h2 {
            margin-bottom: 10px;
        }
        .logout-box p {
            color: #555;
            margin-bottom: 25px;
        }
        .logout-box a {
            background: #0073e6;
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 8px;
            transition: background 0.3s;
        }
        .logout-box a:hover {
            background: #0059b3;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <div class="logout-box">
        <h2>You have been logged out</h2>
        <p>Thank you for using the Petty Cash & Liquidation System.</p>
        <a href="login.php">Login Again</a>
    </div>

    <script>
        // Automatically redirect after 5 seconds
        setTimeout(function(){
            window.location.href = "login.php";
        }, 5000);
    </script>
</body>
</html>
