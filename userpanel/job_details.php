<?php

include "header.php";

// Your code here...

$id = $_GET['getid'];
?>
<?php
  $query="SELECT job_post.job_id,job_post.gender,job_post.experience,job_post.job_name,job_post.cat_id,job_post.job_email,job_post.job_des,job_post.job_respo_fk,job_post.job_qualification,job_post.job_benifit,job_post.job_no_vacancy,job_post.job_min_salary,job_post.job_max_salary,job_post.job_logo,job_post.job_publish_date,job_post.job_last_date,job_post.job_city_fk,job_post.job_nature,job_post.job_website,job_post.job_telephone,job_post.comp_id,category.cat_name FROM job_post INNER JOIN category ON category.cat_id=job_post.cat_id WHERE job_post.job_id = $id";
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
      $respoid = $row['job_respo_fk'];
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
<?php echo "<img src='../company/images/$img' alt='' width='130px' height='130px'>"?>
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
<p><?php echo $respoid ?></p>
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
<div class="apply_job_form white-bg">
<h4>Apply for the job</h4>
<form action="applyjobaction.php?getid=<?php echo $row['job_id'] ?>" method="POST" enctype="multipart/form-data">
<div class="row">
  <div class="col-md-6">
    <div class="input_field">
      <input type="text" required placeholder="Your name" name="username">
    </div>
  </div>
  <div class="col-md-6">
    <div class="input_field">
      <input type="text" required placeholder="Email" name="email">
    </div>
  </div>
  <div class="col-md-12">
    <div class="input_field">
      <input type="text" placeholder="Website/Portfolio link (OPTIONAL)" name="link">
    </div>
  </div>
  <div class="col-md-12">
    <div class="input-group">
      <div class="input-group-prepend">
        <button type="button" id="inputGroupFileAddon03">
          <i class="fas fa-cloud-upload-alt" aria-hidden="true"></i>
        </button>
      </div>
      <div class="custom-file">
        <input type="file" required class="custom-file-input" id="inputGroupFile03" aria-describedby="inputGroupFileAddon03" name="cv">
        <label class="custom-file-label" for="inputGroupFile03">Upload CV</label>
      </div>
    </div>
  </div>
  <div class="col-md-12">
    <div class="input_field">
      <textarea name="coverletter" required cols="30" rows="10" placeholder="Coverletter"></textarea>
    </div>
  </div>
  <div class="col-md-12">
    <div class="submit_btn">
      <?php
      if (isset($_SESSION['name'])) {
        echo '
        <button type="button"  class="boxed-btn3 w-100" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
          Apply Now
        </button>
        ';
      } else {
        echo '<a href="login.php"><button class="boxed-btn3 w-100" type="button">Apply Now</button></a>';
      }
      ?>
      <!-- Modal Start -->
      <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h1 class="modal-title fs-5" id="staticBackdropLabel">You Really Want Send Your Details</h1>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              Click AGREE for sent details and click close to unsend your details .
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
             <button type="submit"  name="sub" class="btn btn-primary">Agree</button>
            </div>
          </div>
        </div>
      </div>
      <!-- Modal End -->
    </div>
  </div>
</div>
</form>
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

<div class="job_location_wrap">
<div class="job_lok_inner">
<div id="map" style="height: 200px;"></div>
<script>
                              function initMap() {
                                var uluru = {lat: -25.363, lng: 131.044};
                                var grayStyles = [
                                {
                                    featureType: "all",
                                    stylers: [
                                    { saturation: -90 },
                                    { lightness: 50 }
                                    ]
                                },
                                {elementType: 'labels.text.fill', stylers: [{color: '#ccdee9'}]}
                                ];
                                var map = new google.maps.Map(document.getElementById('map'), {
                                  center: {lat: -31.197, lng: 150.744},
                                  zoom: 9,
                                  styles: grayStyles,
                                  scrollwheel:  false
                              });
                            }
                            
                        </script>
<script src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d8441.110405370626!2d67.03265415517966!3d24.930519498155668!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3eb33f90157042d3%3A0x93d609e8bec9a880!2sAptech%20Computer%20Education%20North%20Nazimabad%20Center!5e0!3m2!1sen!2s!4v1721416655544!5m2!1sen!2sI&amp;callback=initMap"></script>
</div>
</div>
</div>
</div>
</div>
</div>

</main>
<?php
include "footer.php"
?>