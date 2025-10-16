<?php
session_start();

// Make sure customer is logged in
if (!isset($_SESSION['username'])) {
    header("Location: Signin.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "pharmacy1_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$customer_email = $_SESSION['username']; // assuming username is email

// Fetch notifications for this customer
$result = $conn->query("SELECT * FROM notifications WHERE customer_email='$customer_email' ORDER BY created_at DESC");

// Optional: Mark all as read if requested
if (isset($_GET['mark_read'])) {
    $conn->query("UPDATE notifications SET is_read=1 WHERE customer_email='$customer_email'");
    header("Location: notifications.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Notifications</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background: #f5f5f5; }
        h2 { margin-bottom: 20px; }
        .notification { background: #fff; padding: 15px; margin-bottom: 10px; border-left: 5px solid #3498db; }
        .notification.unread { border-left-color: #e74c3c; font-weight: bold; }
        .notification time { color: #999; font-size: 0.9em; float: right; }
        .mark-read { margin-bottom: 20px; display: inline-block; background: #3498db; color: #fff; padding: 10px 15px; text-decoration: none; border-radius: 5px; }
    </style>
</head>
<body>
    <h2>My Notifications</h2>

    <a class="mark-read" href="notifications.php?mark_read=1">Mark All as Read</a>

    <?php if($result && $result->num_rows > 0): ?>
        <?php while($row = $result->fetch_assoc()): ?>
            <div class="notification <?= $row['is_read'] == 0 ? 'unread' : '' ?>">
                <?= $row['message'] ?>
                <time><?= $row['created_at'] ?></time>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p>No notifications yet.</p>
    <?php endif; ?>
</body>
</html>
