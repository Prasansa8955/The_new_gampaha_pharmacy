<?php
include 'db.php';

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';

// Prevent admin registration
if (strtolower($username) === 'admin') {
    echo "This username is reserved.";
    exit();
}

// Password match check
if ($password !== $confirm_password) {
    echo "Passwords do not match.";
    exit();
}

// Check if username exists
$stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo "Username already exists.";
    exit();
}

// Hash password
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Insert new customer
$role = 'customer';
$stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $username, $hashedPassword, $role);

if ($stmt->execute()) {
    echo "success";
} else {
    echo "Error: " . $stmt->error;
}
?>