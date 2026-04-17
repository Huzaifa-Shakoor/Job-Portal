<?php
include 'connection.php';
$id=$_GET['id'];
$query="DELETE FROM `task` WHERE task_id ='$id'";
$result=mysqli_query($conn,$query);
header('location: ApprovedTasks.php');

 ?>
