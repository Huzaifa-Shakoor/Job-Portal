<?php
include 'connection.php';
if (isset($_POST['submit'])) {
  $name=$_POST['name'];
  $query="INSERT INTO `gov_job`(`gov_name`) VALUES ('$name')";
  $result=mysqli_query($conn, $query);
}
echo"
<script>
window.location.href='allgovcategory.php' ;
</script>"

  ?>
