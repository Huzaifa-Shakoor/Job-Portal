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
  <a href="alltask.php"> <button  class="btn btn-primary float-right abc"  style="font-size: 15px;text-align: right;;margin-top: 20px;margin-right: 10px;margin-bottom: 20px;"> ALL TASKS &nbsp; </button></a>
  <div class="col-md-12"  style="padding-left: 20%;">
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
        <th scope="col"> User Budget</th>
        <th scope="col"> Link</th>
        <th scope="col"> Message</th>
        <th  scope="col"> User Name</th>
        <th scope="col"> COMPANY NAME</th>
        <th scope="col">DETAILS</th>
        </tr>
      </thead>
      <tbody>
      <?php
      require "connection.php";
      $qry = "SELECT * FROM `request_task` WHERE `status` = 0";
      $res = mysqli_query($conn, $qry);
      if (!$res) {
        die("Query failed: " . mysqli_error($conn));
      }

      while ($row = mysqli_fetch_assoc($res)) {
        $taskid=$row['task_id_fk'];
        $userid=$row['user_id_fk'];
      ?>
        <tr>
          <td><?php echo $row['req_task_id']; ?></td>
          <td ><?php echo $row['req_task_budget']; ?></td>
          <td ><?php echo $row['link']; ?></td>
          <td ><?php echo $row['req_task_message']; ?></td>

          <?php
                                 $qry_cat = "SELECT jobsco_name FROM jobsco_user WHERE jobsco_id = $userid";
                                 $res1 = mysqli_query($conn, $qry_cat);
                                 while ($roww = mysqli_fetch_array($res1)) {
                                 ?>
          <td ><?php echo $roww['jobsco_name']; ?></td>
          <?php
                                 }
          ?>
            <?php
                                 $qry2 = "SELECT company_info.comp_name,company_info.comp_id,task.task_id FROM company_info INNER JOIN task on task.task_id = $taskid  WHERE company_info.comp_id = task.company_id";
                                 $res2 = mysqli_query($conn, $qry2);
                                 while ($row2 = mysqli_fetch_array($res2)) {
                                 ?>
          <td style= "white-space: pre-wrap; word-wrap: break-word; overflow-wrap: break-word; max-width: 130px; overflow: hidden; text-overflow: ellipsis;"><?php echo $row2['comp_name']; ?></td>
          <?php
                                 }
          ?>
          <td>
          <a href="taskdetails.php?getid=<?php echo $taskid ?>&uid=<?php echo $userid ?>">  <button type="button" class="btn btn-block bg-gradient-success btn-sm"><span class="badge badge-complete">Details</span>
          </button></a></td>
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
