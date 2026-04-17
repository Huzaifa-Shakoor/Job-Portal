<?php
include 'connection.php';
$id=$_GET['dltid'];
$query="DELETE FROM `job_city` WHERE city_id ='$id'";
$result=mysqli_query($conn,$query);
echo "
<script>
alert('Deleted succesfully');
window.location.href= 'cityadd.php' ;
</script>";

 ?>
