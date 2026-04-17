<?php
// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Include the Dompdf library
require '../../vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

// Check if 'getid' parameter is set
if (isset($_GET['getid'])) {
    $getid = $_GET['getid'];
    $url = 'http://localhost/VISION-1/resume/cv3/index.php?getid='.$getid;
    $html = @file_get_contents($url); 
    
    // Make necessary replacements for paths
    $html = str_replace('href="assets/css', 'href="http://localhost/VISION-1/resume/cv3/styles/style.css/', $html);
    $html = str_replace('src="../../userpanel/images/', 'src="http://localhost/VISION-1/userpanel/images/', $html);
    
    // Load the HTML into a DOMDocument to manipulate it
    $dom = new DOMDocument();
    @$dom->loadHTML($html);

    // Extract the container element (assuming the container class is 'container')
    $containerContent = '';
    $containerElements = $dom->getElementsByTagName('div');

    foreach ($containerElements as $div) {
        if ($div->getAttribute('class') === 'cv 1234') {
            $containerContent = $dom->saveHTML($div);
            break; // Stop after finding the first container
        }
    }

    // Check if container content is found
    if (empty($containerContent)) {
        echo "Error: Container not found!";
        exit();
    }

    // Optional: Add styles directly to the container content
    // $containerContent = str_replace('<h3 class="resume-tagline mb-3 mb-md-0 head1" >', '<h3 class="resume-tagline mb-3 mb-md-0 head1" style="font-size: 40px; color:#0400FF;">', $containerContent);
    // $containerContent = str_replace('	<div class="col-12 col-md-3 col-xl-2 text-center">', '	<div class="col-12 col-md-3 col-xl-2 text-center" style="display:none;">', $containerContent);
    // $containerContent = str_replace('<body>', '<body style="text-align: left;">', $containerContent);
    // $containerContent = str_replace('<h3 class="text-uppercase resume-section-heading mb-4">', '<h3 class="text-uppercase mb-4" style="text-align: left; color:#54B689;">', $containerContent);
    // $containerContent = str_replace('<h3 class="text-uppercase resume-section-heading mb-4 my-3">', '<h3 class="text-uppercase mb-4 my-3" style="text-align: left; color:#54B689;">', $containerContent);
    // $containerContent = str_replace('<h2 class="resume-name mb-0 text-uppercase head">', '<h2 class="resume-name mb-0 text-uppercase head" style="font-size: 50px; color:#54B689;">', $containerContent);
    // $containerContent = str_replace('<a class="resume-link"', '<a class="resume-link" style="Color:black; text-decoration:none;"', $containerContent);
    // $containerContent = str_replace('<div class="btn">', '<div class="btn" style="display:none;">', $containerContent);
    // $containerContent = str_replace('<div class="resume-footer text-center">', '<div class="resume-footer text-center" style="display:none;">', $containerContent);
    // $containerContent = str_replace('<article class="resume-wrapper mx-auto theme-bg-light p-5 mb-5 my-5 shadow-lg">', '<article class="resume-wrapper mx-auto theme-bg-light p-5 mb-5 my-5 shadow-lg" style="margin:0px;padding:0px;text-align: left;">', $containerContent);
    // $containerContent = str_replace('<div class="row align-items-center 1">', '<div class="d-flex align-items-center 1">', $containerContent);
    // $containerContent = str_replace('<div class="row align-items-center 1">', '<div class="d-flex align-items-center 1">', $containerContent);

    // Initialize Dompdf with options
    $options = new Options();
    $options->set('isRemoteEnabled', true); // Enable loading of remote content
    $options->set('isHtml5ParserEnabled', true);
    
    $dompdf = new Dompdf($options);
    
    // Load only the container content into Dompdf
    $dompdf->loadHtml($containerContent);
    
    // Set paper size and orientation
    $dompdf->setPaper('A4', 'portrait');
    
    // Render the HTML as PDF
    $dompdf->render();
    
    // Output the generated PDF (1 = download, 0 = preview)
    $dompdf->stream("resume_$getid.pdf", array("Attachment" => 1));
} else {
    echo "Error: 'getid' parameter is missing!";
    exit();
}
?>
