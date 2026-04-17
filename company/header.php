
<?php
session_start();
?>
<!doctype html>
<html class="no-js" lang="">
   <meta http-equiv="content-type" content="text/html;charset=UTF-8" />
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <title>Company Panel</title>
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <link rel="stylesheet" href="assets/css/normalize.css">
      <link rel="stylesheet" href="assets/css/bootstrap.min.css">
      <link rel="stylesheet" href="assets/css/font-awesome.min.css">
      <link rel="stylesheet" href="assets/css/themify-icons.css">
      <link rel="stylesheet" href="assets/css/pe-icon-7-filled.css">
      <link rel="stylesheet" href="assets/css/flag-icon.min.css">
      <link rel="stylesheet" href="assets/css/cs-skin-elastic.css">
      <link rel="stylesheet" href="assets/css/style.css">
      <link href='https://fonts.googleapis.com/css?family=Open+Sans:400,600,700,800' rel='stylesheet' type='text/css'>
      
   

   </head>
   <body>
   <!-- <script>
  function preventBack(){window.history.forward();}
  setTimeout("preventBack()", 0);
  window.onunload=function(){null};
</script> -->
      <aside id="left-panel" class="left-panel">
         <nav class="navbar navbar-expand-sm navbar-default">
            <div id="main-menu" class="main-menu collapse navbar-collapse">
               <ul class="nav navbar-nav">
                  <li class="menu-title">Menu</li>
                  <li class="menu-item-has-children ">
                     <a href="index.php" > Dasboard</a>
                  </li>
                  <li class="menu-item-has-children ">
                     <a href="Upload_job.php" >Upload Jobs</a>
                  </li>
                  <li class="menu-item-has-children ">
                     <a href="jobstatus.php"> Job Status</a>
                  </li>
                   <li class="menu-item-has-children dropdown">
                     <a href="allpostsjob.php" >Approved Jobs</a>
                  </li>
                   <li class="menu-item-has-children dropdown">
                     <a href="jobpurposal.php" > Jobs Purposals</a>
                  </li>
                   <li class="menu-item-has-children dropdown">
                     <a href="approvejobpurposal.php" > Approve Jobs Purposals </a>
                  </li>
				  <!-- <li class="menu-item-has-children ">
                     <a href="allemp.php" >All Applied Employees</a>
              </li> -->
                       <li class="menu-item-has-children ">
                     <a href="task.php?getid=<?Php echo $_SESSION['id'] ?>" >Hire a Freelancer</a>
                  </li>
                       <li class="menu-item-has-children ">
                     <a href="taskstatus.php">Task Status</a>
                  </li>
                   <li class="menu-item-has-children ">
                     <a href="alltask.php">Approved Freelancer Tasks</a>
                  </li>
                   <li class="menu-item-has-children ">
                     <a href="taskpurposal.php" > Task Purposal</a>
                  </li>
                   <li class="menu-item-has-children ">
                     <a href="approvetask.php" >Approve Task</a>
                  </li>
                   <!-- <li class="menu-item-has-children ">
                     <a href="taskapp.php" >All Tasks Applied</a>
                  </li> -->
                  </li>
               </ul>
            </div>
         </nav>
      </aside>
      <div id="right-panel" class="right-panel">
         <header id="header" class="header">
            <div class="top-left">
               <div class="navbar-header">
                  <a class="navbar-brand" href="index.html">Jobsco Company Panel</a>
                  <a class="navbar-brand hidden" href="index.html"><img src="images/logo2.png" alt="Logo"></a>
                  <a id="menuToggle" class="menutoggle"><i class="fa fa-bars"></i></a>
               </div>
            </div>
            <div class="top-right">
               <div class="header-menu">
                  <div class="user-area dropdown float-right">
                     <a href="#" class="dropdown-toggle active" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <?php echo isset($_SESSION['name']) ? htmlspecialchars($_SESSION['name']) : '<a class="nav-link" href="../userpanel/companylogin.php"><i class="fa fa-power-off"></i>"Re Sign in"</a>'?>
                     </a>
                     <div class="user-menu dropdown-menu">
                        <a class="nav-link" href="logout.php"><i class="fa fa-power-off"></i>Logout</a>
                     </div>
                  </div>
               </div>
            </div>
         </header>
         <?php
         include 'connection.php';
         ?>

    

     