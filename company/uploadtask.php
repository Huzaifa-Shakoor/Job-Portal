<?php
include "connection.php";
$id = $_GET['getid'];

if (isset($_POST['submit'])) {
    $task_name = $_POST['taskname'];
    $task_category = $_POST['taskcat'];
    $task_des = $_POST['taskdes'];
    $task_dur = $_POST['taskdur'];
    $task_min_salary = $_POST['taskmins'];
    $task_max_salary = $_POST['taskmaxs'];
    $task_date = $_POST['taskdate'];

    // Prepare the SQL statement
    $stmt = $conn->prepare("INSERT INTO `task` (`task_name`, `task_cat`, `task_des`, `min_budget`, `max_budget`, `task_duration`, `task_pst_date`, `company_id`) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    
    // Bind parameters
    $stmt->bind_param("sssdssis", $task_name, $task_category, $task_des, $task_min_salary, $task_max_salary, $task_dur, $task_date, $id);

    // Execute the query
    if ($stmt->execute()) {
        echo "<script>alert('Task Posted successfully'); window.location.href = 'alltask.php'; </script>";
    } else {
        echo "<script>alert('Task Post Failed'); window.location.href = 'uploadtask.php'; </script>";
    }

    // Close the statement
    $stmt->close();
}
?>
