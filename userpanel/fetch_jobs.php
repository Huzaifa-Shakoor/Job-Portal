<?php
include 'connection.php'; // Include your database connection

$keyword = isset($_POST['keyword']) ? $_POST['keyword'] : '';
$location = isset($_POST['location']) ? $_POST['location'] : '';

// Base query
$query = "SELECT gov_job_post.gj_id, gov_job_post.gj_name, gov_job_post.gj_detail, gov_job_post.gj_pic, gov_job_post.gj_logo, gov_job_post.gj_website, gov_job_post.g_id_fk, gov_job.gov_id 
          FROM gov_job_post 
          INNER JOIN gov_job ON gov_job_post.g_id_fk = gov_job.gov_id 
          WHERE 1";

// Add keyword filter if it's set
if (!empty($keyword)) {
    $query .= " AND gov_job_post.gj_name LIKE '%$keyword%'";
}

// Add location filter if it's set
if (!empty($location)) {
    $query .= " AND gov_job.gov_id = '$location'";
}

$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_array($result)) {
        $img = $row['gj_logo'];
        $gov = $row['g_id_fk'];
        ?>
        <div class="col-lg-12 col-md-12"  data-aos="fade-down"  data-aos-easing="ease-in-out" data-aos-duration="800" data-aos-once="true">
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
                    <?php
                    $query1 = "SELECT gov_name FROM gov_job WHERE gov_id = $gov";
                    $result1 = mysqli_query($conn, $query1);
                    if ($result1) {
                        $opt = mysqli_fetch_array($result1);
                    ?>
                    <p>GOVERNMENT SECTOR: <span style="font-weight: bold; color: black;"><?php echo $opt['gov_name']; ?></span></p>
                    <?php } ?>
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
