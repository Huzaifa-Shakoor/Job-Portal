<?php
include 'connection.php';

if (isset($_POST['sub'])) {
    $uname = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $add = mysqli_real_escape_string($conn, $_POST['add']);
    $phone = mysqli_real_escape_string($conn, $_POST['number']);
    $password = mysqli_real_escape_string($conn, $_POST['pwd']);

    // Check if email already exists
    $checkEmailQry = "SELECT * FROM `jobsco_user` WHERE jobsco_email = '$email'";
    $checkResult = mysqli_query($conn, $checkEmailQry);

    if ($checkResult) {
        if (mysqli_num_rows($checkResult) > 0) {
            // Email already exists
            echo "<script>
                    alert('Email is already in use.');
                    window.location.href='signup.php';
                  </script>";
        } else {
            // Email does not exist, proceed with insertion
            $qry = "INSERT INTO `jobsco_user` (`jobsco_name`, `jobsco_email`, `jobsco_phone`, `jobsco_password`, `jobsco_address`) 
                    VALUES ('$uname', '$email', '$phone', '$password', '$add')";
            $result = mysqli_query($conn, $qry);

            if ($result) {
                echo "<script>
                        alert('Register successfully');
                        window.location.href='login.php';
                      </script>";
            } else {
                echo "<script>
                        alert('Error: " . mysqli_error($conn) . "');
                        window.location.href='signup.php';
                      </script>";
            }
        }
    } else {
        echo "Error: " . mysqli_error($conn);
    }

    mysqli_close($conn);
}
?>
