<?php
session_start();
include 'connection.php';

if (isset($_POST['sub'])) {
  $email = mysqli_real_escape_string($conn, $_POST['email']);
  $password = mysqli_real_escape_string($conn, $_POST['pwd']);
  
  $qry = "SELECT * FROM `jobsco_user` WHERE jobsco_email = '$email' AND jobsco_password = '$password'";
  $result = mysqli_query($conn, $qry);

  if ($result) {
    $count = mysqli_num_rows($result);
    if ($count > 0) {
      $row = mysqli_fetch_assoc($result);
      $_SESSION['name'] = $row['jobsco_name'];
      $_SESSION['id'] = $row['jobsco_id'];
      $_SESSION['email'] = $row['jobsco_email'];
      $id =$_SESSION['id'] ;
      
      echo "<script> alert('Login Successful'); window.location.href='index.php?getid=$id'; </script>";
    } else {
      echo "<script> alert('Login Failed'); window.location.href='login.php'; </script>";
    }
  } else {
    echo "Error: " . mysqli_error($conn);
  }
}
?>
