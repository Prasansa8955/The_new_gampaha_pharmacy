<?php
$conn = new mysqli("localhost", "root", "", "pharmacy1_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Sanitize input and use prepared statement
$name = $_POST['name'];
$category = $_POST['category'];
$price = $_POST['price'];
$quantity = $_POST['quantity'];

$stmt = $conn->prepare("INSERT INTO products (name, category, price, quantity) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssdi", $name, $category, $price, $quantity);

if ($stmt->execute()) {
    echo "Product added successfully!";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>

