<?php 
include 'common/connect.php';

session_start();

if (isset($_SESSION['number'])) {
    header("location:index.php");
}

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $number = htmlspecialchars($_POST['number']);

    // 
    $sql="select * from user where mobile_no='$number'";
    $result = $conn->query($sql);

    if ($result->num_rows>0) 
    {
        $_SESSION['number']=$number;
        header("location:index.php");
    } else {
        echo "<script>alert('login not done....')</script>";
    }
}

 ?>
<!DOCTYPE html>
<html>
    <head>
        <?php include 'common/head.php'; ?>
        <title>login</title>
    </head>
    <style>
        body {
            background-color: #e6e7e8 !important;
        }
    </style>
    <body>
        <?php include 'common/header.php'; ?>
        <!----- login page start from here ----->
        <div class="mx-auto" style="width: 500px;">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 my-5">
                        <div class="text-center bg-white box pt-5 pb-5 mt-5 ms-2 me-2">
                            <div class="ms-3 me-3">
                                <h6 class="mb-4" style="font-weight: 400; color: #58595b;">Login with The Souled Store</h6>
                                <div class="d-flex ms-4 me-4">
                                    <div class="col-lg-6 col-md-6 col-sm-6">
                                        <div class="pt-2 pb-2 border border-1" style="background-color: #407879;">
                                            <span class="text-white">LOGIN</span>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6">
                                        <div class="pt-2 pb-2 border border-1">
                                            <span><a href="register.php">REGISTES</a></span>
                                        </div>
                                    </div>
                                </div>
                                <form class="new-changes-border" action="login.php" method="post" style="background-color: #f4f0f2;">
                                    <div class="d-flex mt-4 pb-4">
                                        <div class="col-lg-6 col-md-6 col-sm-6 ps-3 pe-3">
                                            <div class="border border-secondary rounded bg-white pt-2 pb-2">
                                                <span><img src="assets/imgs/facebook.png" width="20px" /></span>
                                                <span>facebook</span>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-md-6 col-sm-6 ps-3 pe-3">
                                            <div class="border border-secondary rounded bg-white border-end pt-2 pb-2">
                                                <span><img src="assets/imgs/google.png" width="20px" /></span>
                                                <span>Google</span>
                                            </div>
                                        </div>
                                    </div>
                                    <h6 class="text-center font-family pb-3">- OR -</h6>
                                    <input type="password" name="number" required autofocus maxlength="95" placeholder="Enter Phone Number" class="input-size ps-2" />
                                    <span class="text-white">*<?php //echo $passwordError;?></span>
                                    <br/>
                                    <br/>
                                    <button type="submit" class="mb-3 button-changes" style="width: 305px;">PORCEED</button><br />
                                    <span style="font-size: 15px;"><a href="#">New User?</a></span>
                                    <span class="decoration"><a href="register.php" class="text-danger">Create Account</a></span>
                                    <br/>
                                    <br/>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!----- login page start from here ----->
       <?php include 'common/footer.php'; ?>
    </body>
</html>

