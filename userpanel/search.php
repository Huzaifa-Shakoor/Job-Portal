<?php
// search.php code 
include 'connection.php';

header('Content-Type: application/json');

$response = array('redirect' => null);
if (isset($_GET['query'])) {
    $searchQuery = $_GET['query'];
    $searchQuery = mysqli_real_escape_string($conn, $searchQuery);

    // Query to search for jobs or any other data
    $sql = "
    SELECT 
        job_post.job_id, job_post.job_name,job_post.experience,job_post.gender, job_post.job_des, 
        job_post.job_logo, job_post.job_nature, job_post.job_last_date, 
        category.cat_name,category.cat_id, job_city.city_name
    FROM 
        job_post 
    LEFT JOIN 
        category ON category.cat_id = job_post.cat_id
    LEFT JOIN 
        job_city ON job_city.city_id = job_post.job_city_fk 
    WHERE 
        job_post.job_name LIKE '%$searchQuery%' 
        OR job_post.job_des LIKE '%$searchQuery%'
        OR job_post.gender LIKE '%$searchQuery%'
        OR job_post.experience LIKE '%$searchQuery%'
        OR job_post.job_nature LIKE '%$searchQuery%'
        OR category.cat_name LIKE '%$searchQuery%'
        OR job_city.city_name LIKE '%$searchQuery%'
";

    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        // Redirect to the browse_job page with the search query
        $response['redirect'] = 'browse.php?query=' . urlencode($searchQuery);
    } else {
        $response['redirect'] = 'browse1.php?query=' . urlencode($searchQuery);
    }
} else {
    $response['redirect'] = null;
}

echo json_encode($response);
?>
