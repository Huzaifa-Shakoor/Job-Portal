<?php
include "header.php";
?>

<div class="slider-area position-relative ">

    <div class="single-sliders slider-height  gray-bg d-flex align-items-center">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-xl-6 col-lg-7">
                    <div class="hero-caption">
                        <span class="animate__animated animate__bounceInDown ">Easiest way to find a perfect job</span>
                        <h1 class="animate__animated animate__bounceInLeft">Find Your Next Dream Job</h1>
                        <div class="slider-btns animate__animated animate__bounceInLeft">
                            <a href="./borwse_job.php" class="btn hero-btn">Looking For a Job?</a>
                            <a href="alltasks.php" class="hero-btn2">Find Task</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="hero-tittle">
        <h2>jobs</h2>
    </div>

    <div class="hero-img">
        <img src="assets/img/hero/hero-img.png" alt="">
    </div>

    <div class="hero-shape bounce-animate">
        <img src="assets/img/hero/hero-shape.png" alt="">
    </div>

    <div class="hero-shape2">
        <img src="assets/img/hero/hero-shape2.png" alt="">
    </div>
</div>


<section class="top-jobs fix ">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-8 col-lg-9 col-md-12">

                <div class="section-tittle section-tittle3 text-center mb-10" data-aos="fade-down" data-aos-easing="ease-in-out"
                data-aos-duration="800">
                    <span>1000+</span>
                    <h2>Browse From Our Top Jobs</h2>
                    <p>The automated process starts as soon as your clothes go into the machine. The outcome is gleaming clothes. Placeholder text commonly used.</p>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid p-0" data-aos="fade-down" data-aos-easing="ease-in-out" data-aos-duration="800">
        <h2 class="text-center my-text" style="font-size: 50px;font-weight:bolder;">Find Your Tasks and Earn With Jobsco</h2>
        <p class="text-center my-text mt-3" style="font-size: 35px;font-weight:bolder; color:black;">Latest Tasks</p>
        <div class="top-job-slider ">
            <?php
            // $query = "SELECT * FROM task WHERE asc limit 6";
            $query = "SELECT * FROM task ORDER BY task_id DESC LIMIT 6";
            $result = mysqli_query($conn, $query);
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_array($result)) {
                    $catid = $row['task_cat'];
                    $tid=$row['task_id'];
                    //   $gov = $row['g_id_fk'];
            ?>
                    <div class="single-top-jobs" style="border-radius: 20px; color:black; height:400px;">
                        <!-- <div class="services-ion"> -->
                        <!-- <h3>Get Your Task and Earn Easily</h3> -->
                        <!-- </div> -->
                        <div class="services-cap">
                            <h4><?php echo $row['task_name']; ?></h4>
                            <ul>
                                <li>
                                    <p style="margin-bottom:3px;">Task Duration: <span style="margin-top:3px; color:black;font-size:17px;"><?php echo $row['task_duration']; ?></span></p>
                                </li>
                                <li>
                                    <?php
                                    $qry = "SELECT task_cat_name FROM task_cat WHERE task_cat_id = $catid";
                                    $result3 = mysqli_query($conn, $qry);
                                    while ($rowww = mysqli_fetch_array($result3)) {
                                    ?>
                                        <p style="margin-bottom:3px;">Task Category: <span style="margin-top:3px; color:black;font-size:17px;"><?php echo $rowww['task_cat_name']; ?></span></p>
                                    <?php   }  ?>
                                </li>
                                <li>
                                    <div class="location d-flex">
                                        <p style="margin-bottom:3px;">SALARY :
                                        </p><span style="margin-top:3px;"><?php echo $row['min_budget']; ?>-<?php echo $row['max_budget']; ?></span>
                                    </div>
                                </li>
                                <li>
                                    <div class="location d-flex ">
                                        <p class="px-2"><i class="fas fa-map-marker-alt"></i>
                                        </p><span style="margin-top:3px;">PAKISTAN</span>
                                    </div>
                                </li>

                            </ul>
                        </div>
                        <?php
                        
                        if(isset($_SESSION['id'])){
                            echo ' <a href="taskform.php?taskid='. $tid .'" class="btn hero-btn">Request Company</a>';
                        }else{
                            echo ' <a href="login.php" class="btn hero-btn">Request Company</a>';

                        }
                        ?>
                       
                    </div>
            <?php
                }
            } ?>
        </div>
    </div>
</section>


