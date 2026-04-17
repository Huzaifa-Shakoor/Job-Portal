<?php
include 'connection.php';
$id=$_GET['dltid'];
$query="DELETE FROM `category` WHERE cat_id ='$id'";
$result=mysqli_query($conn,$query);
echo "
<script>
alert('Deleted succesfully');
window.location.href= 'allcategory.php' ;
</script>";

 ?>
