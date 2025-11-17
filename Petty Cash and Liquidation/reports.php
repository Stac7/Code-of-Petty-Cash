<?php
session_start();
include('db_connect.php'); // Make sure your DB connection file is correct

// Fetch all petty cash requests
$sql = "SELECT * FROM petty_cash_requests ORDER BY request_date DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reports & Sales - Petty Cash System</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding: 0;
        }

        nav {
            background: #0073e6;
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            padding: 0 20px;
        }

        nav a {
            color: white;
            padding: 15px 25px;
            text-decoration: none;
            font-weight: bold;
            transition: background 0.3s;
        }

        nav a:hover {
            background: #0059b3;
        }

        .user-info {
            margin-left: auto;
            color: white;
            padding: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logout-btn {
            background: #ff4d4d;
            padding: 8px 16px;
            color: white;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            transition: background 0.3s, transform 0.2s;
        }

        .logout-btn:hover {
            background: #e60000;
            transform: scale(1.05);
        }

        .container {
            max-width: 1000px;
            margin: 50px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 30px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: center;
        }

        th {
            background-color: #0073e6;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tr:hover {
            background-color: #e6f2ff;
        }

        .total-box {
            margin-top: 20px;
            background: #e6f0ff;
            padding: 15px;
            border-radius: 8px;
            text-align: right;
            font-size: 18px;
            font-weight: bold;
            color: #333;
        }

    </style>
</head>
<body>
    <nav>
        <a href="index.php">Home</a>
        <a href="request_form.php">Request Cash</a>
        <a href="view_requests.php">View Requests</a>
        <a href="liquidation.php">Liquidation</a>
        <a href="announcements.php">Announcements</a>
        <a href="reports.php">Reports / Sales</a>

        <div class="user-info">
            Logged in as: <?php echo $_SESSION['username']; ?> |
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </nav>

    <div class="container">
        <h2>Petty Cash Reports & Sales Summary</h2>

        <table>
            <tr>
                <th>ID</th>
                <th>Requested By</th>
                <th>Amount (₱)</th>
                <th>Purpose</th>
                <th>Date</th>
                <th>Status</th>
            </tr>

            <?php
            $total = 0;

          if (!$result) {
    die("SQL Error: " . mysqli_error($conn));
}
    qli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>
                            <td>{$row['id']}</td>
                            <td>{$row['username']}</td>
                            <td>" . number_format($row['amount'], 2) . "</td>
                            <td>{$row['purpose']}</td>
                            <td>{$row['request_date']}</td>
                            <td>{$row['status']}</td>
                        </tr>";
                    $total += $row['amount'];
                }
            } else {
                echo "<tr><td colspan='6'>No records found.</td></tr>";
            }
            ?>
        </table>

        <div class="total-box">
            Total Requested Amount: ₱<?php echo number_format($total, 2); ?>
        </div>
    </div>
</body>
</html>
