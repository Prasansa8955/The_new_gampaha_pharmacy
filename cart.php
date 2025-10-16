<?php
session_start();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];

    // Add or update cart item
    $_SESSION['cart'][$product_id] = $quantity;
    echo "Item added to cart!";
}
?>

<!-- Example view of the cart -->
<h2>Your Cart</h2>
<ul>
    <?php
    foreach ($_SESSION['cart'] as $id => $qty) {
        echo "<li>Product ID: $id | Quantity: $qty</li>";
    }
    ?>
</ul>
<a href="checkout.php">Proceed to Checkout</a>
