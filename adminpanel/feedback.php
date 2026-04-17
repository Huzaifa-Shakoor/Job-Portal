<?php
include 'header.php';
?>

<link rel="stylesheet" type="text/css" href="https://code.jquery.com/jquery-3.5.1.js">
<link rel="stylesheet" type="text/css" href="assets/css/style1.css">

<script>
    $(document).ready(function() {
        $('#example').DataTable();
    });
</script>
<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.10.23/js/jquery.dataTables.min.js"></script>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.23/css/jquery.dataTables.min.css">
</head>
<div class="col-md-12" style="padding-left: 20%;">
    <div class="card" style="margin-top:5%;">
        <div class="card-header">
            <h3 class="card-title">All Registered Companies Information</h3>
        </div>
        <!-- /.card-header -->
        <div class="card-body">
            <table id="example1" class="table table-bordered table-striped display" style="width:100%">
                <thead>
                    <tr>
                        <th scope="col">Id</th>
                        <th scope="col">Message</th>
                        <th scope="col">Name</th>
                        <th scope="col">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    require "connection.php";
                    $qry = "SELECT * FROM `feedback` where `status` = 0";
                    $res = mysqli_query($conn, $qry);
                    if (!$res) {
                        die("Query failed: " . mysqli_error($conn));
                    }

                    while ($opt = mysqli_fetch_assoc($res)) {
                        $id = $opt["feed_id"];
                        $modalId = 'myModal' . $opt["feed_id"];
                    ?>
                        <tr>
                            <td><?php echo $opt["feed_id"]; ?></td>
                            <td><?php echo $opt["feed_msg"]; ?></td>
                            <td><?php echo $opt["user_name"]; ?></td>
                            <td>
                                <a href="#<?php echo $modalId; ?>1" class="trigger-btn" data-toggle="modal">
                                    <button class="btn btn-block bg-gradient-success btn-sm mx-5" style="width: 70px;">Approve</button>
                                </a>
                                <a href="#<?php echo $modalId; ?>" class="trigger-btn" data-toggle="modal">
                                    <button class="btn btn-block bg-gradient-danger btn-sm mx-5" style="width: 70px;"><i style="font-size: 12px;" class="fa fa-trash"></i></button>
                                </a>
                            </td>
                        </tr>

                        <!-- Delete Modal HTML -->
                        <div id="<?php echo $modalId; ?>" class="modal fade">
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
                                        <a class="btn btn-danger" href="<?php echo "feeddelete.php?dltid=" . $opt["feed_id"]; ?>">Delete</a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Approve Modal HTML -->
                        <div id="<?php echo $modalId; ?>1" class="modal fade">
                            <div class="modal-dialog modal-confirm">
                                <div class="modal-content">
                                    <div class="modal-header flex-column">
                                        <div class="icon-box">
                                            <i class="material-icons">&#xE5CD;</i>
                                        </div>
                                        <h4 class="modal-title w-100">Do You Really Approve?</h4>
                                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                    </div>
                                    <div class="modal-body">
                                        <p></p>
                                    </div>
                                    <div class="modal-footer justify-content-center">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                        <a href="<?php echo 'approvefeedback.php?dltid=' . $opt['feed_id']; ?>">
                                            <button type="button" class="btn btn-success">Approve</button>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php
include 'footer.php';
?>
