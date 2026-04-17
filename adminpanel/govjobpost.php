<?php
include 'header.php';


?>


<form action="govjoaddaction.php" method="post" enctype="multipart/form-data">
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1> ADD JOB </h1>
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
              <h3 class="card-title">Add New Gov Job</h3>

              <div class="card-tools">
                <button type="button" class="btn btn-tool" data-card-widget="collapse" data-toggle="tooltip" title="Collapse">
                  <i class="fas fa-minus"></i></button>
              </div>
            </div>
            <div class="card-body">

              <div class="card-body">
                <div class="form-group">
                  <label for="company" class=" form-control-label">Job Name</label>
                  <input type="text" required name="govname" placeholder="Enter your Task" class="form-control">
                </div>

              </div>
              <div class="form-group">
                <label for="country" class=" form-control-label">PDF</label><input type="file" class="form-control" required name="govimg">
              </div>


              <div class="form-group">
                <label for="country" class=" form-control-label">LOGO</label><input type="file" class="form-control" required name="govpdf">
              </div>

              <div class="form-group">
                <label for="inputName">Job Category</label>



                <select id="brandid" required class="custom-select my-1 mr-sm-2" name="selectcat">
                  <?php
                  require "connection.php";
                  $query = "SELECT * FROM `gov_job`";
                  $result = mysqli_query($conn, $query);

                  while ($row = mysqli_fetch_array($result)) { ?>

                    <option value="<?php echo $row['gov_id']; ?>"><?php echo $row['gov_name']; ?></option>
                  <?php  } ?>

                  ?>
                </select>
              </div>


              <div class="form-group">
                <label for="company" class=" form-control-label">Website URL</label>
                <input required type="text" name="govweb" placeholder="www.nadra.com" class="form-control">
              </div>
              <div class="form-group">
                <label for="vat" class=" form-control-label">Gov Job Detail</label>
                <textarea required placeholder="Who are we looking for?Our organization is characterized by young and smart talent with lots of energy and initiative. We are extremely performance oriented and believe in letting the best people and ideas grow ..." class="form-control" cols="1" rows="8" name="govdet"></textarea>
              </div>

              <div class="form-group">
              <a href="#myModal" class="trigger-btn" data-toggle="modal"><button class="btn btn-success float-right">Add</button></a>
                <a href="dashboard.php"> <button class="btn btn z float-right" >Cancle</button>

                  <div id="myModal" class="modal fade">
                    <div class="modal-dialog modal-confirm">
                      <div class="modal-content">
                        <div class="modal-header flex-column">
                          <div class="icon-box">
                            <!-- <i class="material-icons">&#xE5CD;</i> -->
                          </div>
                          <h4 class="modal-title w-100">Job Posted Successfully</h4>
                          <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                        </div>
                        <div class="modal-body">
                          <p>If you  Dosent Need to Add this Job So Just Click On Cancel Button</p>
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
