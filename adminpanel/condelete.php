<?php
include 'connection.php';
$id=$_GET['dltid'];
$query="DELETE FROM `contact` WHERE con_id ='$id'";
$result=mysqli_query($conn,$query);
header('location: contact.php');

 ?>
