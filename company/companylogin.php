<?php
session_start();
if (isset($_SESSION['id'])) {
    $compid = $_SESSION['id'];
    header("Location: ./index.php?compid=" . urlencode($compid));
    exit();
}
?>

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

<!-- Your login form HTML -->


<form action="companyloginaction.php" method="POST">
<div class="login-form-area section-padding">
<div class="container">
<div class="row justify-content-center">
<div class="col-xl-6 col-lg-7 col-md-10">
<div class="login-form">

<div class="login-heading">
<span>Company Login</span>
<p>Enter Login details to get access</p>
</div>

<div class="input-box">
<div class="single-input-fields">
<label>Email Address</label>
<input type="email" required name="email" placeholder="Email address">
</div>
<div class="single-input-fields">
<label>Password</label>
<input type="password" required name="pwd" placeholder="1-8 Letter Password">
</div>
<div class="single-input-fields login-check">
<input type="checkbox" id="fruit1" name="keep-log">
<label for="fruit1">Keep me logged in</label>
<a href="#" class="f-right">Forgot Password?</a>
</div>
</div>

<div class="login-footer">
<p>Don’t have an account? <a href="companyregister.php">Sign Up</a> here</p>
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
// include "../userpanel/footer.php";
?>