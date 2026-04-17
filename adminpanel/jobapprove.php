<?php
require "connection.php";
$id = $_GET['id'];
$comp = $_GET['comid'];
 $qry_comp = "SELECT * FROM company_info WHERE comp_id = $comp";
 $res2 = mysqli_query($conn, $qry_comp);
 while ($roww = mysqli_fetch_array($res2)) {
   $email = $roww['comp_email'];
   }
$qry = "UPDATE `job_post` SET `status`= 1 WHERE job_id = $id";
$res = mysqli_query($conn, $qry);
echo "
<script>
   window.location.href='alljobs.php';
   </script>";

?>

