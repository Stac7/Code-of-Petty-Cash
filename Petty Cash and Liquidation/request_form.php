<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>


<?php include 'db_connect.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Petty Cash Request</title>
    <style>
        body { font-family: Arial; background: #f4f4f4; }
        .container { width: 500px; margin: 40px auto; background: #fff; padding: 20px; border-radius: 10px; }
        input, textarea, select { width: 100%; padding: 10px; margin: 8px 0; }
        button { background: #4CAF50; color: white; padding: 10px; border: none; cursor: pointer; width: 100%; }
        button:hover { background: #45a049; }
    </style>
</head>
<body>
<div class="container">
    <h2>Petty Cash Request Form</h2>
    <form method="POST" action="">
        <input type="text" name="requester_name" placeholder="Requester Name" required>
        <input type="text" name="department" placeholder="Department" required>
        <textarea name="purpose" placeholder="Purpose" required></textarea>
        <input type="number" step="0.01" name="amount" placeholder="Amount Requested" required>
        <button type="submit" name="submit">Submit Request</button>
    </form>
</div>

<?php
if (isset($_POST['submit'])) {
    $name = $_POST['requester_name'];
    $dept = $_POST['department'];
    $purpose = $_POST['purpose'];
    $amount = $_POST['amount'];

    $sql = "INSERT INTO petty_cash_requests (requester_name, department, purpose, amount)
            VALUES ('$name', '$dept', '$purpose', '$amount')";
    if (mysqli_query($conn, $sql)) {
        $note = "A new petty cash request was submitted.";
mysqli_query($conn, "INSERT INTO notifications (message, status) VALUES ('$note','unread')");

        echo "<script>alert('Request submitted successfully!');</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
</body>
</html>
