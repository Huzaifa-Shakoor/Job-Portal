<?php
include 'connection.php';
session_start();
?>
<!doctype html>
<html class="no-js" lang="zxx">

<head>
  <meta charset="utf-8">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <title>Jobsco</title>
  <meta name="description" content="">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.ico">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  <link rel="stylesheet" href="assets/css/A.bootstrap.min.css%2bowl.carousel.min.css%2bslicknav.css%2banimate.min.css%2bmagnific-popup.css%2bfontawesome-all.min.css%2bthemify-icons.css%2bslick.css%2bnice-select.css%2cMcc.BAGFhNUy8l.css" />
  <link rel="stylesheet" href="./assets/css/new.css">
  <link rel="stylesheet" href="./assets/css/search.css">
 
  <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
  <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
</head>

<body>
  <header>
    <div class="header-area header-transparent">
      <div class="main-header header-sticky">
        <div class="container-fluid">
          <div class="menu-wrapper d-flex align-items-center justify-content-between">
            <div class="left-content d-flex align-items-center">
              <div class="logo mr-45">
                <a href="index.php"><img src="assets/img/logo/logo.png" alt=""></a>
              </div>
              <div class="main-menu d-none d-lg-block">
                <nav>
                  <ul id="navigation">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="borwse_job.php">Browse Job</a></li>
                    <!-- <li><a href="#">Jobs</a>
                    <ul class="submenu" style="width:350px;">
                      <?php
                        $query = "SELECT * FROM `category`";
                        $result = mysqli_query($conn, $query);
                        while ($row = mysqli_fetch_array($result)) { ?>
                          <li><a href="allcategory.php?getid=<?php echo $row['cat_id']; ?>"><?php echo $row['cat_name']; ?></a></li>
                        <?php } ?>
                      </ul>
                    </li> -->
                    <!-- <li><a href="#"> Gov Jobs</a>
                    <ul class="submenu">
                      <?php
                        $query = "SELECT * FROM `gov_job`";
                        $result = mysqli_query($conn, $query);
                        while ($row = mysqli_fetch_array($result)) { ?>
                          <li><a href="borwsegov_job.php?getid=<?php echo $row['gov_id']; ?>"><?php echo $row['gov_name']; ?></a></li>
                          <?php } ?>
                        </ul>
                      </li> -->
                        <li><a href="govjob.php">Goverment Jobs</a></li>
                        <li><a href="alltasks.php">Tasks</a></li>
                        <li><a href="contact.php">Contact</a></li>
                  </ul>
                </nav>
              </div>
            </div>
            <div class="buttons" id="mainul">
              <ul id="mainul">
                <li class="button-header">
                  <?php if (isset($_SESSION['name'])) { ?>
                    <a href="myprofile.php" class="btn header-btn2" style="background-color:#27cb8b;
;"> My Profile </a>
                  <?php } ?>
                  <?php if (isset($_SESSION['name'])) { ?>
                    <a href="logout.php" class="btn header-btn2">Logout</a>
                  <?php } else { ?>
                    <a href="companylogin.php" class="btn header-btn2" style="background-color:#27cb8b;
;">Company</a>
                    <a href="login.php" class="btn header-btn2">Login</a>
                  <?php } ?>
                </li>
              </ul>
            </div>
          </div>
          <div class="col-12">
            <div class="mobile_menu d-block d-lg-none"></div>
          </div>
        </div>
      </div>
      <!-- Search Bar Section -->



      <!-- Search Bar Section -->
    <!-- Search Bar in Header -->
   
    </div>
  </header>

  <main>