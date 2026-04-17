<?php
require "connection.php";
$id = $_GET['id'];
$qry = "UPDATE `request_task` SET `status`= 1 WHERE req_task_id = $id";
$res = mysqli_query($conn, $qry);
header('location: approvetask.php');

?>