<?php
session_start();
?>
<?php
if ($_SESSION['role'] == 1){
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>JobsCo Admin</title>
  <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <!-- Tempusdominus Bootstrap 4 -->
  <link rel="stylesheet" href="plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
  <!-- iCheck -->
  <link rel="stylesheet" href="plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- JQVMap -->
  <link rel="stylesheet" href="plugins/jqvmap/jqvmap.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="dist/css/adminlte.min.css">
  <link rel="stylesheet" href="dist/css/style.css">
  <!-- overlayScrollbars -->
  <link rel="stylesheet" href="plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
  <!-- Daterange picker -->
  <link rel="stylesheet" href="plugins/daterangepicker/daterangepicker.css">
  <!-- DataTables -->
  <link rel="stylesheet" href="plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
  <link rel="stylesheet" href="plugins/datatables-buttons/css/buttons.bootstrap4.min.css">
  <!-- summernote -->
  <link rel="stylesheet" href="plugins/summernote/summernote-bs4.min.css">
  <!-- Custom CSS -->
  <style>
    .nav-sidebar .nav-item > .nav-link {
      color: #c2c7d0;
    }
    .nav-sidebar .nav-item > .nav-link:hover {
      background-color: #4b545c;
      color: #ffffff;
      border-radius: 5px;
    }
    .nav-sidebar .nav-item > .nav-link.active {
      background-color: #007bff;
      color: #ffffff;
    }
    .nav-sidebar .nav-item > .nav-link i {
      margin-right: 10px;
    }
    .user-panel .info a {
      color: #ffffff;
      font-weight: bold;
    }
  </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
      <!-- Fullscreen -->
      <li class="nav-item">
        <a class="nav-link" data-widget="fullscreen" href="#" role="button">
          <i class="fas fa-expand-arrows-alt"></i>
        </a>
      </li>
     
      <!-- Control Sidebar -->
      <li class="nav-item">
        <a class="nav-link" data-widget="control-sidebar" data-slide="true" href="#" role="button">
          <i class="fas fa-th-large"></i>
        </a>
      </li>
    </ul>
  </nav>
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="#" class="brand-link text-center">
      <span class="brand-text font-weight-light">JobsCo Admin</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="dist/img/user2-160x160.jpg" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="#" class="d-block"><?php echo $_SESSION['username']; ?></a>
        </div>
      </div>

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class with font-awesome or any other icon font library -->
          <li class="nav-item">
            <a href="index.php" class="nav-link active">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>Dashboard</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="jobstatus.php" class="nav-link">
              <i class="nav-icon fas fa-bell"></i>
              <p>Jobs Status</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="alljobs.php" class="nav-link">
              <i class="nav-icon fas fa-list"></i>
              <p>Jobs</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="jobpurposalstatus.php" class="nav-link">
              <i class="nav-icon fas fa-bell"></i>
              <p>Jobs Puroposals</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="approvejobpurposal.php" class="nav-link">
              <i class="nav-icon fas fa-list"></i>
              <p>Approve Puroposals</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="alltask.php" class="nav-link">
              <i class="nav-icon fas fa-bell"></i>
              <p> Tasks Status</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="ApprovedTasks.php" class="nav-link">
              <i class="nav-icon fas fa-list"></i>
              <p> Approved Tasks</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="alltaskreq.php" class="nav-link">
              <i class="nav-icon fas fa-bell"></i>
              <p> Status Task Requests </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="approvetask.php" class="nav-link">
              <i class="nav-icon fas fa-list"></i>
              <p>Approved Task Requests </p>
            </a>
          </li>

          <li class="nav-item">
            <a href="category.php" class="nav-link">
              <i class="nav-icon fas fa-plus"></i>
              <p>Add Job Category</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="allcategory.php" class="nav-link">
              <i class="nav-icon fas fa-list"></i>
              <p>All Job Category</p>
            </a>
          </li>

          <li class="nav-item">
            <a href="cityadd.php" class="nav-link">
              <i class="nav-icon fas fa-plus"></i>
              <p>Add City Name</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="cities.php" class="nav-link">
              <i class="nav-icon fas fa-list"></i>
              <p>Cities</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="govcategory.php" class="nav-link">
              <i class="nav-icon fas fa-plus"></i>
              <p>Add Gov Category</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="allgovcategory.php" class="nav-link">
              <i class="nav-icon fas fa-list"></i>
              <p>All Gov Category</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="govjobpost.php" class="nav-link">
              <i class="nav-icon fas fa-plus"></i>
              <p>Government Job Post</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="govjobshow.php" class="nav-link">
              <i class="nav-icon fas fa-list"></i>
              <p>All Government jobs</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="addtask.php" class="nav-link">
              <i class="nav-icon fas fa-plus"></i>
              <p>Add Task Category</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="alltaskcat.php" class="nav-link">
              <i class="nav-icon fas fa-list"></i>
              <p>All Task Category</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="register.php" class="nav-link">
              <i class="nav-icon fas fa-plus"></i>
              <p>Register Team</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="allregisters.php" class="nav-link">
              <i class="nav-icon fas fa-list"></i>
              <p>All Team</p>
            </a>
          </li>


          <li class="nav-item">
            <a href="companyinfo.php" class="nav-link">
              <i class="nav-icon fas fa-list"></i>
              <p>Registered Companies</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="userinfo.php" class="nav-link">
              <i class="nav-icon fas fa-list"></i>
              <p>Registered Users</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="contact.php" class="nav-link">
              <i class="nav-icon fas fa-list"></i>
              <p>Contact</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="feedback.php" class="nav-link">
              <i class="nav-icon fas fa-list"></i>
              <p>Feedback</p>
            </a>
          </li>
        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>

  <!-- Content Wrapper. Contains page content -->



  <!-- Manager page starat  -->
  <?php
}elseif($_SESSION['role'] == 2){
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>JobsCo Admin</title>
  <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <!-- Tempusdominus Bootstrap 4 -->
  <link rel="stylesheet" href="plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
  <!-- iCheck -->
  <link rel="stylesheet" href="plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- JQVMap -->
  <link rel="stylesheet" href="plugins/jqvmap/jqvmap.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="dist/css/adminlte.min.css">
  <link rel="stylesheet" href="dist/css/style.css">
  <!-- overlayScrollbars -->
  <link rel="stylesheet" href="plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
  <!-- Daterange picker -->
  <link rel="stylesheet" href="plugins/daterangepicker/daterangepicker.css">
  <!-- DataTables -->
  <link rel="stylesheet" href="plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
  <link rel="stylesheet" href="plugins/datatables-buttons/css/buttons.bootstrap4.min.css">
  <!-- summernote -->
  <link rel="stylesheet" href="plugins/summernote/summernote-bs4.min.css">
  <!-- Custom CSS -->
  <style>
    .nav-sidebar .nav-item > .nav-link {
      color: #c2c7d0;
    }
    .nav-sidebar .nav-item > .nav-link:hover {
      background-color: #4b545c;
      color: #ffffff;
      border-radius: 5px;
    }
    .nav-sidebar .nav-item > .nav-link.active {
      background-color: #007bff;
      color: #ffffff;
    }
    .nav-sidebar .nav-item > .nav-link i {
      margin-right: 10px;
    }
    .user-panel .info a {
      color: #ffffff;
      font-weight: bold;
    }
  </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
      <!-- Fullscreen -->
      <li class="nav-item">
        <a class="nav-link" data-widget="fullscreen" href="#" role="button">
          <i class="fas fa-expand-arrows-alt"></i>
        </a>
      </li>
      <!-- Control Sidebar -->
      <li class="nav-item">
        <a class="nav-link" data-widget="control-sidebar" data-slide="true" href="#" role="button">
          <i class="fas fa-th-large"></i>
        </a>
      </li>
    </ul>
  </nav>
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="#" class="brand-link text-center">
      <span class="brand-text font-weight-light">JobsCo Manager</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="dist/img/user2-160x160.jpg" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="#" class="d-block"><?php echo $_SESSION['username']; ?></a>
        </div>
      </div>

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class with font-awesome or any other icon font library -->
          <li class="nav-item">
            <a href="index.php" class="nav-link active">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>Dashboard</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="jobstatus.php" class="nav-link">
              <i class="nav-icon fas fa-bell"></i>
              <p>Jobs Status</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="alljobs.php" class="nav-link">
              <i class="nav-icon fas fa-list"></i>
              <p>Jobs</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="jobpurposalstatus.php" class="nav-link">
              <i class="nav-icon fas fa-bell"></i>
              <p>Jobs Puroposals</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="approvejobpurposal.php" class="nav-link">
              <i class="nav-icon fas fa-list"></i>
              <p>Approve Puroposals</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="alltask.php" class="nav-link">
              <i class="nav-icon fas fa-bell"></i>
              <p> Tasks Status</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="ApprovedTasks.php" class="nav-link">
              <i class="nav-icon fas fa-list"></i>
              <p> Approved Tasks</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="alltaskreq.php" class="nav-link">
              <i class="nav-icon fas fa-bell"></i>
              <p> Status Task Requests </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="approvetask.php" class="nav-link">
              <i class="nav-icon fas fa-list"></i>
              <p>Approved Task Requests </p>
            </a>
          </li>

          <li class="nav-item">
            <a href="category.php" class="nav-link">
              <i class="nav-icon fas fa-plus"></i>
              <p>Add Job Category</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="allcategory.php" class="nav-link">
              <i class="nav-icon fas fa-list"></i>
              <p>All Job Category</p>
            </a>
          </li>

          <li class="nav-item">
            <a href="cityadd.php" class="nav-link">
              <i class="nav-icon fas fa-plus"></i>
              <p>Add City Name</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="cities.php" class="nav-link">
              <i class="nav-icon fas fa-list"></i>
              <p>Cities</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="govcategory.php" class="nav-link">
              <i class="nav-icon fas fa-plus"></i>
              <p>Add Gov Category</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="allgovcategory.php" class="nav-link">
              <i class="nav-icon fas fa-list"></i>
              <p>All Gov Category</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="govjobpost.php" class="nav-link">
              <i class="nav-icon fas fa-plus"></i>
              <p>Government Job Post</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="govjobshow.php" class="nav-link">
              <i class="nav-icon fas fa-list"></i>
              <p>All Government jobs</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="addtask.php" class="nav-link">
              <i class="nav-icon fas fa-plus"></i>
              <p>Add Task Category</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="alltaskcat.php" class="nav-link">
              <i class="nav-icon fas fa-list"></i>
              <p>All Task Category</p>
            </a>
          </li>


          <li class="nav-item">
            <a href="companyinfo.php" class="nav-link">
              <i class="nav-icon fas fa-list"></i>
              <p>Registered Companies</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="userinfo.php" class="nav-link">
              <i class="nav-icon fas fa-list"></i>
              <p>Registered Users</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="feedback.php" class="nav-link">
              <i class="nav-icon fas fa-list"></i>
              <p>Feedback</p>
            </a>
          </li>
        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>

<?php
}else{
  # code...
  echo "<script>
  window.location.href='login.php';
  </script>";
}
?>

<!-- jQuery -->
<script src="plugins/jquery/jquery.min.js"></script>
<!-- jQuery UI 1.11.4 -->
<script src="plugins/jquery-ui/jquery-ui.min.js"></script>
<!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
<script>
  $.widget.bridge('uibutton', $.ui.button)
</script>
<!-- Bootstrap 4 -->
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<script src="dist/js/adminlte.js"></script>
</body>
</html>
