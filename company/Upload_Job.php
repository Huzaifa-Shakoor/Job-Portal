<?php 
include 'header.php';
 ?>
 <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">

 <style>
        .editor-container {
            height: 300px;
            margin-bottom: 20px;
        }
    </style>
 <br>
<a href="allpostsjob.php"><button class="btn btn-primary float-right mr-5">All Jobs &nbsp;<i class="fa fa-list"></i></button></a>
 <div class="content pb-0">
   
            <div class="animated fadeIn">
               <div class="row">
                  <div class="col-lg-12">
                     <div class="card">
                        <div class="card-header"><strong>Upload Jobs</strong><small> New</small></div>
                        <div class="card-body card-block">
                           <form action= "uploadjobaction.php" method="POST" enctype="multipart/form-data" id="upload">
                           <div class="form-group">
                              <label for="company" class=" form-control-label">Designantion</label>
                              <input type="text" required name="jobname" placeholder="Enter your Job Designantion" class="form-control">
                           </div>
                           <div class="form-group">
                <label for="inputName">Product Category</label>
             
            <select id="brandid" required class="custom-select my-1 mr-sm-2" name="cat">
               <?php  
               $query="SELECT * FROM `category`";
               $result=mysqli_query($conn,$query);
               while ($row=mysqli_fetch_array($result)) { ?>
                  <option  value="<?php echo $row[0];?>"><?php echo $row[1];?></option>
              <?php  }?> 
              
?>
           </select>
        </div>
                           <div class="form-group">
                              <label for="vat" class=" form-control-label">Description</label>
                               <!-- <textarea required placeholder="Who are we looking for?Our organization is characterized by young and smart talent with lots of energy and initiative. We are extremely performance oriented and believe in letting the best people and ideas grow ..." class="form-control" cols="1" rows="8" name="jdes"></textarea> -->
                               <div id="toolbar-des">
                                        <span class="ql-formats">
                                            <button class="ql-bold"></button>
                                            <button class="ql-italic"></button>
                                            <button class="ql-underline"></button>
                                            <button class="ql-strike"></button>
                                        </span>
                                        <span class="ql-formats">
                                            <button class="ql-list" value="ordered"></button>
                                            <button class="ql-list" value="bullet"></button>
                                        </span>
                                        <span class="ql-formats">
                                            <button class="ql-align" value=""></button>
                                            <button class="ql-align" value="center"></button>
                                            <button class="ql-align" value="right"></button>
                                            <button class="ql-align" value="justify"></button>
                                        </span>
                                   
                                    </div>
                                    <div id="editor-des" class="editor-container"></div>
                           
                              </div>
                           <div class="form-group">
                              <label for="street" class=" form-control-label">Experience</label> 
                               <input  type="text" required name="expo" placeholder="Experience" class="form-control">
                              </div>
                           <div class="form-group">
                              <label for="street" class=" form-control-label">Gender</label> 
                               <input  type="text" required name="gen" placeholder="Male / Female" class="form-control">
                              </div>
                              <!-- quill stat  -->
                              <div class="form-group">
                              <div class="single-input-fields">
                                    <label>Responsibilities</label>
                                    <div id="toolbar-experience">
                                        <span class="ql-formats">
                                            <button class="ql-bold"></button>
                                            <button class="ql-italic"></button>
                                            <button class="ql-underline"></button>
                                            <button class="ql-strike"></button>
                                        </span>
                                        <span class="ql-formats">
                                            <button class="ql-list" value="ordered"></button>
                                            <button class="ql-list" value="bullet"></button>
                                        </span>
                                        <span class="ql-formats">
                                            <button class="ql-align" value=""></button>
                                            <button class="ql-align" value="center"></button>
                                            <button class="ql-align" value="right"></button>
                                            <button class="ql-align" value="justify"></button>
                                        </span>
                                   
                                    </div>
                                    <div id="editor-respo" class="editor-container"></div>
                                </div>
                                 </div>
                                 <!-- quill stat  -->
                           <div class="form-group">
                              <label for="country" class=" form-control-label">Qulification</label><input  type="text" required name="jqualification" placeholder="Matric , Intermediate , bechlors & other " class="form-control">
                           </div>
                            <div class="form-group">
                              <label for="country" class=" form-control-label">Benifits</label>
                               <textarea name="jbenifit" required placeholder="The applicants should have experience in the following areas.
