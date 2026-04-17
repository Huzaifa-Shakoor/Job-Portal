<?php
include 'header.php';
$idd = $_GET['jid'];
$uid = $_GET['uid'];
$appid = $_GET['appid'];
?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1><i class="fa fa-globe"></i> All Details</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Details</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">

                    <div class="invoice p-3 mb-3">
                        <!-- title row -->
                        <div class="row">
                            <div class="col-12">
                                <h4>
                                    <?php
                                    $query = "SELECT * FROM `jobsco_user` where jobsco_id = $uid ";
                                    $result = mysqli_query($conn, $query);
                                    $row = mysqli_fetch_array($result);
                                    ?>
                                    <!-- <a href="dedit.php?id="><button class="btn btn-success"><i style="font-size: 12px;" class="fa fa-pencil"></i>Edit</button></a> -->
                                    <a href="#myModal1" class="trigger-btn" data-toggle="modal"><button class="btn btn-success"><i class="fa fa-check-circle"></i>&nbsp;Approve</button></a>
                                    <a href="#myModal" class="trigger-btn" data-toggle="modal"><button class="btn btn-danger"><i class="fa fa-trash-o"></i>&nbsp;Delete</button></a>
                                <a href="mailto:<?php echo $row['jobsco_email']?>"><button class="btn btn-success"><i class="fa fa-envelop"></i>&nbsp;Send Mail To Applied Cadinate</button></a>


                                </h4>
                            </div>
                            <!-- delete modal  -->
                            <div id="myModal" class="modal fade">
                                <div class="modal-dialog modal-confirm">
                                    <div class="modal-content">
                                        <div class="modal-header flex-column">
                                            <div class="icon-box">
                                                <i class="material-icons">&#xE5CD;</i>
                                            </div>
                                            <h4 class="modal-title w-100">Are you sure?</h4>
                                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                        </div>
                                        <div class="modal-body">
                                            <p>Do you really want to delete these records? This process cannot be undone.</p>
                                        </div>
                                        <div class="modal-footer justify-content-center">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                            <a href="jdelete.php?id=<?php echo  $appid ?>"> <button type="button" class="btn btn-danger">Delete</button></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- approve modal -->
                            <div id="myModal1" class="modal fade">
                                <div class="modal-dialog modal-confirm">
                                    <div class="modal-content">
                                        <div class="modal-header flex-column">
                                            <div class="icon-box">
                                                <i class="material-icons">&#xE5CD;</i>
                                            </div>
                                            <h4 class="modal-title w-100">Jobsco Admin</h4>
                                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                        </div>
                                        <div class="modal-body">
                                            <p>Job Approved Successfully</p>
                                        </div>
                                        <div class="modal-footer justify-content-center">
                                            <button type="button" class="btn btn-secondary close" data-dismiss="modal">Cancel</button>
                                            <a href="jobapprove.php?id=<?php echo  $appid ?>"><button type="button" class="btn btn-danger">Approved</button></a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- /.col -->
                        </div><br><br>
                        <!-- info row -->
                        <div class="row invoice-info">
                            <div class="col-sm-6 invoice-col">
                                (You Can Edit Delete Requests)<br><br>
                                <address>
                                    <h3>Purposal Information</h3>
                                    <strong>Name:</strong><br><?php echo $row['jobsco_name']; ?> <br>
                                    <strong>Email:</strong> <br> <?php echo $row['jobsco_email']; ?><br>

                                    <strong>Phone:</strong><br><?php echo $row['jobsco_phone']; ?> <br>
                                    <?php
                                    $qry = "SELECT * FROM `job_post` WHERE job_id = $idd";
                                    $res = mysqli_query($conn, $qry);
                                    while ($opt = mysqli_fetch_array($res)) {
                                        $catid = $opt['cat_id'];
                                        $respoid = $opt['job_respo_fk'];
                                    ?>
                                    <br><br><br>
                                        <h3>Your Job</h3>
                                        <strong> Job Name:</strong><br> <?php echo $opt['job_name']; ?> <br>
                                        <?php
                                        $qry = "SELECT `cat_name` FROM `category` WHERE cat_id = $catid";
                                        $res = mysqli_query($conn, $qry);
                                        while ($opt1 = mysqli_fetch_array($res)) {
                                        ?>
                                            <strong>Job Category</strong><br> <?php echo $opt1['cat_name']; ?><br>
                                        <?php  }  ?>
                                        <strong>Description:</strong> <br> <?php echo $opt['job_des']; ?><br>
                            </div>
                            <div class="col-sm-6 invoice-col">
                                <strong>Max to Min Salary:</strong> <br> <?php echo $opt['job_min_salary']; ?> - <?php echo $opt['job_max_salary']; ?> <br>
                                <strong>Published Date:</strong> <br> <?php echo $opt['job_publish_date']; ?> <br>
                                <strong>Gender:</strong> <br><?php echo $row['gender']; ?><br>
                                <strong>Experience:</strong> <br><?php echo $row['experience']; ?><br>
                              
                                        <strong>Responsibility:</strong><br> <br>
                           <p><?php echo $row['respo']; ?></p>
                                        <br>
                                    
                              
                            <?php
                                    }
                            ?>
                            </address>
                            </div>

                            <?php
                            include 'footer.php';
                            ?>