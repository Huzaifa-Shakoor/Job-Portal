<?php
include 'header.php';
 ?>
 <head>
   <style type="text/css">
       .abc:hover{
       background-color: #B0E0E6;
       color: black;
      }
      .z:hover {
        background-color: #DCDCDC;
      }
   </style>
 </head>
  <a href="allgovcategory.php"> <button class="btn btn-primary abc float-right"  style="font-size: 15px;text-align: right;margin-top: 20px;margin-right: 10px;"> ALL GOV CATEGORIES &nbsp; <i style="font-size: 13PX;" class="fa fa-list"></i> </button></a>

 <form action="govcategoryaddaction.php" method="post" enctype="multipart/form-data">
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1> Add Category</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">

            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-md-12">
          <div class="card card-primary">
            <div class="card-header" style="background-color: black">
              <h3 class="card-title" >Add New Category</h3>

              <div class="card-tools">
                <button type="button" class="btn btn-tool" data-card-widget="collapse" data-toggle="tooltip" title="Collapse">
                  <i class="fas fa-minus"></i></button>
              </div>
            </div>
                 <div class="card-body">

            <div class="card-body">
              <div class="form-group">
                <label for="inputName">Goverment Category Name</label>
                <input type="text" required name="name" id="inputName" class="form-control">
        </div>


                    <div class="form-group">
                    <a href="#myModal" class="trigger-btn" data-toggle="modal"> <button class="btn btn-success float-right">Add</button></a>
              <a href="index.php"><button class="btn btn z float-right" name="submit">Cancle</button>

              <div id="myModal" class="modal fade">
  <div class="modal-dialog modal-confirm">
    <div class="modal-content">
      <div class="modal-header flex-column">
        <div class="icon-box">
          <!-- <i class="material-icons">&#xE5CD;</i> -->
        </div>
        <h4 class="modal-title w-100">Category Added Successfully</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
      </div>
      <div class="modal-body">
        <p>If you Need to Dosent Add this category So Just Click On Cancel Button</p>
      </div>
      <div class="modal-footer justify-content-center">
        <button type="button" class="btn btn-secondary close" data-dismiss="modal">Cancel</button>
        <button class="btn btn-success float-right" name="submit">Ok</button>
      </div>
    </div>
  </div>
</div>
              </div>
            </div>
            <!-- /.card-body -->
          </div>
          <!-- /.card -->

        </div>

    </section>
    <!-- /.content -->

  </div>
  <!-- /.content-wrapper -->
</form>
 <?php
include 'footer.php';
  ?>
