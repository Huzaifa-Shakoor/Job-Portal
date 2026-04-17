<?php
require "connection.php";
if (isset($_POST['submit'])) {

    // Get and escape input values
    $gov_name = mysqli_real_escape_string($conn, $_POST['govname']);
    $gov_des = mysqli_real_escape_string($conn, $_POST['govdet']);
    $gov_website = mysqli_real_escape_string($conn, $_POST['govweb']);
    $gov_category = mysqli_real_escape_string($conn, $_POST['selectcat']);
    $img = $_FILES["govimg"];
    $pdf = $_FILES["govpdf"];

    // Image upload
    $imagename = $img['name'];
    $actualpath = $img['tmp_name'];
    $mypath = "images/" . $imagename;
    if (!move_uploaded_file($actualpath, $mypath)) {
        die("Failed to upload image.");
    }

    // PDF upload
    $pdfname = $pdf['name'];
    $myactualpath = $pdf['tmp_name'];
    $mypdfpath = "images/" . $pdfname;
    if (!move_uploaded_file($myactualpath, $mypdfpath)) {
        die("Failed to upload PDF.");
    }

    // Insert query
    $query1 = "INSERT INTO `gov_job_post` (`gj_name`, `gj_detail`, `gj_pic`, `gj_logo`, `gj_website`, `g_id_fk`) VALUES ('$gov_name', '$gov_des', '$mypath', '$mypdfpath', '$gov_website', '$gov_category')";
    if (!mysqli_query($conn, $query1)) {
        die("Error: " . mysqli_error($conn));
    }

    echo "
    <script>
    window.location.href='govjobshow.php';
    </script>
    ";

    mysqli_close($conn);
}
?>
