<?php
include "header.php"
?>
<?php
$compid = $_GET['getid'];
?>

<div class="slider-area gray-bg position-relative">
<div class="single-slider d-flex align-items-center slider-height2">
<div class="container">
<div class="row">
<div class="col-xl-12">
<div class="hero-caption hero-caption2">
<?php $query="SELECT `comp_name` FROM company_info where comp_id = $compid";
               $result=mysqli_query($conn,$query);
               while ($row=mysqli_fetch_array($result)) { ?>
              
<h3><?php echo $row['comp_name'];?></h3>

<?php } ?>
</div>
</div>
</div>
</div>
</div>
</div>


<div class="job_listing_area section-bg2 plus_padding">
<div class="container">
<div class="row">

<div class="col-lg-12">
<div class="recent_joblist_wrap">
<div class="recent_joblist white-bg ">
<div class="row align-items-center">
<div class="col-md-6">
<h4>Job Listing By Companies</h4>
</div>
<div class="col-md-6">
<!-- <div class="serch_cat d-flex justify-content-end">
<select>
<option data-display="Most Recent">Most Recent</option>
<option value="1">Marketer</option>
<option value="2">Wordpress </option>
<option value="4">Designer</option>
</select>
</div> -->
</div>
</div>
</div>
</div>
<div class="job_lists m-0">
<div class="row">
  <?php
  $query="SELECT job_post.job_id,job_post.status,job_post.job_name,job_post.cat_id,job_post.job_email,job_post.job_des,job_post.respo,job_post.gender,job_post.experience,job_post.job_qualification,job_post.job_benifit,job_post.job_no_vacancy,job_post.job_min_salary,job_post.job_max_salary,job_post.job_logo,job_post.job_publish_date,job_post.job_last_date,job_post.job_city_fk,job_post.job_nature,job_post.job_website,job_post.job_telephone,job_post.comp_id,company_info.comp_name FROM job_post INNER JOIN company_info ON company_info.comp_id=job_post.comp_id WHERE company_info.comp_id = $compid AND job_post.status = 1";
  $result=mysqli_query($conn,$query);
   while ($row=mysqli_fetch_array($result)){
    $img = $row['job_logo'];
    $cityid = $row['job_city_fk'];
    $compid = $row['comp_id'];
  ?>
<div class="col-lg-12 col-md-12">
<div class="single_jobs white-bg d-flex justify-content-between">
<div class="jobs_left d-flex align-items-center">
<div class="" style="margin-right: 15px;">
                      <?php echo "<center> <img src='../company/images/$img' style='height:70px;width:75px;padding-right:5px;' alt=''></center>"; ?>
                    </div>
<div class="jobs_conetent">
<?php
  $id = isset($_SESSION['id']);
  if($id){
    echo '<a href="job_details.php?getid=' . $row['job_id'] . '"><h4>' . $row['job_name'] . '</h4></a>';
    
  }else{
    echo '<a href="login.php"><h4>' . $row['job_name'] . '</h4></a>';

  }
  ?>
<?php
                      $qry = "SELECT `comp_id`, `comp_name` FROM `company_info` WHERE comp_id = $compid";
                      $res = mysqli_query($conn, $qry);
                      while ($rr = mysqli_fetch_array($res)) {
                      ?>
                        <p style="margin-left:10px;margin-TOP:10px;"><?php echo $rr['comp_name']; ?></p>
                      <?php
                      }
                      ?>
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
</div>
</div>
</div>
<div class="jobs_right">
<div class="apply_now">
<a class="heart_mark" href="#"> <i class="fa fa-heart"></i> </a>
<?php
if($id){
  echo '<a href="job_details.php?getid='. $row['job_id'] .'" class="boxed-btn3">Apply Now</a>
';
}else{
  echo '<a href="login.php" class="boxed-btn3">Apply Now</a>
';}
?></div>
<div class="date">
<p>Date line: <?php echo $row['job_last_date'];?></p>

</div>
</div>
</div>
</div>
<?php
   }
?>
</div>
<div class="row">
<div class="col-lg-12">
<div class="pagination_wrap">
<ul>
<li><a href="#"> <i class="ti-angle-left"></i> </a></li>
<li><a href="#"><span>01</span></a></li>
<li><a href="#"><span>02</span></a></li>
<li><a href="#"> <i class="ti-angle-right"></i> </a></li>
</ul>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>

</main>
<?php
include "footer.php";
?>
