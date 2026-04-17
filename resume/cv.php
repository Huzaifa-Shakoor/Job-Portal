<!DOCTYPE html>
<html lang="en"> 
<head>
	<title>Jobsco Resume</title>
	
	<!-- Meta -->
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="description" content="">
	<meta name="author" content="Xiaoying Riley at 3rd Wave Media">    
	<link rel="shortcut icon" href="favicon.ico"> 
	<script src="./screenshot.js"></script>
	
	<!-- Google Fonts -->
	<link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700,900" rel="stylesheet">
	
	<!-- FontAwesome JS-->
	<script defer src="assets/fontawesome/js/all.min.js"></script>
	
	<!-- Theme CSS -->  
	<link id="theme-style" rel="stylesheet" href="assets/css/devresume.css">
	<link id="theme-style" rel="stylesheet" href="http://localhost/VISION-1/resume/assets/css/devresume.css">
<script defer src="http://localhost/VISION-1/resume/assets/fontawesome/js/all.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.2/html2pdf.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>



<style>
	.head {
    font-size: 50px; /* Default size for larger screens */
}
.head1{
	font-size: 35px; /* Default size for larger screens */

}

/* Adjust font size for smaller screens */
@media (max-width: 768px) {
    .head {
        font-size: 30px; /* Smaller size for tablets */
    }
	.head1{
	font-size: 20px; /* Default size for larger screens */

}
}

@media (max-width: 576px) {
    .head {
        font-size: 24px; /* Even smaller size for mobile devices */
    }
	.head1{
	font-size: 18px; /* Default size for larger screens */

}
}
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

<body>
<?php include 'connection.php';
$idd=$_GET['getid'];

$query="SELECT * from cv_builder inner join jobsco_user on cv_builder.user_id=jobsco_user.jobsco_id WHERE jobsco_user.jobsco_id=$idd ORDER BY cv_builder.cv_id DESC ";
$result=mysqli_query($conn,$query);
$row=mysqli_fetch_array($result);
$imgg=$row['img'];

  ?>
     <div class="container">
<div class="text-center my-3">
      <button id="generatePDF" class="boxed-btn mx-1">Download CV as PDF</button>
      <button id="downloadImage" class="boxed-btn mx-1">Download as Image</button>
	  <a href="../userpanel/cvupgrade.php?getid=<?php echo $idd ?>"><button class="boxed-btn mx-1">Upgrade Your CV</button></a>
   </div>
   </div>
	<div class="main-wrapper">
		<div class="container px-3 px-lg-5" >
			<article class="resume-wrapper mx-auto theme-bg-light p-5 mb-5 my-5 shadow-lg" id="content" size="A4">
				
				<div class="resume-header">
					<div class="row align-items-center">
						<div class="resume-title col-12 col-md-6 col-lg-8 col-xl-9">
							<h2 class="resume-name mb-0 text-uppercase head"><?php echo $row['name'];?></h2>
							<h3 class="resume-tagline mb-3 mb-md-0 head1" ><?php echo $row['feild']; ?></h3>
						</div><!--//resume-title-->
						<div class="resume-contact col-12 col-md-6 col-lg-4 col-xl-3">
							<ul class="list-unstyled mb-0">
								<li class="mb-2"><i class="fas fa-phone-square fa-fw fa-lg me-2 "></i><a class="resume-link" href="tel:#"><?php echo $row['phone']; ?></a></li>
								<li class="mb-2"><i class="fas fa-envelope-square fa-fw fa-lg me-2"></i><a class="resume-link" href="mailto:#"><?php echo $row['email']; ?></a></li>
								<li class="mb-2"><i class="fas fa-globe fa-fw fa-lg me-2"></i><a class="resume-link" href="#"><?php echo $row['web_link']; ?></a></li>
								<li class="mb-0"><i class="fas fa-map-marker-alt fa-fw fa-lg me-2"></i><?php echo $row['address']; ?></li>
							</ul>
						</div><!--//resume-contact-->
					</div><!--//row-->
					
				</div><!--//resume-header-->
				<hr>
				<div class="resume-intro py-3">
					<div class="row align-items-center 1">
						<div class="col-12 col-md-3 col-xl-2 text-center">
						    <img  class="resume-profile-image mb-3 mb-md-0 me-md-5  ms-md-0 rounded mx-auto" src="../userpanel/images/<?php echo $row['img']; ?>" alt="image" height="120px"  width="120px" >
						</div>
						<div class="col-12 col-md-9 col-xl-10 text-start">
						<h3 class="text-uppercase resume-section-heading mb-4">Summary</h3><p class="mb-0"><?php echo $row['objective']; ?> </p>
						</div><!--//col-->
					</div>
				</div><!--//resume-intro-->
				<hr>
				<div class="resume-body">
					<div class="row">
						<div class="resume-main col-12 col-lg-8 col-xl-9   pe-0   pe-lg-5">
							<section class="work-section py-3 my-3">
								<h3 class="text-uppercase resume-section-heading mb-4">Work Experiences</h3>
								<div class="item mb-3 ">

								<p><?php echo $row['experience']; ?></p>
								
								</div><!--//item-->
							
								
							</section><!--//work-section-->

							<section class="skills-section py-3 ">
								<h3 class="text-uppercase resume-section-heading mb-4 my-3">Skills</h3>
								<div class="item">
								<p><?php echo $row['skill']; ?></p>
								
								</div><!--//item-->
									</section><!--//skills-section-->
							
						</div><!--//resume-main-->
						<aside class="resume-aside col-12 col-lg-4 col-xl-3 px-lg-4 pb-lg-4">
					
									<section class="education-section py-3">
										<h3 class="text-uppercase resume-section-heading mb-4">Education</h3>
										<?php echo $row['education']; ?>
									</section><!--//education-section-->
