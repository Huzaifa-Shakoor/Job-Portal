<!DOCTYPE html>
<html dir="ltr">

   <head>
      <meta charset="utf-8" />
      <title>
         Jobsco CV
      </title>

      <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0" />
      <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1,requiresActiveX=true">

      <link href="http://fonts.googleapis.com/css?family=Open+Sans:300,400,700,800" rel="stylesheet" type="text/css" />
      <link href="styles/style.css" rel="stylesheet" type="text/css" />


      <link rel="apple-touch-icon" sizes="57x57" href="icons/apple-touch-icon-57x57.png">
      <link rel="apple-touch-icon" sizes="114x114" href="icons/apple-touch-icon-114x114.png">
      <link rel="apple-touch-icon" sizes="72x72" href="icons/apple-touch-icon-72x72.png">
      <link rel="apple-touch-icon" sizes="144x144" href="icons/apple-touch-icon-144x144.png">
      <link rel="apple-touch-icon" sizes="60x60" href="icons/apple-touch-icon-60x60.png">
      <link rel="apple-touch-icon" sizes="120x120" href="icons/apple-touch-icon-120x120.png">
      <link rel="apple-touch-icon" sizes="76x76" href="icons/apple-touch-icon-76x76.png">
      <link rel="apple-touch-icon" sizes="152x152" href="icons/apple-touch-icon-152x152.png">
      <link rel="apple-touch-icon" sizes="180x180" href="icons/apple-touch-icon-180x180.png">
       <link rel="shortcut icon" href="../../userpanel/assets/img/favicon.ico" type="image/x-icon">
      <script defer src="http://localhost/VISION-1/resume/assets/fontawesome/js/all.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.2/html2pdf.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>


      <link rel="shortcut icon" href="favicon.ico" />
      <meta name="msapplication-TileColor" content="#0004FF">
      <meta name="msapplication-TileImage" content="icons/mstile-144x144.png">
      <style>
           .boxed-btn {
    background: #fff;
    color: #000dff !important;
    display: inline-block;
    padding: 18px 44px;
    font-family: "DM Sans", sans-serif;
    font-size: 14px;
    font-weight: 400;
    border: 0;
    border: 1px solid #000dff;
    letter-spacing: 3px;
    text-align: center;
    color: #000dff;
    text-transform: uppercase;
    cursor: pointer
}

.boxed-btn:hover {
    background: #000dff;
    color: #fff !important;
    border: 1px solid #000dff
}
      </style>
   </head>
<!-- <a href=""></a> -->
   <body class="cv-boxed background-2 theme-red">
   <div class="container">
      <a href=""></a>
      <?php  
      include '../connection.php';
      $idd=$_GET['getid'];
      ?>
<div class="text-center my-3">
      <button id="generatePDF" class="boxed-btn mx-1">Download CV as PDF</button>
      <button id="downloadImage" class="boxed-btn mx-1">Download as Image</button>
      <a href="../../userpanel/cvupgrade.php?getid=<?php echo $idd ?>"><button class="boxed-btn mx-1">Upgrade Your CV</button></a>   </div>
   </div>
      <div class="cv-page" id="cvpage">
         <!-- Contact wrap -->
         <?php 

$query="SELECT * from cv_builder inner join jobsco_user on cv_builder.user_id=jobsco_user.jobsco_id WHERE jobsco_user.jobsco_id=$idd ORDER BY cv_builder.cv_id DESC ";
$result=mysqli_query($conn,$query);
$row=mysqli_fetch_array($result);
$imgg=$row['img'];

  ?>
         
         <div class="cv-contact">
            <div class="wrap">
      <!-- Contact form -->
               <form action="" class="cv-contact-form">

                  <h1>Hello!</h1>

                  <p>
                     <label for="contact-name" class="side">My name is</label>
                     <input type="text" name="name" id="contact-name" placeholder="Your name" />
                  </p>

                  <p>
                     <label for="contact-email" class="side">My email is</label>
                     <input type="text" name="email" id="contact-email" placeholder="Your email" />
                  </p>

                  <p>
                     <label for="contact-content" class="side">My message</label>
                     <textarea name="content" id="contact-content" rows="1" placeholder="Your message"></textarea>
                  </p>
               </form>

               <nav class="cv-contact-nav">
                  <a href="" class="cv-contact-button active">
                     <i class="icon-envelope"></i>
                  </a>
               </nav>
            </div>

            <!-- Magic contact menu szmygurygu -->
            <div class="cv-contact-morph" data-morph-active="M1000,0h-1000l0,100C300,100,500,100,800,100h200L1000,0z" style="display: none">
               <svg width="100%" height="100%" viewBox="0 0 1000 100" preserveAspectRatio="none">
                  <path d="M1000,0h-1000l0,0C300,0,500,100,800,100h200L1000,0z" />
               </svg>
            </div>
         </div>

         <!-- Main CV wrap -->
         <div class="cv 1234">
            <div class="wrap">
               <nav class="cv-main-nav">
                  <a href="">
                     <i class="icon-cloud-download"></i>
                  </a>
                  <a href="#" class="cv-print-button">
                     <i class="icon-printer"></i>
                  </a>
               </nav>

               <div class="cv-author">
                  <div class="cv-photo side">
                     <img src="../../userpanel/images/<?php echo $row['img']; ?>" alt="" />
                  </div>

                  <h1>
                  <?php echo $row['name'];?>
                    <span class="comma">,</span>
                    </h1>
                     <small style="font-size: 30px;"><?php echo $row['feild']; ?></small>

                 
                  <article>

