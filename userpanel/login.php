<?php
include "header2.php";
?>
<form action="loginaction.php" method="POST">
<div class="login-form-area section-padding">
<div class="container">
<div class="row justify-content-center">
<div class="col-xl-6 col-lg-7 col-md-10">
<div class="login-form">

<div class="login-heading">
<span>Login</span>
<p>Enter Login details to get access</p>
</div>

<div class="input-box">
<div class="single-input-fields">
<label>Username or Email Address</label>
<input type="email" required name="email" placeholder="Email address">
</div>
<div class="single-input-fields">
<label>Password</label>
<input type="password" required name="pwd" placeholder="Enter Password">
</div>
<div class="single-input-fields login-check">
<input type="checkbox" id="fruit1" name="keep-log">
<label for="fruit1">Keep me logged in</label>
<a href="#" class="f-right">Forgot Password?</a>
</div>
</div>
<a href="google-login.php" style="text-decoration:none;">
        <div style="display: inline-block; background-color: #4285F4; color: white; padding: 10px 20px; border-radius: 5px; cursor: pointer;">
            <img src="https://developers.google.com/identity/images/g-logo.png" alt="Google Logo" style="vertical-align: middle; width: 20px; margin-right: 8px;">
            Continue with Google
        </div>
    </a>    
<div class="login-footer">
<p>Don’t have an account? <a href="signup.php">Sign Up</a> here</p>
<button class="btn login-btn" type="submit" name="sub">Log in</button>
</div>
</div>
</div>
</div>
</div>
</div>
</form>
</main>
<?php
include "footer.php";
?>