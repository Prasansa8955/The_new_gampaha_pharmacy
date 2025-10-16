<?php
session_start();

// Database connection
$conn = new mysqli("localhost", "root", "", "pharmacy1_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get order ID
if (isset($_GET['id'])) {
    $order_id = intval($_GET['id']);

    // Approve the order
    $update = $conn->query("UPDATE orders SET status='Approved', approved=1 WHERE id=$order_id");

    if ($update) {
        // Fetch order details to get customer name/email
        $result = $conn->query("SELECT customer_name, product_name FROM orders WHERE id=$order_id");
        $order = $result->fetch_assoc();

        $customer_email = $order['customer_name']; // 🔹 Assuming you are storing username/email here
        $product = $order['product_name'];
        $message = "Your order for <b>$product</b> has been approved!";
        $now = date("Y-m-d H:i:s");

        // Insert notification
        $conn->query("INSERT INTO notifications (customer_email, message, is_read, created_at) 
                      VALUES ('$customer_email', '$message', 0, '$now')");

        echo "Order approved and notification sent!";
    } else {
        echo "Error approving order!";
    }
}
?>

