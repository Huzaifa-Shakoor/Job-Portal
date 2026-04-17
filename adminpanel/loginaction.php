<?php
session_start();
include 'connection.php';

if (isset($_POST['sub'])) {
    $email = $_POST['email'];
    $password = $_POST['pwd'];

    // Query to select user based on email and password
    $qry = "SELECT * FROM `user` WHERE user_email = '$email' AND user_password = '$password'";
    $result = mysqli_query($conn, $qry);

    if ($result) {
        $count = mysqli_num_rows($result);

        if ($count > 0) {
            $row = mysqli_fetch_assoc($result);
            $_SESSION['role'] = $row['role_fk'];
            $_SESSION['username'] = $row['user_name'];
            $_SESSION['id'] = $row['user_id'];

            echo "<script>alert('Login Successful');</script>";

            // Redirect based on user role
            if ($_SESSION['role'] == 1 || $_SESSION['role'] == 2) {
                echo "<script>window.location.href='index.php';</script>";
            }
        } else {
            echo "<script>alert('Invalid email or password');</script>";
            echo "<script>window.location.href='login.php';</script>";
        }
    } else {
        echo "<script>alert('Login Failed. Please try again.');</script>";
        echo "<script>window.location.href='login.php';</script>";
    }
}
?>
