<?php
session_start();
require "connection.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Retrieve form data
    $email = $_POST['email'];
    $username = $_POST['username'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    // Validate input (basic example)
    if (empty($username) || empty($phone) || empty($address)) {
        echo "All fields are required.";
        exit();
    }

    // Hash the password (replace 'password' with actual user password if applicable)
    $password = password_hash('password', PASSWORD_DEFAULT);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Prepare and bind
    $stmt = $conn->prepare("INSERT INTO `jobsco_user`( `jobsco_name`, `jobsco_email`, `jobsco_phone`, `jobsco_password`, `jobsco_address`) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss" , $username, $email , $phone , $password ,  $address);
    // INSERT INTO `jobsco_user`(`jobsco_id`, `jobsco_name`, `jobsco_email`, `jobsco_phone`, `jobsco_password`, `jobsco_address`, `jobsco_img`) VALUES ('[value-1]','[value-2]','[value-3]','[value-4]','[value-5]','[value-6]','[value-7]')
    // Execute
    if ($stmt->execute()) {
        echo "Signup successful!";
        // Optionally, you can redirect to a login page or user dashboard
        header('Location: index.php');
    } else {
        echo "Error: " . $stmt->error;
    }

    // Close connection
    $stmt->close();
    $conn->close();
}
?>
