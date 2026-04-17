<?php
require 'connection.php';

if (isset($_GET['dltid'])) {
    $feedback_id = $_GET['dltid'];

    // Ensure the ID is sanitized
    $feedback_id = intval($feedback_id);

    // Construct the SQL query
    $qry = "UPDATE feedback SET status = 1 WHERE feed_id = $feedback_id";

    // Execute the query
     $res  = mysqli_query($conn, $qry);
     echo "
     <script>
window.location.href= 'feedback.php' ;
</script>";
}
?>
