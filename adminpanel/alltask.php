<?php
include 'header.php';
  ?>

    <link rel="stylesheet" type="text/css" href="https://code.jquery.com/jquery-3.5.1.js">
    <link rel="stylesheet" type="text/css" href="assets/css/style1.css">

    <script >
      $(document).ready(function() {
    $('#example').DataTable();
} );
    </script>
    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/1.10.23/js/jquery.dataTables.min.js"></script>
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.23/css/jquery.dataTables.min.css">
  </head>
  <!-- <a href="category.php"> <button  class="btn btn-primary float-right abc"  style="font-size: 15px;text-align: right;;margin-top: 20px;margin-right: 10px;margin-bottom: 20px;"> ADD CATEGORY &nbsp; <i style="font-size: 13PX;" class="fa fa-plus"></i> </button></a> -->
  <div class="col-md-12 col-lg-12"  style="padding-left: 20%;">
   <div class="card" style="margin-top:5%;">
  <div class="card-header">
    <h3 class="card-title">All Requests</h3>
  </div>
  <!-- /.card-header -->
  <div class="card-body">
    <table id="example1" class="table  table-striped display" style="width:100%">
      <thead>
        <tr>
        <th scope="col">#</th>
        <th scope="col">Task Name</th>
        <th scope="col"> Category</th>
        <th scope="col"> Min-Max</th>
        <th scope="col"> COMPANY NAME</th>
        <th  scope="col">Task Duration</th>
        <th  scope="col">Task Post Date</th>
        <th  scope="col">Action</th>
        </tr>
      </thead>
      <tbody>
      <?php
      require "connection.php";
      $qry = "SELECT * FROM `task` Where `status` = 0 ";
      $res = mysqli_query($conn, $qry);
      if (!$res) {
        die("Query failed: " . mysqli_error($conn));
      }

      while ($row = mysqli_fetch_assoc($res)) {
        $comp=$row['company_id'];
        $cat=$row['task_cat'];
      ?>
        <tr>
          <td><?php echo $row['task_id']; ?></td>
          <td><?php echo $row['task_name']; ?></td>
          <?php
                                 $qry_cat = "SELECT task_cat_name FROM task_cat WHERE task_cat_id = $cat";
                                 $res1 = mysqli_query($conn, $qry_cat);
                                 while ($row1 = mysqli_fetch_array($res1)) {
                                 ?>
          <td><?php echo $row1['task_cat_name']; ?></td>
          <?php  } ?>

          <td ><?php echo $row['min_budget']; ?>-<?php echo $row['max_budget']; ?></td>
          <?php
                                 $qry_cat = "SELECT comp_name FROM company_info WHERE comp_id = $comp";
                                 $res2 = mysqli_query($conn, $qry_cat);
                                 while ($row2 = mysqli_fetch_array($res2)) {
                                 ?>
          <td><?php echo $row2['comp_name']; ?></td>
          <?php  } ?>
          <td ><?php echo $row['task_duration']; ?></td>
          <td ><?php echo $row['task_pst_date']; ?></td>
<td>
  <!-- Approve Button  -->
<a href="#myModal" class="trigger-btn" data-toggle="modal"><button class="btn btn-success"><i class="fa fa-cheak"></i>&nbsp;Approve</button></a> <br>
OR
<a href="#myModa2" class="trigger-btn" data-toggle="modal"><button class="btn btn-danger"><i class="fa fa-trash"></i>&nbsp;Rejected</button></a>

</td>
<div id="myModal" class="modal fade">
  <div class="modal-dialog modal-confirm">
    <div class="modal-content">
      <div class="modal-header flex-column">
        <div class="icon-box">
          <i class="material-icons">&#xE5CD;</i>
        </div>
        <h4 class="modal-title w-100">Approve Successfuly</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
      </div>
      <div class="modal-body">
        <p>Task Approved By Admin</p>
      </div>
      <div class="modal-footer justify-content-center">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
      <a href="taskapprove.php?id=<?php echo $row['task_id']; ?>">  <button type="button" class="btn btn-success">Approve</button></a>
      </div>
    </div>
  </div>
</div>
<!-- Rejected Button  -->
<div id="myModa2" class="modal fade">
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
      <a href="deletetask.phpid=<?php echo $row['task_id'];?>">  <button type="button" class="btn btn-danger">Delete</button></a>
      </div>
    </div>
  </div>
</div>

</td>

            </div>
          </div>
          <?php
      }
      ?>
        </div>
      </tbody>

    </table>
  </div>
</div>


              </div>
<?php
include 'footer.php';
  ?>