<section class="about-area gray-bg section-padding2" data-aos="fade-down" data-aos-easing="ease-in-out" data-aos-duration="800">
    <div class="container">
        <div class="row align-items-center justify-content-between">
            <div class="col-xl-6 col-lg-7 col-md-10">
                <div class="support-location-img">
                    <img src="assets/img/gallery/about.png" alt="">
                </div>
            </div>
            <div class="col-xl-5 col-lg-5 col-md-10">
                <div class="right-caption">

                    <div class="section-tittle section-tittle3">
                        <h2>We Build Lasting Relationships Between Candidates & Businesses</h2>
                    </div>
                    <div class="support-caption">
                        <p class="pera-top">The automated process starts as soon as your clothes
                            go into the machine. The outcome is gleaming clothes.
                            Placeholder text commonly used.</p>
                        <p class="mb-45">Automated process starts as soon as your clothes
                            go into the machine. The outcome is gleaming clothes.
                            Placeholder text commonly used.</p>
                            <?php
                        if (isset($_SESSION['id'])) {
                            $id = $_SESSION['id'];
                            $qry = "SELECT `cv_id`, `user_id` FROM `cv_builder` WHERE `user_id` = $id";
                            $res = mysqli_query($conn, $qry);

                            if (mysqli_num_rows($res) > 0) {
                                echo '<a href="cvcard.php" class="btn about-btn">View Your CV</a>';
                            } else {
                                echo '<a href="cvform.php" class="btn about-btn">Create Your CV</a>';
                            }
                        } else {
                            echo '<a href="login.php" class="btn about-btn">Create Your CV</a>';
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="about-tittle">
            <h2>Free cv</h2>
        </div>
    </div>
</section>


<!-- <section class="job-category section-padding">
    <div class="container">

        <div class="row justify-content-center mb-55">
            <div class="col-xl-8">
                <div class="section-tittle section-tittle3 text-center">
                    <h2>Browse From Top Categories</h2>
                    <p>The automated process starts as soon as your clothes go into the machine. The outcome is gleaming clothes. Placeholder text commonly used.</p>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-4 col-md-6 col-sm-6">
                <div class="single-cat">
                    <div class="cat-icon">
                        <img src="assets/img/icon/top-cat1.svg" alt="">
                    </div>
                    <div class="cat-cap">
                        <h5><a href="#">Design & creatives</a></h5>
                        <p>The automated process starts as soon as your clothes go into.</p>
                        <a href="#" class="view_btn">Browse Job</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-6">
                <div class="single-cat">
                    <div class="cat-icon">
                        <img src="assets/img/icon/top-cat2.svg" alt="">
                    </div>
                    <div class="cat-cap">
                        <h5><a href="#">Finance</a></h5>
                        <p>The automated process starts as soon as your clothes go into.</p>
                        <a href="#" class="view_btn">Browse Job</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-6">
                <div class="single-cat">
                    <div class="cat-icon">
                        <img src="assets/img/icon/top-cat3.svg" alt="">
                    </div>
                    <div class="cat-cap">
                        <h5><a href="#">Marketing</a></h5>
                        <p>The automated process starts as soon as your clothes go into.</p>
                        <a href="#" class="view_btn">Browse Job</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-6">
                <div class="single-cat">
                    <div class="cat-icon">
                        <img src="assets/img/icon/top-cat4.svg" alt="">
                    </div>
                    <div class="cat-cap">
                        <h5><a href="#">Health/Medical</a></h5>
                        <p>The automated process starts as soon as your clothes go into.</p>
                        <a href="#" class="view_btn">Browse Job</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-6">
                <div class="single-cat">
                    <div class="cat-icon">
                        <img src="assets/img/icon/top-cat5.svg" alt="">
                    </div>
                    <div class="cat-cap">
                        <h5><a href="#">Corporate</a></h5>
                        <p>The automated process starts as soon as your clothes go into.</p>
                        <a href="#" class="view_btn">Browse Job</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-6">
                <div class="single-cat">
                    <div class="cat-icon">
                        <img src="assets/img/icon/top-cat6.svg" alt="">
                    </div>
                    <div class="cat-cap">
                        <h5><a href="#">Copywriting</a></h5>
                        <p>The automated process starts as soon as your clothes go into.</p>
                        <a href="#" class="view_btn">Browse Job</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section> -->
<br><br>

<div class="testimonial-area" data-aos="fade-down" data-aos-easing="ease-in-out" data-aos-duration="800">
    <div class="container">
        <div class="testimonial-wrapper">
            <div class="row justify-content-center">
                <div class="col-xl-8 col-lg-10">
             



                    <div class="h1-testimonial-active dot-style">
                    <?php
            $query = "SELECT * FROM feedback WHERE `status` = 1 ORDER BY feed_id DESC LIMIT 5";
            $result = mysqli_query($conn, $query);
                while ($row = mysqli_fetch_array($result)) {
            ?>
                        <div class="single-testimonial position-relative">
                            <div class="testimonial-caption">
                                <img src="assets/img/icon/quotes-sign.png" alt="" class="quotes-sign">
                                
                                <p>"<?php  echo $row['feed_msg']; ?>.</p>
                            </div>

                            <div class="testimonial-founder d-flex align-items-center">
                            <p style="color:white; font-size:23px;">From : <?php  echo $row['user_name'];?></p>

                                <div class="founder-text">

                                </div>
                            </div>
                        </div>
                        <?php  
 }    

?>
                    </div>
  
                </div>
            </div>

            <div class="t-shape">

                <img src="assets/img/gallery/testimonial-shape.png" alt="">
            </div>
        </div>
    </div>
</div>
<!-- Message input -->
<div class="container px-auto">
    <div class="row mx-auto">
        <div class="col-md-12 col-lg-12 col-sm-12">
            <div class="form-outline text-center mb-4">
                <form action="feedaction.php" method="POST">
                    <label class="form-label  my-3" for="form4Example3">
                        <h3 style="font-weight:bolder;">Give Your Feedback 👇 </h3>
                    </label>

                    <textarea class="form-control" required name="feedback" id="form4Example3" rows="4" placeholder="Enter Message"></textarea>
            </div>
            <?php
            if (isset($_SESSION['id'])) {
                echo '<button type="submit" name="sub" class="btn btn-primary login-btn btn-block mb-4">Send Feedback</button>';
            } else {
                echo '<a href="login.php"><button type="button" class="btn btn-primary btn-block mb-4">Send</button></a>';
            }

            ?>
            </form>
        </div>
    </div>
</div>
</main>
<?php
include "footer.php";
?>