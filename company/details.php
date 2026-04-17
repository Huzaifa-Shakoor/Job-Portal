<?php
include 'header.php';

  ?>
  <?php 
  $jid = $_GET['getid'];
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
        <?php
        $query="SELECT * FROM `job_post` where job_id =  $jid";
        $result=mysqli_query($conn,$query);
        $row=mysqli_fetch_array($result);

        $catid = $row['cat_id'];
        $jid = $row['job_id'];
        $cityid = $row['job_city_fk'];
        ?>
                  <!-- <a href="dedit.php?id="><button class="btn btn-success"><i style="font-size: 12px;" class="fa fa-pencil"></i>Edit</button></a> -->
     <a href="#myModal" class="trigger-btn" data-toggle="modal"><button class="btn btn-danger"><i style="font-size: 12px;" class="fa fa-trash-o"></i>&nbsp;Delete</button></a>
     <a href="jobupdate.php?getid=<?php echo $jid ?>"><button class="btn btn-success"><i style="font-size: 12px;" class="fa fa-edit"></i>&nbsp;Edit</button></a>
                    
                    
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
      <a href="ddelete.php?id=<?php echo  $row['job_id']?>">  <button type="button" class="btn btn-danger">Delete</button></a>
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
                    <strong>Name:</strong><br><?php echo $row['job_name']; ?> <br>
                    <?php
                                 $qry = "SELECT `cat_name` FROM `category` WHERE cat_id = $catid";
                                 $res = mysqli_query($conn, $qry);
                                 while ($roww = mysqli_fetch_array($res)) {
                                 ?>
                    <strong>Category:</strong> <br> <?php echo $roww['cat_name']; ?><br>
                    <?php
                                 } ?>
                    <strong>Descriptions:</strong><br> <?php echo $row['job_des']; ?> <br>
                   
                    <strong>Responsibility:</strong><br> <br>
                    <p><?php echo $row['respo']; ?></p>  
                    <br>
                    <strong>Qulifications:</strong><br> <?php echo $row['job_qualification']; ?> <br>
                    <strong>Benifits:</strong><br>  <?php echo $row['job_benifit']; ?> <br>
                    <strong>Vacanxies:</strong> <br>  <?php echo $row['job_no_vacancy']; ?> <br> </div>
                    <div class="col-sm-6 invoice-col">
                    <strong>Max to Min Salary:</strong>  <br> <?php echo $row['job_min_salary']; ?> - <?php echo $row['job_max_salary']; ?> <br>
                     <strong>Published Date:</strong> <br> <?php echo $row['job_publish_date']; ?>  <br>
                      <strong>Last Date</strong><br>  <?php echo $row['job_last_date']; ?> <br>
                      <?php
                                 $qry = "SELECT `city_name` FROM `job_city` WHERE city_id = $cityid";
                                 $res = mysqli_query($conn, $qry);
                                 while ($opt = mysqli_fetch_array($res)) {
                                 ?>
                        <strong>City:</strong><br>  <?php echo $opt['city_name']; ?> <br>
                        <?php
                                 }
                        ?>
                         <strong>Job Nature:</strong> <br><?php echo $row['job_nature']; ?><br>
                         <strong>Gender:</strong> <br><?php echo $row['gender']; ?><br>
                         <strong>Experience:</strong> <br><?php echo $row['experience']; ?><br>
                         
                  </address>
                </div>
                </div>
                </div>

  <?php 
include 'footer.php';
   ?>