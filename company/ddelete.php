<?php 
include 'connection.php';
$id=$_GET['id'];

$query="DELETE FROM `job_post` WHERE job_id ='$id'";
$result=mysqli_query($conn,$query);
header('location: alljobs.php');

 ?>