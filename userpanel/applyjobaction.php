<?php
session_start();
include "connection.php";
$jid = $_GET['getid'];
if (isset($_POST['sub'])) {
  $username = mysqli_real_escape_string($conn, $_POST['username']);
  $email = mysqli_real_escape_string($conn, $_POST['email']);
  $link = mysqli_real_escape_string($conn, $_POST['link']);
  $cv = $_FILES['cv'];
  $coverletter = mysqli_real_escape_string($conn, $_POST['coverletter']);
  $id = isset($_SESSION['id']) ? $_SESSION['id'] : null;

  $imagename = $_FILES['cv']['name'];
  $imagetmpname = $_FILES['cv']['tmp_name'];
  $imagepath = "images/" . $imagename;
  if (move_uploaded_file($imagetmpname, $imagepath)) {
    $qry = "INSERT INTO `apply_job`(`username`, `email`, `link`, `CV`, `coverletter`, `user_id_fk`,`job_fk`) VALUES ('$username','$email','$link','$imagename','$coverletter','$id','$jid')";
    $result = mysqli_query($conn, $qry);
    if ($result) {
      echo "
      <script>
      window.location.href='myprofile.php';
      </script>
      ";
    } else {
      echo "
      <script>
      alert('Request Sent Failed');
      window.location.href='index.php';
      </script>
      ";
    }
  } else {
    echo "
    <script>
    alert('Failed to upload file.');
    window.location.href='index.php';
    </script>
    ";
  }
}
?>