<p>
<ul class="d-flex" >
<li class="mb-2"><i class="fas fa-phone-square fa-fw fa-lg me-2 "></i><a class="resume-link" href="tel:#" style="color:black;"><?php echo $row['phone']; ?></a></li>
      <li class="mb-2 "><i class="fas fa-envelope-square fa-fw fa-lg me-2"></i><a style="color:black;" class="resume-link" href="mailto:#" ><?php echo $row['email']; ?></a></li>
      <li class="mb-2 "><i class="fas fa-globe fa-fw fa-lg me-2"></i><a style="color:black;" class="resume-link" href="#"><?php echo $row['web_link']; ?></a></li>
      <li class="mb-0 "><i class="fas fa-map-marker-alt fa-fw fa-lg me-2"></i><?php echo $row['address']; ?></li>
</ul>
</p>
</article>
               </div>

               <article>
               <h2>Summary</h2>
               <p class="mb-0"><?php echo $row['objective']; ?>
               </article>

               <!-- Work experience section -->
               <section>
                  <h2>Work experience</h2>
                  <p><?php echo $row['experience']; ?></p>

                
               </section>

               <!-- Education section -->
               <section>
                  <h2>Education</h2>
                  <?php echo $row['education']; ?>


               </section>

               <!-- Awards & achivements section -->
              

               <!-- Technical skills section -->
               <section>
                  <h2>Personal skills</h2>

                  <p><?php echo $row['skill']; ?></p>
                                       <!-- CSS skill -->
  

               <!-- Have a nice day slogan -->
               <div class="cv-slogan">
                  CV By
                  <strong>Jobsco.pk</strong>
               </div>
            </div>
