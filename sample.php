<?php
include 'common/connect.php';  

  session_start();
  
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
<div id="demo" class="carousel slide" data-bs-ride="carousel">

  <!-- Indicators/dots -->
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#demo" data-bs-slide-to="0" class="active"></button>
    <button type="button" data-bs-target="#demo" data-bs-slide-to="1"></button>
    <button type="button" data-bs-target="#demo" data-bs-slide-to="2"></button>
  </div>
  
  <!-- The slideshow/carousel -->
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="assets/imgs/catban-520250214232649.webp" alt="Los Angeles" class="d-block" style="width:100%">
    </div>
    <div class="carousel-item">
      <img src="assets/imgs/9806620250310161517.jpg" alt="Chicago" class="d-block" style="width:100%">
    </div>
    <div class="carousel-item">
      <img src="assets/imgs/8782820250313133409.webp" alt="New York" class="d-block" style="width:100%">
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
         <div class="col-lg-3 col-md-4 col-sm-12">
             <div class="ps-3 pe-2 sticky-top " style="overflow-y:auto; overflow-x: hidden;height: 800px;">  
                 <hr style="width: 310px; text-align: center;">  
                 <h5 class="text-left font-weight">CATEGORIES</h5>
                 <input type="text" placeholder="Search for Categories" class="ps-2 mt-2 input-changes">
                 <div class="pt-2">
                     <div class="pt-1 pb-1">
                         <input type="checkbox">
                         <label>Unisex Shirts</label><br>
                     </div>
                     <div class="pt-1 pb-1">
                         <input type="checkbox">
                         <label>Women Boxy Fit Shirts</label><br>   
                     </div>
                     <div class="pt-1 pb-1">
                         <input type="checkbox">
                         <label>Women Boyfriend Shirts</label><br>   
                     </div>
                     <div class="pt-1 pb-1">
                         <input type="checkbox">
                         <label>Women Cropped Shirts</label><br>   
                     </div>
                     <div class="pt-1 pb-1">
                         <input type="checkbox">
                         <label>Women Denim Jackets</label><br>    
                     </div>
                     <div class="pt-1 pb-1">
                         <input type="checkbox">
                         <label>Women Holiday Shirts</label><br>    
                     </div>
                     <div class="pt-1 pb-1">
                         <input type="checkbox">
                         <label>Women Jackets</label><br>   
                     </div>
                     <div class="pt-1 pb-1">
                         <input type="checkbox">
                         <label>Women Oversized Cropped Shirts</label><br>   
                     </div>
                     <div class="pt-1 pb-1">
                         <input type="checkbox">
                         <label>Women Shackets</label><br>   
                     </div>
                     <div class="pt-1 pb-1">
                         <input type="checkbox">
                         <label>Women Shirts</label><br>   
                     </div>
                     <hr style="border: 1px solid;">
                     <h6 class="font-weight">SIZE</h6>
                     <input type="text" placeholder="Search for size" class="ps-2 mt-2 input-changes"><br>
                     <div class="pt-3 pb-3 mt-3">
                         <span class="border-new-changes pt-2 pb-2 ps-4 pe-4">XXS</span>
                         <span class="border-new-changes pt-2 pb-2 ps-4 pe-4">XS</span>
                         <span class="border-new-changes pt-2 pb-2 ps-4 pe-4">S</span>
                         <span class="border-new-changes pt-2 pb-2 ps-4 pe-4">M</span>
                     </div>
                     <div class="pt-3 pb-3 mt-3">
                         <span class="border-new-changes pt-2 pb-2 ps-4 pe-4">L</span>
                         <span class="border-new-changes pt-2 pb-2 ps-4 pe-4">XL</span>
                         <span class="border-new-changes pt-2 pb-2 ps-4 pe-4">XXL</span>
                         <span class="border-new-changes pt-2 pb-2 ps-4 pe-4">XXXL</span>
                     </div>
                     <hr style="border: 1px solid;">
                     <h6 class="font-weight">PRICES</h6>
                     <input type="radio">
                     <label style="font-size: 16px; color: black;">Rs.799 - Rs.1298</label><br>
                     <input type="radio">
                     <label style="font-size: 16px; color: black;">Rs.1299 - Rs.1798</label><br>
                     <input type="radio">
                     <label style="font-size: 16px; color: black;">Rs.1799 - Rs.2298</label><br>
                     <input type="radio">
                     <label style="font-size: 16px; color: black;">Rs.2299 - Rs.2799</label><br>
                     <h6 class="font-weight pt-3">THEMES</h6>
                     <input type="text" placeholder="Search for Categories" class="ps-2 mt-2 input-changes"><br>
                     <div class="">
                         <div class="pt-3">
                                <input type="checkbox"> 
                                <label>Archie Comics</label><br>
                          </div>
                          <div class="pt-1">
                             <input type="checkbox">
                             <label>DC Comics</label><br>
                          </div>
                          <div class="pt-1">
                             <input type="checkbox">
                             <label>Disney</label><br>
                          </div>
                          <div class="pt-1">
                             <input type="checkbox">
                             <label>ERA</label><br>
                          </div>
                          <div class="pt-1">
                             <input type="checkbox">
                             <label>Emily In Paris</label><br>
                          </div>
                          <div class="pt-1">
                             <input type="checkbox">
                             <label>F.R.I.E.N.D.S</label><br>
                          </div>
                          <div class="pt-1">
                             <input type="checkbox">
                             <label>Felix The Cat</label><br>
                          </div>
                          <div class="pt-1">
                             <input type="checkbox">
                             <label>Grafield</label><br>
                          </div>
                          <div class="pt-1">
                             <input type="checkbox">
                             <label>Harry Potter</label><br>
                          </div>
                          <div class="pt-1">
                             <input type="checkbox">
                             <label>Hello Kitty</label><br>
                          </div>
                          <div class="pt-1">
                             <input type="checkbox">
                             <label>Jurassic Park</label><br>
                          </div>
                          <div class="pt-1">
                             <input type="checkbox">
                             <label>Kung Fu Panda</label><br>
                          </div>
                          <div class="pt-1">
                             <input type="checkbox">
                             <label>Looney Tunes</label><br>
                          </div>
                          <div class="pt-1">
                             <input type="checkbox">
                             <label>Marvel</label><br>
                          </div>
                          <div class="pt-1">
                             <input type="checkbox">
                             <label>Mean Girls</label><br>
                          </div>
                          <div class="pt-1">
                             <input type="checkbox">
                             <label>Minions</label><br>
                          </div>
                          <div class="pt-1">
                             <input type="checkbox">
                             <label>Peanuts</label><br>
                          </div>
                          <div class="pt-1">
                             <input type="checkbox">
                             <label>Pink Panther</label><br>
                          </div>
                          <div class="pt-1">
                             <input type="checkbox">
                             <label>Popeye</label><br>
                          </div>
                          <div class="pt-1">
                             <input type="checkbox">
                             <label>Rick And Morty</label><br>
                          </div>
                          <div class="pt-1">
                             <input type="checkbox">
                             <label>Scooby Doo</label><br>
                          </div>
                          <div class="pt-1">
                             <input type="checkbox">
                             <label>Star Wars</label><br>
                          </div>
                          <div class="pt-1">
                             <input type="checkbox">
                             <label>Stranger Things</label><br>
                          </div>
                          <div class="pt-1">
                             <input type="checkbox">
                             <label>The Beatles</label><br>
                          </div>
                          <div class="pt-1">
                             <input type="checkbox">
                             <label>The Flintstones</label><br>
                          </div>
                          <div class="pt-1">
                             <input type="checkbox">
                             <label>The Powerpuff Girls</label><br>
                          </div>
                          <div class="pt-1">
                             <input type="checkbox">
                             <label>The Souled Store</label><br>
                          </div>
                          <div class="pt-1">
                             <input type="checkbox">
                             <label>Tom And Jerry</label><br>
                          </div>
                          <div class="pt-1">
                             <input type="checkbox">
                             <label>WB</label><br>
                          </div>
                          <hr style="border: 1px solid;">
                     </div>
                 </div>
             </div> 
         </div>
          <div class="col-lg-9 col-md-8 col-12 pt-3">
             <div class="row">
                 <hr>
                 <div class="col-lg-3 col-md-4 col-6">
                     <a href=""><img src="assets/imgs/all-topwear/1746618376_8726382.webp" width="100%"></a>
                     <h6 class="text-dark pt-1 change pb-1 text-secondary">Oversized T-Shirt: Peace Is Overrated</h6>
                     <hr style="width: 100%; margin: 0px;">
                     <h6 class="pt-1 text-secondary">Women Oversized T-Shirts</h6>
                     <h6 class="text-secondary">₹699</h6>
                 </div>
                 <div class="col-lg-3 col-md-4 col-6">
                     <a href=""><img src="assets/imgs/all-topwear/1746618443_4829848.webp" width="100%"></a> 
                     <h6 class="text-dark pt-1 change pb-1">Oversized T-Shirt: Margarita</h6>
                     <hr style="width: 100%; margin: 0px;">
                     <h6 class="pt-1 text-secondary">Women Oversized T-Shirts</h6>
                     <h6 class="text-secondary">₹899</h6>
                 </div>
                  <div class="col-lg-3 col-md-4 col-6">
                     <a href=""><img src="assets/imgs/all-topwear/1746851554_8146767.webp" width="100%"></a>
                     <h6 class="text-dark pt-1 change pb-1">Nomad: Primal Tribe</h6>
                     <hr style="width: 100%; margin: 0px;">
                     <h6 class="pt-1 text-secondary">Women Oversized T-Shirts</h6>
                     <h6 class="text-secondary">₹1899</h6>
                  </div>
                  <div class="col-lg-3 col-md-4 col-6">
                     <a href=""><img src="assets/imgs/all-topwear/1738155077_6118083.webp" width="100%"></a> 
                     <h6 class="pt-1 text-dark change pb-1 text-secondary">TSS Originals: Trident</h6>
                     <hr style="width: 100%; margin: 0px;">
                     <h6 class="pt-1 text-secondary">Women Oversized T-Shirts</h6>
                     <h6 class="text-secondary">₹1049</h6>
                  </div>

                  <!------ second slide start from here ------> 
                     <div class="col-lg-3 col-md-4 col-6 pt-2">
                         <a href=""><img src="assets/imgs/all-topwear/1746515005_1096818.webp" width="100%"></a>
                         <h6 class="pt-1 change pb-1 text-dark">TSS Originals: Angel Card</h6>
                         <hr style="width: 100%; margin: 0px;">
                         <h6 class="pt-1 text-secondary">Women Oversized T-Shirts</h6>
                         <h6 class="text-secondary">₹899</h6>
                     </div>
                     <div class="col-lg-3 col-md-4 col-6 pt-2">
                         <a href=""><img src="assets/imgs/all-topwear/1745841551_9132959.webp" width="100%"></a>
                         <h6 class="pt-1 change pb-1 text-dark">Plaid Shirt: Citron</h6>
                         <hr style="width: 100%; margin: 0px;">
                         <h6 class="pt-1 text-secondary">Women Boyfriend Shirts</h6>
                         <h6 class="text-secondary">₹799</h6>
                     </div>
                     <div class="col-lg-3 col-md-4 col-6 pt-2">
                          <img src="assets/imgs/all-topwear/TIPTILE-V1-MEMBERS_auSEYvM.webp" width="100%" height="440px">
                     </div>
                     <div class="col-lg-3 col-md-4 col-6 pt-2">
                         <a href=""><img src="assets/imgs/all-topwear/1736489692_3552227.webp" width="100%"></a> 
                         <h6 class="pt-1 change pb-1 text-dark">DC: Puddin' Quinn</h6>
                         <hr style="width: 100%; margin: 0px;">
                         <h6 class="pt-1 text-secondary">Women Oversized T-Shirts</h6>
                         <h6 class="text-secondary">₹1399</h6>
                     </div>
                  <!------ second slide end here ------>

                  <!------ third slide start from here ------> 
                     <div class="col-lg-3 col-md-4 col-6 pt-5">
                         <a href=""><img src="assets/imgs/all-topwear/1722524120_4119939.webp" width="100%"></a> 
                         <h6 class="pt-1 text-dark">Toy Story: Lotso Love</h6>
                         <hr style="width: 100%; margin: 0px;">
                         <span class="text-secondary pt-1">Women Oversized T-Shirts</span>
                         <h6 class="text-secondary">₹1199</h6>
                     </div>
                     <div class="col-lg-3 col-md-4 col-6 pt-5">
                         <a href=""><img src="assets/imgs/all-topwear/1747035361_4387783.webp" width="100%"></a>
                         <h6 class="pt-1 change pb-1 text-dark">TSS Originals: Angel Cloud Nine</h6>
                         <hr style="width: 100%; margin: 0px;">
                         <h6 class="pt-1 text-secondary">Women Oversized T-Shirts</h6>
                         <h6 class="text-secondary">₹999</h6>
                     </div>
                     <div class="col-lg-3 col-md-4 col-6 pt-5">
                          <a href=""><img src="assets/imgs/all-topwear/1741241784_3930706.webp" width="100%"></a>
                          <h6 class="pt-1 change pb-1 text-dark">Oversized T-Shirt: Manifest It</h6>
                          <hr style="width: 100%; margin: 0px;">
                          <h6 class="pt-1 text-secondary">Women Oversized T-Shirts</h6>
                          <h6 class="text-secondary">₹1199</h6>
                     </div>
                     <div class="col-lg-3 col-md-4 col-6 pt-5">
                         <a href=""><img src="assets/imgs/all-topwear/1728654846_9891348.webp" width="100%"></a>
                         <h6 class="pt-1 change pb-1 text-dark">Inside Out: Anger</h6>
                         <hr style="width: 100%; margin: 0px;">
                         <h6 class="pt-1 text-secondary">Women Oversized T-Shirts</h6>
                         <h6 class="text-secondary">₹799</h6>
                     </div>
                  <!------ third slide end here ------>

                  <!------ forth slide start from here ------> 
                     <div class="col-lg-3 col-md-4 col-6 pt-5">
                         <a href=""><img src="assets/imgs/all-topwear/1743577167_4394533.webp" width="100%"></a>
                         <h6 class="pt-1 change pb-1 text-dark">Textured Stripes: Tangerine</h6>
                         <hr style="width: 100%; margin: 0px;">
                         <h6 class="pt-1 text-secondary">Women Cropped Shirts</h6>
                         <h6 class="text-secondary">₹ 849</h6>
                     </div>
                     <div class="col-lg-3 col-md-4 col-6 pt-5">
                         <a href=""><img src="assets/imgs/all-topwear/1731766877_9716119.webp" width="100%"></a>
                         <h6 class="pt-1 change pb-1 text-dark">TSS Originals: All Chaos</h6>
                         <hr style="width: 100%; margin: 0px;">
                         <h6 class="pt-1 text-secondary">Women Oversized T-Shirts</h6>
                         <h6 class="text-secondary">₹ 799</h6>
                     </div>
                     <div class="col-lg-3 col-md-4 col-6 pt-5">
                          <a href=""><img src="assets/imgs/all-topwear/1731418619_2309830.webp" width="100%"></a> 
                          <h6 class="pt-1 change pb-1 text-dark">The Lion King: Super Simba</h6>
                          <hr style="width: 100%; margin: 0px;">
                          <h6 class="pt-1 text-secondary">Women Oversized T-Shirts</h6>
                          <h6 class="text-secondary">₹ 799</h6>
                     </div>
                     <div class="col-lg-3 col-md-4 col-6 pt-5">
                         <a href=""><img src="assets/imgs/all-topwear/1743239076_1692296.webp" width="100%"></a>
                         <h6 class="pt-1 change pb-1 text-dark">Looney Tunes: Sylvester</h6>
                         <hr style="width: 100%; margin: 0px;">
                         <h6 class="pt-1 text-secondary">Women Oversized T-Shirts</h6>
                         <h6 class="text-secondary">₹ 599</h6>
                     </div>
                  <!------ forth slide end here ------>
                   
                  <!------ fifth slide start from here ------> 
                     <div class="col-lg-3 col-md-4 col-6 pt-5">
                         <a href=""><img src="assets/imgs/all-topwear/1733123329_1578394.webp" width="100%"></a>
                         <h6 class="pt-1 change pb-1 text-dark">Solids: Baby Pink</h6>
                         <hr style="width: 100%; margin: 0px;">
                         <h6 class="pt-1 text-secondary">Women Oversized T-Shirts</h6>
                         <h6 class="text-secondary">₹ 599</h6>
                     </div>
                     <div class="col-lg-3 col-md-4 col-6 pt-5">
                         <a href=""><img src="assets/imgs/all-topwear/1746265390_3079813.webp" width="100%"></a>
                         <h6 class="pt-1 change pb-1 text-dark">Mickey Mouse: Main Character</h6>
                         <hr style="width: 100%; margin: 0px;">
                         <h6 class="pt-1 text-secondary">Women Oversized T-Shirts</h6>
                         <h6 class="text-secondary">₹ 799</h6>
                     </div>
                     <div class="col-lg-3 col-md-4 col-6 pt-5">
                          <a href=""><img src="assets/imgs/all-topwear/1730529093_1344600.webp" width="100%"></a>
                          <h6 class="pt-1 change pb-1 text-dark">Hello Kitty: Drama Queen</h6>
                          <hr style="width: 100%; margin: 0px;">
                          <h6 class="pt-1 text-secondary">Women Oversized T-Shirts</h6>
                          <h6 class="text-secondary">₹ 699</h6>
                     </div>
                     <div class="col-lg-3 col-md-4 col-6 pt-5">
                         <a href=""><img src="assets/imgs/all-topwear/1744432710_1978696.webp" width="100%"></a>
                         <h6 class="pt-1 change pb-1 text-dark">Inside Out: Disgust</h6>
                         <hr style="width: 100%; margin: 0px;">
                         <h6 class="pt-1 text-secondary">Women Oversized T-Shirts</h6>
                         <h6 class="text-secondary">₹ 699</h6>
                     </div>
                  <!------ fifth slide end here ------>

                  <!------ sixth slide start from here ------> 
                     <div class="col-lg-3 col-md-4 col-6 pt-5">
                         <a href=""><img src="assets/imgs/all-topwear/1746538710_6676393.webp" width="100%"></a>
                         <h6 class="pt-1 change pb-1 text-dark">TSS Originals: No Rain No Flowers</h6>
                         <hr style="width: 100%; margin: 0px;">
                         <h6 class="pt-1 text-secondary">Women Oversized T-Shirts</h6>
                         <h6 class="text-secondary">₹ 699</h6>
                     </div>
                     <div class="col-lg-3 col-md-4 col-6 pt-5">
                         <a href=""><img src="assets/imgs/all-topwear/1743071361_4367731.webp" width="100%"></a>
                         <h6 class="pt-1 change pb-1 text-dark">Pink Panther: Chilling</h6>
                         <hr style="width: 100%; margin: 0px;">
                         <h6 class="pt-1 text-secondary">Women Oversized T-Shirts</h6>
                         <h6 class="text-secondary">₹ 649</h6>
                     </div>
                     <div class="col-lg-3 col-md-4 col-6 pt-5">
                         <a href=""><img src="assets/imgs/all-topwear/1743790731_7007535.webp" width="100%"></a>
                         <h6 class="pt-1 change pb-1 text-dark">Wednesday: Both Worlds</h6>
                         <hr style="width: 100%; margin: 0px;">
                         <h6 class="pt-1 text-secondary">Women Oversized T-Shirts</h6>
                         <h6 class="text-secondary">₹ 799</h6>
                     </div>
                     <div class="col-lg-3 col-md-4 col-6 pt-5">
                         <a href=""><img src="assets/imgs/all-topwear/1713785948_4963611.webp" width="100%"></a>
                         <h6 class="pt-1 change pb-1 text-dark">Kung Fu Panda: Wisdom</h6>
                         <hr style="width: 100%; margin: 0px;">
                         <h6 class="pt-1 text-secondary">Women Oversized T-Shirts</h6>
                         <h6 class="text-secondary">₹ 699</h6>
                     </div>
                  <!------ sixth slide end here ------>

                  <!------ seventh slide start from here ------> 
                     <div class="col-lg-3 col-md-4 col-6 pt-5">
                         <a href=""><img src="assets/imgs/all-topwear/1744267758_2032718.webp" width="100%"></a>
                         <h6 class="pt-1 change pb-1 text-dark">Disney: Spaced Out</h6>
                         <hr style="width: 100%; margin: 0px;">
                         <h6 class="pt-1 text-secondary">Women Oversized T-Shirts</h6>
                         <h6 class="text-secondary">₹ 749</h6>
                     </div>
                     <div class="col-lg-3 col-md-4 col-6 pt-5">
                         <a href=""><img src="assets/imgs/all-topwear/1728655135_1091464.webp" width="100%"></a> 
                         <h6 class="pt-1 change pb-1 text-dark">Inside Out: Sadness</h6>
                         <hr style="width: 100%; margin: 0px;">
                         <h6 class="pt-1 text-secondary">Women Oversized T-Shirts</h6>
                         <h6 class="text-secondary">₹ 699</h6>
                     </div>
                     <div class="col-lg-3 col-md-4 col-6 pt-5">
                          <a href=""><img src="assets/imgs/all-topwear/1737700209_5701970.webp" width="100%"></a>
                          <h6 class="pt-1 change pb-1 text-dark">Black Bralette Top</h6>
                          <hr style="width: 100%; margin: 0px;">
                          <h6 class="pt-1 text-secondary">Women Bralette</h6>
                          <h6 class="text-secondary">₹ 649</h6>
                     </div>
                     <div class="col-lg-3 col-md-4 col-6 pt-5">
                         <a href=""><img src="assets/imgs/all-topwear/1742882142_6591134.webp" width="100%"></a> 
                         <h6 class="pt-1 change pb-1 text-dark">Spider-Man: Across The Spider-Verse</h6>
                         <hr style="width: 100%; margin: 0px;">
                         <h6 class="pt-1 text-secondary">Women Oversized T-Shirts</h6>
                         <h6 class="text-secondary">₹ 799</h6>
                     </div>
                  <!------ seventh slide end here ------>

                   <!------ eight slide start from here ------> 
                     <div class="col-lg-3 col-md-4 col-6 pt-5">
                         <a href=""><img src="assets/imgs/all-topwear/1714656819_2545961.webp" width="100%"></a> 
                         <h6 class="pt-1 change pb-1 text-dark">Grow With The Flow</h6>
                         <hr style="width: 100%; margin: 0px;">
                         <h6 class="pt-1 text-secondary">Women Oversized T-Shirts</h6>
                         <h6 class="text-secondary">₹ 799</h6>
                     </div>
                     <div class="col-lg-3 col-md-4 col-6 pt-5">
                         <a href=""><img src="assets/imgs/all-topwear/1716975560_9878276.webp" width="100%"></a>
                         <h6 class="pt-1 change pb-1 text-dark">Powerpuff Girls: No Drama</h6>
                         <hr style="width: 100%; margin: 0px;">
                         <h6 class="pt-1 text-secondary">Women Oversized T-Shirts</h6>
                         <h6 class="text-secondary">₹ 649</h6>
                     </div>
                     <div class="col-lg-3 col-md-4 col-6 pt-5">
                          <a href=""><img src="assets/imgs/all-topwear/1717156446_4988605.webp" width="100%"></a>
                          <h6 class="pt-1 change pb-1 text-dark">Solids: Classic White</h6>
                          <hr style="width: 100%; margin: 0px;">
                          <h6 class="pt-1 text-secondary">Women Oversized T-Shirts</h6>
                          <h6 class="text-secondary">₹ 599</h6>
                     </div>
                     <div class="col-lg-3 col-md-4 col-6 pt-5">
                         <a href=""><img src="assets/imgs/all-topwear/1723188286_8090923.webp" width="100%"></a> 
                         <h6 class="pt-1 change pb-1 text-dark">Minions: Naughty</h6>
                         <hr style="width: 100%; margin: 0px;">
                         <h6 class="pt-1 text-secondary">Women Oversized T-Shirts</h6>
                         <h6 class="text-secondary">₹ 799</h6>
                     </div>
                  <!------ eight slide end here ------>

                  <!------ ninth slide start from here ------> 
                     <div class="col-lg-3 col-md-4 col-6 pt-5">
                         <a href=""><img src="assets/imgs/all-topwear/1724050480_2666724.webp" width="100%"></a>
                         <h6 class="pt-1 change pb-1 text-dark">Solids: Lavender Purple</h6>
                         <hr style="width: 100%; margin: 0px;">
                         <h6 class="pt-1 text-secondary">Women Oversized T-Shirts</h6>
                         <h6 class="text-dark">₹ 649</h6>
                     </div>
                     <div class="col-lg-3 col-md-4 col-6 pt-5">
                          <a href=""><img src="assets/imgs/all-topwear/1713013448_8868884.webp" width="100%"></a> 
                          <h6 class="pt-1 change pb-1 text-dark">Solids: Black</h6>
                          <hr style="width: 100%; margin: 0px;">
                          <h6 class="pt-1 text-secondary">Women Oversized T-Shirts</h6>
                          <h6 class="text-dark">₹ 599</h6>
                     </div>
                     <div class="col-lg-3 col-md-4 col-6 pt-5">
                         <a href=""><img src="assets/imgs/all-topwear/1736760649_7645249.webp" width="100%"></a> 
                          <h6 class="pt-1 change pb-1 text-dark">Tom And Jerry: Devious Duo</h6>
                          <hr style="width: 100%; margin: 0px;">
                          <h6 class="pt-1 text-secondary">Women Oversized T-Shirts</h6>
                          <h6 class="text-dark">₹ 799</h6>
                     </div>
                     <div class="col-lg-3 col-md-4 col-6 pt-5">
                         <a href=""><img src="assets/imgs/all-topwear/1725431248_6239644.webp" width="100%"></a>
                         <h6 class="pt-1 change pb-1 text-dark">TSS Originals: Duck You</h6>
                         <hr style="width: 100%; margin: 0px;">
                         <h6 class="pt-1 text-secondary">Women Oversized T-Shirts</h6>
                         <h6 class="text-dark">₹ 949</h6>
                     </div>
                  <!------ ninth slide end here ------>

                  <!------ tenth slide start from here ------> 
                     <div class="col-lg-3 col-md-4 col-6 pt-5">
                         <a href=""><img src="assets/imgs/all-topwear/1725083293_9403117.webp" width="100%"></a>
                         <h6 class="pt-1 change pb-1 text-dark">TSS Originals: Soulful Escapes</h6>
                         <hr style="width: 100%; margin: 0px;">
                         <h6 class="pt-1 text-secondary">Women Boyfriend Shirts</h6>
                         <h6 class="text-dark">₹ 799</h6>
                     </div>
                     <div class="col-lg-3 col-md-4 col-6 pt-5">
                         <a href=""><img src="assets/imgs/all-topwear/1714121722_1370447.webp" width="100%"></a> 
                         <h6 class="pt-1 change pb-1 text-dark">Archie: Comic Strip</h6>
                         <hr style="width: 100%; margin: 0px;">
                         <h6 class="pt-1 text-secondary">Women Holiday Shirts</h6>
                         <h6 class="text-dark">₹ 849</h6>
                     </div>
                     <div class="col-lg-3 col-md-4 col-6 pt-5">
                         <a href=""><img src="assets/imgs/all-topwear/1737626695_3583983.webp" width="100%"></a> 
                          <h6 class="pt-1 change pb-1 text-dark">White Bralette Top</h6>
                          <hr style="width: 100%; margin: 0px;">
                          <h6 class="pt-1 text-secondary">Women Bralette</h6>
                          <h6 class="text-dark">₹ 749</h6>
                     </div>
                     <div class="col-lg-3 col-md-4 col-6 pt-5">
                         <a href=""><img src="assets/imgs/all-topwear/1742886302_1304258.webp" width="100%"></a> 
                         <h6 class="pt-1 change pb-1 text-dark">The Jetsons: Galactic Charm</h6>
                         <hr style="width: 100%; margin: 0px;">
                         <h6 class="pt-1 text-secondary">Women Boyfriend Shirts</h6>
                         <h6 class="text-dark">₹ 699</h6>
                     </div>
                  <!------ tenth slide end here ------>

                  <!------ eleven slide start from here ------> 
                     <div class="col-lg-3 col-md-4 col-6 pt-5">
                         <a href=""><img src="assets/imgs/all-topwear/1745304433_2402693.webp" width="100%"></a> 
                         <h6 class="pt-1 change pb-1 text-dark">Playsuit: Traveller</h6>
                         <hr style="width: 100%; margin: 0px;">
                         <h6 class="pt-1 text-secondary">Women Playsuits</h6>
                         <h6 class="text-dark">₹ 1999</h6>
                     </div>
                     <div class="col-lg-3 col-md-4 col-6 pt-5">
                         <a href=""><img src="assets/imgs/all-topwear/1738989156_2085431.webp" width="100%"></a> 
                         <h6 class="pt-1 change pb-1 text-dark">Mickey Mouse: Graffiti</h6>
                         <hr style="width: 100%; margin: 0px;">
                         <h6 class="pt-1 text-secondary">Women Oversized T-Shirts</h6>
                         <h6 class="text-dark">₹ 749</h6>
                     </div>
                     <div class="col-lg-3 col-md-4 col-6 pt-5">
                          <a href=""><img src="assets/imgs/all-topwear/1722244748_7820654.webp" width="100%"></a> 
                          <h6 class="pt-1 change pb-1 text-dark">TSS Originals: Aster</h6>
                          <hr style="width: 100%; margin: 0px;">
                          <h6 class="pt-1 text-secondary">Women Cropped Shirts</h6>
                          <h6 class="text-dark">₹ 699</h6>
                     </div>
                     <div class="col-lg-3 col-md-4 col-6 pt-5">
                         <a href=""><img src="assets/imgs/all-topwear/1736766902_4507047.webp" width="100%"></a>
                          <h6 class="pt-1 change pb-1 text-dark">Harry Potter: House Gryffindor</h6>
                          <hr style="width: 100%; margin: 0px;">
                          <h6 class="pt-1 text-secondary">Women Oversized T-Shirts</h6>
                          <h6 class="text-dark">₹ 799</h6>
                     </div>
                  <!------ eleven slide end here ------>

                  <!------ twelve slide start from here ------> 
                     <div class="col-lg-3 col-md-4 col-6 pt-5">
                         <a href=""><img src="assets/imgs/all-topwear/1744184082_9381172.webp" width="100%"></a>
                         <h6 class="pt-1 change pb-1 text-dark">Solids: Deep Brown</h6>
                         <hr style="width: 100%; margin: 0px;">
                         <h6 class="pt-1 text-secondary">Women Oversized T-Shirts</h6>
                         <h6 class="text-dark">₹ 599</h6>
                     </div>
                     <div class="col-lg-3 col-md-4 col-6 pt-5">
                         <a href=""><img src="assets/imgs/all-topwear/1715060956_9888720.webp" width="100%"></a> 
                         <h6 class="pt-1 change pb-1 text-dark">Solids: Yellow, Pink & Grey Colourblock</h6>
                         <hr style="width: 100%; margin: 0px;">
                         <h6 class="pt-1 text-secondary">Women Oversized T-Shirts</h6>
                         <h6 class="text-dark">₹ 599</h6>
                     </div>
                     <div class="col-lg-3 col-md-4 col-6 pt-5">
                          <a href=""><img src="assets/imgs/all-topwear/1728023464_1428218.webp" width="100%"></a>
                          <h6 class="pt-1 change pb-1 text-dark">Solids: Papaya Orange</h6>
                          <hr style="width: 100%; margin: 0px;">
                          <h6 class="pt-1 text-secondary">Women Oversized T-Shirts</h6>
                          <h6 class="text-dark">₹ 599</h6>
                     </div>
                     <div class="col-lg-3 col-md-4 col-6 pt-5">
                         <a href=""><img src="assets/imgs/all-topwear/1730989008_5360880.webp" width="100%"></a> 
                         <h6 class="pt-1 change pb-1 text-dark">Solids: Classic Navy</h6>
                         <hr style="width: 100%; margin: 0px;">
                         <h6 class="pt-1 text-secondary">Women Oversized T-Shirts</h6>
                         <h6 class="text-dark">₹ 849</h6>
                     </div>
                  <!------ twelve slide end here ------>

                  <!------ thirteen slide start from here ------> 
                     <div class="col-lg-3 col-md-4 col-6 pt-5">
                         <a href=""><img src="assets/imgs/all-topwear/1742455150_2290513.webp" width="100%"></a> 
                         <h6 class="pt-1 change pb-1 text-dark">Disney: Sweet Disaster</h6>
                         <hr style="width: 100%; margin: 0px;">
                         <h6 class="pt-1 text-secondary">Women Oversized T-Shirts</h6>
                         <h6 class="text-dark">₹ 499</h6>
                     </div>
                     <div class="col-lg-3 col-md-4 col-6 pt-5">
                         <a href=""><img src="assets/imgs/all-topwear/1745561178_4526438.webp" width="100%"></a> 
                         <h6 class="pt-1 change pb-1 text-dark">Pink Panther: Comics</h6>
                         <hr style="width: 100%; margin: 0px;">
                         <h6 class="pt-1 text-secondary">Women Oversized T-Shirts</h6>
                         <h6 class="text-dark">₹ 1199</h6>
                     </div>
                     <div class="col-lg-3 col-md-4 col-6 pt-5">
                         <a href=""><img src="assets/imgs/all-topwear/1728895572_4439812.webp" width="100%"></a> 
                          <h6 class="pt-1 change pb-1 text-dark">Inside Out: Boredom</h6>
                          <hr style="width: 100%; margin: 0px;">
                          <h6 class="pt-1 text-secondary">Women Oversized T-Shirts</h6>
                          <h6 class="text-dark">₹ 599</h6>
                     </div>
                     <div class="col-lg-3 col-md-4 col-6 pt-5">
                         <a href=""><img src="assets/imgs/all-topwear/1717406520_1622196.webp" width="100%"></a> 
                         <h6 class="pt-1 change pb-1 text-dark">Solids: Black (V-Neck)</h6>
                         <hr style="width: 100%; margin: 0px;">
                         <h6 class="pt-1 text-secondary">Women Oversized T-Shirts</h6>
                         <h6 class="text-dark">₹ 799</h6>
                     </div>
                  <!------ thirteen slide end here yaha tk ho gya ------>

                  <!------ fourteen slide start from here ------> 
                     <div class="col-lg-3 col-md-4 col-6 pt-5">
                         <a href=""><img src="assets/imgs/all-topwear/1746423412_9594146.webp" width="100%"></a>
                         <h6 class="pt-1 change pb-1 text-dark">Mickey Mouse: Sports Edition</h6>
                         <hr style="width: 100%; margin: 0px;">
                         <h6 class="pt-1 text-secondary">Women Oversized T-Shirts</h6>
                         <h6 class="text-dark">₹ 1299</h6>
                     </div>
                     <div class="col-lg-3 col-md-4 col-6 pt-5">
                         <a href=""><img src="assets/imgs/all-topwear/1721363526_1204423.webp" width="100%"></a> 
                         <h6 class="pt-1 change pb-1 text-dark">Pink Panther: Nostalgic</h6>
                         <hr style="width: 100%; margin: 0px;">
                         <h6 class="pt-1 text-secondary">Women Oversized T-Shirts</h6>
                         <h6 class="text-dark">₹ 599</h6>
                     </div>
                     <div class="col-lg-3 col-md-4 col-6 pt-5">
                         <a href=""><img src="assets/imgs/all-topwear/1728702742_8906918.webp" width="100%"></a> 
                          <h6 class="pt-1 change pb-1 text-dark">Donald Duck: Chinese New Year</h6>
                          <hr style="width: 100%; margin: 0px;">
                          <h6 class="pt-1 text-secondary">Women Oversized T-Shirts</h6>
                          <h6 class="text-dark">₹ 749</h6>
                     </div>
                     <div class="col-lg-3 col-md-4 col-6 pt-5">
                         <a href=""><img src="assets/imgs/all-topwear/1737174843_8796492.webp" width="100%"></a>
                         <h6 class="pt-1 change pb-1 text-dark">Archie: Josie Band</h6>
                         <hr style="width: 100%; margin: 0px;">
                         <h6 class="pt-1 text-secondary">Women Oversized T-Shirts</h6>
                         <h6 class="text-dark">₹ 749</h6>
                     </div>
                  <!------ fourteen slide end here ------>

                  <!------ fifteen slide start from here ------> 
                     <div class="col-lg-3 col-md-4 col-6 pt-5">
                         <a href=""><img src="assets/imgs/all-topwear/1709390165_7511219.webp" width="100%"></a>
                         <h6 class="pt-1 change pb-1 text-dark">Archie: Underestimate Me</h6>
                         <hr style="width: 100%; margin: 0px;">
                         <h6 class="pt-1 text-secondary">Women Oversized T-Shirts</h6>
                         <h6 class="text-dark">₹ 499</h6>
                     </div>
                     <div class="col-lg-3 col-md-4 col-6 pt-5">
                         <a href=""><img src="assets/imgs/all-topwear/1723865649_6550955.webp" width="100%"></a>
                         <h6 class="pt-1 change pb-1 text-dark">Mesh Top: Jungle Book</h6>
                         <hr style="width: 100%; margin: 0px;">
                         <h6 class="pt-1 text-secondary">Women Oversized T-Shirts</h6>
                         <h6 class="text-dark">₹ 649</h6>
                     </div>
                     <div class="col-lg-3 col-md-4 col-6 pt-5">
                         <a href=""><img src="assets/imgs/all-topwear/1722956458_9725783.webp" width="100%"></a>
                          <h6 class="pt-1 change pb-1 text-dark">Inside Out: Fired Up</h6>
                          <hr style="width: 100%; margin: 0px;">
                          <h6 class="pt-1 text-secondary">Women Oversized T-Shirts</h6>
                          <h6 class="text-dark">₹ 749</h6>
                     </div>
                     <div class="col-lg-3 col-md-4 col-6 pt-5">
                         <a href=""><img src="assets/imgs/all-topwear/1712996979_3131530.webp" width="100%"></a>
                         <h6 class="pt-1 change pb-1 text-dark">Looney Tunes: Lit Af</h6>
                         <hr style="width: 100%; margin: 0px;">
                         <h6 class="pt-1 text-secondary">Women Oversized T-Shirts</h6>
                         <h6 class="text-dark">₹ 799</h6>
                     </div>
                  <!------ fifteen slide end here ------>

                  <!------ sixteen slide start from here ------> 
                     <div class="col-lg-3 col-md-4 col-6 pt-5">
                         <a href=""><img src="assets/imgs/all-topwear/1745038965_4704791.webp" width="100%"></a> 
                         <h6 class="pt-1 change pb-1 text-dark">Souled Originals: Kaleido</h6>
                         <hr style="width: 100%; margin: 0px;">
                         <h6 class="pt-1 text-secondary">Women Oversized T-Shirts</h6>
                         <h6 class="text-dark">₹ 1299</h6>
                     </div>
                     <div class="col-lg-3 col-md-4 col-6 pt-5">
                         <a href=""><img src="assets/imgs/all-topwear/1736851057_1306549.webp" width="100%"></a>
                         <h6 class="pt-1 change pb-1 text-dark">Tom And Jerry: Time To Think</h6>
                         <hr style="width: 100%; margin: 0px;">
                         <h6 class="pt-1 text-secondary">Women Oversized T-Shirts</h6>
                         <h6 class="text-dark">₹ 649</h6>
                     </div>
                     <div class="col-lg-3 col-md-4 col-6 pt-5">
                          <a href=""><img src="assets/imgs/all-topwear/1742814761_6527894.webp" width="100%"></a>
                          <h6 class="pt-1 change pb-1 text-dark">Pink Panther: Pink Trouble</h6>
                          <hr style="width: 100%; margin: 0px;">
                          <h6 class="pt-1 text-secondary">Women Oversized T-Shirts</h6>
                          <h6 class="text-dark">₹ 899</h6>
                     </div>
                     <div class="col-lg-3 col-md-4 col-6 pt-5">
                         <a href=""><img src="assets/imgs/all-topwear/1723871580_9646128.webp" width="100%"></a>
                         <h6 class="pt-1 change pb-1 text-dark">Donald Duck: Respect</h6>
                         <hr style="width: 100%; margin: 0px;">
                         <h6 class="pt-1 text-secondary">Women Oversized T-Shirts</h6>
                         <h6 class="text-dark">₹ 499</h6>
                     </div>
                  <!------ sixteen slide end here ------>

                  <!------ seventeen slide start from here ------> 
                     <div class="col-lg-3 col-md-4 col-6 pt-5">
                         <a href="#"><img src="assets/imgs/all-topwear/1744697972_6470721.webp" width="100%"></a>
                         <h6 class="pt-1 change pb-1 text-dark">Solids: Light Purple</h6>
                         <hr style="width: 100%; margin: 0px;">
                         <h6 class="pt-1 text-secondary">Women Oversized T-Shirts</h6>
                         <h6 class="text-dark">₹ 499</h6>
                     </div>
                     <div class="col-lg-3 col-md-4 col-6 pt-5">
                         <a href="#"><img src="assets/imgs/all-topwear/1744178219_9142091.webp" width="100%"></a>
                         <h6 class="pt-1 change pb-1 text-dark">F.R.I.E.N.D.S: All Elements</h6>
                         <hr style="width: 100%; margin: 0px;">
                         <h6 class="pt-1 text-secondary">Women Oversized T-Shirts</h6>
                         <h6 class="text-dark">₹ 599</h6>
                     </div>
                     <div class="col-lg-3 col-md-4 col-6 pt-5">
                         <a href="#"><img src="assets/imgs/all-topwear/1711031027_2707324.webp" width="100%"></a> 
                          <h6 class="pt-1 change pb-1 text-dark">Alice In Wonderland: Cheshire</h6>
                          <hr style="width: 100%; margin: 0px;">
                          <h6 class="pt-1 text-secondary">Women Oversized T-Shirts</h6>
                          <h6 class="text-dark">₹ 599</h6>
                     </div>
                     <div class="col-lg-3 col-md-4 col-6 pt-5">
                         <a href="#"><img src="assets/imgs/all-topwear/1733208181_6141233.webp" width="100%"></a>
                         <h6 class="pt-1 change pb-1 text-dark">TSS Originals: Left My Rizz</h6>
                         <hr style="width: 100%; margin: 0px;">
                         <h6 class="pt-1 text-secondary">Women Oversized T-Shirts</h6>
                         <h6 class="text-dark">₹ 549</h6>
                     </div>
                  <!------ seventeen slide end here ------>

                  <!------ eightteen slide start from here ------> 
                     <div class="col-lg-3 col-md-4 col-6 pt-5">
                         <a href="#"><img src="assets/imgs/all-topwear/1744434795_4511876.webp" width="100%"></a>
                         <h6 class="pt-1 change pb-1 text-dark">Pink Panther: Pink City</h6>
                         <hr style="width: 100%; margin: 0px;">
                         <h6 class="pt-1 text-secondary">Women Boyfriend Shirts</h6>
                         <h6 class="text-dark">₹ 699</h6>
                     </div>
                     <div class="col-lg-3 col-md-4 col-6 pt-5">
                         <a href="#"><img src="assets/imgs/all-topwear/1743788825_3908904.webp" width="100%"></a> 
                         <h6 class="pt-1 change pb-1 text-dark">Satin Shirt: Nebula</h6>
                         <hr style="width: 100%; margin: 0px;">
                         <h6 class="pt-1 text-secondary">Women Shirts</h6>
                         <h6 class="text-dark">₹ 549</h6>
                     </div>
                     <div class="col-lg-3 col-md-4 col-6 pt-5">
                          <a href="#"><img src="assets/imgs/all-topwear/1722936970_6306628.webp" width="100%"></a>
                          <h6 class="pt-1 change pb-1 text-dark">Cotton Linen: White</h6>
                          <hr style="width: 100%; margin: 0px;">
                          <h6 class="pt-1 text-secondary">Women Shirts</h6>
                          <h6 class="text-dark">₹ 549</h6>
                     </div>
                     <div class="col-lg-3 col-md-4 col-6 pt-5">
                         <a href="#"><img src="assets/imgs/all-topwear/1732690774_7286384.webp" width="100%"></a> 
                         <h6 class="pt-1 change pb-1 text-dark">Plaid Shirt: Azure</h6>
                         <hr style="width: 100%; margin: 0px;">
                         <h6 class="pt-1 text-secondary">Women Boyfriend Shirts</h6>
                         <h6 class="text-dark">₹ 549</h6>
                     </div>
                  <!------ seventeen slide end here ------>
              </div>
          </div>
      </div>
  </div>
