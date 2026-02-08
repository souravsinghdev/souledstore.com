<?php 
include("../common/top.php");

// ===============================================
// FETCH PRODUCT
// ===============================================
$product_id = intval($_GET['id']);
$product_sql = "SELECT * FROM product WHERE product_id = $product_id";
$product_row = $con->query($product_sql)->fetch_assoc();

// ===============================================
// FETCH CATEGORY
// ===============================================
$sub_category_id = $product_row['category_id'];
$category_sql = "
    SELECT 
        child.category_id AS sub_category_id,
        child.category_name AS sub_category_name,
        child.category_slug AS sub_category_slug,
        parent.category_id AS parent_category_id,
        parent.category_name AS parent_category_name,
        parent.category_slug AS parent_category_slug
    FROM category AS child
    INNER JOIN category AS parent 
        ON child.parent_id = parent.category_id
    WHERE child.category_id = $sub_category_id";
$category_row = $con->query($category_sql)->fetch_assoc();

// ===============================================
// FETCH PRODUCT PHOTOS
// ===============================================
$product_photo_sql = "SELECT * FROM product_photo WHERE product_id = $product_id";
$product_photo_result = $con->query($product_photo_sql);

// ===============================================
// DELETE PHOTO
// ===============================================
if (isset($_POST['action']) && $_POST['action'] === 'delete' && isset($_POST['photo_id'])) {
    $photo_id = intval($_POST['photo_id']);
    $con->query("DELETE FROM product_photo WHERE photo_id = $photo_id");
}

// ===============================================
// UPDATE PHOTO
// ===============================================
if (isset($_POST['action']) && $_POST['action'] === 'update' && isset($_FILES['new_photo'])) {
    $photo_id  = intval($_POST['photo_id']);
    $file_name = basename($_FILES['new_photo']['name']);
    $file_tmp  = $_FILES['new_photo']['tmp_name'];

    if (!empty($file_name)) {
        $upload_dir = "../../assets/imgs/" . $category_row['parent_category_slug'] . "/" . 
                      $category_row['sub_category_slug'] . "/" . 
                      $product_row['product_slug'] . "/";

        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $target_file = $upload_dir . $file_name;

        if (move_uploaded_file($file_tmp, $target_file)) {
            $relative_path = $category_row['sub_category_slug'] . "/" . $product_row['product_slug'] . "/" . $file_name;
            $con->query("UPDATE product_photo SET photo_path='$relative_path' WHERE photo_id=$photo_id");
        } else {
            echo "<p style='color:red'>❌ Upload failed. Check folder permissions or path. Target: $target_file</p>";
        }
    }
}

// ===============================================
// UPDATE PRODUCT
// ===============================================
if (isset($_POST['action']) && $_POST['action'] === 'product_update') {
    $product_name      = $con->real_escape_string($_POST['product_name']);
    $description       = $con->real_escape_string($_POST['product_description']);
    $sub_category_slug = $con->real_escape_string($_POST['sub_category_slug']);
    $old_price         = floatval($_POST['old_price']);
    $product_new_price = floatval($_POST['new_price']);

    $sql = "UPDATE product 
            SET product_name='$product_name',
                description='$description',
                old_price=$old_price,
                product_price=$product_new_price
            WHERE product_id=$product_id";

    if ($con->query($sql)) {
        header("Location: product.php?sub_category_slug=" . $sub_category_slug );
        exit();
    } else {
        echo "<p style='color:red'>❌ Update failed: {$con->error}</p>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <?php include("../common/head.php"); ?>
</head>
<body>
<?php include("../common/header.php"); ?>

<h2>Product Update</h2>
<hr>

<div class="container-fluid">
    <div class="row">
        <div class="col-lg-6">Edit Product</div>
        <div class="col-lg-6">
            <a href="product.php" style="float:right" class="btn btn-primary">Back</a>
        </div>
    </div>
</div>

<hr>
<div class="container-fluid">
    <form action="product-edit.php?id=<?= $product_id ?>" method="post" enctype="multipart/form-data">
        <input type="hidden" name="action" value="product_update">

        <!-- Product Fields -->
        <label>Product Name</label>
        <input type="text" name="product_name" class="form-control" value="<?= htmlspecialchars($product_row['product_name']) ?>" required>
        <br>

        <input type="hidden" name="sub_category_slug" value="<?=htmlspecialchars($category_row['sub_category_slug']) ?>">

        <label>Description</label>
        <input type="text" name="product_description" class="form-control" value="<?= htmlspecialchars($product_row['description']) ?>">
        <br>

        <label>Old Price</label>
        <input type="number" step="0.01" name="old_price" class="form-control" value="<?= $product_row['old_price'] ?>">
        <br>

        <label>Product Price</label>
        <input type="number" step="0.01" name="new_price" class="form-control" value="<?= $product_row['product_price'] ?>">
        <br>

        <!-- Submit -->
        <button type="submit" class="btn btn-success">Update Product</button>
    </form>

        <!-- Main Image -->
        <label>Main Product Image</label><br>
        <img height="100" src="<?= $project_url ?>assets/imgs/<?= $category_row['parent_category_slug'] ?>/<?= $category_row['sub_category_slug'] ?>/<?= $product_row['product_slug'] ?>/<?= $product_row['product_img'] ?>">
        <br><br>

        <!-- Product Photos -->
        <div class="row mt-3 mb-3">
            <div class="col-12">
                <div class="row">
                    <?php foreach ($product_photo_result as $product_photo_row): ?>
                        <div class="col-3 text-center mb-3">
                            <img width="90%" src="<?= $project_url ?>assets/imgs/<?= $category_row['parent_category_slug'] ?>/<?= $product_photo_row['photo_path'] ?>">

                            <div class="mt-2">
                                <!-- Update Photo -->
                                <form action="" method="post" enctype="multipart/form-data" style="display:inline-block;">
                                    <input type="hidden" name="photo_id" value="<?= $product_photo_row['photo_id'] ?>">
                                    <input type="hidden" name="action" value="update">
                                    <input type="file" name="new_photo" accept="image/*" required class="form-control mb-2">
                                    <button type="submit" class="btn btn-sm btn-primary">Update</button>
                                </form>

                                <!-- Delete Photo -->
                                <form action="" method="post" style="display:inline-block;" 
                                    onsubmit="return confirm('Are you sure you want to delete this photo?');">
                                    <input type="hidden" name="photo_id" value="<?= $product_photo_row['photo_id'] ?>">
                                    <input type="hidden" name="action" value="delete">
                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
</div>
</body>
</html>
