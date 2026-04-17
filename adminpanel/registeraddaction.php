<?php
include 'connection.php';

if (isset($_POST['sub'])) {
    $uname = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['pwd'];
    $role = $_POST['role'];

    // Prepare the SQL statement
    $qry = $conn->prepare("INSERT INTO `user` (`user_name`, `user_email`, `user_password`, `role_fk`) VALUES (?, ?, ?, ?)");

    // Bind parameters to the statement
    $qry->bind_param("ssss", $uname, $email, $password, $role);

    // Execute the statement
    if ($qry->execute()) {
        echo "
        <script>
        alert('Register successfully');
        window.location.href='login.php';
        </script>
        ";
    } else {
        echo "
        <script>
        alert('Registration failed: " . $qry->error . "');
        </script>
        ";
    }

    // Close the statement
    $qry->close();
}

// Close the database connection
$conn->close();
?>

