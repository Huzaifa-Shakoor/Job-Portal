<?php
require "connection.php";
$appid = $_GET['id'];
$qry = "UPDATE `apply_job` SET `status`= 1 WHERE apply_job_id = $appid";
$res = mysqli_query($conn, $qry);
header('location: approvejobpurposal.php');

?>