<!--- pair it with container end here --->

<!---- HOMEGROWN INDIAN BRAND START FROM HERE ---->
  <div class="background-color mt-5">
      <div class="container-fluid">
         <div class="row">
             <div class="col-lg-12 col-sm-12 col-md-12 text-center pt-3 pb-3 text-white">
                 <h2>HOMEGROWN INDIAN BRAND</h2>
              </div>
          </div>
      </div> 
  </div> 
<!----HOMEGROWN INDIAN BRAND END HERE ---->

<!---- OVER 6 MILLION HAPPY CUSTOMERS START FROM HERE ---->
    <div class="col-lg-12 col-md-12 col-12 text-center pt-4 pb-4">
        <h1 class="mw-100">Over 6 Million Happy Customers</h1>
    </div>
<!---- OVER 6 MILLION HAPPY CUSTOMERS END HERE ---->
 
<!--- website footer start from here --->
   <div class="footer-background-changes">
       <div class="container">
           <div class="row">
               <div class="col-lg-3 col-md-3 col-6 pt-5">
                    <h3 class="footer-size pt-2 pb-2">NEED HELP</h3>
                    <a href="#"><h6 class="pt-1 pb-1">Contact Us</h6></a>
                    <a href="#"><h6 class="pt-1 pb-1">Track Order</h6></a>
                    <a href="#"><h6 class="pt-1 pb-1">Returns & Refunds</h6></a>
                    <a href="#"><h6 class="pt-1 pb-1">FAQS</h6></a>
                    <a href="#"><h6 class="pt-1 pb-1">My Account</h6></a>                 
               </div>
               <div class="col-lg-3 col-md-3 col-6 pt-5">
                    <h3 class="footer-size pt-2 pb-2">COMPANY</h3>
                    <a href="#"><h6 class="pt-1 pb-1">About Us</h6></a>
                    <a href="#"><h6 class="pt-1 pb-1">Careers</h6></a>
                    <a href="#"><h6 class="pt-1 pb-1">Gift Vouchers</h6></a>
                    <a href="#"><h6 class="pt-1 pb-1">Community Initiative</h6></a>
                    <a href="#"><h6 class="pt-1 pb-1">Souled Army</h6></a>                 
               </div>
               <div class="col-lg-3 col-md-3 col-6 pt-5">
                    <h3 class="footer-size pt-2 pb-2">MORE INFO</h3>
                    <a href="#"><h6 class="pt-1 pb-1">T&C</h6></a>
                    <a href="#"><h6 class="pt-1 pb-1">Privacy Policy</h6></a>
                    <a href="#"><h6 class="pt-1 pb-1">Sitemap</h6></a>
                    <a href="#"><h6 class="pt-1 pb-1">Blogs</h6></a>                 
               </div>
               <div class="col-lg-3 col-md-3 col-6 pt-5">
                    <h3 class="footer-size pt-2 pb-2">STORE NEAR ME</h3>
                    <a href="#"><h6 class="pt-1 pb-1">Mumbai</h6></a>
                    <a href="#"><h6 class="pt-1 pb-1">Pune</h6></a>
                    <a href="#"><h6 class="pt-1 pb-1">Indore</h6></a>
                    <a href="#"><h6 class="pt-1 pb-1">Bengaluru</h6></a>
                    <a href="#"><h6 class="pt-1 pb-1">Delhi</h6></a>                 
               </div>
           </div>
       </div>
   </div>
<!--- website footer end here --->
</body>
</html>