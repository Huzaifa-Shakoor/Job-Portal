<?php
include 'header.php';

// Check if a session is not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$id = $_SESSION['id'];
?>


<div class="content pb-0">
   <div class="orders">
      <div class="row">
         <div class="col-xl-12">
            <div class="card">
               <div class="card-body">
                  <h4 class="box-title text-center"> Job Successfully Sent to Jobsco Admin. Admin Read your post and approve it . </h4>
                  <p class="box-title text-center"> Wait within 24 hours your post will be approved or rejected </p>
               </div>
               <div class="card-body--">
                  <div class="table-stats order-table ov-h">
                     <table class="table ">
                        <thead>
                           <tr>
                              <th class="serial">id</th>
                              <th class="avatar">Logo</th>
                              <th>Category</th>
                              <!-- <th>Designation</th> -->
                              <th>Minimum & Max Salary</th>
                              <th>Location</th>
                              <th>Details</th>
                           </tr>
                        </thead>
                        <tbody>
                           <?php
                           include 'connection.php';
                           $query = "SELECT * FROM `job_post` INNER JOIN company_info ON job_post.comp_id=company_info.comp_id WHERE company_info.comp_id=$id AND job_post.status = 0";
                           $result = mysqli_query($conn, $query);
                           while ($row = mysqli_fetch_array($result)) {
                              $img = $row['job_logo'];
                              $catid = $row['cat_id'];
                           ?>


                              <tr>
                                 <td class="serial"><?php echo $row['job_id']; ?></td>
                                 <td class="avatar">
                                    <div class="round-img">
                                       <a href="#"><?php echo "<img class='rounded-circle' src='images/$img' alt=''>" ?></a>
                                    </div>
                                 </td>
                                 <?php
                                 $qry = "SELECT `cat_name` FROM `category` WHERE cat_id = $catid";
                                 $res = mysqli_query($conn, $qry);
                                 while ($roww = mysqli_fetch_array($res)) {
                                 ?>
                                    <td><?php echo $roww['cat_name']; ?></td>
                                 <?php
                                 } ?>
                                 <!-- <td style="white-space: pre-wrap; word-wrap: break-word; overflow-wrap: break-word; max-width: 300px; overflow: hidden; text-overflow: ellipsis;"> <span class="name"><?php echo $row['job_des']; ?></span> </td> -->
                                 <td> <span class="product"><?php echo $row['job_min_salary']; ?> - <?php echo $row['job_max_salary']; ?></span> </td>
                                 <td><?php echo $row['job_nature']; ?></span></td>
                                 <td>
                                    <a href="details.php?getid=<?php echo $row['job_id']; ?>"> <span class="badge badge-complete">Details</span></a>
                                 </td>
                              </tr>
                           <?php } ?>
                        </tbody>
                     </table>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
<div class="clearfix"></div>
<<?php
   include 'footer.php';
   ?>