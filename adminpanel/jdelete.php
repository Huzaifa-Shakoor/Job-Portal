<?php
include 'connection.php';
$id=$_GET['id'];
$query="DELETE FROM `apply_job` WHERE apply_job_id ='$id'";
$result=mysqli_query($conn,$query);
header('location: jobpurposalstatus.php');

 ?>
