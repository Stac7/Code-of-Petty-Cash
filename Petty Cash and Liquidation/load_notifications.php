<?php
include "db_connect.php";

$result = mysqli_query($conn, "SELECT * FROM notifications ORDER BY created_at DESC LIMIT 10");

while ($row = mysqli_fetch_assoc($result)) {
    echo "<div class='notif-item'>{$row['message']}<br><small>{$row['created_at']}</small></div>";
}

// Mark as read
mysqli_query($conn, "UPDATE notifications SET status='read' WHERE status='unread'");
?>
