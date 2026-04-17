<?php

include "header.php";

// Your code here...

$id = $_GET['getid'];
?>
<?php
  $query="SELECT job_post.job_id,job_post.job_name,job_post.cat_id,job_post.job_email,job_post.job_des,job_post.respo,job_post.job_qualification,job_post.gender,job_post.experience,job_post.job_benifit,job_post.job_no_vacancy,job_post.job_min_salary,job_post.job_max_salary,job_post.job_logo,job_post.job_publish_date,job_post.job_last_date,job_post.job_city_fk,job_post.job_nature,job_post.job_website,job_post.job_telephone,job_post.comp_id,category.cat_name FROM job_post INNER JOIN category ON category.cat_id=job_post.cat_id WHERE job_post.job_id = $id";
  $result=mysqli_query($conn,$query);

  ?>
<div class="slider-area gray-bg position-relative">
<div class="single-slider d-flex align-items-center slider-height2">
<div class="container">
<div class="row">

<div class="col-xl-12">
<div class="hero-caption hero-caption2">
  <?php
     $row=mysqli_fetch_array($result);
      $img = $row['job_logo'];
      $cityid = $row['job_city_fk'];
      $compid = $row['comp_id'];
  ?>
<h2><?php echo $row['job_name']; ?></h2>
</div>
</div>
</div>
</div>
</div>
</div>

<div class="job_details_area section-bg2">
<div class="container">
<div class="row">
<div class="col-lg-8">
<div class="job_details_header">
<div class="single_jobs white-bg d-flex justify-content-between">
<div class="jobs_left d-flex align-items-center">
<!-- <div class="thumb"> -->
<div class="" style="margin-right: 15px;">
<?php echo "<img src='../company/images/$img' alt='' height='150px' width='150px'>"?>
</div>
<div class="jobs_conetent">
<a href="#"><h4><?php echo $row['job_name']; ?></h4></a>
<div class="links_locat d-flex align-items-center">
<div class="location">
<?php
                                 $qry = "SELECT `city_name` FROM `job_city` WHERE city_id = $cityid";
                                 $res = mysqli_query($conn, $qry);
                                 while ($opt = mysqli_fetch_array($res)) {
                                 ?>
<p> <i class="fas fa-map-marker-alt"></i><?php echo $opt['city_name'];?>, PAKISTAN</p>
<?php
                                 }
?>
</div>
<div class="location">
<p> <i class="far fa-clock"></i> <?php echo $row['job_nature'];?></p>
</div>
<div class="location">
<?php
                      $qry = "SELECT `comp_id`, `comp_name` FROM `company_info` WHERE comp_id = $compid";
                      $res = mysqli_query($conn, $qry);
                      while ($rr = mysqli_fetch_array($res)) {
                      ?>
<a href="" style="color: Black;"><span><?php echo $rr['comp_name'];?></span></a>
<?php  } ?>
</div>
</div>
</div>
</div>
<div class="jobs_right">
<div class="apply_now">
<a class="heart_mark" href="#"> <i class="ti-heart"></i> </a>
</div>
</div>
</div>
</div>
<div class="descript_wrap white-bg">
<div class="single_wrap">
<h4>Job description</h4>
<p> <?php echo $row['job_des'];?></p>
</div>
<div class="single_wrap">
<h4>Responsibility</h4>
<p><?php echo $row['respo'];?></p>
</div>
<div class="single_wrap">
<h4>Qualifications</h4>
<p><?php echo $row['job_qualification'];?></p>
</div>
<div class="single_wrap">
<h4>Benefits</h4>
<p><?php echo $row['job_benifit'];?></p>
</div>
</div>
</div>
<div class="col-lg-4">
<div class="job_sumary">
<div class="summery_header">
<h3>Job Summery</h3>
</div>
<div class="job_content">
<ul>
<li>Published on: <span><?php echo $row['job_publish_date'];?>
</span></li>
<li>Vacancy: <span><?php echo $row['job_no_vacancy'];?></span></li>
<li>Salary: <span><?php echo $row['job_min_salary'];?> - <?php echo $row['job_max_salary'];?></span></li>
<?php
                                 $qry = "SELECT `city_name` FROM `job_city` WHERE city_id = $cityid";
                                 $res = mysqli_query($conn, $qry);
                                 $opt = mysqli_fetch_array($res);
                                 ?>
<li>Location: <span><?php echo $opt['city_name'];?>, PAKISTAN</span></li>
<li>Job Nature: <span><?php echo $row['job_nature'];?></span></li>
<li>Gender: <span><?php echo $row['gender'];?></span></li>
<li>Experience: <span><?php echo $row['experience'];?></span></li>
</ul>
</div>
</div>
<div class="share_wrap d-flex">
<span>Share at:</span>
<ul>
<li><a href="#"> <i class="fab fa-facebook-f"></i></a> </li>
<li><a href="#"> <i class="fab fa-google-plus-g"></i></a> </li>
<li><a href="#"> <i class="fab fa-twitter"></i></a> </li>
<li><a href="#"> <i class="fas fa-envelope"></i></a> </li>
</ul>
</div>

</div>
</div>
</div>
</div>

</main>
<?php
include "footer.php"
?>