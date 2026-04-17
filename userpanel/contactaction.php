<?php
include 'connection.php';
session_start();
if (isset($_POST['sub'])) {
    $name = mysqli_real_escape_string($conn, $_POST['user_name']);
    $email = mysqli_real_escape_string($conn, $_POST['user_email']);
    $msg = mysqli_real_escape_string($conn, $_POST['message']);
    $id = $_SESSION['id'];

    $qry = "INSERT INTO `contact`( `con_message`, `con_name`, `con_email`, `jobscouser_id`) VALUES ('$msg','$name','$email','$id')";
    $res = mysqli_query($conn , $qry);
    if($res){
        echo '
        <script>
                  alert("Sended Successfully");
                window.location.href="contact.php";
        </script>
        ';
    }else{
        echo '
        <script>
                  alert("Doesnt send ");
                window.location.href="contact.php";
        </script>
        ';
    }

    


}
?>