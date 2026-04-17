<?php
include 'connection.php';

if (isset($_POST['sub'])) {
    $compname = $_POST['comp_name'];
    $compemail = $_POST['comp_email'];
    $compphone = $_POST['comp_phone'];
    $compaddress = $_POST['comp_address'];
    $compweburl = $_POST['comp_web_url'];
    $compfburl = $_POST['comp_fb_url'];
    $comppassword = $_POST['comp_pwd'];
    $compdate = $_POST['comp_date'];
    $compdesc = $_POST['comp_desc'];
    $imagename = '';
    
    // Check if the email already exists
    $checkEmailQuery = "SELECT * FROM company_info WHERE comp_email = ?";
    if ($stmt = $conn->prepare($checkEmailQuery)) {
        $stmt->bind_param("s", $compemail);
        $stmt->execute();
        $stmt->store_result();
        
        if ($stmt->num_rows > 0) {
            // Email already exists
            echo "<script>
                    alert('Email is already in use.');
                    window.location.href='../company/companyregister.php';
                  </script>";
            $stmt->close();
            $conn->close();
            exit;
        }
        $stmt->close();
    }

    // Proceed with file upload if the email is unique
    if (isset($_FILES['comp_logo']) && $_FILES['comp_logo']['error'] === UPLOAD_ERR_OK) {
        $imagename = $_FILES['comp_logo']['name'];
        $imagetmpname = $_FILES['comp_logo']['tmp_name'];
        move_uploaded_file($imagetmpname, "images/" . $imagename);
    }

    $qry = "INSERT INTO `company_info` (`comp_name`, `comp_email`, `comp_phone`, `comp_address`, `comp_website`, `comp_facebook`, `comp_logo`, `comp_password`, `comp_reg_date`, `comp_des`) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    if ($stmt = $conn->prepare($qry)) {
        $stmt->bind_param("ssssssssss", $compname, $compemail, $compphone, $compaddress, $compweburl, $compfburl, $imagename, $comppassword, $compdate, $compdesc);
        if ($stmt->execute()) {
            echo "<script>
                    alert('Registered successfully');
                    window.location.href='../company/companylogin.php';
                  </script>";
        } else {
            echo "<script>
                    alert('Error: " . $stmt->error . "');
                    window.location.href='../company/companylogin.php';
                  </script>";
        }
        $stmt->close();
    } else {
        echo "<script>
                alert('Error preparing statement: " . $conn->error . "');
                window.location.href='../company/companylogin.php';
              </script>";
    }
    $conn->close();
}
?>
