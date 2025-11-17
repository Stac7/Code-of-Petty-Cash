<?php include 'db_connect.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>View Petty Cash Requests</title>
    <style>
        body { font-family: Arial; background: #fafafa; }
        table { border-collapse: collapse; width: 90%; margin: 20px auto; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: center; }
        th { background: #555; color: white; }
        tr:nth-child(even) { background: #f9f9f9; }
    </style>
</head>
<body>
<h2 style="text-align:center;">Petty Cash Requests</h2>
<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Department</th>
        <th>Purpose</th>
        <th>Amount</th>
        <th>Status</th>
        <th>Date</th>
    </tr>
    <?php
    $result = mysqli_query($conn, "SELECT * FROM petty_cash_requests");
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
            <td>{$row['id']}</td>
            <td>{$row['requester_name']}</td>
            <td>{$row['department']}</td>
            <td>{$row['purpose']}</td>
            <td>{$row['amount']}</td>
            <td>{$row['status']}</td>
            <td>{$row['date_requested']}</td>
        </tr>";
    }
    ?>
</table>
</body>
</html>


