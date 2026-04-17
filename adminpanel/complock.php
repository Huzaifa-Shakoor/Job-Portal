<?php
include "connection.php";

$id = $_GET['getid'];
$qry = "UPDATE `company_info` SET `status`= 0 WHERE comp_id = $id";
$res = mysqli_query($conn, $qry);

if ($res) {
    echo '<script>
            window.location.href="companyinfo.php";
          </script>';
} else {
    echo "Error updating record: " . mysqli_error($conn);
}
?>

