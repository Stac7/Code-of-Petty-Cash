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
    <title>Announcements</title>
    <style>
        body { font-family: Arial; background: #f0f0f0; margin: 0; }
        header { background: #004d99; color: white; padding: 20px; text-align: center; }
        nav { background: #0073e6; display: flex; justify-content: center; }
        nav a { color: white; padding: 15px 25px; text-decoration: none; font-weight: bold; }
        nav a:hover { background: #0059b3; }
        .container { width: 80%; margin: 30px auto; background: white; padding: 20px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        input, textarea { width: 100%; padding: 10px; margin: 8px 0; }
        button { background: #4CAF50; color: white; border: none; padding: 10px; width: 100%; cursor: pointer; }
        button:hover { background: #45a049; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background: #0073e6; color: white; }
    </style>
</head>
<body>
    <header>
        <h1>Announcements</h1>
    </header>
    <nav>
        <a href="index.php">Home</a>
        <a href="request_form.php">Request Cash</a>
        <a href="view_requests.php">View Requests</a>
        <a href="liquidation.php">Liquidation</a>
        <a href="announcements.php">Announcements</a>
    </nav>

    <div class="container">
       <?php if ($_SESSION['role'] == 'Admin'): ?>
    <h2>Post a New Announcement</h2>
    <form method="POST" action="">
<?php else: ?>
    <p><strong>Note:</strong> Only admins can post new announcements.</p>
<?php endif; ?>
            <input type="text" name="title" placeholder="Announcement Title" required>
            <textarea name="content" placeholder="Write your announcement here..." required></textarea>
            <button type="submit" name="submit">Post Announcement</button>
        </form>

        <?php
        if (isset($_POST['submit'])) {
            $title = $_POST['title'];
            $content = $_POST['content'];

            $sql = "INSERT INTO announcements (title, content) VALUES ('$title', '$content')";
            if (mysqli_query($conn, $sql)) {
                echo "<script>alert('Announcement posted successfully!');window.location='announcements.php';</script>";
            } else {
                echo "Error: " . mysqli_error($conn);
            }
        }
        ?>

        <h2>Existing Announcements</h2>
        <table>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Content</th>
                <th>Date Posted</th>
            </tr>
            <?php
            $result = mysqli_query($conn, "SELECT * FROM announcements ORDER BY date_posted DESC");
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['title']}</td>
                        <td>{$row['content']}</td>
                        <td>{$row['date_posted']}</td>
                      </tr>";
            }
            ?>
        </table>
    </div>
</body>
</html>
