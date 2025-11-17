<?php
include "db_connect.php";

$result = mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM notifications WHERE status='unread'");
$row = mysqli_fetch_assoc($result);
echo $row['cnt'];
?>
