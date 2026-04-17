<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Archivo+Narrow&family=Julius+Sans+One&family=Open+Sans&family=Source+Sans+Pro&display=swap" rel="stylesheet">
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.2.0/css/font-awesome.min.css" rel="stylesheet">
    <link rel="stylesheet" href="./assets/css/cv2.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.2/html2pdf.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
  
    <title>Document</title>
    <style>
      #cont{
        margin-top: 70px;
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
    .text-center{
      margin-top: 20px;
      margin-bottom: 10px;
      
    } 
    </style>
</head>
<body>
<?php 
include 'connection.php';
$idd = $_GET['getid'];

$query = "SELECT * FROM cv_builder INNER JOIN jobsco_user ON cv_builder.user_id = jobsco_user.jobsco_id WHERE jobsco_user.jobsco_id = $idd ORDER BY cv_builder.cv_id DESC";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_array($result);
$imgg = $row['img'];
?>
<div class="">
<div class="text-center my-3">
      <button id="generatePDF" class="boxed-btn mx-1">Download CV as PDF</button>
      <a href="../userpanel/cvupgrade.php?getid=<?php echo $idd ?>"><button class="boxed-btn mx-1">Upgrade Your CV</button></a>
   </div>
   </div>

<div id="content">
    <div class="container" >
        <div class="leftPanel">
            <img src="../userpanel/images/<?php echo $row['img']; ?>" alt="Profile Image"/>
            <div class="details">
                <div class="item bottomLineSeparator">
                    <h2>CONTACT</h2>
                    <div class="smallText">
                        <p><i class="fa fa-phone contactIcon" aria-hidden="true"></i> <?php echo $row['phone']; ?></p>
                        <p><i class="fa fa-envelope contactIcon" aria-hidden="true"></i> <a href="mailto:<?php echo $row['email']; ?>"><?php echo $row['email']; ?></a></p>
                        <p><i class="fa fa-map-marker contactIcon" aria-hidden="true"></i> <?php echo $row['address']; ?></p>
                        <p><i class="fa fa-linkedin-square contactIcon" aria-hidden="true"></i> <a href="<?php echo $row['web_link']; ?>"><?php echo $row['web_link']; ?></a></p>
                    </div>
                </div>
                <div class="item bottomLineSeparator">
                    <h2>SKILLS</h2>
                    <div class="smallText">
                        <p><?php echo $row['skill']; ?></p>
                    </div>
                </div>
            </div>
        </div>
        <div class="rightPanel" style="background-color: whitesmoke;">
            <h1><?php echo $row['name']; ?></h1>
            <div class="smallText">
                <h3><?php echo $row['feild']; ?></h3>
            </div>
            <div>
                <h2>About me</h2>
                <div class="smallText">
                    <p><?php echo $row['objective']; ?></p>
                </div>
            </div>
            <div class="workExperience">
                <h2>Work experience</h2>
                <p><?php echo $row['experience']; ?></p>
            </div>
            <div class="workExperience">
                <h2>Education</h2>
                <p><?php echo $row['education']; ?></p>
            </div>
        </div>
    </div>
</div>
</div>

<script>
    document.getElementById('generatePDF').addEventListener('click', function() {
        var element = document.getElementById('content');

        var pdfOptions = {
            margin: [10, 10, 10, 10],
            filename: 'document.pdf',
            image: { type: 'jpeg', quality: 0.98 },
            html2canvas: { scale: 2 },
            jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' }
        };

        html2pdf().from(element).set(pdfOptions).save();
    });
  
</script>
</body>
</html>