Have sound knowledge of commercial activities.
Leadership, analytical, and problem-solving abilities.
Should have vast knowledge in IAS/ IFRS, Company Act, Income Tax, VAT." class="form-control" cols="1" rows="6"></textarea>

                           </div>
                            
                           
                           
                           <div class="form-group">
                              <label for="country" class=" form-control-label">No Of Vacancies</label><input type="text" required name="jvac"  placeholder="Total No of Vacancies" class="form-control">
                           </div>
                           <div class="form-group">
                              <label for="country" class=" form-control-label">Minimum Salary</label><input type="text" required name="jminsalary"  placeholder="Minimium Salary" class="form-control">
                           </div>
                           <div class="form-group">
                              <label for="country" class=" form-control-label">Maximum Salary</label><input type="text" required name="jmaxsalary" placeholder="Maximum Salary" class="form-control">
                           </div>
                             <div class="form-group">
                              <label for="country" class=" form-control-label">Logo</label><input type="file" required   class="form-control" name="jimg">
                           </div>
                           <div class="form-group">
                              <label for="country" class=" form-control-label">Published Date</label><input type="Date" required name="jpdate"   class="form-control">
                           </div>
                           <div class="form-group">
                              <label for="country" class=" form-control-label">Last Date</label><input type="Date" name="jldate" required  class="form-control">
                           </div>
                           <div class="form-group">
                              <label for="city" class=" form-control-label">City</label>
                              <select id="brandid" required class="custom-select my-1 mr-sm-2" name="jcity">
               <?php  
               $query="SELECT * FROM `job_city`";
               $result=mysqli_query($conn,$query);
               while ($row=mysqli_fetch_array($result)) { ?>
                  <option  value="<?php echo $row['city_id'];?>"><?php echo $row['city_name'];?></option>
              <?php  }?> 
              
?>
           </select>
                           </div>
                                   <div class="form-group">
                <label for="inputName">Job Nature</label>
             
            <input type="text" required placeholder="Part Time / Full Time" name="jnat" class="form-control">
        </div>
                              <div class="form-group">
                <label for="inputName">Website Link</label>
             
            <input type="text" required  placeholder="www.Jobsco.com" name="jweb" class="form-control">
        </div>
                              <div class="form-group">
                <label for="inputName">Job Telephone</label>
             
            <input type="number" required placeholder="02136654482" name="jtele" class="form-control">
        </div>
                           <button id="payment-button" type="submit" name="submit" class="btn btn-lg btn-info btn-block">
                           <span id="payment-button-amount">Post Job</span>
                           </button>
                        </div>
                     </div>
                  </form>
                  <script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
    <script>
       var quillrespo = new Quill('#editor-respo', {
            modules: {
                toolbar: '#toolbar-experience'
            },
            theme: 'snow',
            placeholder: ' Years to Years     :     . Listing Your Company names'
        });
       var quilldes = new Quill('#editor-des', {
            modules: {
                toolbar: '#toolbar-des'
            },
            theme: 'snow',
            placeholder: ' Years to Years     :     . Listing Your Company names'
        });
        document.getElementById('upload').onsubmit = function() {
            var respoContent = quillrespo.root.innerHTML;
            var desContent = quilldes.root.innerHTML;

            var respoInput = document.createElement('input');
            respoInput.setAttribute('type', 'hidden');
            respoInput.setAttribute('name', 'respo');
            respoInput.setAttribute('value', respoContent);

            var desInput = document.createElement('input');
            desInput.setAttribute('type', 'hidden');
            desInput.setAttribute('name', 'des');
            desInput.setAttribute('value', desContent);

            // this.appendChild(educationInput);
            // this.appendChild(skillsInput);
            this.appendChild(respoInput);
            this.appendChild(desInput);

            return true; // Submit the form
        };
      </script>
                  </div>
               </div>
            </div>
         </div>
         <div class="clearfix"></div>
       
 <?php 
include 'footer.php';
  ?>