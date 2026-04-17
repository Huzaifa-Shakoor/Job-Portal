<?php
include 'connection.php';
if (isset($_POST['submit'])) {
  $catname=$_POST['cat_name'];
  $query="INSERT INTO `task_cat`(`task_cat_name`) VALUES ('$catname')";
  $result=mysqli_query($conn, $query);
}
echo"
<script>
window.location.href= 'alltaskcat.php' ;
</script>"

  ?>
