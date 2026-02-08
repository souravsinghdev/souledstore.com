<?php include("../common/top.php");?>
<!DOCTYPE html>
<html>
<head>
    <?php include("../common/head.php"); ?>
</head>
<body>
<?php include("../common/header.php"); ?>
<hr>
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-6">
            Product LIST
        </div>
        <div class="col-lg-6">
           <a href="product.php" style="float: right" class="btn btn-primary">Back</a>
        </div>
    </div>
</div>
<hr>
<div class="container-fluid">
<p>
    <?php 
    
     if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        
        $category_id  = $_POST['category_id'];
        $product_name  = $_POST['product_name'];
        $product_slug  = $_POST['product_slug'];
        $product_price = $_POST['product_price'];
        $description   = $_POST['description'];

        if (isset($_FILES['new_photo']) && $_FILES['new_photo']['error'] === UPLOAD_ERR_OK) {
            $file_tmp  = $_FILES['new_photo']['tmp_name'];
            $file_name = basename($_FILES['new_photo']['name']);

            $upload_dir = __DIR__ . "/../../assets/imgs/";
            if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
            }

            $target_file = $upload_dir . $file_name;
            if (move_uploaded_file($file_tmp, $target_file)) {
              $new_photo = "assets/imgs/" . $file_name;
              $con->query("INSERT INTO product_photo(photo_path) VALUES('$new_photo')");
              echo "<p style='color:green'>✅ Photo uploaded and inserted.</p>";
            } else {
                  echo "<p style='color:red'>❌ Upload failed. Check folder permissions.</p>";
              }     
        } 
        // if (!file) {
        //      echo"Error:File nahi aayi";
        //  } 
        $sql = "INSERT INTO product (category_id,product_name, product_slug, product_img, product_price, description)values('$category_id','$product_name','$product_slug','$file_name','$product_price','$description')";

        $result = $con->query($sql);

        if($result > 0)
        {
            echo "<p style='color:green'>✅ Inserted.</p>";
        }
        else{
            echo "<p style='color:green'>✅ not Inserted.</p>";
        }
      }
    ?>

<div class="container-fluid">
    <form action="product-new.php" method="post" enctype="multipart/form-data">
        <input type="hidden" name="action" value="product_update">

        <!-- Product Fields -->

        Category: 
        <select name="category_id" class="form-control" required>
           <option value="">SELECT</option>
         <?php
         // category table se category_id category_name ko nikal kr usko dala gya hai 
         $sql="SELECT category_id, category_name From category";

         $result = $con->query($sql);
        
         if ($result->num_rows > 0) {
         while($row=$result->fetch_assoc()){
         ?>
          <option value="<?=$row['category_id']?>"><?=$row['category_name']?></option>
          <?php 
            }
              }
           ?>
        </select>
        <br>

        <label>Product Name</label>
          <input type="text" name="product_name" class="form-control" value="">
        <br>

        <label>Product slug</label>
          <input type="text" name="product_slug" class="form-control" value="">
        <br>

        <label>Product Price</label>
          <input type="number" step="0.01" name="product_price" class="form-control" value="">
        <br>

        <label>Description</label>
         <textarea name="description" class="form-control">Description</textarea>
        <br>

        <input type="file" name="new_photo" accept="image/*" required class="form-control">
        <br>
        <!-- Submit -->
        <button type="submit" class="btn btn-success">NEW Product</button>
    </form>
</div>

</body>
</html>