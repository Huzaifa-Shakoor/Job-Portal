<?php 
include 'header.php';
$id = $_GET['getid'];

 ?>
 <br>
<!-- <a href="allpostsjob.php"><button class="btn btn-primary float-right mr-5">All Jobs &nbsp;<i class="fa fa-list"></i></button></a> -->
 <div class="content pb-0">
   
            <div class="animated fadeIn">
               <div class="row">
                  <div class="col-lg-12">
                     <div class="card">
                        <div class="card-header"><strong>Upload Task</strong><small> New</small></div>
                        <div class="card-body card-block">
                           <form action="uploadtask.php?getid=<?php echo $id ?>" method="POST" enctype="multipart/form-data">
                           <div class="form-group">
                              <label for="company" class=" form-control-label">Task Name</label>
                              <input type="text" name="taskname" placeholder="Enter your Task" class="form-control">
                           </div>
                           <div class="form-group">
                <label for="inputName">Task Category</label>
             
            <select id="brandid" class="custom-select my-1 mr-sm-2" name="taskcat">
               <?php  
               $query="SELECT * FROM `task_cat`";
               $result=mysqli_query($conn,$query);
               while ($row=mysqli_fetch_array($result)) { ?>
                  <option value="<?php echo $row['task_cat_id'];?>"><?php echo $row['task_cat_name'];?></option>
              <?php  }?> 
              
?>
           </select>
        </div>
                           <div class="form-group">
                              <label for="vat" class=" form-control-label">Description</label>
                              <textarea required placeholder="Who are we looking for?Our organization is characterized by young and smart talent with lots of energy and initiative. We are extremely performance oriented and believe in letting the best people and ideas grow ..." class="form-control" cols="1" rows="8" name="taskdes"></textarea>
                           </div>
                           
                           <div class="form-group">
                              <label for="country" class=" form-control-label">Minimum Buget</label><input type="text" required name="taskmins"  placeholder="Minimium Salary" class="form-control">
                           </div>
                           <div class="form-group">
                              <label for="country" class=" form-control-label">Maximum Buget</label><input type="text" required name="taskmaxs" placeholder="Maximum Salary" class="form-control">
                         <div class="form-group">
                              <label for="country" class=" form-control-label">Task Duration</label><input type="text" required name="taskdur"   class="form-control">
                           </div>
                           <div class="form-group">
                              <label for="country" class=" form-control-label">Published Date</label><input type="Date" required name="taskdate"   class="form-control">
                           </div>
                      
                                 
                           <button id="payment-button" type="submit" name="submit" class="btn btn-lg btn-info btn-block">
                           <span id="payment-button-amount">Post Task</span>
                           </button>
                        </div>
                     </div></form>
                  </div>
               </div>
            </div>
         </div>
         <div class="clearfix"></div>
       
 <?php 
include 'footer.php';
  ?>