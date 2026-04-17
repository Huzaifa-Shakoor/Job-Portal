<?php
include 'connection.php';
$id= $_GET['id'];
$qry = "DELETE FROM `apply_job` WHERE job_fk = $id";
$res=mysqli_query($conn,$qry);
header('location: alljobs.php');

 ?>
