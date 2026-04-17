<?php
include 'header2.php';
?>
<?php
$taskid=$_GET['taskid'];
$id = $_SESSION['id'];
if (isset($_POST['submit'])) {
  $task_buget=$_POST['budget'];
  $task_link=$_POST['link'];
  $task_message=$_POST['description'];
//   INSERT INTO `request_task`(`req_task_budget`, `link`, `req_task_message`, `task_id_fk`, `user_id_fk`, `status`) VALUES ('$task_buget','$task_link','$task_message','$taskid','$id','0')
  $qry ="INSERT INTO `request_task`(`req_task_budget`, `link`, `req_task_message`, `task_id_fk`, `user_id_fk`, `status`) VALUES ('$task_buget','$task_link','$task_message','$taskid','$id','0')";
  $result=mysqli_query($conn, $qry);
  if($result){
   echo "
   <script>
   alert('Request Sent successfully Reply Will be Soon');
   window.location.href='alltasks.php';
   </script>
   ";
  }else{
   echo "
   <script>
   alert('Request Sent Failed');
   window.location.href='taskform.php';
   </script>
   ";
  }


}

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
 <div class="container">

 <form method="POST" enctype="multipart/form-data">
  <!-- Name input -->
  <div class="form-outline mb-4" style="height: 50px;">
  <label class="form-label" for="form4Example1">Budget</label>

    <input type="Number" required  id="form4Example1" name="budget" class="form-control" placeholder="Enter Your Budget" />
  </div>
  <div class="form-outline mb-4" style="height: 50px;">
  <label class="form-label" for="form4Example1">Give a Link</label>

    <input type="text" required  id="form4Example1" name="link" class="form-control" placeholder="Your Portfolio link / Any Live Project Link" />
  </div>

  <!-- Email input -->


  <!-- Message input -->
  <div class="form-outline mb-4">
  <label class="form-label"  for="form4Example3">Message</label>

    <textarea class="form-control" required name="description" id="form4Example3" rows="4" placeholder="Enter Message"></textarea>
  </div>
  <?php
if (isset($_SESSION['name'])) {
   echo '<button type="submit" name="submit" class="btn btn-primary btn-block mb-4">Send</button>';
} else {
   echo '<a href="login.php"><button type="button" class="btn btn-primary btn-block mb-4">Send</button></a>';
}
?>
  <!-- Submit button -->
  
</form>
</div>
 <br>
<!-- <a href="allpostsjob.php"><button class="btn btn-primary float-right mr-5">All Jobs &nbsp;<i class="fa fa-list"></i></button></a> -->
 <!-- <div class="content pb-0">

            <div class="animated fadeIn">
               <div class="row">
                  <div class="col-lg-12">
                     <div class="card">
                        <div class="card-header"><strong>porposal</strong><small> New</small></div>
                        <div class="card-body card-block">
                           <form method="POST" enctype="multipart/form-data">
                           <div class="form-group">
                              <label for="company" class=" form-control-label">Buget</label>
                              <input type="text" name="tname" placeholder="Your Buget" class="form-control">
                           </div>

                           <div class="form-group">
                              <label for="vat" class=" form-control-label">Message</label>
                              <textarea placeholder="Who are we looking for?Our organization is characterized by young and smart talent with lots of energy and initiative. We are extremely performance oriented and believe in letting the best people and ideas grow ..." class="form-control" cols="1" rows="8" name="tdes"></textarea>
                           </div>





                           <button id="payment-button" type="submit" name="submit" class="btn btn-lg btn-info btn-block">
                           <span id="payment-button-amount">Post Job</span>
                           </button>
                        </div>
                     </div></form>
                  </div>
               </div>
            </div>
         </div>
         <div class="clearfix"></div> -->

 <?php
include 'footer.php';
  ?>

