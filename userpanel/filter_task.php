<?php
include 'connection.php'; // Include your database connection

$keyword = isset($_POST['keyword']) ? mysqli_real_escape_string($conn, $_POST['keyword']) : '';
$location = isset($_POST['location']) ? mysqli_real_escape_string($conn, $_POST['location']) : '';
$category = isset($_POST['category']) ? mysqli_real_escape_string($conn, $_POST['category']) : '';

$query = "SELECT task.task_id, task.task_name, task.task_des, task.task_duration, task.task_cat, task.min_budget, task.max_budget, task.task_pst_date, task.company_id 
          FROM task
          WHERE 1";

if ($keyword != '') {
    $query .= " AND task.task_name LIKE '%$keyword%'";
}
if ($location != '') {
    $query .= " AND task.city_id = '$location'";
}
if ($category != '') {
    $query .= " AND task.task_cat = '$category'";
}

$result = mysqli_query($conn, $query);
$tasks = [];

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        // Fetch company and category details
        $comp_id = $row['company_id'];
        $cat_id = $row['task_cat'];

        $companyQuery = "SELECT comp_name FROM company_info WHERE comp_id = $comp_id";
        $companyResult = mysqli_query($conn, $companyQuery);
        $company = mysqli_fetch_assoc($companyResult);

        $categoryQuery = "SELECT task_cat_name FROM task_cat WHERE task_cat_id = $cat_id";
        $categoryResult = mysqli_query($conn, $categoryQuery);
        $category = mysqli_fetch_assoc($categoryResult);

        $row['comp_name'] = $company['comp_name'];
        $row['task_cat_name'] = $category['task_cat_name'];

        $tasks[] = $row;
    }
}

echo json_encode($tasks);
?>
