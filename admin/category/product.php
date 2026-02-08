<?php include("../common/top.php");

// getting the slug from the url 
$sub_category_slug = $_GET['sub_category_slug'];

// fetching the data of that category row from the category slug 
$sub_category_sql= "SELECT * FROM category WHERE category_slug= '$sub_category_slug'";

// running the query
$sub_category_result = $con->query($sub_category_sql);

// converting the result to row
$sub_category_row = $sub_category_result->fetch_assoc();


// fetching the parent category data from the category table 
$parent_category_sql = "SELECT * from category where category_id = " . $sub_category_row['parent_id'];

// running the query
$parent_category_result = $con->query($parent_category_sql);

// converting the result to row
$parent_category_row = $parent_category_result->fetch_assoc();


// fetch the products as per the category_id
$product_sql = "SELECT * from product where category_id = " . $sub_category_row['category_id'];

// running the query
$product_result = $con->query($product_sql);

?>
<!DOCTYPE html>
<html>
<head>
	<?php include("../common/head.php"); ?>
</head>
<body>
<?php include("../common/header.php"); ?>
<h2><?=$parent_category_row['category_name'] . " / " . $sub_category_row['category_name'] ?></h2>
<hr>
<div class="container-fluid">
	<div class="row">
		<div class="col-lg-6">
			Product LIST
		</div>
		<div class="col-lg-6">
			<a href="product-new.php" style="float: right" class="btn btn-primary">New Product</a>
		</div>
	</div>
</div>
<hr>
<div class="container-fluid">
<p>
	<?php
	// 	$sql = "SELECT * FROM product where category_id = $category_id";
	// $result = $con->query($sql);
	?>

	<table class="table table-bordred table-sm">
	    <tr>
	        <td>Product ID</td>
	        <td>Product Name</td>
	        <td>Product Img</td>
	        <td width="20%" align="center">Action</td>
	    </tr>

	    <?php foreach ($product_result as $row): ?>
	        <tr>
	            <td><?= $row['product_id']; ?></td>
	            <td>
	                <a href="product-info.php?id=<?= $row['product_id']; ?>">
	                    <?= $row['product_name']; ?>
	                </a>
	            </td>
	            <td><img height="100" src="<?=$project_url ?>assets/imgs/<?=$parent_category_row['category_slug'] ?>/<?=$sub_category_row['category_slug'] ?>/<?=$row['product_slug'] ?>/<?=$row['product_img'] ?>"></td>
	            <td align="center">
	                <a class="btn btn-danger" href="product-delete.php?id=<?= $row['product_id']; ?>">Delete</a>
	                <a class="btn btn-secondary" href="product-edit.php?id=<?= $row['product_id']; ?>">Edit</a>
	            </td>
	        </tr>
	    <?php endforeach; ?>
	</table>
</p>
</div>

</body>
</html>