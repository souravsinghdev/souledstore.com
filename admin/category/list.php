<?php include("../common/top.php"); ?>
<!DOCTYPE html>
<html>
<head>
    <?php include("../common/head.php"); ?>
</head>
<body>
 <?php include("../common/header.php"); ?>
 <h2>CATEGORIES</h2>
 <hr>
 <div class="container-fluid">
     <div class="row">
         <div class="col-lg-6 col-md-6 col-12">
              CATEGORY LIST
         </div>
         <div class="col-lg-6 col-md-6 col-12">
             <a href="category-new.php" style="float: right" class="btn btn-primary">NEW CATEGORY</a>
         </div>
     </div>
 </div>
 <hr>
 <div class="container-fluid">
    <p>
        <?php 
           $sql= "SELECT * FROM category where parent_id is null";
           $result =$con->query($sql);
         ?>
        <table class="table table-bordred table-sm">
            <tr>
                <td>Category Id</td>
                <td>Category Name</td>
                <td>Category Img</td>
                <td width="20%" align="center">Action</td>
            </tr>
            <?php foreach($result as $row): ?>
            <tr>
                <td><?=$row['category_id']; ?></td>
                <td>
                    <a href="category-info.php?id=<?=$row['category_id'];?>">
                        <?=$row['category_name']; ?>
                    </a>
                </td>
                <td>
                    <img height="100" src="<?=$project_url . "assets/imgs/" .$row['category_slug'] ."/". $row['category_img'] ?>">
                </td>
                <td align="center">
                    <a class="btn btn-info" href="sub-category.php?parent_slug=<?=$row['category_slug']; ?>">Sub-category</a>
                    <a class="btn btn-danger" href="category-delete.php?id=<?=$row['category_id']; ?>">Delete</a>
                    <a class="btn btn-secondary" href="category-edit.php?id=<?=$row['category_id']; ?>">Edit</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </p>
 </div>
</body>
</html>