<!-- 								
									<section class="skills-section py-3">
										<h3 class="text-uppercase resume-section-heading mb-4">Languages</h3>
										<ul class="list-unstyled resume-lang-list">
											<li class="mb-2">English <span class="text-muted">(Native)</span></li>
											<li>Spanish <span class="text-muted">(Professional)</span></li>
										</ul>
									</section>
									<section class="skills-section py-3">
										<h3 class="text-uppercase resume-section-heading mb-4">Interests</h3>
										<ul class="list-unstyled resume-interests-list mb-0">
											<li class="mb-2">Climbing</li>
											<li class="mb-2">Snowboarding</li>
											<li class="mb-2">Photography</li>
											<li>Travelling</li>
										</ul>
									</section> -->
									
								</aside><!--//resume-aside-->
							</div><!--//row-->
						</div><!--//resume-body-->
						<hr>
						<div class="resume-footer text-center">
						
			</div>
							<!-- <ul class="resume-social-list list-inline mx-auto mb-0 d-inline-block text-muted">
								<li class="list-inline-item mb-lg-0 me-3"><a class="resume-link" href="#"><i class="fab fa-github-square fa-2x me-2" data-fa-transform="down-4"></i><span class="d-none d-lg-inline-block text-muted">github.com/username</span></a></li>
								<li class="list-inline-item mb-lg-0 me-3"><a class="resume-link" href="#"><i class="fab fa-linkedin fa-2x me-2" data-fa-transform="down-4"></i><span class="d-none d-lg-inline-block text-muted">linkedin.com/in/username</span></a></li>
								<li class="list-inline-item mb-lg-0 me-lg-3"><a class="resume-link" href="#"><i class="fab fa-twitter-square fa-2x me-2" data-fa-transform="down-4"></i><span class="d-none d-lg-inline-block text-muted">@twittername</span></a></li>
							</ul> -->
						</div>
					
					</article>
					<div class="text-center mt-4">
					<div class="btn">
	
		  <script>
        document.getElementById('generatePDF').addEventListener('click', function() {
            var element = document.getElementById('content');

            var pdfOptions = {
                margin: [0, 0, 0, 0],
                filename: 'document.pdf',
                image: { type: 'jpeg', quality: 0.98 },
                html2canvas: { scale: 2 },
                jsPDF: { unit: 'pt', format: 'a4', orientation: 'landscape' }
            };

            html2pdf().from(element).set(pdfOptions).save();
        });

        document.getElementById('downloadImage').addEventListener('click', function() {
            var element = document.getElementById('content');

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
		
        </div>
				</div><!--//container-->
				
			
				
			</div><!--//main-wrapper-->

</body>
</html> 

