<?php

    include 'common/connect.php';  

    session_start();


    // getting the slug from the url 
    $sub_category_slug = $_GET['sub_category_slug'];

    // fetching the data of that category row from the category slug 
    $sub_category_sql= "SELECT * FROM category WHERE category_slug= '$sub_category_slug'";

    // running the query
    $sub_category_result = $conn->query($sub_category_sql);

    // converting the result to row
    $sub_category_row = $sub_category_result->fetch_assoc();

    
    // fetching the parent category data from the category table 
    $parent_category_sql = "SELECT * from category where category_id =" . $sub_category_row['parent_id'];

    // running the query
    $parent_category_result = $conn->query($parent_category_sql);

    // converting the result to row
    $parent_category_row = $parent_category_result->fetch_assoc();
    

    // fetch the products as per the category_id
    $product_sql = "SELECT * from product where category_id = " . $sub_category_row['category_id'];

    // running the query
    $product_result = $conn->query($product_sql);

?>
<!DOCTYPE html>
<html>
    <head>
        <?php include 'common/head.php'; ?>
        <title>souledstore</title>
    </head>
    <body>
        <?php include 'common/header.php'; ?>

        <!-- Carousel start from here -->
        <div id="demo" class="carousel d-none slide" data-bs-ride="carousel">
            <!-- Indicators/dots -->
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#demo" data-bs-slide-to="0" class="active"></button>
                <button type="button" data-bs-target="#demo" data-bs-slide-to="1"></button>
                <button type="button" data-bs-target="#demo" data-bs-slide-to="2"></button>
            </div>

            <!-- The slideshow/carousel -->
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="assets/imgs/catban-520250214232649.webp" alt="Los Angeles" class="d-block" style="width: 100%;"/>
                </div>
                <div class="carousel-item">
                    <img src="assets/imgs/9806620250310161517.jpg" alt="Chicago" class="d-block" style="width: 100%;"/>
                </div>
                <div class="carousel-item">
                    <img src="assets/imgs/8782820250313133409.webp" alt="New York" class="d-block" style="width: 100%;"/>
                </div>
            </div>

            <!-- Left and right controls/icons -->
            <button class="carousel-control-prev" type="button" data-bs-target="#demo" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#demo" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>
        </div>
        <!--- Carousel end here --->

        <!-- Womens T-shirt- 768 items start from here -->
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="ps-2 ps-md-4">
                        <span class="newbread">Home / Women T-shirts</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="container mt-3">
            <div class="row align-items-center">
                <!-- Title -->
                <div class="col-12 col-md-6">
                    <h6 class="text-center text-md-start">Womens T-shirt - 768 items</h6>
                </div>

                <!-- Dropdown -->
                <div class="col-12 col-md-6 col-sm-12 mt-2 mt-md-0 text-center text-md-end">
                    <div class="dropdown">
                        <button type="button" class="btn btn-white border border-1 dropdown-toggle" data-bs-toggle="dropdown">
                            Select Sorting Options
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item">Select Sorting Options</a></li>
                            <li><a class="dropdown-item">A to Z</a></li>
                            <li><a class="dropdown-item">Price - High to Low</a></li>
                            <li><a class="dropdown-item">Price - Low to High</a></li>
                            <li><a class="dropdown-item">Newest</a></li>
                            <li><a class="dropdown-item">Popularity</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <!--- Womens T-shirt- 768 items end here --->

        <!--- pair it with container start from here --->
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-3 col-md-4 col-sm-12 cloumns_sticky">
                    <div class="ps-3 pe-2" style="overflow-y: auto; overflow-x: hidden; height: 800px;">
                        <hr style="width: 310px; text-align: center;"/>
                        <h5 class="text-left font-weight">CATEGORIES</h5>
                        <input type="text" placeholder="Search for Categories" class="ps-2 mt-2 input-changes"/>
                        <div class="pt-2">
                            <div class="pt-1 pb-1">
                                <input type="checkbox"/>
                                <label>Women Cargo Jeans</label><br/>
                            </div>
                            <div class="pt-1 pb-1">
                                <input type="checkbox"/>
                                <label>Women Jeans</label><br/>
                            </div>
                            <div class="pt-1 pb-1">
                                <input type="checkbox"/>
                                <label>Women Wide Leg Jeans</label><br/>
                            </div>
                            <hr style="border: 1px solid;"/>
                            <h6 class="font-weight">SIZE</h6>
                            <input type="text" placeholder="Search for size" class="ps-2 mt-2 input-changes"/><br/>
                            <div class="pt-3 pb-3 mt-3">
                                <span class="border-new-changes pt-2 pb-2 ps-4 pe-4">28</span>
                                <span class="border-new-changes pt-2 pb-2 ps-4 pe-4">34</span>
                                <span class="border-new-changes pt-2 pb-2 ps-4 pe-4">32</span>
                                <span class="border-new-changes pt-2 pb-2 ps-4 pe-4">30</span>
                            </div>
                            <div class="pt-3 pb-3 mt-3">
                                <span class="border-new-changes pt-2 pb-2 ps-4 pe-4">26</span>
                                <span class="border-new-changes pt-2 pb-2 ps-4 pe-4">24</span>
                                <span class="border-new-changes pt-2 pb-2 ps-4 pe-4">36</span>
                            </div>
                            <hr style="border: 1px solid;"/>
                            <h6 class="font-weight">PRICES</h6>
                            <input type="radio"/>
                            <label style="font-size: 16px; color: black;">Rs.1699 - Rs.2023</label><br/>
                            <input type="radio"/>
                            <label style="font-size: 16px; color: black;">Rs.2024 - Rs.2348</label><br/>
                            <input type="radio"/>
                            <label style="font-size: 16px; color: black;">Rs.2349 - Rs.2673</label><br/>
                            <input type="radio"/>
                            <label style="font-size: 16px; color: black;">Rs.2674 - Rs.2999</label><br/>
                            <h6 class="font-weight pt-3">THEMES</h6>
                            <input type="text" placeholder="Search for Categories" class="ps-2 mt-2 input-changes" /><br/>
                            <div class="">
                                <div class="pt-3">
                                    <input type="checkbox"/>
                                    <label>Dc Comics</label><br/>
                                </div>
                                <div class="pt-1">
                                    <input type="checkbox"/>
                                    <label>Pink Panther</label><br/>
                                </div>
                                <div class="pt-1">
                                    <input type="checkbox"/>
                                    <label>Stranger Things</label><br/>
                                </div>
                                <div class="pt-1">
                                    <input type="checkbox"/>
                                    <label>The Souled Store</label><br/>
                                </div>
                                <hr style="border: 1px solid;"/>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-9 col-md-8 col-12 pt-3">
                    <div class="row">
                        <?php 
                            foreach ($product_result as $row) { 
                        ?>
                        <div class="col-lg-3 col-md-4 col-6">
                            <a href="women-product-info.php?product_id=<?=$row['product_id']?>">
                            <img 
                               src="assets/imgs/<?=$parent_category_row['category_slug'] ?>/<?=$sub_category_row['category_slug'] ?>/<?=$row['product_slug'] ?>/<?=$row['product_img'] ?>" width="100%"/>
                                <h6 class="text-dark pt-1 change pb-1 text-secondary" style="font-size: 14px;"><?= $row['product_name'] ?></h6>
                                <hr style="width: 100%; margin: 0px;"/>
                                <!-- <h6 class="pt-1 text-secondary" style="font-size: 15px;">Women Oversized T-Shirts</h6> -->
                                <h6 class="text-secondary">₹<?=$row['product_price']?></h6>
                            </a>
                        </div>
                        <?php 
                           }
                        ?>
                    </div>
                </div>
            </div>
        </div>
        <!--- pair it with container end here --->

        <!--- footer start from here --->
        <?php include "common/footer.php" ?>
        <!--- footer start from here --->
    </body>
</html>
