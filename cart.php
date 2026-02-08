<?php 

  include "common/connect.php"; 
   
  session_start();
  
  $product_id = $_GET['product_id'];

  if (isset($_GET['product_id'])) {
      
      $cart_product_id = $_GET['product_id'];
  }
  
  else{
      
      die("product ID not provided in url");
  }
  
   $sql= "SELECT * FROM product where product_id=".$cart_product_id;

   $result = $conn->query($sql); $row = $result->fetch_assoc(); 
    /* if ($row > 0) 
        { 
           echo "data print"; 
        } 
        else
        { 
           echo "data missing"; 
        } 
    */ 
?>
<!doctype html>
<html>
    <head>
        <?php include "common/head.php"; ?>
    </head>
    <body>
        <?php include "common/header.php"; ?>

        <!-- Cart Section -->
        <div class="container py-5">
            <div class="row">
                <!-- Left side Cart items  -->
                <div class="col-lg-9 col-md-9 col-sm-12">
                    <div class="card mb-4">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <input type="checkbox" class="me-2" style="transform: scale(1.5)" />
                                <h6 class="card-title mb-0">1/1 ITEM SELECTED (₹949)</h6>
                            </div>

                            <!-- Product Section -->
                            <div class="row align-items-center g-3">
                                <div class="col-lg-4 col-md-5 col-12 text-center">
                                    <?php $sql = "SELECT * FROM product_photo where product_id=".$cart_product_id;
                                    $cart_product_result= $conn->query($sql); 
                                    $cart_product_row= $cart_product_result->fetch_assoc(); ?>
                                    <!----- img session start from here ---->
                                    <img
                                        class="rounded"
                                        src="assets/imgs/women/<?=$cart_product_row['photo_path'] ?>"
                                        width="250px"
                                        alt="product_img"
                                    />
                                    <!----- img session end here ---->
                                </div>
                                <div class="col-lg-8 col-md-7 col-12">
                                    <h6 class="fw-bold"><?= $row['product_name'] ?></h6>
                                    <p class="mb-1">Women Boyfriend Shirts</p>

                                    <!-- Size and Quantity Dropdowns -->
                                    <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                                        <!-- Size Dropdown -->
                                        <div class="dropdown">
                                            <button
                                                class="btn btn-outline-secondary dropdown-toggle btn-sm"
                                                type="button"
                                                data-bs-toggle="dropdown"
                                                aria-expanded="false"
                                            >
                                                Size: XXS
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li><a class="dropdown-item" href="#">XS</a></li>
                                                <li><a class="dropdown-item" href="#">S</a></li>
                                                <li><a class="dropdown-item" href="#">M</a></li>
                                                <li><a class="dropdown-item" href="#">L</a></li>
                                                <li><a class="dropdown-item" href="#">XL</a></li>
                                                <li><a class="dropdown-item" href="#">XXL</a></li>
                                            </ul>
                                        </div>

                                        <!-- Quantity Dropdown -->
                                        <div class="dropdown">
                                            <button
                                                class="btn btn-outline-secondary dropdown-toggle btn-sm"
                                                type="button"
                                                data-bs-toggle="dropdown"
                                                aria-expanded="false"
                                            >
                                                Qty: 1
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li><a class="dropdown-item" href="#">1</a></li>
                                                <li><a class="dropdown-item" href="#">2</a></li>
                                                <li><a class="dropdown-item" href="#">3</a></li>
                                                <li><a class="dropdown-item" href="#">4</a></li>
                                                <li><a class="dropdown-item" href="#">5</a></li>
                                                <li><a class="dropdown-item" href="#">6</a></li>
                                                <li><a class="dropdown-item" href="#">7</a></li>
                                                <li><a class="dropdown-item" href="#">8</a></li>
                                                <li><a class="dropdown-item" href="#">9</a></li>
                                                <li><a class="dropdown-item" href="#">10</a></li>
                                            </ul>
                                        </div>
                                    </div>

                                    <p class="fw-bold fs-5 text-success mb-2"><?= $row['product_price'] ?></p>
                                    <div class="d-flex flex-wrap gap-2">
                                        <button class="btn btn-danger btn-sm">Remove</button>
                                        <button class="btn btn-success btn-sm">Move to Wishlist</button>
                                    </div>
                                </div>
                            </div>

                            <hr />

                            <!-- Recommendations -->
                            <h6 class="mb-3">You may also like</h6>
                            <div class="row">
                                <div class="col-md-4 col-sm-6 col-12 mb-3">
                                    <div class="card p-2 h-100">
                                        <img
                                            src="assets/imgs/women/all-bottomwear/thumbnail.webp"
                                            class="card-img-top"
                                            alt="product"
                                        />
                                        <div class="card-body text-center">
                                            <h5 class="card-title">Narseed Abutment</h5>
                                            <p class="card-text">₹ 1399</p>
                                            <button class="btn btn-primary btn-sm">Add Now</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-6 col-12 mb-3">
                                    <div class="card p-2 h-100">
                                        <img
                                            src="assets/imgs/women/anime/thumbnail.webp"
                                            class="card-img-top"
                                            alt="product"
                                        />
                                        <div class="card-body text-center">
                                            <h5 class="card-title">Narseed Makaba</h5>
                                            <p class="card-text">₹ 1399</p>
                                            <button class="btn btn-primary btn-sm">Add Now</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-6 col-12 mb-3">
                                    <div class="card p-2 h-100">
                                        <img
                                            src="assets/imgs/women/backpacks/thumbnail.webp"
                                            class="card-img-top"
                                            alt="product"
                                        />
                                        <div class="card-body text-center">
                                            <h5 class="card-title">Iron Man Billionaire</h5>
                                            <p class="card-text">₹ 1399</p>
                                            <button class="btn btn-primary btn-sm">Add Now</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--- --->

                <!-- Right Side: Order Summary start from here -->
                <div class="col-lg-3 col-md-3 col-sm-12">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title pb-3 text-center background-change">You are missing out on!</h4>
                            <hr />
                            <div class="mb-3">
                                <div class="d-flex justify-content-between">
                                    <span style="font-size: 12px; font-weight: bold"
                                        >Save an additional ₹48 by adding membership to your cart.</span
                                    >
                                    <button class="border btn btn-primary">ADD</button>
                                </div>
                            </div>
                        </div>

                        <hr width="270px" style="margin: 0 auto"/>

                        <div class="accordion mt-3">
                            <div class="card radius">
                                <div class="card-header card-header-changes">
                                    <a data-bs-toggle="collapse" class="text-dark" href="#collapseOne">
                                      View all benefits
                                    </a>
                                </div>
                                <div id="collapseOne" class="collapse show" data-bs-parent="#accordion">
                                    <div class="card-body">
                                        <img
                                            src="assets/imgs/benefits_new.avif"
                                            width="260"
                                            style="border-radius: 20px"
                                        />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!--Apply Coupon start from here --->
                    <div class="accordion mt-3">
                        <div class="card radius">
                            <div class="card-header card-header-changes">
                                <a data-bs-toggle="collapse" class="text-dark" href="#collapseOne"> 
                                  <img src="assets/imgs/voucher-icon.png" width="22px"> Apply Coupon 
                               </a>
                            </div>
                            <div id="collapseOne" class="collapse show" data-bs-parent="#accordion">
                                <div class="card-body">
                                    <div>
                                        <input
                                            type="text"
                                            style="
                                                width: 180px;
                                                border: 1px solid rgba(180, 180, 180, 1);
                                                border-radius: 6px;
                                            "
                                            name="code"
                                            placeholder="Enter Code Here"
                                            class="text-center"
                                        />
                                        <button class="btn btn-primary">Apply</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Apply Coupon end here -->

                    <!-- Gift Voucher start from here --->
                    <div class="accordion">
                        <div class="card radius">
                            <div class="card-header card-header-changes">
                                <a data-bs-toggle="collapse" class="text-dark" href="#collapseOne"> 
                                   <img src="assets/imgs/voucher-icon.png" width="22px"> Gift Voucher 
                                </a>
                            </div>
                            <div id="collapseOne" class="collapse show" data-bs-parent="#accordion">
                                <div class="card-body">
                                    <div>
                                        <h5>
                                            <a href="login.php" style="font-size: 11px; font-weight: bold; color: green"
                                                >Login to Apply</a
                                            >
                                        </h5>
                                        <input
                                            type="text"
                                            style="
                                                width: 200px;
                                                border: 1px solid rgba(180, 180, 180, 1);
                                                border-radius: 6px;
                                            "
                                            name="code"
                                            placeholder="Enter Code Here"
                                        />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Gift Voucher end here -->

                    <!-- Tss Money/Tss points start from here -->
                    <div class="accordion">
                        <div class="card radius">
                            <div class="card-header card-header-changes">
                                <a data-bs-toggle="collapse" class="text-dark" href="#collapseOne">
                                    <img src="assets/imgs/tss-money.avif" width="20px">TSS Money/TSS Points
                                    <p>
                                        <a href="login.php" style="font-size: 11px; font-weight: bold; color: green"
                                            >Login to Apply</a
                                        >
                                    </p>
                                </a>
                            </div>
                            <div id="collapseOne" class="collapse show" data-bs-parent="#accordion">
                                <div class="card-body border border-2">
                                    <div>
                                        <h6 class="d-inline-block">TSS Money</h6>
                                        <input
                                            type="checkbox"
                                            style="transform: scale(1.4); accent-color: green; margin-left: 165px"
                                        />
                                    </div>
                                </div>
                                <div class="card-body border border-2">
                                    <div>
                                        <h6 class="d-inline-block">TSS Points</h6>
                                        <input
                                            type="checkbox"
                                            style="transform: scale(1.4); accent-color: green; margin-left: 170px"
                                        />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Tss Money/Tss points end here -->

                    <!-- -->
                    <div class="card mt-3">
                        <div class="card-body">
                            <h5 class="card-title">Place Order</h5>
                            <div class="mb-3">
                                <div class="d-flex justify-content-between">
                                    <span>Cart Total (1 item)</span>
                                    <span>₹ 949.00</span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span>Discount</span>
                                    <span>- ₹ 50.00</span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span>GST</span>
                                    <span>₹ 45.19</span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span>Shipping Charges</span>
                                    <span>Free</span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <strong>Total Amount</strong>
                                    <strong>₹ 949.00</strong>
                                </div>
                            </div>
                            <button class="btn btn-success w-100">Place Order</button>
                        </div>
                    </div>
                    <!-- -->
                </div>
            </div>
        </div>
        <?php include "common/footer.php"; ?>
    </body>
</html>
