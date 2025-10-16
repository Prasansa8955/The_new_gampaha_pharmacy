<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Check if prescription ID is provided
if (!isset($_GET['id'])) {
    header("Location: admin_dashboard.php");
    exit();
}

$id = intval($_GET['id']); // sanitize input

// Database connection
$conn = new mysqli("localhost", "root", "", "pharmacy1_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Delete the prescription
$sql = "DELETE FROM prescriptions WHERE id = $id";
if ($conn->query($sql) === TRUE) {
    // Redirect back to dashboard with a success message
    header("Location: admin_dashboard.php?msg=Prescription+Deleted");
    exit();
} else {
    // Show error if deletion fails
    echo "Error deleting prescription: " . $conn->error;
}
?>
