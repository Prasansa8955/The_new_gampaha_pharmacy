<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header("Location: signin.php");
    exit();
}

// Database connection
$conn = new mysqli("localhost", "root", "", "pharmacy1_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if(isset($_POST['add_product'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];

    $conn->query("INSERT INTO products (name, price, quantity) VALUES ('$name', '$price', '$quantity')");
    header("Location: admin_dashboard.php"); // reload page to show new product
    exit();
}



// Dashboard counts

$totalorders = $conn->query("SELECT COUNT(*) as total FROM orders")->fetch_assoc()['total'] ?? 0;
$totalproducts = $conn->query("SELECT COUNT(*) as total FROM products")->fetch_assoc()['total'] ?? 0;
$totalprescriptions = $conn->query("SELECT COUNT(*) as total FROM prescriptions")->fetch_assoc()['total'] ?? 0;

// Fetch table data for display

$orders = $conn->query("SELECT * FROM orders");
$products = $conn->query("SELECT * FROM products");
$prescriptions = $conn->query("SELECT * FROM prescriptions");

?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="admin.css" />

</head>
<body>

<header>
    <h1>Pharmacy Admin Dashboard</h1>
    <a href="logout.php" class="logout">Logout</a>
</header>

<nav>
    <a href="#dashboard">Dashboard</a>
   
    <a href="#orders">Orders</a>
    <a href="#products">Products</a>
    <a href="#prescriptions">Prescriptions</a>
</nav>

<section class="container" id="dashboard">
    <h2>Summary</h2>
    <div class="summary">
 
        <div class="card"><h3>Total Orders</h3><p><?= $totalorders ?></p></div>
        <div class="card"><h3>Total Products</h3><p><?= $totalproducts ?></p></div>
        <div class="card"><h3>Total Prescriptions</h3><p><?= $totalprescriptions ?></p></div>
    </div>
</section>



<section class="container" id="orders">
    <h2>Orders</h2>
    <table>
    <tr>
        <th>Order ID</th>
        <th>Customer Name</th>
        <th>Product Name</th>
        <th>Quantity</th>
        <th>Status</th>
        <th>Payment Method</th>
        <th>Order Date</th>
        <th>Actions</th>
    </tr>
    <?php if($orders) { while($row = $orders->fetch_assoc()) { ?>
    <tr>
       <td><?= htmlspecialchars($row['order_id']) ?></td>
<td><?= htmlspecialchars($row['customer_name']) ?></td>
<td><?= htmlspecialchars($row['product_name']) ?></td>
<td><?= htmlspecialchars($row['quantity']) ?></td>
<td><?= htmlspecialchars($row['status']) ?></td>
<td><?= htmlspecialchars($row['payment_method']) ?></td>
<td><?= htmlspecialchars($row['order_date']) ?></td>
<td>
    <td>
     <td>
    <?php if($row['approved'] == 0): ?>
        <a href="approve_order.php?id=<?= $row['id'] ?>" onclick="return confirm('Approve this order?');">
            <button>Approve</button>
        </a>
    <?php else: ?>
        Approved
    <?php endif; ?>
  

    <a href="delete_order.php?id=<?= $row['id'] ?>" onclick="return confirm('Delete this order?');">
        <button>Delete</button>
    </a>
</td>


    

    </tr>
    <?php } } ?>
</table>

</section>


<section class="container" id="products">
    <h2>Products</h2>

    <!-- Paste the Add Product button and form here -->
    <button id="addProductBtn">Add Product</button>

    <div id="addProductForm" style="display:none; margin: 20px 0;">
        <form method="POST">
            <input type="text" name="name" placeholder="Product Name" required>
            <input type="number" step="0.01" name="price" placeholder="Price" required>
            <input type="number" name="quantity" placeholder="Quantity" required>
            <button type="submit" name="add_product">Add Product</button>
            <button type="button" id="cancelBtn">Cancel</button>
        </form>
    </div>

    <table>
        <tr>
            <th>Name</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Actions</th>
        </tr>
        <?php if($products) { while($row = $products->fetch_assoc()) { ?>
        <tr>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['price']) ?></td>
            <td><?= htmlspecialchars($row['quantity']) ?></td>
            <td>
                <a href="edit_product.php?id=<?= $row['id'] ?>">
                    <button>Edit</button>
                </a>
                <a href="delete_product.php?id=<?= $row['id'] ?>" onclick="return confirm('Are you sure you want to delete this product?');">
                    <button>Delete</button>
                </a>
            </td>
        </tr>
        <?php } } ?>
    </table>
</section>


<section class="container" id="prescriptions">
    <h2>Prescriptions</h2>
    <table>
        <tr>
            <th>Doctor Name</th>
            <th>Prescription Date</th>
            <th>Patient Name</th>
            <th>Address</th>
            <th>Patient ID</th>
            <th>Patient Photo</th>
            <th>Prescription File</th>
            <th>Submitted At</th>
            <th>Actions</th>
        </tr>
        <?php if($prescriptions) { while($row = $prescriptions->fetch_assoc()) { ?>
        <tr>
            <td><?= $row['doctor_name'] ?></td>
            <td><?= $row['prescription_date'] ?></td>
            <td><?= $row['patient_name'] ?></td>
            <td><?= $row['address'] ?></td>
            <td><?= $row['patient_id'] ?></td>
            <td>
                <?php if(!empty($row['patient_photo'])): ?>
                    <a href="<?= $row['patient_photo'] ?>" target="_blank">
                        <button>View Photo</button>
                    </a>
                <?php endif; ?>
            </td>
            <td>
                <?php if(!empty($row['prescription_file'])): ?>
                    <a href="<?= $row['prescription_file'] ?>" target="_blank">
                        <button>View File</button>
                    </a>
                <?php endif; ?>
            </td>
            <td><?= $row['submitted_at'] ?></td>
            <td>
                <?php if(isset($row['approved']) && $row['approved']): ?>
                    Approved
                <?php else: ?>
                    <a href="approve_prescription.php?id=<?= $row['id'] ?>" onclick="return confirm('Approve this prescription?');">
                        <button>Approve</button>
                    </a>
                <?php endif; ?>
                <a href="delete_prescription.php?id=<?= $row['id'] ?>" onclick="return confirm('Delete this prescription?');">
                    <button>Delete</button>
                </a>
            </td>
        </tr>
        <?php } } ?>
    </table>
</section>


</body>
</html>
<!--Js For admin-->
<script>
// Approve Prescription
function approvePrescription(id) {
    if(!confirm("Approve this prescription?")) return;

    fetch(`approve_prescription.php?id=${id}`)
    .then(res => res.text())
    .then(data => {
        alert(data);
        location.reload(); // reload to update table
    });
}

// Approve Order
function approveOrder(id) {
    if(!confirm("Approve this order?")) return;

    fetch(`approve_order.php?id=${id}`)
    .then(res => res.text())
    .then(data => {
        alert(data);
        location.reload(); // reload to update table
    });
}
</script>
<!--for add products-->
<script>
document.getElementById('addProductBtn').addEventListener('click', function(){
    document.getElementById('addProductForm').style.display = 'block';
});

document.getElementById('cancelBtn').addEventListener('click', function(){
    document.getElementById('addProductForm').style.display = 'none';
});
</script>
