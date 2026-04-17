<?php
include 'connection.php';

$compid = $_GET['dltid'];

// Get the job_id associated with the company
$qry1 = "SELECT job_id FROM `job_post` WHERE comp_id = $compid";
$result = mysqli_query($conn, $qry1);

if ($result) {
    $row = mysqli_fetch_array($result);
    $jid = $row['job_id'] ?? null;

    // Delete from request_task table (if any tasks exist)
    $qryRequestTask = "DELETE FROM `request_task` WHERE task_id_fk IN (SELECT task_id FROM `task` WHERE company_id = $compid)";
    mysqli_query($conn, $qryRequestTask);

    // Delete from task table (if any tasks exist)
    $qryTask = "DELETE FROM `task` WHERE company_id = $compid";
    mysqli_query($conn, $qryTask);

    // Delete from apply_job table (if any job applications exist)
    if ($jid) {
        $qryApplyJob = "DELETE FROM `apply_job` WHERE job_fk = $jid";
        mysqli_query($conn, $qryApplyJob);
    }

    // Delete from job_post table
    $qryJobPost = "DELETE FROM `job_post` WHERE comp_id = $compid";
    mysqli_query($conn, $qryJobPost);

    // Finally, delete from company_info table
    $qryCompanyInfo = "DELETE FROM `company_info` WHERE comp_id = $compid";
    $resCompanyInfo = mysqli_query($conn, $qryCompanyInfo);

    if ($resCompanyInfo) {
        echo "<script>alert('Company deleted successfully');</script>";
        header('Location: companyinfo.php');
        exit(); // Ensures no further code is executed after redirection
    } else {
        echo "<script>alert('Failed to delete company information');</script>";
    }
} else {
    echo "<script>alert('Failed to retrieve job information');</script>";
}

mysqli_close($conn); // Close the database connection
?>
