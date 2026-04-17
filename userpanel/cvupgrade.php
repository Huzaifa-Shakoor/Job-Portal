<?php include "header2.php"; ?>
<style>
        .editor-container {
            height: 300px;
            margin-bottom: 20px;
        }
    </style>
    <?php
    $id = $_GET['getid'];
    $qry = "SELECT * FROM `cv_builder` WHERE `user_id` = $id";
    $res = mysqli_query($conn , $qry);
    $row = mysqli_fetch_assoc($res);
    $currentImage = $row['img'];
    ?>
    <form class="animate__animated animate__bounceInDown " action="#" method="POST" enctype="multipart/form-data" id="cvForm">
        <div class="register-form-area section-padding">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xl-12 col-lg-10 col-md-10">
                        <div class="register-form text-center">
                            <div class="register-heading">
                                <span>Upgrade Your CV</span>
                                <!-- <p>Create your CV to get your Jobs</p> -->
                            </div>
                            <div class="input-box">
                                <div class="single-input-fields">
                                    <label>Name</label>
                                    <input id="user_name" type="text" name="name" value="<?php echo $row['name'] ?>" required placeholder="Your Name (Full Name)">
                                    <div id="nameError" class="error-message"></div>
                                </div>
                                <div class="single-input-fields">
                                    <label>Image</label>
                                    <?php
// Assuming $row['img'] contains the file name of the current image
$currentImage = $row['img'];
?>

<!-- Display the current image -->
<img id="current-image" src="./images/<?php echo htmlspecialchars($currentImage); ?>" alt="Current Image" style="max-width: 200px;">

<!-- Display a message for no file chosen -->
<p id="file-status">No file chosen</p>

<!-- File input for selecting a new image -->
<input type="file" id="file-input" name="img" style="padding: 10px;" accept=".jpg, .jpeg, .png, .gif">

<!-- Optional: Add a hidden input to keep track of the current image -->
<input type="hidden" name="current_img" value="<?php echo htmlspecialchars($currentImage); ?>">

<script>
    document.getElementById('file-input').addEventListener('change', function() {
        var fileInput = document.getElementById('file-input');
        var fileStatus = document.getElementById('file-status');
        var allowedFormats = ['image/jpeg', 'image/png', 'image/gif'];

        if (fileInput.files.length > 0) {
            var file = fileInput.files[0];
            if (allowedFormats.includes(file.type)) {
                fileStatus.textContent = file.name; // Show selected file name
            } else {
                fileStatus.textContent = 'Invalid file type. Only JPG, PNG, and GIF are allowed.';
                fileInput.value = ''; // Clear the file input
            }
        } else {
            fileStatus.textContent = 'No file chosen'; // Default message
        }
    });
