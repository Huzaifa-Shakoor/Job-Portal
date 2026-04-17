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
                        <h4 class="box-title">  Approved Job Purposals</h4>
                    </div>
                    <div class="card-body--">
                        <div class="table-stats order-table ov-h">
                            <table class="table ">
                                <thead>
                                    <tr>
                                        <th class="serial">id</th>
                                        <th>Job Name</th>
                                        <th>Name</th>
                                        <th>Link</th>
                                        <th>Cv</th>
                                        <th>Cover Letter</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <!-- INSERT INTO `apply_job`(`apply_job_id`, `username`, `email`, `link`, `CV`, `coverletter`, `user_id_fk`, `job_fk`, `status`) VALUES ('[value-1]','[value-2]','[value-3]','[value-4]','[value-5]','[value-6]','[value-7]','[value-8]','[value-9]') -->
                                    <?php
                                    $query1 = "SELECT apply_job.apply_job_id,apply_job.coverletter, apply_job.username, apply_job.link, apply_job.email, apply_job.CV, apply_job.user_id_fk,apply_job.job_fk , apply_job.status,job_post.job_id ,job_post.job_name, job_post.comp_id, job_post.job_name 
           FROM apply_job 
           INNER JOIN job_post ON job_post.job_id = apply_job.job_fk where job_post.comp_id = $comp_id AND
           apply_job.status = 1" ;
                                    $result1 = mysqli_query($conn, $query1);
                                    while ($row1 = mysqli_fetch_array($result1)) {
                                        $jobid = $row1['job_id'];
                                        $userid = $row1['user_id_fk'];
                                        $appid = $row1['apply_job_id'];
                                    ?>

                                        <tr>
                                            <td class="serial"><?php echo $row1['apply_job_id']; ?></td>

                                            <td> <?php echo $row1['job_name']; ?> </td>
                                            <?php
                                                $qry1 = "SELECT `jobsco_name` FROM `jobsco_user` WHERE jobsco_id = $userid";
                                                $res1 = mysqli_query($conn, $qry1);
                                                while ($opt1 = mysqli_fetch_array($res1)) {
                                                ?>
                                                    <td><span class=""><?php echo $opt1['jobsco_name']; ?></span></td>
                                                    <?php } ?>
                                            <td style="white-space: pre-wrap; word-wrap: break-word; overflow-wrap: break-word; max-width: 200px; overflow: hidden; text-overflow: ellipsis;"> <span class="name"><?php echo $row1['link']; ?></span> </td>
                                            <td style="white-space: pre-wrap; word-wrap: break-word; overflow-wrap: break-word; max-width: 250px; overflow: hidden; text-overflow: ellipsis;"> <span class="product"><a href="../userpanel/images/<?php echo $row1['CV']; ?>">View Cv</a></span> </td>
                                            <td style="white-space: pre-wrap; word-wrap: break-word; overflow-wrap: break-word; max-width: 250px; overflow: hidden; text-overflow: ellipsis;"> <span class="product"><?php echo $row1['coverletter']; ?></span> </td>
                                           
                                                    <td>
  <a href="<?php echo 'jobdetails1.php?jid='.$jobid.'&uid='.$userid.'&appid='.$appid; ?>"> 
    <span class="badge badge-complete">Details</span>
  </a>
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