<?php
session_start();
$conn = new mysqli("localhost", "root", "", "pharmacy1_db");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Make sure customer is logged in
if (!isset($_SESSION['username'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit();
}

// Get cart data from POST
$data = json_decode(file_get_contents('php://input'), true);
$cart = $data['cart'] ?? [];
$customer_name = $_SESSION['username'];

if (!empty($cart)) {
    foreach ($cart as $item) {
        $product_name = $item['name'];
        $quantity = $item['quantity'];
        $status = "Pending";
        $order_date = date("Y-m-d H:i:s");

        $sql = "INSERT INTO orders (customer_name, product_name, quantity, status, order_date) 
                VALUES ('$customer_name', '$product_name', $quantity, '$status', '$order_date')";
        $conn->query($sql);
    }
}

$conn->close();
echo json_encode(['success' => true]);
?>
