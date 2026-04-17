<?php
include 'header.php';
  ?>

    <link rel="stylesheet" type="text/css" href="https://code.jquery.com/jquery-3.5.1.js">
    <link rel="stylesheet" type="text/css" href="assets/css/style1.css">

    <script >
      $(document).ready(function() {
    $('#example').DataTable();
} );
new DataTable('#example1', {
    responsive: true,
    rowReorder: {
        selector: 'td:nth-child(2)'
    }
});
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
        <th scope="col"> Username</th>
        <th scope="col"> Email</th>
        <th scope="col"> Link</th>
        <th scope="col"> CV</th>
        <th  scope="col"> CoverLetter</th>
        <th  scope="col"> Company Name</th>
        <th scope="col">DETAILS</th>
        </tr>
      </thead>
      <tbody>
      <?php
      require "connection.php";
      $qry = "SELECT * FROM `apply_job` WHERE `status` = 0";
      $res = mysqli_query($conn, $qry);
      if (!$res) {
        die("Query failed: " . mysqli_error($conn));
      }

      while ($row = mysqli_fetch_assoc($res)) {
        $jid=$row['job_fk'];
        $userid=$row['user_id_fk'];
        $appid=$row['apply_job_id'];
      ?>
        <tr>
          <td><?php echo $row['apply_job_id']; ?></td>
          <td ><?php echo $row['username']; ?></td>
          <td ><?php echo $row['email']; ?></td>
          <td ><a href = "../userpanel/images/<?php echo $row['link']; ?>">View Link</a></td>
          <td ><a href = "../userpanel/images/<?php echo $row['CV']; ?>">View CV</a></td>
          <td  style= "white-space: pre-wrap; word-wrap: break-word; overflow-wrap: break-word; max-width: 130px; overflow: hidden; text-overflow: ellipsis;"><?php echo $row['coverletter']; ?></td>


            <?php
                                 $qry2 = "SELECT company_info.comp_name,company_info.comp_id,job_post.job_id , job_post.comp_id FROM company_info INNER JOIN job_post on job_post.job_id = $jid where job_post.comp_id = company_info.comp_id"  ;
                                 $res2 = mysqli_query($conn, $qry2);
                                 while ($row2 = mysqli_fetch_array($res2)) {
                                 ?>
          <td ><?php echo $row2['comp_name']; ?></td>
          <?php
                                 }
          ?>
          <td>
          <a href="jobpurdetails.php?getid=<?php echo $jid ?>&uid=<?php echo $userid ?>&appid=<?php echo $appid ?>"><button type="button" class="btn btn-block bg-gradient-success btn-sm"><span class="badge badge-complete">Details</span>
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
