<?php
include 'header.php';
?>

<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.23/css/jquery.dataTables.min.css">
<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.10.23/js/jquery.dataTables.min.js"></script>
<script>
  $(document).ready(function() {
    $('#example').DataTable();
  });
</script>

<div class="col-md-12" style="padding-left: 20%;">
  <div class="card" style="margin-top:5%;">
    <div class="card-header">
      <h3 class="card-title">All Jobsco User Information</h3>
    </div>
    <div class="card-body">
      <table id="example1" class="table table-bordered table-striped display" style="width:100%">
        <thead>
          <tr>
            <th scope="col">Id</th>
            <th scope="col">User Name</th>
            <th scope="col">User Email</th>
            <th scope="col">User Password</th>
            <th scope="col">Phone</th>
            <th scope="col">Action</th>
          </tr>
        </thead>
        <tbody>
        <?php
          require "connection.php";
          $qry = "SELECT * FROM `jobsco_user`";
          $res = mysqli_query($conn, $qry);
          if (!$res) {
              die("Query failed: " . mysqli_error($conn));
          }

          while ($opt = mysqli_fetch_assoc($res)) {
            $modalId = 'myModal' . $opt["jobsco_id"]; // Unique ID for each modal
        ?>
            <tr>
              <td><?php echo $opt["jobsco_id"]; ?></td>
              <td><?php echo $opt["jobsco_name"]; ?></td>
              <td><?php echo $opt["jobsco_email"]; ?></td>
              <td><?php echo $opt["jobsco_password"]; ?></td>
              <td><?php echo $opt["jobsco_phone"]; ?></td>
              <td><a href="#<?php echo $modalId; ?>" class="trigger-btn" data-toggle="modal"><button class="btn btn-danger mx-5"><i style="font-size: 12px;" class="fa fa-trash"></i></button></a></td>
            </tr>

            <!-- Modal HTML with unique ID -->
            <div id="<?php echo $modalId; ?>" class="modal fade">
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
                    <a href="<?php echo "usdelete.php?dltid=".$opt["jobsco_id"]?>"><button type="button" class="btn btn-danger">Delete</button></a>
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

<?php
include 'footer.php';
?>
