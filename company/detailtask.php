<?php
include 'header.php';
$id=$_GET['getid'];
  ?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1><i class="fa fa-globe"></i> Task Details</h1>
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
        $query="SELECT * FROM `task` where task_id = $id";
        $result=mysqli_query($conn,$query);
        $row=mysqli_fetch_array($result);
        $catid = $row['task_cat'];
        ?>
                  <!-- <a href="dedit.php?id="><button class="btn btn-success"><i style="font-size: 12px;" class="fa fa-pencil"></i>Edit</button></a> -->
     <a href="#myModal" class="trigger-btn" data-toggle="modal"><button class="btn btn-danger"><i style="font-size: 12px;" class="fa fa-trash-o"></i>&nbsp;Delete</button></a>
                    
                    
                  </h4>
                </div>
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
      <a href="ddeletetask.php?id=<?php echo  $row['task_id']?>">  <button type="button" class="btn btn-danger">Delete</button></a>
      </div>
    </div>
  </div>
</div>  
                
                <!-- /.col -->
              </div><br><br>
              <!-- info row -->
              <div class="row invoice-info">
                <div class="col-sm-6 invoice-col">
                  (You Can Edit  Delete Jobs)<br><br>
                  <address>
                    <strong>Name:</strong><br><?php echo $row['task_name']; ?> <br>
                    <?php
                                 $qry = "SELECT `task_cat_name` FROM `task_cat` WHERE task_cat_id = $catid";
                                 $res = mysqli_query($conn, $qry);
                                 while ($roww = mysqli_fetch_array($res)) {
                                 ?>
                    <strong>Category:</strong> <br> <?php echo $roww['task_cat_name']; ?><br>
                    <?php
                                 } ?>
                    <strong>Descriptions:</strong><br> <?php echo $row['task_des']; ?> <br>
                    <div class="col-sm-6 invoice-col">
                    <strong>Max to Min Salary:</strong>  <br> <?php echo $row['min_budget']; ?> - <?php echo $row['max_budget']; ?> <br>
                     <strong>Published Date:</strong> <br> <?php echo $row['task_pst_date']; ?>  <br>
                  </address>
                </div>

  <?php 
include 'footer.php';
   ?>