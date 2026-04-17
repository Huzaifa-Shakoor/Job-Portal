<?php
include 'header.php';
$idd= $_GET['tid'];
$uid = $_GET['uid'];
$rid = $_GET['rtid'];
  ?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1><i class="fa fa-globe"></i> All Details</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Details</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
           <!--  <div class="callout callout-info">
              <h5><i class="fas fa-info"></i> Note:</h5>
              This page has been enhanced for printing. Click the print button at the bottom of the invoice to test.
            </div>

 -->
            <!-- Main content -->
            
            <div class="invoice p-3 mb-3">
              <!-- title row -->
              <div class="row">
                <div class="col-12">
                  <h4>
        <?php
        $query="SELECT * FROM `jobsco_user` where jobsco_id = $uid ";
        $result=mysqli_query($conn,$query);
        $row=mysqli_fetch_array($result);
        ?>
                  <!-- <a href="dedit.php?id="><button class="btn btn-success"><i style="font-size: 12px;" class="fa fa-pencil"></i>Edit</button></a> -->
                  <a href="#myModal1" class="trigger-btn" data-toggle="modal"><button class="btn btn-success"><i class="fa fa-check-circle"></i>&nbsp;Approve</button></a>
     <a href="#myModal" class="trigger-btn" data-toggle="modal"><button class="btn btn-danger"><i class="fa fa-trash-o"></i>&nbsp;Delete</button></a>
     <a href="mailto:<?php echo $row['jobsco_email']; ?>"><button class="btn btn-success"><i class="fa fa-envelope"></i>&nbsp;Send Mail To Applied Cadinate</button></a>
                    
                  </h4>
                </div>
                <!-- delete modal  -->
                <div id="myModal" class="modal fade">
  <div class="modal-dialog modal-confirm">
    <div class="modal-content">
      <div class="modal-header flex-column">
        <div class="icon-box">
          <i class="material-icons">&#xE5CD;</i>
        </div>            
        <h4 class="modal-title w-100">Are you sure?</h4>  
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
      </div>
      <div class="modal-body">
        <p>Do you really want to delete these records? This process cannot be undone.</p>
      </div>
      <div class="modal-footer justify-content-center">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
      <a href="drtdelete.php?id=<?php echo  $rid?>">  <button type="button" class="btn btn-danger">Delete</button></a>
      </div>
    </div>
  </div>
</div>  
<!-- approve modal -->
                <div id="myModal1" class="modal fade">
  <div class="modal-dialog modal-confirm">
    <div class="modal-content">
      <div class="modal-header flex-column">
        <div class="icon-box">
          <i class="material-icons">&#xE5CD;</i>
        </div>            
        <h4 class="modal-title w-100">Jobsco Admin</h4>  
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
      </div>
      <div class="modal-body">
        <p>Job Approved Successfully</p>
      </div>
      <div class="modal-footer justify-content-center">
        <button type="button" class="btn btn-secondary close" data-dismiss="modal">Cancel</button>
      <a href="taskapprove.php?id=<?php echo  $rid ?>"><button type="button" class="btn btn-danger">Approved</button></a>
      </div>
    </div>
  </div>
</div>  
                
                <!-- /.col -->
              </div><br><br>
              <!-- info row -->
              <div class="row invoice-info">
                <div class="col-sm-6 invoice-col">
                  (You Can Edit  Delete Requests)<br><br>
                  <address>
                    <h3>Freelancer Information</h3>
                    <strong>Name:</strong><br><?php echo $row['jobsco_name']; ?> <br>
                    <strong>Email:</strong> <br> <?php echo $row['jobsco_email']; ?><br>
                   
                    <strong>Phone:</strong><br><?php echo $row['jobsco_phone']; ?> <br>
                    <?php
                                 $qry ="SELECT * FROM `task` WHERE task_id = $idd";
                                 $res = mysqli_query($conn, $qry);
                                 while ($opt = mysqli_fetch_array($res)) {
                                    $taskid = $opt['task_cat'];
                                 ?>
                    <h3>Your Task</h3>
                    <strong>Task Name:</strong><br> <?php echo $opt['task_name']; ?> <br>
                    <?php
                                          $qry = "SELECT `task_cat_name` FROM `task_cat` WHERE task_cat_id = $taskid";
                                          $res = mysqli_query($conn, $qry);
                                          while ($opt1 = mysqli_fetch_array($res)) {
                                          ?>
                    <strong>Task Category</strong><br>  <?php echo $opt1['task_cat_name']; ?><br>
                    <?php  }  ?>
                    <strong>Task Description:</strong> <br>  <?php echo $opt['task_des']; ?><br> </div>
                    <div class="col-sm-6 invoice-col">
                    <strong>Max to Min Salary:</strong>  <br> <?php echo $opt['min_budget']; ?> - <?php echo $opt['max_budget']; ?> <br>
                     <strong>Task Duration:</strong> <br> <?php echo $opt['task_duration']; ?> <br>
                     <strong>Published Date:</strong> <br> <?php echo $opt['task_pst_date']; ?>  <br>
                        <?php
                                 }
                        ?>
                  </address>
                </div>

  <?php 
include 'footer.php';
   ?>