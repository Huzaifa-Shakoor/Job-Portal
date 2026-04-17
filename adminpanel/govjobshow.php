<?php
include 'header.php';
?>

<link rel="stylesheet" type="text/css" href="https://code.jquery.com/jquery-3.5.1.js">

<link rel="stylesheet" type="text/css" href="https://code.jquery.com/jquery-3.5.1.js">
<link rel="stylesheet" type="text/css" href="assets/css/style1.css">

<script>
  $(document).ready(function() {
    $('#example').DataTable();
  });
</script>
<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.10.23/js/jquery.dataTables.min.js"></script>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.23/css/jquery.dataTables.min.css">
</head> <a href="govjobpost.php"> <button class="btn btn-primary float-right abc" style="font-size: 15px;text-align: right;margin-right: 10px;margin-bottom: 20px; ;margin-top: 20px;"> POST GOV JOB &nbsp; <i style="font-size: 13PX;" class="fa fa-plus"></i> </button></a>
<div class="col-md-12 container_fluid" style="padding-left:20%;width:100%;">

  <div class="card" style="margin-top:5%;">
    <div class="card-header">
      <h3 class="card-title">All Goverment Jobs</h3>
    </div>
    <!-- /.card-header -->
    <div class="card-body">
      <div class="container">
        <div class="table-responsive">
          <table id="example1" class="table table-bordered table-striped display">
            <thead>
              <tr>
                <th scope="col">#</th>
                <th scope="col">Department</th>
                <th scope="col">Name</th>
                <th scope="col">Pdf</th>
                <th scope="col">Image</th>
                <th scope="col">Website</th>
                <th scope="col">Action</th>
              </tr>
            </thead>
            <tbody>
              <?php
              require "connection.php";
              $qry = "SELECT * FROM gov_job_post";
              $res = mysqli_query($conn, $qry);
              if (!$res) {
                die("Query failed: " . mysqli_error($conn));
              }

              while ($opt = mysqli_fetch_assoc($res)) {
                $catid = $opt["g_id_fk"];
              ?>
                <tr>
                  <td><?php echo $opt["gj_id"]; ?></td>
                  <?php
                  require "connection.php";
                  $qry_cat = "SELECT gov_name FROM gov_job WHERE gov_id = $catid";
                  $res1 = mysqli_query($conn, $qry_cat);
                  if (!$res1) {
                    die("Query failed: " . mysqli_error($conn));
                  }
                  $row = mysqli_fetch_assoc($res1)
                  ?>
                  <td>
                    <p><?php echo $row["gov_name"]; ?></p>
                  </td>
                  <td >
                    <p><?php echo $opt["gj_name"]; ?></p>
                  </td>
                  <td><a href="<?php echo $opt["gj_pic"]; ?>" target="_blank"><?php echo $opt["gj_pic"]; ?></a></td>
                  <td><img src="<?php echo $opt["gj_logo"]; ?>" alt="" height="60px" width="60px"></td>
                  <td style="white-space: pre-wrap; word-wrap: break-word; overflow-wrap: break-word; max-width: 200px; overflow: hidden; text-overflow: ellipsis;"><a href="<?php echo $opt["gj_website"]; ?>" target="_blank"><?php echo $opt["gj_website"]; ?></a></td>
                  <td>
                    <a href="#myModal" class="trigger-btn" data-toggle="modal">
                      <button class="btn btn-danger">
                        <i style="font-size: 12px;" class="fa fa-trash"></i>
                      </button>
                    </a>
                  </td>
                </tr>
                <!-- Modal HTML -->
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
                        <a href="<?php echo "govpostdelete.php?dltid=" . $opt["gj_id"] ?>">
                          <button type="button" class="btn btn-danger">Delete</button>
                        </a>
                      </div>
                    </div>
                  </div>
                </div>
              <?php
              }
              ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

</div>



<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<?php
include 'footer.php';
?>