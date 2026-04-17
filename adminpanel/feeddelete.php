<?php
include 'connection.php';
$id=$_GET['dltid'];
$query="DELETE FROM `feedback` WHERE feed_id ='$id'";
$result=mysqli_query($conn,$query);
header('location: feedback.php');

 ?>
