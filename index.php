
<?php include 'common/connect.php';  

  session_start();
?>
<!DOCTYPE html> 
<html lang="en">
    <head>
        <?php include 'common/head.php'; ?>
     <title>souleds.com</title>
    </head>
    <body>

        <?php include 'common/header.php'; ?>

        <!---------------- carousel banner start form here  ------------->
        <div id="mycarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="assets/imgs/HOMEPAGE-DAY-4-1-copy_HgNRZNc.webp" class="d-block w-100" alt="space" />
                </div>
                <div class="carousel-item">
                    <img src="assets/imgs/homepage-2_7n1qcO4.webp" class="d-block w-100" alt="map"/>
                </div>
                <div class="carousel-item">
                    <img src="assets/imgs/HOMEPAGE-DAY-4_copy.webp" class="d-block w-100" alt="map"/>
                </div>
                <div class="carousel-item">
                    <img src="assets/imgs/shirts-homepage.webp" class="d-block w-100" alt="map"/>
                </div>
                <div class="carousel-item">
                    <img src="assets/imgs/homepage_1_HSg2B11.webp" class="d-block w-100" alt="map"/>
                </div>
                <div class="carousel-item">
                    <img src="assets/imgs/HOME-PAGE_7akE05d.webp" class="d-block w-100" alt="map"/>
                </div>
                <div class="carousel-item">
                    <img src="assets/imgs/Home_Page_nP4dcAS.webp" class="d-block w-100" alt="map"/>
                </div>
            </div>
            <div class="carousel-indicators">
                <!-- banner button -->
                <button type="button" data-bs-target="#mycarousel" data-bs-slide-to="0" class="active"></button>
                <button type="button" data-bs-target="#mycarousel" data-bs-slide-to="1"></button>
                <button type="button" data-bs-target="#mycarousel" data-bs-slide-to="2"></button>
                <button type="button" data-bs-target="#mycarousel" data-bs-slide-to="3"></button>
                <button type="button" data-bs-target="#mycarousel" data-bs-slide-to="4"></button>
                <button type="button" data-bs-target="#mycarousel" data-bs-slide-to="5"></button>
                <button type="button" data-bs-target="#mycarousel" data-bs-slide-to="6"></button>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#mycarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#mycarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>
        </div>
        <!-----carusel banner Ended here ------>

        
        <!----  what are you in the mood for start from here ---->
        <div class="text-center h1 fw-bold text-dark p-5 size">CATEGORY</div>
        <!---- what are you in the mood end here ---->

        <!----  ---->
        <div class="container-fluid pb-4">
            <div class="row category">
              
            </div>
        </div>
        <!---- ---->

        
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

        
<script>
$(document).ready(function () {
    $.ajax({
        url: 'api/index.php',
        type: 'GET',
        dataType: 'json',
        success: function (data) {

            let html = '';

            data.forEach(function (r) {
                html += `
                    <div class="col-lg-4">
                        <a href="sub-category.php?category_slug=${r.category_slug}">
                            <img src="assets/imgs/${r.category_slug}/${r.category_img}" width="100%">
                        </a>
                    </div>
                `;
            });

            $('.category').html(html);
        }, 
        error: function (error) {
            console.error(error);
        }
    });
});
</script>


    </body>
</html>
        