<footer>
  <div class="footer-area footer-padding gray-bg">
    <div class="footer-wrapper ">
      <div class="container">
        <div class="row d-flex ">
          <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 col-xs-12">
            <div class="single-footer-caption mb-50">
              <div class="single-footer-caption mb-30">

                <div class="footer-logo mb-25">
                  <a href="index-2.html"><img src="assets/img/logo/logo2_footer.png" alt=""></a>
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
    
          <div class="col-xl-2 col-lg-2 col-md-4 col-sm-6 col-xs-12">
            <div class="single-footer-caption mb-50">
              <div class="footer-tittle">
                <h4>Jobs By City</h4>
                <ul>
                  <?php
                  $query = "SELECT * FROM `job_city`";
                  $result = mysqli_query($conn, $query);
                  while ($row = mysqli_fetch_array($result)) { ?>
                    <li style="margin:3px; " ><a href="cityjobs.php?getid=<?php echo $row['city_id']; ?>">Jobs in <?php echo $row['city_name']; ?></a></li>
                  <?php
                  }
                  ?>
                </ul>
              </div>
            </div>
          </div>
          <div class="col-xl-2 col-lg-2 col-md-4 col-sm-6 col-xs-12">
          <div class="single-footer-caption mb-50">
              <div class="footer-tittle">
                <h4>Jobs By Industries</h4>
                <ul>
                <?php $query="SELECT * FROM `category`";
               $result=mysqli_query($conn,$query);
               while ($row=mysqli_fetch_array($result)) { ?>
<li style="margin:3px;"><a href="allcategory.php?getid=<?php echo $row['cat_id'];?>"><?php echo $row['cat_name'];?></a></li>
<?php
}
?>
                </ul>
              </div>
            </div>
          </div>
          <div class="col-xl-2 col-lg-2 col-md-4 col-sm-6 col-xs-12">
          <div class="single-footer-caption mb-50">
              <div class="footer-tittle">
                <h4>Companies</h4>
                <ul>
                <?php $query="SELECT * FROM `company_info`";
               $result=mysqli_query($conn,$query);
               while ($row=mysqli_fetch_array($result)) { ?>
<li style="margin:3px;"><a href="companyjobs.php?getid=<?php echo $row['comp_id'];?>"><?php echo $row['comp_name'];?></a></li>
<?php
}
?>
                </ul>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 col-xs-12">
          <div class="single-footer-caption mb-50">
              <div class="footer-tittle">
                <h4>Jobs By Goverment Sectors</h4>
                <ul >
                  <?php $query = "SELECT * FROM `gov_job`";
                  $result = mysqli_query($conn, $query);
                  while ($row = mysqli_fetch_array($result)) {
                  ?>
                    <li style="margin:3px;"><a href="borwsegov_job.php?getid=<?php echo $row['gov_id']; ?>"><?php echo $row['gov_name']; ?></a></li>
                  <?php
                  }
                  ?>
                </ul>
              </div>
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
              <div class="col-xl-12">
                <div class="footer-copy-right text-center">
                  <p>Copyright &copy;<script>
                      document.write(new Date().getFullYear());
                    </script> All rights reserved | 2024</p>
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
<!-- aos  -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  AOS.init();
</script>

<!-- aos  -->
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
<script defer src="../../../static.cloudflareinsights.com/beacon.min.js" data-cf-beacon='{"rayId":"6569fb5ab9b5ca88","token":"cd0b4b3a733644fc843ef0b185f98241","version":"2021.5.2","si":10}'></script>
</body>

<!-- Mirrored from preview.colorlib.com/theme/jobsco/ by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 28 May 2021 19:49:17 GMT -->
 <!-- Include the Quill library -->
 <script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
    <script>
        // Initialize Quill editor
        var quill = new Quill('#editor-container', {
            modules: {
                toolbar: '#toolbar-container'
            },
            theme: 'snow'
        });
    </script>
</html>