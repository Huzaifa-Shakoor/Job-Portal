<?php
include("connection.php");
$jid = $_GET['getid'];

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

    // Initialize image variable
    $imagename = '';

    // Upload image if selected
    if (isset($_FILES['jimg']) && $_FILES['jimg']['name'] != '') {
        $imagename = $_FILES['jimg']['name'];
        $imagetmpname = $_FILES['jimg']['tmp_name'];

        // Check if the file type is valid
        $allowed_extensions = ['jpg', 'jpeg', 'png'];
        $file_extension = pathinfo($imagename, PATHINFO_EXTENSION);

        if (in_array($file_extension, $allowed_extensions)) {
            move_uploaded_file($imagetmpname, "images/" . $imagename);
        } else {
            echo "<script>alert('Invalid file format. Only JPG, JPEG, and PNG are allowed.'); window.location.href= 'Upload_Job.php'; </script>";
            exit;
        }
    }

    // Construct the query
    $query_job_post = "UPDATE `job_post` SET 
                        `job_name`='$job_name',
                        `cat_id`='$job_category',
                        `job_des`='$job_des',
                        `respo`='$job_responsibility1',
                        `job_qualification`='$job_qulification',
                        `job_benifit`='$job_benifit',
                        `job_no_vacancy`='$job_vacancy',
                        `job_min_salary`='$job_min_salary',
                        `job_max_salary`='$job_max_salary',";

    // Update the logo only if a new image is uploaded
    if ($imagename != '') {
        $query_job_post .= "`job_logo`='$imagename',";
    }

    $query_job_post .= "`job_publish_date`='$job_publish_date',
                        `job_last_date`='$job_last_date',
                        `job_city_fk`='$job_city',
                        `job_nature`='$job_nature',
                        `job_website`='$job_web',
                        `job_telephone`='$job_tel',
                        `gender`='$gen',
                        `experience`='$Experience'
                        WHERE `job_id` = $jid";

    $result_job_post = mysqli_query($conn, $query_job_post);

    if ($result_job_post) {
        echo "<script>alert('Job Updated successfully'); window.location.href= 'allpostsjob.php'; </script>";
    } else {
        echo "<script>alert('Job Update Failed'); window.location.href= 'Upload_Job.php'; </script>";
    }
}
?>