</div>
        
      </div>

		  <script>
        document.getElementById('generatePDF').addEventListener('click', function() {
            var element = document.getElementById('cvpage');

            var pdfOptions = {
                margin: [0, 0, 0, 0],
                filename: 'document.pdf',
                image: { type: 'jpeg', quality: 0.98 },
                html2canvas: { scale: 2 },
                jsPDF: { unit: 'pt', format: 'a4', orientation: 'portrait' }
            };

            html2pdf().from(element).set(pdfOptions).save();
        });

        document.getElementById('downloadImage').addEventListener('click', function() {
            var element = document.getElementById('cvpage');

            html2canvas(element, {
                scale: 2, // Increase this value for higher resolution
                useCORS: true,
                allowTaint: true
            }).then(function(canvas) {
                var imgData = canvas.toDataURL('image/png');
                var link = document.createElement('a');
                link.href = imgData;
                link.download = 'image.png';
                link.click();
            });
        });
    </script>
      <!-- Theme settings, you can remove it in final version -->
      <div class="theme-settings">
         <a class="theme-settings-button">
            <i class="icon-settings"></i>
         </a>

         <div class="theme-settings-wrap">
            <h4>Layout</h4>

            <!-- Layout settings -->
            <div class="theme-options button-group">
               <a data-layout="boxed">Boxed</a>
               <a class="active" data-layout="full">Full</a>
            </div>

            <h4>Bidirectional</h4>

            <!-- Bidirectional settings -->
            <div class="theme-options button-group">
               <a class="active" data-bidi="ltr">LTR</a>
               <a data-bidi="rtl">RTL</a>
            </div>

            <h4>Theme</h4>

            <!-- Theme colors -->
            <div class="theme-options theme-options-list">
               <a class="theme-option" data-theme="theme-blue">
                  <span class="theme-blue"></span>
               </a>
               <a class="theme-option" data-theme="theme-violet">
                  <span class="theme-violet"></span>
               </a>
               <a class="theme-option" data-theme="theme-pink">
                  <span class="theme-pink"></span>
               </a>
               <a class="theme-option" data-theme="theme-red">
                  <span class="theme-red"></span>
               </a>
               <a class="theme-option" data-theme="theme-orange">
                  <span class="theme-orange"></span>
               </a>
               <a class="theme-option" data-theme="theme-yellow">
                  <span class="theme-yellow"></span>
               </a>
               <a class="theme-option" data-theme="theme-green">
                  <span class="theme-green"></span>
               </a>
               <a class="theme-option" data-theme="theme-teal">
                  <span class="theme-teal"></span>
               </a>
            </div>

            <h4>Background
               <small>(only in boxed layout)</small>
            </h4>

            <!-- Pattern backgrounds -->
            <div class="theme-options theme-options-list">
               <a class="theme-option" data-background="background-1">
                  <span class="background-1"></span>
               </a>
               <a class="theme-option" data-background="background-2">
                  <span class="background-2"></span>
               </a>
               <a class="theme-option" data-background="background-3">
                  <span class="background-3"></span>
               </a>
               <a class="theme-option" data-background="background-4">
                  <span class="background-4"></span>
               </a>
               <a class="theme-option" data-background="background-5">
                  <span class="background-5"></span>
               </a>
               <a class="theme-option" data-background="background-6">
                  <span class="background-6"></span>
               </a>
               <a class="theme-option" data-background="background-7">
                  <span class="background-7"></span>
               </a>
               <a class="theme-option" data-background="background-8">
                  <span class="background-8"></span>
               </a>
               <a class="theme-option" data-background="background-9">
                  <span class="background-9"></span>
               </a>
               <a class="theme-option" data-background="background-10">
                  <span class="background-10"></span>
               </a>
               <a class="theme-option" data-background="background-11">
                  <span class="background-11"></span>
               </a>
               <a class="theme-option" data-background="background-12">
                  <span class="background-12"></span>
               </a>
               <a class="theme-option" data-background="background-13">
                  <span class="background-13"></span>
               </a>
               <a class="theme-option" data-background="background-14">
                  <span class="background-14"></span>
               </a>
               <a class="theme-option" data-background="background-15">
                  <span class="background-15"></span>
               </a>
               <a class="theme-option" data-background="background-16">
                  <span class="background-16"></span>
               </a>
               <a class="theme-option" data-background="background-17">
                  <span class="background-17"></span>
               </a>
               <a class="theme-option" data-background="background-18">
                  <span class="background-18"></span>
               </a>
               <a class="theme-option" data-background="background-19">
                  <span class="background-19"></span>
               </a>
               <a class="theme-option" data-background="background-20">
                  <span class="background-20"></span>
               </a>
            </div>

            <!-- Image backgrounds -->
            <div class="theme-options theme-options-list">
               <a class="theme-option" data-background="background-31">
                  <span class="background-31"></span>
               </a>
               <a class="theme-option" data-background="background-32">
                  <span class="background-32"></span>
               </a>
               <a class="theme-option" data-background="background-33">
                  <span class="background-33"></span>
               </a>
               <a class="theme-option" data-background="background-34">
                  <span class="background-34"></span>
               </a>
               <a class="theme-option" data-background="background-35">
                  <span class="background-35"></span>
               </a>
            </div>
         </div>
      </div>

      <!-- build:js scripts/combined.js -->
      <script type="text/javascript" src="scripts/vendor/jquery-2.1.3.min.js"></script>
      <script type="text/javascript" src="scripts/vendor/chart.core.min.js"></script>
      <script type="text/javascript" src="scripts/vendor/chart.doughnut.min.js"></script>
      <script type="text/javascript" src="scripts/vendor/jquery.autosize.min.js"></script>
      <script type="text/javascript" src="scripts/vendor/jquery.cookie.js"></script>
      <script type="text/javascript" src="scripts/vendor/snap.svg.min.js"></script>
      <script type="text/javascript" src="scripts/vendor/jquery.magnific-popup.min.js"></script>
      <script type="text/javascript" src="scripts/cv.js"></script>
      <!-- endbuild -->

      <script>
         (function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
            (i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
                 m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
         })(window,document,'script','//www.google-analytics.com/analytics.js','ga');

         ga('create', 'UA-69393021-1', 'auto');
         ga('send', 'pageview');

      </script>
   </body>

</html> 
