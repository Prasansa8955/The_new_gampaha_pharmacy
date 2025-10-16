<?php
session_start();
include 'db.php';

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

// Fetch user
$stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if ($user && $password === $user['password']) {
    $_SESSION['username'] = $user['username'];
    $_SESSION['role'] = $user['role'];
    echo "success:" . $user['role']; // return role to JS
} else {
    echo "Invalid username or password.";
}
?>