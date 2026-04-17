<?php
include "header2.php"
?>
<?php
$id = $_SESSION['id'];
?>




<div class="job_listing_area section-bg2 plus_padding">
  <div class="container">
    <div class="row py-4">

      <div class="col-lg-12">
        <div class="job_lists m-0">
          <!-- <div class="row justify-content-center">
                        <?php
                        $query = "SELECT * from jobsco_user WHERE jobsco_id = $id";
                        $result = mysqli_query($conn, $query);
                        while ($row = mysqli_fetch_array($result)) {

                        ?>
                                <div class="col-lg-12 col-md-12">
                                    <div class="single_jobs white-bg d-flex justify-content-between">
                                        <div class="jobs_left d-flex align-items-center">

                                            <div class="jobs_conetent " style="margin-right: 5px;">
                                                <h4>Your Profile</h4>
                                                <div class="location d-flex">
                                                    
                                                       <p style="margin-top:3px; color:black;font-size:17px;">Name: <span style=" color: black; font-weight:bold;"></span></p>
                                                    </div>
                                                <p style="margin-top:3px; color:black;font-size:17px;">Email: <span style=" color: black; font-weight:bold;"><?php echo $row['jobsco_email']; ?></span></p>
                                                <p style="margin-top:3px; color:black;font-size:17px;">Phone: <span style=" color: black; font-weight:bold;"><?php echo $row['jobsco_phone']; ?></span></p>
                                                <a href="updateprofile.php" class="btn header-btn2">Update Profile</a>
                                                <section style="background-color: #eee;"> -->
          <div class="container py-5">

            <div class="row">
              <?php
                          $query = "SELECT * from jobsco_user WHERE jobsco_id = $id";
                          $result = mysqli_query($conn, $query);
                          $row = mysqli_fetch_array($result);

              ?>
              <div class="col-lg-4">
                <div class="card mb-4">
                  <div class="card-body text-center">
                    <?php
                          if ($row['jobsco_img']  > 0) {
                            echo '<img src="./images/' . $row['jobsco_img'] . '" alt="avatar" class="rounded-circle img-fluid" style="width: 170px;height:170px;">';
                          } else {
                            echo '<img src="./assets/img/gallery/download.png" alt="avatar" class="rounded-circle img-fluid" style="width: 170px;height:170px;">';
                          }
                    ?>


                    <h5 class="my-3"><?php echo $row['jobsco_name']; ?></h5>
                    <!-- <p class="text-muted mb-1">Full Stack Developer</p>
            <p class="text-muted mb-4">Bay Area, San Francisco, CA</p> -->
                    <div class="d-flex justify-content-center mb-2">
                      <a href="./updateprofile.php"> <button type="button" data-mdb-button-init data-mdb-ripple-init class="btn btn-primary">Edit Profile</button></a>
                      <!-- <button  type="button" data-mdb-button-init data-mdb-ripple-init class="btn btn-outline-primary ms-1">Upload Image</button> -->
                    </div>
                  </div>
                </div>
                <!-- <div class="card mb-4 mb-lg-0">
          <div class="card-body p-0">
            <ul class="list-group list-group-flush rounded-3">
              <li class="list-group-item d-flex justify-content-between align-items-center p-3">
                <i class="fas fa-globe fa-lg text-warning"></i>
                <p class="mb-0">https://mdbootstrap.com</p>
              </li>
              <li class="list-group-item d-flex justify-content-between align-items-center p-3">
                <i class="fab fa-github fa-lg text-body"></i>
                <p class="mb-0">mdbootstrap</p>
              </li>
              <li class="list-group-item d-flex justify-content-between align-items-center p-3">
                <i class="fab fa-twitter fa-lg" style="color: #55acee;"></i>
                <p class="mb-0">@mdbootstrap</p>
              </li>
              <li class="list-group-item d-flex justify-content-between align-items-center p-3">
                <i class="fab fa-instagram fa-lg" style="color: #ac2bac;"></i>
                <p class="mb-0">mdbootstrap</p>
              </li>
              <li class="list-group-item d-flex justify-content-between align-items-center p-3">
                <i class="fab fa-facebook-f fa-lg" style="color: #3b5998;"></i>
                <p class="mb-0">mdbootstrap</p>
              </li>
            </ul>
          </div>
        </div> -->
              </div>
              <div class="col-lg-8">
                <div class="card mb-4">
                  <div class="card-body">
                    <div class="row">
                      <div class="col-sm-3">
                        <p class="mb-0">Full Name</p>
                      </div>
                      <div class="col-sm-9">
                        <p class="text-muted mb-0"><?php echo $row['jobsco_name']; ?></p>
                      </div>
                    </div>
                    <hr>
                    <div class="row">
                      <div class="col-sm-3">
                        <p class="mb-0">Email</p>
                      </div>
                      <div class="col-sm-9">
                        <p class="text-muted mb-0"><?php echo $row['jobsco_email']; ?></p>
                      </div>
                    </div>
                    <hr>
                    <div class="row">
                      <div class="col-sm-3">
                        <p class="mb-0">Phone</p>
                      </div>
                      <div class="col-sm-9">
                        <p class="text-muted mb-0"><?php echo $row['jobsco_phone']; ?></p>
                      </div>
                    </div>
                    <hr>
                    <!-- <div class="row">
              <div class="col-sm-3">
                <p class="mb-0">Mobile</p>
              </div>
              <div class="col-sm-9">
                <p class="text-muted mb-0">(098) 765-4321</p>
              </div>
            </div> -->
                    <!-- <hr> -->
                    <div class="row">
                      <div class="col-sm-3">
                        <p class="mb-0">Address</p>
                      </div>
                      <div class="col-sm-9">
                        <p class="text-muted mb-0"><?php echo $row['jobsco_address']; ?></p>
                      </div>
                    </div>
                  </div>
                </div>
                <!-- <div class="row">
          <div class="col-md-6">
            <div class="card mb-4 mb-md-0">
              <div class="card-body">
                <p class="mb-4"><span class="text-primary font-italic me-1">assigment</span> Project Status
                </p>
                <p class="mb-1" style="font-size: .77rem;">Web Design</p>
                <div class="progress rounded" style="height: 5px;">
                  <div class="progress-bar" role="progressbar" style="width: 80%" aria-valuenow="80"
                    aria-valuemin="0" aria-valuemax="100"></div>
                </div>
                <p class="mt-4 mb-1" style="font-size: .77rem;">Website Markup</p>
                <div class="progress rounded" style="height: 5px;">
                  <div class="progress-bar" role="progressbar" style="width: 72%" aria-valuenow="72"
                    aria-valuemin="0" aria-valuemax="100"></div>
                </div>
                <p class="mt-4 mb-1" style="font-size: .77rem;">One Page</p>
                <div class="progress rounded" style="height: 5px;">
                  <div class="progress-bar" role="progressbar" style="width: 89%" aria-valuenow="89"
                    aria-valuemin="0" aria-valuemax="100"></div>
                </div>
                <p class="mt-4 mb-1" style="font-size: .77rem;">Mobile Template</p>
                <div class="progress rounded" style="height: 5px;">
                  <div class="progress-bar" role="progressbar" style="width: 55%" aria-valuenow="55"
                    aria-valuemin="0" aria-valuemax="100"></div>
                </div>
                <p class="mt-4 mb-1" style="font-size: .77rem;">Backend API</p>
                <div class="progress rounded mb-2" style="height: 5px;">
                  <div class="progress-bar" role="progressbar" style="width: 66%" aria-valuenow="66"
                    aria-valuemin="0" aria-valuemax="100"></div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="card mb-4 mb-md-0">
              <div class="card-body">
                <p class="mb-4"><span class="text-primary font-italic me-1">assigment</span> Project Status
                </p>
                <p class="mb-1" style="font-size: .77rem;">Web Design</p>
                <div class="progress rounded" style="height: 5px;">
                  <div class="progress-bar" role="progressbar" style="width: 80%" aria-valuenow="80"
                    aria-valuemin="0" aria-valuemax="100"></div>
                </div>
                <p class="mt-4 mb-1" style="font-size: .77rem;">Website Markup</p>
                <div class="progress rounded" style="height: 5px;">
                  <div class="progress-bar" role="progressbar" style="width: 72%" aria-valuenow="72"
                    aria-valuemin="0" aria-valuemax="100"></div>
                </div>
                <p class="mt-4 mb-1" style="font-size: .77rem;">One Page</p>
                <div class="progress rounded" style="height: 5px;">
                  <div class="progress-bar" role="progressbar" style="width: 89%" aria-valuenow="89"
                    aria-valuemin="0" aria-valuemax="100"></div>
                </div>
                <p class="mt-4 mb-1" style="font-size: .77rem;">Mobile Template</p>
                <div class="progress rounded" style="height: 5px;">
                  <div class="progress-bar" role="progressbar" style="width: 55%" aria-valuenow="55"
                    aria-valuemin="0" aria-valuemax="100"></div>
                </div>
                <p class="mt-4 mb-1" style="font-size: .77rem;">Backend API</p>
                <div class="progress rounded mb-2" style="height: 5px;">
                  <div class="progress-bar" role="progressbar" style="width: 66%" aria-valuenow="66"
                    aria-valuemin="0" aria-valuemax="100"></div>
                </div>
              </div>
            </div>
          </div>
        </div> -->
              </div>
            </div>
          </div>
          </section>
          <div class="links_locat d-flex align-items-center">



            <!-- <div class="location d-flex">
                                                        <p class="">SALARY :
                                                        </p><span style="margin-top:3px;"></span>
                                                    </div> -->


          </div>
        </div>
      </div>

    </div>
  </div>
<?php
                        }
