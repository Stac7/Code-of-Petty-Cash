<?php include 'db_connect.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Liquidation Form</title>
    <style>
        body { font-family: Arial; background: #eef; }
        .container { width: 500px; margin: 40px auto; background: #fff; padding: 20px; border-radius: 10px; }
        input, textarea, select { width: 100%; padding: 10px; margin: 8px 0; }
        button { background: #2196F3; color: white; padding: 10px; border: none; cursor: pointer; width: 100%; }
        button:hover { background: #0b7dda; }
    </style>
</head>
<body>
<div class="container">
    <h2>Petty Cash Liquidation</h2>
    <form method="POST" action="">
        <label>Request ID:</label>
        <select name="request_id" required>
            <option value="">Select Request</option>
            <?php
            $result = mysqli_query($conn, "SELECT * FROM petty_cash_requests WHERE status='Approved'");
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<option value='".$row['id']."'>".$row['id']." - ".$row['purpose']."</option>";
            }
            ?>
        </select>
        <input type="number" step="0.01" name="total_spent" placeholder="Total Spent" required>
        <input type="number" step="0.01" name="balance" placeholder="Remaining Balance" required>
        <textarea name="remarks" placeholder="Remarks"></textarea>
        <button type="submit" name="liquidate">Submit Liquidation</button>
    </form>
</div>

<?php
if (isset($_POST['liquidate'])) {
    $req_id = $_POST['request_id'];
    $spent = $_POST['total_spent'];
    $balance = $_POST['balance'];
    $remarks = $_POST['remarks'];

    $sql = "INSERT INTO liquidations (request_id, total_spent, balance, remarks)
            VALUES ('$req_id', '$spent', '$balance', '$remarks')";
    $update = "UPDATE petty_cash_requests SET status='Liquidated' WHERE id='$req_id'";

    if (mysqli_query($conn, $sql) && mysqli_query($conn, $update)) {
        echo "<script>alert('Liquidation recorded successfully!');</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
</body>
</html>
