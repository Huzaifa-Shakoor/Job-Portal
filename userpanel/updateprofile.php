<?php
include "header2.php"
?>
<?php
$id = $_SESSION['id'];
?>
<div class="job_listing_area section-bg2 plus_padding">
 
<form action="#" method="POST" enctype="multipart/form-data">
    <div class="register-form-area section-padding">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-6 col-lg-7 col-md-10">
                    <div class="register-form text-center">

                        <div class="register-heading">
                            <span>Update Profile</span>
                        </div>
                        <?php
                        $query = "SELECT * from jobsco_user WHERE jobsco_id = $id";
                        $result = mysqli_query($conn, $query);
                        while ($row = mysqli_fetch_array($result)) {

                        ?>
                            <div class="input-box">
                                <div class="single-input-fields">
                                    <label>Full name</label>
                                    <input type="text" name="name" required value="<?php echo $row['jobsco_name']; ?>">
                                </div>
                                <div class="single-input-fields">
                                    <label>Image</label>
                                    <input type="file" name="img" >
                                </div>
                                <div class="single-input-fields">
                                    <label>Email Address</label>
                                    <input type="email" name="email" required value="<?php echo $row['jobsco_email'];?>">
                                </div>
                                <div class=" single-input-fields">
    <div class="single-input-fields">
        <label>Address</label>
        <input type="text" name="add" required value="<?php echo $row['jobsco_address']; ?>">
    </div>
                                    <label>Phone Number</label>
                                    <input type="number" name="number" required value="<?php echo $row['jobsco_phone']; ?>">
                                </div>
                                <div class="single-input-fields">
                                    <label>Password</label>
                                    <input type="password" name="pwd" required value="<?php echo $row['jobsco_password']; ?>">
                                </div>

                            </div>

                            <div class="register-footer">
                                <button class="btn login-btn" type="submit" name="sub">Update</button>
                            </div>
                        <?php
                        }
                        ?>

                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
<?php
include "connection.php";
if (isset($_POST['sub'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $number = mysqli_real_escape_string($conn, $_POST['number']);
    $add = mysqli_real_escape_string($conn, $_POST['add']);
    $password = mysqli_real_escape_string($conn, $_POST['pwd']);

    if (isset($_FILES['img']) && $_FILES['img']['error'] == UPLOAD_ERR_OK) {
        $imagename = mysqli_real_escape_string($conn, $_FILES['img']['name']);
        $imagetmpname = $_FILES['img']['tmp_name'];
        $target_dir = "./images/";
        $target_file = $target_dir . basename($imagename);
        move_uploaded_file($imagetmpname, $target_file);
    }

    // Assuming $id is defined somewhere
    if (isset($id)) {
        $insert_qry = "UPDATE `jobsco_user` SET 
                        `jobsco_name`='$name',
                        `jobsco_email`='$email',
                        `jobsco_phone`='$number',
                        `jobsco_password`='$password',
                        `jobsco_address`='$add',
                        `jobsco_img`='$imagename' 
                        WHERE `jobsco_id` = $id";
                        
        $result = mysqli_query($conn, $insert_qry);

        if ($result) {
            echo "<script>
                    alert('Profile updated successfully');
                    window.location.href='myprofile.php';
                  </script>";
        } else {
            echo "<script>
                    alert('Profile update failed: " . mysqli_error($conn) . "');
                  </script>";
        }
    } else {
        echo "<script>
                alert('User ID is missing.');
              </script>";
    }
}


?>

</main>
<?php
include "footer.php";
?>