?>
</div>
</div>
</div>
</div>
<div class="row py-4">

  <div class="col-lg-12 col-md-12 col-sm-12">
    <div class="job_lists m-0">
      <div class="row justify-content-center">
        <?php
        $query = "SELECT * from jobsco_user WHERE jobsco_id = $id";
        $result = mysqli_query($conn, $query);
        while ($row = mysqli_fetch_array($result)) {

        ?>
          <div class="col-lg-12 col-md-12">
            <div class="single_jobs white-bg d-flex justify-content-between">
              <div class="container mt-5">
                <h1 class="text-center">Your Applied Jobs</h1>
                <br><br>
                <div class="table-responsive">
                  <table class="table table-bordered table-striped">
                    <thead class="thead">
                      <tr>
                        <th>ID</th>
                        <th>Job Name</th>
                        <th>Company Name</th>
                        <th>Job Details</th>
                        <th>Status</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      require "connection.php";
                      $id = $_SESSION['id'];
                      $query = "SELECT * FROM `apply_job` WHERE `user_id_fk` = $id";
                      $result = mysqli_query($conn, $query);
                      while ($row = mysqli_fetch_assoc($result)) {
                        $appid = $row['apply_job_id'];
                        $jobid = $row['job_fk'];
                        $status = $row['status'];
                        if ($status == 1) {




                          echo "
                                                <tr>
                                                
                                                <td>$appid</td>
                                                ";
                          $query1 = "SELECT * FROM `job_post` WHERE `job_id` = $jobid";
                          $result1 = mysqli_query($conn, $query1);
                          $roww = mysqli_fetch_assoc($result1);
                          $jobname =    $roww['job_name'];
                          $compid =    $roww['comp_id'];
                          echo " <td>$jobname</td>";
                          $query2 = "SELECT * FROM `company_info` WHERE `comp_id` = $compid";
                          $result2 = mysqli_query($conn, $query2);
                          $row = mysqli_fetch_assoc($result2);
                          $compname =  $row['comp_name'];
                          echo "
                                                <td>$compname</td>
                                                           <td><a href= 'jobdetailforprofile.php?getid=$jobid'><button class='genric-btn primary-border medium' type='submit'>Details</button></a></td>
</td>
                                        <td>Approved</td>
                                                </tr>";
                        } else {
                          echo "
                                        <tr>
                                        
                                        <td>$appid</td>
                                        ";
                          $query1 = "SELECT * FROM `job_post` WHERE `job_id` = $jobid";
                          $result1 = mysqli_query($conn, $query1);
                          $roww = mysqli_fetch_assoc($result1);
                          $jobname =    $roww['job_name'];
                          $compid =    $roww['comp_id'];
                          echo " <td>$jobname</td>";
                          $query2 = "SELECT * FROM `company_info` WHERE `comp_id` = $compid";
                          $result2 = mysqli_query($conn, $query2);
                          $row = mysqli_fetch_assoc($result2);
                          $compname =  $row['comp_name'];
                          echo "
                                        <td>$compname</td>
                                        <td><a href= 'jobdetailforprofile.php?getid=$jobid'><button class='genric-btn primary-border medium' type='submit'>Details</button></a></td>
</td>
                                        <td>Pending</td>
                                        </tr>";
                        }
                      }

                      ?>
                      <!-- Repeat for more rows -->
                    </tbody>
                  </table>

                  <!-- applied tasks  -->
                  <br><br><br><br>
                  <h1 class="text-center">Your Applied Tasks</h1>
                  <table class="table table-bordered table-striped">
                    <thead class="thead">
                      <tr>
                        <th>ID</th>
                        <th>Task Name</th>
                        <th>Task Company</th>
                        <th>Company Details</th>
                        <th>Status</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      require "connection.php";
                      $id = $_SESSION['id'];
                      $query = "SELECT * FROM `request_task` WHERE `user_id_fk` = $id";
                      $result = mysqli_query($conn, $query);
                      while ($row = mysqli_fetch_assoc($result)) {
                        $reqid = $row['req_task_id'];
                        $taskid = $row['task_id_fk'];
                        $status = $row['status'];
                        if ($status == 1) {




                          echo "
                                                <tr>
                                                
                                                <td>$reqid</td>
                                                ";
                          $query1 = "SELECT * FROM `task` WHERE `task_id` = $taskid";
                          $result1 = mysqli_query($conn, $query1);
                          $roww = mysqli_fetch_assoc($result1);
                          $taskname =    $roww['task_name'];
                          $compid =    $roww['company_id'];
                          echo " <td>$taskname</td>";
                          $query2 = "SELECT * FROM `company_info` WHERE `comp_id` = $compid";
                          $result2 = mysqli_query($conn, $query2);
                          $row = mysqli_fetch_assoc($result2);
                          $compname =  $row['comp_name'];
                          echo "
                                                <td>$compname</td>
                                                           <td><a href= 'task.php?getid=$taskid'><button class='genric-btn primary-border medium' type='submit'>Details</button></a></td>
</td>
                                        <td>Read by $compname</td>
                                                </tr>";
                        } else {
                          echo "
                          <tr>
                          
                          <td>$reqid</td>
                          ";
    $query1 = "SELECT * FROM `task` WHERE `task_id` = $taskid";
    $result1 = mysqli_query($conn, $query1);
    $roww = mysqli_fetch_assoc($result1);
    $taskname =    $roww['task_name'];
    $compid =    $roww['company_id'];
    echo " <td>$taskname</td>";
    $query2 = "SELECT * FROM `company_info` WHERE `comp_id` = $compid";
    $result2 = mysqli_query($conn, $query2);
    $row = mysqli_fetch_assoc($result2);
    $compname =  $row['comp_name'];
    echo "
                          <td>$compname</td>
                                     <td><a href= 'task.php?getid=$taskid'><button class='genric-btn primary-border medium' type='submit'>Details</button></a></td>
</td>
                  <td>Submitted</td>
                          </tr>";
                        }
                      }

                      ?>
                      <!-- Repeat for more rows -->
                    </tbody>
                  </table>

                </div>
              </div>

            </div>
          </div>
        <?php
        }
        ?>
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