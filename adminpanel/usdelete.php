<?php
include 'connection.php';

$userid = $_GET['dltid'];

// Delete from `apply_job`
$qry = "DELETE FROM `apply_job` WHERE user_id_fk = $userid";
mysqli_query($conn, $qry);

// Delete from `request_task`
$query = "DELETE FROM `request_task` WHERE user_id_fk = '$userid'";
mysqli_query($conn, $query);

// Delete from `cv_builder`
$query2 = "DELETE FROM `cv_builder` WHERE user_id = '$userid'";
mysqli_query($conn, $query2);

// Delete from `contact` where there is a foreign key constraint
$query3 = "DELETE FROM `contact` WHERE jobscouser_id = '$userid'";
mysqli_query($conn, $query3);

// Finally, delete the user from the main `jobsco_user` table
$query1 = "DELETE FROM `jobsco_user` WHERE jobsco_id = '$userid'";
$result1 = mysqli_query($conn, $query1);

if ($result1) {
    header('Location: userinfo.php');
    exit();
} else {
    echo "<script>alert('Failed to delete the user from jobsco_user');</script>";
}

mysqli_close($conn);
?>
