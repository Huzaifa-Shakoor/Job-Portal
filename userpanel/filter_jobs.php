<?php
include 'connection.php';

header('Content-Type: application/json');

try {
    // Prepare and sanitize input parameters
    $keyword = isset($_POST['keyword']) ? mysqli_real_escape_string($conn, $_POST['keyword']) : '';
    $location = isset($_POST['location']) ? intval($_POST['location']) : 0;
    $category = isset($_POST['category']) ? intval($_POST['category']) : 0;

    // Build query
    $query = "SELECT job_post.job_id, job_post.job_name, job_post.job_logo, job_post.job_nature, job_post.job_last_date, job_post.job_city_fk, job_post.cat_id, job_city.city_name, category.cat_name
              FROM job_post
              INNER JOIN category ON category.cat_id = job_post.cat_id
              INNER JOIN job_city ON job_city.city_id = job_post.job_city_fk
              WHERE job_post.status = 1";

    if ($keyword) {
        $query .= " AND job_post.job_name LIKE '%$keyword%'";
    }
    if ($location) {
        $query .= " AND job_post.job_city_fk = $location";
    }
    if ($category) {
        $query .= " AND job_post.cat_id = $category";
    }

    // Execute query
    $result = mysqli_query($conn, $query);

    if (!$result) {
        throw new Exception('Database query failed: ' . mysqli_error($conn));
    }

    // Fetch results
    $jobs = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $jobs[] = $row;
    }

    // Return results as JSON
    echo json_encode($jobs);

} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}

mysqli_close($conn);
?>
