<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Product</title>

  <!-- CSS link -->
  <link rel="stylesheet" href="style.css">
</head>
<body>

<?php
include 'db.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $conn->prepare("SELECT * FROM products WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $product = $stmt->get_result()->fetch_assoc();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];

    $stmt = $conn->prepare("UPDATE products SET name=?, price=?, quantity=? WHERE id=?");
    $stmt->bind_param("sdii", $name, $price, $quantity, $id);

    if ($stmt->execute()) {
        header("Location: admin_dashboard.php?msg=Product updated");
        exit;
    } else {
        echo "Error updating product.";
    }
}
?>

<div class="form-container">
  <h2>Edit Product</h2>
  <form method="POST">
      <label>Name:</label>
      <input type="text" name="name" value="<?= $product['name'] ?>" required><br>

      <label>Price:</label>
      <input type="number" step="0.01" name="price" value="<?= $product['price'] ?>" required><br>

      <label>Quantity:</label>
      <input type="number" name="quantity" value="<?= $product['quantity'] ?>" required><br>

      <button type="submit">Update</button>
  </form>
</div>

</body>
</html>
