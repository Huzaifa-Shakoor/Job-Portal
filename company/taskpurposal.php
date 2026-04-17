<?php
include 'header.php';
?>
<?php
$comp_id = $_SESSION['id'];



?>
<div class="content pb-0">
    <div class="orders">
        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="box-title">Tasks Purposals</h4>
                        <p>If you approve this tasks at your budget your task will be assign to freelancer </p>
                    </div>
                    <div class="card-body--">
                        <div class="table-stats order-table ov-h">
                            <table class="table ">
                                <thead>
                                    <tr>
                                        <th class="serial">id</th>
                                        <th>Request Budget</th>
                                        <th>Link</th>
                                        <th>Message</th>
                                        <th>Task Name</th>
                                        <th>User</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    <?php
                                    $query1 = "SELECT request_task.req_task_id, request_task.req_task_budget, request_task.link, request_task.req_task_message, request_task.task_id_fk, request_task.user_id_fk,request_task.status, task.company_id, task.task_name 
           FROM request_task 
           INNER JOIN task ON task.task_id = request_task.task_id_fk where task.company_id = $comp_id AND
           request_task.status = 0 " ;
                                    $result1 = mysqli_query($conn, $query1);
                                    while ($row1 = mysqli_fetch_array($result1)) {
                                        $taskid = $row1['task_id_fk'];
                                        $userid = $row1['user_id_fk'];
                                        $reqid = $row1['req_task_id'];
                                    ?>

                                        <tr>
                                            <td class="serial"><?php echo $row1['req_task_id']; ?></td>

                                            <td> <?php echo $row1['req_task_budget']; ?> </td>
                                            <td style="white-space: pre-wrap; word-wrap: break-word; overflow-wrap: break-word; max-width: 200px; overflow: hidden; text-overflow: ellipsis;"> <span class="name"><?php echo $row1['link']; ?></span> </td>
                                            <td style="white-space: pre-wrap; word-wrap: break-word; overflow-wrap: break-word; max-width: 250px; overflow: hidden; text-overflow: ellipsis;"> <span class="product"><?php echo $row1['req_task_message']; ?></span> </td>
                                            <?php
                                            $qry = "SELECT `task_name` FROM `task` WHERE task_id = $taskid";
                                            $res = mysqli_query($conn, $qry);
                                            while ($opt = mysqli_fetch_array($res)) {
                                            ?>
                                                <td><span class=""><?php echo $opt['task_name']; ?></span></td>
                                                <?php
                                                $qry1 = "SELECT `jobsco_name` FROM `jobsco_user` WHERE jobsco_id = $userid";
                                                $res1 = mysqli_query($conn, $qry1);
                                                while ($opt1 = mysqli_fetch_array($res1)) {
                                                ?>
                                                    <td><span class=""><?php echo $opt1['jobsco_name']; ?></span></td>
                                                    <td>
  <a href="<?php echo 'taskdetails.php?tid='.$taskid.'&uid='.$userid.'&rtid='.$reqid; ?>"> 
    <span class="badge badge-complete">Details</span>
  </a>
</td>


                                        </tr>
                                    <?php } ?>
                                <?php } ?>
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
<?php
include 'footer.php';
?>