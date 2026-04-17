<?php
include 'header.php';
include 'connection.php';
$id = isset($_SESSION['id']);
// Get the search query from the URL
$searchQuery = isset($_GET['query']) ? $_GET['query'] : '';
$searchQuery = mysqli_real_escape_string($conn, $searchQuery);

// Query to fetch jobs based on the search query
$sql = "
    SELECT 
        job_post.job_id,job_post.gender,job_post.experience, job_post.job_name, job_post.job_des, 
        job_post.job_logo, job_post.job_nature, job_post.job_last_date,job_post.status, 
        category.cat_name,category.cat_id, job_city.city_name
    FROM 
        job_post 
    LEFT JOIN 
        category ON category.cat_id = job_post.cat_id
    LEFT JOIN 
        job_city ON job_city.city_id = job_post.job_city_fk 
      WHERE 
        job_post.status = 1
        AND (
            job_post.job_name LIKE '%$searchQuery%' 
            OR job_post.job_des LIKE '%$searchQuery%'
            OR job_post.job_nature LIKE '%$searchQuery%'
            OR category.cat_name LIKE '%$searchQuery%'
            OR job_city.city_name LIKE '%$searchQuery%'
            OR job_post.gender LIKE '%$searchQuery%'
            OR job_post.experience LIKE '%$searchQuery%'
        )
";

// Execute the query
$result = mysqli_query($conn, $sql);

// Check for SQL errors
if (!$result) {
    die('Error executing query: ' . mysqli_error($conn));
}
?>

<main>
    <div class="slider-area gray-bg position-relative">
        <div class="single-slider d-flex align-items-center slider-height2">
            <div class="container">
                <div class="row">
                    <div class="col-xl-12">
                        <div class="hero-caption hero-caption2">
                            <h2 class="animate__animated animate__bounceInDown ">Search Results for '<?php echo htmlspecialchars($searchQuery, ENT_QUOTES, 'UTF-8'); ?>'</h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="job_listing_area section-bg2 plus_padding mb-5 ali">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <?php if (mysqli_num_rows($result)) { ?>
                        <div class="recent_joblist_wrap">
                            <div class="recent_joblist white-bg">
                                <div class="row align-items-center">
                                    <div class="col-md-6">
                                        <h4>Job Listing</h4>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="job_lists m-0">
                            <div class="row">
                                <?php while ($row = mysqli_fetch_assoc($result)) {
                                    $jid = $row['job_id'] ?>

                                    <div class="col-lg-12 col-md-12" data-aos="fade-down" data-aos-easing="ease-in-out" data-aos-duration="800" data-aos-once="true">
                                        <div class="single_jobs white-bg d-flex justify-content-between">
                                            <div class="jobs_left d-flex align-items-center">
                                                <div class="" style="margin-right: 15px;">
                                                    <center><img src="../company/images/<?php echo htmlspecialchars($row['job_logo']); ?>" style="height:70px;width:75px;padding-right:5px;" alt=""></center>
                                                </div>
                                                <div class="jobs_conetent">
                                                    <?php
                                                    if ($id) {
                                                        echo  ' <a href="job_details.php?getid=' .   $jid  . '">';
                                                    }else{
                                                        echo  ' <a href="login.php">';
                                                    }
                                                    ?>

                                                    <h4><?php echo htmlspecialchars($row['job_name']); ?></h4>
                                                    </a>
                                                    <p style="margin-left:10px;margin-top:10px;"><?php echo htmlspecialchars($row['cat_name']); ?></p>
                                                    <div class="links_locat d-flex align-items-center">
                                                        <div class="location">
                                                            <p><i class="fas fa-map-marker-alt"></i><?php echo htmlspecialchars($row['city_name']); ?>, PAKISTAN</p>
                                                        </div>
                                                        <div class="location">
                                                            <p><i class="far fa-clock"></i><?php echo htmlspecialchars($row['job_nature']); ?></p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="jobs_right">
                                                <div class="apply_now">
                                                    <!-- <a class="heart_mark" href="#"><i class="fa fa-heart"></i></a> -->
                                                    <?php
                                                    if ($id) {
                                                        echo  ' <a href="job_details.php?getid=' .   $jid  . '" class="boxed-btn3">Apply Now</a>';
                                                    }else{
                                                        echo  ' <a href="login.php " class="boxed-btn3">Apply Now</a>';
                                                    }
                                                    ?>
                                                    
                                                </div>
                                                <div class="date">
                                                    <p>Apply Before: <?php echo htmlspecialchars($row['job_last_date']); ?></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php } ?>
                            </div>
                        </div>
                    <?php } else {
                        // No results found
                        echo '<p>No results found for "' . htmlspecialchars($searchQuery) . '".</p>';
                    } ?>

                </div>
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
</main>

<?php include 'footer.php'; ?>
</body>

</html>