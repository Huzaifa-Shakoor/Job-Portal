<?php
session_start();
include "connection.php";
if (isset($_POST['sub'])) {
                $feed = $_POST['feedback'];
                $fedname = $_SESSION['name'];
                $fedid =  $_SESSION['id'];
                // INSERT INTO `feedback`( `feed_msg`, `user_id`, `user_name`) VALUES ('$feed','$fedname','$fedid') 
                $qry = "INSERT INTO `feedback`( `feed_msg`, `user_id`, `user_name`) VALUES ('$feed','$fedid','$fedname')";
                $result = mysqli_query($conn, $qry);
                echo "
        <script>
        window.location.href='index.php';
        </script>
        ";
            }
            ?>