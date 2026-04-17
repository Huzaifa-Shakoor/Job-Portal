<?php
require "connection.php";
$tid = $_GET['id'];
$qry = "UPDATE `task` SET `status`= 1 WHERE task_id = $tid";
$res = mysqli_query($conn, $qry);
echo "
<script>
   window.location.href='ApprovedTasks.php';
   </script>
"
?>
