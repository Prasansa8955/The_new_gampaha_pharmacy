<?php
session_start();
include 'db.php';

// Get JSON input
$data = json_decode(file_get_contents('php://input'), true);

if (!$data) {
    echo json_encode(['status' => 'error', 'message' => 'No data received.']);
    exit();
}

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    echo json_encode(['status' => 'error', 'message' => 'User not logged in.']);
    exit();
}

// Extract data from input
$orderID = $data['orderID'] ?? '';
$cart = $data['cart'] ?? [];
$status = $data['status'] ?? 'Pending';
$paymentMethod = $data['paymentMethod'] ?? '';
$customerName = $data['customerName'] ?? '';
$customerPhone = $data['customerPhone'] ?? '';
$customerAddress = $data['customerAddress'] ?? '';
$customerEmail = $data['customerEmail'] ?? '';

// Validate required fields
if (empty($orderID) || empty($cart) || empty($customerName)) {
    echo json_encode(['status' => 'error', 'message' => 'Missing required fields.']);
    exit();
}

// Insert each product in the cart as a separate row
foreach ($cart as $item) {
    $productName = $item['name'] ?? '';
    $quantity = intval($item['quantity'] ?? 1);

    $stmt = $conn->prepare("INSERT INTO orders (customer_name, customer_phone, customer_address, customer_email, product_name, quantity, status, order_date, approved, order_id, payment_method) VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), ?, ?, ?)");
    $approved = 0; // 0 = not approved, 1 = approved
    $stmt->bind_param("sssssisiss", $customerName, $customerPhone, $customerAddress, $customerEmail, $productName, $quantity, $status, $approved, $orderID, $paymentMethod);

    if (!$stmt->execute()) {
        echo json_encode(['status' => 'error', 'message' => $stmt->error]);
        exit();
    }
}

echo json_encode(['status' => 'success', 'message' => 'Order saved successfully.']);
?>
