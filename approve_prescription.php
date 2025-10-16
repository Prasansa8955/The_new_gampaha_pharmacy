<?php
session_start();

// Only admin can approve
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    exit("Unauthorized");
}

// Check if prescription ID is provided
if (!isset($_GET['id'])) {
    exit("No prescription ID provided");
}

$id = intval($_GET['id']); // sanitize input

// Database connection
$conn = new mysqli("localhost", "root", "", "pharmacy1_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Update prescription as approved
$update = $conn->query("UPDATE prescriptions SET approved=1 WHERE id=$id");
if (!$update) {
    exit("Error updating prescription: " . $conn->error);
}

// Get patient ID from the prescription
$result = $conn->query("SELECT patient_id FROM prescriptions WHERE id=$id");
$row = $result->fetch_assoc();
$patient_id = $row['patient_id'] ?? null;

// Insert notification if patient_id exists
if ($patient_id) {
    $message = "Your prescription has been approved.";
    $conn->query("INSERT INTO notifications (patient_id, message) VALUES ('$patient_id', '$message')");
}

echo "Prescription approved successfully!";
?>
