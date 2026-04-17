<?php
include "header.php";
?>

<?php
$gid = $_GET['getid'];
?>

<head>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>

<div class="slider-area gray-bg position-relative">
  <div class="single-slider d-flex align-items-center slider-height2">
    <div class="container">
      <div class="row">
        <div class="col-xl-12">
          <?php
          // Ensure database connection is established
          if (!$conn) {
              die("Connection failed: " . mysqli_connect_error());
          }
          ?>

        <?php
          // Corrected SQL query
          $query = "SELECT gov_job_post.gj_id, gov_job_post.gj_name, gov_job_post.gj_detail, gov_job_post.gj_pic, gov_job_post.gj_logo, gov_job_post.gj_website, gov_job_post.g_id_fk, gov_job.gov_id 
                    FROM gov_job_post 
                    INNER JOIN gov_job ON gov_job_post.g_id_fk = gov_job.gov_id 
                    WHERE gov_job.gov_id = $gid";
          $result = mysqli_query($conn, $query);
          ?>
          <div class="hero-caption hero-caption2">
          <?php
          $query1 = "SELECT gov_name FROM gov_job WHERE gov_id = $gid";
          $result1 = mysqli_query($conn, $query1);
          if ($result1) {
              $opt = mysqli_fetch_array($result1);
          }
          ?>
          <h2><?php echo isset($opt['gov_name']) ? $opt['gov_name'] : ''; ?></h2>
        </div>
        <?php
          if (mysqli_num_rows($result) > 0) {
              while ($row = mysqli_fetch_array($result)) {
                  $img = $row['gj_logo'];
                  $gov = $row['g_id_fk'];
          ?>
    
          <?php } // End of while loop 
          }else {
                echo "<p>No job listings available.</p>";
            }
          ?>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="job_listing_area section-bg2 plus_padding">
  <div class="container">
    <div class="row">
      <!-- <div class="col-lg-3">
        <div class="job_filter white-bg">
          <div class="form_inner white-bg">
            <h3>Filter</h3>
            <form action="#">
              <div class="row">
                 Filters here -->
              <!-- </div>
            </form>
          </div>
          <div class="reset_btn">
            <button class="boxed-btn3 w-100" type="submit">Reset</button>
          </div>
        </div>
      </div>  -->
      <div class="col-lg-12">
        <div class="recent_joblist_wrap">
          <div class="recent_joblist white-bg ">
            <div class="row align-items-center">
              <div class="col-md-6">
                <h4>Job Listing</h4>
              </div>
            </div>
          </div>
        </div>
        <div class="job_lists m-0">
          <div class="row">
            <?php
            // Display job listing
            // Ensure data is fetched again as while loop in previous section has consumed it
            $result = mysqli_query($conn, $query);
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_array($result)) {
            ?>
            <div class="col-lg-12 col-md-12">
              <div class="single_jobs white-bg d-flex justify-content-between">
                <div class="jobs_left d-flex align-items-center">
                  <div class="" style="margin-right: 15px;">
                    <?php echo "<center> <img src='../adminpanel/$img' style='height:60px;width:65px;padding-right:5px;' alt=''></center>"; ?>
                  </div>
                  <div class="jobs_conetent " style="margin-right: 5px;">
                    <h4><?php echo $row['gj_name']; ?></h4>
                    
                    <div class="links_locat d-flex align-items-center">
                    
                      <div class="location">
                        <p> <i class="fas fa-map-marker-alt"></i> PAKISTAN</p>
                      </div>
                      <div class="location">
                        <p>GOVERNMENT SECTOR: <span style="font-weight: bold; color: black;"><?php echo $opt['gov_name']; ?></span></p>
                      </div>
                      <div class="location">
                        <p>Post By: <span style="font-weight: bold; color: black;">Jobsco</span></p>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="jobs_right">
                  <div class="apply_now">
                    <a target="_blank" class="heart_mark" href="../adminpanel/<?php echo $row['gj_pic']; ?>"> <i class="fa fa-eye"></i> </a>
                    <a target="_blank" href="<?php echo $row['gj_website']; ?>" class="boxed-btn3">Visit Website</a>
                  </div>
                </div>
              </div>
            </div>
            <?php
                }
            } else {
                echo "<p>No job listings available.</p>";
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

<?php
include "footer.php";
?>