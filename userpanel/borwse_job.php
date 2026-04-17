<?php
include "header.php";
?>
    <!-- Include jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Include Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
    var isLoggedIn = <?php echo isset($_SESSION['id']) ? 'true' : 'false'; ?>;
</script>


<div class="slider-area gray-bg position-relative">
  <div class="single-slider d-flex align-items-center slider-height2">
    <div class="container">
      <div class="row">
        <div class="col-xl-12">
          <div class="hero-caption hero-caption2">
            <h2 class="animate__animated animate__bounceInDown ">Browse Jobs</h2>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="job_listing_area section-bg2 plus_padding">
  <div class="container">
    <div class="row">
      <div class="col-lg-3">
        <div class="job_filter white-bg">
          <div class="form_inner white-bg">
            <h3>Filter</h3>
            <form id="filter-form" action="#" method="POST">
              <div class="row">
                <div class="col-lg-12">
                  <div class="single_field">
                    <input type="text" name="keyword" id="keyword" placeholder="Search keyword">
                  </div>
                </div>
                <div class="col-lg-12">
                  <div class="single_field">
                    <select name = "location" class="wide" id="location">
                      <option value="">City</option>
                      <?php 
                      $query = "SELECT * FROM `job_city`";
                      $result = mysqli_query($conn, $query);
                      while ($row = mysqli_fetch_array($result)) { ?>
                        <option value="<?php echo $row['city_id']; ?>"><?php echo $row['city_name']; ?></option>
                      <?php } ?>
                    </select>
                  </div>
                </div>
                <div class="col-lg-12">
                  <div class="single_field">
                    <select name = "category" class="wide" id="location1">
                      <option value="">Category</option>
                      <?php 
            $query = "SELECT * FROM category";
            $result = mysqli_query($conn, $query);
            while ($row = mysqli_fetch_array($result)) { ?>

          <option value="<?php echo $row['cat_id']; ?>"><?php echo $row['cat_name']; ?></option>
        <?php } ?>
                    </select>
                  </div>
                </div>
                <div class="col-lg-12">
                  <div class="reset_btn">
                    <button class="boxed-btn3 w-100" type="reset" id="reset">Reset</button>
                  </div>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
      <div class="col-lg-9">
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
            <?php
            $query = "SELECT job_post.job_id,job_post.gender,job_post.experience, job_post.status, job_post.job_name, job_post.cat_id, job_post.job_email, job_post.job_des, job_post.job_respo_fk, job_post.job_qualification, job_post.job_benifit, job_post.job_no_vacancy, job_post.job_min_salary, job_post.job_max_salary, job_post.job_logo, job_post.job_publish_date, job_post.job_last_date, job_post.job_city_fk, job_post.job_nature, job_post.job_website, job_post.job_telephone, job_post.comp_id, category.cat_name, job_city.city_name
                      FROM job_post 
                      INNER JOIN category ON category.cat_id = job_post.cat_id
                      INNER JOIN job_city ON job_city.city_id = job_post.job_city_fk
                      WHERE job_post.status = 1";

            $result = mysqli_query($conn, $query);

            while ($row = mysqli_fetch_array($result)) {
              $cid = $row['cat_name'];
            ?>
              <div class="col-lg-12 col-md-12" data-aos="fade-down"  data-aos-easing="ease-in-out" data-aos-duration="800" data-aos-once="true">
                <div class="single_jobs white-bg d-flex justify-content-between">
                  <div class="jobs_left d-flex align-items-center">
                    <div class="" style="margin-right: 15px;">
                      <center><img src="../company/images/<?php echo $row['job_logo']; ?>" style="height:70px;width:75px;padding-right:5px;" alt=""></center>
                    </div>
                    <div class="jobs_conetent">
                      <a href="job_details.php?getid=<?php echo $row['job_id']; ?>">
                        <h4><?php echo $row['job_name']; ?></h4>
                      </a>
                      <p style="margin-left:10px;margin-top:10px;"><?php echo $opt['cat_name']; ?></p>
                      <div class="links_locat d-flex align-items-center">
                        <div class="location">
                          <p><i class="fas fa-map-marker-alt"></i><?php echo $row['city_name']; ?>, PAKISTAN</p>
                        </div>
                        <div class="location">
                          <p><i class="far fa-clock"></i><?php echo $row['job_nature']; ?></p>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="jobs_right">
                    <div class="apply_now">
                      <a class="heart_mark" href="#"><i class="fa fa-heart"></i></a>
                      <a href="job_details.php?getid=<?php echo $row['job_id']; ?>" class="boxed-btn3">Apply Now</a>
                    </div>
                    <div class="date">
                      <p>Apply Before: <?php echo $row['job_last_date']; ?></p>
                    </div>
                  </div>
                </div>
              </div>
            <?php
            }
            ?>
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
  </div>
