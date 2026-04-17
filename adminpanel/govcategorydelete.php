<?php
include 'connection.php';
$id=$_GET['dltid'];
$query="DELETE FROM `gov_job` WHERE gov_id ='$id'";
$result=mysqli_query($conn,$query);
echo "
<script>
alert('Deleted succesfully');
window.location.href= 'allgovcategory.php' ;
</script>";

 ?>
