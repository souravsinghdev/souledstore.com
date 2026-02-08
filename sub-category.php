<?php
session_start();

include 'common/connect.php';

   $parent_category_slug = $_GET['category_slug'];

   $sql= "SELECT * from category where category_slug='$parent_category_slug';";

   $parent_category_result = $conn->query($sql);

   $parent_category_row = $parent_category_result->fetch_assoc();
   
   $parent_id = $parent_category_row['category_id'];

?>

<!DOCTYPE html> 
<html lang="en">
    <head>
        <?php include 'common/head.php'; ?>
     <title>souleds.com</title>
    </head>
    <body>

        <?php include 'common/header.php'; ?>

        <!---- categroies start from here ---->
        <div class="text-center h1 text-dark p-5 size"><?=$parent_category_row['category_name'] ?></div>
        <!---- categroies end here ---->

        <!---- categroies top oversized T-shirts start from here ---->
        <div class="container-fluid text-center">
            <div class="row">
               <?php 
                  $sql="SELECT * from category where parent_id = $parent_id;";
                  $result =$conn->query($sql);

                  foreach ($result as $row) {
                   ?>
                   <div class="col-lg-4">
                      <a href="products.php?sub_category_slug=<?=$row['category_slug'] ?>">
                         <img src="assets/imgs/<?=$parent_category_row['category_slug'] ."/". $row['category_slug'] ."/". $row['category_img'] ?>" width="100%"/>
                      </a> 
                   </div>
                 <?php 
                   }
                ?>
            </div>
        </div>
        <!----- categroies top oversized T-shirts end here ----->

        <!---- why choose us start from here ---->
        <div class="text-center text-dark p-5 size">Why Choose US?</div>
        <!---- why choose us end here ---->

        <!---- image container start from here ---->
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12 col-sm-12">
                    <img src="assets/imgs/Homepage_banner_1.webp" width="100%"/>
                </div>
            </div>
        </div>
        <!---- image container end here ---->

        <!---- shop by themes start from here ---->
        <div class="text-center text-dark p-5 size">MEMBERSHIP</div>
        <!---- shop by themes end here ---->

        <!---- MEMBERSHIP PERKS START IMG FROM HERE ---->
        <div class="container-fluid mb-5">
            <div class="row">
                <div class="col-lg-12 col-sm-12">
                    <img src="assets/imgs/membership-web-banner_1.webp" width="100%"/>
                </div>
            </div>
        </div>
        <!---- MEMBERSHIP PERKS END HERE ---->
        
        <?php include 'common/footer.php'; ?>
        
        <!--- website footer end here --->
    </body>
</html>
