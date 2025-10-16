<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "pharmacy1_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $doctor_name        = $_POST['doctorName'];
    $prescription_date  = $_POST['prescriptionDate'];
    $patient_name       = $_POST['patientName'];
    $address            = $_POST['address'];
    $patient_id         = $_POST['patientID'];

    // Handle file uploads
    $patient_photo = "";
    $prescription_file = "";

    if (!empty($_FILES['patientPhoto']['name'])) {
        $patient_photo = "uploads/" . basename($_FILES['patientPhoto']['name']);
        move_uploaded_file($_FILES['patientPhoto']['tmp_name'], $patient_photo);
    }

    if (!empty($_FILES['prescriptionFile']['name'])) {
        $prescription_file = "uploads/" . basename($_FILES['prescriptionFile']['name']);
        move_uploaded_file($_FILES['prescriptionFile']['tmp_name'], $prescription_file);
    }

    // Insert into database
    $sql = "INSERT INTO prescriptions 
            (doctor_name, prescription_date, patient_name, address, patient_id, patient_photo, prescription_file) 
            VALUES 
            ('$doctor_name', '$prescription_date', '$patient_name', '$address', '$patient_id', '$patient_photo', '$prescription_file')";

    if ($conn->query($sql) === TRUE) {
        // Redirect back to products page after success
        header("Location: products.html");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}

$conn->close();
?>
