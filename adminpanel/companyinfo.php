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
    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/1.10.23/js/jquery.dataTables.min.js"></script>
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.23/css/jquery.dataTables.min.css">
  </head>
  <div class="col-md-12"  style="padding-left: 20%;">
   <div class="card" style="margin-top:5%;">
  <div class="card-header">
    <h3 class="card-title">All Registered Companies Information</h3>
  </div>
  <!-- /.card-header -->
  <div class="card-body">
    <table id="example1" class="table table-bordered table-striped display" style="width:100%">
      <thead>
        <tr>
                            <th scope="col">Id</th>
                            <th scope="col">Company Name</th>
                            <th scope="col">Company Email</th>
                            <th scope="col">Company Password</th>
                            <th scope="col">Registration Date</th>
                            <th scope="col"> Action</th>
                            <th scope="col"> Status</th>

        </tr>
      </thead>
      <tbody>
      <?php
                        require "connection.php";
                        $qry = "SELECT * FROM `company_info`";
                        $res = mysqli_query($conn, $qry);
                        if (!$res) {
                            die("Query failed: " . mysqli_error($conn));
                        }

                        while ($opt = mysqli_fetch_assoc($res)) {
                          $modalId = 'myModal' . $opt["comp_id"]; // Unique ID for each modal
                       $status =  $opt["status"];
                        ?>
                            <tr>
                                <td><?php echo $opt["comp_id"]; ?></td>
                                <td><?php echo $opt["comp_name"]; ?></td>
                                <td><?php echo $opt["comp_email"]; ?></td>
                                <td><?php echo $opt["comp_password"]; ?></td>
                                <td><?php echo $opt["comp_reg_date"]; ?></td>
                                <div><td><a href="#<?php echo $modalId; ?>" class="trigger-btn" data-toggle="modal"><button class="btn btn-danger mx-5"><i style="font-size: 12px;" class="fa fa-trash"></i></button></a>

                              </td>
                            <td>
                              <a href=""></a>
                              <?php
                              if($status == 0 ){
                                echo ' <a href="compunlock.php?getid='. $opt["comp_id"] .'" class="btn btn-danger mx-5" ><i style="font-size: 12px;" class="fa fa-lock"></i></a>';
                              }else{
                                echo ' <a href="complock.php?getid='. $opt["comp_id"] .'" class="btn btn-success mx-5" ><i style="font-size: 12px;" class="fa fa-unlock"></i></a>';
                              }
                              ?></td></div>
                            </tr>
                            <!-- Modal HTML -->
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
      <a href="<?php echo "compdelete.php?dltid=".$opt["comp_id"]?>">  <button type="button" class="btn btn-danger">Delete</button></a>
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

