<?php 
include 'header.php';

 ?>
 <?php
   session_start();
   $abc=$_SESSION['cmpp_id'];
   
 $query="SELECT * FROM `apply_job` INNER JOIN jobseeker_reg ON apply_job.user_id=jobseeker_reg.jsr_id INNER JOIN job_post ON apply_job.Job_id=job_post.j_id WHERE job_post.cmp_id=$abc";

$result=mysqli_query($conn, $query);
// echo "<pre>";
// print_r($result);
// echo "</pre>";
   ?>
<div class="content pb-0">
            <div class="orders">
               <div class="row">
                  <div class="col-xl-12">
                     <div class="card">
                        <div class="card-body">
                           <h4 class="box-title">All Applied Employees </h4>
                        </div>
                        <div class="card-body--">
                           <div class="table-stats order-table ov-h">
                              <table class="table ">
                                 <thead>
                                    <tr>
                                       <th class="serial">#</th>
                                       <th class="avatar">Logo</th>
                                       <th>ID</th>
                                       <th>Designantion</th>
                                       <th>CV</th>
                                       <th>Email</th>
                                       <th>Number</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                    <tr>
                                      <?php while($row=mysqli_fetch_array($result)) { 
                                    $img=$row[24]; ?><tr>
                                       <td class="serial"><?php echo $row[0]; ?></td>
                                       <td class="avatar">
                                          <div class="round-img">
                                             <a href="#"><?php echo "<img class='rounded-circle' src='images/$img' alt=''>"?></a>
                                          </div>
                                       </td>

                                       <td> <?php echo $row[14]; ?> </td>
                                       <td> <span class="name"><a href="<?php echo'row[4]'  ?>"><?php echo $row[4]; ?></a></span> </td>
                                       <td> <span class="product"><?php echo $row[2]; ?></span> </td>
                                       <td><span class=""><?php echo $row[11]; ?> </span></td>
                                       <td>
                                         <a href="details1.php"> <span class="badge badge-complete">Details</span></a>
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
          <?php 
include 'footer.php';
  ?>