<?php include("../common/top.php");

$parent_category_slug = $_GET['parent_slug'];

$sql= "SELECT * from category where category_slug='$parent_category_slug';";

$parent_category_result = $con->query($sql);

$parent_category_row = $parent_category_result->fetch_assoc();

$parent_id = $parent_category_row['category_id'];

?>
		
<!DOCTYPE html>
<html>
<head>
	<?php include("../common/head.php"); ?>
</head>
<body>
<?php include("../common/header.php"); ?>
<h2>sub catgory (<?=$parent_category_row['category_name'] ?>)</h2>
<hr>
<div class="container-fluid">
	<div class="row">
		<div class="col-lg-6">
			CATEGORY LIST
		</div>
		<div class="col-lg-6">
			<a href="category-new.php" style="float: right" class="btn btn-primary">New CATEGORY</a>
		</div>
	</div>
</div>
<hr>
<div class="container-fluid">
<p>
	<?php
		$sql = "SELECT * FROM category where parent_id = $parent_id";
	    $result = $con->query($sql);
	?>

	<table class="table table-bordred table-sm">
	    <tr>
	        <td>CATEGORY ID</td>
	        <td>CATEGORY img</td>
	        <td>CATEGORY Name</td>
	        <td width="20%" align="center">Action</td>
	    </tr>

	    <?php foreach ($result as $row): ?>
	        <tr>
	            <td><?= $row['category_id']; ?></td>
	            <td>
	                <a href="category-info.php?id=<?= $row['category_id']; ?>">
	                    <?= $row['category_name']; ?>
	                </a>
	            </td>
	            <td>
<img height="100" 
	src="<?=$project_url . "assets/imgs/" . $parent_category_row['category_slug'] ."/". $row['category_slug'] ."/". $row['category_img']?>"
>
				</td>
	            <td align="center">
	                <a class="btn btn-info" href="product.php?sub_category_slug=<?= $row['category_slug']; ?>">Products</a>
	                <a class="btn btn-danger" href="category-delete.php?id=<?= $row['category_id']; ?>">Delete</a>
	                <a class="btn btn-secondary" href="category-edit.php?id=<?= $row['category_id']; ?>">Edit</a>
	            </td>
	        </tr>
	    <?php endforeach; ?>
	</table>
</p>
</div>

</body>
</html>