</script>

                                </div>
                                <div class="single-input-fields">
                                    <label>Designation (your field name)</label>
                                <input type="text"  value="<?php echo $row['feild'] ?>" name="designation" required placeholder="Graphic Designer / Software Engineer / Civil Engineer">
                                </div>
                                <div class="single-input-fields">
                                    <label>Address</label>
                                    <input type="text"  value="<?php echo $row['address'] ?>" name="address" required placeholder="Enter Your residential Address">
                                </div>
                                <div class="single-input-fields">
                                    <label>Email (Please Use Registered Email)</label>
                                    <input type="email" id="user_email" value="<?php echo $row['email'] ?>" name="email" pattern="^[a-zA-Z][a-zA-Z0-9]*@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$" title="Please enter a valid email address that starts with letters, optionally followed by numbers, and follows the format example@domain.com" required placeholder="xyz78@gmail.com">
                                    <div id="emailError" class="error-message"></div>

                                </div>
                                <div class="single-input-fields">
                                    <label>Contact</label>
                                    <input type="number" value="<?php echo $row['phone'] ?>" name="phone" required placeholder="03361883022">
                                </div>
                                <div class="single-input-fields">
                                    <label>Portfolio URL</label>
                                    <input type="text" id="portfolio" value="<?php echo $row['web_link'] ?>" name="url" required placeholder="www.xyz.com.pk">
                                    <div id="websiteError" class="error-message"></div>

                                </div>
                                
                                <div class="single-input-fields">
                                    <label>Objective</label>
                                    <input type="text" name="objective" value="<?php echo $row['objective'] ?>" required placeholder="Enter your Objective">
                                </div>
                                <div class="single-input-fields">
                                    <label>Education</label>
                                    <div id="toolbar-education">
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
                                        <span class="ql-formats">
                                            <button class="ql-link"></button>
                                            <button class="ql-image"></button>
                                            <button class="ql-video"></button>
                                        </span>
                                    </div>
                                    <div id="editor-education" class="editor-container"></div>
                                </div>
                                <div class="single-input-fields">
                                    <label>Skills</label>
                                    <div id="toolbar-skills">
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
                                        <span class="ql-formats">
                                            <button class="ql-link"></button>
                                            <button class="ql-image"></button>
                                            <button class="ql-video"></button>
                                        </span>
                                    </div>
                                    <div id="editor-skills" class="editor-container"></div>
                                </div>
                                <div class="single-input-fields">
                                    <label>Experience</label>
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
                                        <span class="ql-formats">
                                            <button class="ql-link"></button>
                                            <button class="ql-image"></button>
                                            <button class="ql-video"></button>
                                        </span>
                                    </div>
                                    <div id="editor-experience" class="editor-container"></div>
                                </div>
                            </div>
                            <div class="register-footer">
        <button name="sub" class="btn login-btn" type="submit">Upgrade</button>
                                <!-- <button name="sub" class="btn login-btn" type="submit">Create</button> -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
    </form>
    <script>
            document.getElementById('cvForm').addEventListener('submit', function(event) {
              // Name validation
              var nameInput = document.getElementById('user_name').value;
              var namePattern = /^[a-zA-Z\s]+$/; // Allows only letters and spaces
              var nameError = document.getElementById('nameError');

              if (!namePattern.test(nameInput)) {
                nameError.textContent = "Name should contain only letters and spaces. No numbers or special characters allowed.";
                event.preventDefault();
              } else {
                nameError.textContent = ""; // Clear error message
              }

              // Email validation
              var emailInput = document.getElementById('user_email').value;
              var emailPattern = /^[a-zA-Z][a-zA-Z0-9]*@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/; // Starts with a letter, no special characters at the start
              var emailError = document.getElementById('emailError');

              if (!emailPattern.test(emailInput)) {
                emailError.textContent = "Invalid email address. It should start with a letter and follow the format example@domain.com.";
                event.preventDefault(); // Prevent form submission
              } else {
                emailError.textContent = ""; // Clear error message
              }
              // Website URL validation
    var websiteInput = document.getElementById('portfolio').value;
    var websitePattern = /^(https?:\/\/)?(www\.)?[a-zA-Z0-9-]+\.[a-zA-Z]{2,6}(\.[a-zA-Z]{2,6})?(\/\S*)?$/;
    var websiteError = document.getElementById('websiteError');
    
    if (!websitePattern.test(websiteInput)) {
        websiteError.textContent = "Invalid website URL. Please enter a valid URL like www.example.com or https://example.com.";
        event.preventDefault(); // Prevent form submission
    } else {
        websiteError.textContent = ""; // Clear error message
    }

            });
          </script>
    <script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
