<?php
include "header2.php"
?>
  <head>

  <link rel="stylesheet" href="./assets/css/cv.css">

  </head>
<br><br><br><br>
<br><br><br><br>
<?php

$id = $_SESSION['id'];
$qry = "SELECT `cv_id`, `user_id` FROM `cv_builder` WHERE `user_id` = $id";
$res = mysqli_query($conn,$qry);
$row = mysqli_fetch_assoc($res);
$uid = $row ['user_id'];
?>
<div class="container">
<a href="./cvupgrade.php?getid=<?php echo $id ?>" class="animate__animated animate__bounceInLeft">  <button class="btn my-3">Upgrade Your CV</button></a>
</div>
</div>
    <div class="container mt-5 animate__animated animate__bounceInDown">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card">
                    <img src="./images/cv1.png" class="card-img" alt="Card Image 1">
                    <div class="card-overlay">
                    <a href="../resume/cv2.php?getid= <?php echo $id ?> ">  <button class="btn my-3">View Cv -></button></a>
                                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <img src="./images/resume_1-1.png" class="card-img" alt="Card Image 2">
                    <div class="card-overlay">
                    <a href="../resume/cv.php?getid= <?php echo $id ?> ">  <button class="btn my-3">View Cv -></button></a>
                                </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <img src="./images/cv3.png" class="card-img" alt="Card Image 3">
                    <div class="card-overlay">
                          <a href="../resume/cv3/index.php?getid= <?php echo $id ?> ">  <button class="btn my-3">View Cv  -></button></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
<br><br><br>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<?php
include "footer.php";
?>
