<?php
include 'header2.php';
?>
<?php
$taskid = $_GET['getid'];
?>

 <!-- <br><br><br><br> -->
 <div class="job_listing_area section-bg2 plus_padding">
    <div class="container">
        <div class="row py-4">

            <div class="col-lg-12">
                
                <div class="job_lists m-0">
                    <div class="row">
                        <?php
                        $query = "SELECT task.task_id, task.task_name, task.task_des,task.task_duration ,task.task_cat, task.min_budget, task.max_budget, task.task_pst_date, task.company_id 
                    FROM task Where task.task_id = $taskid ";
                        $result = mysqli_query($conn, $query);
                        $result = mysqli_query($conn, $query);
                        if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_array($result)) {
                                $comp = $row['company_id'];
                                $catid = $row['task_cat'];
                        ?>
                                <div class="col-lg-12 col-md-12">
                                    <div class="single_jobs white-bg d-flex justify-content-between">
                                        <div class="jobs_left d-flex align-items-center">

                                            <div class="jobs_conetent " style="margin-right: 5px;">
                                                <h4><?php echo $row['task_name']; ?></h4>
                                                <div class="location d-flex">
                                                    <?php
                                                        $qry = "SELECT task_cat_name FROM task_cat WHERE task_cat_id = $catid";
                                                        $result3 = mysqli_query($conn, $qry);
                                                        while ($rowww = mysqli_fetch_array($result3)) {
                                                        ?>
                                                       <p>Task Category: <span style="margin-top:3px; color:black;font-size:17px;"><?php echo $rowww['task_cat_name'];?></span></p>
                                                        <?php  } ?>
                                                    </div>
                                                <p>Description: <span style=" color: black;"><?php echo $row['task_des']; ?></span></p>
                                                
                                                <div class="links_locat d-flex align-items-center">

                                                    <div class="location d-flex">
                                                        <p class=""> <i class="fas fa-map-marker-alt"></i>
                                                        </p><span style="margin-top:3px;">PAKISTAN</span>
                                                    </div>
                                                    <div class="location">
                                                        <!-- <p>Task Category: <span style="font-weight: bold; color: black;"><?php echo $opt['task_cat_name']; ?></span></p> -->
                                                    </div>
                                                    <div class="location d-flex">
                                                        <?php
                                                        $qry = "SELECT comp_name FROM company_info WHERE comp_id = $comp";
                                                        $result2 = mysqli_query($conn, $qry);
                                                        while ($roww = mysqli_fetch_array($result2)) {
                                                        ?>
                                                            <p>Post By: <span style="font-weight:3px; color: black;"><?php echo $roww['comp_name']; ?></span></p>
                                                        <?php } ?>
                                                    </div>
                                                    <div class="location d-flex">
                                                        <p class="">SALARY :
                                                        </p><span style="margin-top:3px;"><?php echo $row['min_budget']; ?>-<?php echo $row['max_budget']; ?></span>
                                                    </div>
                                                    <div class="location d-flex">
                                                        <p class="">Time Duration :
                                                        </p><span style="margin-top:3px;"><?php echo $row['task_duration'];?></span>
                                                    </div>
                                                
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="jobs_right">
                                    
                                        </div>
                                    </div>
                                </div>
                        <?php
                            }
                        } else {
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

 <br>

 
 <?php
include 'footer.php';
  ?>

