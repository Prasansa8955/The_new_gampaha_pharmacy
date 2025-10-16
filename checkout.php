<?php
session_start();
include 'db.php'; // ensure this connects to your DB

if (!isset($_SESSION['user_id'])) {
    header("Location: Signin.html");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $cart = $_SESSION['cart'];

    foreach ($cart as $product_id => $quantity) {
        $sql = "INSERT INTO orders (user_id, product_id, quantity, order_date) 
                VALUES ('$user_id', '$product_id', '$quantity', NOW())";
        mysqli_query($conn, $sql);
    }

    $_SESSION['cart'] = [];
    echo "Order placed successfully!";
    echo "<br><a href='order_history.php'>View Order History</a>";
}
?>

<form method="post">
    <button type="submit">Confirm Checkout</button>
</form>
