<?php
include 'connection.php';
if (isset($_POST['submit'])) {
  $name=$_POST['rolename'];
  $query="INSERT INTO `role`(`role_name`) VALUES ('$name')";
  $result=mysqli_query($conn, $query);
}
echo"
<script>
window.location.href= 'roleshow.php' ;
</script>"

  ?>
