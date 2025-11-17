<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>
<?php
include 'db_connect.php';
?>


<!DOCTYPE html>
<html>
<head>
    <title>Petty Cash Management System</title>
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

    h1 {
        text-align: center;
        margin-top: 40px;
        color: #333;
    }

    .container {
        max-width: 900px;
        margin: 40px auto;
        background: white;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    .kpi-container {
    display: flex;
    gap: 20px;
    margin: 20px 0;
    flex-wrap: wrap;
}

.kpi-card {
    background: white;
    padding: 20px;
    width: 220px;
    border-radius: 10px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    text-align: center;
}

.kpi-card h3 {
    font-size: 16px;
    margin-bottom: 10px;
    color: #333;
}

.kpi-card p {
    font-size: 24px;
    font-weight: bold;
    color: #007bff;
    margin: 0;
}
.notification-container {
    position: relative;
    display: inline-block;
    margin-left: 20px;
}

.bell {
    font-size: 24px;
    cursor: pointer;
}

.notif-count {
    background: red;
    color: white;
    padding: 2px 6px;
    border-radius: 50%;
    font-size: 12px;
    position: absolute;
    top: -8px;
    right: -10px;
}

.notif-dropdown {
    display: none;
    position: absolute;
    right: 0;
    background: white;
    width: 260px;
    box-shadow: 0 4px 8px rgba(0,0,0,0.2);
    border-radius: 6px;
    padding: 10px;
    z-index: 999;
}

.notif-dropdown.show {
    display: block;
}

.notif-item {
    padding: 8px;
    border-bottom: 1px solid #eee;
}
.notif-item:last-child {
    border-bottom: none;
}


</style>

</head>
<script>
function loadNotifications() {
    fetch("load_notifications.php")
        .then(response => response.text())
        .then(data => {
            document.getElementById("notifList").innerHTML = data;
        });

    fetch("unread_count.php")
        .then(response => response.text())
        .then(count => {
            document.getElementById("notifCount").innerText = count;
        });
}

function toggleNotifications() {
    document.getElementById("notifDropdown").classList.toggle("show");
}

setInterval(loadNotifications, 5000);
loadNotifications();
</script>



<body>
    <header>
        <h1>Petty Cash Request & Liquidation System</h1>
    </header>
    <nav>
    <a href="index.php">Home</a>
    <a href="request_form.php">Request Cash</a>
    <a href="view_requests.php">View Requests</a>
    <a href="liquidation.php">Liquidation</a>
    <a href="announcements.php">Announcements</a>

    <div class="user-info">
        Logged in as: <?php echo $_SESSION['username']; ?> |
        <a href="reports.php">Reports</a>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>
    <div class="notification-container">
    <span class="bell" onclick="toggleNotifications()">🔔</span>
    <span id="notifCount" class="notif-count">0</span>

    <div id="notifDropdown" class="notif-dropdown">
        <h4>Notifications</h4>
        <div id="notifList">Loading...</div>
    </div>
</div>

</nav>
        <div class="kpi-container">

    <div class="kpi-card">
        <h3>Total Requests</h3>
        <p>
            <?php
                $q = mysqli_query($conn, "SELECT COUNT(*) AS total FROM petty_cash_requests");
                $row = mysqli_fetch_assoc($q);
                echo $row['total'];
            ?>
        </p>
    </div>

    <div class="kpi-card">
        <h3>Total Amount Requested (₱)</h3>
        <p>
            <?php
                $q = mysqli_query($conn, "SELECT SUM(amount) AS total_amount FROM petty_cash_requests");
                $row = mysqli_fetch_assoc($q);
                echo number_format($row['total_amount'], 2);
            ?>
        </p>
    </div>

    <div class="kpi-card">
        <h3>Approved Requests</h3>
        <p>
            <?php
                $q = mysqli_query($conn, "SELECT COUNT(*) AS total FROM petty_cash_requests WHERE status='Approved'");
                $row = mysqli_fetch_assoc($q);
                echo $row['total'];
            ?>
        </p>
    </div>

    <div class="kpi-card">
        <h3>Pending Requests</h3>
        <p>
            <?php
                $q = mysqli_query($conn, "SELECT COUNT(*) AS total FROM petty_cash_requests WHERE status='Pending'");
                $row = mysqli_fetch_assoc($q);
                echo $row['total'];
            ?>
        </p>
    </div>

</div>

    <div class="container">
        <div class="card">
            <h2>Welcome!</h2>
            <p>Manage your petty cash requests and liquidations easily in one system.</p>
            <p>Use the navigation bar above to get started.</p>
        </div>
    </div>
</body>
</html>
