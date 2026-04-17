<?php
include 'connection.php';
if (isset($_POST['submit'])) {
  $name=$_POST['city_name'];
  $query="INSERT INTO `job_city`(`city_name`) VALUES ('$name')";
  $result=mysqli_query($conn, $query);
}
echo"
<script>
window.location.href= 'cities.php' ;
</script>"

  ?>

