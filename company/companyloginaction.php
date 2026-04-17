<?php
include 'connection.php';
session_start();

if (isset($_POST['sub'])) {
  $email = $_POST['email'];
  $password = $_POST['pwd'];
  
  // Prepare and bind
  $stmt = $conn->prepare("SELECT * FROM `company_info` WHERE comp_email = ? AND comp_password = ?");
  $stmt->bind_param("ss", $email, $password);
  
  $stmt->execute();
  $result = $stmt->get_result();

  if ($result) {
    $count = $result->num_rows;
    if ($count > 0) {
      $row = $result->fetch_assoc();
      
      // Debugging: Print the fetched row
      error_log(print_r($row, true));  // Log the fetched data
      
      // Check if the company status is 0
      if ($row['status'] == 0) {
        echo "<script> alert('Your panel is locked by admin.'); window.location.href='companylogin.php'; </script>";
      } else {
        $_SESSION['name'] = $row['comp_name'];
        $_SESSION['id'] = $row['comp_id'];
        $_SESSION['email'] = $row['comp_email'];
        
        // Debugging: Print session ID
        error_log("Session ID set to: " . $_SESSION['id']);  // Log the session ID
        
        $compid = $_SESSION['id'];

        echo "<script> alert('Login Successful'); window.location.href='../company/index.php?compid=$compid'; </script>";
      }
    } else {
      echo "<script> alert('Login Failed'); window.location.href='companylogin.php'; </script>";
    }
  } else {
    echo "Error: " . mysqli_error($conn);
  }

  $stmt->close();
}
?>
