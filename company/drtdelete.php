<?php
include 'connection.php';
$id=$_GET['id'];
$query="DELETE FROM `request_task` WHERE req_task_id ='$id'";
$result=mysqli_query($conn,$query);
header('location: taskpurposal.php');

 ?>
