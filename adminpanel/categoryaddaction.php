<?php
include 'connection.php';
if (isset($_POST['submit'])) {
  $name=$_POST['c_name'];
  $query="INSERT INTO `category`(`cat_name`) VALUES ('$name')";
  $result=mysqli_query($conn, $query);
}
echo"
<script>
window.location.href= 'allcategory.php' ;
</script>"

  ?>
