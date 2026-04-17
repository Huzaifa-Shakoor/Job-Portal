<?php
include "header.php"
?>

<main>
  <div class="slider-area gray-bg position-relative">
    <div class="single-slider d-flex align-items-center slider-height2">
      <div class="container">
        <div class="row">
          <div class="col-xl-12">
            <div class="hero-caption hero-caption2">
              <h2>Contact</h2>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <section class="contact-section section-padding">
    <div class="container">

      <div class="row">
        <div class="col-12">
          <h2 class="contact-title">Get in Touch</h2>
        </div>
        <div class="col-lg-8">
        <form action="contactaction.php" method="POST" >
            <div class="row">
              <div class="col-12">
                <div class="form-group">
                  <input type="text" class="form-control w-100" required name="message" placeholder="Enter Message">
                </div>
              </div>
              <div class="col-sm-6">
                <div class="form-group">
                  <label>Name</label>
                  <input type="text" class="form-control" name="user_name" id="user_name" placeholder="Your Name" required>
                </div>

                <div class="form-group">
                  <label>Email</label>
                  <input type="email" class="form-control" name="user_email" id="user_email" placeholder="example@domain.com" required>
                </div>
              </div>
              <div class="col-sm-12">
                <div class="form-group mt-3">
                  <?php
                  if (isset($_SESSION['id'])) {
                      echo '<button type="submit" name="sub" class="boxed-btn">Send</button>';
                  } else {
                      echo '<a href="login.php" class="button button-contactForm boxed-btn">Send</a>';
                  }
                  ?>
                </div>
              </div>
            </div>
          </form>
        </div>
        <div class="col-lg-3 offset-lg-1">
          <div class="media contact-info">
            <span class="contact-info__icon"><i class="ti-home"></i></span>
            <div class="media-body">
              <h3>Karachi, Pakistan.</h3>
            </div>
          </div>
          <div class="media contact-info">
            <span class="contact-info__icon"><i class="ti-tablet"></i></span>
            <div class="media-body">
              <h3>+92 336188302</h3>
              <p>Mon to Fri 9am to 6pm</p>
            </div>
          </div>
          <div class="media contact-info">
            <span class="contact-info__icon"><i class="ti-email"></i></span>
            <div class="media-body">
              <h3><a href="https://preview.colorlib.com/cdn-cgi/l/email-protection" class="__cf_email__" data-cfemail="f2818782829d8086b2919d9e9d809e9b90dc919d9f">[email&#160;protected]</a></h3>
              <p>huzaifa2493@gmail.com</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

</main>
<footer>
  <div class="footer-area footer-padding gray-bg">
    <div class="footer-wrapper ">
      <div class="container">
        <div class="row d-flex justify-content-between">
          <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6">
            <div class="single-footer-caption mb-50">
              <div class="single-footer-caption mb-30">

                <div class="footer-logo mb-25">
                  <a href="index-2.html"><img src="assets/img/logo/xlogo2_footer.png.pagespeed.ic.VZIE7Gp7Er.png" alt=""></a>
                </div>
                <div class="footer-tittle">
                  <div class="footer-pera">
                    <p>The automated process starts as soon as your clothes go into the machine.The outcome is gleaming clothes.</p>
                  </div>
                </div>
                <div class="footer-social">
                  <a href="#"><i class="fab fa-instagram"></i></a>
                  <a href="https://bit.ly/sai4ull"><i class="fab fa-facebook-f"></i></a>
                  <a href="#"><i class="fab fa-twitter"></i></a>
                </div>
              </div>
            </div>
          </div>
          <div class="col-xl-2 col-lg-2 col-md-4 col-sm-5">
            <div class="single-footer-caption mb-50">
              <div class="footer-tittle">
                <h4>Useful links</h4>
                <ul>
                  <li><a href="#">Design & creatives</a></li>
                  <li><a href="#">Telecommunication</a></li>
                  <li><a href="#">Restaurant</a></li>
                  <li><a href="#">Programing</a></li>
                  <li><a href="#">Architecture</a></li>
                </ul>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6">
            <div class="single-footer-caption mb-50">
              <div class="footer-tittle">
                <h4>Subscribe Newsletter</h4>
                <p>Subscribe newsletter to get updates about new jobs.</p>
              </div>

              <div class="footer-form">
                <div id="mc_embed_signup">
                  <form target="_blank" action="https://spondonit.us12.list-manage.com/subscribe/post?u=1462626880ade1ac87bd9c93a&amp;id=92a4423d01" class="subscribe_form relative mail_part" novalidate>
                    <input type="email" name="EMAIL" id="newsletter-form-email" placeholder="  Enter your email">
                    <div class="form-icon">
                      <button type="submit" name="submit" id="newsletter-submit" class="email_icon newsletter-submit button-contactForm">
                        Subscribe
                      </button>
                    </div>
                    <div class="mt-10 info"></div>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="footer-bottom-area">
        <div class="container">
          <div class="footer-border">
            <div class="row d-flex align-items-center">
              <div class="col-xl-12 ">
                <div class="footer-copy-right text-center">
                  <p>Copyright &copy;<script data-cfasync="false" src="../../cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script>
                    <script>
                      document.write(new Date().getFullYear());
                    </script> All rights reserved | This template is made with <i class="fa fa-heart color-danger" aria-hidden="true"></i> by <a href="https://colorlib.com/" target="_blank" rel="nofollow noopener">Colorlib</a>
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</footer>

<div id="back-top">
  <a title="Go to Top" href="#"> <i class="fas fa-level-up-alt"></i></a>
</div>


<script src="assets/js/vendor/modernizr-3.5.0.min.js"></script>
<script src="assets/js/vendor/jquery-1.12.4.min.js"></script>
<script src="assets/js/popper.min.js%2bbootstrap.min.js.pagespeed.jc.kdLjwyEJfi.js"></script>
<script>
  eval(mod_pagespeed_Ayc2H68LMI);
</script>
<script>
  eval(mod_pagespeed_lztsApzs4N);
</script>

<script src="assets/js/owl.carousel.min.js%2bslick.min.js.pagespeed.jc.DF7VgzxZES.js"></script>
<script>
  eval(mod_pagespeed_raLmTv1j6S);
</script>
<script>
  eval(mod_pagespeed_kZ4w3TWVvW);
</script>
<script src="assets/js/jquery.slicknav.min.js"></script>
<script src="assets/js/range.js"></script>

<script src="assets/js/wow.min.js%2bjquery.magnific-popup.js%2bjquery.nice-select.min.js%2bcontact.js%2bjquery.form.js.pagespeed.jc.KnG6MMM_hZ.js"></script>
<script>
  eval(mod_pagespeed_Zo2o_HDw8U);
</script>
<script>
  eval(mod_pagespeed_n_1biIL$oU);
</script>
<script>
  eval(mod_pagespeed_ZBKAdqJoHj);
</script>

<script>
  eval(mod_pagespeed_f8Fzhgs0p8);
</script>
<script>
  eval(mod_pagespeed_oxHoHgvBb$);
</script>
<script src="assets/js/jquery.validate.min.js%2bmail-script.js%2bjquery.ajaxchimp.min.js%2bplugins.js%2bmain.js.pagespeed.jc.MZB-h0Vs8B.js"></script>
<script>
  eval(mod_pagespeed_jofMOOsEU4);
</script>
<script>
  eval(mod_pagespeed_kJXA3vj67Y);
</script>
<script>
  eval(mod_pagespeed_94QRBIQ3OM);
</script>

<script>
  eval(mod_pagespeed_kkRRJ13H1K);
</script>
<script>
  eval(mod_pagespeed_aWuqGlEEBW);
</script>

<script async src="https://www.googletagmanager.com/gtag/js?id=UA-23581568-13"></script>
<script>
  window.dataLayer = window.dataLayer || [];

  function gtag() {
    dataLayer.push(arguments);
  }
  gtag('js', new Date());

  gtag('config', 'UA-23581568-13');
</script>
<script defer src="../../../static.cloudflareinsights.com/beacon.min.js" data-cf-beacon='{"rayId":"6569fb837a31ca84","token":"cd0b4b3a733644fc843ef0b185f98241","version":"2021.5.2","si":10}'></script>
</body>

<!-- Mirrored from preview.colorlib.com/theme/jobsco/contact.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 28 May 2021 19:50:12 GMT -->

</html>