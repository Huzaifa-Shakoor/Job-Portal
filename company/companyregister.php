<?php
// include "../userpanel/header2.php";
?>
<style>
    .error-message {
    color: red;
    font-size: 12px;
    margin-top: 5px;
}
</style>
 <meta name="description" content="">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.ico">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  <link rel="stylesheet" href="../userpanel/assets/css/A.bootstrap.min.css%2bowl.carousel.min.css%2bslicknav.css%2banimate.min.css%2bmagnific-popup.css%2bfontawesome-all.min.css%2bthemify-icons.css%2bslick.css%2bnice-select.css%2cMcc.BAGFhNUy8l.css" />
  <link rel="stylesheet" href="../userpanel/assets/css/new.css">
  <link rel="stylesheet" href="../userpanel/assets/css/search.css">
 
  <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
  <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<form action="companyregisteraction.php" id="crform" method="POST" enctype="multipart/form-data">
<div class="register-form-area section-padding">
<div class="container">
<div class="row justify-content-center">
<div class="col-xl-6 col-lg-7 col-md-10">
<div class="register-form text-center">

<div class="register-heading">
<span>Company Registration</span>
<p>Create your account to get Post Jobs</p>
</div>

<div class="input-box">
<div class="single-input-fields">
<label>Company name</label>
<input type="text" name="comp_name" required placeholder="Company Name (Registered)">
</div>
<div class="single-input-fields">
<label>Company Email (Please Use Registerd Email)</label>
<!-- <input type="email" name="comp_email" required placeholder="xyz78@gmail.com"> -->
<input type="email" id="email" name="comp_email" required placeholder="Enter email address">
<div id="error-message" style="color:red;"></div>
</div>
<div class="single-input-fields">
<label>Company Contact</label>
<input type="number" name="comp_phone" required placeholder="03361883022">
</div>
<div class="single-input-fields">
<label>Company Address</label>
<input type="text" name="comp_address" required placeholder="House no 21 , street no 1 Karachi, Pakistan">
</div>
<div class="single-input-fields">
<div class="single-input-fields">
    <label>Website URL</label>
    <input type="text" name="comp_web_url" id="comp_web_url" required placeholder="www.xyz.com.pk">
    <div id="websiteError" class="error-message"></div>
</div>

<div class="single-input-fields">
    <label>Facebook URL</label>
    <input type="text" name="comp_fb_url" id="comp_fb_url" required placeholder="https://www.facebook.com/profile.php?id=100052725170477">
    <div id="facebookError" class="error-message"></div>
</div>

<div class="single-input-fields">
    <label>Company Logo</label>
    <input style="padding-top: 10px" type="file" name="comp_logo"></div>
<div class="single-input-fields">
<label>Password</label>
<input type="password" name="comp_pwd" required placeholder="1-8 Letter Password">
</div>
<div class="single-input-fields">
<label>Registration Date</label>
<input type="date" name="comp_date" required placeholder="Enter phone number">
</div>
<div class="single-input-fields">
<label>Company Description</label>
<textarea required name="comp_desc" rows="4" cols="30"></textarea>
</div>

</div>

<div class="register-footer mt-3">
<p> Already have an account? <a href="companylogin.php"> Login</a> here</p>
<button name="sub" class="btn login-btn"  type="submit" >Register</button>

</div>
</div>
</div>
</div>
</div>
</div>
</form>
<script>
document.getElementById('crform').addEventListener('submit', function(event) {
    // Email validation
    var emailInput = document.getElementById('email').value;
    var emailPattern = /^[a-zA-Z][a-zA-Z0-9]*@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
    var errorMessage = document.getElementById('error-message');
    
    if (!emailPattern.test(emailInput)) {
        errorMessage.textContent = "Invalid email address. It should start with a letter and follow the format example@domain.com.";
        event.preventDefault(); // Prevent form submission
    } else {
        errorMessage.textContent = ""; // Clear error message
    }

    // Website URL validation
    var websiteInput = document.getElementById('comp_web_url').value;
    var websitePattern = /^(https?:\/\/)?(www\.)?[a-zA-Z0-9-]+\.[a-zA-Z]{2,6}(\.[a-zA-Z]{2,6})?(\/\S*)?$/;
    var websiteError = document.getElementById('websiteError');
    
    if (!websitePattern.test(websiteInput)) {
        websiteError.textContent = "Invalid website URL. Please enter a valid URL like www.example.com or https://example.com.";
        event.preventDefault(); // Prevent form submission
    } else {
        websiteError.textContent = ""; // Clear error message
    }

    // Facebook URL validation
    var facebookInput = document.getElementById('comp_fb_url').value;
    var facebookPattern = /^(https?:\/\/)?(www\.)?facebook\.com\/[a-zA-Z0-9(.?)?]*$/;
    var facebookError = document.getElementById('facebookError');
    
    if (!facebookPattern.test(facebookInput)) {
        facebookError.textContent = "Invalid Facebook URL. Please enter a valid Facebook profile or page URL.";
        event.preventDefault(); // Prevent form submission
    } else {
        facebookError.textContent = ""; // Clear error message
    }
});



</script>
</main>
<?php
// include "../userpanel/footer.php";
?>