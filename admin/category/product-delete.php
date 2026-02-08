<?php include("../common/top.php") ?>

<!DOCTYPE html>
<html>
<head>
	<?php include("../common/head.php"); ?>
</head>
<body>
<?php include("../common/header.php"); ?>
<h2>COURSES</h2>
<hr>
<div class="container-fluid">
	<div class="row">
		<div class="col-lg-6">
			COURSE DELETE
		</div>
		<div class="col-lg-6">
			<a href="course.php" style="float: right" class="btn btn-primary">Back </a>
		</div>
	</div>
</div>
<hr>
<div class="container-fluid">

<?php

$product_id=0;
if(isset($_GET['id']))
{
	$product_id=$_GET['id'];
}
else
{
	header("location: product.php");
}


$sql="select * from product where product_id=$product_id";
$result=$con->query($sql);

$row=$result->fetch_assoc();

?>


<?php

$message='';
if(isset($_POST['course_name']))
{
	extract($_POST);

	$sql="delete from product where product_id=$product_id";
	$con->query($sql);
	$message='Course deleted..';
}

?>
<span class="text-danger"><?= $message ?></span>
<form action="product-delete.php?id=<?= $product_id ?>" method="post">

	Course Name <input type="text" name="product_name" class="form-control" value="<?= $row['product_name'] ?>" readonly>
	<br>
	<input type="submit" value="Delete Confirm" class="btn btn-success">
</form>


</div>

</body>
</html>

