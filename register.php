<?php
include 'db.php';

$firstName = $_POST['first_name'];
$lastName = $_POST['last_name'];
$gender = $_POST['gender'];
$address = $_POST['address'];
$telephone = $_POST['telephone'];
$email = $_POST['email'];
$password = $_POST['password'];

// Hash the password for security
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Check if email already exists
$sql = "SELECT * FROM users WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo " Email already registered. <a href='signup.html'>Try again</a>";
} else {
    $sql = "INSERT INTO users (first_name, last_name, gender, address, telephone, email, password)
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssss", $firstName, $lastName, $gender, $address, $telephone, $email, $hashedPassword);
    
    if ($stmt->execute()) {
        echo " Registration successful! <a href='Signin.html'>Login now</a>";
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>


