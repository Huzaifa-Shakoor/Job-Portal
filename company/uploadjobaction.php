<?php
include("connection.php");
session_start();
$id = $_SESSION['id'];
$email = $_SESSION['email'];

if (isset($_POST['submit'])) {
    $job_name = mysqli_real_escape_string($conn, $_POST['jobname']);
    $job_category = mysqli_real_escape_string($conn, $_POST['cat']);
    $job_des = mysqli_real_escape_string($conn, $_POST['des']);
    $job_responsibility1 = mysqli_real_escape_string($conn, $_POST['respo']);
    $job_qulification = mysqli_real_escape_string($conn, $_POST['jqualification']);
    $job_benifit = mysqli_real_escape_string($conn, $_POST['jbenifit']);
    $job_vacancy = mysqli_real_escape_string($conn, $_POST['jvac']);
    $job_min_salary = mysqli_real_escape_string($conn, $_POST['jminsalary']);
    $job_max_salary = mysqli_real_escape_string($conn, $_POST['jmaxsalary']);
    $job_publish_date = mysqli_real_escape_string($conn, $_POST['jpdate']);
    $job_last_date = mysqli_real_escape_string($conn, $_POST['jldate']);
    $job_city = mysqli_real_escape_string($conn, $_POST['jcity']);
    $job_nature = mysqli_real_escape_string($conn, $_POST['jnat']);
    $Experience = mysqli_real_escape_string($conn, $_POST['expo']);
    $gen = mysqli_real_escape_string($conn, $_POST['gen']);
    $job_web = mysqli_real_escape_string($conn, $_POST['jweb']);
    $job_tel = mysqli_real_escape_string($conn, $_POST['jtele']);

    // Upload image
    if (isset($_FILES['jimg'])) {
        $imagename = $_FILES['jimg']['name'];
        $imagetmpname = $_FILES['jimg']['tmp_name'];
        move_uploaded_file($imagetmpname, "images/" . $imagename);
    }

    // Insert job post
    $query_job_post = "INSERT INTO `job_post`(`job_name`, `cat_id`, `job_email`, `job_des`, `respo`, `job_qualification`, `job_benifit`, `job_no_vacancy`, `job_min_salary`, `job_max_salary`, `job_logo`, `job_publish_date`, `job_last_date`, `job_city_fk`, `job_nature`, `job_website`, `job_telephone`, `gender`, `experience`, `comp_id`) 
                        VALUES ('$job_name','$job_category','$email','$job_des','$job_responsibility1','$job_qulification','$job_benifit','$job_vacancy','$job_min_salary','$job_max_salary','$imagename','$job_publish_date','$job_last_date','$job_city','$job_nature','$job_web','$job_tel','$gen','$Experience','$id')";
    $result_job_post = mysqli_query($conn, $query_job_post);

    if ($result_job_post) {
        echo "<script>alert('Job Posted successfully'); window.location.href= 'allpostsjob.php'; </script>";
    } else {
        echo "<script>alert('Job Post Failed'); window.location.href= 'Upload_Job.php'; </script>";
    }
}
?>