</div>



<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    // Function to load jobs based on filters
    function loadJobs(filters) {
        $.ajax({
            url: 'filter_jobs.php',
            type: 'POST',
            data: filters,
            dataType: 'json',
            success: function(response) {
                if (response.error) {
                    console.error('An error occurred:', response.error);
                    alert('An error occurred while retrieving job listings.');
                    return;
                }

                // Clear the previous job listings
                $('.job_lists .row').empty();

                // Populate the job listings with the response data
                response.forEach(function(job) {
                  var jobHtml = `
    <div class="col-lg-12 col-md-12" data-aos="fade-down" data-aos-easing="ease-in-out" data-aos-duration="800" data-aos-once="true">
        <div class="single_jobs white-bg d-flex justify-content-between">
            <div class="jobs_left d-flex align-items-center">
                <div class="" style="margin-right: 15px;">
                    <center><img src="../company/images/${job.job_logo}" style="height:70px;width:75px;padding-right:5px;" alt=""></center>
                </div>
                <div class="jobs_conetent">
                
                    <a href="${isLoggedIn ? 'job_details.php?getid=' + job.job_id : 'login.php'}">
                        <h4>${job.job_name}</h4>
                    </a>
                    <p style="margin-left:10px;margin-top:10px;">${job.cat_name}</p>
                    <div class="links_locat d-flex align-items-center">
                        <div class="location">
                            <p><i class="fas fa-map-marker-alt"></i>${job.city_name}, PAKISTAN</p>
                        </div>
                        <div class="location">
                            <p><i class="far fa-clock"></i>${job.job_nature}</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="jobs_right">
                <div class="apply_now">
                    <a class="heart_mark" href="#"><i class="fa fa-heart"></i></a>
                    <a href="${isLoggedIn ? 'job_details.php?getid=' + job.job_id : 'login.php'}" class="boxed-btn3">Apply Now</a>
                </div>
                <div class="date">
                    <p>Apply Before: ${job.job_last_date}</p>
                </div>
            </div>
        </div>
    </div>
`;

// Assuming isLoggedIn is set to true or false based on PHP session

                    $('.job_lists .row').append(jobHtml);
                });
            },
            error: function(xhr, status, error) {
                console.error('An error occurred:', error);
                alert('An error occurred while retrieving job listings.');
            }
        });
        
    }

    // Initial load of jobs
    loadJobs({});

    // Handle form submission
    $('#filter-form').on('submit', function(event) {
        event.preventDefault(); // Prevent the form from submitting traditionally

        var filters = $(this).serialize(); // Serialize the form data
        loadJobs(filters); // Load jobs based on the filters
    });

    // Handle filter change event
    $('#filter-form select').on('change', function() {
        var filters = $('#filter-form').serialize(); // Serialize the form data
        loadJobs(filters); // Load jobs based on the filters
    });
    $('#reset').click(function() {
    $('#keyword').val('');
    $('#location').val('');
    $('#location1').val('');
    loadJobs({});
  });
});
</script>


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