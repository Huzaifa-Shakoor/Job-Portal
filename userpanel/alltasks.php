<?php
include "header.php"
?>
<script>
    var isLoggedIn = <?php echo isset($_SESSION['id']) ? 'true' : 'false'; ?>;
</script>


<div class="slider-area gray-bg position-relative">
    <div class="single-slider d-flex align-items-center slider-height2">
        <div class="container">
            <div class="row">
                <div class="col-xl-12">
                    <div class="hero-caption hero-caption2">
                        <h2 class="animate__animated animate__bounceInDown ">Find a Tasks</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="job_listing_area section-bg2 plus_padding">
    <div class="container">
        <div class="row py-4">
        <div class="col-lg-3">
        <div class="job_filter white-bg">
          <div class="form_inner white-bg">
            <h3>Filter</h3>
            <form id="filter-form" action="#" method="POST">
              <div class="row">
                <div class="col-lg-12">
                  <div class="single_field">
                    <input type="text" name="keyword" placeholder="Search keyword" id="keyword">
                  </div>
                </div>
             
                <div class="col-lg-12">
                  <div class="single_field">
                    <select name = "category" class="wide" id="location">
                      <option value="">Category</option>
                      <?php 
            $query = "SELECT * FROM task_cat";
            $result = mysqli_query($conn, $query);
            while ($row = mysqli_fetch_array($result)) { ?>

          <option value="<?php echo $row['task_cat_id']; ?>"><?php echo $row['task_cat_name']; ?></option>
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
                    <div class="recent_joblist white-bg ">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <h4>Task Listing</h4>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="job_lists m-0">
    <div class="row">
        <!-- The PHP block that loads tasks initially has been removed -->
    </div>
</div>
            </div>
        </div>
    </div>
    
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    function loadTasks(filters) {
        $.ajax({
            url: 'filter_task.php', // This file handles fetching tasks from the database based on filters
            type: 'POST',
            data: filters,
            dataType: 'json',
            success: function(response) {
                // Clear previous tasks
                $('.job_lists .row').empty();

                if(response.length > 0) {
                    // Loop through each task and append to the list
                    response.forEach(function(task) {
                        var taskHtml = `
    <div class="col-lg-12 col-md-12" data-aos="fade-down" data-aos-easing="ease-in-out" data-aos-duration="800" data-aos-once="true">
        <div class="single_jobs white-bg d-flex justify-content-between">
            <div class="jobs_left d-flex align-items-center">
                <div class="jobs_conetent">
`;

if (isLoggedIn) {
    taskHtml += `
                    <a href="taskform.php?taskid=${task.task_id}">
                        <h4>${task.task_name}</h4>
                    </a>
    `;
} else {
    taskHtml += `
                    <a href="login.php">
                        <h4>${task.task_name}</h4>
                    </a>
    `;
}

taskHtml += `
                    <p>Description: ${task.task_des}</p>
                    <p>Category: ${task.task_cat_name}</p>
                    <p>Posted by: ${task.comp_name}</p>
                    <div class="links_locat d-flex align-items-center">
                        <div class="location">
                            <p>Duration: ${task.task_duration}</p>
                        </div>
                        <div class="location">
                            <p>Salary: ${task.min_budget} - ${task.max_budget}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
`;

                        $('.job_lists .row').append(taskHtml);
                    });
                } else {
                    $('.job_lists .row').append('<p>No tasks found</p>');
                }
            },
            error: function(xhr, status, error) {
                console.error('An error occurred:', error);
                alert('An error occurred while retrieving task listings.');
            }
        });
    }

    // Initial load of tasks without any filters
    loadTasks({});

    // Handle form submission
    $('#filter-form').on('submit', function(event) {
        event.preventDefault();
        var filters = $(this).serialize();
        loadTasks(filters);
    });

    // Handle filter change event
    $('#filter-form select').on('change', function() {
        var filters = $('#filter-form').serialize();
        loadTasks(filters);
    });
    $('#reset').click(function() {
    $('#keyword').val('');
    $('#location').val('');
    loadTasks({});
  });
});

</script>
</div>
</div>

</main>
<?php
include "footer.php";
?>