<?php
include "header2.php";
?>
<form action="signupaction.php" id="signupForm" method="POST">
<div class="register-form-area section-padding">
<div class="container">
<div class="row justify-content-center">
<div class="col-xl-6 col-lg-7 col-md-10">
<div class="register-form text-center">

<div class="register-heading">
<span>Sign Up</span>
<p>Create your account to get full access</p>
</div>

<div class="input-box">
<div class="single-input-fields">
<label>Full name</label>
<input type="text" name="name" required placeholder="Enter full name" pattern="[A-Za-z\s]+" title="Please enter letters only">
</div>
<div class="single-input-fields">
<label>Email Address</label>
<input type="email" id="email" name="email" required placeholder="Enter email address">
<div id="error-message" style="color:red;"></div>


</div>
<div class="single-input-fields">
<label>Address</label>
<input type="text" name="add" required placeholder="Enter Address">
</div>
<div class="single-input-fields">
<label>Phone Number</label>
<input type="number" name="number" required placeholder="Enter phone number">
</div>
<div class="single-input-fields">
<label>Password</label>
<input type="password" name="pwd" required placeholder="Enter Password">
</div>

</div>

<div class="register-footer">
<p> Already have an account? <a href="login.php"> Login</a> here</p>
<button class="btn login-btn" type="submit" name="sub">Sign Up</button>
</div>
</div>
</div>
</div>
</div>
</div>
</form>
</main>
<script>
document.getElementById('signupForm').addEventListener('submit', function(event) {
    var emailInput = document.getElementById('email').value;
    var emailPattern = /^[a-zA-Z][a-zA-Z0-9]*@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
    var errorMessage = document.getElementById('error-message');
    
    if (!emailPattern.test(emailInput)) {
        errorMessage.textContent = "Invalid email address. It should start with a letter and follow the format example@domain.com.";
        event.preventDefault(); // Prevent form submission
    } else {
        errorMessage.textContent = ""; // Clear error message
    }
});


</script>
<?php
include "footer.php";
?>