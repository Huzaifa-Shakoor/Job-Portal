<?php
include 'connection.php';
session_start();
$id = $_SESSION['id'];

if (isset($_POST['sub'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $designation = mysqli_real_escape_string($conn, $_POST['designation']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $url = mysqli_real_escape_string($conn, $_POST['url']);
    $objective = mysqli_real_escape_string($conn, $_POST['objective']);
    $education = mysqli_real_escape_string($conn, $_POST['education']);
    $skills = mysqli_real_escape_string($conn, $_POST['skills']);
    $experience = mysqli_real_escape_string($conn, $_POST['experience']);

    if (isset($_FILES['img']) && $_FILES['img']['error'] == UPLOAD_ERR_OK) {
        $imagename = mysqli_real_escape_string($conn, $_FILES['img']['name']);
        $imagetmpname = $_FILES['img']['tmp_name'];
        $target_dir = "./images/";
        $target_file = $target_dir . basename($imagename);

        if (move_uploaded_file($imagetmpname, $target_file)) {
            $qry = "INSERT INTO `cv_builder` (`img`, `name`, `feild`, `address`, `email`, `phone`, `web_link`, `objective`, `education`, `experience`, `skill`, `user_id`) 
                    VALUES ('$imagename', '$name', '$designation', '$address', '$email', '$phone', '$url', '$objective', '$education', '$experience', '$skills', '$id')";

            $result = mysqli_query($conn, $qry);

            if ($result) {
                echo "
                <script>
                window.location.href='./cvcard.php';
                </script>
                ";
            } else {
                echo "
                <script>
                alert('Error submitting form');
                window.location.href='cvform.php';
                </script>
                ";
            }
        } else {
            echo "
            <script>
            alert('Error uploading file');
            window.location.href='cvform.php';
            </script>
            ";
        }
    } else {
        echo "
        <script>
        alert('File upload error');
        window.location.href='cvform.php';
        </script>
        ";
    }
}
?>