<script>
    // Initialize Quill editors
    var quillEducation = new Quill('#editor-education', {
        modules: {
            toolbar: '#toolbar-education'
        },
        theme: 'snow',
        placeholder: 'Sep 2005 - Feb 2007      :     Academy of Art University, London'
    });

    var quillSkills = new Quill('#editor-skills', {
        modules: {
            toolbar: '#toolbar-skills'
        },
        theme: 'snow',
        placeholder: 'Knowledge Name     :    . Listing Your Skills Here'
    });

    var quillExperience = new Quill('#editor-experience', {
        modules: {
            toolbar: '#toolbar-experience'
        },
        theme: 'snow',
        placeholder: 'Years to Years     :     . Listing Your Company names'
    });

    // Set initial content
    quillEducation.root.innerHTML = <?php echo json_encode($row['education']); ?>;
    quillSkills.root.innerHTML = <?php echo json_encode($row['skill']); ?>;
    quillExperience.root.innerHTML = <?php echo json_encode($row['experience']); ?>;

    // Handle form submission
    document.getElementById('cvForm').onsubmit = function() {
        var educationContent = quillEducation.root.innerHTML;
        var skillsContent = quillSkills.root.innerHTML;
        var experienceContent = quillExperience.root.innerHTML;

        var educationInput = document.createElement('input');
        educationInput.setAttribute('type', 'hidden');
        educationInput.setAttribute('name', 'education');
        educationInput.setAttribute('value', educationContent);

        var skillsInput = document.createElement('input');
        skillsInput.setAttribute('type', 'hidden');
        skillsInput.setAttribute('name', 'skills');
        skillsInput.setAttribute('value', skillsContent);

        var experienceInput = document.createElement('input');
        experienceInput.setAttribute('type', 'hidden');
        experienceInput.setAttribute('name', 'experience');
        experienceInput.setAttribute('value', experienceContent);

        this.appendChild(educationInput);
        this.appendChild(skillsInput);
        this.appendChild(experienceInput);

        return true; // Submit the form
    };
</script>
<?php
$id = $_SESSION['id'];
 
if (isset($_POST['sub'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $designation = mysqli_real_escape_string($conn, $_POST['designation']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $url = mysqli_real_escape_string($conn, $_POST['url']);
    $objective = mysqli_real_escape_string($conn, $_POST['objective']);
    $education = mysqli_real_escape_string($conn, $_POST['education']);
    $skills = mysqli_real_escape_string($conn, $_POST['skills']);
    $experience = mysqli_real_escape_string($conn, $_POST['experience']);
    
    // Check if a new image is uploaded
    if (isset($_FILES['img']) && $_FILES['img']['error'] == UPLOAD_ERR_OK) {
        $imagename = mysqli_real_escape_string($conn, $_FILES['img']['name']);
        $imagetmpname = $_FILES['img']['tmp_name'];
        $target_dir = "./images/";
        $target_file = $target_dir . basename($imagename);
        if (move_uploaded_file($imagetmpname, $target_file)) {
            $qry = "UPDATE `cv_builder` SET 
                `img`='$imagename',
                `name`='$name',
                `feild`='$designation',
                `address`='$address',
                `email`='$email',
                `phone`='$phone',
                `web_link`='$url',
                `objective`='$objective',
                `education`='$education',
                `experience`='$experience',
                `skill`='$skills'
                WHERE `user_id` = $id";
        } else {
            echo "<script>
            alert('Error uploading file');
            window.location.href='cvupgrade.php';
            </script>";
            exit;
        }
    } else {
        // If no new image is uploaded, update the database without changing the image
        $qry = "UPDATE `cv_builder` SET 
            `name`='$name',
            `feild`='$designation',
            `address`='$address',
            `email`='$email',
            `phone`='$phone',
            `web_link`='$url',
            `objective`='$objective',
            `education`='$education',
            `experience`='$experience',
            `skill`='$skills'
            WHERE `user_id` = $id";
    }

    // Execute the query
    $result = mysqli_query($conn, $qry);
    if ($result) {
        echo "<script>
        window.location.href='./cvcard.php';
        </script>";
    } else {
        echo "<script>
        alert('Error submitting form: " . mysqli_error($conn) . "');
        window.location.href='cvupgrade.php';
        </script>";
    }
}
?>

        ?>
    <?php 
    include "footer.php"; 
    ?>


   