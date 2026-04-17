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
  <div class="col-md-12"  style="padding-left: 20%;">
   <div class="card" style="margin-top:5%;">
  <div class="card-header">
    <h3 class="card-title">All Gobs</h3>
  </div>
  <!-- /.card-header -->
  <div class="card-body">
    <table id="example1" class="table  table-striped display" style="width:100%">
      <thead>
        <tr>
        <th scope="col">#</th>
        <th scope="col"> LOGO</th>
        <th scope="col"> JOB NAME</th>
        <th scope="col"> CATEGORY</th>
        <th scope="col"> COMPANY NAME</th>
        <th  scope="col"> MINIMUM & MAX SALARY</th>
        <th scope="col">LOCATION</th>
        <th scope="col">ACTION</th>
        </tr>
      </thead>
      <tbody>
      <?php
      require "connection.php";
      $qry = "SELECT * FROM job_post where `status` = 0";
      $res = mysqli_query($conn, $qry);
      if (!$res) {
        die("Query failed: " . mysqli_error($conn));
      }

      while ($row = mysqli_fetch_assoc($res)) {
        $catid = $row['cat_id'];
        $cityid = $row['job_city_fk'];
        $img = $row['job_logo'];
        $comp = $row['comp_id'];
      ?>
        <tr>
          <td><?php echo $row['job_id']; ?></td>
          <td>
          <?php  echo " <img src='../company/images/$img' style='height:60px;width:60px;' alt=''>";?></td>
          <td ><?php echo $row['job_name']; ?></td>
          <?php
                                 $qry_cat = "SELECT cat_name FROM category WHERE cat_id = $catid";
                                 $res1 = mysqli_query($conn, $qry_cat);
                                 while ($roww = mysqli_fetch_array($res1)) {
                                 ?>
          <td ><?php echo $roww['cat_name']; ?></td>
          <?php
                                 }
          ?>
            <?php
                                 $qry_comp = "SELECT comp_name FROM company_info WHERE comp_id = $comp";
                                 $res2 = mysqli_query($conn, $qry_comp);
                                 while ($roww = mysqli_fetch_array($res2)) {
                                 ?>
          <td style= "white-space: pre-wrap; word-wrap: break-word; overflow-wrap: break-word; max-width: 130px; overflow: hidden; text-overflow: ellipsis;"><?php echo $roww['comp_name']; ?></td>
          <?php
                                 }
          ?>
          <td> <span class="product"><?php echo $row['job_min_salary']; ?> - <?php echo $row['job_max_salary']; ?></span> </td>
          <?php
                                 $qry_city = "SELECT city_name FROM job_city WHERE city_id = $cityid";
                                 $res3 = mysqli_query($conn, $qry_city);
                                 while ($opt = mysqli_fetch_array($res3)) {
                                 ?>
          <td><?php echo $opt['city_name']; ?></td>
          <?php
                                 }
          ?>
          <td>
          <a href="details.php?jid=<?php echo $row['job_id']; ?>&comid=<?php echo $comp  ?>"><button type="button" class="btn btn-block bg-gradient-success btn-sm"><span class="badge badge-complete">Details</span>
          </button></a>

                                 </td>
          <div>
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
