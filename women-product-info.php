<?php

    include 'common/connect.php';

    session_start();
    
    $parent_product_id = $_GET['product_id'];

    if (isset($_GET['product_id'])) {
     
     $parent_product_id = $_GET['product_id'];    
    } else{

        die("product ID not provided in the URL.");
    }
    
    $sql= "SELECT * FROM product where product_id=".$parent_product_id;

    $result = $conn->query($sql);

    $row = $result->fetch_assoc();
   /*
    if ($row > 0) {
       echo "data fetch ";
     }
     else{
        echo "data not fetch";
     } 
    */ 
?>
<!DOCTYPE html>
<html>
    <head>
        <?php include 'common/head.php'; ?>
        <title>souledstore.com</title>
    </head>
    <body>

        <?php include 'common/header.php'; ?>

        <!-- product info section start here -->
        <div class="container-fluid px-4">
            <div class="row">
                <?php 
                 
                  $sql= "SELECT * FROM product_photo where product_id=".$parent_product_id;
                 
                  $child_result= $conn->query($sql);
                  
                  // $child_result_row = $child_result->fetch_assoc();

                 /* if($child_result_row > 0)
                  {
                     echo "<p style='color:green'>✅ data_fetch</p>";
                  }
                  else{
                      echo "<p style='color:green'>✅ data_not_fetch</p>";
                  }
                   
                  */
                 ?>

                <!---- img session start from here ---->
                <div class="col-lg-7 col-md-12 col-sm-12 mt-3">
                    <div class="row">
                        <?php foreach ($child_result as $child_result_row): ?>
                            <div class="col-lg-6 col-sm-12 col-md-6 my-3"> 
                                <img src="assets/imgs/women/<?=$child_result_row['photo_path'] ?>" width="100%"/>
                            </div>
                        <?php endforeach ?>
                    </div>
                   <!-- <div class="row">       
                        <div class="col-6 my-3">
                            <img src="assets/imgs/1726038493_3107640.webp" width="100%"/>
                        </div>
                        <div class="col-6 my-3">
                            <img src="assets/imgs/1726038493_7175392.webp" width="100%"/>
                        </div>
                    </div> -->
                </div>
                <!---- img session end here ---->

                <!---- decription session start here ---->
                <div class="col-lg-5 col-md-12 col-sm-12 mt-3 changes pt-3">
                    <h3><?=$row['product_name']?></h3>
                    <h6 class="font">Women Boyfriend Shirts</h6>
                    <hr width="auto"/>
                    <h5>₹ <?=$row['product_price']?></h5>
                    <h6 class="font">MRP incl. of all taxes</h6>
                    <h6 class="pt-3 img-session-font">Please select color.</h6>
                    <div class="d-flex color-list-container">
                        <div class="color-parent">
                            <div class="color-child" style="background-color: rgb(210, 255, 167);"></div>
                        </div>
                        <div class="color-parent">
                            <div class="color-child" style="background-color: rgb(239, 177, 186);"></div>
                        </div>
                    </div>
                    <h6 class="pt-2 img-session-font">Please select a size. <a href="#" class="text-changes" style="font-size: 13px;"> SIZE CHART</a></h6>
                    <div class="col-md-12 col-sm-12 mt-4 mb-4">
                        <span class="border-changes pt-2 pb-2 ps-3 pe-3">XXS</span>
                        <span class="border-changes pt-2 pb-2 ps-3 pe-3">XS</span>
                        <span class="border-changes pt-2 pb-2 ps-3 pe-3">S</span>
                        <span class="border-changes pt-2 pb-2 ps-3 pe-3">M</span>
                        <span class="border-changes pt-2 pb-2 ps-3 pe-3">L</span>
                    </div>
                    <div class="col-md-12 mt-4 mb-4">
                        <span class="border-changes pt-2 pb-2 ps-3 pe-3">XL</span>
                        <span class="border-changes pt-2 pb-2 ps-3 pe-3">XXL</span>
                        <span class="border-changes pt-2 pb-2 ps-3 pe-3">XXXL</span>
                    </div>
                    <h6 class="pt-2 pb-3 img-session-font">Size not available? <a href="#" class="text-changes">NotifyMe</a></h6>
                    <div class="dropdown mb-4">
                        <span>Quantity</span>
                        <span class="text-center ">
                            <button onclick="plus()" style="font-size:20px;background-color:red; border:0px;">+</button>
                            <input type="text" id="no" value="1" style=" border:0.5px solid black; width: 50px; text-align: center;">
                            <button onclick="min()" style="font-size:20px; width:25px;  background-color:red; border:0px;">-</button>
                        </span>
                        <script type="text/javascript">
                            function plus()
                            {
                                n=document.getElementById('no').value;
                                m=parseInt(n)+1;
                                document.getElementById('no').value=m;

                            }
                            function min()
                            {
                                n=document.getElementById('no').value;
                                m=parseInt(n)-1;
                                if (m>0) {
                                document.getElementById('no').value=m;                      
                                }   
                            }
                        </script>       
                    </div>
                    <br/>
                    <div class="d-flex">
                     <a href="cart.php?product_id=<?=$row['product_id'] ?>"><button class="border-1 change-item bg-danger">ADD TO CART</button></a>
                      <a href="wishlist.php?product_id=<?=$row['product_id'] ?>"><button class="border-1 change-item ms-2"><i class="fa-regular fa-heart"></i>ADD TO WISHLIST</button>
                      </a>
                    </div>
                    <div class="mt-4">  
                        <span class="pe-1">share</span>
                        <span class="font-containt-changes ps-2"><i class="fa-brands fa-whatsapp"></i></span>
                        <span class="font-containt-changes ps-2"><i class="fa-brands fa-facebook"></i></span>
                        <span class="font-containt-changes ps-2"><i class="fa-brands fa-twitter"></i></span>
                        <span class="font-containt-changes ps-2"><i class="fa-brands fa-instagram"></i></span>
                    </div>
                    <h5 class="mt-4 mb-3 text-dark" style="font-size: 17px; font-weight: bold;">Delivery Details</h5>

                    <!--- input of enter pincode start from here --->
                    <div class="input-group">
                        <input type="text" class="form-control" style="border-right: 0px;" placeholder="Enter Pincode"/>
                        <span class="input-group-text text-success fw-bold" style="border-left: 0px; background-color: white;">Check</span>
                    </div>
                    <!--- input of enter pincode end here --->

                    <!--- this product is eligible start from here --->
                    <div class="shadow-sm mt-4 pt-2 pb-2">
                        <img src="assets/imgs/return-icon.png" width="27" height="27"/>
                        <span style="font-size: 14px; color: #58595b;">This product is eligible for return or exchange under our 30-day return or exchange policy. No questions asked.</span></span>
                    </div>
                    <!--- this product is eligible end here --->

                    <!---accordion start from here--->
                        <div class="accordion mt-3">
                            <div class="card radius">
                                <div class="card-header card-header-changes">
                                    <a data-bs-toggle="collapse" class="text-dark" href="#collapseOne">
                                        Product Details
                                    </a>
                                </div>
                                <div id="collapseOne" class="collapse show" data-bs-parent="#accordion">
                                    <div class="card-body">
                                        <h6 class="ps-2 pt-3 font" style="color: #59595b;">Material & Care:</h6>
                                        <h6 class="ps-2 countainer-font-change">100% Cotton (Poplin)</h6>
                                        <h6 class="ps-2">Machine Wash</h6>
                                        <h6 class="ps-2 pt-3 pb-4" style="color: #58595b;">Country of Origin:<span style="color: black;"> India(and proud)</span></h6>
                                        <h6 class="ps-2 font" style="color: #59595b;">Manufactured & Sold By:</h6>
                                        <h6 class="ps-2 countainer-font-change">The Souled Store Pvt.Ltd</h6>
                                        <h6 class="ps-2 countainer-font-change">224,Tantia Jogani Industrial Premises</h6>
                                        <h6 class="ps-2 countainer-font-change">J.R. Boricha Marg</h6>
                                        <h6 class="ps-2 countainer-font-change">Lower Parel (E)</h6>
                                        <h6 class="ps-2 countainer-font-change">Mumbai - 400 011</h6>
                                        <h6 class="ps-2 countainer-font-change">connect@thesouledstore.com</h6>
                                        <h6 class="ps-2 countainer-font-change">Customer care no. +91 22-68493328</h6>
                                    </div>
                                </div>
                            </div>
                            <div class="card radius">
                                <div class="card-header card-header-changes">
                                    <a class="collapsed text-dark" data-bs-toggle="collapse"  href="#collapseTwo">
                                        Product Description 
                                    </a>
                                </div>
                                <div id="collapseTwo" class="collapse" data-bs-parent="#accordion">
                                    <div class="card-body">
                                        <p class="color">
                                            Who says comfort can't be chic? Ditch the squeeze and enjoy the breeze with our collection of cotton-linen shirts! These shirts are simply perfect for any style, any vibe. <br />
                                            <br />
                                            Style Tip: Pair your shirt with your favourite jeans, and heels for a chic look. Or go for cotton pants & strappy sandals for a cool, chill vibe.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="card radius">
                                <div class="card-header card-header-changes">
                                    <a class="collapsed text-dark" data-bs-toggle="collapse" href="#collapseThree">
                                        Artist's Details 
                                    </a>
                                </div>
                                <div id="collapseThree" class="collapse" data-bs-parent="#accordion">
                                    <div class="card-body">
                                        <p class="color">
                                            The Souled Store was born out of a simple idea - love what you do and follow <br />
                                            your soul! Thus, our goal is to give everyone something they'll love, something, <br />
                                            they can use to express themselves, and, simply put, something to put a smile <br />
                                            on their face. So, whether it's superheroes like Superman, TV shows like,<br />
                                            F.R.I.E.N.D.S, pop culture, music, sports, or quirky, funny stuff you're looking for, <br/>
                                            we have something for everyone. TSS Originals or The Souled Store Originals is, <br/>
                                            our exclusive range of funny, funky, trendy and stylish designs. Designed by our kick-ass team of in-house designers, TSS Originals are some cool and quirky designs that help you speak your vibe.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!---accordion end here--->
                </div>
                <!---- decription session end here ---->
            </div>
        </div>
        <!-- product info section end here -->

        <!--- pair it with start from here --->
        <div class="container-fluid mt-5">
            <h6 style="font-weight: bolder;" class="font-style-changes">Pair It With</h6>
            <hr width="100%" class="mb-4 pb-2"/>
        </div>
        <!--- pair it with end here --->

        <!--- pair it with container start from here --->
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-3">
                    <img src="assets/imgs/1726641347_8810836.webp" width="100%"/>
                    <h6 class="text-dark pt-2 change pb-1 text-secondary">TSS Originals: Stained Glass</h6>
                    <hr style="width: 100%; margin: 0px;"/>
                    <h6 class="pt-2 text-secondary">shirts</h6>
                    <h6 class="text-secondary">₹2299</h6>
                </div>
                <div class="col-lg-3">
                    <img src="assets/imgs/1736334012_8697410.webp" width="100%"/>
                    <h6 class="text-dark pt-2 change pb-1">TSS Originals: Olive (straight Fit)</h6>
                    <hr style="width: 100%; margin: 0px;" />
                    <h6 class="pt-2 text-secondary">jeanes</h6>
                    <h6 class="text-secondary">₹1899</h6>
                </div>
                <div class="col-lg-3">
                    <img src="assets/imgs/1737716913_4483338.webp" width="100%"/>
                    <h6 class="text-dark pt-2 change pb-1">Glimore Girls: Coffee Cups</h6>
                    <hr style="width: 100%; margin: 0px;" />
                    <h6 class="pt-2 text-secondary">Oversized T-Shirts</h6>
                    <h6 class="text-secondary">₹2999</h6>
                </div>
                <div class="col-lg-3">
                    <img src="assets/imgs/1732272705_5292850.webp" width="100%"/>
                    <h6 class="pt-2 change pb-1 text-secondary">Urban Blaze: Harley Quinn</h6>
                    <hr style="width: 100%; margin: 0px;" />
                    <h6 class="pt-2 text-secondary">Women Dresses</h6>
                    <h6 class="text-secondary">₹1999</h6>
                </div>
            </div>
        </div>
        <!--- pair it with container end here --->

        <!--- Others Also Bought it with start from here --->
        <div class="container-fluid mt-5">
            <h6 style="font-weight: bolder;" class="font-style-changes">Others Also Bought</h6>
            <hr width="100%" class="mb-4 pb-2"/>
        </div>
        <!--- Others Also Bought it with end here --->

        <!--- other also bought imgs container start from here --->
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-3">
                    <img src="assets/imgs/1739524608_6919771.webp" width="100%"/>
                    <h6 class="text-dark pt-2 change pb-1">Plaid Shirt: Phlox</h6>
                    <hr style="width: 100%; margin: 0px;"/>
                    <h6 class="pt-2 text-secondary">Women Boyfriend Shirts</h6>
                    <h6 class="text-secondary">₹1299</h6>
                </div>
                <div class="col-lg-3">
                    <img src="assets/imgs/1716031514_1659398.webp" width="100%"/>
                    <h6 class="text-dark pt-2 change pb-1">Hello Kitty: Very Plaid</h6>
                    <hr style="width: 100%; margin: 0px;"/>
                    <h6 class="pt-2 text-secondary">Women Boyfriend Shirts</h6>
                    <h6 class="text-secondary">₹1699</h6>
                </div>
                <div class="col-lg-3">
                    <img src="assets/imgs/1737618709_5694998.webp" width="100%" />
                    <h6 class="text-dark pt-2 change pb-1">Disney100:Classic</h6>
                    <hr style="width: 100%; margin: 0px;" />
                    <h6 class="pt-2 text-secondary">Women Shirts</h6>
                    <h6 class="text-secondary">₹699</h6>
                </div>
                <div class="col-lg-3 mb-5">
                    <img src="assets/imgs/1737782089_5044611.webp" width="100%" />
                    <h6 class="text-dark pt-2 change pb-1">Cotton Linen: Pink</h6>
                    <hr style="width: 100%; margin: 0px;"/>
                    <h6 class="pt-2 text-secondary">Women Boyfriend Shirts</h6>
                    <h6 class="text-secondary">₹1399</h6>
                </div>
            </div>
        </div>
        <!--- other also bought imgs container end here --->
        <?php include "common/footer.php" ?>
    </body>
</html>
