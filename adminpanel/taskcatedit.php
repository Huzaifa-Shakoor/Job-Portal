<?php
include 'header.php';
  ?>
 <!DOCTYPE html>
 <head>
 	<style type="text/css">
 		.s:hover{
 			background-color: lightgreen;
 		}
 	</style>
 </head>

<div class="col-md-12"  style="padding-left: 20%;">
 	<div class="container-fluid">
 	<form  method="post" >
 		<h1>Edit Category</h1>
 		 <div class="form-group" style="width: 35%;">
    <label for="exampleInputPassword1" >Edit Category Name</label>
    <?php
                        require "connection.php";
                        $id=$_GET['id'];
                        $qry = "SELECT `task_cat_name` FROM `task_cat` WHERE task_cat_id = $id ";
                        $res = mysqli_query($conn, $qry);
                        if (!$res) {
                            die("Query failed: " . mysqli_error($conn));
                        }

                       $opt = mysqli_fetch_assoc($res)
                        ?>
    <input type="text" name="name"  class="form-control" id="exampleInputPassword1" value="<?php echo $opt['task_cat_name']; ?>">

  </div>



  <button type="submit" name="submit" class="btn s btn-success">Save <i style="font-size: 12px;" class="fa fa-file"></i></button>
 	</form>
</div>
 </div>
 <?php
include 'connection.php';
if (isset($_POST['submit'])) {
	$name=$_POST['name'];
  // UPDATE `category` SET `cat_name`='$name' WHERE cat_id ='$id'
$query2="UPDATE `task_cat` SET `task_cat_name`='$name' WHERE task_cat_id ='$id'";
$result2=mysqli_query($conn,$query2);

echo "
<script>
window.location.href= 'alltaskcat.php' ;
</script>";
}
?>
<?php
include 'footer.php';
  ?>
