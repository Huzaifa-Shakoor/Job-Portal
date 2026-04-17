<?php 
include 'header.php';

 ?>
   <?php 
// Check if a session is not already started
if (session_status() == PHP_SESSION_NONE) {
   session_start();
}
$id = $_SESSION['id'];
$query="SELECT * 
FROM `task` 
INNER JOIN `company_info` 
ON `task`.`company_id` = `company_info`.`comp_id` 
WHERE `company_info`.`comp_id` = $id 
AND `task`.`status` = 0; ";
$result=mysqli_query($conn,$query);
   ?>
            <div class="content pb-0">
            <div class="orders">
               <div class="row">
                  <div class="col-xl-12">
                     <div class="card">
                        <div class="card-body">
                           <h4 class="box-title">Task Status </h4>
                           <p>Your Task Successfully sent to Jobsco.pk admin If admin Approve your task will e listing</p>
                        </div>
                        <div class="card-body--">
                           <div class="table-stats order-table ov-h">
                              <table class="table ">
                                 <thead>
                                    <tr>
                                       <th class="serial">id</th>
                                       
                                       <th>Name</th>
                                       <th>Description</th>
                                       <th>Category</th>
                                       <th>Minimum & Max Buget</th>
                                       
                                       <th>Details</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                    <?php while ($row=mysqli_fetch_array($result)) { 
                                       $catid = $row['task_cat'];
                                     ?><tr>
                                       <td class="serial"><?php echo $row['task_id']; ?></td>
                                       
                                       <td> <?php echo $row['task_name']; ?> </td>
                                       <td style="white-space: pre-wrap; word-wrap: break-word; overflow-wrap: break-word; max-width: 400px; overflow: hidden; text-overflow: ellipsis;"> <span class="name"><?php echo $row['task_des']; ?></span> </td>
                                       <?php
                                 $qry = "SELECT `task_cat_name` FROM `task_cat` WHERE task_cat_id = $catid";
                                 $res = mysqli_query($conn, $qry);
                                 while ($roww = mysqli_fetch_array($res)) {
                                 ?>
                                       <td> <span class="product"><?php echo $roww['task_cat_name']; ?></span> </td>
                                       <?php }?>
                                       <td><span class=""><?php echo $row['min_budget']; ?>PKR - <?php echo $row['max_budget']; ?>PKR</span></td>
                                       <td>
                                         <a href="detailtask.php?getid=<?php echo $row['task_id']; ?>"> <span class="badge badge-complete">Details</span></a>
                                       </td>
                                    </tr>
                                 <?php } ?>
                                   <!--  <tr>
                                       <td class="serial">2.</td>
                                       <td class="avatar">
                                          <div class="round-img">
                                             <a href="#"><img class="rounded-circle" src="images/avatar/2.jpg" alt=""></a>
                                          </div>
                                       </td>
                                       <td> #5468 </td>
                                       <td> <span class="name">Gregory Dixon</span> </td>
                                       <td> <span class="product">iPad</span> </td>
                                       <td><span class="count">250</span></td>
                                       <td>
                                          <span class="badge badge-complete">Complete</span>
                                       </td>
                                    </tr>
                                    <tr>
                                       <td class="serial">3.</td>
                                       <td class="avatar">
                                          <div class="round-img">
                                             <a href="#"><img class="rounded-circle" src="images/avatar/3.jpg" alt=""></a>
                                          </div>
                                       </td>
                                       <td> #5467 </td>
                                       <td> <span class="name">Catherine Dixon</span> </td>
                                       <td> <span class="product">SSD</span> </td>
                                       <td><span class="count">250</span></td>
                                       <td>
                                          <span class="badge badge-complete">Complete</span>
                                       </td>
                                    </tr>
                                    <tr>
                                       <td class="serial">4.</td>
                                       <td class="avatar">
                                          <div class="round-img">
                                             <a href="#"><img class="rounded-circle" src="images/avatar/4.jpg" alt=""></a>
                                          </div>
                                       </td>
                                       <td> #5466 </td>
                                       <td> <span class="name">Mary Silva</span> </td>
                                       <td> <span class="product">Magic Mouse</span> </td>
                                       <td><span class="count">250</span></td>
                                       <td>
                                          <span class="badge badge-pending">Pending</span>
                                       </td>
                                    </tr>
                                    <tr class=" pb-0">
                                       <td class="serial">5.</td>
                                       <td class="avatar pb-0">
                                          <div class="round-img">
                                             <a href="#"><img class="rounded-circle" src="images/avatar/6.jpg" alt=""></a>
                                          </div>
                                       </td>
                                       <td> #5465 </td>
                                       <td> <span class="name">Johnny Stephens</span> </td>
                                       <td> <span class="product">Monitor</span> </td>
                                       <td><span class="count">250</span></td>
                                       <td>
                                          <span class="badge badge-complete">Complete</span>
                                       </td>
                                    </tr> -->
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