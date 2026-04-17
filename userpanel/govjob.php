<?php
include "header.php";
?>

<head>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>

<div class="slider-area gray-bg position-relative">
  <div class="single-slider d-flex align-items-center slider-height2">
    <div class="container">
      <div class="row">
        <div class="col-xl-12">
        <div class="hero-caption hero-caption2">
        <h2 class="animate__animated animate__bounceInDown ">Government Jobs</h2>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="job_listing_area section-bg2 plus_padding">
  <div class="container">
    <div class="row">
      <div class="col-lg-12">
        <div class="job_filter white-bg">
          <div class="form_inner white-bg">
            <h3>Filter</h3>
            <form id="filter-form">
              <div class="row">
                <div class="col-lg-12">
                  <div class="single_field">
                    <input type="text" name="keyword" id="keyword" placeholder="Search keyword">
                  </div>
                </div>
                <div class="col-lg-12">
                  <div class="single_field">
                    <select name="location" id="location" class="wide">
                      <option value="">Government Sector</option>
                      <?php 
                      $query = "SELECT * FROM gov_job";
                      $result = mysqli_query($conn, $query);
                      while ($row = mysqli_fetch_array($result)) { ?>
                        <option value="<?php echo $row['gov_id']; ?>"><?php echo $row['gov_name']; ?></option>
                      <?php } ?>
                    </select>
                  </div>
                </div>
                <div class="col-lg-12">
                  <div class="reset_btn">
                    <button type="button" class="boxed-btn3 w-100" id="reset">Reset</button>
                  </div>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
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
        <div class="job_lists m-0" id="job-results">
          <!-- Job results will be loaded here via AJAX -->
        </div>
      </div>
    </div>
  </div>
</div>

<script>
$(document).ready(function() {
  function fetchJobs() {
    var keyword = $('#keyword').val();
    var location = $('#location').val();

    $.ajax({
      url: 'fetch_jobs.php',
      type: 'POST',
      data: {
        keyword: keyword,
        location: location
      },
      success: function(data) {
        $('#job-results').html(data);
      }
    });
  }

  // Fetch all jobs on page load
  fetchJobs();

  // Fetch jobs on filter change
  $('#keyword, #location').on('change keyup', function() {
    fetchJobs();
  });

  // Reset filters
  $('#reset').click(function() {
    $('#keyword').val('');
    $('#location').val('');
    fetchJobs();
  });
});
</script>

<?php
include "footer.php";
?>
