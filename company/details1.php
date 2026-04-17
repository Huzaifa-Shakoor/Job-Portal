<?php
include 'header.php';
$query="SELECT * FROM `apply_job` INNER JOIN jobseeker_reg ON apply_job.user_id=jobseeker_reg.jsr_id INNER JOIN job_post ON apply_job.Job_id=job_post.j_id";
$result=mysqli_query($conn,$query);
$row=mysqli_fetch_array($result);
  ?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1><i class="fa fa-globe"></i> Job Details</h1>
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
                  <a href="<?php echo "dedit.php?id=".$row[0]?>"><button class="btn btn-success"><i style="font-size: 12px;" class="fa fa-pencil"></i>Edit</button></a>
     <a href="#myModal" class="trigger-btn" data-toggle="modal"><button class="btn btn-danger"><i style="font-size: 12px;" class="fa fa-trash-o"></i>Delete</button></a>
                    
                    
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
      <a href="<?php echo "ddelete.php?id=".$row[0]?>">  <button type="button" class="btn btn-danger">Delete</button></a>
      </div>
    </div>
  </div>
</div>  
                
                <!-- /.col -->
              </div><br><br>
              <!-- info row -->
              <div class="row invoice-info">
                <div class="col-sm-6 invoice-col">
                  (You Can Edit, Update or Delete Jobs)<br><br>
                  <address>
                    <strong>Name Of Employee:</strong><br>  <?= $row[1]?> <br>
                    <strong>Email:</strong> <br><?= $row[2]?> <br>
                    <strong>Portfolio Website:</strong><br><a href="<?php echo '$row[3]'?>"><?= $row[3]?></a>  <br>
                    <strong>CV of Employee:</strong><br><a href="<?php echo '$row[3]'?>">  <?= $row[4]?></a> <br>
                    <strong>Cover Letter:</strong><br> <?= $row[5]?> <br>
                    <strong>Contact No:</strong><br>  <?= $row[11]?> <br>
                    <strong>Designation:</strong> <br> <?= $row[14]?> <br> </div>
                    <div class="col-sm-6 invoice-col">
              <!--       <strong>Max to Min Salary:</strong>  <br><?= $row[9]?> - <?= $row[10]?> <br>
                     <strong>Published Date:</strong> <br> <?= $row[13]?>  <br>
                      <strong>Last Date</strong><br>  <?= $row[12]?> <br>
                       <strong>Country:</strong> <br> <?= $row[14]?> <br>
                        <strong>City:</strong><br>  <?= $row[15]?> <br>
                         <strong>Job Nature:</strong> <br> <?= $row[16]?> <br> -->
                  </address>
                </div>
                <!-- /.col -->
                <!-- <div class="col-sm-4 invoice-col">
                  To
                  <address>
                    <strong>John Doe</strong><br>
                    795 Folsom Ave, Suite 600<br>
                    San Francisco, CA 94107<br>
                    Phone: (555) 539-1037<br>
                    Email: john.doe@example.com
                  </address>
                </div>
            -->     <!-- /.col -->
                
         
            <!-- /.invoice -->
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
  <?php 
include 'footer.php';
   ?>