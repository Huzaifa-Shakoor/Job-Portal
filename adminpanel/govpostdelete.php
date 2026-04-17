<?php
include 'connection.php';
$id=$_GET['dltid'];
$query="DELETE FROM `gov_job_post` WHERE gj_id ='$id'";
$result=mysqli_query($conn,$query);
echo "
<script>
alert('Deleted succesfully');
window.location.href= 'govjobshow.php' ;
</script>";

 ?>
