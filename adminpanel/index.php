<?php
include "header.php";
$role = $_SESSION['role'];
?>
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Dashboard</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Dashboard v1</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->
    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <!-- Small boxes (Stat box) -->
        <div class="row">
          <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-info">
              <div class="inner">
                <?php
include "connection.php";
                $qry3 = "SELECT COUNT(*) AS total FROM company_info";
                $result = mysqli_query($conn, $qry3);
                $row = mysqli_fetch_assoc($result);
               $total =  $row['total'];?>
<h3><?php echo $total; ?></h3>

                <p>Total Companies</p>
              </div>
              <div class="icon">
                <i class="ion ion-bag"></i>
              </div>
              <a href="companyinfo.php" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <!-- ./col -->


          <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-success">
              <div class="inner">
              <?php
include "connection.php";
                $qry4 = "SELECT COUNT(*) AS total FROM job_post Where `Status` = 1";
                $result4 = mysqli_query($conn, $qry4);
                $row4 = mysqli_fetch_assoc($result4);
               $total4 =  $row4['total'];?>
<h3><?php echo $total4; ?></h3>

                <p>Total Approved Jobs</p>
              </div>
              <div class="icon">
                <i class="ion ion-stats-bars"></i>
              </div>
              <a href="alljobs.php" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-danger">
              <div class="inner">
              <?php
include "connection.php";
                $qry4 = "SELECT COUNT(*) AS total FROM job_post Where `Status` = 0";
                $result4 = mysqli_query($conn, $qry4);
                $row4 = mysqli_fetch_assoc($result4);
               $total4 =  $row4['total'];?>
<h3><?php echo $total4; ?></h3>

                <p>Total Jobs Request</p>
              </div>
              <div class="icon">
                <i class="ion ion-stats-bars"></i>
              </div>
              <a href="jobpurposalstatus.php" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-success">
              <div class="inner">
              <?php
include "connection.php";
                $qry2 = "SELECT COUNT(*) AS total FROM task Where `Status` = 1";
                $result2 = mysqli_query($conn, $qry2);
                $row2 = mysqli_fetch_assoc($result2);
               $total2 =  $row2['total'];?>
<h3><?php echo $total2; ?></h3>

                <p>All Approved Tasks</p>
              </div>
              <div class="icon">
                <i class="ion ion-stats-bars"></i>
              </div>
              <a href="ApprovedTasks.php" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-danger">
              <div class="inner">
              <?php
include "connection.php";
                $qry1 = "SELECT COUNT(*) AS total FROM task Where `Status` = 0";
                $result1 = mysqli_query($conn, $qry1);
                $row1 = mysqli_fetch_assoc($result1);
               $total1 =  $row1['total'];?>
<h3><?php echo $total1; ?></h3>

                <p>Total Tasks Request</p>
              </div>
              <div class="icon">
                <i class="ion ion-stats-bars"></i>
              </div>
              <a href="alltask.php" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <!-- ./col -->
          <div class="col-lg-3 col-6" >
            <!-- small box -->
            <div class="small-box bg-warning">
              <div class="inner">
              <?php
include "connection.php";
                $qry6 = "SELECT COUNT(*) AS total FROM gov_job";
                $result6 = mysqli_query($conn, $qry6);
                $row6 = mysqli_fetch_assoc($result6);
               $total6 =  $row6['total'];?>
<h3 style="color: white;"><?php echo $total6; ?></h3>

                <p style="color: white;">All Gov Jobs</p>
              </div>
              <div class="icon">
                <i class="ion ion-pie-graph"></i>
              </div>
              <a href="govjobshow.php" class="small-box-footer" ><span style="color: white;">More info</span> <i class="fas fa-arrow-circle-right" style="color: white;"></i></a>
            </div>
          </div>
          <!-- ./col -->
          <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-danger">
              <div class="inner">
              <?php
include "connection.php";
                $qry5 = "SELECT COUNT(*) AS total FROM jobsco_user";
                $result5 = mysqli_query($conn, $qry5);
                $row5 = mysqli_fetch_assoc($result5);
               $total5 =  $row5['total'];?>
<h3><?php echo $total5; ?></h3>


                <p>All Users</p>
              </div>
              <div class="icon">
                <i class="ion  ion-person-add"></i>
              </div>
              <a href="userinfo.php" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>
        </div>
        <section style="background-color: #eee;">
  <div class="container py-5">

    <div class="row">
      <div class="col-lg-4">
        <div class="card mb-4">
          <div class="card-body text-center">
            <?php
          require "connection.php";
                        $qry = "SELECT * FROM `user` WHERE role_fk = $role";
                        $res = mysqli_query($conn, $qry);
                        if (!$res) {
                            die("Query failed: " . mysqli_error($conn));
                          }
                          $opt = mysqli_fetch_assoc($res);
?>
            <img src="../userpanel/assets/img/gallery/download.png" alt="avatar"
              class="rounded-circle img-fluid" style="width: 150px;">
            <h5 class="my-3"><?php echo $opt["user_name"]; ?></h5>
            <?php
                                 $qry1 = "SELECT * FROM `role` WHERE role_id = $role";
                                 $res1 = mysqli_query($conn, $qry1);
                                 $optt = mysqli_fetch_assoc($res1);
                                 ?>
            <p class="text-muted mb-1"><?php echo $optt["role_name"]; ?></p>
            <p class="text-muted mb-4">Jobsco Admin</p>
            <div class="d-flex justify-content-center mb-2">
            <a href="logout.php"><button  type="button"  class="btn btn-primary">Logout</button></a>
              <!-- <button  type="button" data-mdb-button-init data-mdb-ripple-init class="btn btn-outline-primary ms-1">Message</button> -->
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-8">
        <div class="card mb-4">
          <div class="card-body">
            <div class="row">
              <div class="col-sm-3">
                <p class="mb-0">Full Name</p>
              </div>
              <div class="col-sm-9">
                <p class="text-muted mb-0"><?php echo $opt["user_name"]; ?></p>
              </div>
            </div>
            <hr>
            <div class="row">
              <div class="col-sm-3">
                <p class="mb-0">Email</p>
              </div>
              <div class="col-sm-9">
                <p class="text-muted mb-0"><?php echo $opt["user_email"]; ?></p>
              </div>
            </div>
            <hr>
            <div class="row">
              <div class="col-sm-3">
                <p class="mb-0">Mobile</p>
              </div>
              <div class="col-sm-9">
                <p class="text-muted mb-0">(098) 765-4321</p>
              </div>
            </div>
            <hr>
            <div class="row">
              <div class="col-sm-3">
                <p class="mb-0">Address</p>
              </div>
              <div class="col-sm-9">
                <p class="text-muted mb-0">Bay Area, San Francisco, CA</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
      </div><!-- /.container-fluid -->
    </section>
  </div>
  <?php
include "footer.php"
?>
